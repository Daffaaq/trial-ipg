<?php

/**
 * ============================================================
 * TEMPLATE IMPORT PRODUCTION DATA
 * ============================================================
 * 
 * File ini digunakan untuk mendownload template Excel yang
 * akan digunakan untuk import data production.
 * 
 * Struktur template:
 * - Baris 1: Header (sama dengan struktur database)
 * - Baris 2: Contoh data (untuk panduan)
 * - Baris 3-100: Area kosong untuk input data
 * 
 * Fitur Template:
 * - Header dengan background biru
 * - Kolom wajib (*) dengan background merah muda
 * - Contoh data dengan background hijau muda
 * - Format tanggal otomatis (YYYY-MM-DD)
 * - Format angka otomatis
 * - Keterangan di bagian bawah
 * 
 * @package ImportModule
 * @author [Your Name]
 * @version 1.0
 */

require_once '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

// ============================================================
// 1. HEADER UNTUK DOWNLOAD
// ============================================================
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="template_import_production.xlsx"');
header('Cache-Control: max-age=0');

// ============================================================
// 2. INISIALISASI SPREADSHEET
// ============================================================
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Template Import');

// ============================================================
// 3. DEFINE HEADERS
// ============================================================

/**
 * Header untuk data event (Kolom A-K)
 * Kolom dengan tanda * adalah WAJIB diisi
 */
$eventHeaders = [
    'A' => 'segment*',          // Wajib - Segment/Divisi
    'B' => 'customer*',         // Wajib - Nama Customer
    'C' => 'model',             // Model produk
    'D' => 'part_number*',      // Wajib - Nomor Part
    'E' => 'event_name',        // Nama Event
    'F' => 'qty_prod',          // Quantity Produksi
    'G' => 'status_event',      // Status Event (FIX, URGENT, dll)
    'H' => 'etd',               // Estimated Time of Delivery (Target)
    'I' => 'eta',               // Estimated Time of Arrival (Aktual)
    'J' => 'notes',             // Catatan/Keterangan
    'K' => 'status_delivery'    // Status Delivery (OPEN/CLOSED)
];

/**
 * Header untuk data production dasar (Kolom L-N)
 */
$productionBaseHeaders = [
    'L' => 'qty_production',    // Quantity yang sudah diproduksi
    'M' => 'date_actual',       // Tanggal aktual produksi
    'N' => 'noreg'              // Nomor Register / User
];

/**
 * 13 Section Production (masing-masing 5 kolom)
 * Setiap section memiliki:
 * - status: 0=Belum, 1=Selesai
 * - date_planned: Tanggal rencana
 * - date_actual: Tanggal aktual
 * - cycle_time: Waktu siklus (dalam menit/detik)
 * - nama: Nama operator/pic
 */
$sections = [
    'cutting' => [
        'status' => 'cutting_status',
        'date_planned' => 'cutting_date_planned',
        'date_actual' => 'cutting_date_actual',
        'cycle_time' => 'cutting_cycle_time',
        'nama' => 'cutting_nama'
    ],
    'accessories' => [
        'status' => 'accessories_status',
        'date_planned' => 'accessories_date_planned',
        'date_actual' => 'accessories_date_actual',
        'cycle_time' => 'accessories_cycle_time',
        'nama' => 'accessories_nama'
    ],
    'crimping' => [
        'status' => 'crimping_status',
        'date_planned' => 'crimping_date_planned',
        'date_actual' => 'crimping_date_actual',
        'cycle_time' => 'crimping_cycle_time',
        'nama' => 'crimping_nama'
    ],
    'joint' => [
        'status' => 'joint_status',
        'date_planned' => 'joint_date_planned',
        'date_actual' => 'joint_date_actual',
        'cycle_time' => 'joint_cycle_time',
        'nama' => 'joint_nama'
    ],
    'dipping' => [
        'status' => 'dipping_status',
        'date_planned' => 'dipping_date_planned',
        'date_actual' => 'dipping_date_actual',
        'cycle_time' => 'dipping_cycle_time',
        'nama' => 'dipping_nama'
    ],
    'soldering' => [
        'status' => 'soldering_status',
        'date_planned' => 'soldering_date_planned',
        'date_actual' => 'soldering_date_actual',
        'cycle_time' => 'soldering_cycle_time',
        'nama' => 'soldering_nama'
    ],
    'sub_assy' => [
        'status' => 'sub_assy_status',
        'date_planned' => 'sub_assy_date_planned',
        'date_actual' => 'sub_assy_date_actual',
        'cycle_time' => 'sub_assy_cycle_time',
        'nama' => 'sub_assy_nama'
    ],
    'fitting' => [
        'status' => 'fitting_status',
        'date_planned' => 'fitting_date_planned',
        'date_actual' => 'fitting_date_actual',
        'cycle_time' => 'fitting_cycle_time',
        'nama' => 'fitting_nama'
    ],
    'assembly' => [
        'status' => 'assembly_status',
        'date_planned' => 'assembly_date_planned',
        'date_actual' => 'assembly_date_actual',
        'cycle_time' => 'assembly_cycle_time',
        'nama' => 'assembly_nama'
    ],
    'electric_check' => [
        'status' => 'electric_check_status',
        'date_planned' => 'electric_check_date_planned',
        'date_actual' => 'electric_check_date_actual',
        'cycle_time' => 'electric_check_cycle_time',
        'nama' => 'electric_check_nama'
    ],
    'trial_check' => [
        'status' => 'trial_check_status',
        'date_planned' => 'trial_check_date_planned',
        'date_actual' => 'trial_check_date_actual',
        'cycle_time' => 'trial_check_cycle_time',
        'nama' => 'trial_check_nama'
    ],
    'quality_check' => [
        'status' => 'quality_check_status',
        'date_planned' => 'quality_check_date_planned',
        'date_actual' => 'quality_check_date_actual',
        'cycle_time' => 'quality_check_cycle_time',
        'nama' => 'quality_check_nama'
    ],
    'packing' => [
        'status' => 'packing_status',
        'date_planned' => 'packing_date_planned',
        'date_actual' => 'packing_date_actual',
        'cycle_time' => 'packing_cycle_time',
        'nama' => 'packing_nama'
    ]
];

// ============================================================
// 4. GABUNGKAN SEMUA HEADER
// ============================================================

$allHeaders = [];
$currentCol = 'A';

// Event headers (A-K)
foreach ($eventHeaders as $col => $header) {
    $allHeaders[$col] = $header;
    $currentCol = $col;
}

// Production base headers (L-N)
foreach ($productionBaseHeaders as $col => $header) {
    $allHeaders[$col] = $header;
    $currentCol = $col;
}

// Section headers (O - seterusnya)
$nextCol = 'O';
foreach ($sections as $sectionName => $fields) {
    foreach ($fields as $fieldKey => $fieldName) {
        $allHeaders[$nextCol] = $fieldName;
        $nextCol++;
    }
}

// ============================================================
// 5. SET HEADER ROW
// ============================================================

$headerRow = 1;
foreach ($allHeaders as $col => $header) {
    $sheet->setCellValue($col . $headerRow, $header);
}

// ============================================================
// 6. STYLE HEADER
// ============================================================

/**
 * Style untuk header:
 * - Bold, putih, ukuran 11
 * - Background biru (#4472C4)
 * - Center alignment
 * - Wrap text
 * - Border all around
 */
$headerStyle = [
    'font' => [
        'bold' => true,
        'color' => ['rgb' => 'FFFFFF'],
        'size' => 11
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => '4472C4'] // Biru
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER,
        'wrapText' => true
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => '000000']
        ]
    ]
];

$sheet->getStyle('A1:' . $nextCol . '1')->applyFromArray($headerStyle);
$sheet->getRowDimension(1)->setRowHeight(40);

/**
 * Warna khusus untuk kolom wajib (background merah muda)
 * Kolom wajib: A (segment), B (customer), D (part_number)
 */
$requiredColumns = ['A', 'B', 'D'];
foreach ($requiredColumns as $col) {
    $sheet->getStyle($col . '1')
        ->getFill()
        ->setFillType(Fill::FILL_SOLID)
        ->getStartColor()
        ->setRGB('FF6B6B'); // Merah muda
}

// ============================================================
// 7. CONTOH DATA (Baris 2)
// ============================================================

$exampleRow = 2;

// Contoh data event
$exampleData = [
    'A' => 'CONSUMER',          // segment - Contoh segment
    'B' => 'TOYOTA',            // customer - Contoh customer
    'C' => 'AVANZA',            // model - Contoh model
    'D' => 'PART-001',          // part_number - Contoh part number
    'E' => 'PRODUCTION-JAN',    // event_name - Contoh event
    'F' => 1000,                // qty_prod - Quantity target
    'G' => 'FIX',               // status_event - Status event
    'H' => '2026-01-15',        // etd - Target date (YYYY-MM-DD)
    'I' => '2026-01-20',        // eta - Actual date (YYYY-MM-DD)
    'J' => 'URGENT',            // notes - Catatan
    'K' => 'OPEN'               // status_delivery - Status delivery
];

// Contoh data production base
$exampleBaseData = [
    'L' => 500,                 // qty_production - Quantity yang sudah diproduksi
    'M' => '2026-01-10',        // date_actual - Tanggal aktual produksi
    'N' => 'USER001'            // noreg - Nomor register
];

// Contoh data section (semua status = 1 = Selesai)
$exampleSectionData = [];
foreach ($sections as $sectionName => $fields) {
    $exampleSectionData[] = 1;              // status (0=Belum, 1=Selesai)
    $exampleSectionData[] = '2026-01-01';   // date_planned - Rencana
    $exampleSectionData[] = '2026-01-05';   // date_actual - Aktual
    $exampleSectionData[] = 120.5;          // cycle_time - Waktu siklus (contoh: 120.5 menit)
    $exampleSectionData[] = 'OPERATOR A';   // nama - Nama operator
}

// Gabungkan semua contoh data
$allExampleData = array_merge(
    array_values($exampleData),
    array_values($exampleBaseData),
    $exampleSectionData
);

// Set nilai ke sheet
$colLetters = array_keys($allHeaders);
foreach ($colLetters as $idx => $col) {
    if (isset($allExampleData[$idx])) {
        $sheet->setCellValue($col . $exampleRow, $allExampleData[$idx]);
    }
}

/**
 * Style untuk contoh data:
 * - Background hijau muda (#E2EFDA)
 * - Border tipis abu-abu
 */
$exampleStyle = [
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'E2EFDA'] // Hijau muda
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => '999999'] // Abu-abu
        ]
    ]
];
$sheet->getStyle('A2:' . $nextCol . '2')->applyFromArray($exampleStyle);

// ============================================================
// 8. BARIS KOSONG UNTUK INPUT (Baris 3-100)
// ============================================================

$emptyRowStart = 3;
$emptyRowEnd = 100; // Sediakan 98 baris kosong untuk input data

for ($row = $emptyRowStart; $row <= $emptyRowEnd; $row++) {
    // Kosongkan semua sel
    foreach ($allHeaders as $col => $header) {
        $sheet->setCellValue($col . $row, '');
    }

    // Beri border tipis untuk area input
    $sheet->getStyle('A' . $row . ':' . $nextCol . $row)->applyFromArray([
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'CCCCCC'] // Abu-abu muda
            ]
        ]
    ]);
}

// ============================================================
// 9. FORMAT KOLOM
// ============================================================

// Auto size untuk semua kolom (menyesuaikan dengan lebar konten)
foreach (range('A', $nextCol) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Set lebar khusus untuk beberapa kolom
$sheet->getColumnDimension('J')->setWidth(30); // Notes - lebih lebar
$sheet->getColumnDimension('H')->setWidth(15); // ETD
$sheet->getColumnDimension('I')->setWidth(15); // ETA

/**
 * Format tanggal untuk kolom tertentu
 * Format: YYYY-MM-DD
 */
$dateColumns = ['H', 'I', 'M']; // ETD, ETA, date_actual
foreach ($dateColumns as $col) {
    for ($row = 2; $row <= $emptyRowEnd; $row++) {
        $sheet->getStyle($col . $row)
            ->getNumberFormat()
            ->setFormatCode('yyyy-mm-dd');
    }
}

/**
 * Format angka (tanpa desimal) untuk kolom quantity
 * Format: #,##0 (contoh: 1,000)
 */
$numberColumns = ['F', 'L']; // qty_prod, qty_production
foreach ($numberColumns as $col) {
    for ($row = 2; $row <= $emptyRowEnd; $row++) {
        $sheet->getStyle($col . $row)
            ->getNumberFormat()
            ->setFormatCode('#,##0');
    }
}

/**
 * Format desimal (2 digit) untuk cycle_time
 * Format: #,##0.00 (contoh: 120.50)
 */
for ($row = 2; $row <= $emptyRowEnd; $row++) {
    foreach ($allHeaders as $col => $header) {
        if (strpos($header, 'cycle_time') !== false) {
            $sheet->getStyle($col . $row)
                ->getNumberFormat()
                ->setFormatCode('#,##0.00');
        }
    }
}

// ============================================================
// 10. KETERANGAN DI BAWAH
// ============================================================

$noteRow = $emptyRowEnd + 2;
$sheet->setCellValue('A' . $noteRow, '📌 Keterangan:');
$sheet->setCellValue('A' . ($noteRow + 1), '• Kolom dengan tanda * (segment, customer, part_number) WAJIB diisi');
$sheet->setCellValue('A' . ($noteRow + 2), '• Status: 0 = Belum dikerjakan, 1 = Selesai');
$sheet->setCellValue('A' . ($noteRow + 3), '• Format tanggal: YYYY-MM-DD (contoh: 2026-01-15)');
$sheet->setCellValue('A' . ($noteRow + 4), '• Data baris ke-2 adalah contoh, bisa dihapus sebelum import');
$sheet->setCellValue('A' . ($noteRow + 5), '• Maksimal 98 data per import (baris 3-100)');

// Style untuk keterangan (italic, ukuran 9)
$sheet->getStyle('A' . $noteRow . ':A' . ($noteRow + 5))
    ->getFont()
    ->setSize(9)
    ->setItalic(true);

// ============================================================
// 11. FREEZE PANE
// ============================================================
// Bekukan baris pertama (header) agar tetap terlihat saat scroll
$sheet->freezePane('A2');

// ============================================================
// 12. SIMPAN FILE DAN KIRIM KE BROWSER
// ============================================================
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
