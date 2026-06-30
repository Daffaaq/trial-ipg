<?php
// ============================================================
// 1. KONEKSI & KONFIGURASI
// ============================================================
require_once '../../helper/connection.php';
header('Content-Type: application/json');

$action = isset($_GET['action']) ? $_GET['action'] : '';

// ============================================================
// 2. ROUTER - SEMUA ACTION DI SINI
// ============================================================
try {
    switch ($action) {
        case 'get_cards':
            handleGetCards();
            break;
        case 'get_status_chart':
            handleGetStatusChart();
            break;
        case 'get_segment_chart':
            handleGetSegmentChart();
            break;
        case 'get_monthly_chart':
            handleGetMonthlyChart();
            break;
        case 'get_alert_table':
            handleGetAlertTable();
            break;
        case 'get_all_dashboard':
            handleGetAllDashboard();
            break;
        case 'get_performance':
            handleGetPerformance();
            break;
        case 'get_event_detail':
            handleGetEventDetail();
            break;
        case 'update_status':
            handleUpdateStatus();
            break;
        case 'debug':
            handleDebug();
            break;
        case 'get_section_status':
            handleGetSectionStatus();
            break;
        case 'get_server_time':     // ← TAMBAHKAN INI
            handleGetServerTime();
            break;
        default:
            echo json_encode(['error' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

// ============================================================
// 3. HANDLER FUNCTIONS (API Endpoints)
// ============================================================

/**
 * Handler: Mengambil data cards (summary) dashboard
 * Endpoint: /api/dashboard.php?action=get_cards
 * Response: { success: true, data: { total_project, inprogress_total, total_harner, harness_open, harness_closed } }
 */
function handleGetCards()
{
    $data = DashboardRepository::getCards();
    echo json_encode(['success' => true, 'data' => $data]);
}

/**
 * Handler: Mengambil data chart status (Open vs Close)
 * Endpoint: /api/dashboard.php?action=get_status_chart
 * Response: { success: true, data: { labels: ['Open','Close'], values: [n, n], colors: [...] } }
 */
function handleGetStatusChart()
{
    $data = DashboardRepository::getStatusChart();
    echo json_encode(['success' => true, 'data' => $data]);
}

/**
 * Handler: Mengambil data chart segmentasi project
 * Endpoint: /api/dashboard.php?action=get_segment_chart
 * Response: { success: true, data: { labels: [...], values: [...] } }
 */
function handleGetSegmentChart()
{
    $data = DashboardRepository::getSegmentChart();
    echo json_encode(['success' => true, 'data' => $data]);
}

/**
 * Handler: Mengambil data chart monthly (per bulan dalam setahun)
 * Endpoint: /api/dashboard.php?action=get_monthly_chart
 * Response: { success: true, data: { months: [...], open_data: [...], closed_data: [...], year: 2026 } }
 */
function handleGetMonthlyChart()
{
    $data = DashboardRepository::getMonthlyChart();
    echo json_encode(['success' => true, 'data' => $data]);
}

/**
 * Handler: Mengambil data tabel alert (project yang deadline <= 30 hari)
 * Endpoint: /api/dashboard.php?action=get_alert_table
 * Response: { success: true, data: [...], total: n }
 */
function handleGetAlertTable()
{
    $data = DashboardRepository::getAlertTable();
    echo json_encode(['success' => true, 'data' => $data, 'total' => count($data)]);
}

/**
 * Handler: Mengambil semua data dashboard sekaligus (batch)
 * Endpoint: /api/dashboard.php?action=get_all_dashboard
 * Response: { success: true, cards: {...}, status_chart: {...}, segment_chart: {...}, monthly_chart: {...}, alert_table: [...], performance: {...} }
 */
function handleGetAllDashboard()
{
    $data = DashboardRepository::getAllDashboard();
    echo json_encode(['success' => true] + $data);
}

/**
 * Handler: Mengambil data performa (KPI metrics)
 * Endpoint: /api/dashboard.php?action=get_performance
 * Response: { success: true, data: { total_project, total_open, total_closed, delay, faster, ... } }
 */
function handleGetPerformance()
{
    $data = DashboardRepository::getPerformance();
    echo json_encode(['success' => true, 'data' => $data]);
}

/**
 * Handler: Mengambil detail suatu event/project berdasarkan ID
 * Endpoint: /api/dashboard.php?action=get_event_detail&id={id}
 * Response: { success: true, data: { id, segment, customer, ... } }
 */
function handleGetEventDetail()
{
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if (!$id) {
        echo json_encode(['success' => false, 'error' => 'ID tidak valid']);
        return;
    }
    $data = DashboardRepository::getEventDetail($id);
    echo json_encode(['success' => true, 'data' => $data]);
}

/**
 * Handler: Mengupdate status_event suatu project
 * Endpoint: /api/dashboard.php?action=update_status (POST)
 * Body: id={id}&new_status={status}
 * Response: { success: true, id: n, status: '...' }
 */
function handleUpdateStatus()
{
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $newStatus = isset($_POST['new_status']) ? strtoupper(trim($_POST['new_status'])) : '';

    if (!$id || !$newStatus) {
        echo json_encode(['success' => false, 'error' => 'Parameter tidak valid']);
        return;
    }

    $result = DashboardRepository::updateStatus($id, $newStatus);
    echo json_encode(['success' => true, 'id' => $id, 'status' => $newStatus]);
}

/**
 * Handler: Mengambil status tiap section (Cutting, Crimping, dll) untuk suatu project
 * Endpoint: /api/dashboard.php?action=get_section_status&id={id}
 * Response: { success: true, sec_status: {...}, done_count: n, progress_pct: n }
 */
function handleGetSectionStatus()
{
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if (!$id) {
        echo json_encode(['success' => false, 'error' => 'ID tidak valid']);
        return;
    }
    $data = DashboardRepository::getSectionStatus($id);
    echo json_encode(['success' => true] + $data);
}

/**
 * Handler: Debug - menampilkan informasi internal
 * Endpoint: /api/dashboard.php?action=debug
 */
function handleDebug()
{
    $data = DashboardRepository::debug();
    echo json_encode(['success' => true, 'debug' => $data]);
}

/**
 * Handler: Mendapatkan waktu server dari database SQL Server
 * Endpoint: /api/dashboard.php?action=get_server_time
 * Response: { 
 *   success: true, 
 *   source: 'database'|'php_fallback'|'error_fallback',
 *   time: '2026-06-29 14:30:00',
 *   formatted: '29 Jun 2026 · 14:30:00',
 *   timestamp: 1719657000,
 *   timezone: 'Asia/Jakarta',
 *   datetime: '2026-06-29 14:30:00',
 *   date: '2026-06-29',
 *   time: '14:30:00',
 *   day: 29, month: 6, year: 2026,
 *   hour: 14, minute: 30, second: 0,
 *   day_name: 'Monday'
 * }
 */
function handleGetServerTime()
{
    global $connection;

    try {
        // Set timezone ke Indonesia
        date_default_timezone_set('Asia/Jakarta');

        // Query untuk ambil waktu dari database SQL Server
        $sql = "SELECT 
                    GETDATE() as server_time,
                    FORMAT(GETDATE(), 'dd MMM yyyy · HH:mm:ss') as formatted,
                    DATEPART(YEAR, GETDATE()) as year,
                    DATEPART(MONTH, GETDATE()) as month,
                    DATEPART(DAY, GETDATE()) as day,
                    DATEPART(HOUR, GETDATE()) as hour,
                    DATEPART(MINUTE, GETDATE()) as minute,
                    DATEPART(SECOND, GETDATE()) as second,
                    DATENAME(WEEKDAY, GETDATE()) as day_name
                ";

        $stmt = sqlsrv_query($connection, $sql);

        if ($stmt === false) {
            // Jika query gagal, fallback ke PHP time
            $now = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
            echo json_encode([
                'success' => true,
                'source' => 'php_fallback',
                'time' => $now->format('Y-m-d H:i:s'),
                'formatted' => $now->format('d M Y · H:i:s'),
                'timestamp' => $now->getTimestamp(),
                'timezone' => 'Asia/Jakarta',
                'datetime' => $now->format('Y-m-d H:i:s'),
                'date' => $now->format('Y-m-d'),
                'time' => $now->format('H:i:s'),
                'day' => $now->format('d'),
                'month' => $now->format('m'),
                'year' => $now->format('Y'),
                'day_name' => $now->format('l')
            ]);
            return;
        }

        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

        // Konversi DateTime object ke string jika perlu
        if ($row['server_time'] instanceof DateTime) {
            $timestamp = $row['server_time']->getTimestamp();
            $datetime = $row['server_time']->format('Y-m-d H:i:s');
            $date = $row['server_time']->format('Y-m-d');
            $time = $row['server_time']->format('H:i:s');

            echo json_encode([
                'success' => true,
                'source' => 'database',
                'time' => $row['server_time']->format('Y-m-d H:i:s'),
                'formatted' => $row['formatted'] ?? $row['server_time']->format('d M Y · H:i:s'),
                'timestamp' => $timestamp,
                'timezone' => 'Asia/Jakarta',
                'datetime' => $datetime,
                'date' => $date,
                'time' => $time,
                'day' => (int)$row['day'] ?? (int)$row['server_time']->format('d'),
                'month' => (int)$row['month'] ?? (int)$row['server_time']->format('m'),
                'year' => (int)$row['year'] ?? (int)$row['server_time']->format('Y'),
                'hour' => (int)$row['hour'] ?? (int)$row['server_time']->format('H'),
                'minute' => (int)$row['minute'] ?? (int)$row['server_time']->format('i'),
                'second' => (int)$row['second'] ?? (int)$row['server_time']->format('s'),
                'day_name' => $row['day_name'] ?? $row['server_time']->format('l')
            ]);
        } else {
            // Fallback jika bukan DateTime
            $now = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
            echo json_encode([
                'success' => true,
                'source' => 'php_fallback',
                'time' => $now->format('Y-m-d H:i:s'),
                'formatted' => $now->format('d M Y · H:i:s'),
                'timestamp' => $now->getTimestamp(),
                'timezone' => 'Asia/Jakarta',
                'datetime' => $now->format('Y-m-d H:i:s'),
                'date' => $now->format('Y-m-d'),
                'time' => $now->format('H:i:s'),
                'day' => $now->format('d'),
                'month' => $now->format('m'),
                'year' => $now->format('Y'),
                'day_name' => $now->format('l')
            ]);
        }
    } catch (Exception $e) {
        // Error handler
        date_default_timezone_set('Asia/Jakarta');
        $now = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
        echo json_encode([
            'success' => true,
            'source' => 'error_fallback',
            'time' => $now->format('Y-m-d H:i:s'),
            'formatted' => $now->format('d M Y · H:i:s'),
            'timestamp' => $now->getTimestamp(),
            'timezone' => 'Asia/Jakarta',
            'datetime' => $now->format('Y-m-d H:i:s'),
            'date' => $now->format('Y-m-d'),
            'time' => $now->format('H:i:s'),
            'day' => $now->format('d'),
            'month' => $now->format('m'),
            'year' => $now->format('Y'),
            'day_name' => $now->format('l'),
            'error' => $e->getMessage()
        ]);
    }
}

// ============================================================
// 4. DASHBOARD REPOSITORY (SEMUA LOGIC DI SINI)
// ============================================================

/**
 * Class DashboardRepository
 * 
 * Repository untuk semua operasi data dashboard.
 * Semua query dan logika bisnis terkait dashboard diorganisir di sini.
 * 
 * @package App\Repository
 * @author [Your Name]
 * @version 1.0
 */
class DashboardRepository
{

    // ─── CONSTANTS ─────────────────────────────────────────────────────────

    /**
     * Daftar key untuk status section production tracking
     * Gunakan constant ini agar konsisten jika ada perubahan
     */
    private const STEP_KEYS = [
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

    /**
     * Daftar status yang diizinkan untuk update status_event
     * Gunakan constant ini untuk validasi input
     */
    private const ALLOWED_STATUS = ['URGENT', 'FIX', 'OPEN', 'DELAY', 'WARNING', 'ON SCHEDULE', 'FASTER'];

    // ─── CARDS ─────────────────────────────────────────────────────────────

    /**
     * Mengambil data summary cards (total project, in progress, total harness, dll)
     * Digunakan di halaman dashboard bagian atas (statistik ringkas)
     * 
     * @return array Associative array dengan keys: total_project, inprogress_total, total_harner, harness_open, harness_closed
     */
    public static function getCards()
    {
        global $connection;

        return [
            'total_project'    => self::countAllEvents(),
            'inprogress_total' => self::countEventsByStatus('OPEN'),
            'total_harner'     => self::sumQtyAll(),
            'harness_open'     => self::sumQtyByStatus('OPEN'),
            'harness_closed'   => self::sumQtyByStatus('CLOSED'),
        ];
    }

    // ─── STATUS CHART ──────────────────────────────────────────────────────

    /**
     * Mengambil data untuk chart status (Open vs Close)
     * Digunakan di widget chart donut/pie
     * 
     * @return array ['labels' => [...], 'values' => [...], 'colors' => [...]]
     */
    public static function getStatusChart()
    {
        $open = self::countEventsByStatus('OPEN');
        $close = self::countEventsByStatus('CLOSED');

        return [
            'labels' => ['Open', 'Close'],
            'values' => [$open, $close],
            'colors' => ['#36a2eb', '#4bc0c0']
        ];
    }

    // ─── SEGMENT CHART ─────────────────────────────────────────────────────

    /**
     * Mengambil data untuk chart segmentasi (berdasarkan segment)
     * Digunakan di widget chart bar/column
     * 
     * @return array ['labels' => [...], 'values' => [...]]
     */
    public static function getSegmentChart()
    {
        global $connection;

        $sql = "SELECT ISNULL(segment, 'Others') AS segment, COUNT(*) AS jumlah
                FROM tabel_event 
                GROUP BY segment 
                ORDER BY jumlah DESC";
        $stmt = sqlsrv_query($connection, $sql);

        $labels = [];
        $values = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $labels[] = $row['segment'];
            $values[] = (int)$row['jumlah'];
        }

        return ['labels' => $labels, 'values' => $values];
    }

    // ─── MONTHLY CHART ────────────────────────────────────────────────────

    /**
     * Mengambil data chart bulanan (per bulan dalam tahun berjalan)
     * Digunakan di widget chart line/bar untuk trend
     * 
     * @return array ['months' => [...], 'open_data' => [...], 'closed_data' => [...], 'year' => n]
     */
    public static function getMonthlyChart()
    {
        global $connection;

        $currentYear = date('Y');
        $sql = "SELECT MONTH(etd) AS bulan,
                       SUM(CASE WHEN status_delivery = 'OPEN' THEN 1 ELSE 0 END) AS total_open,
                       SUM(CASE WHEN status_delivery = 'CLOSED' THEN 1 ELSE 0 END) AS total_closed
                FROM tabel_event 
                WHERE YEAR(etd) = ?
                GROUP BY MONTH(etd) 
                ORDER BY MONTH(etd)";
        $stmt = sqlsrv_query($connection, $sql, [$currentYear]);

        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $openData = array_fill(0, 12, 0);
        $closedData = array_fill(0, 12, 0);

        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $i = $row['bulan'] - 1;
            $openData[$i] = (int)($row['total_open'] ?? 0);
            $closedData[$i] = (int)($row['total_closed'] ?? 0);
        }

        return [
            'months' => $monthNames,
            'open_data' => $openData,
            'closed_data' => $closedData,
            'year' => $currentYear
        ];
    }

    // ─── ALERT TABLE ──────────────────────────────────────────────────────

    /**
     * Mengambil data alert untuk project yang deadline <= 30 hari
     * Digunakan di widget tabel alert/notifikasi
     * 
     * @return array List project dengan status_type: OVERDUE, URGENT, WARNING, ALERT, ON SCHEDULE
     */
    public static function getAlertTable()
    {
        global $connection;

        $sql = "SELECT id, customer AS project_code, part_number AS project_name,
                    etd AS deadline, ISNULL(notes, '') AS notes, ISNULL(progress, 0) AS progress,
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
                -- Tambahan filter di bawah ini --
                AND DATEDIFF(DAY, GETDATE(), etd) <= 30 
                ORDER BY 
                    CASE
                        WHEN DATEDIFF(DAY, GETDATE(), etd) <= 0 THEN 1
                        WHEN DATEDIFF(DAY, GETDATE(), etd) <= 3 THEN 2
                        WHEN DATEDIFF(DAY, GETDATE(), etd) <= 5 THEN 3
                        WHEN DATEDIFF(DAY, GETDATE(), etd) <= 7 THEN 4
                        ELSE 5
                    END ASC, 
            etd ASC";
        $stmt = sqlsrv_query($connection, $sql);

        $alerts = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            if ($row['deadline'] instanceof DateTime) {
                $row['deadline'] = $row['deadline']->format('Y-m-d');
            }
            $row['progress'] = (int)($row['progress'] ?? 0);
            $row['days_left'] = (int)($row['days_left'] ?? 0);
            $row['notes'] = (string)($row['notes'] ?? '');
            $alerts[] = $row;
        }

        return $alerts;
    }

    // ─── PERFORMANCE ──────────────────────────────────────────────────────

    /**
     * Mengambil data performa / KPI dashboard
     * Menghitung: total project, open/closed, delay/faster/on_schedule, dan metrik turunan
     * 
     * @return array Performance metrics: total_project, total_open, total_closed, delay, faster, on_schedule, 
     *               delay_percent, faster_percent, on_schedule_percent, efisiensi_waktu, produktivitas, 
     *               ketepatan, avg_completion, target_days, vs_target, vs_target_text, vs_target_icon, 
     *               vs_target_class, performance_index
     */
    public static function getPerformance()
    {
        global $connection;

        $totalProject = self::countAllEvents();
        $totalOpen = self::countEventsByStatus('OPEN');
        $totalClosed = self::countEventsByStatus('CLOSED');

        $perfCounts = self::getPerformanceCounts();
        $metrics = self::calculateMetrics($totalOpen, $totalClosed, $perfCounts);

        $pct = function ($n) use ($totalProject) {
            return $totalProject > 0 ? round(($n / $totalProject) * 100) : 0;
        };

        return array_merge([
            'total_project' => $totalProject,
            'total_open' => $totalOpen,
            'total_closed' => $totalClosed,
            'delay' => $perfCounts['delay'],
            'faster' => $perfCounts['faster'],
            'on_schedule' => $perfCounts['on_schedule'],
            'delay_percent' => $pct($perfCounts['delay']),
            'faster_percent' => $pct($perfCounts['faster']),
            'on_schedule_percent' => $pct($perfCounts['on_schedule']),
        ], $metrics);
    }

    // ─── GET ALL DASHBOARD ──────────────────────────────────────────────

    /**
     * Mengambil semua data dashboard sekaligus (batch)
     * Digunakan untuk initial load halaman dashboard
     * 
     * @return array Gabungan semua data: cards, status_chart, segment_chart, monthly_chart, alert_table, performance
     */
    public static function getAllDashboard()
    {
        return [
            'cards' => self::getCards(),
            'status_chart' => self::getStatusChart(),
            'segment_chart' => self::getSegmentChart(),
            'monthly_chart' => self::getMonthlyChart(),
            'alert_table' => self::getAlertTable(),
            'performance' => self::getPerformance(),
        ];
    }

    // ─── EVENT DETAIL ────────────────────────────────────────────────────

    /**
     * Mengambil detail lengkap suatu event/project termasuk status section
     * Digunakan di modal/detail page
     * 
     * @param int $id ID event dari tabel_event
     * @return array|null Data event atau null jika tidak ditemukan
     */
    public static function getEventDetail($id)
    {
        global $connection;

        $sql = "SELECT e.id, e.segment, e.customer, e.model, e.part_number, e.event_name,
                       e.qty_prod, e.status_event, e.status_delivery,
                       ISNULL(e.progress, 0) AS progress,
                       e.etd, e.eta, ISNULL(e.notes, '') AS notes, e.kode_event, e.created_at,
                       " . self::sectionStatusSQL() . "
                FROM tabel_event e
                LEFT JOIN production_tracking pt ON e.kode_event = pt.kode_event
                WHERE e.id = ?";
        $stmt = sqlsrv_query($connection, $sql, [$id]);
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

        if (!$row) return null;

        foreach (['etd', 'eta', 'created_at'] as $f) {
            if (isset($row[$f]) && $row[$f] instanceof DateTime) {
                $row[$f] = $row[$f]->format('Y-m-d H:i:s');
            }
        }
        $row['progress'] = (int)($row['progress'] ?? 0);
        $row['progress_trial'] = (int)($row['progress_trial'] ?? 0);
        $row['notes'] = (string)($row['notes'] ?? '');

        return $row;
    }

    // ─── UPDATE STATUS ──────────────────────────────────────────────────

    /**
     * Mengupdate status_event suatu project
     * Validasi status menggunakan ALLOWED_STATUS constant
     * 
     * @param int $id ID event
     * @param string $newStatus Status baru (URGENT, FIX, OPEN, DELAY, WARNING, ON SCHEDULE, FASTER)
     * @return bool True jika berhasil
     * @throws Exception Jika status tidak valid atau query gagal
     */
    public static function updateStatus($id, $newStatus)
    {
        global $connection;

        if (!in_array($newStatus, self::ALLOWED_STATUS)) {
            throw new Exception('Status tidak diizinkan');
        }

        $stmt = sqlsrv_query($connection, "UPDATE tabel_event SET status_event = ? WHERE id = ?", [$newStatus, $id]);
        if ($stmt === false) {
            throw new Exception('Gagal update status');
        }

        return true;
    }

    // ─── SECTION STATUS ──────────────────────────────────────────────────

    /**
     * Mengambil status semua section (Cutting, Crimping, dll) untuk suatu project
     * Digunakan di progress bar detail
     * 
     * @param int $id ID event
     * @return array ['sec_status' => [...], 'done_count' => n, 'progress_pct' => n]
     */
    public static function getSectionStatus($id)
    {
        global $connection;

        $sql = "SELECT
                    MAX(ISNULL(cutting_status, 0)) AS cutting_status,
                    MAX(ISNULL(accessories_status, 0)) AS accessories_status,
                    MAX(ISNULL(crimping_status, 0)) AS crimping_status,
                    MAX(ISNULL(joint_status, 0)) AS joint_status,
                    MAX(ISNULL(dipping_status, 0)) AS dipping_status,
                    MAX(ISNULL(soldering_status, 0)) AS soldering_status,
                    MAX(ISNULL(sub_assy_status, 0)) AS subassembly_status,
                    MAX(ISNULL(fitting_status, 0)) AS fitting_status,
                    MAX(ISNULL(assembly_status, 0)) AS assembly_status,
                    MAX(ISNULL(electric_check_status, 0)) AS electric_check_status,
                    MAX(ISNULL(trial_check_status, 0)) AS trial_check_status,
                    MAX(ISNULL(quality_check_status, 0)) AS quality_check_status,
                    MAX(ISNULL(packing_status, 0)) AS packing_status
                FROM production_tracking
                WHERE kode_event = (SELECT kode_event FROM tabel_event WHERE id = ?)";
        $stmt = sqlsrv_query($connection, $sql, [$id]);

        $secStatus = [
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
            'packing' => 0,
        ];

        if ($stmt && ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))) {
            foreach (array_keys($secStatus) as $sec) {
                $secStatus[$sec] = (int)($row[$sec . '_status'] ?? 0);
            }
        }

        $doneCount = array_sum($secStatus);
        $progressPct = (int)round($doneCount / 13 * 100);

        return [
            'sec_status' => $secStatus,
            'done_count' => $doneCount,
            'progress_pct' => $progressPct
        ];
    }

    // ─── DEBUG ────────────────────────────────────────────────────────────

    /**
     * Debug function - menampilkan informasi internal
     * Digunakan untuk troubleshooting
     * 
     * @return array Debug information
     */
    public static function debug()
    {
        global $connection;
        $out = [];

        $s = sqlsrv_query($connection, "SELECT COUNT(*) AS n FROM tabel_event");
        $out['tabel_event_total'] = $s ? (int)sqlsrv_fetch_array($s, SQLSRV_FETCH_ASSOC)['n'] : 'ERROR';

        return $out;
    }

    // ─── PRIVATE HELPERS ───────────────────────────────────────────────────

    /**
     * Menghitung total semua event di tabel_event
     * 
     * @return int Jumlah total event
     */
    private static function countAllEvents()
    {
        global $connection;
        $stmt = sqlsrv_query($connection, "SELECT COUNT(*) AS total FROM tabel_event");
        return (int)(sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)['total'] ?? 0);
    }

    /**
     * Menghitung jumlah event berdasarkan status_delivery
     * 
     * @param string $status Status (OPEN/CLOSED)
     * @return int Jumlah event dengan status tersebut
     */
    private static function countEventsByStatus($status)
    {
        global $connection;
        $stmt = sqlsrv_query($connection, "SELECT COUNT(*) AS total FROM tabel_event WHERE status_delivery = ?", [$status]);
        return (int)(sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)['total'] ?? 0);
    }

    /**
     * Menghitung total qty_prod semua event
     * 
     * @return int Total quantity
     */
    private static function sumQtyAll()
    {
        global $connection;
        $stmt = sqlsrv_query($connection, "SELECT ISNULL(SUM(qty_prod), 0) AS total FROM tabel_event");
        return (int)(sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)['total'] ?? 0);
    }

    /**
     * Menghitung total qty_prod berdasarkan status_delivery
     * 
     * @param string $status Status (OPEN/CLOSED)
     * @return int Total quantity
     */
    private static function sumQtyByStatus($status)
    {
        global $connection;
        $stmt = sqlsrv_query($connection, "SELECT ISNULL(SUM(qty_prod), 0) AS total FROM tabel_event WHERE status_delivery = ?", [$status]);
        return (int)(sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)['total'] ?? 0);
    }

    /**
     * Generate SQL untuk mengambil status tiap section
     * Digunakan di getEventDetail()
     * 
     * @return string SQL snippet untuk SELECT section status
     */
    private static function sectionStatusSQL()
    {
        return "
            ISNULL(pt.cutting_status, 0) AS cutting_status,
            ISNULL(pt.accessories_status, 0) AS accessories_status,
            ISNULL(pt.crimping_status, 0) AS crimping_status,
            ISNULL(pt.joint_status, 0) AS joint_status,
            ISNULL(pt.dipping_status, 0) AS dipping_status,
            ISNULL(pt.soldering_status, 0) AS soldering_status,
            ISNULL(pt.sub_assy_status, 0) AS subassembly_status,
            ISNULL(pt.fitting_status, 0) AS fitting_status,
            ISNULL(pt.assembly_status, 0) AS assembly_status,
            ISNULL(pt.electric_check_status, 0) AS electric_check_status,
            ISNULL(pt.trial_check_status, 0) AS trial_check_status,
            ISNULL(pt.quality_check_status, 0) AS quality_check_status,
            ISNULL(pt.packing_status, 0) AS packing_status,
            CAST(ROUND((
                ISNULL(pt.cutting_status, 0) + ISNULL(pt.accessories_status, 0) +
                ISNULL(pt.crimping_status, 0) + ISNULL(pt.joint_status, 0) +
                ISNULL(pt.dipping_status, 0) + ISNULL(pt.soldering_status, 0) +
                ISNULL(pt.sub_assy_status, 0) + ISNULL(pt.fitting_status, 0) +
                ISNULL(pt.assembly_status, 0) + ISNULL(pt.electric_check_status, 0) +
                ISNULL(pt.trial_check_status, 0) + ISNULL(pt.quality_check_status, 0) +
                ISNULL(pt.packing_status, 0)
            ) * 100.0 / 13.0, 0) AS INT) AS progress_trial
        ";
    }

    /**
     * Menghitung jumlah project dengan kategori delay, faster, on_schedule
     * Data diambil dari 3 sumber:
     * 1. Production tracking dengan date_actual
     * 2. Event CLOSED tanpa date_actual (fallback pakai created_at)
     * 3. Event OPEN dengan progress 100%
     * 
     * @return array ['delay' => n, 'faster' => n, 'on_schedule' => n]
     */
    private static function getPerformanceCounts()
    {
        global $connection;

        $delay = 0;
        $faster = 0;
        $onSchedule = 0;

        // 1. Event yang sudah memiliki actual date di production_tracking
        $sql1 = "
        SELECT
            COALESCE(SUM(CASE WHEN CAST(pt.date_actual AS DATE) > CAST(e.etd AS DATE) THEN 1 ELSE 0 END), 0) AS delay,
            COALESCE(SUM(CASE WHEN CAST(pt.date_actual AS DATE) < CAST(e.etd AS DATE) THEN 1 ELSE 0 END), 0) AS faster,
            COALESCE(SUM(CASE WHEN CAST(pt.date_actual AS DATE) = CAST(e.etd AS DATE) THEN 1 ELSE 0 END), 0) AS on_schedule
        FROM production_tracking pt
        INNER JOIN tabel_event e
            ON e.kode_event = pt.kode_event
        WHERE pt.date_actual IS NOT NULL
          AND e.etd IS NOT NULL
    ";

        $stmt1 = sqlsrv_query($connection, $sql1);

        if ($stmt1 && ($row1 = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC))) {
            $delay += (int)$row1['delay'];
            $faster += (int)$row1['faster'];
            $onSchedule += (int)$row1['on_schedule'];
        }

        // 2. Fallback: event CLOSED yang belum punya actual date
        $sql2 = "
        SELECT
            COALESCE(SUM(CASE WHEN CAST(e.created_at AS DATE) > CAST(e.etd AS DATE) THEN 1 ELSE 0 END), 0) AS delay,
            COALESCE(SUM(CASE WHEN CAST(e.created_at AS DATE) < CAST(e.etd AS DATE) THEN 1 ELSE 0 END), 0) AS faster,
            COALESCE(SUM(CASE WHEN CAST(e.created_at AS DATE) = CAST(e.etd AS DATE) THEN 1 ELSE 0 END), 0) AS on_schedule
        FROM tabel_event e
        LEFT JOIN production_tracking pt
            ON pt.kode_event = e.kode_event
        WHERE e.status_delivery = 'CLOSED'
          AND e.etd IS NOT NULL
          AND (pt.date_actual IS NULL OR pt.kode_event IS NULL)
    ";

        $stmt2 = sqlsrv_query($connection, $sql2);

        if ($stmt2 && ($row2 = sqlsrv_fetch_array($stmt2, SQLSRV_FETCH_ASSOC))) {
            $delay += (int)$row2['delay'];
            $faster += (int)$row2['faster'];
            $onSchedule += (int)$row2['on_schedule'];
        }

        // 3. Event OPEN dengan progress 100%
        $sql3 = "
        SELECT
            COALESCE(SUM(CASE WHEN CAST(GETDATE() AS DATE) > CAST(e.etd AS DATE) THEN 1 ELSE 0 END), 0) AS delay,
            COALESCE(SUM(CASE WHEN CAST(GETDATE() AS DATE) <= CAST(e.etd AS DATE) THEN 1 ELSE 0 END), 0) AS on_schedule
        FROM tabel_event e
        WHERE e.status_delivery = 'OPEN'
          AND ISNULL(e.progress, 0) = 100
          AND e.etd IS NOT NULL
    ";

        $stmt3 = sqlsrv_query($connection, $sql3);

        if ($stmt3 && ($row3 = sqlsrv_fetch_array($stmt3, SQLSRV_FETCH_ASSOC))) {
            $delay += (int)$row3['delay'];
            $onSchedule += (int)$row3['on_schedule'];
        }

        return [
            'delay' => $delay,
            'faster' => $faster,
            'on_schedule' => $onSchedule,
        ];
    }

    /**
     * Menghitung metrik performa berdasarkan data counts
     * Metrik: efisiensi_waktu, produktivitas, ketepatan, performance_index
     * 
     * @param int $totalOpen Total event OPEN
     * @param int $totalClosed Total event CLOSED
     * @param array $perfCounts ['delay', 'faster', 'on_schedule']
     * @return array Metrik performa
     */
    private static function calculateMetrics($totalOpen, $totalClosed, $perfCounts)
    {
        $totalPerf = $perfCounts['delay'] + $perfCounts['faster'] + $perfCounts['on_schedule'];

        $ketepatan = $totalPerf > 0
            ? (int)round(($perfCounts['faster'] + $perfCounts['on_schedule']) / $totalPerf * 100)
            : 0;

        $produktivitas = $totalClosed > 0
            ? (int)round(($perfCounts['faster'] + $perfCounts['on_schedule']) / $totalClosed * 100)
            : $ketepatan;

        $efisiensiWaktu = $ketepatan;
        $performanceIndex = (int)round(($efisiensiWaktu + $produktivitas + $ketepatan) / 3);

        // Average lead time (rata-rata durasi pengerjaan)
        $avgLeadTime = self::getAverageLeadTime();

        // Average days to ETD (rata-rata hari tersisa untuk project OPEN)
        $avgDaysToEtd = self::getAverageDaysToEtd();

        $vsTarget = $avgDaysToEtd !== null ? abs($avgDaysToEtd) : 0;
        if ($avgDaysToEtd !== null && $avgDaysToEtd > 0) {
            $vsTargetText = $vsTarget . ' DAYS LEFT';
            $vsTargetIcon = 'arrow-up';
            $vsTargetClass = 'success';
        } elseif ($avgDaysToEtd !== null && $avgDaysToEtd < 0) {
            $vsTargetText = $vsTarget . ' DAYS OVERDUE';
            $vsTargetIcon = 'arrow-down';
            $vsTargetClass = 'danger';
        } else {
            $vsTargetText = 'ON SCHEDULE';
            $vsTargetIcon = 'check';
            $vsTargetClass = 'success';
        }

        return [
            'efisiensi_waktu' => $efisiensiWaktu,
            'produktivitas' => $produktivitas,
            'ketepatan' => $ketepatan,
            'avg_completion' => $avgLeadTime,
            'target_days' => 12, // Target standar 12 hari
            'vs_target' => $vsTarget,
            'vs_target_text' => $vsTargetText,
            'vs_target_icon' => $vsTargetIcon,
            'vs_target_class' => $vsTargetClass,
            'performance_index' => $performanceIndex,
        ];
    }

    /**
     * Menghitung rata-rata durasi pengerjaan project (lead time)
     * Menggunakan CROSS APPLY untuk unpivot semua step status
     * 
     * Logika:
     * - Status DONE (2): durasi = date_actual - date_planned (dengan ABS)
     * - Status ACTIVE (1): durasi = GETDATE() - date_planned (aktif berjalan)
     * - Status NONACTIVE (0): diabaikan dari perhitungan
     * 
     * @return float Rata-rata lead time dalam hari (1 desimal)
     */
    private static function getAverageLeadTime()
    {
        global $connection;

        // =========================================================================
        // QUERY UTAMA: Unpivot semua step, hitung durasi riil masing-masing step 
        // berdasarkan status (Done = Selisih Actual, Active = Selisih s/d Hari ini),
        // lalu cari rata-rata global dari seluruh baris step yang valid.
        // =========================================================================
        $sqlAverageDays = "
    WITH RawSteps AS (
        SELECT 
            e.kode_event,
            e.status_delivery,
            v.step_name,
            v.step_status,
            v.date_planned,
            v.date_actual
        FROM production_tracking pt
        INNER JOIN tabel_event e ON e.kode_event = pt.kode_event
        CROSS APPLY (
            VALUES 
                ('Cutting', pt.cutting_status, pt.cutting_date_planned, pt.cutting_date_actual),
                ('Accessories', pt.accessories_status, pt.accessories_date_planned, pt.accessories_date_actual),
                ('Crimping', pt.crimping_status, pt.crimping_date_planned, pt.crimping_date_actual),
                ('Joint', pt.joint_status, pt.joint_date_planned, pt.joint_date_actual),
                ('Dipping', pt.dipping_status, pt.dipping_date_planned, pt.dipping_date_actual),
                ('Soldering', pt.soldering_status, pt.soldering_date_planned, pt.soldering_date_actual),
                ('Sub Assy', pt.sub_assy_status, pt.sub_assy_date_planned, pt.sub_assy_date_actual),
                ('Fitting', pt.fitting_status, pt.fitting_date_planned, pt.fitting_date_actual),
                ('Assembly', pt.assembly_status, pt.assembly_date_planned, pt.assembly_date_actual),
                ('Electric Check', pt.electric_check_status, pt.electric_check_date_planned, pt.electric_check_date_actual),
                ('Trial Check', pt.trial_check_status, pt.trial_check_date_planned, pt.trial_check_date_actual),
                ('Quality Check', pt.quality_check_status, pt.quality_check_date_planned, pt.quality_check_date_actual),
                ('Packing', pt.packing_status, pt.packing_date_planned, pt.packing_date_actual)
        ) AS v(step_name, step_status, date_planned, date_actual)
    ),
    CalculatedSteps AS (
        SELECT 
            kode_event,
            step_name,
            -- LOGIKA HITUNG HARI PER STEP (GLOBAL ALL PROJECT)
            CASE 
                -- 1. JIKA STATUS DONE (Biasanya status = 2)
                -- Durasi dihitung dari actual selesai dikurangi start/planned-nya (mencegah minus dengan ABS)
                WHEN step_status = 2 AND date_actual IS NOT NULL 
                    THEN ABS(DATEDIFF(DAY, date_planned, date_actual))
                
                -- 2. JIKA STATUS ACTIVE (Biasanya status = 1)
                -- Durasi berjalan dihitung dari planned/start sampai HARI INI (GETDATE)
                WHEN step_status = 1 AND date_planned IS NOT NULL 
                    THEN CASE 
                            WHEN DATEDIFF(DAY, date_planned, GETDATE()) < 0 THEN 0 
                            ELSE DATEDIFF(DAY, date_planned, GETDATE()) 
                         END
                
                -- 3. JIKA STATUS NONACTIVE / LAINNYA
                -- Otomatis dianggap NULL agar tidak ikut dihitung dalam AVG() global
                ELSE NULL 
            END AS days_in_progress
        FROM RawSteps
    )
    SELECT 
        AVG(CAST(days_in_progress AS FLOAT)) AS global_avg_days
    FROM CalculatedSteps
    WHERE days_in_progress IS NOT NULL; -- Menyingkirkan step nonactive dari pembagi
    ";

        $stmt = sqlsrv_query($connection, $sqlAverageDays);

        if ($stmt && ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))) {
            $finalAvg = (float)($row['global_avg_days'] ?? 0);
            if ($finalAvg > 0) {
                return round($finalAvg, 1);
            }
        }

        // =========================================================================
        // FALLBACK TERAKHIR: Jika query cross apply tidak menghasilkan data sama sekali
        // =========================================================================
        $sqlFallback = "
    SELECT AVG(CAST(ABS(DATEDIFF(DAY, pt.cutting_date_actual, pt.packing_date_actual)) AS FLOAT)) AS avg_lt
    FROM production_tracking pt
    INNER JOIN tabel_event e ON e.kode_event = pt.kode_event
    WHERE pt.cutting_date_actual IS NOT NULL 
      AND pt.packing_date_actual IS NOT NULL
    ";

        $stmtFallback = sqlsrv_query($connection, $sqlFallback);
        if ($stmtFallback && ($rowFallback = sqlsrv_fetch_array($stmtFallback, SQLSRV_FETCH_ASSOC))) {
            $valFallback = (float)($rowFallback['avg_lt'] ?? 0);
            if ($valFallback > 0) return round($valFallback, 1);
        }

        return 0.0;
    }

    /**
     * Menghitung rata-rata hari tersisa ke ETD untuk project OPEN
     * 
     * @return float|null Rata-rata hari tersisa (positif = masih ada waktu, negatif = overdue)
     */
    private static function getAverageDaysToEtd()
    {
        global $connection;

        $sql = "SELECT AVG(CAST(DATEDIFF(DAY, GETDATE(), etd) AS FLOAT)) AS avg_days
                FROM tabel_event
                WHERE status_delivery = 'OPEN' AND etd IS NOT NULL";
        $stmt = sqlsrv_query($connection, $sql);
        if ($stmt && ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))) {
            if ($row !== false && $row['avg_days'] !== null) {
                return round((float)$row['avg_days'], 1);
            }
        }
        return null;
    }
}
