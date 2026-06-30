<?php

/**
 * ============================================================
 * PRODUCTION TRACKING API
 * ============================================================
 * 
 * API untuk mengelola production tracking dan delivery
 * 
 * Daftar Action:
 * - getProductionView  : Ambil semua data production dengan filter
 * - getFilterOptions   : Ambil daftar event_name dan segment untuk filter
 * - updateProductionStep : Update data step production (status, date, cycle_time, operator)
 * - updateDelivery     : Update qty_production dan date_actual
 * 
 * @package ProductionTracking
 * @author [Your Name]
 * @version 1.0
 */

session_start();
include '../../helper/connection.php';
header("Content-Type: application/json");

// ============================================================
// 1. ERROR HANDLING
// ============================================================
ini_set('display_errors', 0);
error_reporting(E_ALL);

register_shutdown_function('handleShutdown');
set_error_handler('handleError');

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
            handleProductionActions($connection, $action);
            break;

        case 'POST':
            $action = $_POST['action'] ?? '';
            if (empty($action)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Action tidak valid']);
                exit;
            }
            handleProductionActions($connection, $action);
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
function handleProductionActions($connection, $action)
{
    try {
        switch ($action) {
            case 'getProductionView':
                getProductionView($connection);
                break;
            case 'getFilterOptions':
                getFilterOptions($connection);
                break;
            case 'updateProductionStep':
                updateProductionStep($connection);
                break;
            case 'updateDelivery':
                updateDelivery($connection);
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
// 4. GET FILTER OPTIONS
// ============================================================

/**
 * Mengambil daftar event_name dan segment yang unik untuk filter
 * 
 * Endpoint: GET ?action=getFilterOptions
 * Response: { status: 'success', data: { event_names: [...], segments: [...] } }
 * 
 * @param resource $connection Koneksi database
 */
function getFilterOptions($connection)
{
    // Ambil distinct event_name (tidak null dan tidak kosong)
    $sqlEventName = "SELECT DISTINCT event_name FROM tabel_event WHERE event_name IS NOT NULL AND event_name != '' ORDER BY event_name";
    $stmtEventName = sqlsrv_query($connection, $sqlEventName);

    $eventNames = [];
    if ($stmtEventName) {
        while ($row = sqlsrv_fetch_array($stmtEventName, SQLSRV_FETCH_ASSOC)) {
            $eventNames[] = $row['event_name'];
        }
    }

    // Ambil distinct segment (tidak null dan tidak kosong)
    $sqlSegment = "SELECT DISTINCT segment FROM tabel_event WHERE segment IS NOT NULL AND segment != '' ORDER BY segment";
    $stmtSegment = sqlsrv_query($connection, $sqlSegment);

    $segments = [];
    if ($stmtSegment) {
        while ($row = sqlsrv_fetch_array($stmtSegment, SQLSRV_FETCH_ASSOC)) {
            $segments[] = $row['segment'];
        }
    }

    http_response_code(200);
    echo json_encode([
        'status' => 'success',
        'data' => [
            'event_names' => $eventNames,
            'segments' => $segments
        ]
    ]);
    exit;
}

// ============================================================
// 5. GET PRODUCTION VIEW
// ============================================================

/**
 * Mengambil data production view lengkap dengan join tabel_event dan production_tracking
 * 
 * Fitur:
 * - Filter by event_name, segment, search (kode_event, customer, part_number)
 * - Sorting: OPEN dulu, baru CLOSED
 * - Data steps dengan format terstruktur
 * 
 * Endpoint: GET ?action=getProductionView&event_name=...&segment=...&search=...
 * Response: { status: 'success', data: [...] }
 * 
 * @param resource $connection Koneksi database
 */
function getProductionView($connection)
{
    // Step keys yang ada di database
    $stepKeys = [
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

    // Filter dari GET
    $eventName = $_GET['event_name'] ?? '';
    $segment = $_GET['segment'] ?? '';
    $search = $_GET['search'] ?? '';

    // Build WHERE clause
    $where = [];
    $params = [];

    if (!empty($eventName)) {
        $where[] = "te.event_name = ?";
        $params[] = $eventName;
    }

    if (!empty($segment)) {
        $where[] = "te.segment = ?";
        $params[] = $segment;
    }

    if (!empty($search)) {
        $where[] = "(te.kode_event LIKE ? OR te.customer LIKE ? OR te.part_number LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

    // ============================================================
    // 🔥 SORTING: OPEN dulu, baru CLOSED
    // ============================================================
    $orderBy = "ORDER BY 
        CASE 
            WHEN te.status_delivery = 'OPEN' THEN 0 
            WHEN te.status_delivery = 'CLOSED' THEN 1 
            ELSE 2 
        END, 
        te.id DESC";

    // Query ambil semua data event + production tracking
    $sql = "SELECT 
        te.id,
        te.kode_event,
        te.segment,
        te.customer,
        te.part_number,
        te.etd,
        te.qty_prod,
        te.status_delivery,
        te.progress,                    -- PROGRESS TRIAL (dari tabel_event)
        te.status_performance,
        te.event_name,
        pt.cutting_status,
        pt.cutting_date_planned AS cutting_date_plan,
        pt.cutting_date_actual,
        pt.cutting_cycle_time AS cutting_ct_sec,
        pt.cutting_nama AS cutting_operator,
        pt.accessories_status,
        pt.accessories_date_planned AS accessories_date_plan,
        pt.accessories_date_actual,
        pt.accessories_cycle_time AS accessories_ct_sec,
        pt.accessories_nama AS accessories_operator,
        pt.crimping_status,
        pt.crimping_date_planned AS crimping_date_plan,
        pt.crimping_date_actual,
        pt.crimping_cycle_time AS crimping_ct_sec,
        pt.crimping_nama AS crimping_operator,
        pt.joint_status,
        pt.joint_date_planned AS joint_date_plan,
        pt.joint_date_actual,
        pt.joint_cycle_time AS joint_ct_sec,
        pt.joint_nama AS joint_operator,
        pt.dipping_status,
        pt.dipping_date_planned AS dipping_date_plan,
        pt.dipping_date_actual,
        pt.dipping_cycle_time AS dipping_ct_sec,
        pt.dipping_nama AS dipping_operator,
        pt.soldering_status,
        pt.soldering_date_planned AS soldering_date_plan,
        pt.soldering_date_actual,
        pt.soldering_cycle_time AS soldering_ct_sec,
        pt.soldering_nama AS soldering_operator,
        pt.sub_assy_status,
        pt.sub_assy_date_planned AS sub_assy_date_plan,
        pt.sub_assy_date_actual,
        pt.sub_assy_cycle_time AS sub_assy_ct_sec,
        pt.sub_assy_nama AS sub_assy_operator,
        pt.fitting_status,
        pt.fitting_date_planned AS fitting_date_plan,
        pt.fitting_date_actual,
        pt.fitting_cycle_time AS fitting_ct_sec,
        pt.fitting_nama AS fitting_operator,
        pt.assembly_status,
        pt.assembly_date_planned AS assembly_date_plan,
        pt.assembly_date_actual,
        pt.assembly_cycle_time AS assembly_ct_sec,
        pt.assembly_nama AS assembly_operator,
        pt.electric_check_status,
        pt.electric_check_date_planned AS electric_check_date_plan,
        pt.electric_check_date_actual,
        pt.electric_check_cycle_time AS electric_check_ct_sec,
        pt.electric_check_nama AS electric_check_operator,
        pt.trial_check_status,
        pt.trial_check_date_planned AS trial_check_date_plan,
        pt.trial_check_date_actual,
        pt.trial_check_cycle_time AS trial_check_ct_sec,
        pt.trial_check_nama AS trial_check_operator,
        pt.quality_check_status,
        pt.quality_check_date_planned AS quality_check_date_plan,
        pt.quality_check_date_actual,
        pt.quality_check_cycle_time AS quality_check_ct_sec,
        pt.quality_check_nama AS quality_check_operator,
        pt.packing_status,
        pt.packing_date_planned AS packing_date_plan,
        pt.packing_date_actual,
        pt.packing_cycle_time AS packing_ct_sec,
        pt.packing_nama AS packing_operator,
        pt.qty_production AS delivery_qty,
        pt.date_actual AS delivery_date,
        pt.balance_stock,            -- BALANCE
        pt.progres_delivery          -- PROGRESS DELIVERY (langsung dari database)
    FROM tabel_event te
    LEFT JOIN production_tracking pt 
        ON te.kode_event = pt.kode_event
    $whereClause
    $orderBy";

    $stmt = sqlsrv_query($connection, $sql, $params);

    if (!$stmt) {
        $errors = sqlsrv_errors();
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal mengambil data production view',
            'detail' => $errors
        ]);
        exit;
    }

    $rows = [];
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        // Format ETD
        $etd = !empty($row['etd']) ? ($row['etd'] instanceof DateTime ? $row['etd']->format('Y-m-d') : $row['etd']) : '';

        // ============================================================
        // BUILD STEPS DATA - LANGSUNG DARI DATABASE
        // ============================================================
        $steps = [];
        foreach ($stepKeys as $key) {
            $steps[$key] = [
                'date_plan' => !empty($row[$key . '_date_plan']) ?
                    ($row[$key . '_date_plan'] instanceof DateTime ? $row[$key . '_date_plan']->format('Y-m-d') : $row[$key . '_date_plan']) : null,
                'date_actual' => !empty($row[$key . '_date_actual']) ?
                    ($row[$key . '_date_actual'] instanceof DateTime ? $row[$key . '_date_actual']->format('Y-m-d') : $row[$key . '_date_actual']) : null,
                'ct_sec' => $row[$key . '_ct_sec'] ?? null,
                'status' => (int)($row[$key . '_status'] ?? 0),
                'operator' => $row[$key . '_operator'] ?? '-'
            ];
        }

        // ============================================================
        // DELIVERY DATA - LANGSUNG DARI DATABASE
        // ============================================================
        $deliveryQty = (int)($row['delivery_qty'] ?? 0);
        $qty = (int)($row['qty_prod'] ?? 0);

        // BALANCE dari database (sudah dihitung di updateProductionStep)
        $balance = (int)($row['balance_stock'] ?? 0);

        // PROGRESS DELIVERY dari database (sudah dihitung di updateProductionStep)
        $deliveryProgress = (float)($row['progres_delivery'] ?? 0);

        $rows[] = [
            'id' => (int)$row['id'],
            'kode_event' => $row['kode_event'] ?? '',
            'segment' => $row['segment'] ?? '',
            'customer' => $row['customer'] ?? '',
            'part_number' => $row['part_number'] ?? '',
            'event_name' => $row['event_name'] ?? '',
            'etd' => $etd,
            'qty' => $qty,
            'steps' => $steps,
            'delivery_qty' => $deliveryQty,
            'delivery_date' => !empty($row['delivery_date']) ?
                ($row['delivery_date'] instanceof DateTime ? $row['delivery_date']->format('Y-m-d') : $row['delivery_date']) : null,
            'balance' => $balance,
            'delivery_progress' => $deliveryProgress,
            'progress' => (float)($row['progress'] ?? 0),
            'status_delivery' => $row['status_delivery'] ?? 'OPEN',
            'status_performance' => $row['status_performance'] ?? null
        ];
    }

    http_response_code(200);
    echo json_encode([
        'status' => 'success',
        'data' => $rows
    ]);
    exit;
}

// ============================================================
// 6. UPDATE PRODUCTION STEP
// ============================================================

/**
 * Update data production step (status, date_plan, date_actual, cycle_time, operator)
 * 
 * Fitur:
 * - Mendukung 3 level status: 0=Inactive, 1=Active, 2=Done
 * - Auto update status ke Done (2) jika semua inputan terisi
 * - Auto update progress trial dan progress delivery
 * - Validasi urutan actual date (tidak boleh lebih kecil dari step sebelumnya)
 * 
 * Endpoint: POST ?action=updateProductionStep
 * Body: { id, section, field, value }
 * 
 * @param resource $connection Koneksi database
 */
function updateProductionStep($connection)
{
    try {
        // Ambil input dari POST (bisa dari form data atau raw JSON)
        $input = $_POST;
        if (empty($input)) {
            $rawInput = file_get_contents('php://input');
            $input = json_decode($rawInput, true);
        }

        if (empty($input)) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'Data tidak valid'
            ]);
            exit;
        }

        $id = $input['id'] ?? null;
        $section = strtolower($input['section'] ?? '');
        $field = $input['field'] ?? '';
        $value = $input['value'] ?? null;

        // Validasi parameter
        if (empty($id) || empty($section) || empty($field)) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'Parameter tidak lengkap: id, section, field wajib diisi'
            ]);
            exit;
        }

        // ============================================================
        // AMBIL DATA EVENT
        // ============================================================
        $queryEvent = "SELECT segment, kode_event, qty_prod FROM tabel_event WHERE id = ?";
        $stmtEvent = sqlsrv_query($connection, $queryEvent, array($id));

        if ($stmtEvent === false || !sqlsrv_has_rows($stmtEvent)) {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'message' => 'Event tidak ditemukan'
            ]);
            exit;
        }

        $event = sqlsrv_fetch_array($stmtEvent, SQLSRV_FETCH_ASSOC);
        $segment = $event['segment'];
        $kode_event = $event['kode_event'];
        $qty_prod = (int)$event['qty_prod'];

        // ============================================================
        // MAPPING SECTION KE DATABASE
        // ============================================================
        $sectionMapping = [
            'cutting' => 'cutting',
            'accessories' => 'accessories',
            'crimping' => 'crimping',
            'joint' => 'joint',
            'dipping' => 'dipping',
            'soldering' => 'soldering',
            'sub_assy' => 'sub_assy',
            'fitting' => 'fitting',
            'assembly' => 'assembly',
            'electric_check' => 'electric_check',
            'trial_check' => 'trial_check',
            'quality_check' => 'quality_check',
            'packing' => 'packing'
        ];

        if (!isset($sectionMapping[$section])) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'Section tidak valid: ' . $section
            ]);
            exit;
        }

        $dbSection = $sectionMapping[$section];

        // ============================================================
        // MAPPING FIELD KE DATABASE
        // ============================================================
        $dbField = '';
        $dbValue = null;

        switch ($field) {
            case 'date_plan':
                $dbField = $dbSection . '_date_planned';
                $dbValue = !empty($value) ? $value : null;
                break;

            case 'date_actual':
                $dbField = $dbSection . '_date_actual';
                $dbValue = !empty($value) ? $value : null;

                // ============================================================
                // VALIDASI URUTAN ACTUAL DATE
                // Step inactive (status=0) dilewati
                // Actual date tidak boleh lebih kecil dari step aktif sebelumnya
                // ============================================================
                if (!empty($dbValue)) {

                    $sectionsOrder = [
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

                    $currentIndex = array_search($dbSection, $sectionsOrder);

                    if ($currentIndex > 0) {

                        $sqlTracking = "SELECT * FROM production_tracking WHERE kode_event = ?";
                        $stmtTracking = sqlsrv_query($connection, $sqlTracking, [$kode_event]);

                        if ($stmtTracking !== false && sqlsrv_has_rows($stmtTracking)) {

                            $trackingRow = sqlsrv_fetch_array($stmtTracking, SQLSRV_FETCH_ASSOC);

                            $previousSection = null;

                            // Cari section aktif sebelumnya
                            for ($i = $currentIndex - 1; $i >= 0; $i--) {

                                $sec = $sectionsOrder[$i];
                                $statusField = $sec . '_status';

                                $status = (int)($trackingRow[$statusField] ?? 0);

                                // Lewati yang inactive
                                if ($status === 0) {
                                    continue;
                                }

                                $previousSection = $sec;
                                break;
                            }

                            // Jika ditemukan step aktif sebelumnya
                            if ($previousSection) {

                                $prevDateField = $previousSection . '_date_actual';
                                $prevDate = $trackingRow[$prevDateField] ?? null;

                                if (!empty($prevDate)) {

                                    $inputDate = new DateTime($dbValue);

                                    if ($prevDate instanceof DateTime) {
                                        $previousDate = $prevDate;
                                    } else {
                                        $previousDate = new DateTime($prevDate);
                                    }

                                    // Input harus >= previous step
                                    if ($inputDate < $previousDate) {

                                        http_response_code(400);
                                        echo json_encode([
                                            'status' => 'error',
                                            'message' => sprintf(
                                                '%s actual date tidak boleh lebih kecil dari %s actual date (%s)',
                                                strtoupper(str_replace('_', ' ', $dbSection)),
                                                strtoupper(str_replace('_', ' ', $previousSection)),
                                                $previousDate->format('d-m-Y')
                                            )
                                        ]);
                                        exit;
                                    }
                                }
                            }
                        }
                    }
                }
                break;

            case 'ct_sec':
                $dbField = $dbSection . '_cycle_time';
                if (!empty($value)) {
                    $intValue = (int)$value;
                    if ($intValue < 0) {
                        http_response_code(400);
                        echo json_encode([
                            'status' => 'error',
                            'message' => 'Cycle time tidak boleh kurang dari 0'
                        ]);
                        exit;
                    }
                    $dbValue = $intValue;
                } else {
                    $dbValue = null;
                }
                break;

            case 'operator':
                $dbField = $dbSection . '_nama';
                $dbValue = !empty($value) ? $value : null;
                break;

            case 'status':
                $dbField = $dbSection . '_status';
                $intVal = (int)$value;
                // Validasi: hanya boleh 0, 1, atau 2
                if (!in_array($intVal, [0, 1, 2])) {
                    http_response_code(400);
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Status harus 0 (Inactive), 1 (Active), atau 2 (Done)'
                    ]);
                    exit;
                }
                $dbValue = $intVal;
                break;

            default:
                http_response_code(400);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Field tidak valid: ' . $field
                ]);
                exit;
        }

        // ============================================================
        // CEK ATAU BUAT PRODUCTION_TRACKING
        // ============================================================
        $queryCheck = "SELECT id FROM production_tracking WHERE kode_event = ?";
        $stmtCheck = sqlsrv_query($connection, $queryCheck, array($kode_event));

        if ($stmtCheck === false) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal cek data: ' . print_r(sqlsrv_errors(), true)
            ]);
            exit;
        }

        $trackingId = null;
        $rowStatus = '';

        if (sqlsrv_has_rows($stmtCheck)) {
            // UPDATE
            $row = sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC);
            $trackingId = $row['id'];

            $query = "UPDATE production_tracking SET 
                      $dbField = ?, 
                      updated_at = GETDATE()
                      WHERE id = ?";
            $params = array($dbValue, $trackingId);
            $rowStatus = 'updated';
        } else {
            // INSERT BARU
            $query = "INSERT INTO production_tracking 
                      (kode_event, segment, noreg, $dbField, created_at, updated_at) 
                      VALUES (?, ?, ?, ?, GETDATE(), GETDATE())";
            $params = array($kode_event, $segment, $_SESSION['noreg'], $dbValue);
            $rowStatus = 'inserted';
        }

        $stmt = sqlsrv_query($connection, $query, $params);

        if ($stmt === false) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal update data: ' . print_r(sqlsrv_errors(), true)
            ]);
            exit;
        }

        // ============================================================
        // AUTO UPDATE STATUS KE DONE (2) JIKA SEMUA INPUTAN TERISI
        // ============================================================
        if ($field !== 'status') {
            // Ambil data step terbaru
            $sqlStep = "SELECT 
                {$dbSection}_date_planned,
                {$dbSection}_date_actual,
                {$dbSection}_cycle_time,
                {$dbSection}_nama,
                {$dbSection}_status
            FROM production_tracking WHERE kode_event = ?";

            $stmtStep = sqlsrv_query($connection, $sqlStep, array($kode_event));

            if ($stmtStep !== false && sqlsrv_has_rows($stmtStep)) {
                $stepRow = sqlsrv_fetch_array($stmtStep, SQLSRV_FETCH_ASSOC);
                $currentStatus = (int)($stepRow[$dbSection . '_status'] ?? 0);

                // Hanya proses jika status bukan 0 (Inactive)
                if ($currentStatus !== 0) {
                    // Cek apakah semua inputan terisi
                    $isComplete = !empty($stepRow[$dbSection . '_date_planned']) &&
                        !empty($stepRow[$dbSection . '_date_actual']) &&
                        !empty($stepRow[$dbSection . '_cycle_time']) &&
                        !empty($stepRow[$dbSection . '_nama']) &&
                        $stepRow[$dbSection . '_nama'] !== '-';

                    $newStatus = $isComplete ? 2 : 1;

                    if ($newStatus !== $currentStatus) {
                        $updateStatusSql = "UPDATE production_tracking SET {$dbSection}_status = ? WHERE kode_event = ?";
                        sqlsrv_query($connection, $updateStatusSql, array($newStatus, $kode_event));
                    }
                }
            }
        }

        // ============================================================
        // UPDATE TOTAL CYCLE TIME
        // ============================================================
        $updateTotalSql = "
            UPDATE production_tracking
            SET total_cycle_time = (
                ISNULL(cutting_cycle_time, 0) +
                ISNULL(accessories_cycle_time, 0) +
                ISNULL(crimping_cycle_time, 0) +
                ISNULL(joint_cycle_time, 0) +
                ISNULL(dipping_cycle_time, 0) +
                ISNULL(soldering_cycle_time, 0) +
                ISNULL(sub_assy_cycle_time, 0) +
                ISNULL(fitting_cycle_time, 0) +
                ISNULL(assembly_cycle_time, 0) +
                ISNULL(electric_check_cycle_time, 0) +
                ISNULL(trial_check_cycle_time, 0) +
                ISNULL(quality_check_cycle_time, 0) +
                ISNULL(packing_cycle_time, 0)
            )
            WHERE kode_event = ?";
        sqlsrv_query($connection, $updateTotalSql, array($kode_event));

        // ============================================================
        // HITUNG PROGRESS TRIAL & PROGRESS DELIVERY
        // ============================================================
        $progressTrial = 0;
        $progressDelivery = 0;
        $totalCycleTime = 0;

        $sqlProgress = "
            SELECT 
                COALESCE(cutting_status, 0) AS cutting_status,
                COALESCE(accessories_status, 0) AS accessories_status,
                COALESCE(crimping_status, 0) AS crimping_status,
                COALESCE(joint_status, 0) AS joint_status,
                COALESCE(dipping_status, 0) AS dipping_status,
                COALESCE(soldering_status, 0) AS soldering_status,
                COALESCE(sub_assy_status, 0) AS sub_assy_status,
                COALESCE(fitting_status, 0) AS fitting_status,
                COALESCE(assembly_status, 0) AS assembly_status,
                COALESCE(electric_check_status, 0) AS electric_check_status,
                COALESCE(trial_check_status, 0) AS trial_check_status,
                COALESCE(quality_check_status, 0) AS quality_check_status,
                COALESCE(packing_status, 0) AS packing_status,
                qty_production,
                COALESCE(total_cycle_time, 0) AS total_cycle_time
            FROM production_tracking 
            WHERE kode_event = ?";

        $stmtProgress = sqlsrv_query($connection, $sqlProgress, array($kode_event));

        if ($stmtProgress !== false && sqlsrv_has_rows($stmtProgress)) {
            $rowProgress = sqlsrv_fetch_array($stmtProgress, SQLSRV_FETCH_ASSOC);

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

            // HITUNG PROGRESS TRIAL - HANYA STEP AKTIF (1 atau 2)
            $totalActive = 0;
            $completed = 0;
            foreach ($statusFields as $fn) {
                $status = $rowProgress[$fn] ?? 0;
                if ($status === 1 || $status === 2) {
                    $totalActive++;
                    if ($status === 2) $completed++;
                }
            }
            $progressTrial = $totalActive > 0 ? round(($completed / $totalActive) * 100, 2) : 0;

            // HITUNG QTY PROGRESS
            $qtyProduction = (int)($rowProgress['qty_production'] ?? 0);
            $qtyProgress = 0;
            if ($qty_prod > 0) {
                $qtyProgress = round(($qtyProduction / $qty_prod) * 100, 2);
                if ($qtyProgress > 100) $qtyProgress = 100;
            }

            // PROGRESS DELIVERY = (50% × Trial) + (50% × Qty)
            $progressDelivery = round(($progressTrial * 0.5) + ($qtyProgress * 0.5), 2);
            $totalCycleTime = (int)($rowProgress['total_cycle_time'] ?? 0);

            // UPDATE progress di tabel_event
            $updateProgressSql = "UPDATE tabel_event SET progress = ? WHERE kode_event = ?";
            sqlsrv_query($connection, $updateProgressSql, array($progressTrial, $kode_event));

            // UPDATE progres_delivery di production_tracking
            $updateDeliverySql = "UPDATE production_tracking SET progres_delivery = ? WHERE kode_event = ?";
            sqlsrv_query($connection, $updateDeliverySql, array($progressDelivery, $kode_event));
        }

        // ============================================================
        // AMBIL DATA TERBARU
        // ============================================================
        $queryGetUpdated = "SELECT * FROM production_tracking WHERE kode_event = ?";
        $stmtGetUpdated = sqlsrv_query($connection, $queryGetUpdated, array($kode_event));
        $updatedRow = null;
        if ($stmtGetUpdated !== false && sqlsrv_has_rows($stmtGetUpdated)) {
            $updatedRow = sqlsrv_fetch_array($stmtGetUpdated, SQLSRV_FETCH_ASSOC);
        }

        http_response_code(200);
        echo json_encode([
            'status' => 'success',
            'message' => 'Data berhasil diupdate',
            'progress_trial' => $progressTrial,
            'progress_delivery' => $progressDelivery,
            'total_cycle_time' => $totalCycleTime,
            'row_status' => $rowStatus,
            'kode_event' => $kode_event,
            'updated_data' => $updatedRow,
            'debug' => [
                'field' => $dbField,
                'value' => $dbValue,
                'section' => $section
            ]
        ]);
        exit;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ]);
        exit;
    }
}

// ============================================================
// 7. UPDATE DELIVERY
// ============================================================

/**
 * Update delivery data (qty_production dan date_actual)
 * 
 * Fitur:
 * - Auto hitung balance_stock
 * - Auto hitung progress delivery
 * - Auto update status_performance (FASTER/DELAY/ON SCHEDULE)
 * - Auto close event jika progress >= 100% dan date_actual terisi
 * 
 * Endpoint: POST ?action=updateDelivery
 * Body: { id, field (delivery_qty/delivery_date), value }
 * 
 * @param resource $connection Koneksi database
 */
function updateDelivery($connection)
{
    try {
        // Ambil input dari POST
        $id = $_POST['id'] ?? null;
        $field = $_POST['field'] ?? '';
        $value = $_POST['value'] ?? '';

        // Validasi parameter
        if (empty($id) || empty($field)) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'Parameter tidak lengkap: id dan field wajib diisi'
            ]);
            exit;
        }

        // Validasi field
        $validFields = ['delivery_qty', 'delivery_date'];
        if (!in_array($field, $validFields)) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'Field tidak valid'
            ]);
            exit;
        }

        // ============================================================
        // AMBIL DATA EVENT
        // ============================================================
        $queryEvent = "SELECT segment, qty_prod, kode_event, etd FROM tabel_event WHERE id = ?";
        $stmtEvent = sqlsrv_query($connection, $queryEvent, array($id));

        if ($stmtEvent === false || !sqlsrv_has_rows($stmtEvent)) {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'message' => 'Event tidak ditemukan'
            ]);
            exit;
        }

        $rowEvent = sqlsrv_fetch_array($stmtEvent, SQLSRV_FETCH_ASSOC);
        $segment = $rowEvent['segment'];
        $qtyProd = (int)$rowEvent['qty_prod'];
        $kodeEvent = $rowEvent['kode_event'];
        $etd = $rowEvent['etd'];

        // ============================================================
        // FORMAT VALUE
        // ============================================================
        if ($field === 'delivery_date') {
            $dbValue = !empty($value) ? $value : null;
        } else {
            $dbValue = !empty($value) ? (int)$value : 0;
        }

        // ============================================================
        // CEK ATAU BUAT PRODUCTION_TRACKING
        // ============================================================
        $queryCheck = "SELECT id, qty_production, balance_stock, date_actual 
                       FROM production_tracking 
                       WHERE kode_event = ?";
        $stmtCheck = sqlsrv_query($connection, $queryCheck, array($kodeEvent));

        if ($stmtCheck === false) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal cek data: ' . print_r(sqlsrv_errors(), true)
            ]);
            exit;
        }

        $balanceStock = 0;

        if (sqlsrv_has_rows($stmtCheck)) {
            // UPDATE
            $row = sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC);
            $trackingId = $row['id'];

            if ($field === 'delivery_qty') {
                // Hitung balance: jika delivery melebihi qty_prod
                $balanceStock = max(0, (int)$dbValue - (int)$qtyProd);

                $query = "UPDATE production_tracking SET 
                          qty_production = ?, 
                          balance_stock = ?, 
                          updated_at = GETDATE() 
                          WHERE id = ?";
                $params = array($dbValue, $balanceStock, $trackingId);
            } else {
                $query = "UPDATE production_tracking SET 
                          date_actual = ?, 
                          updated_at = GETDATE() 
                          WHERE id = ?";
                $params = array($dbValue, $trackingId);
                $balanceStock = (int)$row['balance_stock'];
            }
        } else {
            // INSERT
            if ($field === 'delivery_qty') {
                $balanceStock = max(0, (int)$dbValue - (int)$qtyProd);

                $query = "INSERT INTO production_tracking 
                          (kode_event, segment, noreg, qty_production, balance_stock, created_at, updated_at) 
                          VALUES (?, ?, ?, ?, ?, GETDATE(), GETDATE())";
                $params = array($kodeEvent, $segment, $_SESSION['noreg'], $dbValue, $balanceStock);
            } else {
                $query = "INSERT INTO production_tracking 
                          (kode_event, segment, noreg, date_actual, qty_production, balance_stock, created_at, updated_at) 
                          VALUES (?, ?, ?, ?, 0, 0, GETDATE(), GETDATE())";
                $params = array($kodeEvent, $segment, $_SESSION['noreg'], $dbValue);
            }
        }

        $stmt = sqlsrv_query($connection, $query, $params);

        if ($stmt === false) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal update delivery: ' . print_r(sqlsrv_errors(), true)
            ]);
            exit;
        }

        // ============================================================
        // HITUNG PROGRESS DELIVERY (hanya saat update delivery_qty)
        // ============================================================
        $progressDelivery = 0;
        $progressTrial = 0;

        if ($field === 'delivery_qty') {
            // Ambil progress trial dari tabel_event
            $queryGetProgressTrial = "SELECT progress FROM tabel_event WHERE kode_event = ?";
            $stmtGetProgressTrial = sqlsrv_query($connection, $queryGetProgressTrial, array($kodeEvent));

            if ($stmtGetProgressTrial !== false && sqlsrv_has_rows($stmtGetProgressTrial)) {
                $rowTrial = sqlsrv_fetch_array($stmtGetProgressTrial, SQLSRV_FETCH_ASSOC);
                $progressTrial = (float)($rowTrial['progress'] ?? 0);
            }

            // Hitung qty progress
            $qtyProgress = 0;
            if ($qtyProd > 0) {
                $qtyProgress = round(($dbValue / $qtyProd) * 100, 2);
                if ($qtyProgress > 100) $qtyProgress = 100;
            }

            // progres_delivery = 50% trial + 50% delivery qty
            $progressDelivery = round(($progressTrial * 0.5) + ($qtyProgress * 0.5), 2);

            // Update progres_delivery di database
            $queryUpdateProgress = "UPDATE production_tracking SET progres_delivery = ? WHERE kode_event = ?";
            sqlsrv_query($connection, $queryUpdateProgress, array($progressDelivery, $kodeEvent));
        }

        // ============================================================
        // AMBIL DATA TERBARU UNTUK EVALUASI
        // ============================================================
        $queryGetData = "SELECT 
                            pt.id,
                            ISNULL(pt.qty_production, 0) AS delivery_qty,
                            CONVERT(varchar, pt.date_actual, 120) AS delivery_date,
                            ISNULL(pt.balance_stock, 0) AS delivery_balance,
                            ISNULL(pt.progres_delivery, 0) AS progress_delivery,
                            te.status_performance,
                            te.status_delivery,
                            CONVERT(varchar, te.etd, 120) AS etd,
                            te.qty_prod
                         FROM tabel_event te
                         LEFT JOIN production_tracking pt ON pt.kode_event = te.kode_event
                         WHERE te.kode_event = ?";

        $stmtGetData = sqlsrv_query($connection, $queryGetData, array($kodeEvent));
        $updatedData = null;

        if ($stmtGetData !== false && sqlsrv_has_rows($stmtGetData)) {
            $updatedData = sqlsrv_fetch_array($stmtGetData, SQLSRV_FETCH_ASSOC);
        }

        // ============================================================
        // EVALUASI STATUS CLOSED & PERFORMANCE
        // ============================================================
        if ($updatedData) {
            $progressDeliveryFinal = (float)($updatedData['progress_delivery'] ?? 0);
            $actualDate = $updatedData['delivery_date'] ?? null;
            $etdLatest = $updatedData['etd'] ?? null;

            /**
             * 🔥 LOGIKA CLOSED:
             * Event dianggap CLOSED jika:
             * 1. progress_delivery >= 100%
             * 2. date_actual (delivery_date) sudah diisi
             * 
             * Khusus untuk update delivery_date, kita cek langsung apakah
             * delivery_qty sudah >= qty_prod atau progress_delivery >= 100%
             */
            $isClosed = false;

            if ($field === 'delivery_date') {
                // Untuk update tanggal: cek apakah delivery_qty sudah >= qty_prod
                $currentDeliveryQty = (int)($updatedData['delivery_qty'] ?? 0);
                if ($currentDeliveryQty >= $qtyProd && !empty($actualDate)) {
                    $isClosed = true;
                }
            } else {
                // Untuk update qty: cek progress_delivery >= 100% DAN date_actual terisi
                $isClosed = ($progressDeliveryFinal >= 100 && !empty($actualDate));
            }

            if ($isClosed) {
                // Set status_delivery = CLOSED
                $queryUpdateStatus = "UPDATE tabel_event SET status_delivery = 'CLOSED' WHERE kode_event = ?";
                sqlsrv_query($connection, $queryUpdateStatus, array($kodeEvent));

                // ============================================================
                // HITUNG PERFORMANCE (FASTER/DELAY/ON SCHEDULE)
                // ============================================================
                if (!empty($etdLatest) && !empty($actualDate)) {
                    // Bandingkan date_actual dengan ETD
                    if ($actualDate < $etdLatest) {
                        $performanceStatus = 'FASTER';
                    } elseif ($actualDate > $etdLatest) {
                        $performanceStatus = 'DELAY';
                    } else {
                        $performanceStatus = 'ON SCHEDULE';
                    }

                    $queryUpdatePerf = "UPDATE tabel_event SET status_performance = ? WHERE kode_event = ?";
                    sqlsrv_query($connection, $queryUpdatePerf, array($performanceStatus, $kodeEvent));
                }
            } else {
                // Belum closed -> Tetap OPEN, hapus performance jika ada
                $queryOpenStatus = "UPDATE tabel_event SET status_delivery = 'OPEN' WHERE kode_event = ?";
                sqlsrv_query($connection, $queryOpenStatus, array($kodeEvent));

                $queryResetPerf = "UPDATE tabel_event SET status_performance = NULL WHERE kode_event = ?";
                sqlsrv_query($connection, $queryResetPerf, array($kodeEvent));
            }
        }

        // ============================================================
        // AMBIL DATA TERBARU LAGI SETELAH UPDATE STATUS
        // ============================================================
        $stmtGetData = sqlsrv_query($connection, $queryGetData, array($kodeEvent));
        $updatedDataFinal = null;

        if ($stmtGetData !== false && sqlsrv_has_rows($stmtGetData)) {
            $updatedDataFinal = sqlsrv_fetch_array($stmtGetData, SQLSRV_FETCH_ASSOC);
        }

        // ============================================================
        // RESPONSE
        // ============================================================
        http_response_code(200);
        echo json_encode([
            'status' => 'success',
            'message' => 'Delivery berhasil diupdate',
            'field' => $field,
            'value' => $dbValue,
            'balance' => (int)$balanceStock,
            'qty_prod' => (int)$qtyProd,
            'progress_trial' => (float)$progressTrial,
            'delivery_progress' => (float)$progressDelivery,
            'updated_data' => $updatedDataFinal
        ]);
        exit;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ]);
        exit;
    }
}
