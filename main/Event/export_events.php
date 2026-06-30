<?php

/**
 * ============================================================
 * EXPORT PRODUCTION DATA TO EXCEL
 * ============================================================
 * 
 * File ini digunakan untuk mengekspor data production ke
 * format Excel (.xlsx) dengan struktur yang sama dengan template
 * yang digunakan untuk import.
 * 
 * Fitur:
 * - Export data event (tabel_event)
 * - Export data production tracking (production_tracking)
 * - Auto format style (header, borders, colors)
 * - Auto format dates, numbers, decimals
 * - Include legend/keterangan di bagian bawah
 * 
 * @package ExportModule
 * @author [Your Name]
 * @version 1.0
 */

require_once '../../helper/connection.php';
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
header('Content-Disposition: attachment; filename="export_production_data_' . date('Y-m-d') . '.xlsx"');
header('Cache-Control: max-age=0');

// ============================================================
// 2. INISIALISASI SPREADSHEET
// ============================================================
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Data Production');

// ============================================================
// 3. DEFINE HEADERS (SAMA DENGAN TEMPLATE IMPORT)
// ============================================================

/**
 * Header untuk data event (Kolom A-K)
 * Kolom dengan * adalah wajib diisi (required)
 */
$eventHeaders = [
    'A' => 'segment*',          // Wajib
    'B' => 'customer*',         // Wajib
    'C' => 'model',
    'D' => 'part_number*',      // Wajib
    'E' => 'event_name',
    'F' => 'qty_prod',
    'G' => 'status_event',
    'H' => 'etd',
    'I' => 'eta',
    'J' => 'notes',
    'K' => 'status_delivery'
];

/**
 * Header untuk data production dasar (Kolom L-N)
 */
$productionBaseHeaders = [
    'L' => 'qty_production',
    'M' => 'date_actual',
    'N' => 'noreg'
];

/**
 * 13 Section Production (masing-masing 5 kolom)
 * Format: status, date_planned, date_actual, cycle_time, nama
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

// Gabungkan semua header ke dalam satu array
$allHeaders = [];
$nextCol = 'A';

// Event headers (A-K)
foreach ($eventHeaders as $col => $header) {
    $allHeaders[$col] = $header;
    $nextCol = $col;
}

// Production base headers (L-N)
foreach ($productionBaseHeaders as $col => $header) {
    $allHeaders[$col] = $header;
    $nextCol = $col;
}

// Section headers (O - seterusnya)
$colAfterN = 'O'; // Kolom setelah N
foreach ($sections as $sectionName => $fields) {
    foreach ($fields as $fieldKey => $fieldName) {
        $allHeaders[$colAfterN] = $fieldName;
        $colAfterN++;
    }
}

// ============================================================
// 4. AMBIL DATA DARI DATABASE
// ============================================================

/**
 * Query untuk mengambil data terbaru:
 * - Event dengan status_delivery = 'OPEN'
 * - JOIN dengan production_tracking
 * - Urutkan berdasarkan created_at DESC (terbaru di atas)
 */
$sql = "SELECT 
            e.segment,
            e.customer,
            e.model,
            e.part_number,
            e.event_name,
            e.qty_prod,
            e.status_event,
            e.etd,
            e.eta,
            e.notes,
            e.status_delivery,
            p.qty_production,
            p.date_actual,
            p.noreg,
            p.cutting_status,
            p.cutting_date_planned,
            p.cutting_date_actual,
            p.cutting_cycle_time,
            p.cutting_nama,
            p.accessories_status,
            p.accessories_date_planned,
            p.accessories_date_actual,
            p.accessories_cycle_time,
            p.accessories_nama,
            p.crimping_status,
            p.crimping_date_planned,
            p.crimping_date_actual,
            p.crimping_cycle_time,
            p.crimping_nama,
            p.joint_status,
            p.joint_date_planned,
            p.joint_date_actual,
            p.joint_cycle_time,
            p.joint_nama,
            p.dipping_status,
            p.dipping_date_planned,
            p.dipping_date_actual,
            p.dipping_cycle_time,
            p.dipping_nama,
            p.soldering_status,
            p.soldering_date_planned,
            p.soldering_date_actual,
            p.soldering_cycle_time,
            p.soldering_nama,
            p.sub_assy_status,
            p.sub_assy_date_planned,
            p.sub_assy_date_actual,
            p.sub_assy_cycle_time,
            p.sub_assy_nama,
            p.fitting_status,
            p.fitting_date_planned,
            p.fitting_date_actual,
            p.fitting_cycle_time,
            p.fitting_nama,
            p.assembly_status,
            p.assembly_date_planned,
            p.assembly_date_actual,
            p.assembly_cycle_time,
            p.assembly_nama,
            p.electric_check_status,
            p.electric_check_date_planned,
            p.electric_check_date_actual,
            p.electric_check_cycle_time,
            p.electric_check_nama,
            p.trial_check_status,
            p.trial_check_date_planned,
            p.trial_check_date_actual,
            p.trial_check_cycle_time,
            p.trial_check_nama,
            p.quality_check_status,
            p.quality_check_date_planned,
            p.quality_check_date_actual,
            p.quality_check_cycle_time,
            p.quality_check_nama,
            p.packing_status,
            p.packing_date_planned,
            p.packing_date_actual,
            p.packing_cycle_time,
            p.packing_nama
        FROM tabel_event e
        LEFT JOIN production_tracking p ON e.kode_event = p.kode_event
        WHERE e.status_delivery = 'OPEN'
        ORDER BY e.created_at DESC";

$stmt = sqlsrv_query($connection, $sql);

if ($stmt === false) {
    die('Error query: ' . print_r(sqlsrv_errors(), true));
}

// ============================================================
// 5. SET HEADER STYLE
// ============================================================

$headerRow = 1;
foreach ($allHeaders as $col => $header) {
    $sheet->setCellValue($col . $headerRow, $header);
}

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
        'startColor' => ['rgb' => '4472C4']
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

$sheet->getStyle('A1:' . $colAfterN . '1')->applyFromArray($headerStyle);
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
// 6. ISI DATA
// ============================================================

$row = 2;
$dataCount = 0;

while ($data = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $colIdx = 'A';

    // ============================================================
    // 6a. Event Data (A-K)
    // ============================================================
    $eventFields = [
        'segment',
        'customer',
        'model',
        'part_number',
        'event_name',
        'qty_prod',
        'status_event',
        'etd',
        'eta',
        'notes',
        'status_delivery'
    ];

    foreach ($eventFields as $field) {
        $value = $data[$field];

        // Format tanggal untuk ETD dan ETA
        if (in_array($field, ['etd', 'eta']) && $value !== null) {
            if (is_object($value)) {
                $value = $value->format('Y-m-d');
            } elseif (is_string($value)) {
                $value = date('Y-m-d', strtotime($value));
            }
        }

        $sheet->setCellValue($colIdx . $row, $value);
        $colIdx++;
    }

    // ============================================================
    // 6b. Production Base Data (L-N)
    // ============================================================
    $baseFields = ['qty_production', 'date_actual', 'noreg'];
    foreach ($baseFields as $field) {
        $value = $data[$field];

        // Format tanggal untuk date_actual
        if ($field === 'date_actual' && $value !== null) {
            if (is_object($value)) {
                $value = $value->format('Y-m-d');
            } elseif (is_string($value)) {
                $value = date('Y-m-d', strtotime($value));
            }
        }

        $sheet->setCellValue($colIdx . $row, $value);
        $colIdx++;
    }

    // ============================================================
    // 6c. Section Data (O - seterusnya)
    // ============================================================
    $sectionFields = [
        'cutting_status',
        'cutting_date_planned',
        'cutting_date_actual',
        'cutting_cycle_time',
        'cutting_nama',
        'accessories_status',
        'accessories_date_planned',
        'accessories_date_actual',
        'accessories_cycle_time',
        'accessories_nama',
        'crimping_status',
        'crimping_date_planned',
        'crimping_date_actual',
        'crimping_cycle_time',
        'crimping_nama',
        'joint_status',
        'joint_date_planned',
        'joint_date_actual',
        'joint_cycle_time',
        'joint_nama',
        'dipping_status',
        'dipping_date_planned',
        'dipping_date_actual',
        'dipping_cycle_time',
        'dipping_nama',
        'soldering_status',
        'soldering_date_planned',
        'soldering_date_actual',
        'soldering_cycle_time',
        'soldering_nama',
        'sub_assy_status',
        'sub_assy_date_planned',
        'sub_assy_date_actual',
        'sub_assy_cycle_time',
        'sub_assy_nama',
        'fitting_status',
        'fitting_date_planned',
        'fitting_date_actual',
        'fitting_cycle_time',
        'fitting_nama',
        'assembly_status',
        'assembly_date_planned',
        'assembly_date_actual',
        'assembly_cycle_time',
        'assembly_nama',
        'electric_check_status',
        'electric_check_date_planned',
        'electric_check_date_actual',
        'electric_check_cycle_time',
        'electric_check_nama',
        'trial_check_status',
        'trial_check_date_planned',
        'trial_check_date_actual',
        'trial_check_cycle_time',
        'trial_check_nama',
        'quality_check_status',
        'quality_check_date_planned',
        'quality_check_date_actual',
        'quality_check_cycle_time',
        'quality_check_nama',
        'packing_status',
        'packing_date_planned',
        'packing_date_actual',
        'packing_cycle_time',
        'packing_nama'
    ];

    foreach ($sectionFields as $field) {
        $value = $data[$field];

        // Format tanggal untuk date_planned dan date_actual
        if ((strpos($field, 'date_planned') !== false || strpos($field, 'date_actual') !== false) && $value !== null) {
            if (is_object($value)) {
                $value = $value->format('Y-m-d');
            } elseif (is_string($value)) {
                $value = date('Y-m-d', strtotime($value));
            }
        }

        $sheet->setCellValue($colIdx . $row, $value);
        $colIdx++;
    }

    // ============================================================
    // 6d. Style untuk data row
    // ============================================================
    $dataStyle = [
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'CCCCCC'] // Abu-abu
            ]
        ]
    ];
    $sheet->getStyle('A' . $row . ':' . $colAfterN . $row)->applyFromArray($dataStyle);

    $row++;
    $dataCount++;
}

// ============================================================
// 7. FORMAT KOLOM
// ============================================================

// Auto size untuk semua kolom
foreach (range('A', $colAfterN) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Set lebar khusus untuk beberapa kolom
$sheet->getColumnDimension('J')->setWidth(30);  // Notes
$sheet->getColumnDimension('H')->setWidth(15);  // ETD
$sheet->getColumnDimension('I')->setWidth(15);  // ETA

// Format tanggal untuk kolom tertentu
$dateColumns = ['H', 'I', 'M']; // ETD, ETA, date_actual
foreach ($dateColumns as $col) {
    for ($r = 2; $r < $row; $r++) {
        if ($sheet->getCell($col . $r)->getValue() !== null) {
            $sheet->getStyle($col . $r)
                ->getNumberFormat()
                ->setFormatCode('yyyy-mm-dd');
        }
    }
}

// Format angka (tanpa desimal)
$numberColumns = ['F', 'L']; // qty_prod, qty_production
foreach ($numberColumns as $col) {
    for ($r = 2; $r < $row; $r++) {
        if (is_numeric($sheet->getCell($col . $r)->getValue())) {
            $sheet->getStyle($col . $r)
                ->getNumberFormat()
                ->setFormatCode('#,##0');
        }
    }
}

// Format desimal (2 digit) untuk cycle_time
foreach ($allHeaders as $col => $header) {
    if (strpos($header, 'cycle_time') !== false) {
        for ($r = 2; $r < $row; $r++) {
            if (is_numeric($sheet->getCell($col . $r)->getValue())) {
                $sheet->getStyle($col . $r)
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00');
            }
        }
    }
}

// ============================================================
// 8. KETERANGAN DI BAWAH
// ============================================================

$noteRow = $row + 2;
$sheet->setCellValue('A' . $noteRow, 'Keterangan:');
$sheet->setCellValue('A' . ($noteRow + 1), '• Total data: ' . $dataCount . ' baris');
$sheet->setCellValue('A' . ($noteRow + 2), '• Kolom dengan tanda * WAJIB diisi');
$sheet->setCellValue('A' . ($noteRow + 3), '• Status: 0 = Belum, 1 = Selesai');
$sheet->setCellValue('A' . ($noteRow + 4), '• Format tanggal: YYYY-MM-DD');

// Style untuk keterangan
$sheet->getStyle('A' . $noteRow . ':A' . ($noteRow + 4))
    ->getFont()
    ->setSize(9)
    ->setItalic(true);

// ============================================================
// 9. FREEZE PANE
// ============================================================
// Bekukan baris pertama (header) dan kolom pertama
$sheet->freezePane('A2');

// ============================================================
// 10. SIMPAN FILE DAN KIRIM KE BROWSER
// ============================================================
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
