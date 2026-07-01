<?php

/**
 * ============================================================
 * DASHBOARD API - VERSI SIMPLIFIED
 * ============================================================
 * 
 * FILE: dashboard.php
 * FUNGSI: API endpoint untuk dashboard monitoring
 * 
 * ENDPOINTS:
 *   ?action=get_cards          - Summary cards
 *   ?action=get_status_chart   - Open vs Close chart
 *   ?action=get_segment_chart  - Segment distribution
 *   ?action=get_monthly_chart  - Monthly trend
 *   ?action=get_alert_table    - Alert table
 *   ?action=get_all_dashboard  - All data (batch)
 *   ?action=get_performance    - KPI metrics
 *   ?action=get_event_detail&id=X - Detail event
 *   ?action=get_section_status&id=X - Section progress
 *   ?action=get_server_time    - Server time
 * ============================================================
 */

// ============================================================
// 1. KONEKSI & KONFIGURASI
// ============================================================
require_once '../../helper/connection.php';
header('Content-Type: application/json');
date_default_timezone_set('Asia/Jakarta');

// CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$action = $_GET['action'] ?? '';

// ============================================================
// 2. HELPER FUNCTIONS
// ============================================================

/** Query scalar (1 value) */
function getScalar($sql, $params = [], $col = 'total')
{
    global $connection;
    $stmt = sqlsrv_query($connection, $sql, $params);
    if (!$stmt) return 0;
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    return (int)($row[$col] ?? 0);
}

/** Query semua rows */
function getRows($sql, $params = [])
{
    global $connection;
    $stmt = sqlsrv_query($connection, $sql, $params);
    $rows = [];
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $rows[] = $row;
    }
    return $rows;
}

/** Query 1 row */
function getRow($sql, $params = [])
{
    $rows = getRows($sql, $params);
    return $rows[0] ?? [];
}

/** Format DateTime ke string */
function formatDate($val)
{
    return $val instanceof DateTime ? $val->format('Y-m-d H:i:s') : $val;
}

// ============================================================
// 3. DASHBOARD FUNCTIONS
// ============================================================

/**
 * CARDS - Summary cards
 */
function getCards()
{
    global $connection;

    $total = getScalar("SELECT COUNT(*) AS total FROM tabel_event");
    $open = getScalar("SELECT COUNT(*) AS total FROM tabel_event WHERE status_delivery = 'OPEN'");
    $sumAll = getScalar("SELECT ISNULL(SUM(qty_prod), 0) AS total FROM tabel_event");
    $sumOpen = getScalar("SELECT ISNULL(SUM(qty_prod), 0) AS total FROM tabel_event WHERE status_delivery = 'OPEN'");
    $sumClose = getScalar("SELECT ISNULL(SUM(qty_prod), 0) AS total FROM tabel_event WHERE status_delivery = 'CLOSED'");

    return [
        'total_project' => $total,
        'inprogress_total' => $open,
        'total_harner' => $sumAll,
        'harness_open' => $sumOpen,
        'harness_closed' => $sumClose,
    ];
}

/**
 * STATUS CHART - Open vs Close
 */
function getStatusChart()
{
    $open = getScalar("SELECT COUNT(*) AS total FROM tabel_event WHERE status_delivery = 'OPEN'");
    $close = getScalar("SELECT COUNT(*) AS total FROM tabel_event WHERE status_delivery = 'CLOSED'");

    return [
        'labels' => ['Open', 'Close'],
        'values' => [$open, $close],
        'colors' => ['#36a2eb', '#4bc0c0']
    ];
}

/**
 * SEGMENT CHART - Distribution per segment
 */
function getSegmentChart()
{
    $sql = "SELECT ISNULL(segment, 'Others') AS segment, COUNT(*) AS jumlah 
            FROM tabel_event 
            GROUP BY segment 
            ORDER BY jumlah DESC";
    $rows = getRows($sql);

    return [
        'labels' => array_column($rows, 'segment'),
        'values' => array_column($rows, 'jumlah')
    ];
}

/**
 * MONTHLY CHART - Trend per bulan
 */
function getMonthlyChart()
{
    $year = date('Y');
    $sql = "SELECT 
                MONTH(etd) AS bulan,
                SUM(CASE WHEN status_delivery = 'OPEN' THEN 1 ELSE 0 END) AS open_count,
                SUM(CASE WHEN status_delivery = 'CLOSED' THEN 1 ELSE 0 END) AS close_count
            FROM tabel_event 
            WHERE YEAR(etd) = ? 
            GROUP BY MONTH(etd) 
            ORDER BY MONTH(etd)";

    $rows = getRows($sql, [$year]);

    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $open = array_fill(0, 12, 0);
    $close = array_fill(0, 12, 0);

    foreach ($rows as $r) {
        $i = $r['bulan'] - 1;
        $open[$i] = (int)$r['open_count'];
        $close[$i] = (int)$r['close_count'];
    }

    return [
        'months' => $months,
        'open_data' => $open,
        'closed_data' => $close,
        'year' => $year
    ];
}

/**
 * ALERT TABLE - Project deadline <= 30 hari
 */
function getAlertTable()
{
    $sql = "SELECT 
                id, 
                customer AS project_code, 
                part_number AS project_name,
                etd AS deadline, 
                ISNULL(notes, '') AS notes, 
                ISNULL(progress, 0) AS progress,
                DATEDIFF(DAY, GETDATE(), etd) AS days_left,
                CASE
                    WHEN DATEDIFF(DAY, GETDATE(), etd) <= 0 THEN 'OVERDUE'
                    WHEN DATEDIFF(DAY, GETDATE(), etd) <= 3 THEN 'URGENT'
                    WHEN DATEDIFF(DAY, GETDATE(), etd) <= 5 THEN 'WARNING'
                    WHEN DATEDIFF(DAY, GETDATE(), etd) <= 7 THEN 'ALERT'
                    ELSE 'ON SCHEDULE'
                END AS status_type
            FROM tabel_event 
            WHERE status_delivery = 'OPEN' 
              AND DATEDIFF(DAY, GETDATE(), etd) <= 30 
            ORDER BY days_left ASC, etd ASC";

    $rows = getRows($sql);
    foreach ($rows as &$r) {
        $r['deadline'] = formatDate($r['deadline']);
        $r['progress'] = (int)$r['progress'];
        $r['days_left'] = (int)$r['days_left'];
    }

    return $rows;
}

/**
 * PERFORMANCE - KPI Metrics
 */
function getPerformance()
{
    global $connection;

    $total = getScalar("SELECT COUNT(*) AS total FROM tabel_event");
    $open = getScalar("SELECT COUNT(*) AS total FROM tabel_event WHERE status_delivery = 'OPEN'");
    $closed = getScalar("SELECT COUNT(*) AS total FROM tabel_event WHERE status_delivery = 'CLOSED'");

    // Hitung delay, faster, on_schedule
    $delay = $faster = $onSchedule = 0;

    // 1. Events with actual date
    $sql1 = "SELECT 
                SUM(CASE WHEN CAST(pt.date_actual AS DATE) > CAST(e.etd AS DATE) THEN 1 ELSE 0 END) AS delay,
                SUM(CASE WHEN CAST(pt.date_actual AS DATE) < CAST(e.etd AS DATE) THEN 1 ELSE 0 END) AS faster,
                SUM(CASE WHEN CAST(pt.date_actual AS DATE) = CAST(e.etd AS DATE) THEN 1 ELSE 0 END) AS on_schedule
            FROM production_tracking pt
            INNER JOIN tabel_event e ON e.kode_event = pt.kode_event
            WHERE pt.date_actual IS NOT NULL AND e.etd IS NOT NULL";
    $row = getRow($sql1);
    $delay += (int)($row['delay'] ?? 0);
    $faster += (int)($row['faster'] ?? 0);
    $onSchedule += (int)($row['on_schedule'] ?? 0);

    // 2. CLOSED events without actual date (fallback)
    $sql2 = "SELECT 
                SUM(CASE WHEN CAST(e.created_at AS DATE) > CAST(e.etd AS DATE) THEN 1 ELSE 0 END) AS delay,
                SUM(CASE WHEN CAST(e.created_at AS DATE) < CAST(e.etd AS DATE) THEN 1 ELSE 0 END) AS faster,
                SUM(CASE WHEN CAST(e.created_at AS DATE) = CAST(e.etd AS DATE) THEN 1 ELSE 0 END) AS on_schedule
            FROM tabel_event e
            LEFT JOIN production_tracking pt ON pt.kode_event = e.kode_event
            WHERE e.status_delivery = 'CLOSED' 
              AND e.etd IS NOT NULL 
              AND (pt.date_actual IS NULL OR pt.kode_event IS NULL)";
    $row = getRow($sql2);
    $delay += (int)($row['delay'] ?? 0);
    $faster += (int)($row['faster'] ?? 0);
    $onSchedule += (int)($row['on_schedule'] ?? 0);

    // 3. OPEN events with 100% progress
    $sql3 = "SELECT 
                SUM(CASE WHEN CAST(GETDATE() AS DATE) > CAST(e.etd AS DATE) THEN 1 ELSE 0 END) AS delay,
                SUM(CASE WHEN CAST(GETDATE() AS DATE) <= CAST(e.etd AS DATE) THEN 1 ELSE 0 END) AS on_schedule
            FROM tabel_event e
            WHERE e.status_delivery = 'OPEN' 
              AND ISNULL(e.progress, 0) = 100 
              AND e.etd IS NOT NULL";
    $row = getRow($sql3);
    $delay += (int)($row['delay'] ?? 0);
    $onSchedule += (int)($row['on_schedule'] ?? 0);

    // Calculate metrics
    $totalPerf = $delay + $faster + $onSchedule;
    $ketepatan = $totalPerf > 0 ? (int)round(($faster + $onSchedule) / $totalPerf * 100) : 0;
    $produktivitas = $closed > 0 ? (int)round(($faster + $onSchedule) / $closed * 100) : $ketepatan;
    $perfIndex = (int)round(($ketepatan + $produktivitas + $ketepatan) / 3);

    // Average lead time
    // Inisialisasi awal untuk 3 indikator data
    $avgClosed   = 0;
    $avgOpen     = 0;
    $avgAll      = 0;

    // Query tunggal untuk menarik 3 metrik analisis lead time sekaligus
    $sqlAvg = "WITH ProjectDates AS (
    SELECT 
        pt.kode_event,
        e.status_delivery, -- Kita ambil statusnya untuk filter agregasi di bawah
        
        -- 1. Cari TANGGAL MULAI dinamis (Kecilkan dari step berstatus 2)
        (SELECT MIN(dt) FROM (VALUES 
            (CASE WHEN pt.cutting_status = 2 THEN pt.cutting_date_actual END),
            (CASE WHEN pt.accessories_status = 2 THEN pt.accessories_date_actual END),
            (CASE WHEN pt.crimping_status = 2 THEN pt.crimping_date_actual END),
            (CASE WHEN pt.joint_status = 2 THEN pt.joint_date_actual END),
            (CASE WHEN pt.dipping_status = 2 THEN pt.dipping_date_actual END),
            (CASE WHEN pt.soldering_status = 2 THEN pt.soldering_date_actual END),
            (CASE WHEN pt.sub_assy_status = 2 THEN pt.sub_assy_date_actual END),
            (CASE WHEN pt.fitting_status = 2 THEN pt.fitting_date_actual END),
            (CASE WHEN pt.assembly_status = 2 THEN pt.assembly_date_actual END),
            (CASE WHEN pt.electric_check_status = 2 THEN pt.electric_check_date_actual END),
            (CASE WHEN pt.trial_check_status = 2 THEN pt.trial_check_date_actual END),
            (CASE WHEN pt.quality_check_status = 2 THEN pt.quality_check_date_actual END),
            (CASE WHEN pt.packing_status = 2 THEN pt.packing_date_actual END)
         ) AS StartDates(dt)) AS tanggal_mulai,

        -- 2. Cari TANGGAL SELESAI dinamis (Maksimal step status 2)
        (SELECT MAX(dt) FROM (VALUES 
            (CASE WHEN pt.cutting_status = 2 THEN pt.cutting_date_actual END),
            (CASE WHEN pt.accessories_status = 2 THEN pt.accessories_date_actual END),
            (CASE WHEN pt.crimping_status = 2 THEN pt.crimping_date_actual END),
            (CASE WHEN pt.joint_status = 2 THEN pt.joint_date_actual END),
            (CASE WHEN pt.dipping_status = 2 THEN pt.dipping_date_actual END),
            (CASE WHEN pt.soldering_status = 2 THEN pt.soldering_date_actual END),
            (CASE WHEN pt.sub_assy_status = 2 THEN pt.sub_assy_date_actual END),
            (CASE WHEN pt.fitting_status = 2 THEN pt.fitting_date_actual END),
            (CASE WHEN pt.assembly_status = 2 THEN pt.assembly_date_actual END),
            (CASE WHEN pt.electric_check_status = 2 THEN pt.electric_check_date_actual END),
            (CASE WHEN pt.trial_check_status = 2 THEN pt.trial_check_date_actual END),
            (CASE WHEN pt.quality_check_status = 2 THEN pt.quality_check_date_actual END),
            (CASE WHEN pt.packing_status = 2 THEN pt.packing_date_actual END)
         ) AS EndDates(dt)) AS tanggal_selesai
         
    FROM production_tracking pt
    INNER JOIN tabel_event e ON e.kode_event = pt.kode_event
    ),
    CalculatedDurations AS (
    SELECT 
        status_delivery,
        -- Durasi murni proyek CLOSED (Selisih Start dan End Terbesar)
        CAST(ABS(DATEDIFF(DAY, tanggal_mulai, tanggal_selesai)) AS FLOAT) AS durasi_closed,
        
        -- Durasi proyek OPEN (Selisih Start dan Hari Ini/GETDATE)
        CAST(ABS(DATEDIFF(DAY, tanggal_mulai, GETDATE())) AS FLOAT) AS durasi_open,
        
        -- Durasi Campuran/ALL (Jika CLOSED pakai tanggal_selesai, jika OPEN pakai GETDATE)
        CAST(ABS(DATEDIFF(DAY, tanggal_mulai, CASE WHEN status_delivery = 'CLOSED' THEN tanggal_selesai ELSE GETDATE() END)) AS FLOAT) AS durasi_all
    FROM ProjectDates
    WHERE tanggal_mulai IS NOT NULL -- Pelindung dari project baru gres yang belum ada progress (Status 2)
    )
    SELECT 
        -- Hitung rata-rata bersyarat berdasarkan status di tabel
        AVG(CASE WHEN status_delivery = 'CLOSED' THEN durasi_closed END) AS avg_closed,
        AVG(CASE WHEN status_delivery = 'OPEN' THEN durasi_open END) AS avg_open,
        AVG(durasi_all) AS avg_all
    FROM CalculatedDurations";

    $rowAvg = getRow($sqlAvg);

    // Masukkan dan bulatkan hasil ke variabel masing-masing
    $avgClosed = round((float)($rowAvg['avg_closed'] ?? 0), 1);
    $avgOpen   = round((float)($rowAvg['avg_open'] ?? 0), 1);
    $avgAll    = round((float)($rowAvg['avg_all'] ?? 0), 1);

    // Untuk dipajang di Dashboard utama (Sesuai kesepakatan pakai yang CLOSED)
    $avgLeadTime = $avgClosed;

    // Average days to ETD
    $avgEtd = 0;
    $sqlEtd = "SELECT AVG(CAST(DATEDIFF(DAY, GETDATE(), etd) AS FLOAT)) AS avg 
               FROM tabel_event 
               WHERE status_delivery = 'OPEN' AND etd IS NOT NULL";
    $rowEtd = getRow($sqlEtd);
    $avgEtd = (float)($rowEtd['avg'] ?? 0);

    $pct = fn($n) => $total > 0 ? round(($n / $total) * 100) : 0;

    return [
        'total_project' => $total,
        'total_open' => $open,
        'total_closed' => $closed,
        'delay' => $delay,
        'faster' => $faster,
        'on_schedule' => $onSchedule,
        'delay_percent' => $pct($delay),
        'faster_percent' => $pct($faster),
        'on_schedule_percent' => $pct($onSchedule),
        'efisiensi_waktu' => $ketepatan,
        'produktivitas' => $produktivitas,
        'ketepatan' => $ketepatan,
        'avg_completion' => $avgLeadTime,
        'avg_all' => $avgAll,
        'avg_completion_open' => $avgOpen,
        'target_days' => 12,
        'vs_target' => abs($avgEtd),
        'vs_target_text' => $avgEtd > 0 ? abs($avgEtd) . ' DAYS LEFT' : ($avgEtd < 0 ? abs($avgEtd) . ' DAYS OVERDUE' : 'ON SCHEDULE'),
        'vs_target_icon' => $avgEtd > 0 ? 'arrow-up' : ($avgEtd < 0 ? 'arrow-down' : 'check'),
        'vs_target_class' => $avgEtd > 0 ? 'success' : ($avgEtd < 0 ? 'danger' : 'success'),
        'performance_index' => $perfIndex,
    ];
}

/**
 * EVENT DETAIL - Detail project + section status
 */
function getEventDetail($id)
{
    global $connection;

    $sql = "SELECT 
                e.id, e.segment, e.customer, e.model, e.part_number, e.event_name,
                e.qty_prod, e.status_event, e.status_delivery,
                ISNULL(e.progress, 0) AS progress,
                e.etd, e.eta, ISNULL(e.notes, '') AS notes, e.kode_event, e.created_at,
                ISNULL(pt.cutting_status, 0) AS cutting_status,
                ISNULL(pt.accessories_status, 0) AS accessories_status,
                ISNULL(pt.crimping_status, 0) AS crimping_status,
                ISNULL(pt.joint_status, 0) AS joint_status,
                ISNULL(pt.dipping_status, 0) AS dipping_status,
                ISNULL(pt.soldering_status, 0) AS soldering_status,
                ISNULL(pt.sub_assy_status, 0) AS sub_assy_status,
                ISNULL(pt.fitting_status, 0) AS fitting_status,
                ISNULL(pt.assembly_status, 0) AS assembly_status,
                ISNULL(pt.electric_check_status, 0) AS electric_check_status,
                ISNULL(pt.trial_check_status, 0) AS trial_check_status,
                ISNULL(pt.quality_check_status, 0) AS quality_check_status,
                ISNULL(pt.packing_status, 0) AS packing_status
            FROM tabel_event e
            LEFT JOIN production_tracking pt ON e.kode_event = pt.kode_event
            WHERE e.id = ?";

    $row = getRow($sql, [$id]);
    if (!$row) return null;

    // Format dates
    foreach (['etd', 'eta', 'created_at'] as $f) {
        if (isset($row[$f])) $row[$f] = formatDate($row[$f]);
    }

    // Calculate progress
    $steps = [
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

    $done = 0;
    foreach ($steps as $step) {
        $key = $step . '_status';
        if (isset($row[$key])) {
            $done += (int)$row[$key];
        }
    }

    $row['progress_trial'] = (int)round($done / 13 * 100);
    $row['notes'] = (string)($row['notes'] ?? '');

    return $row;
}

/**
 * SECTION STATUS - Progress per section
 */
function getSectionStatus($id)
{
    global $connection;

    $sql = "SELECT 
                ISNULL(cutting_status, 0) AS cutting,
                ISNULL(accessories_status, 0) AS accessories,
                ISNULL(crimping_status, 0) AS crimping,
                ISNULL(joint_status, 0) AS joint,
                ISNULL(dipping_status, 0) AS dipping,
                ISNULL(soldering_status, 0) AS soldering,
                ISNULL(sub_assy_status, 0) AS subassembly,
                ISNULL(fitting_status, 0) AS fitting,
                ISNULL(assembly_status, 0) AS assembly,
                ISNULL(electric_check_status, 0) AS electric_check,
                ISNULL(trial_check_status, 0) AS trial_check,
                ISNULL(quality_check_status, 0) AS quality_check,
                ISNULL(packing_status, 0) AS packing
            FROM production_tracking
            WHERE kode_event = (SELECT kode_event FROM tabel_event WHERE id = ?)";

    $row = getRow($sql, [$id]);

    if (!$row) {
        $row = [
            'cutting' => 0,
            'accessories' => 0,
            'crimping' => 0,
            'joint' => 0,
            'dipping' => 0,
            'soldering' => 0,
            'subassembly' => 0,
            'fitting' => 0,
            'assembly' => 0,
            'electric_check' => 0,
            'trial_check' => 0,
            'quality_check' => 0,
            'packing' => 0
        ];
    }

    $done = array_sum(array_values($row));
    $pct = (int)round($done / 13 * 100);

    return [
        'sec_status' => $row,
        'done_count' => $done,
        'progress_pct' => $pct
    ];
}

/**
 * SERVER TIME
 */
function getServerTime()
{
    $now = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
    return [
        'source' => 'php',
        'time' => $now->format('Y-m-d H:i:s'),
        'formatted' => $now->format('d M Y · H:i:s'),
        'timestamp' => $now->getTimestamp(),
        'timezone' => 'Asia/Jakarta',
        'date' => $now->format('Y-m-d'),
        'day_name' => $now->format('l')
    ];
}

// ============================================================
// 4. ROUTER
// ============================================================

try {
    switch ($action) {
        case 'get_cards':
            echo json_encode(['success' => true, 'data' => getCards()]);
            break;

        case 'get_status_chart':
            echo json_encode(['success' => true, 'data' => getStatusChart()]);
            break;

        case 'get_segment_chart':
            echo json_encode(['success' => true, 'data' => getSegmentChart()]);
            break;

        case 'get_monthly_chart':
            echo json_encode(['success' => true, 'data' => getMonthlyChart()]);
            break;

        case 'get_alert_table':
            $data = getAlertTable();
            echo json_encode(['success' => true, 'data' => $data, 'total' => count($data)]);
            break;

        case 'get_all_dashboard':
            echo json_encode([
                'success' => true,
                'cards' => getCards(),
                'status_chart' => getStatusChart(),
                'segment_chart' => getSegmentChart(),
                'monthly_chart' => getMonthlyChart(),
                'alert_table' => getAlertTable(),
                'performance' => getPerformance()
            ]);
            break;

        case 'get_performance':
            echo json_encode(['success' => true, 'data' => getPerformance()]);
            break;

        case 'get_event_detail':
            $id = (int)($_GET['id'] ?? 0);
            if (!$id) {
                echo json_encode(['success' => false, 'error' => 'ID tidak valid']);
                break;
            }
            $data = getEventDetail($id);
            echo json_encode(['success' => true, 'data' => $data]);
            break;

        case 'get_section_status':
            $id = (int)($_GET['id'] ?? 0);
            if (!$id) {
                echo json_encode(['success' => false, 'error' => 'ID tidak valid']);
                break;
            }
            $data = getSectionStatus($id);
            echo json_encode(['success' => true] + $data);
            break;

        case 'get_server_time':
            echo json_encode(['success' => true] + getServerTime());
            break;

        case 'debug':
            $total = getScalar("SELECT COUNT(*) AS total FROM tabel_event");
            echo json_encode(['success' => true, 'debug' => ['tabel_event_total' => $total]]);
            break;

        default:
            echo json_encode(['error' => 'Invalid action: ' . $action]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
