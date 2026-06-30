<?php

/**
 * ============================================================
 * SERVER TIME API
 * ============================================================
 * 
 * Endpoint untuk mengambil waktu server dari database SQL Server
 * dengan berbagai format yang sudah siap pakai.
 * 
 * Fitur:
 * - Ambil waktu dari SQL Server (GETDATE)
 * - Fallback ke PHP jika query gagal
 * - Support timezone Asia/Jakarta
 * - Berbagai format tanggal/waktu
 * - Support Bahasa Indonesia
 * 
 * Endpoint: /api/server_time.php?action=getTimeDate
 * Method: GET
 * 
 * @package API
 * @author [Your Name]
 * @version 1.0
 */

require_once '../helper/connection.php';
header('Content-Type: application/json');

// ============================================================
// 1. KONFIGURASI
// ============================================================
date_default_timezone_set('Asia/Jakarta');

// ============================================================
// 2. ROUTER
// ============================================================
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'getTimeDate':
        getTimeDate();
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

// ============================================================
// 3. MAIN FUNCTION
// ============================================================

/**
 * Mengambil waktu server dari database SQL Server
 * Menggunakan GETDATE() untuk mendapatkan waktu dari server database
 * 
 * Format yang tersedia:
 * - full_datetime      : Y-m-d H:i:s
 * - current_date       : Y-m-d
 * - current_time       : H:i:s
 * - date_formatted     : Monday, 29 June 2026
 * - time_short         : H:i
 * - date_indonesia     : Senin, 29 Juni 2026
 * - datetime_indonesia : Senin, 29 Juni 2026 14:30:00
 * - timestamp          : Unix timestamp (seconds since 1970-01-01)
 * - for_display        : Full datetime untuk display
 * - for_input_datetime : Y-m-d\TH:i (untuk input datetime-local)
 * - for_input_date     : Y-m-d (untuk input date)
 * - for_input_time     : H:i:s (untuk input time)
 * - for_log            : [Y-m-d H:i:s] (untuk logging)
 * - for_filename       : Ymd_His (untuk nama file)
 * 
 * @global resource $connection Koneksi database
 */
function getTimeDate()
{
    global $connection;

    try {
        // ============================================================
        // 3a. QUERY SQL SERVER (kompatibel dengan SQL Server 2008+)
        // ============================================================
        $query = "SELECT 
                    GETDATE() as full_datetime,

                    CONVERT(VARCHAR(10), GETDATE(), 120) as current_date,
                    CONVERT(VARCHAR(8), GETDATE(), 108) as current_time,

                    CONVERT(VARCHAR(10), GETDATE(), 120) as date_only,
                    CONVERT(VARCHAR(8), GETDATE(), 108) as time_only,

                    DATENAME(WEEKDAY, GETDATE()) + ', ' + 
                    RIGHT('0' + CAST(DAY(GETDATE()) AS VARCHAR), 2) + ' ' + 
                    DATENAME(MONTH, GETDATE()) + ' ' + 
                    CAST(YEAR(GETDATE()) AS VARCHAR) as date_formatted,

                    LEFT(CONVERT(VARCHAR(8), GETDATE(), 108), 5) as time_short,

                    DATENAME(WEEKDAY, GETDATE()) as day_name,
                    DATENAME(MONTH, GETDATE()) as month_name,

                    YEAR(GETDATE()) as year,
                    MONTH(GETDATE()) as month,
                    DAY(GETDATE()) as day,

                    DATEPART(HOUR, GETDATE()) as hour,
                    DATEPART(MINUTE, GETDATE()) as minute,
                    DATEPART(SECOND, GETDATE()) as second,

                    DATEDIFF(SECOND, '1970-01-01', GETDATE()) as timestamp,

                    DATEPART(WEEKDAY, GETDATE()) as day_of_week,
                    DATEPART(WEEK, GETDATE()) as week_number,
                    DATEPART(QUARTER, GETDATE()) as quarter";

        $result = sqlsrv_query($connection, $query);

        if ($result === false) {
            throw new Exception(print_r(sqlsrv_errors(), true));
        }

        $data = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);

        if (!$data) {
            throw new Exception("No data returned from query");
        }

        // ============================================================
        // 3b. KONVERSI DATETIME OBJECT KE STRING
        // ============================================================
        foreach ($data as $key => $value) {
            if ($value instanceof DateTime) {
                $data[$key] = $value->format('Y-m-d H:i:s');
            }
        }

        // ============================================================
        // 3c. TAMBAHKAN TIMEZONE INFORMATION
        // ============================================================
        $data['timezone'] = date_default_timezone_get();
        $data['timezone_offset'] = date('P'); // +07:00

        // ============================================================
        // 3d. MAPPING BAHASA INDONESIA
        // ============================================================
        $hari_indonesia = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];

        $bulan_indonesia = [
            'January' => 'Januari',
            'February' => 'Februari',
            'March' => 'Maret',
            'April' => 'April',
            'May' => 'Mei',
            'June' => 'Juni',
            'July' => 'Juli',
            'August' => 'Agustus',
            'September' => 'September',
            'October' => 'Oktober',
            'November' => 'November',
            'December' => 'Desember'
        ];

        // ============================================================
        // 3e. FORMAT BAHASA INDONESIA
        // ============================================================
        $day_name_eng = $data['day_name'];
        $month_name_eng = $data['month_name'];

        $data['day_name_id'] = $hari_indonesia[$day_name_eng] ?? $day_name_eng;
        $data['month_name_id'] = $bulan_indonesia[$month_name_eng] ?? $month_name_eng;

        // Format: Senin, 29 Juni 2026
        $data['date_indonesia'] = $data['day_name_id'] . ', ' . $data['day'] . ' ' . $data['month_name_id'] . ' ' . $data['year'];

        // Format: Senin, 29 Juni 2026 14:30:00
        $data['datetime_indonesia'] = $data['date_indonesia'] . ' ' . $data['time_only'];

        // ============================================================
        // 3f. FORMAT TAMBAHAN UNTUK BERBAGAI KEPERLUAN
        // ============================================================
        $data['for_display'] = $data['full_datetime'];
        $data['for_input_datetime'] = date('Y-m-d\TH:i', strtotime($data['full_datetime'])); // Untuk input type="datetime-local"
        $data['for_input_date'] = $data['date_only']; // Untuk input type="date"
        $data['for_input_time'] = $data['time_only']; // Untuk input type="time"
        $data['for_log'] = '[' . $data['full_datetime'] . ']'; // Untuk logging
        $data['for_filename'] = date('Ymd_His', strtotime($data['full_datetime'])); // Untuk nama file

        // ============================================================
        // 3g. RESPONSE
        // ============================================================
        $response = [
            'success' => true,
            'data' => $data,
            'message' => 'Waktu server berhasil diambil',
            'meta' => [
                'server_time' => $data['full_datetime'],
                'timestamp' => $data['timestamp'],
                'query_time' => date('Y-m-d H:i:s')
            ]
        ];

        echo json_encode($response);
    } catch (Exception $e) {
        // ============================================================
        // 3h. FALLBACK PHP (JIKA QUERY GAGAL)
        // ============================================================
        $now = new DateTime();

        $fallback_data = [
            'full_datetime' => $now->format('Y-m-d H:i:s'),
            'current_date' => $now->format('Y-m-d'),
            'current_time' => $now->format('H:i:s'),
            'date_only' => $now->format('Y-m-d'),
            'time_only' => $now->format('H:i:s'),
            'timestamp' => $now->getTimestamp(),
            'timezone' => $now->getTimezone()->getName(),
            'timezone_offset' => $now->format('P'),
            'day_name' => $now->format('l'),
            'month_name' => $now->format('F'),
            'year' => $now->format('Y'),
            'month' => $now->format('m'),
            'day' => $now->format('d'),
            'hour' => $now->format('H'),
            'minute' => $now->format('i'),
            'second' => $now->format('s'),
            'day_of_week' => $now->format('N'),
            'week_number' => $now->format('W'),
            'quarter' => ceil($now->format('n') / 3),
            'date_formatted' => $now->format('l, d F Y'),
            'time_short' => $now->format('H:i'),
            'for_display' => $now->format('Y-m-d H:i:s'),
            'for_input_datetime' => $now->format('Y-m-d\TH:i'),
            'for_input_date' => $now->format('Y-m-d'),
            'for_input_time' => $now->format('H:i:s'),
            'for_log' => '[' . $now->format('Y-m-d H:i:s') . ']',
            'for_filename' => $now->format('Ymd_His')
        ];

        // Mapping Indonesia untuk fallback
        $hari_indonesia = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];

        $bulan_indonesia = [
            'January' => 'Januari',
            'February' => 'Februari',
            'March' => 'Maret',
            'April' => 'April',
            'May' => 'Mei',
            'June' => 'Juni',
            'July' => 'Juli',
            'August' => 'Agustus',
            'September' => 'September',
            'October' => 'Oktober',
            'November' => 'November',
            'December' => 'Desember'
        ];

        $day_name_eng = $fallback_data['day_name'];
        $month_name_eng = $fallback_data['month_name'];

        $fallback_data['day_name_id'] = $hari_indonesia[$day_name_eng] ?? $day_name_eng;
        $fallback_data['month_name_id'] = $bulan_indonesia[$month_name_eng] ?? $month_name_eng;
        $fallback_data['date_indonesia'] = $fallback_data['day_name_id'] . ', ' . $fallback_data['day'] . ' ' . $fallback_data['month_name_id'] . ' ' . $fallback_data['year'];
        $fallback_data['datetime_indonesia'] = $fallback_data['date_indonesia'] . ' ' . $fallback_data['time_only'];

        $response = [
            'success' => true,
            'data' => $fallback_data,
            'message' => 'Waktu server diambil menggunakan PHP (fallback)',
            'warning' => $e->getMessage()
        ];

        echo json_encode($response);
    }
}
