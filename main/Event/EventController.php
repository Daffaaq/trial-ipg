<?php

/**
 * ============================================================
 * EVENT MANAGEMENT API
 * ============================================================
 * 
 * File ini menangani semua operasi CRUD untuk Event Management
 * dan Production Tracking.
 * 
 * Daftar Action:
 * - getAll      : Mengambil semua data event dengan filter
 * - insert      : Menambah event baru beserta production tracking
 * - update      : Mengupdate event dan production tracking
 * - delete      : Menghapus event dan production tracking terkait
 * - getDetail   : Mengambil detail event berdasarkan ID
 * - getSteps    : Mengambil status steps berdasarkan kode_event
 * 
 * @package EventManagement
 * @author [Your Name]
 * @version 1.0
 */

session_start();
include '../../helper/connection.php';
header("Content-Type: application/json");

// ============================================================
// 1. ERROR HANDLING
// ============================================================
// Matikan error reporting ke output (untuk production)
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Register handler untuk error fatal
register_shutdown_function('handleShutdown');
set_error_handler('handleError');

/**
 * Handle fatal error (shutdown)
 * Menangkap error fatal seperti E_ERROR, E_PARSE, dll
 */
function handleShutdown()
{
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Terjadi kesalahan internal server',
            'debug' => $error['message']
        ]);
        exit;
    }
}

/**
 * Handle error umum (non-fatal)
 * Menangkap error seperti E_WARNING, E_NOTICE, dll
 */
function handleError($errno, $errstr, $errfile, $errline)
{
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan: ' . $errstr,
        'file' => $errfile,
        'line' => $errline
    ]);
    exit;
}

// ============================================================
// 2. KONEKSI DATABASE
// ============================================================
if ($connection === false) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database Connection Failed']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            $action = $_GET['action'] ?? '';
            if (empty($action)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Action tidak valid']);
                exit;
            }
            handleEventActions($connection, $action);
            break;

        case 'POST':
            $action = $_POST['action'] ?? '';
            if (empty($action)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Action tidak valid']);
                exit;
            }
            handleEventActions($connection, $action);
            break;

        default:
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    ]);
    exit;
}

// ============================================================
// 3. ROUTER - HANDLER UTAMA
// ============================================================
/**
 * Router untuk menangani semua action
 * 
 * @param resource $connection Koneksi database
 * @param string $action Action yang diminta
 */
function handleEventActions($connection, $action)
{
    try {
        switch ($action) {
            case 'getAll':
                getAllEvents($connection);
                break;
            case 'insert':
                insertEvent($connection);
                break;
            case 'update':
                updateEvent($connection);
                break;
            case 'delete':
                deleteEvent($connection);
                break;
            case 'getDetail':
                getEventDetail($connection);
                break;
            case 'getSteps': // Mengambil status steps berdasarkan kode_event
                getEventSteps($connection);
                break;
            default:
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Aksi tidak valid']);
                break;
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        exit;
    }
}

// ============================================================
// 4. HELPER FUNCTIONS
// ============================================================
/**
 * Generate Kode Event otomatis
 * Format: [3 huruf segment][3 huruf customer][3 digit id]
 * Contoh: PRYMT001 (Premium YMT 001)
 * 
 * @param string $segment Nama segment
 * @param string $customer Nama customer
 * @param int $id ID dari tabel_event
 * @return string Kode event yang sudah diformat
 */
function generateKodeEvent($segment, $customer, $id)
{
    $segmentClean  = str_replace([' ', '.'], '', $segment ?? '');
    $customerClean = str_replace([' ', '.'], '', $customer ?? '');
    $idFormatted   = str_pad((string)$id, 3, '0', STR_PAD_LEFT);
    return strtoupper(substr($segmentClean, 0, 3) . substr($customerClean, 0, 3) . $idFormatted);
}

// ============================================================
// 5. CRUD HANDLERS
// ============================================================

/**
 * ============================================================
 * GET ALL EVENTS
 * ============================================================
 * Mengambil semua data event dengan fitur filter:
 * - Filter by Month (bulan ETD)
 * - Filter by Year (tahun ETD)
 * - Filter by Search (kode_event, customer, part_number)
 * 
 * Endpoint: GET ?action=getAll&month=6&year=2026&search=YMT
 * 
 * @param resource $connection Koneksi database
 */
function getAllEvents($connection)
{
    // 🔥 Ambil filter dari GET
    $month = isset($_GET['month']) ? (int)$_GET['month'] : '';
    $year = isset($_GET['year']) ? (int)$_GET['year'] : '';
    $search = isset($_GET['search']) ? $_GET['search'] : '';

    // 🔥 Build WHERE clause
    $where = [];
    $params = [];

    // Filter by Month (1-12)
    if (!empty($month) && $month > 0 && $month <= 12) {
        $where[] = "MONTH(te.etd) = ?";
        $params[] = $month;
    }

    // Filter by Year
    if (!empty($year) && $year > 0) {
        $where[] = "YEAR(te.etd) = ?";
        $params[] = $year;
    }

    // Filter by Search (kode_event, customer, part_number)
    if (!empty($search)) {
        $where[] = "(te.kode_event LIKE ? OR te.customer LIKE ? OR te.part_number LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

    // Query utama dengan JOIN ke production_tracking
    $sql = "SELECT 
        te.id,
        te.segment,
        te.customer,
        te.model,
        te.part_number,
        te.kode_event,
        te.qty_prod,
        te.etd,
        te.event_name,
        te.status_event,
        te.status_delivery,
        te.status_performance,
        te.progress,
        te.eta,
        te.notes,
        ISNULL(pt.qty_production, 0) AS delivery_qty,
        pt.total_cycle_time,
        pt.progres_delivery,
        te.created_at
    FROM tabel_event te
    LEFT JOIN production_tracking pt 
        ON te.kode_event = pt.kode_event
    $whereClause
    ORDER BY te.id DESC";

    $stmt = sqlsrv_query($connection, $sql, $params);

    if (!$stmt) {
        $errors = sqlsrv_errors();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengambil data', 'detail' => $errors]);
        exit;
    }

    $rows = [];
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        // Format DateTime objects ke string
        $etd = !empty($row['etd']) ? ($row['etd'] instanceof DateTime ? $row['etd']->format('Y-m-d') : $row['etd']) : '';
        $eta = !empty($row['eta']) ? ($row['eta'] instanceof DateTime ? $row['eta']->format('Y-m-d') : $row['eta']) : '';

        $rows[] = [
            'id' => $row['id'],
            'segment' => $row['segment'],
            'customer' => $row['customer'],
            'model' => $row['model'],
            'part_number' => $row['part_number'],
            'kode_event' => $row['kode_event'],
            'qty_prod' => $row['qty_prod'],
            'etd' => $etd,
            'eta' => $eta,
            'event_name' => $row['event_name'],
            'status_event' => $row['status_event'],
            'status_delivery' => $row['status_delivery'],
            'progress' => $row['progress'],
            'notes' => $row['notes'],
            'delivery_qty' => $row['delivery_qty'],
            'progres_delivery' => $row['progres_delivery'],
            'status_performance' => $row['status_performance'],
            'total_cycle_time' => $row['total_cycle_time']
        ];
    }

    http_response_code(200);
    echo json_encode(['status' => 'success', 'data' => $rows]);
    exit;
}

/**
 * ============================================================
 * INSERT EVENT
 * ============================================================
 * Menambah event baru beserta production tracking steps.
 * 
 * Proses:
 * 1. Insert ke tabel_event
 * 2. Generate kode_event jika kosong
 * 3. Insert/Update ke production_tracking
 * 4. Semua step default = 1 (ACTIVE) atau sesuai input
 * 
 * Endpoint: POST ?action=insert
 * Body: segment, customer, model, part_number, event_name, 
 *       qty_prod, status_event, etd, eta, notes, steps[]
 * 
 * @param resource $connection Koneksi database
 */
function insertEvent($connection)
{
    $segment = trim($_POST['segment'] ?? '');
    $customer = trim($_POST['customer'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $part_number = trim($_POST['part_number'] ?? '');
    $event_name = trim($_POST['event_name'] ?? '');
    $qty_prod = trim($_POST['qty_prod'] ?? '');
    $status_event = trim($_POST['status_event'] ?? '');
    $status_delivery = 'OPEN'; // Default: OPEN
    $progress = 0; // Default: 0%
    $etd = trim($_POST['etd'] ?? '');
    $eta = trim($_POST['eta'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $kode_event = trim($_POST['kode_event'] ?? '');

    // Steps dari FE (format: { cutting: 1, accessories: 0, ... })
    $steps = $_POST['steps'] ?? [];

    // Validasi: field wajib
    if (empty($segment) || empty($customer) || empty($part_number)) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'Segment, Customer, dan Part Number wajib diisi'
        ]);
        exit;
    }

    /* ======================================================
       1. INSERT EVENT
    ====================================================== */
    $sql = "INSERT INTO tabel_event 
            (segment, customer, model, part_number, event_name, qty_prod,
             status_event, status_delivery, progress, etd, eta, notes, kode_event, created_at) 
            OUTPUT INSERTED.id
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, GETDATE())";

    $params = [
        $segment,
        $customer,
        $model,
        $part_number,
        $event_name,
        $qty_prod,
        $status_event,
        $status_delivery,
        $progress,
        $etd,
        $eta,
        $notes,
        $kode_event
    ];

    $stmt = sqlsrv_prepare($connection, $sql, $params);

    if (!$stmt) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal prepare insert event',
            'detail' => sqlsrv_errors()
        ]);
        exit;
    }

    if (!sqlsrv_execute($stmt)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal insert event',
            'detail' => sqlsrv_errors()
        ]);
        exit;
    }

    // Ambil ID yang baru diinsert
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $newId = $row['id'];

    /* ======================================================
       2. GENERATE KODE EVENT (kalau kosong)
    ====================================================== */
    if (empty($kode_event)) {
        $kode_event = generateKodeEvent($segment, $customer, $newId);

        $sqlUpdate = "UPDATE tabel_event SET kode_event = ? WHERE id = ?";
        $updateStmt = sqlsrv_prepare($connection, $sqlUpdate, [$kode_event, $newId]);

        if ($updateStmt) {
            sqlsrv_execute($updateStmt);
        }
    }

    /* ======================================================
       3. INSERT/UPDATE PRODUCTION TRACKING
    ====================================================== */
    // Daftar semua step yang tersedia
    $stepsData = [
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

    $paramsStep = [$kode_event, $segment];

    // Set status untuk setiap step (default 1 = ACTIVE jika tidak ada input)
    foreach ($stepsData as $step) {
        $paramsStep[] = isset($steps[$step]) ? (int)$steps[$step] : 1; // default 1 (aktif)
    }

    // Cek apakah data sudah ada di production_tracking
    $checkSql = "SELECT COUNT(*) as cnt FROM production_tracking WHERE kode_event = ?";
    $checkStmt = sqlsrv_prepare($connection, $checkSql, [$kode_event]);
    sqlsrv_execute($checkStmt);
    $checkRow = sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC);

    if ($checkRow && $checkRow['cnt'] > 0) {
        // UPDATE existing
        $sqlStep = "
            UPDATE production_tracking SET
                segment = ?,
                cutting_status = ?, accessories_status = ?, crimping_status = ?,
                joint_status = ?, dipping_status = ?, soldering_status = ?,
                sub_assy_status = ?, fitting_status = ?, assembly_status = ?,
                electric_check_status = ?, trial_check_status = ?,
                quality_check_status = ?, packing_status = ?,
                updated_at = GETDATE()
            WHERE kode_event = ?
        ";
        $paramsStep[] = $kode_event; // untuk WHERE
        $paramsStep = array_merge([$segment], array_slice($paramsStep, 2, 13), [$kode_event]);
    } else {
        // INSERT new
        $sqlStep = "
            INSERT INTO production_tracking 
            (kode_event, segment, cutting_status, accessories_status, crimping_status,
             joint_status, dipping_status, soldering_status, sub_assy_status,
             fitting_status, assembly_status, electric_check_status,
             trial_check_status, quality_check_status, packing_status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, GETDATE())
        ";
    }

    $stmtStep = sqlsrv_prepare($connection, $sqlStep, $paramsStep);

    if (!$stmtStep) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal prepare production tracking',
            'detail' => sqlsrv_errors()
        ]);
        exit;
    }

    if (!sqlsrv_execute($stmtStep)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal insert/update production tracking',
            'detail' => sqlsrv_errors()
        ]);
        exit;
    }

    // ============================================================
    // HITUNG PROGRESS AWAL
    // ============================================================
    recalculateProgressAfterStepChange($connection, $kode_event);

    http_response_code(200);
    echo json_encode([
        'status' => 'success',
        'message' => 'Event & Production Tracking berhasil dibuat',
        'kode_event' => $kode_event,
        'event_id' => $newId
    ]);
    exit;
}

/**
 * ============================================================
 * GET EVENT DETAIL
 * ============================================================
 * Mengambil detail event berdasarkan ID termasuk status steps
 * 
 * Endpoint: GET ?action=getDetail&id={id}
 * 
 * @param resource $connection Koneksi database
 */
function getEventDetail($connection)
{
    $id = $_GET['id'] ?? '';

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ID wajib diisi']);
        exit;
    }

    // Ambil data event
    $sql = "SELECT * FROM tabel_event WHERE id = ?";
    $params = [$id];
    $stmt = sqlsrv_prepare($connection, $sql, $params);

    if (!$stmt) {
        $errors = sqlsrv_errors();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyiapkan query', 'detail' => $errors]);
        exit;
    }

    if (!sqlsrv_execute($stmt)) {
        $errors = sqlsrv_errors();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengeksekusi query', 'detail' => $errors]);
        exit;
    }

    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    if (!$row) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
        exit;
    }

    // Format dates (DateTime object → string)
    $etd = !empty($row['etd']) ? ($row['etd'] instanceof DateTime ? $row['etd']->format('Y-m-d') : $row['etd']) : '';
    $eta = !empty($row['eta']) ? ($row['eta'] instanceof DateTime ? $row['eta']->format('Y-m-d') : $row['eta']) : '';
    $created_at = !empty($row['created_at']) ? ($row['created_at'] instanceof DateTime ? $row['created_at']->format('Y-m-d H:i:s') : $row['created_at']) : '';
    $updated_at = !empty($row['updated_at']) ? ($row['updated_at'] instanceof DateTime ? $row['updated_at']->format('Y-m-d H:i:s') : $row['updated_at']) : '';

    $result = [
        'id' => $row['id'],
        'segment' => $row['segment'],
        'customer' => $row['customer'],
        'model' => $row['model'],
        'part_number' => $row['part_number'],
        'event_name' => $row['event_name'],
        'qty_prod' => $row['qty_prod'],
        'status_event' => $row['status_event'],
        'status_delivery' => $row['status_delivery'],
        'progress' => $row['progress'],
        'etd' => $etd,
        'eta' => $eta,
        'notes' => $row['notes'],
        'kode_event' => $row['kode_event'],
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ];

    // Ambil data steps dari production_tracking
    $kode_event = $row['kode_event'];
    if (!empty($kode_event)) {
        $sqlSteps = "SELECT 
            cutting_status, accessories_status, crimping_status,
            joint_status, dipping_status, soldering_status,
            sub_assy_status, fitting_status, assembly_status,
            electric_check_status, trial_check_status,
            quality_check_status, packing_status
        FROM production_tracking WHERE kode_event = ?";

        $stmtSteps = sqlsrv_prepare($connection, $sqlSteps, [$kode_event]);
        if ($stmtSteps && sqlsrv_execute($stmtSteps)) {
            $stepsRow = sqlsrv_fetch_array($stmtSteps, SQLSRV_FETCH_ASSOC);
            if ($stepsRow) {
                // Kirim status asli (0=INACTIVE, 1=ACTIVE, 2=DONE)
                $result['steps'] = [
                    'cutting' => (int)$stepsRow['cutting_status'],
                    'accessories' => (int)$stepsRow['accessories_status'],
                    'crimping' => (int)$stepsRow['crimping_status'],
                    'joint' => (int)$stepsRow['joint_status'],
                    'dipping' => (int)$stepsRow['dipping_status'],
                    'soldering' => (int)$stepsRow['soldering_status'],
                    'sub_assy' => (int)$stepsRow['sub_assy_status'],
                    'fitting' => (int)$stepsRow['fitting_status'],
                    'assembly' => (int)$stepsRow['assembly_status'],
                    'electric_check' => (int)$stepsRow['electric_check_status'],
                    'trial_check' => (int)$stepsRow['trial_check_status'],
                    'quality_check' => (int)$stepsRow['quality_check_status'],
                    'packing' => (int)$stepsRow['packing_status']
                ];
            }
        }
    }

    http_response_code(200);
    echo json_encode(['status' => 'success', 'data' => $result]);
    exit;
}

/**
 * ============================================================
 * UPDATE EVENT
 * ============================================================
 * Mengupdate event dan production tracking.
 * 
 * Proses:
 * 1. Update tabel_event
 * 2. Ambil status steps lama dari production_tracking
 * 3. Update production_tracking dengan steps baru
 * 4. Reset step yang dinonaktifkan (0)
 * 5. Re-hitung progress
 * 
 * Endpoint: POST ?action=update
 * Body: id, segment, customer, model, part_number, event_name,
 *       qty_prod, status_event, status_delivery, etd, eta, notes,
 *       kode_event, steps[]
 * 
 * @param resource $connection Koneksi database
 */
function updateEvent($connection)
{
    $id = $_POST['id'] ?? '';
    $segment = trim($_POST['segment'] ?? '');
    $customer = trim($_POST['customer'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $part_number = trim($_POST['part_number'] ?? '');
    $event_name = trim($_POST['event_name'] ?? '');

    // Konversi ke numeric dengan default value
    $qty_prod = isset($_POST['qty_prod']) && $_POST['qty_prod'] !== '' ? (int)$_POST['qty_prod'] : 0;
    $progress = 0;

    $status_event = trim($_POST['status_event'] ?? '');
    $status_delivery = trim($_POST['status_delivery'] ?? '');

    // Handle empty dates (NULL if empty)
    $etd = !empty($_POST['etd']) ? $_POST['etd'] : null;
    $eta = !empty($_POST['eta']) ? $_POST['eta'] : null;

    $notes = trim($_POST['notes'] ?? '');
    $kode_event = trim($_POST['kode_event'] ?? '');

    // Steps dari FE
    $steps = $_POST['steps'] ?? [];

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ID wajib diisi']);
        exit;
    }

    // ============================================================
    // CEK APAKAH DATA EVENT EXISTS
    // ============================================================
    $checkSql = "SELECT kode_event FROM tabel_event WHERE id = ?";
    $checkStmt = sqlsrv_prepare($connection, $checkSql, [$id]);
    sqlsrv_execute($checkStmt);
    $existing = sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC);

    if (!$existing) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Data event tidak ditemukan']);
        exit;
    }

    $old_kode_event = $existing['kode_event'];
    $new_kode_event = !empty($kode_event) ? $kode_event : $old_kode_event;

    // ============================================================
    // AMBIL DATA STEPS LAMA DARI PRODUCTION_TRACKING
    // ============================================================
    $oldSteps = [];
    $sqlOld = "SELECT 
        cutting_status, accessories_status, crimping_status,
        joint_status, dipping_status, soldering_status,
        sub_assy_status, fitting_status, assembly_status,
        electric_check_status, trial_check_status,
        quality_check_status, packing_status
    FROM production_tracking WHERE kode_event = ?";

    $stmtOld = sqlsrv_prepare($connection, $sqlOld, [$old_kode_event]);
    if ($stmtOld && sqlsrv_execute($stmtOld)) {
        $oldRow = sqlsrv_fetch_array($stmtOld, SQLSRV_FETCH_ASSOC);
        if ($oldRow) {
            $oldSteps = [
                'cutting' => (int)$oldRow['cutting_status'],
                'accessories' => (int)$oldRow['accessories_status'],
                'crimping' => (int)$oldRow['crimping_status'],
                'joint' => (int)$oldRow['joint_status'],
                'dipping' => (int)$oldRow['dipping_status'],
                'soldering' => (int)$oldRow['soldering_status'],
                'sub_assy' => (int)$oldRow['sub_assy_status'],
                'fitting' => (int)$oldRow['fitting_status'],
                'assembly' => (int)$oldRow['assembly_status'],
                'electric_check' => (int)$oldRow['electric_check_status'],
                'trial_check' => (int)$oldRow['trial_check_status'],
                'quality_check' => (int)$oldRow['quality_check_status'],
                'packing' => (int)$oldRow['packing_status']
            ];
        }
    }

    // ============================================================
    // UPDATE TABLE EVENT
    // ============================================================
    $sql = "UPDATE tabel_event SET 
        segment = ?, customer = ?, model = ?, part_number = ?, event_name = ?, 
        qty_prod = ?, status_event = ?, status_delivery = ?, progress = ?,
        etd = ?, eta = ?, notes = ?, kode_event = ?
    WHERE id = ?";

    $params = [
        $segment,
        $customer,
        $model,
        $part_number,
        $event_name,
        $qty_prod,
        $status_event,
        $status_delivery,
        $progress,
        $etd,
        $eta,
        $notes,
        $new_kode_event,
        $id
    ];

    $stmt = sqlsrv_prepare($connection, $sql, $params);

    if (!$stmt) {
        $errors = sqlsrv_errors();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyiapkan query update', 'detail' => $errors]);
        exit;
    }

    if (!sqlsrv_execute($stmt)) {
        $errors = sqlsrv_errors();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate data event', 'detail' => $errors]);
        exit;
    }

    // ============================================================
    // PROSES STEPS DARI INPUT
    // ============================================================
    $stepsData = [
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

    $stepValues = [];
    foreach ($stepsData as $step) {
        $stepValues[$step] = isset($steps[$step]) ? (int)$steps[$step] : 1; // default 1 (ACTIVE)
    }

    // ============================================================
    // CEK STEP YANG BERUBAH DARI AKTIF (1/2) → INACTIVE (0)
    // ============================================================
    $stepsToReset = [];
    foreach ($stepsData as $step) {
        $oldStatus = $oldSteps[$step] ?? 1;
        $newStatus = $stepValues[$step];

        // Jika dulu aktif (1 atau 2) dan sekarang inactive (0)
        if (($oldStatus === 1 || $oldStatus === 2) && $newStatus === 0) {
            $stepsToReset[] = $step;
        }
    }

    // ============================================================
    // UPDATE PRODUCTION_TRACKING
    // ============================================================
    $checkPtSql = "SELECT COUNT(*) as cnt FROM production_tracking WHERE kode_event = ?";
    $checkPtStmt = sqlsrv_prepare($connection, $checkPtSql, [$new_kode_event]);
    sqlsrv_execute($checkPtStmt);
    $ptExists = sqlsrv_fetch_array($checkPtStmt, SQLSRV_FETCH_ASSOC);

    if ($ptExists && $ptExists['cnt'] > 0) {
        // UPDATE existing
        $sqlStep = "
            UPDATE production_tracking SET
                segment = ?,
                cutting_status = ?, accessories_status = ?, crimping_status = ?,
                joint_status = ?, dipping_status = ?, soldering_status = ?,
                sub_assy_status = ?, fitting_status = ?, assembly_status = ?,
                electric_check_status = ?, trial_check_status = ?,
                quality_check_status = ?, packing_status = ?
            WHERE kode_event = ?
        ";

        $paramsStep = [
            $segment,
            $stepValues['cutting'],
            $stepValues['accessories'],
            $stepValues['crimping'],
            $stepValues['joint'],
            $stepValues['dipping'],
            $stepValues['soldering'],
            $stepValues['sub_assy'],
            $stepValues['fitting'],
            $stepValues['assembly'],
            $stepValues['electric_check'],
            $stepValues['trial_check'],
            $stepValues['quality_check'],
            $stepValues['packing'],
            $new_kode_event
        ];
    } else {
        // INSERT new
        $sqlStep = "
            INSERT INTO production_tracking 
            (kode_event, segment, cutting_status, accessories_status, crimping_status,
             joint_status, dipping_status, soldering_status, sub_assy_status,
             fitting_status, assembly_status, electric_check_status,
             trial_check_status, quality_check_status, packing_status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, GETDATE())
        ";

        $paramsStep = [
            $new_kode_event,
            $segment,
            $stepValues['cutting'],
            $stepValues['accessories'],
            $stepValues['crimping'],
            $stepValues['joint'],
            $stepValues['dipping'],
            $stepValues['soldering'],
            $stepValues['sub_assy'],
            $stepValues['fitting'],
            $stepValues['assembly'],
            $stepValues['electric_check'],
            $stepValues['trial_check'],
            $stepValues['quality_check'],
            $stepValues['packing']
        ];
    }

    $stmtStep = sqlsrv_prepare($connection, $sqlStep, $paramsStep);

    if (!$stmtStep) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal menyiapkan query production tracking',
            'detail' => sqlsrv_errors()
        ]);
        exit;
    }

    if (!sqlsrv_execute($stmtStep)) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal mengupdate production tracking',
            'detail' => sqlsrv_errors()
        ]);
        exit;
    }

    // ============================================================
    // RESET STEP YANG DI-NONAKTIFKAN
    // ============================================================
    $resetSteps = [];
    if (!empty($stepsToReset)) {
        foreach ($stepsToReset as $step) {
            // Reset semua data step (date_planned, date_actual, cycle_time, nama)
            $resetSql = "UPDATE production_tracking SET 
                {$step}_date_planned = NULL,
                {$step}_date_actual = NULL,
                {$step}_cycle_time = NULL,
                {$step}_nama = NULL,
                {$step}_status = 0
                WHERE kode_event = ?";

            $resetStmt = sqlsrv_prepare($connection, $resetSql, [$new_kode_event]);
            if ($resetStmt && sqlsrv_execute($resetStmt)) {
                $resetSteps[] = $step;
                // Log untuk debugging
                error_log("Step {$step} direset karena dinonaktifkan untuk kode_event: {$new_kode_event}");
            }
        }

        // ============================================================
        // RE-HITUNG PROGRESS SETELAH RESET STEP
        // ============================================================
        recalculateProgressAfterStepChange($connection, $new_kode_event);
    }

    // ============================================================
    // RESPONSE
    // ============================================================
    http_response_code(200);
    echo json_encode([
        'status' => 'success',
        'message' => 'Data event dan production steps berhasil diupdate',
        'reset_steps' => $resetSteps // Info step mana yang direset
    ]);
    exit;
}

/**
 * ============================================================
 * DELETE EVENT
 * ============================================================
 * Menghapus event dan production tracking terkait
 * 
 * Proses:
 * 1. Hapus production_tracking berdasarkan kode_event
 * 2. Hapus tabel_event berdasarkan id
 * 
 * Endpoint: POST ?action=delete
 * Body: id={id}
 * 
 * @param resource $connection Koneksi database
 */
function deleteEvent($connection)
{
    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ID wajib diisi']);
        exit;
    }

    // ============================================================
    // 1. HAPUS PRODUCTION_TRACKING (jika ada)
    // ============================================================
    $sqlCheck = "SELECT kode_event FROM tabel_event WHERE id = ?";
    $paramsCheck = [$id];
    $stmtCheck = sqlsrv_prepare($connection, $sqlCheck, $paramsCheck);

    if ($stmtCheck && sqlsrv_execute($stmtCheck)) {
        $row = sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC);
        if ($row && !empty($row['kode_event'])) {
            $sqlProd = "DELETE FROM production_tracking WHERE kode_event = ?";
            $paramsProd = [$row['kode_event']];
            $stmtProd = sqlsrv_prepare($connection, $sqlProd, $paramsProd);
            if ($stmtProd) {
                sqlsrv_execute($stmtProd);
            }
        }
    }

    // ============================================================
    // 2. HAPUS TABLE_EVENT
    // ============================================================
    $sql = "DELETE FROM tabel_event WHERE id = ?";
    $params = [$id];
    $stmt = sqlsrv_prepare($connection, $sql, $params);

    if (!$stmt) {
        $errors = sqlsrv_errors();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyiapkan query delete', 'detail' => $errors]);
        exit;
    }

    if (!sqlsrv_execute($stmt)) {
        $errors = sqlsrv_errors();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data event', 'detail' => $errors]);
        exit;
    }

    http_response_code(200);
    echo json_encode(['status' => 'success', 'message' => 'Data event berhasil dihapus']);
    exit;
}

/**
 * ============================================================
 * GET EVENT STEPS
 * ============================================================
 * Mengambil status steps berdasarkan kode_event
 * Digunakan untuk menampilkan progress detail di UI
 * 
 * Endpoint: GET ?action=getSteps&kode_event={kode_event}
 * 
 * @param resource $connection Koneksi database
 */
function getEventSteps($connection)
{
    $kode_event = $_GET['kode_event'] ?? '';

    if (empty($kode_event)) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'Kode Event wajib diisi'
        ]);
        exit;
    }

    $sql = "SELECT 
        cutting_status, accessories_status, crimping_status,
        joint_status, dipping_status, soldering_status,
        sub_assy_status, fitting_status, assembly_status,
        electric_check_status, trial_check_status,
        quality_check_status, packing_status
    FROM production_tracking 
    WHERE kode_event = ?";

    $stmt = sqlsrv_prepare($connection, $sql, [$kode_event]);

    if (!$stmt) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal menyiapkan query',
            'detail' => sqlsrv_errors()
        ]);
        exit;
    }

    if (!sqlsrv_execute($stmt)) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal mengeksekusi query',
            'detail' => sqlsrv_errors()
        ]);
        exit;
    }

    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    // Jika tidak ditemukan, kirim default (semua 0)
    if (!$row) {
        http_response_code(200);
        echo json_encode([
            'status' => 'success',
            'data' => [
                'steps' => [
                    'cutting' => 0,
                    'accessories' => 0,
                    'crimping' => 0,
                    'joint' => 0,
                    'dipping' => 0,
                    'soldering' => 0,
                    'sub_assy' => 0,
                    'fitting' => 0,
                    'assembly' => 0,
                    'electric_check' => 0,
                    'trial_check' => 0,
                    'quality_check' => 0,
                    'packing' => 0
                ]
            ]
        ]);
        exit;
    }

    // Kirim status asli (0=INACTIVE, 1=ACTIVE, 2=DONE)
    $steps = [
        'cutting' => (int)$row['cutting_status'],
        'accessories' => (int)$row['accessories_status'],
        'crimping' => (int)$row['crimping_status'],
        'joint' => (int)$row['joint_status'],
        'dipping' => (int)$row['dipping_status'],
        'soldering' => (int)$row['soldering_status'],
        'sub_assy' => (int)$row['sub_assy_status'],
        'fitting' => (int)$row['fitting_status'],
        'assembly' => (int)$row['assembly_status'],
        'electric_check' => (int)$row['electric_check_status'],
        'trial_check' => (int)$row['trial_check_status'],
        'quality_check' => (int)$row['quality_check_status'],
        'packing' => (int)$row['packing_status']
    ];

    http_response_code(200);
    echo json_encode([
        'status' => 'success',
        'data' => [
            'kode_event' => $kode_event,
            'steps' => $steps
        ]
    ]);
    exit;
}

// ============================================================
// 6. HELPER - REKALKULASI PROGRESS
// ============================================================

/**
 * ============================================================
 * RE-HITUNG PROGRESS SETELAH STEP BERUBAH
 * ============================================================
 * 
 * Fungsi ini menghitung ulang progress berdasarkan status steps
 * dan qty production.
 * 
 * Logika Progress:
 * - Progress Trial = (Completed Active Steps / Total Active Steps) * 100
 * - Progress Delivery = (Progress Trial * 50%) + (Qty Progress * 50%)
 * 
 * Dimana:
 * - Active Step = status 1 (ACTIVE) atau 2 (DONE)
 * - Completed = status 2 (DONE)
 * - Qty Progress = (qty_production / qty_prod) * 100
 * 
 * @param resource $connection Koneksi database
 * @param string $kode_event Kode event yang akan dihitung
 */
function recalculateProgressAfterStepChange($connection, $kode_event)
{
    // ============================================================
    // 1. AMBIL QTY PROD
    // ============================================================
    $sqlQty = "SELECT qty_prod FROM tabel_event WHERE kode_event = ?";
    $stmtQty = sqlsrv_prepare($connection, $sqlQty, [$kode_event]);
    sqlsrv_execute($stmtQty);
    $rowQty = sqlsrv_fetch_array($stmtQty, SQLSRV_FETCH_ASSOC);
    $qtyProd = $rowQty ? (int)$rowQty['qty_prod'] : 0;

    // ============================================================
    // 2. AMBIL SEMUA STATUS STEP & QTY PRODUCTION
    // ============================================================
    $sqlStatus = "SELECT 
        cutting_status, accessories_status, crimping_status,
        joint_status, dipping_status, soldering_status,
        sub_assy_status, fitting_status, assembly_status,
        electric_check_status, trial_check_status,
        quality_check_status, packing_status,
        qty_production
    FROM production_tracking WHERE kode_event = ?";

    $stmtStatus = sqlsrv_prepare($connection, $sqlStatus, [$kode_event]);
    sqlsrv_execute($stmtStatus);
    $rowStatus = sqlsrv_fetch_array($stmtStatus, SQLSRV_FETCH_ASSOC);

    if (!$rowStatus) return; // Tidak ada data, skip

    // ============================================================
    // 3. HITUNG PROGRESS TRIAL
    //    Hanya step dengan status 1 (ACTIVE) atau 2 (DONE) yang dihitung
    // ============================================================
    $statusFields = [
        'cutting_status',
        'accessories_status',
        'crimping_status',
        'joint_status',
        'dipping_status',
        'soldering_status',
        'sub_assy_status',
        'fitting_status',
        'assembly_status',
        'electric_check_status',
        'trial_check_status',
        'quality_check_status',
        'packing_status'
    ];

    $totalActive = 0;
    $completed = 0;
    foreach ($statusFields as $fn) {
        $status = $rowStatus[$fn] ?? 0;
        if ($status === 1 || $status === 2) { // ACTIVE atau DONE
            $totalActive++;
            if ($status === 2) $completed++; // DONE
        }
    }
    $progressTrial = $totalActive > 0 ? round(($completed / $totalActive) * 100, 2) : 0;

    // ============================================================
    // 4. HITUNG QTY PROGRESS
    // ============================================================
    $qtyProduction = (int)($rowStatus['qty_production'] ?? 0);
    $qtyProgress = 0;
    if ($qtyProd > 0) {
        $qtyProgress = round(($qtyProduction / $qtyProd) * 100, 2);
        if ($qtyProgress > 100) $qtyProgress = 100; // Cap at 100%
    }

    // ============================================================
    // 5. HITUNG PROGRESS DELIVERY
    //    Formula: 50% Trial + 50% Qty
    // ============================================================
    $progressDelivery = round(($progressTrial * 0.5) + ($qtyProgress * 0.5), 2);

    // ============================================================
    // 6. UPDATE DATABASE
    // ============================================================
    // Update progress di tabel_event
    $updateTrial = "UPDATE tabel_event SET progress = ? WHERE kode_event = ?";
    $stmtTrial = sqlsrv_prepare($connection, $updateTrial, [$progressTrial, $kode_event]);
    sqlsrv_execute($stmtTrial);

    // Update progres_delivery di production_tracking
    $updateDelivery = "UPDATE production_tracking SET progres_delivery = ? WHERE kode_event = ?";
    $stmtDelivery = sqlsrv_prepare($connection, $updateDelivery, [$progressDelivery, $kode_event]);
    sqlsrv_execute($stmtDelivery);

    // ============================================================
    // 7. LOG UNTUK DEBUG
    // ============================================================
    error_log("Progress re-calculated for {$kode_event}: Trial={$progressTrial}%, Delivery={$progressDelivery}%");
}
