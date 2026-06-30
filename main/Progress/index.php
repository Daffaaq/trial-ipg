<?php include '../layouts/head.php'; ?>
<?php include '../layouts/sidebar.php'; ?>
<?php include '../layouts/header.php'; ?>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Feather Icons -->
<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Select2 Bootstrap 5 Theme -->
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
    .production-container {
        overflow-x: auto;
        overflow-y: auto;
        max-height: 600px;
        position: relative;
    }

    .production-container table {
        font-size: 12px;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: fixed;
        width: max-content;
        min-width: 100%;
    }

    .production-container table thead th {
        font-size: 10px;
        text-transform: uppercase;
        font-weight: 700;
        color: #6c757d;
        letter-spacing: 0.05em;
        text-align: center;
        padding: 8px 10px !important;
        border: 1px solid #e9ecef;
        white-space: nowrap;
        vertical-align: middle;
        position: sticky;
        top: 0;
        z-index: 20;
        background-color: #fff;
        overflow: hidden;
        text-overflow: ellipsis;
        box-sizing: border-box;
    }

    .production-container table td {
        text-align: center;
        padding: 6px 10px !important;
        font-size: 12px;
        border: 1px solid #e9ecef;
        vertical-align: middle;
        overflow: hidden;
        text-overflow: ellipsis;
        background-color: #fff;
        box-sizing: border-box;
    }

    .sticky-col {
        position: sticky;
        z-index: 11;
        background-color: #fff;
    }

    thead .sticky-col {
        z-index: 21 !important;
        background-color: #fff;
    }

    tbody tr:nth-child(even) .sticky-col {
        background-color: #f8f9fa;
    }

    .sticky-col.col-no {
        z-index: 12;
    }

    thead .sticky-col.col-no {
        z-index: 22 !important;
    }

    .sticky-col.col-last-sticky::after {
        content: '';
        position: absolute;
        top: 0;
        right: -8px;
        width: 8px;
        height: 100%;
        pointer-events: none;
    }

    .production-container table td input,
    .production-container table td select {
        font-size: 11px;
        padding: 4px 6px;
        border-radius: 6px;
        border: 1.5px solid #e2e8f0;
        width: 100%;
        transition: all 0.2s;
        box-sizing: border-box;
    }

    .production-container table td input:focus,
    .production-container table td select:focus {
        box-shadow: 0 0 0 3px rgba(98, 86, 212, 0.1);
        outline: none;
    }

    .production-container table td select {
        cursor: pointer;
    }

    .production-container table td input:disabled {
        cursor: not-allowed;
        opacity: 0.6;
    }

    .step-status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 700;
        color: #fff;
        min-width: 50px;
        border: none;
        cursor: default;
    }

    .step-status-badge.inactive {
        background: #adb5bd;
    }

    .step-status-badge.active {
        background: #ffc107;
        color: #212529;
    }

    .step-status-badge.done {
        background: #28a745;
    }

    .progress {
        background-color: #e9ecef;
        border-radius: 10px;
        height: 6px !important;
    }

    .progress-bar {
        border-radius: 10px;
        transition: width 0.3s ease;
    }

    .progress-label {
        font-size: 12px;
        font-weight: 600;
        min-width: 45px;
        text-align: right;
    }

    .step-tabs-wrapper {
        border: 1px solid #e9ecef;
        border-radius: 12px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .step-tabs-wrapper .nav-tabs {
        border-bottom: 1px solid #e9ecef;
        padding: 0 12px;
        flex-wrap: nowrap;
        overflow-x: auto;
        display: flex;
    }

    .step-tabs-wrapper .nav-tabs .nav-item {
        flex-shrink: 0;
    }

    .step-tabs-wrapper .nav-tabs .nav-link {
        border: none;
        color: #6c757d;
        font-size: 11px;
        font-weight: 600;
        padding: 10px 16px;
        white-space: nowrap;
        border-bottom: 3px solid transparent;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .step-tabs-wrapper .nav-tabs .nav-link:hover {
        color: #6256d4;
        background: transparent;
    }

    .step-tabs-wrapper .nav-tabs .nav-link.active {
        color: #6256d4;
        background: transparent;
        border-bottom: 3px solid #6256d4;
    }

    .filter-section {
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        border: 1px solid #e9ecef;
    }

    .filter-section .form-control,
    .filter-section .form-select {
        font-size: 12px;
        padding: 6px 12px;
        border-radius: 8px;
        border: 1.5px solid #e2e8f0;
    }

    .filter-section .form-control:focus,
    .filter-section .form-select:focus {
        border-color: #6256d4;
        box-shadow: 0 0 0 3px rgba(98, 86, 212, 0.1);
    }

    .filter-section label {
        font-size: 11px;
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 4px;
        display: block;
    }

    .filter-section .btn-filter {
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 16px;
    }

    .card-body {
        padding: 20px !important;
    }

    /* Custom Pagination Styles */
    .custom-pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0 0 0;
        flex-wrap: wrap;
        gap: 10px;
        border-top: 1px solid #e9ecef;
        margin-top: 12px;
    }

    .custom-pagination-wrapper .pagination-info {
        font-size: 12px;
        color: #6c757d;
    }

    .custom-pagination-wrapper .pagination-controls {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .custom-pagination-wrapper .pagination-controls .page-size-select {
        font-size: 12px;
        padding: 4px 8px;
        border-radius: 6px;
        border: 1.5px solid #e2e8f0;
        background: #fff;
        cursor: pointer;
    }

    .custom-pagination-wrapper .pagination-controls .page-size-select:focus {
        border-color: #6256d4;
        outline: none;
    }

    .custom-pagination-wrapper .pagination-controls .page-btn {
        padding: 4px 12px;
        border-radius: 6px;
        border: 1.5px solid #e2e8f0;
        background: #fff;
        font-size: 12px;
        font-weight: 600;
        color: #6c757d;
        cursor: pointer;
        transition: all 0.2s;
        min-width: 32px;
        text-align: center;
    }

    .custom-pagination-wrapper .pagination-controls .page-btn:hover:not(:disabled) {
        background: #f8f9fa;
        border-color: #6256d4;
        color: #6256d4;
    }

    .custom-pagination-wrapper .pagination-controls .page-btn.active {
        background: #6256d4;
        border-color: #6256d4;
        color: #fff;
    }

    .custom-pagination-wrapper .pagination-controls .page-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .custom-pagination-wrapper .pagination-controls .page-btn .fa {
        font-size: 10px;
    }

    @media (max-width: 768px) {
        .filter-section .row>div {
            margin-bottom: 8px;
        }

        .step-tabs-wrapper .nav-tabs .nav-link {
            font-size: 10px;
            padding: 8px 12px;
        }

        .custom-pagination-wrapper {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .custom-pagination-wrapper .pagination-controls {
            justify-content: center;
        }
    }

    .badge-performance {
        font-size: 9px;
        padding: 2px 10px;
        border-radius: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-performance.faster {
        background: #d1e7dd;
        color: #0f5132;
    }

    .badge-performance.delay {
        background: #f8d7da;
        color: #842029;
    }

    .badge-performance.on-schedule {
        background: #cfe2ff;
        color: #0d6efd;
    }

    .badge-performance.not-closed {
        background: #e9ecef;
        color: #6c757d;
    }

    .badge-status-delivery {
        font-size: 10px;
        padding: 2px 10px;
        border-radius: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-status-delivery.closed {
        background: #d1e7dd;
        color: #0f5132;
    }

    .badge-status-delivery.in-progress {
        background: #fff3cd;
        color: #856404;
    }

    .badge-status-delivery.open {
        background: #cfe2ff;
        color: #0d6efd;
    }

    .step-input.is-updating {
        border-color: #ffc107 !important;
        background-color: #fff8e1 !important;
        transition: border-color 0.2s ease;
    }

    .step-input.is-success {
        border-color: #28a745 !important;
        background-color: #f0fff4 !important;
        transition: border-color 0.3s ease;
    }

    .step-input.is-error {
        border-color: #dc3545 !important;
        background-color: #fff5f5 !important;
        transition: border-color 0.3s ease;
    }

    .step-input.is-success,
    .step-input.is-error {
        transition: border-color 0.5s ease, background-color 0.5s ease;
    }

    /* ============================================================
   SELECT2 DARK MODE - app-skin-dark
   ============================================================ */

    html.app-skin-dark .filter-section .select2-container--bootstrap-5 .select2-selection {
        background-color: #2d2d2d !important;
        border-color: #444 !important;
    }

    html.app-skin-dark .filter-section .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        color: #ffffff !important;
    }

    html.app-skin-dark .filter-section .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow b {
        border-color: #aaa transparent transparent transparent !important;
    }

    html.app-skin-dark .filter-section .select2-container--bootstrap-5.select2-container--open .select2-selection--single .select2-selection__arrow b {
        border-color: transparent transparent #aaa transparent !important;
    }

    html.app-skin-dark .filter-section .select2-container--bootstrap-5 .select2-dropdown {
        background-color: #2d2d2d !important;
        border-color: #444 !important;
    }

    html.app-skin-dark .filter-section .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
        background-color: #3d3d3d !important;
        color: #ffffff !important;
        border-color: #555 !important;
    }

    html.app-skin-dark .filter-section .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field::placeholder {
        color: #aaa !important;
    }

    html.app-skin-dark .filter-section .select2-container--bootstrap-5 .select2-results__option {
        color: #e0e0e0 !important;
        background-color: #2d2d2d !important;
    }

    html.app-skin-dark .filter-section .select2-container--bootstrap-5 .select2-results__option--highlighted {
        background-color: #6256d4 !important;
        color: #ffffff !important;
    }

    html.app-skin-dark .filter-section .select2-container--bootstrap-5 .select2-results__option[aria-selected="true"] {
        background-color: #3d3d3d !important;
        color: #ffffff !important;
    }

    /* Dropdown arrow position fix - pastikan dropdown selalu ke bawah */
    .select2-container--bootstrap-5 .select2-dropdown {
        margin-top: 4px !important;
    }

    /* Paksa dropdown selalu muncul di bawah, apapun jumlah opsinya */
    .select2-container--bootstrap-5.select2-container--above .select2-dropdown {
        top: 100% !important;
        bottom: auto !important;
    }

    /* Placeholder styling */
    .filter-section .select2-container--bootstrap-5 .select2-selection--single .select2-selection__placeholder {
        color: #6c757d !important;
    }

    html.app-skin-dark .filter-section .select2-container--bootstrap-5 .select2-selection--single .select2-selection__placeholder {
        color: #aaa !important;
    }

    /* Dark mode untuk tabel produksi & sticky column */
    html.app-skin-dark .production-container table thead th {
        background-color: #1e1e1e;
        color: #ccc;
        border-color: #3a3a3a;
    }

    html.app-skin-dark .production-container table td {
        background-color: #1e1e1e;
        border-color: #3a3a3a;
        color: #e0e0e0;
    }

    html.app-skin-dark .sticky-col {
        background-color: #1e1e1e;
    }

    html.app-skin-dark thead .sticky-col {
        background-color: #1e1e1e;
    }

    html.app-skin-dark tbody tr:nth-child(even) .sticky-col {
        background-color: #262626;
    }

    /* Animasi shake halus */
    @keyframes gentleShake {

        0%,
        100% {
            transform: translateX(0);
        }

        10% {
            transform: translateX(-4px);
        }

        20% {
            transform: translateX(4px);
        }

        30% {
            transform: translateX(-3px);
        }

        40% {
            transform: translateX(3px);
        }

        50% {
            transform: translateX(-2px);
        }

        60% {
            transform: translateX(2px);
        }

        70% {
            transform: translateX(-1px);
        }

        80% {
            transform: translateX(1px);
        }

        90% {
            transform: translateX(0);
        }
    }

    .delivery-input.shake-warning {
        animation: gentleShake 0.6s ease-in-out;
        border-color: #ff6b6b !important;
        background-color: #fff5f5 !important;
        box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.2) !important;
    }

    /* Untuk efek glow reminder */
    .delivery-input.reminder-glow {
        border-color: #ffc107 !important;
        background-color: #fff8e1 !important;
        box-shadow: 0 0 0 3px rgba(255, 193, 7, 0.15) !important;
        transition: all 0.3s ease;
    }
</style>

<main class="nxl-container">
    <div class="nxl-content">
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Production View</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item active">Production View</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary" id="btnRefresh">
                        <i data-feather="refresh-cw" style="width:16px;height:16px;margin-right:6px"></i>
                        Refresh
                    </button>
                    <button type="button" class="btn btn-outline-success" id="btnExport">
                        <i data-feather="download" style="width:16px;height:16px;margin-right:6px"></i>
                        Export
                    </button>
                </div>
            </div>
        </div>

        <div class="main-content">
            <div class="row">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">Monitoring Production Progress</h5>
                            <div class="card-header-actions">
                                <span class="text-muted" style="font-size:11px;">
                                    <span class="badge" style="background:#adb5bd;color:#fff;padding:2px 8px;border-radius:10px;">0</span> Inactive
                                    <span class="badge ms-2" style="background:#ffc107;color:#212529;padding:2px 8px;border-radius:10px;">1</span> Active
                                    <span class="badge ms-2" style="background:#28a745;color:#fff;padding:2px 8px;border-radius:10px;">2</span> Done
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="filter-section">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-3">
                                        <label><i class="fas fa-tag me-1"></i> Event Name</label>
                                        <select class="form-select" id="filterEventName">
                                            <option value="">Semua Event</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label><i class="fas fa-layer-group me-1"></i> Segment</label>
                                        <select class="form-select" id="filterSegment">
                                            <option value="">Semua Segment</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label><i class="fas fa-search me-1"></i> Cari Event</label>
                                        <input type="text" class="form-control" id="productionSearch" placeholder="Kode / Customer / Part Number...">
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-primary btn-filter" id="btnApplyFilter" style="flex:1;border-radius:8px;font-size:12px;">
                                                <i class="fas fa-check me-1"></i> Terapkan
                                            </button>
                                            <button class="btn btn-outline-secondary btn-filter" id="btnResetFilter" style="border-radius:8px;font-size:12px;">
                                                <i class="fas fa-undo me-1"></i> Reset
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step-tabs-wrapper">
                                <ul class="nav nav-tabs" id="stepTabs" role="tablist">
                                    <!-- Akan di-generate oleh JS -->
                                </ul>
                            </div>

                            <div class="production-container">
                                <table class="table table-bordered" id="productionTable">
                                    <thead id="productionTableHead">
                                        <!-- DI-GENERATE PENUH OLEH JS -->
                                    </thead>
                                    <tbody id="productionTableBody">
                                        <!-- Data dari JS -->
                                    </tbody>
                                </table>
                            </div>

                            <!-- Custom Pagination -->
                            <div class="custom-pagination-wrapper" id="paginationWrapper">
                                <div class="pagination-info">
                                    Showing <span id="pageStart">0</span> to <span id="pageEnd">0</span> of <span id="totalRecords">0</span> entries
                                </div>
                                <div class="pagination-controls">
                                    <select class="page-size-select" id="pageSizeSelect">
                                        <option value="10" selected>10 per page</option>
                                        <option value="25">25 per page</option>
                                        <option value="50">50 per page</option>
                                        <option value="100">100 per page</option>
                                    </select>
                                    <button class="page-btn" id="prevPageBtn" disabled>
                                        <i class="fas fa-chevron-left"></i>
                                    </button>
                                    <div id="pageNumbers" style="display:flex;gap:4px;flex-wrap:wrap;">
                                        <!-- Akan di-generate oleh JS -->
                                    </div>
                                    <button class="page-btn" id="nextPageBtn" disabled>
                                        <i class="fas fa-chevron-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../layouts/footer.php'; ?>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    /**
     * ============================================================
     * PRODUCTION TRACKING - MAIN SCRIPT
     * ============================================================
     * 
     * File JavaScript ini menangani seluruh interaksi pada halaman
     * Production Tracking, termasuk:
     * 
     * 1. Data Production View dengan filter
     * 2. Tabel dengan sticky columns (kiri) dan scroll horizontal
     * 3. Editable input untuk setiap production step
     * 4. Delivery management (qty & date)
     * 5. Auto-lock step berdasarkan urutan
     * 6. Smart focus & validation
     * 7. Pagination
     * 8. Auto-update progress
     * 
     * @package ProductionTracking
     * @author [Your Name]
     * @version 1.0
     */

    $(document).ready(function() {
        /* ============================================================
           1. STEP DEFINITION
           ============================================================ */

        /**
         * Daftar semua production steps dalam urutan yang benar
         * Urutan ini penting untuk validasi dan lock mechanism
         */
        var stepKeys = [
            'cutting', 'accessories', 'crimping', 'joint', 'dipping',
            'soldering', 'sub_assy', 'fitting', 'assembly', 'electric_check',
            'trial_check', 'quality_check', 'packing'
        ];

        /**
         * Label untuk setiap step (digunakan untuk display)
         */
        var stepLabels = {
            cutting: 'CUTTING',
            accessories: 'ACCESSORIES',
            crimping: 'CRIMPING',
            joint: 'JOINT',
            dipping: 'DIPPING',
            soldering: 'SOLDERING',
            sub_assy: 'SUB ASSY',
            fitting: 'FITTING',
            assembly: 'ASSEMBLY',
            electric_check: 'ELECTRIC',
            trial_check: 'TRIAL',
            quality_check: 'QUALITY',
            packing: 'PACKING'
        };

        /**
         * Icon untuk setiap step (visual enhancement)
         */
        var stepIcons = {
            cutting: '✂️',
            accessories: '🔧',
            crimping: '🔌',
            joint: '🔗',
            dipping: '💧',
            soldering: '⚡',
            sub_assy: '📦',
            fitting: '🔩',
            assembly: '🏗️',
            electric_check: '⚡',
            trial_check: '🧪',
            quality_check: '✅',
            packing: '📦'
        };

        /* ============================================================
           2. GLOBAL VARIABLES
           ============================================================ */

        var currentStep = 'cutting'; // Step yang sedang aktif di tab
        var productionData = []; // Data production dari server
        var filterOptions = {}; // Opsi filter (event_name, segment)
        var isUpdating = false; // Flag untuk mencegah double submit

        // Pagination variables
        var currentPage = 1;
        var pageSize = 10;
        var totalPages = 1;
        var paginatedData = [];

        /* ============================================================
           3. STICKY COLUMNS DEFINITION
           ============================================================ */

        /**
         * Definisi kolom sticky (tetap di kiri saat scroll horizontal)
         * Kolom ini akan selalu terlihat
         */
        var stickyCols = [{
            key: 'no',
            label: 'NO',
            width: 40,
            class: 'col-no'
        }, {
            key: 'segment',
            label: 'SEGMENT',
            width: 120,
            class: ''
        }, {
            key: 'customer',
            label: 'CUSTOMER',
            width: 130,
            class: ''
        }, {
            key: 'part_number',
            label: 'PART NUMBER',
            width: 140,
            class: ''
        }, {
            key: 'etd',
            label: 'ETD',
            width: 90,
            class: ''
        }, {
            key: 'qty',
            label: 'QTY',
            width: 60,
            class: 'col-last-sticky'
        }];

        /**
         * Hitung offset kiri untuk setiap sticky column
         * @returns {Array} Array of offset values in pixels
         */
        function getStickyLeftOffsets() {
            var offsets = [];
            var acc = 0;
            stickyCols.forEach(function(col) {
                offsets.push(acc);
                acc += col.width;
            });
            return offsets;
        }

        /**
         * Definisi kolom untuk production steps
         */
        var stepColumns = [{
            key: 'date_plan',
            label: 'DATE PLAN',
            width: 120
        }, {
            key: 'date_actual',
            label: 'DATE ACTUAL',
            width: 120
        }, {
            key: 'ct_sec',
            label: 'CT SEC',
            width: 70
        }, {
            key: 'operator',
            label: 'OPERATOR',
            width: 90
        }, {
            key: 'status',
            label: 'STATUS',
            width: 90
        }, {
            key: 'progress',
            label: 'PROGRESS',
            width: 140
        }, {
            key: 'delivery_progress',
            label: 'PROGRESS DELIVERY',
            width: 140
        }];

        /**
         * Definisi kolom untuk delivery section
         */
        var deliveryColumns = [{
            key: 'delivery_qty',
            label: 'DELIVERY QTY',
            width: 110
        }, {
            key: 'delivery_date',
            label: 'DELIVERY DATE',
            width: 120
        }, {
            key: 'balance',
            label: 'BALANCE',
            width: 80
        }, {
            key: 'progress_delivery',
            label: 'PROGRESS DELIVERY',
            width: 140
        }];

        /* ============================================================
           4. CORE FUNCTIONS
           ============================================================ */

        /**
         * 🔥 CEK APAKAH SEMUA STEP SELESAI
         * Digunakan untuk lock/unlock delivery section
         * 
         * @param {Object} item - Data event
         * @returns {boolean} True jika semua step selesai (status 2)
         */
        function isAllStepsDone(item) {
            if (!item.steps) return false;

            for (var i = 0; i < stepKeys.length; i++) {
                var key = stepKeys[i];
                var step = item.steps[key];

                // Kalau step tidak ada, skip
                if (!step) continue;

                // Kalau step non aktif, skip (tidak wajib)
                if (step.status === 0) continue;

                // Kalau step aktif tapi belum Done (status !== 2)
                if (step.status !== 2) {
                    return false;
                }
            }

            return true;
        }

        /**
         * 🔥 GET STEP YANG BELUM SELESAI
         * Digunakan untuk memberi tahu user step mana yang belum selesai
         * 
         * @param {Object} item - Data event
         * @returns {Array} Array of step labels yang belum selesai
         */
        function getIncompleteSteps(item) {
            var incomplete = [];
            if (!item.steps) return incomplete;

            for (var i = 0; i < stepKeys.length; i++) {
                var key = stepKeys[i];
                var step = item.steps[key];
                if (!step || step.status !== 2) {
                    incomplete.push(stepLabels[key] || key);
                }
            }
            return incomplete;
        }

        /**
         * CEK STEP SEBELUMNYA YANG AKTIF SUDAH DONE
         * Digunakan untuk validasi urutan (tidak bisa mengerjakan step 3 sebelum step 2 selesai)
         * 
         * @param {Object} item - Data event
         * @param {string} currentStepKey - Step yang sedang dicek
         * @returns {boolean} True jika step sebelumnya sudah selesai
         */
        function isPreviousActiveStepDone(item, currentStepKey) {
            var currentIndex = stepKeys.indexOf(currentStepKey);
            if (currentIndex === 0) return true;

            // Loop dari step sebelumnya ke belakang
            for (var i = currentIndex - 1; i >= 0; i--) {
                var prevKey = stepKeys[i];
                var prevStep = item.steps[prevKey];
                var prevStatus = prevStep ? prevStep.status : 0;

                // Jika status 0 (Inactive), lewati (tidak wajib)
                if (prevStatus === 0) continue;

                // Jika status 1 (Active) atau lainnya, berarti belum selesai
                return prevStatus === 2;
            }

            return true;
        }

        /**
         * CEK SEMUA INPUTAN TERISI UNTUK AUTO DONE
         * Digunakan untuk auto-update status ke Done (2)
         * 
         * @param {Object} step - Data step
         * @returns {boolean} True jika semua inputan terisi
         */
        function isStepComplete(step) {
            if (!step) return false;
            return step.date_plan &&
                step.date_actual &&
                step.ct_sec &&
                step.operator &&
                step.operator !== '-';
        }

        /* ============================================================
           5. API CALLS
           ============================================================ */

        /**
         * AMBIL FILTER OPTIONS DARI BACKEND
         * @returns {Promise} Promise yang resolve dengan filter options
         */
        function loadFilterOptions() {
            return new Promise(function(resolve, reject) {
                $.ajax({
                    url: 'ProgressController.php',
                    type: 'GET',
                    data: {
                        action: 'getFilterOptions'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            filterOptions = response.data;
                            resolve(filterOptions);
                        } else {
                            reject(response.message || 'Gagal mengambil filter options');
                        }
                    },
                    error: function(xhr, status, error) {
                        reject('Error: ' + error);
                    }
                });
            });
        }

        /**
         * AMBIL DATA PRODUCTION DARI BACKEND DENGAN FILTER
         * @returns {Promise} Promise yang resolve dengan data production
         */
        function loadProductionData() {
            var eventName = $('#filterEventName').val();
            var segment = $('#filterSegment').val();
            var search = $('#productionSearch').val();

            return new Promise(function(resolve, reject) {
                $.ajax({
                    url: 'ProgressController.php',
                    type: 'GET',
                    data: {
                        action: 'getProductionView',
                        event_name: eventName,
                        segment: segment,
                        search: search
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            productionData = response.data;
                            resolve(productionData);
                            console.log('Data production berhasil diambil:', productionData);
                        } else {
                            reject(response.message || 'Gagal mengambil data');
                        }
                    },
                    error: function(xhr, status, error) {
                        reject('Error: ' + error);
                    }
                });
            });
        }

        /* ============================================================
           6. RENDER FUNCTIONS
           ============================================================ */

        /**
         * RENDER FILTER DROPDOWN DENGAN SELECT2
         * Mengisi dropdown dengan data dari server
         */
        function renderFilterOptions() {
            var $eventName = $('#filterEventName');
            $eventName.find('option:not(:first)').remove();
            if (filterOptions.event_names && filterOptions.event_names.length > 0) {
                filterOptions.event_names.forEach(function(name) {
                    $eventName.append('<option value="' + name + '">' + name + '</option>');
                });
            }
            // Update Select2
            if ($eventName.hasClass('select2-hidden-accessible')) {
                $eventName.trigger('change');
            }

            var $segment = $('#filterSegment');
            $segment.find('option:not(:first)').remove();
            if (filterOptions.segments && filterOptions.segments.length > 0) {
                filterOptions.segments.forEach(function(seg) {
                    $segment.append('<option value="' + seg + '">' + seg + '</option>');
                });
            }
            if ($segment.hasClass('select2-hidden-accessible')) {
                $segment.trigger('change');
            }
        }

        /**
         * INISIALISASI SELECT2
         * Setup Select2 dengan tema Bootstrap 5
         */
        function initSelect2() {
            // Destroy existing instances
            if ($('#filterEventName').hasClass('select2-hidden-accessible')) {
                $('#filterEventName').select2('destroy');
            }
            if ($('#filterSegment').hasClass('select2-hidden-accessible')) {
                $('#filterSegment').select2('destroy');
            }

            // Initialize Event Name Select2
            $('#filterEventName').select2({
                theme: 'bootstrap-5',
                placeholder: 'Semua Event',
                allowClear: true,
                dropdownParent: $('body'),
                width: '100%'
            });

            // Initialize Segment Select2
            $('#filterSegment').select2({
                theme: 'bootstrap-5',
                placeholder: 'Semua Segment',
                allowClear: true,
                dropdownParent: $('body'),
                width: '100%'
            });
        }

        /**
         * BUILD TAB PANE
         * Membuat tab untuk setiap production step + delivery
         */
        function buildTabs() {
            var $tabs = $('#stepTabs');
            $tabs.empty();

            // Tab untuk setiap step
            stepKeys.forEach(function(key, index) {
                var isActive = (index === 0) ? 'active' : '';
                var label = stepLabels[key] || key;
                var icon = stepIcons[key] || '';

                $tabs.append(
                    '<li class="nav-item" role="presentation">' +
                    '<button class="nav-link ' + isActive + '" id="tab-' + key + '" data-step="' + key + '">' +
                    icon + ' ' + label +
                    '</button>' +
                    '</li>'
                );
            });

            // Tab Delivery (khusus)
            $tabs.append(
                '<li class="nav-item" role="presentation">' +
                '<button class="nav-link" id="tab-delivery" data-step="delivery">' +
                '🚚 DELIVERY' +
                '</button>' +
                '</li>'
            );

            // Event click untuk tab
            $('#stepTabs button').off('click').on('click', function() {
                var step = $(this).data('step');
                if (step) {
                    currentStep = step;
                    currentPage = 1;
                    $('#stepTabs button').removeClass('active');
                    $(this).addClass('active');
                    renderTable(currentStep);
                }
            });
        }

        /**
         * RENDER PROGRESS BAR
         * @param {number} value - Nilai progress (0-100)
         * @returns {string} HTML progress bar
         */
        function renderProgressBar(value) {
            var numValue = parseFloat(value) || 0;
            var color = numValue >= 100 ? '#28a745' : (numValue >= 50 ? '#ffc107' : '#0d6efd');
            return '<div class="d-flex align-items-center gap-2">' +
                '<div class="progress flex-grow-1" style="height:6px;min-width:60px;">' +
                '<div class="progress-bar" style="width:' + numValue + '%;background:' + color + ';"></div>' +
                '</div>' +
                '<span class="progress-label" style="color:' + color + ';min-width:45px;">' + numValue.toFixed(2) + '%</span>' +
                '</div>';
        }

        /**
         * BUILD STICKY TH (Table Header)
         * @returns {string} HTML untuk sticky columns header
         */
        function buildStickyTh() {
            var offsets = getStickyLeftOffsets();
            var html = '';
            stickyCols.forEach(function(col, i) {
                html += '<th class="sticky-col ' + col.class + '" style="width:' + col.width + 'px;min-width:' + col.width + 'px;max-width:' + col.width + 'px;left:' + offsets[i] + 'px;">' +
                    col.label + '</th>';
            });
            return html;
        }

        /**
         * BUILD STICKY TD (Table Data)
         * @param {Object} values - Data untuk sticky columns
         * @returns {string} HTML untuk sticky columns data
         */
        function buildStickyTd(values) {
            var offsets = getStickyLeftOffsets();
            var html = '';
            stickyCols.forEach(function(col, i) {
                var val = values[col.key];
                var content = (col.key === 'segment') ? '<strong>' + (val || '-') + '</strong>' : (val !== undefined && val !== null && val !== '' ? val : '-');
                html += '<td class="sticky-col ' + col.class + '" style="width:' + col.width + 'px;min-width:' + col.width + 'px;max-width:' + col.width + 'px;left:' + offsets[i] + 'px;">' + content + '</td>';
            });
            return html;
        }

        /**
         * RENDER TABLE HEAD
         * @param {string} stepKey - Step yang sedang aktif (atau 'delivery')
         */
        function renderTableHead(stepKey) {
            var $thead = $('#productionTableHead');
            var html = '<tr>';

            html += buildStickyTh();

            if (stepKey === 'delivery') {
                deliveryColumns.forEach(function(col) {
                    html += '<th style="width:' + col.width + 'px;min-width:' + col.width + 'px;max-width:' + col.width + 'px;border:1px solid #e9ecef;">' + col.label + '</th>';
                });
            } else {
                stepColumns.forEach(function(col) {
                    html += '<th style="width:' + col.width + 'px;min-width:' + col.width + 'px;max-width:' + col.width + 'px;border:1px solid #e9ecef;">' + col.label + '</th>';
                });
            }

            html += '</tr>';
            $thead.html(html);
        }

        /**
         * RENDER PAGINATION
         * @param {number} totalItems - Total data yang ada
         */
        function renderPagination(totalItems) {
            totalPages = Math.ceil(totalItems / pageSize) || 1;
            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            var start = (currentPage - 1) * pageSize;
            var end = Math.min(start + pageSize, totalItems);

            $('#pageStart').text(totalItems > 0 ? start + 1 : 0);
            $('#pageEnd').text(end);
            $('#totalRecords').text(totalItems);

            // Previous button
            $('#prevPageBtn').prop('disabled', currentPage <= 1);

            // Next button
            $('#nextPageBtn').prop('disabled', currentPage >= totalPages);

            // Page numbers
            var $pageNumbers = $('#pageNumbers');
            $pageNumbers.empty();

            var maxVisiblePages = 5;
            var startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
            var endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

            if (endPage - startPage < maxVisiblePages - 1) {
                startPage = Math.max(1, endPage - maxVisiblePages + 1);
            }

            if (startPage > 1) {
                $pageNumbers.append('<button class="page-btn" data-page="1">1</button>');
                if (startPage > 2) {
                    $pageNumbers.append('<span style="padding:0 4px;color:#6c757d;">…</span>');
                }
            }

            for (var i = startPage; i <= endPage; i++) {
                var activeClass = i === currentPage ? 'active' : '';
                $pageNumbers.append('<button class="page-btn ' + activeClass + '" data-page="' + i + '">' + i + '</button>');
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    $pageNumbers.append('<span style="padding:0 4px;color:#6c757d;">…</span>');
                }
                $pageNumbers.append('<button class="page-btn" data-page="' + totalPages + '">' + totalPages + '</button>');
            }

            // Event click untuk page buttons
            $pageNumbers.find('.page-btn').off('click').on('click', function() {
                var page = parseInt($(this).data('page'));
                if (page !== currentPage) {
                    currentPage = page;
                    renderTable(currentStep);
                }
            });

            // Event untuk prev/next
            $('#prevPageBtn').off('click').on('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    renderTable(currentStep);
                }
            });

            $('#nextPageBtn').off('click').on('click', function() {
                if (currentPage < totalPages) {
                    currentPage++;
                    renderTable(currentStep);
                }
            });
        }

        /**
         * RENDER TABLE UTAMA (tbody)
         * @param {string} stepKey - Step yang sedang aktif (atau 'delivery')
         */
        function renderTable(stepKey) {
            renderTableHead(stepKey);

            var $tbody = $('#productionTableBody');
            $tbody.empty();

            // Filter data berdasarkan step
            var filtered = productionData.filter(function(item) {
                if (stepKey === 'delivery') return true;
                return item.steps && item.steps[stepKey] !== undefined;
            });

            var totalCols = stickyCols.length + (stepKey === 'delivery' ? deliveryColumns.length : stepColumns.length);

            if (!filtered || filtered.length === 0) {
                $tbody.html('<tr><td colspan="' + totalCols + '" class="text-center text-muted py-4">Tidak ada data</td></tr>');
                renderPagination(0);
                return;
            }

            // Pagination
            var totalItems = filtered.length;
            var start = (currentPage - 1) * pageSize;
            var end = Math.min(start + pageSize, totalItems);
            var pageItems = filtered.slice(start, end);

            renderPagination(totalItems);

            var html = '';
            pageItems.forEach(function(item, index) {
                var globalIndex = start + index;
                var step = item.steps ? item.steps[stepKey] : null;
                var status = step ? step.status : 0;

                // Status label & class
                var statusLabel = '',
                    statusClass = '';
                if (status === 0) {
                    statusLabel = 'Inactive';
                    statusClass = 'inactive';
                } else if (status === 1) {
                    statusLabel = 'Active';
                    statusClass = 'active';
                } else if (status === 2) {
                    statusLabel = 'Done';
                    statusClass = 'done';
                }

                // CEK URUTAN STEP (lock mechanism)
                var isPrevActiveDone = isPreviousActiveStepDone(item, stepKey);
                var isLocked = (status === 0) || !isPrevActiveDone;
                var lockedDisabled = isLocked ? 'disabled' : '';
                var lockedClass = isLocked ? 'bg-light text-muted' : '';

                // Sticky column values
                var stickyValues = {
                    no: globalIndex + 1,
                    segment: item.segment,
                    customer: item.customer,
                    part_number: item.part_number,
                    etd: item.etd,
                    qty: item.qty || 0
                };

                html += '<tr>';
                html += buildStickyTd(stickyValues);

                // ============================================================
                // DELIVERY SECTION
                // ============================================================
                if (stepKey === 'delivery') {
                    var deliveryQty = item.delivery_qty || 0;
                    var deliveryDate = item.delivery_date || '';
                    var qty = item.qty || 0;

                    // Hitung balance (selisih delivery_qty - qty_prod)
                    var rawDiff = deliveryQty - qty;
                    var balanceColor = rawDiff >= 0 ? '#28a745' : '#dc3545';
                    var balance = Math.max(0, rawDiff);
                    var deliveryProgress = item.delivery_progress || 0;

                    // 🔒 CEK APAKAH SEMUA STEP SUDAH SELESAI
                    var allStepsDone = isAllStepsDone(item);
                    var isDeliveryLocked = !allStepsDone;
                    var deliveryLockedDisabled = isDeliveryLocked ? 'disabled' : '';
                    var deliveryLockedClass = isDeliveryLocked ? 'bg-light text-muted' : '';

                    // Tooltip untuk kasih tahu user
                    var deliveryTooltip = '';
                    if (isDeliveryLocked) {
                        var incomplete = getIncompleteSteps(item);
                        deliveryTooltip = 'title="🔒 Delivery terkunci! Step yang belum selesai: ' + incomplete.join(', ') + '"';
                    }

                    html += '<td style="width:' + deliveryColumns[0].width + 'px;">' +
                        '<input type="number" class="form-control form-control-sm delivery-input ' + deliveryLockedClass + '" ' +
                        'data-kode="' + item.kode_event + '" data-field="delivery_qty" ' +
                        'value="' + deliveryQty + '" min="0" ' + deliveryLockedDisabled + ' ' + deliveryTooltip + '>' +
                        '</td>' +
                        '<td style="width:' + deliveryColumns[1].width + 'px;">' +
                        '<input type="date" class="form-control form-control-sm delivery-input ' + deliveryLockedClass + '" ' +
                        'data-kode="' + item.kode_event + '" data-field="delivery_date" ' +
                        'value="' + (deliveryDate || '') + '" ' + deliveryLockedDisabled + ' ' + deliveryTooltip + '>' +
                        '</td>' +
                        '<td style="width:' + deliveryColumns[2].width + 'px;"><strong style="color:' + balanceColor + ';">' + balance + '</strong></td>' +
                        '<td style="width:' + deliveryColumns[3].width + 'px;">' + renderProgressBar(deliveryProgress) + '</td>';

                    // ============================================================
                    // STEP PRODUCTION SECTION
                    // ============================================================
                } else {
                    html +=
                        '<td style="width:' + stepColumns[0].width + 'px;"><input type="date" class="form-control form-control-sm step-input ' + lockedClass + '" ' +
                        'data-kode="' + item.kode_event + '" data-step="' + stepKey + '" data-field="date_plan" ' +
                        'value="' + (step && step.date_plan || '') + '" ' + lockedDisabled + '></td>' +

                        '<td style="width:' + stepColumns[1].width + 'px;"><input type="date" class="form-control form-control-sm step-input ' + lockedClass + '" ' +
                        'data-kode="' + item.kode_event + '" data-step="' + stepKey + '" data-field="date_actual" ' +
                        'value="' + (step && step.date_actual || '') + '" ' + lockedDisabled + '></td>' +

                        '<td style="width:' + stepColumns[2].width + 'px;"><input type="number" class="form-control form-control-sm step-input ' + lockedClass + '" ' +
                        'data-kode="' + item.kode_event + '" data-step="' + stepKey + '" data-field="ct_sec" ' +
                        'value="' + (step && step.ct_sec || '') + '" ' + lockedDisabled + '></td>' +

                        '<td style="width:' + stepColumns[3].width + 'px;"><input type="text" class="form-control form-control-sm step-input ' + lockedClass + '" ' +
                        'data-kode="' + item.kode_event + '" data-step="' + stepKey + '" data-field="operator" ' +
                        'value="' + (step && step.operator || '') + '" ' + lockedDisabled + '></td>' +

                        '<td style="width:' + stepColumns[4].width + 'px;"><span class="step-status-badge ' + statusClass + '">' + statusLabel + '</span></td>' +

                        '<td style="width:' + stepColumns[5].width + 'px;">' + renderProgressBar(item.progress || 0) + '</td>' +

                        '<td style="width:' + stepColumns[6].width + 'px;">' + renderProgressBar(item.delivery_progress || 0) + '</td>';
                }

                html += '</tr>';
            });

            $tbody.html(html);
        }

        /* ============================================================
           7. FILTER FUNCTIONS
           ============================================================ */

        /**
         * APPLY FILTER - Memuat ulang data dengan filter yang dipilih
         */
        function applyFilter() {
            currentPage = 1;
            loadProductionData()
                .then(function(data) {
                    productionData = data;
                    renderTable(currentStep);
                    feather.replace();
                })
                .catch(function(error) {
                    console.error('Error loading data:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Gagal memuat data: ' + error
                    });
                });
        }

        /**
         * RESET FILTER - Mengosongkan semua filter
         */
        function resetFilter() {
            $('#filterEventName').val(null).trigger('change');
            $('#filterSegment').val(null).trigger('change');
            $('#productionSearch').val('');
            currentPage = 1;
            applyFilter();
        }

        /* ============================================================
           8. SMART FOCUS + SHAKE ANIMATION - DELIVERY
           ============================================================ */

        /**
         * Event handler untuk delivery input
         * Jika user mengisi QTY Delivery tapi tanggal kosong, akan:
         * 1. Shake animasi pada input
         * 2. Fokus otomatis ke field tanggal
         * 3. Tampilkan toast reminder
         */
        $(document).on('change', '.delivery-input', function() {
            if (isUpdating) return;

            var $input = $(this);
            var kodeEvent = $input.data('kode');
            var field = $input.data('field');
            var value = $input.val().trim();

            // Skip kalo disabled
            if ($input.prop('disabled')) return;

            // Skip kalo value kosong
            if (!value || value === '') return;

            // Ambil data event
            var eventData = productionData.find(function(d) {
                return d.kode_event === kodeEvent;
            });
            if (!eventData) return;

            // Tentukan partner field
            var partnerField = (field === 'delivery_qty') ? 'delivery_date' : 'delivery_qty';
            var partnerValue = (field === 'delivery_qty') ? eventData.delivery_date : eventData.delivery_qty;
            var partnerLabel = (field === 'delivery_qty') ? 'Tanggal Delivery' : 'QTY Delivery';

            // Cari input partner di baris yang sama
            var $partnerInput = $input.closest('tr').find('.delivery-input[data-field="' + partnerField + '"]');

            // CEK: Apakah partner field kosong?
            if (!partnerValue || partnerValue === '' || partnerValue === null || partnerValue === '0') {
                // 🔥 SMART FOCUS + SHAKE!
                $input.addClass('shake-warning');
                $partnerInput.addClass('shake-warning');

                // Kasih efek glow
                setTimeout(function() {
                    $partnerInput.addClass('reminder-glow');
                }, 300);

                // 🔥 FOKUS KE PARTNER FIELD!
                setTimeout(function() {
                    $partnerInput.focus();
                    $partnerInput.select();
                }, 400);

                // Hapus animasi setelah selesai
                setTimeout(function() {
                    $input.removeClass('shake-warning');
                    $partnerInput.removeClass('shake-warning');
                    $partnerInput.removeClass('reminder-glow');
                }, 2000);

                // 📢 KASIH TOAST RINGAN
                Swal.fire({
                    icon: 'info',
                    title: '💡 Jangan lupa isi ' + partnerLabel + ' ya!',
                    timer: 2000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end',
                    background: '#fff8e1',
                    iconColor: '#ffc107'
                });
            }

            // ============================================================
            // PROSES UPDATE AJAX
            // ============================================================
            var id = eventData.id;
            isUpdating = true;
            $input.addClass('is-updating');

            $.ajax({
                url: 'ProgressController.php',
                type: 'POST',
                data: {
                    action: 'updateDelivery',
                    id: id,
                    field: field,
                    value: value
                },
                dataType: 'json',
                success: function(response) {
                    isUpdating = false;
                    $input.removeClass('is-updating');

                    if (response.status === 'success') {
                        loadProductionData()
                            .then(function(data) {
                                productionData = data;
                                renderTable(currentStep);
                                feather.replace();

                                $input.addClass('validation-success');
                                setTimeout(function() {
                                    $input.removeClass('validation-success');
                                }, 1500);
                            })
                            .catch(function(error) {
                                console.error('Error reloading data:', error);
                                renderTable(currentStep);
                            });
                    } else {
                        $input.addClass('is-error');
                        setTimeout(function() {
                            $input.removeClass('is-error');
                        }, 1500);

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message || 'Terjadi kesalahan',
                            timer: 2500,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    isUpdating = false;
                    $input.removeClass('is-updating');

                    $input.addClass('is-error');
                    setTimeout(function() {
                        $input.removeClass('is-error');
                    }, 1500);

                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan: ' + error,
                        timer: 2500,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                }
            });
        });

        /* ============================================================
           9. EVENT HANDLERS - STEP INPUT (UPDATE KE BACKEND)
           ============================================================ */

        /**
         * Event handler untuk step input
         * Update data step ke backend via AJAX
         */
        $(document).on('change', '.step-input', function() {
            if (isUpdating) return;

            var $input = $(this);
            var kodeEvent = $input.data('kode');
            var stepKey = $input.data('step');
            var field = $input.data('field');
            var value = $input.val();

            var eventData = productionData.find(function(d) {
                return d.kode_event === kodeEvent;
            });

            if (!eventData) {
                console.warn('Event not found:', kodeEvent);
                return;
            }

            var id = eventData.id;
            var currentStatus = eventData.steps[stepKey] ? eventData.steps[stepKey].status : 0;

            // ============================================================
            // VALIDASI URUTAN STEP
            // ============================================================
            var isPrevActiveDone = isPreviousActiveStepDone(eventData, stepKey);

            if (!isPrevActiveDone && currentStatus !== 0) {
                var prevStepName = '';
                var currentIndex = stepKeys.indexOf(stepKey);
                for (var i = currentIndex - 1; i >= 0; i--) {
                    var prevKey = stepKeys[i];
                    var prevStep = eventData.steps[prevKey];
                    var prevStatus = prevStep ? prevStep.status : 0;
                    if (prevStatus === 1) {
                        prevStepName = stepLabels[prevKey];
                        break;
                    }
                }

                $input.addClass('is-error');
                setTimeout(function() {
                    $input.removeClass('is-error');
                }, 1500);

                Swal.fire({
                    icon: 'warning',
                    title: 'Urutan Step Belum Selesai',
                    text: 'Harap selesaikan step ' + prevStepName + ' terlebih dahulu',
                    timer: 2500,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
                return;
            }

            // ============================================================
            // CEK STATUS INACTIVE
            // ============================================================
            if (currentStatus === 0) {
                $input.addClass('is-error');
                setTimeout(function() {
                    $input.removeClass('is-error');
                }, 1500);

                Swal.fire({
                    icon: 'warning',
                    title: 'Step Inactive',
                    text: 'Step ini tidak aktif dan tidak bisa diubah.',
                    timer: 2500,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
                renderTable(currentStep);
                return;
            }

            // ============================================================
            // PROSES UPDATE AJAX
            // ============================================================
            isUpdating = true;
            $input.addClass('is-updating');

            $.ajax({
                url: 'ProgressController.php',
                type: 'POST',
                data: {
                    action: 'updateProductionStep',
                    id: id,
                    section: stepKey,
                    field: field,
                    value: value
                },
                dataType: 'json',
                success: function(response) {
                    isUpdating = false;
                    $input.removeClass('is-updating');

                    if (response.status === 'success') {
                        loadProductionData()
                            .then(function(data) {
                                productionData = data;
                                renderTable(currentStep);
                                feather.replace();

                                $input.addClass('is-success');
                                setTimeout(function() {
                                    $input.removeClass('is-success');
                                }, 1500);

                                // 🔥 CEK APAKAH STATUS BERUBAH MENJADI DONE (2)
                                var newStatus = currentStatus;
                                if (response.updated_data) {
                                    var statusField = stepKey + '_status';
                                    if (response.updated_data[statusField] !== undefined) {
                                        newStatus = response.updated_data[statusField];
                                    }
                                }

                                if (newStatus === 2 && currentStatus !== 2) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: '🎉 ' + stepLabels[stepKey] + ' Selesai!',
                                        timer: 2000,
                                        showConfirmButton: false,
                                        toast: true,
                                        position: 'top-end'
                                    });
                                }
                            })
                            .catch(function(error) {
                                console.error('Error reloading data:', error);
                                renderTable(currentStep);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Gagal memuat ulang data',
                                    timer: 2000,
                                    showConfirmButton: false,
                                    toast: true,
                                    position: 'top-end'
                                });
                            });

                    } else {
                        $input.addClass('is-error');
                        setTimeout(function() {
                            $input.removeClass('is-error');
                        }, 1500);

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message || 'Terjadi kesalahan',
                            timer: 2500,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                        renderTable(currentStep);
                    }
                },
                error: function(xhr, status, error) {
                    isUpdating = false;
                    $input.removeClass('is-updating');

                    $input.addClass('is-error');
                    setTimeout(function() {
                        $input.removeClass('is-error');
                    }, 1500);

                    var msg = 'Terjadi kesalahan: ' + error;
                    try {
                        var resp = JSON.parse(xhr.responseText);
                        if (resp.message) msg = resp.message;
                    } catch (e) {}

                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: msg,
                        timer: 2500,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                    renderTable(currentStep);
                }
            });
        });

        /* ============================================================
           10. EVENT PAGE SIZE CHANGE
           ============================================================ */
        $('#pageSizeSelect').on('change', function() {
            pageSize = parseInt($(this).val());
            currentPage = 1;
            renderTable(currentStep);
        });

        /* ============================================================
           11. INITIALIZATION
           ============================================================ */

        // Load filter options → Load data → Build UI
        loadFilterOptions()
            .then(function(options) {
                renderFilterOptions();
                initSelect2();
                return loadProductionData();
            })
            .then(function(data) {
                productionData = data;
                buildTabs();
                renderTable('cutting');
                feather.replace();

                // Update Select2
                $('#filterEventName').trigger('change');
                $('#filterSegment').trigger('change');
            })
            .catch(function(error) {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Gagal memuat data: ' + error
                });
            });

        // Event Handlers untuk filter buttons
        $('#btnApplyFilter').click(applyFilter);
        $('#btnResetFilter').click(resetFilter);

        // Refresh button
        $('#btnRefresh').click(function() {
            Swal.fire({
                icon: 'info',
                title: 'Refresh',
                text: 'Memuat ulang data...',
                timer: 1500,
                showConfirmButton: false
            });
            applyFilter();
        });

        // Export button
        $('#btnExport').click(function() {
            Swal.fire({
                icon: 'success',
                title: 'Export',
                text: 'Data berhasil di-export ke Excel',
                timer: 1500,
                showConfirmButton: false
            });
        });

        // Search on Enter key
        $('#productionSearch').on('keypress', function(e) {
            if (e.which === 13) applyFilter();
        });

        // Fix untuk Select2 di dark mode
        $(document).on('click', '.dark-mode-toggle, .theme-toggle', function() {
            setTimeout(function() {
                if ($('html').hasClass('app-skin-dark')) {
                    $('.select2-container--bootstrap-5 .select2-dropdown').css({
                        'background-color': '#2d2d2d',
                        'border-color': '#444'
                    });
                    $('.select2-container--bootstrap-5 .select2-search__field').css({
                        'background-color': '#3d3d3d',
                        'color': '#ffffff',
                        'border-color': '#555'
                    });
                    $('.select2-container--bootstrap-5 .select2-results__option').css({
                        'color': '#e0e0e0',
                        'background-color': '#2d2d2d'
                    });
                }
            }, 100);
        });
    });
</script>