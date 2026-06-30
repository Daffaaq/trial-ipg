<?php

/**
 * ============================================================
 * IMPORT PRODUCTION DATA FROM EXCEL
 * ============================================================
 * 
 * File ini digunakan untuk mengimpor data production dari
 * file Excel yang mengikuti struktur template.
 * 
 * Proses Import:
 * 1. Upload file Excel
 * 2. Parse data per baris
 * 3. Validasi data wajib (segment, customer, part_number)
 * 4. Cek apakah data sudah ada (berdasarkan segment + customer + part_number)
 * 5. Jika ada: UPDATE (termasuk REOPEN jika CLOSED + ada qty baru)
 * 6. Jika tidak ada: INSERT baru
 * 7. Proses production_tracking (UPSERT)
 * 8. Hitung progress dan status performance
 * 9. Commit transaksi
 * 
 * Fitur Khusus:
 * - Auto reopen: Jika data CLOSED dan ada qty_production baru, akan di-reopen
 * - Auto generate kode_event
 * - Auto hitung progress (trial + delivery)
 * - Auto set status_performance (FASTER/DELAY/ON SCHEDULE)
 * - Auto set balance_stock
 * - Transaksi database untuk menjaga konsistensi
 * 
 * @package ImportModule
 * @author [Your Name]
 * @version 1.0
 */

require_once '../../helper/connection.php';
require_once '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

header('Content-Type: application/json');

// ============================================================
// 1. HELPER FUNCTIONS
// ============================================================

/**
 * Konversi string ke uppercase dan trim
 * 
 * @param mixed $value Nilai yang akan dikonversi
 * @return string|null Nilai dalam uppercase atau null jika kosong
 */
function toUpper($value)
{
    if ($value === null || $value === '') return $value;
    return strtoupper(trim((string)$value));
}

/**
 * Generate Kode Event otomatis
 * Format: [segment][customer][ID dengan 3 digit]
 * Contoh: PRYMT001 (Premium YMT 001)
 * 
 * @param string $segment Nama segment
 * @param string $customer Nama customer
 * @param int $id ID dari tabel_event
 * @return string Kode event yang sudah diformat
 */
function generateKodeEvent($segment, $customer, $id)
{
    $segmentClean  = str_replace([' ', '.'], '', $segment);
    $customerClean = str_replace([' ', '.'], '', $customer);
    return strtoupper($segmentClean . $customerClean . str_pad($id, 3, '0', STR_PAD_LEFT));
}

/**
 * Konversi berbagai format tanggal ke format YYYY-MM-DD
 * Mendukung:
 * - String date (YYYY-MM-DD, DD/MM/YYYY, dll)
 * - Excel numeric date (serial number)
 * - Null/empty
 * 
 * @param mixed $value Nilai tanggal yang akan dikonversi
 * @return string|null Tanggal dalam format YYYY-MM-DD atau null
 */
function convertToSQLDate($value)
{
    if (empty($value)) return null;

    // Jika nilai adalah numeric (Excel date serial)
    if (is_numeric($value)) {
        $unixDate = ($value - 25569) * 86400;
        return date('Y-m-d', $unixDate);
    }

    // Jika nilai adalah string
    $timestamp = strtotime($value);
    return $timestamp ? date('Y-m-d', $timestamp) : null;
}

/**
 * Mencari event existing berdasarkan segment + customer + part_number
 * Prioritas: OPEN > CLOSED
 * 
 * @param resource $connection Koneksi database
 * @param string $segment Segment
 * @param string $customer Customer
 * @param string $part_number Part Number
 * @return array|null Data event atau null jika tidak ditemukan
 */
function findExistingEvent($connection, $segment, $customer, $part_number)
{
    // Cari semua data tanpa filter status_delivery
    // Biar bisa update meskipun sudah CLOSED
    $sql = "SELECT id, kode_event, status_delivery, balance_stock, progress, status_performance 
            FROM tabel_event 
            WHERE segment = ? AND customer = ? AND part_number = ? 
            ORDER BY 
                CASE status_delivery 
                    WHEN 'OPEN' THEN 1 
                    WHEN 'CLOSED' THEN 2 
                END, 
                id DESC";

    $stmt = sqlsrv_query($connection, $sql, [$segment, $customer, $part_number]);

    if ($stmt === false) return null;

    $result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    return $result ? $result : null;
}

/**
 * Menentukan apakah perlu membuat event baru atau update existing
 * Logic: Buat event baru jika data sudah CLOSED tapi ada qty_production baru
 * 
 * @param string $existingStatus Status delivery existing (OPEN/CLOSED)
 * @param int $qtyProduction Quantity production dari import
 * @param int $qtyProd Quantity target produksi
 * @return bool True jika perlu membuat event baru
 */
function shouldCreateNewEvent($existingStatus, $qtyProduction, $qtyProd)
{
    // Buat event baru jika:
    // 1. Event existing sudah CLOSED
    // 2. Ada quantity production baru yang masuk (revisi/penambahan)
    if ($existingStatus === 'CLOSED' && $qtyProduction > 0) {
        return true; // Buat event baru untuk penambahan produksi
    }
    return false;
}

// ============================================================
// 2. VALIDASI FILE UPLOAD
// ============================================================

if (!isset($_FILES['file_excel'])) {
    echo json_encode(['success' => false, 'message' => 'File tidak ditemukan']);
    exit;
}

$fileTmp = $_FILES['file_excel']['tmp_name'];

// ============================================================
// 3. PROSES IMPORT
// ============================================================

try {
    session_start();
    $noreg = $_SESSION['noreg'] ?? 'SYSTEM';

    // ============================================================
    // 3a. Mulai Transaksi Database
    // ============================================================
    if (!sqlsrv_begin_transaction($connection)) {
        throw new Exception("Gagal memulai transaksi: " . print_r(sqlsrv_errors(), true));
    }

    // ============================================================
    // 3b. Load dan Parse Excel
    // ============================================================
    $spreadsheet = IOFactory::load($fileTmp);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();
    unset($rows[0]); // Hapus header (baris 1)

    // Daftar section production (13 section)
    $sections = [
        'cutting',
        'accessories',
        'crimping',
        'joint',
        'dipping',
        'soldering',
        'sub_assy',
        'fitting',
        'assembly',
        'electric_check',
        'trial_check',
        'quality_check',
        'packing'
    ];

    // Counter untuk tracking hasil import
    $totalRows = 0;
    $successRows = 0;
    $insertedRows = 0;
    $updatedRows = 0;
    $reopenedRows = 0; // Untuk track data CLOSED yang diupdate lagi

    // ============================================================
    // 3c. Loop Setiap Baris
    // ============================================================
    foreach ($rows as $rowIdx => $row) {
        // Skip jika baris kosong (semua kolom kosong)
        if (empty(array_filter($row))) continue;

        // ============================================================
        // VALIDASI DATA WAJIB
        // ============================================================
        if (empty($row[0]) || empty($row[1]) || empty($row[3])) {
            throw new Exception("Baris " . ($rowIdx + 2) . ": data wajib (segment/customer/part_number) tidak lengkap");
        }

        $totalRows++;

        // ============================================================
        // AMBIL DATA DARI EXCEL
        // ============================================================

        // Data tabel_event (Kolom A-K)
        $segment         = toUpper($row[0]);
        $customer        = toUpper($row[1]);
        $model           = toUpper($row[2] ?? '');
        $part_number     = toUpper($row[3]);
        $event_name      = toUpper($row[4] ?? '');
        $qty_prod        = (int)($row[5] ?? 0);
        $status_event    = !empty($row[6]) ? toUpper($row[6]) : 'FIX';
        $etd             = convertToSQLDate($row[7] ?? null);
        $eta             = convertToSQLDate($row[8] ?? null);
        $notes           = toUpper($row[9] ?? '');
        $status_delivery = !empty($row[10]) ? toUpper($row[10]) : 'OPEN';

        // Data production base (Kolom L-N)
        $qty_production  = (int)($row[11] ?? 0);
        $date_actual     = convertToSQLDate($row[12] ?? null);
        $noreg_import    = toUpper($row[13] ?? $noreg);

        // ============================================================
        // CEK APAKAH DATA SUDAH ADA
        // ============================================================
        $existingEvent = findExistingEvent($connection, $segment, $customer, $part_number);

        $isUpdate = false;
        $isReopen = false;
        $kode_event = null;

        if ($existingEvent) {
            $existingStatus = $existingEvent['status_delivery'];
            $kode_event = $existingEvent['kode_event'];

            // ============================================================
            // KASUS 1: DATA CLOSED DENGAN QTY PRODUCTION BARU → REOPEN
            // ============================================================
            if ($existingStatus === 'CLOSED' && $qty_production > 0) {
                $isUpdate = true;
                $isReopen = true;
                $status_delivery = 'OPEN'; // Reopen status delivery

                // Log untuk debugging
                error_log("Reopen event: {$kode_event} dengan qty_production: {$qty_production}");
            } else {
                // ============================================================
                // KASUS 2: UPDATE BIASA (OPEN atau CLOSED tanpa qty baru)
                // ============================================================
                $isUpdate = true;
                // Pertahankan status delivery yang ada, kecuali ada input baru
                if (!empty($row[10])) {
                    $status_delivery = toUpper($row[10]);
                } else {
                    $status_delivery = $existingStatus;
                }
            }

            // ============================================================
            // UPDATE TABLE_EVENT
            // ============================================================
            $sqlUpdate = "UPDATE tabel_event SET 
                model = ?, 
                event_name = ?, 
                qty_prod = ?, 
                status_event = ?, 
                etd = ?, 
                eta = ?, 
                notes = ?,
                status_delivery = ?,
                updated_at = GETDATE()
            WHERE kode_event = ?";

            $stmt = sqlsrv_query($connection, $sqlUpdate, [
                $model,
                $event_name,
                $qty_prod,
                $status_event,
                $etd,
                $eta,
                $notes,
                $status_delivery,
                $kode_event
            ]);

            if ($stmt === false) {
                throw new Exception("Gagal update tabel_event baris " . ($rowIdx + 2) . ": " . print_r(sqlsrv_errors(), true));
            }
        } else {
            // ============================================================
            // KASUS 3: INSERT DATA BARU
            // ============================================================
            $sqlInsert = "
                INSERT INTO tabel_event
                    (segment, customer, model, part_number, event_name, qty_prod,
                     status_event, etd, eta, notes, status_delivery, created_at)
                OUTPUT INSERTED.id
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, GETDATE())";

            $stmt = sqlsrv_query($connection, $sqlInsert, [
                $segment,
                $customer,
                $model,
                $part_number,
                $event_name,
                $qty_prod,
                $status_event,
                $etd,
                $eta,
                $notes,
                $status_delivery
            ]);

            if ($stmt === false) {
                throw new Exception("Gagal insert tabel_event baris " . ($rowIdx + 2) . ": " . print_r(sqlsrv_errors(), true));
            }

            // Ambil ID yang baru diinsert
            $insertRow  = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
            $insertId   = $insertRow['id'];

            // Generate kode_event
            $kode_event = generateKodeEvent($segment, $customer, $insertId);

            // Update kode_event
            sqlsrv_query($connection, "UPDATE tabel_event SET kode_event = ? WHERE id = ?", [$kode_event, $insertId]);
        }

        // ============================================================
        // 3d. PROSES PRODUCTION_TRACKING
        // ============================================================

        // ============================================================
        // HITUNG BALANCE STOCK
        // ============================================================
        $balance_stock = ($qty_production > $qty_prod) ? ($qty_production - $qty_prod) : 0;

        // ============================================================
        // HITUNG TOTAL CYCLE TIME
        // ============================================================
        $total_cycle_time = 0;
        $colOffset = 14; // Kolom O = index 14 (setelah N)
        foreach ($sections as $sec) {
            $cycleTime = isset($row[$colOffset + 3]) ? (float)$row[$colOffset + 3] : 0;
            $total_cycle_time += $cycleTime;
            $colOffset += 5; // Setiap section 5 kolom
        }

        // ============================================================
        // HITUNG PROGRESS TRIAL
        // ============================================================
        $completed = 0;
        $totalActive = 0;

        $colOffset = 14;
        foreach ($sections as $sec) {
            $status = isset($row[$colOffset]) ? (int)$row[$colOffset] : 0;

            // Validasi status (harus 0, 1, atau 2)
            if (!in_array($status, [0, 1, 2])) {
                throw new Exception("Status step '$sec' harus 0, 1, atau 2, mendapatkan: $status");
            }

            // Status 1 = ACTIVE, 2 = DONE
            if ($status === 1 || $status === 2) {
                $totalActive++;
                if ($status === 2) {
                    $completed++;
                }
            }

            $colOffset += 5;
        }

        // Progress Trial = (completed / total active) * 100
        $progressTrial = ($totalActive > 0)
            ? round(($completed / $totalActive) * 100, 2)
            : 0;

        // ============================================================
        // HITUNG QTY PROGRESS
        // ============================================================
        $qtyProgress = ($qty_prod > 0)
            ? min(100, round(($qty_production / $qty_prod) * 100, 2))
            : 0;

        // ============================================================
        // HITUNG PROGRESS DELIVERY (50% Trial + 50% Qty)
        // ============================================================
        $progressDelivery = round(($progressTrial * 0.5) + ($qtyProgress * 0.5), 2);

        // ============================================================
        // Siapkan Data Production
        // ============================================================
        $productionData = [
            'segment'           => $segment,
            'qty_production'    => $qty_production,
            'date_actual'       => $date_actual,
            'balance_stock'     => $balance_stock,
            'noreg'             => $noreg_import,
            'kode_event'        => $kode_event,
            'total_cycle_time'  => $total_cycle_time,
            'progres_delivery'  => $progressDelivery,
        ];

        // ============================================================
        // Ambil Data Section (status, date_planned, date_actual, cycle_time, nama)
        // ============================================================
        $colOffset = 14;
        foreach ($sections as $sec) {
            $productionData["{$sec}_status"]       = isset($row[$colOffset])     ? (int)$row[$colOffset] : 0;
            $productionData["{$sec}_date_planned"] = convertToSQLDate($row[$colOffset + 1] ?? null);
            $productionData["{$sec}_date_actual"]  = convertToSQLDate($row[$colOffset + 2] ?? null);
            $productionData["{$sec}_cycle_time"]   = isset($row[$colOffset + 3]) ? (float)$row[$colOffset + 3] : null;
            $productionData["{$sec}_nama"]         = toUpper($row[$colOffset + 4] ?? null);
            $colOffset += 5;
        }

        // ============================================================
        // UPSERT PRODUCTION_TRACKING
        // ============================================================
        $existingTracking = null;
        $checkTrackingSql = "SELECT TOP 1 id FROM production_tracking 
                           WHERE kode_event = ? 
                           ORDER BY created_at DESC";

        $stmtCheck = sqlsrv_query($connection, $checkTrackingSql, [$kode_event]);
        if ($stmtCheck && $existingTrack = sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC)) {
            $existingTracking = $existingTrack;
        }

        if ($existingTracking && $isUpdate) {
            // ============================================================
            // UPDATE EXISTING PRODUCTION_TRACKING
            // ============================================================
            $updateSets = [];
            $updateParams = [];

            foreach ($productionData as $key => $value) {
                if ($key !== 'kode_event') {
                    $updateSets[] = "$key = ?";
                    $updateParams[] = $value;
                }
            }

            $updateParams[] = $kode_event;

            $sqlUpdateProd = "UPDATE production_tracking SET " .
                implode(', ', $updateSets) .
                ", updated_at = GETDATE() WHERE kode_event = ?";

            $stmtProd = sqlsrv_query($connection, $sqlUpdateProd, $updateParams);
            if ($stmtProd === false) {
                throw new Exception("Gagal update production_tracking (kode_event: $kode_event): " . print_r(sqlsrv_errors(), true));
            }
        } else {
            // ============================================================
            // INSERT NEW PRODUCTION_TRACKING
            // ============================================================
            $cols         = implode(', ', array_keys($productionData));
            $placeholders = rtrim(str_repeat('?,', count($productionData)), ',');
            $sqlInsertProd = "INSERT INTO production_tracking ($cols, created_at) VALUES ($placeholders, GETDATE())";

            $stmtProd = sqlsrv_query($connection, $sqlInsertProd, array_values($productionData));
            if ($stmtProd === false) {
                throw new Exception("Gagal insert production_tracking (kode_event: $kode_event): " . print_r(sqlsrv_errors(), true));
            }
        }

        // ============================================================
        // UPDATE PROGRESS DI TABLE_EVENT
        // ============================================================
        sqlsrv_query(
            $connection,
            "UPDATE tabel_event SET progress = ? WHERE kode_event = ?",
            [$progressTrial, $kode_event]
        );

        // ============================================================
        // 3e. EVALUASI STATUS CLOSED & PERFORMANCE
        // ============================================================
        $isClosed = ($progressDelivery >= 100);

        if ($isClosed) {
            // ============================================================
            // CLOSED: Set status_delivery = CLOSED
            // ============================================================
            sqlsrv_query($connection, "UPDATE tabel_event SET status_delivery = 'CLOSED' WHERE kode_event = ?", [$kode_event]);

            // ============================================================
            // SET DATE_ACTUAL (jika kosong, pakai hari ini)
            // ============================================================
            $actualStr = null;
            if ($date_actual) {
                if (is_object($date_actual)) {
                    $actualStr = $date_actual->format('Y-m-d');
                } elseif (is_string($date_actual)) {
                    $actualStr = date('Y-m-d', strtotime($date_actual));
                }
            }

            // Format ETD
            $etdStr = null;
            if ($etd) {
                if (is_object($etd)) {
                    $etdStr = $etd->format('Y-m-d');
                } elseif (is_string($etd)) {
                    $etdStr = date('Y-m-d', strtotime($etd));
                }
            }

            // Jika date_actual masih kosong saat CLOSED, isi otomatis hari ini
            if (!$actualStr) {
                $actualStr = date('Y-m-d');
                sqlsrv_query($connection, "UPDATE production_tracking SET date_actual = ? WHERE kode_event = ?", [$actualStr, $kode_event]);
            }

            // ============================================================
            // HITUNG STATUS PERFORMANCE (FASTER/DELAY/ON SCHEDULE)
            // ============================================================
            if ($actualStr && $etdStr) {
                if ($actualStr < $etdStr) {
                    $performanceStatus = 'FASTER';
                } elseif ($actualStr > $etdStr) {
                    $performanceStatus = 'DELAY';
                } else {
                    $performanceStatus = 'ON SCHEDULE';
                }
                sqlsrv_query($connection, "UPDATE tabel_event SET status_performance = ? WHERE kode_event = ?", [$performanceStatus, $kode_event]);
            }
        } else {
            // ============================================================
            // PROGRESS < 100%: Pastikan status OPEN
            // ============================================================
            sqlsrv_query($connection, "UPDATE tabel_event SET status_delivery = 'OPEN' WHERE kode_event = ?", [$kode_event]);

            // Biarkan status_performance tetap ada (jangan di-null kan)
            // Karena mungkin sebelumnya sudah CLOSED dan punya performance record
        }

        // ============================================================
        // 3f. INCREMENT COUNTERS
        // ============================================================
        if ($isReopen) {
            $reopenedRows++;
        } elseif ($isUpdate) {
            $updatedRows++;
        } else {
            $insertedRows++;
        }
        $successRows++;
    }

    // ============================================================
    // 4. COMMIT TRANSACTION
    // ============================================================
    sqlsrv_commit($connection);

    // ============================================================
    // 5. RESPONSE
    // ============================================================
    $message = "Import berhasil! Total: $successRows baris";
    if ($reopenedRows > 0) {
        $message .= " (termasuk $reopenedRows data yang direopen dari status CLOSED)";
    }

    echo json_encode([
        'success' => true,
        'message' => $message,
        'detail' => [
            'total' => $successRows,
            'inserted' => $insertedRows,
            'updated' => $updatedRows,
            'reopened' => $reopenedRows
        ]
    ]);
} catch (Exception $e) {
    // ============================================================
    // ERROR HANDLING: Rollback transaksi
    // ============================================================
    if ($connection) sqlsrv_rollback($connection);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
