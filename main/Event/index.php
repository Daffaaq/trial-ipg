<?php include '../layouts/head.php'; ?>
<?php include '../layouts/sidebar.php'; ?>
<?php include '../layouts/header.php'; ?>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<!-- Feather Icons -->
<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* ============================================================
       WIZARD STEP INDICATOR - Modern Style
    ============================================================ */
    .wizard-header {
        padding: 24px 28px 0;
        background: #fff;
        border-bottom: 1px solid #f0f0f0;
    }

    .wizard-steps-track {
        display: flex;
        align-items: flex-start;
        position: relative;
        padding-bottom: 0;
        margin-bottom: 0;
    }

    .wizard-steps-track::before {
        content: '';
        position: absolute;
        top: 20px;
        left: calc(16.66% + 20px);
        right: calc(16.66% + 20px);
        height: 2px;
        background: #e9ecef;
        z-index: 0;
    }

    .wizard-step-node {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        position: relative;
        z-index: 1;
        cursor: pointer;
        padding-bottom: 18px;
    }

    .wizard-step-node::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: transparent;
        border-radius: 3px 3px 0 0;
        transition: background 0.3s;
    }

    .wizard-step-node.active::after {
        background: #6256d4;
    }

    .wizard-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f4f5f7;
        border: 2px solid #e0e0e0;
        color: #aaa;
        font-size: 18px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .wizard-circle svg {
        width: 18px;
        height: 18px;
        stroke: currentColor;
    }

    .wizard-step-node.active .wizard-circle {
        background: #fff;
        border-color: #6256d4;
        color: #6256d4;
        box-shadow: 0 0 0 5px rgba(98, 86, 212, 0.12);
    }

    .wizard-step-node.done .wizard-circle {
        background: #6256d4;
        border-color: #6256d4;
        color: #fff;
    }

    .wizard-step-node.done .wizard-circle .icon-step {
        display: none;
    }

    .wizard-step-node.done .wizard-circle .icon-check {
        display: flex !important;
    }

    .icon-check {
        display: none;
    }

    .wizard-step-label {
        font-size: 13px;
        font-weight: 600;
        color: #aaa;
        text-align: center;
        transition: color 0.3s;
        line-height: 1.3;
    }

    .wizard-step-sub {
        font-size: 11px;
        color: #c0c0c0;
        text-align: center;
        margin-top: -6px;
        transition: color 0.3s;
    }

    .wizard-step-node.active .wizard-step-label {
        color: #6256d4;
    }

    .wizard-step-node.active .wizard-step-sub {
        color: #a09acc;
    }

    .wizard-step-node.done .wizard-step-label {
        color: #555;
    }

    .wizard-step-node.done .wizard-step-sub {
        color: #999;
    }

    .wizard-progress-bar-wrap {
        height: 3px;
        background: #f0f0f0;
        border-radius: 3px;
        margin: 0 28px;
        overflow: hidden;
    }

    .wizard-progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #6256d4, #8b7ff0);
        border-radius: 3px;
        transition: width 0.45s cubic-bezier(0.4, 0, 0.2, 1);
        width: 0%;
    }

    /* ============================================================
       STEP CONTENT PANELS
    ============================================================ */
    .step-content {
        min-height: 400px;
        animation: stepFadeUp 0.3s ease both;
    }

    @keyframes stepFadeUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ============================================================
       PRODUCTION STEP CARDS (Step 2)
    ============================================================ */
    .prod-step-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border: 1.5px solid #e8e8e8;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        user-select: none;
        background: #fff;
        position: relative;
        overflow: hidden;
    }

    .prod-step-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, #6256d4, #8b7ff0);
        opacity: 0;
        transition: opacity 0.25s ease;
        z-index: 0;
    }

    .prod-step-card:hover {
        border-color: #b3adee;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(98, 86, 212, 0.12);
    }

    .prod-step-card.checked {
        border-color: #6256d4;
        background: linear-gradient(135deg, #f8f7ff 0%, #f3f1ff 100%);
        box-shadow: 0 2px 8px rgba(98, 86, 212, 0.15);
    }

    .prod-step-card.checked::before {
        opacity: 0.02;
    }

    .prod-step-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #f4f5f7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
        transition: all 0.2s ease;
        position: relative;
        z-index: 1;
    }

    .prod-step-card.checked .prod-step-icon {
        background: #6256d4;
        color: #fff;
    }

    .prod-step-card:not(.checked) .prod-step-icon {
        background: #f4f5f7;
        color: #999;
    }

    .prod-step-name {
        flex: 1;
        font-size: 13px;
        font-weight: 600;
        color: #2c3e50;
        position: relative;
        z-index: 1;
    }

    .prod-step-check {
        width: 20px;
        height: 20px;
        border-radius: 6px;
        border: 2px solid #d0d0d0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
        background: #fff;
    }

    .prod-step-card.checked .prod-step-check {
        background: #6256d4;
        border-color: #6256d4;
        transform: scale(1.05);
    }

    .prod-step-card.checked .prod-step-check svg {
        display: block !important;
        animation: checkmark 0.2s ease;
    }

    @keyframes checkmark {
        0% {
            transform: scale(0);
            opacity: 0;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .prod-step-check svg {
        display: none;
        width: 11px;
        height: 11px;
        stroke: #fff;
        stroke-width: 2.5;
    }

    .active-count-badge {
        background: linear-gradient(135deg, #ede9ff, #e0d9ff);
        color: #6256d4;
        font-size: 12px;
        font-weight: 700;
        padding: 5px 14px;
        border-radius: 30px;
        letter-spacing: -0.2px;
        transition: all 0.2s ease;
    }

    /* ============================================================
       SUMMARY (Step 3)
    ============================================================ */
    .summary-section {
        border: 1px solid #ebebeb;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 16px;
        background: #fff;
    }

    .summary-section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 20px;
        background: #f8f7ff;
        border-bottom: 1px solid #ebebeb;
        font-size: 13px;
        font-weight: 700;
        color: #4a4080;
    }

    .summary-section-header svg {
        width: 16px;
        height: 16px;
        stroke: #6256d4;
    }

    .summary-section-body {
        padding: 18px 20px;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px 24px;
    }

    .summary-field label {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #aaa;
        font-weight: 700;
        display: block;
        margin-bottom: 4px;
    }

    .summary-field p {
        font-size: 13px;
        color: #333;
        margin: 0;
        font-weight: 500;
    }

    .step-badge-active {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 30px;
        background: #e6f4ea;
        color: #2d7a3a;
        margin: 4px;
    }

    .step-badge-inactive {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 500;
        padding: 5px 12px;
        border-radius: 30px;
        background: #f4f5f7;
        color: #999;
        margin: 4px;
    }

    /* ============================================================
       MODAL FOOTER BUTTONS
    ============================================================ */
    .modal-footer .btn {
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        padding: 8px 22px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-wizard-primary {
        background: linear-gradient(135deg, #6256d4, #4f44c0);
        border: none;
        color: #fff;
    }

    .btn-wizard-primary:hover {
        background: linear-gradient(135deg, #4f44c0, #3d35a0);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(98, 86, 212, 0.3);
    }

    .btn-wizard-success {
        background: linear-gradient(135deg, #2d7a3a, #235f2d);
        border: none;
        color: #fff;
    }

    .btn-wizard-success:hover {
        background: linear-gradient(135deg, #235f2d, #1a4822);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(45, 122, 58, 0.3);
    }

    .bulk-btn {
        border: 1px solid #e0e0e0;
        background: #fff;
        color: #666;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 16px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .bulk-btn:hover {
        border-color: #6256d4;
        color: #6256d4;
        background: #f3f1ff;
        transform: translateY(-1px);
    }

    .bulk-btn svg {
        width: 13px;
        height: 13px;
        stroke: currentColor;
    }

    /* ============================================================
       TABLE & MISC
    ============================================================ */
    .table td {
        vertical-align: middle;
    }

    .progress {
        background-color: #e9ecef;
        border-radius: 10px;
    }

    .modal-xl {
        max-width: 1140px;
    }

    .modal-content {
        border-radius: 20px !important;
        overflow: hidden;
        border: none;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }

    .modal-body-inner {
        padding: 24px 28px;
    }

    .form-label {
        font-weight: 700;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6c757d;
        margin-bottom: 6px;
    }

    .form-control,
    .form-select {
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        padding: 8px 14px;
        font-size: 13px;
        transition: all 0.2s;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #6256d4;
        box-shadow: 0 0 0 3px rgba(98, 86, 212, 0.1);
    }

    /* ============================================================
       TABLE RESPONSIVE FIX - SCROLL HORIZONTAL
    ============================================================ */
    .table-responsive {
        overflow-x: visible !important;
    }

    /* HANYA baris yang membungkus <table> yang boleh scroll, bukan search/pagination */
    .table-responsive .dataTables_wrapper .row.dt-row {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
    }

    #eventTable {
        width: 100%;
        min-width: 1300px;
    }

    /* pastikan wrapper DataTables tidak nambah scroll ganda saat scrollX dimatikan */
    .dataTables_wrapper .dataTables_scroll {
        overflow: visible !important;
    }

    #eventTable th,
    #eventTable td {
        white-space: nowrap !important;
        padding: 8px 12px !important;
        vertical-align: middle !important;
    }

    /* Sembunyikan tombol expand dari Responsive */
    .dtr-control,
    .dtr-detail,
    .dt-responsive {
        display: none !important;
    }

    /* DataTables wrapper */
    .dataTables_wrapper {
        overflow-x: auto !important;
    }

    .dataTables_scroll {
        overflow: visible !important;
    }

    /* Action buttons */
    .btn-group-sm .btn {
        padding: 2px 6px !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
        border-radius: 6px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .btn-group-sm .btn svg {
        width: 13px !important;
        height: 13px !important;
        stroke-width: 2;
    }

    .table .btn-group {
        display: flex !important;
        gap: 4px;
        flex-wrap: nowrap;
    }

    .table .btn-outline-info:hover {
        background: #0dcaf0;
        color: #fff;
    }

    .table .btn-outline-warning:hover {
        background: #ffc107;
        color: #fff;
    }

    .table .btn-outline-danger:hover {
        background: #dc3545;
        color: #fff;
    }

    .table .progress {
        height: 6px !important;
        min-width: 60px;
        border-radius: 10px;
    }

    /* ============================================================
       IMPORT MODAL
    ============================================================ */
    .alert .btn-success {
        border-radius: 8px;
        padding: 4px 14px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .alert .btn-success:hover {
        background: #1e7e34;
        border-color: #1e7e34;
    }

    @media (max-width: 576px) {
        .alert {
            flex-direction: column !important;
            align-items: flex-start !important;
        }

        .alert .btn-success {
            margin-top: 8px;
            width: 100%;
        }
    }

    #importProgress .progress {
        border-radius: 10px;
        background: #f0f0f0;
        overflow: hidden;
    }

    #importProgress .progress-bar {
        transition: width 0.3s ease;
    }

    #importFile {
        padding: 10px;
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
    }

    #importFile:focus {
        border-color: #6256d4;
        box-shadow: 0 0 0 3px rgba(98, 86, 212, 0.1);
    }

    .prod-step-card.step-done {
        border-color: #28a745 !important;
        background: #f0fff4 !important;
    }

    .prod-step-card.step-done .prod-step-icon {
        background: #28a745 !important;
        color: #fff !important;
    }

    .step-status-badge-done {
        font-size: 9px;
        background: #28a745;
        color: #fff;
        padding: 1px 8px;
        border-radius: 10px;
        font-weight: 600;
    }

    .step-status-badge-active {
        font-size: 9px;
        background: #ffc107;
        color: #212529;
        padding: 1px 8px;
        border-radius: 10px;
        font-weight: 600;
    }

    .prod-step-icon .step-emoji {
        font-size: 18px;
        line-height: 1;
    }

    .prod-step-card.checked .prod-step-icon .step-emoji {
        filter: brightness(0) invert(1);
    }

    .prod-step-card:not(.checked) .prod-step-icon .step-emoji {
        filter: grayscale(1) opacity(0.6);
    }

    /* ============================================================
   STATUS EVENT - RADIO BUTTON STYLE MODERN
    ============================================================ */
    .status-event-group {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .status-event-group .status-option {
        position: relative;
        flex: 1;
        min-width: 90px;
    }

    .status-event-group .status-option input[type="radio"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }

    .status-event-group .status-option label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 8px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        color: #6c757d;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        margin: 0;
        width: 100%;
        user-select: none;
    }

    .status-event-group .status-option label:hover {
        border-color: #b3adee;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(98, 86, 212, 0.1);
    }

    .status-event-group .status-option input[type="radio"]:checked+label {
        border-color: #6256d4;
        background: #f8f7ff;
        color: #6256d4;
        box-shadow: 0 2px 12px rgba(98, 86, 212, 0.15);
    }

    .status-event-group .status-option input[type="radio"]:checked+label .status-icon {
        opacity: 1;
        transform: scale(1);
    }

    .status-event-group .status-option .status-icon {
        font-size: 14px;
        opacity: 0.5;
        transform: scale(0.8);
        transition: all 0.25s ease;
    }

    /* Warna khusus untuk masing-masing status */
    .status-event-group .status-option.fix input[type="radio"]:checked+label {
        border-color: #28a745;
        background: #f0fff4;
        color: #28a745;
    }

    .status-event-group .status-option.not-fix input[type="radio"]:checked+label {
        border-color: #dc3545;
        background: #fff5f5;
        color: #dc3545;
    }

    .status-event-group .status-option.by-event input[type="radio"]:checked+label {
        border-color: #ffc107;
        background: #fff8e1;
        color: #856404;
    }

    /* Ikon status */
    .status-event-group .status-option .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
        transition: all 0.25s ease;
    }

    .status-event-group .status-option.fix .status-dot {
        background: #28a745;
    }

    .status-event-group .status-option.not-fix .status-dot {
        background: #dc3545;
    }

    .status-event-group .status-option.by-event .status-dot {
        background: #ffc107;
    }

    .status-event-group .status-option input[type="radio"]:not(:checked)+label .status-dot {
        opacity: 0.4;
    }
</style>

<main class="nxl-container">
    <div class="nxl-content">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Event Management</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item">Event Management</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items d-flex gap-2">
                    <button type="button" class="btn btn-success" id="btnExport">
                        <i data-feather="download" style="width:16px;height:16px;margin-right:6px"></i>
                        Export Data
                    </button>
                    <button type="button" class="btn btn-outline-primary" id="btnImport">
                        <i data-feather="upload" style="width:16px;height:16px;margin-right:6px"></i>
                        Import Events
                    </button>
                    <button type="button" class="btn btn-primary" id="btnAddNew">
                        <i data-feather="plus" style="width:16px;height:16px;margin-right:6px"></i>
                        Tambah Event Baru
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="row">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="btnFilterBulan" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                            <i data-feather="calendar" style="width:14px;height:14px;margin-right:6px"></i>
                            <span id="filterBulanLabel">Filter Bulan ETD</span>
                        </button>
                        <div class="dropdown-menu p-3" style="width:280px;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <button type="button" class="btn btn-sm btn-light" id="filterYearPrev">«</button>
                                <strong id="filterYearLabel">2026</strong>
                                <button type="button" class="btn btn-sm btn-light" id="filterYearNext">»</button>
                            </div>
                            <div class="row g-1" id="filterMonthGrid"></div>
                            <button type="button" class="btn btn-sm btn-link text-danger w-100 mt-2" id="btnClearFilterBulan">Reset Filter</button>
                        </div>
                    </div>
                    <span class="badge bg-light text-dark border" id="filterActiveBadge" style="display:none;"></span>
                </div>
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">Daftar Event</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="eventTable" class="table table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>NO</th>
                                            <th>Kode Event</th>
                                            <th>Segment</th>
                                            <th>Customer</th>
                                            <th>Part Number</th>
                                            <th>Qty Prod</th>
                                            <th>ETD</th>
                                            <th>Total Cycle Time</th>
                                            <th>Status Performance</th>
                                            <th>Status Delivery</th>
                                            <th>Progress</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- ============================================================
     MODAL MULTI-STEP WIZARD
============================================================ -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header" style="border-bottom:1px solid #f0f0f0;padding:18px 28px;">
                <h5 class="modal-title" id="modalTitle" style="font-size:16px;font-weight:700;color:#222;">Tambah Event Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Step Indicator -->
            <div class="wizard-header">
                <div class="wizard-steps-track">
                    <div class="wizard-step-node active" id="wiz-node-1" onclick="if(typeof wizGoTo === 'function') wizGoTo(1)">
                        <div class="wizard-circle">
                            <span class="icon-step"><svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                                    <rect x="9" y="3" width="6" height="4" rx="2" />
                                </svg></span>
                            <span class="icon-check" style="display:none;"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.5">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg></span>
                        </div>
                        <div class="wizard-step-label">Master Event</div>
                        <div class="wizard-step-sub">Info dasar</div>
                    </div>
                    <div class="wizard-step-node" id="wiz-node-2" onclick="if(typeof wizGoTo === 'function') wizGoTo(2)">
                        <div class="wizard-circle">
                            <span class="icon-step"><svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <circle cx="12" cy="12" r="3" />
                                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14" />
                                    <path d="M4.93 4.93a10 10 0 0 0 0 14.14" />
                                </svg></span>
                            <span class="icon-check" style="display:none;"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.5">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg></span>
                        </div>
                        <div class="wizard-step-label">Production Steps</div>
                        <div class="wizard-step-sub">Konfigurasi</div>
                    </div>
                    <div class="wizard-step-node" id="wiz-node-3" onclick="if(typeof wizGoTo === 'function') wizGoTo(3)">
                        <div class="wizard-circle">
                            <span class="icon-step"><svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                    <polyline points="22 4 12 14.01 9 11.01" />
                                </svg></span>
                            <span class="icon-check" style="display:none;"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.5">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg></span>
                        </div>
                        <div class="wizard-step-label">Konfirmasi</div>
                        <div class="wizard-step-sub">Review & simpan</div>
                    </div>
                </div>
            </div>

            <div class="wizard-progress-bar-wrap">
                <div class="wizard-progress-bar-fill" id="wizProgressFill"></div>
            </div>

            <!-- Modal Body -->
            <div class="modal-body" style="padding:0;">
                <form id="eventForm">
                    <input type="hidden" name="id" id="eventId">
                    <input type="hidden" name="action" id="formAction" value="insert">
                    <input type="hidden" name="current_step" id="current_step" value="1">

                    <!-- STEP 1: MASTER EVENT -->
                    <div id="step1-content" class="step-content modal-body-inner">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Segment <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="segment" id="segment" placeholder="Masukkan segment..." required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Customer <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="customer" id="customer" placeholder="Nama customer..." required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Model</label>
                                <input type="text" class="form-control" name="model" id="model" placeholder="Tipe model...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Part Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="part_number" id="part_number" placeholder="PN-XXXX..." required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Event Name</label>
                                <input type="text" class="form-control" name="event_name" id="event_name" placeholder="Nama event...">
                            </div>
                            <!-- ATAU BISA JUGA PAKAI HIDDEN INPUT -->
                            <input type="hidden" name="kode_event" id="kode_event">
                            <div class="col-md-3">
                                <label class="form-label">Qty Production</label>
                                <input type="number" class="form-control" name="qty_prod" id="qty_prod" value="0">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">ETD</label>
                                <input type="date" class="form-control" name="etd" id="etd">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">ETA</label>
                                <input type="date" class="form-control" name="eta" id="eta">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status Event <span class="text-danger">*</span></label>
                                <div class="status-event-group" id="statusEventGroup">
                                    <div class="status-option fix">
                                        <input type="radio" name="status_event" id="status_fix" value="FIX">
                                        <label for="status_fix">
                                            <span class="status-dot"></span>
                                            <span class="status-icon">✅</span>
                                            FIX
                                        </label>
                                    </div>
                                    <div class="status-option not-fix">
                                        <input type="radio" name="status_event" id="status_not_fix" value="NOT FIX">
                                        <label for="status_not_fix">
                                            <span class="status-dot"></span>
                                            <span class="status-icon">❌</span>
                                            NOT FIX
                                        </label>
                                    </div>
                                    <div class="status-option by-event">
                                        <input type="radio" name="status_event" id="status_by_event" value="BY EVENT">
                                        <label for="status_by_event">
                                            <span class="status-dot"></span>
                                            <span class="status-icon">📅</span>
                                            BY EVENT
                                        </label>
                                    </div>
                                </div>
                                <div class="form-text">Pilih status event yang sesuai</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status Delivery</label>
                                <select class="form-select" name="status_delivery" id="status_delivery">
                                    <option value="">Pilih Status</option>
                                    <option value="OPEN">OPEN</option>
                                    <option value="CLOSED">CLOSED</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Notes</label>
                                <textarea class="form-control" name="notes" id="notes" rows="2" placeholder="Catatan tambahan..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: PRODUCTION STEPS -->
                    <div id="step2-content" class="step-content modal-body-inner" style="display:none;">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <div class="fw-bold mb-1" style="font-size:15px;color:#2c3e50;">⚙️ Konfigurasi Production Steps</div>
                                <div class="text-muted" style="font-size:12px;">Pilih step yang akan digunakan dalam proses produksi</div>
                            </div>
                            <span class="active-count-badge" id="activeCountBadge">0 aktif</span>
                        </div>

                        <div class="d-flex gap-2 mb-4">
                            <button type="button" class="bulk-btn" id="btnSelectAllSteps">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                                Pilih Semua
                            </button>
                            <button type="button" class="bulk-btn" id="btnDeselectAllSteps">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="2" />
                                </svg>
                                Hapus Semua
                            </button>
                        </div>

                        <div class="row g-3" id="prodStepsGrid"></div>

                        <div class="mt-4 p-3 rounded-3" style="background: #f8f9fa; border: 1px solid #e9ecef;">
                            <div class="d-flex gap-2 align-items-start">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6256d4" stroke-width="2">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                                <small class="text-muted">Step yang tidak dipilih akan di-skip dalam proses production tracking. Anda dapat mengubah kapan saja.</small>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3: SUMMARY -->
                    <div id="step3-content" class="step-content modal-body-inner" style="display:none;">
                        <div class="alert d-flex align-items-start gap-2 mb-4" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;padding:14px 18px;font-size:13px;color:#1e40af;">
                            <svg style="width:16px;height:16px;stroke:#3b82f6;flex-shrink:0;margin-top:1px" viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            Periksa data berikut sebelum menyimpan. Klik <strong class="mx-1">Back</strong> jika ada yang perlu diperbaiki.
                        </div>

                        <div class="summary-section">
                            <div class="summary-section-header">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                                    <rect x="9" y="3" width="6" height="4" rx="2" />
                                </svg>
                                Master Event Data
                            </div>
                            <div class="summary-section-body">
                                <div class="summary-grid" id="summary-master"></div>
                            </div>
                        </div>

                        <div class="summary-section">
                            <div class="summary-section-header">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <circle cx="12" cy="12" r="3" />
                                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14" />
                                    <path d="M4.93 4.93a10 10 0 0 0 0 14.14" />
                                </svg>
                                Production Steps Configuration
                            </div>
                            <div class="summary-section-body" id="summary-steps"></div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer" style="border-top:1px solid #f0f0f0;padding:14px 28px;background:#fafafa;">
                <button type="button" class="btn btn-wizard-primary" id="btnPrev" style="display:none;">
                    <svg style="width:14px;height:14px;stroke:#fff;stroke-width:2.5;" viewBox="0 0 24 24">
                        <polyline points="15 18 9 12 15 6" />
                    </svg>
                    Back
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius:10px;">Batal</button>
                <button type="button" class="btn btn-wizard-primary" id="btnNext">
                    Next
                    <svg style="width:14px;height:14px;stroke:#fff;stroke-width:2.5;" viewBox="0 0 24 24">
                        <polyline points="9 18 15 12 9 6" />
                    </svg>
                </button>
                <button type="button" class="btn btn-wizard-success" id="btnSubmit" style="display:none;">
                    <svg style="width:14px;height:14px;stroke:#fff;stroke-width:2;" viewBox="0 0 24 24">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                    </svg>
                    Simpan Event
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DETAIL -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;">
            <div class="modal-header" style="border-bottom:1px solid #f0f0f0;padding:16px 24px;">
                <h5 class="modal-title" id="detailModalLabel" style="font-size:15px;font-weight:700;">Detail Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding:20px 24px;">
                <div class="row" id="detailContent"></div>
            </div>
            <div class="modal-footer" style="border-top:1px solid #f0f0f0;padding:12px 24px;background:#fafafa;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius:10px;">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL IMPORT -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;">
            <div class="modal-header" style="border-bottom:1px solid #f0f0f0;padding:16px 24px;">
                <h5 class="modal-title" id="importModalLabel" style="font-size:15px;font-weight:700;">
                    <i class="fas fa-file-import me-2"></i> Import Events
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding:20px 24px;">
                <form id="importForm" enctype="multipart/form-data">
                    <div class="alert alert-info" style="border-radius:10px;font-size:13px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;">
                        <div>
                            <i class="fas fa-info-circle me-2"></i>
                            Upload file Excel (.xlsx) atau CSV (.csv) dengan format yang sesuai.
                            <br>
                            <small class="text-muted">Pastikan kolom sesuai dengan template yang telah disediakan.</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-success mt-2 mt-sm-0" id="btnDownloadTemplateModal">
                            <i class="fas fa-download me-1"></i> Download Template
                        </button>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilih File <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" name="file_excel" id="importFile" accept=".xlsx,.xls,.csv" required>
                        <div class="form-text">Format yang didukung: .xlsx, .xls, .csv (Maks: 5MB)</div>
                    </div>

                    <input type="hidden" name="overwrite" id="importOverwriteHidden" value="0">
                    <input type="hidden" name="skip_errors" id="importSkipErrorsHidden" value="0">

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="importOverwrite">
                            <label class="form-check-label" for="importOverwrite">
                                <i class="fas fa-sync-alt me-1"></i> Overwrite jika data sudah ada (berdasarkan Kode Event)
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="importSkipErrors">
                            <label class="form-check-label" for="importSkipErrors">
                                <i class="fas fa-forward me-1"></i> Skip baris yang error (lanjutkan import)
                            </label>
                        </div>
                    </div>
                </form>

                <div id="importProgress" style="display:none;">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small">Progress Import</span>
                        <span class="small" id="importProgressText">0%</span>
                    </div>
                    <div class="progress" style="height:20px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" id="importProgressBar" style="width:0%;background:linear-gradient(135deg, #6256d4, #8b7ff0);"></div>
                    </div>
                    <div class="mt-2 text-center">
                        <small class="text-muted" id="importStatus">Mempersiapkan...</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid #f0f0f0;padding:12px 24px;background:#fafafa;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius:10px;">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-primary" id="btnImportSubmit" style="border-radius:10px;">
                    <i class="fas fa-upload me-1"></i> Import
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EXPORT CONFIRMATION -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;">
            <div class="modal-header" style="border-bottom:1px solid #f0f0f0;padding:16px 24px;">
                <h5 class="modal-title" id="exportModalLabel" style="font-size:15px;font-weight:700;">
                    <i class="fas fa-file-export me-2"></i> Export Data
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding:20px 24px;">
                <div class="alert alert-info" style="border-radius:10px;font-size:13px;">
                    <i class="fas fa-info-circle me-2"></i>
                    Data akan diekspor dalam format Excel (.xlsx) dengan format yang sama dengan template import.
                </div>

                <div class="text-center py-3">
                    <i class="fas fa-file-excel" style="font-size:48px;color:#28a745;"></i>
                    <p class="mt-2 text-muted">Semua data akan diekspor (OPEN dan CLOSED)</p>
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid #f0f0f0;padding:12px 24px;background:#fafafa;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius:10px;">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-success" id="btnExportSubmit" style="border-radius:10px;">
                    <i class="fas fa-download me-1"></i> Export
                </button>
            </div>
        </div>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>

<!-- Scripts -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    /**
     * ============================================================
     * EVENT MANAGEMENT - MAIN SCRIPT
     * ============================================================
     * 
     * File JavaScript ini menangani seluruh interaksi pada halaman
     * Event Management, termasuk:
     * 
     * 1. DataTable dengan server-side processing
     * 2. Wizard 3-step untuk Create/Edit Event
     * 3. Production Steps dengan checkbox dan visual card
     * 4. Export data ke Excel
     * 5. Import data dari Excel
     * 6. Filter data berdasarkan bulan/tahun
     * 7. CRUD operations (Create, Read, Update, Delete)
     * 8. Detail view dengan status steps
     * 
     * @package EventManagement
     * @author [Your Name]
     * @version 1.0
     */

    $(document).ready(function() {
        /* ============================================================
           1. PRODUCTION STEPS LIBRARY
           ============================================================ */

        /**
         * Daftar production steps yang tersedia
         * Digunakan untuk generate card, checkbox, dan summary
         */
        var PROD_STEPS = [{
            key: 'cutting',
            label: 'Cutting',
            icon: '✂️'
        }, {
            key: 'accessories',
            label: 'Accessories',
            icon: '🔧'
        }, {
            key: 'crimping',
            label: 'Crimping',
            icon: '🔌'
        }, {
            key: 'joint',
            label: 'Joint',
            icon: '🔗'
        }, {
            key: 'dipping',
            label: 'Dipping',
            icon: '💧'
        }, {
            key: 'soldering',
            label: 'Soldering',
            icon: '⚡'
        }, {
            key: 'sub_assy',
            label: 'Sub Assy',
            icon: '📦'
        }, {
            key: 'fitting',
            label: 'Fitting',
            icon: '🔩'
        }, {
            key: 'assembly',
            label: 'Assembly',
            icon: '🏗️'
        }, {
            key: 'electric_check',
            label: 'Electric Check',
            icon: '⚡'
        }, {
            key: 'trial_check',
            label: 'Trial Check',
            icon: '🧪'
        }, {
            key: 'quality_check',
            label: 'Quality Check',
            icon: '✅'
        }, {
            key: 'packing',
            label: 'Packing',
            icon: '📦'
        }];

        /* ============================================================
           2. GLOBAL VARIABLES
           ============================================================ */
        var currentStep = 1; // Step wizard saat ini (1-3)
        var totalSteps = 3; // Total step wizard
        var step2Built = false; // Flag apakah step 2 sudah di-render
        var dataTable; // Instance DataTable
        var filterYear = new Date().getFullYear(); // Tahun filter default
        var filterMonth = null; // Bulan filter (null = semua)
        var MONTH_NAMES = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        /* ============================================================
           3. DATA TABLE INIT
           ============================================================ */

        /**
         * Inisialisasi DataTable dengan horizontal scroll
         * - Server-side processing (AJAX)
         * - Support filter bulan/tahun
         * - Custom render untuk progress bar, status badge, action buttons
         */
        dataTable = $('#eventTable').DataTable({
            processing: true,
            serverSide: false,
            responsive: false, // MATIKAN RESPONSIVE untuk scroll horizontal
            autoWidth: false,
            ajax: {
                url: 'EventController.php',
                type: 'GET',
                data: function(d) {
                    d.action = 'getAll';
                    if (filterMonth !== null) {
                        d.month = filterMonth + 1; // 1-12 (sesuai SQL)
                        d.year = filterYear;
                    }
                },
                dataSrc: function(response) {
                    return response.status === 'success' ? response.data : [];
                }
            },
            columns: [{
                // No. Urut
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + 1;
                }
            }, {
                data: 'kode_event'
            }, {
                data: 'segment'
            }, {
                data: 'customer'
            }, {
                data: 'part_number'
            }, {
                data: 'qty_prod'
            }, {
                data: 'etd'
            }, {
                data: 'total_cycle_time'
            }, {
                data: 'status_performance',
                render: function(data) {
                    if (!data) return '-';
                    var badges = {
                        'FASTER': '<span class="badge bg-success">FASTER</span>',
                        'DELAY': '<span class="badge bg-danger">DELAY</span>',
                        'ON SCHEDULE': '<span class="badge bg-warning">ON SCHEDULE</span>'
                    };
                    return badges[data] || data;
                }
            }, {
                data: 'status_delivery',
                render: function(data) {
                    if (!data) return '-';
                    var badges = {
                        'OPEN': '<span class="badge bg-primary">OPEN</span>',
                        'CLOSED': '<span class="badge bg-danger">CLOSED</span>'
                    };
                    return badges[data] || data;
                }
            }, {
                data: 'progress',
                render: function(data) {
                    var pct = parseInt(data) || 0;
                    var color = pct >= 75 ? 'success' : (pct >= 50 ? 'warning' : 'primary');
                    return '<div class="d-flex align-items-center gap-2">' +
                        '<div class="progress flex-grow-1" style="height:6px;min-width:80px;">' +
                        '<div class="progress-bar bg-' + color + '" style="width:' + pct + '%"></div>' +
                        '</div>' +
                        '<span class="small" style="min-width:35px;">' + pct + '%</span>' +
                        '</div>';
                }
            }, {
                // Action Buttons: Detail, Edit, Delete
                data: null,
                render: function(data, type, row) {
                    return '<div class="btn-group btn-group-sm" style="display:flex !important;gap:4px;flex-wrap:nowrap;">' +
                        '<button class="btn btn-sm btn-outline-info btn-detail" data-id="' + row.id + '" title="Lihat Detail">' +
                        '<i data-feather="eye" style="width:13px;height:13px;"></i>' +
                        '</button>' +
                        '<button class="btn btn-sm btn-outline-warning btn-edit" data-id="' + row.id + '" title="Edit Data">' +
                        '<i data-feather="edit" style="width:13px;height:13px;"></i>' +
                        '</button>' +
                        '<button class="btn btn-sm btn-outline-danger btn-delete" data-id="' + row.id + '" title="Hapus Data">' +
                        '<i data-feather="trash-2" style="width:13px;height:13px;"></i>' +
                        '</button>' +
                        '</div>';
                }
            }],
            order: [
                [0, 'asc']
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            },
            drawCallback: function() {
                // Re-render Feather icons setelah DataTable draw
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            }
        });

        /* ============================================================
           4. PRODUCTION STEP CARDS
           ============================================================ */

        /**
         * Build production step cards dari PROD_STEPS
         * Setiap card merepresentasikan satu production step
         */
        function buildProdStepCards() {
            var $grid = $('#prodStepsGrid');
            $grid.empty();

            PROD_STEPS.forEach(function(step) {
                var $cb = $('#step_' + step.key);
                if ($cb.length === 0) {
                    // Hidden input untuk menyimpan status (0/1/2)
                    var $hidden = $('<input>', {
                        type: 'hidden',
                        name: 'steps[' + step.key + ']',
                        value: '0'
                    });
                    // Checkbox untuk user interaction
                    var $checkbox = $('<input>', {
                        type: 'checkbox',
                        class: 'step-check d-none',
                        id: 'step_' + step.key,
                        name: 'steps[' + step.key + ']',
                        value: '1'
                    });
                    $('#eventForm').append($hidden);
                    $('#eventForm').append($checkbox);
                    $cb = $('#step_' + step.key);
                }

                var isChecked = $cb.is(':checked');
                var status = $cb.data('status') || (isChecked ? 1 : 0);

                // Build card HTML
                var $card = $('<div class="col-md-4 col-sm-6">' +
                    '<div class="prod-step-card' + (isChecked ? ' checked' : '') + (status === 2 ? ' step-done' : '') + '" data-key="' + step.key + '" data-status="' + status + '">' +
                    '<div class="prod-step-icon" style="background:' + (isChecked ? (status === 2 ? '#28a745' : '#6256d4') : '#f4f5f7') + ';color:' + (isChecked ? '#fff' : '#999') + ';">' +
                    '<span class="step-emoji">' + step.icon + '</span>' +
                    '</div>' +
                    '<span class="prod-step-name">' + step.label + '</span>' +
                    (status === 2 ? '<span class="step-status-badge-done ms-2">✓ Done</span>' : (status === 1 ? '<span class="step-status-badge-active ms-2">Active</span>' : '')) +
                    '<div class="prod-step-check">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke-width="3" style="display:' + (isChecked ? 'block' : 'none') + ';"><polyline points="20 6 9 17 4 12"/></svg>' +
                    '</div>' +
                    '</div></div>');

                $grid.append($card);
            });

            // Sinkronkan status cards dengan checkbox
            setTimeout(function() {
                syncStepCardsWithStatus();
            }, 100);

            step2Built = true;
        }

        /**
         * Sinkronkan visual cards dengan status checkbox
         * Update icon color, badge, dan class
         */
        function syncStepCardsWithStatus() {
            $('.prod-step-card').each(function() {
                var key = $(this).data('key');
                var $checkbox = $('#step_' + key);
                var isChecked = $checkbox.is(':checked');
                var status = $(this).data('status') || 0;

                if (isChecked) {
                    $(this).addClass('checked');
                    var iconColor = (status === 2) ? '#28a745' : '#6256d4';
                    $(this).find('.prod-step-icon').css({
                        'background': iconColor,
                        'color': '#fff'
                    });
                    $(this).find('.prod-step-check svg').css('display', 'block');
                    $(this).find('.prod-step-check').css('opacity', '1');

                    if (status === 2) {
                        $(this).addClass('step-done');
                    } else {
                        $(this).removeClass('step-done');
                    }

                    // Update badge
                    var $badge = $(this).find('.step-status-badge-done, .step-status-badge-active');
                    if ($badge.length === 0) {
                        var badgeHtml = '';
                        if (status === 2) {
                            badgeHtml = '<span class="step-status-badge-done ms-2">✓ Done</span>';
                        } else if (status === 1) {
                            badgeHtml = '<span class="step-status-badge-active ms-2">Active</span>';
                        }
                        if (badgeHtml) {
                            $(this).find('.prod-step-name').after(badgeHtml);
                        }
                    } else {
                        if (status === 2) {
                            $badge.removeClass('step-status-badge-active').addClass('step-status-badge-done').text('✓ Done');
                        } else if (status === 1) {
                            $badge.removeClass('step-status-badge-done').addClass('step-status-badge-active').text('Active');
                        } else {
                            $badge.remove();
                        }
                    }
                } else {
                    // Unchecked state
                    $(this).removeClass('checked');
                    $(this).removeClass('step-done');
                    $(this).find('.prod-step-icon').css({
                        'background': '#f4f5f7',
                        'color': '#999'
                    });
                    $(this).find('.prod-step-check svg').css('display', 'none');
                    $(this).find('.prod-step-check').css('opacity', '0.5');
                    $(this).find('.step-status-badge-done, .step-status-badge-active').remove();
                }
            });

            updateActiveCount();
        }

        /**
         * Update counter active steps di badge
         */
        function updateActiveCount() {
            var count = $('.step-check:checked').length;
            $('#activeCountBadge').text(count + ' aktif');
        }

        /* ============================================================
           5. WIZARD NAVIGATION
           ============================================================ */

        /**
         * Navigasi wizard (step 1-3)
         * @param {number} step - Step tujuan (1-3)
         */
        window.wizGoTo = function(step) {
            if (step >= currentStep) return;
            showStep(step);
        };

        /**
         * Tampilkan step tertentu dan update UI wizard
         * @param {number} step - Step yang akan ditampilkan (1-3)
         */
        function showStep(step) {
            // Sembunyikan semua step content
            $('.step-content').hide();
            $('#step' + step + '-content').fadeIn(200);

            // Update wizard nodes
            for (var i = 1; i <= totalSteps; i++) {
                var $node = $('#wiz-node-' + i);
                $node.removeClass('active done');
                if (i < step) $node.addClass('done');
                else if (i === step) $node.addClass('active');
            }

            // Update progress bar
            var percent = ((step - 1) / (totalSteps - 1)) * 100;
            $('#wizProgressFill').css('width', percent + '%');

            // Toggle buttons
            $('#btnPrev').toggle(step > 1);
            $('#btnNext').toggle(step < totalSteps);
            $('#btnSubmit').toggle(step === totalSteps);

            // ============================================================
            // STEP 2: Build production steps jika belum
            // ============================================================
            if (step === 2) {
                // Pastikan checkbox tersedia
                PROD_STEPS.forEach(function(step) {
                    var $cb = $('#step_' + step.key);
                    if ($cb.length === 0) {
                        var $hidden = $('<input>', {
                            type: 'hidden',
                            name: 'steps[' + step.key + ']',
                            value: '0'
                        });
                        var $checkbox = $('<input>', {
                            type: 'checkbox',
                            class: 'step-check d-none',
                            id: 'step_' + step.key,
                            name: 'steps[' + step.key + ']',
                            value: '1'
                        });
                        $('#eventForm').append($hidden);
                        $('#eventForm').append($checkbox);
                    }
                });

                buildProdStepCards();
                setTimeout(function() {
                    syncStepCardsWithStatus();
                }, 300);

                // Tampilkan alert edit mode jika sedang update
                var mode = $('#formAction').val();
                if (mode === 'update') {
                    var kodeEvent = $('#kode_event').val();
                    if (kodeEvent) {
                        $('#prodStepsGrid').prev('.alert-edit-mode').remove();
                        $('#prodStepsGrid').before(
                            '<div class="alert alert-info alert-edit-mode mb-3" style="border-radius:10px;font-size:12px;padding:8px 14px;">' +
                            '<i class="fas fa-info-circle"></i> <strong>Mode Edit:</strong> Steps yang aktif akan ditandai <strong>checked</strong>. ' +
                            'Step dengan status <strong>Done</strong> akan berwarna hijau.' +
                            '</div>'
                        );
                    }
                } else {
                    $('#prodStepsGrid').prev('.alert-edit-mode').remove();
                }
            }

            // ============================================================
            // STEP 3: Generate summary
            // ============================================================
            if (step === totalSteps) {
                generateSummary();
            }

            currentStep = step;
            $('#current_step').val(step);

            // Update modal title
            var mode = $('#formAction').val();
            var modeText = mode === 'update' ? 'Edit' : 'Tambah';
            var titles = {
                1: modeText + ' Event — Step 1 of 3 (Master Event)',
                2: modeText + ' Event — Step 2 of 3 (Production Steps)',
                3: modeText + ' Event — Step 3 of 3 (Konfirmasi)'
            };
            $('#modalTitle').text(titles[step] || modeText + ' Event Baru');
        }

        /* ============================================================
           6. EXPORT FUNCTIONALITY
           ============================================================ */

        /**
         * Export data ke Excel via modal
         * Menggunakan export_events.php endpoint
         */
        $('#btnExport').click(function() {
            $('#exportModal').modal('show');
        });

        $('#btnExportSubmit').click(function() {
            Swal.fire({
                title: 'Mengunduh...',
                text: 'File sedang diproses',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            window.location.href = 'export_events.php';

            setTimeout(function() {
                Swal.close();
                $('#exportModal').modal('hide');
                Swal.fire({
                    icon: 'success',
                    title: 'Download Dimulai!',
                    text: 'File sedang diunduh...',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 1500);
        });

        /* ============================================================
           7. VALIDATION FUNCTIONS
           ============================================================ */

        /**
         * Validasi step 1 (Master Event)
         * @returns {boolean} True jika valid
         */
        function validateStep1() {
            if (!$('#segment').val().trim()) {
                Swal.fire('Error!', 'Segment wajib diisi', 'error');
                $('#segment').focus();
                return false;
            }
            if (!$('#customer').val().trim()) {
                Swal.fire('Error!', 'Customer wajib diisi', 'error');
                $('#customer').focus();
                return false;
            }
            if (!$('#part_number').val().trim()) {
                Swal.fire('Error!', 'Part Number wajib diisi', 'error');
                $('#part_number').focus();
                return false;
            }

            // Validasi radio button status_event
            if (!$('input[name="status_event"]:checked').length) {
                Swal.fire('Error!', 'Status Event wajib dipilih (FIX / NOT FIX / BY EVENT)', 'error');
                return false;
            }

            return true;
        }

        /**
         * Generate summary untuk step 3 (Konfirmasi)
         * Menampilkan ringkasan master data + production steps
         */
        function generateSummary() {
            var selectedStatus = $('input[name="status_event"]:checked').val() || '-';

            // Master data fields
            var fields = [{
                label: 'Segment',
                value: $('#segment').val()
            }, {
                label: 'Customer',
                value: $('#customer').val()
            }, {
                label: 'Model',
                value: $('#model').val()
            }, {
                label: 'Part Number',
                value: $('#part_number').val()
            }, {
                label: 'Event Name',
                value: $('#event_name').val()
            }, {
                label: 'Qty Production',
                value: $('#qty_prod').val() || '0'
            }, {
                label: 'ETD',
                value: $('#etd').val() || '-'
            }, {
                label: 'ETA',
                value: $('#eta').val() || '-'
            }, {
                label: 'Status Event',
                value: (function() {
                    var status = selectedStatus;
                    if (status === 'FIX') return '<span class="badge" style="background:#28a745;color:#fff;padding:4px 12px;">✅ FIX</span>';
                    if (status === 'NOT FIX') return '<span class="badge" style="background:#dc3545;color:#fff;padding:4px 12px;">❌ NOT FIX</span>';
                    if (status === 'BY EVENT') return '<span class="badge" style="background:#ffc107;color:#212529;padding:4px 12px;">📅 BY EVENT</span>';
                    return '-';
                })()
            }, {
                label: 'Status Delivery',
                value: $('#status_delivery').val() || '-'
            }, {
                label: 'Notes',
                value: $('#notes').val() || '-'
            }];

            // Render master data
            var masterHtml = fields.map(function(f) {
                return '<div class="summary-field"><label>' + f.label + '</label><p>' + (f.value || '—') + '</p></div>';
            }).join('');
            $('#summary-master').html(masterHtml);

            // Render production steps (active vs inactive)
            var activeHtml = '',
                inactiveHtml = '',
                activeCount = 0,
                inactiveCount = 0;
            PROD_STEPS.forEach(function(step) {
                var isChecked = $('#step_' + step.key).is(':checked');
                if (isChecked) {
                    activeHtml += '<span class="step-badge-active">✓ ' + step.label + '</span>';
                    activeCount++;
                } else {
                    inactiveHtml += '<span class="step-badge-inactive">○ ' + step.label + '</span>';
                    inactiveCount++;
                }
            });

            $('#summary-steps').html(
                '<div class="mb-3"><strong style="font-size:12px;color:#2d7a3a;">ACTIVE (' + activeCount + ')</strong><br>' +
                (activeHtml || '<span class="text-muted">Tidak ada step aktif</span>') + '</div>' +
                '<div><strong style="font-size:12px;color:#999;">INACTIVE (' + inactiveCount + ')</strong><br>' +
                (inactiveHtml || '<span class="text-muted">Semua step aktif</span>') + '</div>'
            );
        }

        /* ============================================================
           8. RESET WIZARD
           ============================================================ */

        /**
         * Reset wizard ke kondisi awal (kosong)
         * Digunakan saat modal dibuka untuk create baru
         */
        function resetWizard() {
            $('#eventForm')[0].reset();
            $('#eventId').val('');
            $('#formAction').val('insert');
            $('#qty_prod').val(0);
            $('#status_delivery').val('');

            // Reset radio button status_event
            $('input[name="status_event"]').prop('checked', false);

            // Default: semua step aktif
            PROD_STEPS.forEach(function(step) {
                $('#step_' + step.key).prop('checked', true);
            });

            step2Built = false;
            showStep(1);
            $('#modalTitle').text('Tambah Event Baru');
            $('#prodStepsGrid').prev('.alert-edit-mode').remove();
            syncStepCardsWithStatus();
        }

        /* ============================================================
           9. SUBMIT EVENT
           ============================================================ */

        /**
         * Submit form event (insert atau update)
         * Mengirim data ke EventController.php via AJAX
         */
        function submitEvent() {
            var formData = new FormData($('#eventForm')[0]);
            formData.append('action', $('#formAction').val());

            Swal.fire({
                title: 'Processing...',
                text: 'Menyimpan data event',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: 'EventController.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.close();
                    if (response.status === 'success') {
                        Swal.fire('Berhasil!', response.message, 'success').then(function() {
                            var modal = bootstrap.Modal.getInstance($('#eventModal')[0]);
                            if (modal) modal.hide();
                            setTimeout(function() {
                                $('body').removeClass('modal-open');
                                $('.modal-backdrop').remove();
                            }, 150);
                            dataTable.ajax.reload(null, false);
                            resetWizard();
                        });
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    var msg = 'Terjadi kesalahan';
                    try {
                        msg = JSON.parse(xhr.responseText).message || msg;
                    } catch (e) {}
                    Swal.fire('Error!', msg, 'error');
                }
            });
        }

        /* ============================================================
           10. EVENT HANDLERS - WIZARD BUTTONS
           ============================================================ */

        $('#btnNext').click(function() {
            if (currentStep === 1 && !validateStep1()) return;

            // Validasi Step 2: minimal 1 step aktif
            if (currentStep === 2) {
                var activeCount = $('.step-check:checked').length;
                if (activeCount === 0) {
                    Swal.fire('Error!', 'Pilih minimal 1 production step', 'error');
                    return;
                }
            }

            if (currentStep < totalSteps) showStep(currentStep + 1);
        });

        $('#btnPrev').click(function() {
            if (currentStep > 1) showStep(currentStep - 1);
        });

        $('#btnSubmit').click(submitEvent);

        $('#btnAddNew').click(function() {
            resetWizard();
            $('#eventModal').modal('show');
        });

        /* ============================================================
           11. PRODUCTION STEP CLICK HANDLER
           ============================================================ */

        /**
         * Toggle step card on click
         * Update status (0/1/2) berdasarkan kondisi
         */
        $(document).on('click', '.prod-step-card', function(e) {
            e.stopPropagation();
            var key = $(this).data('key');
            var $cb = $('#step_' + key);
            var nowChecked = !$cb.is(':checked');
            $cb.prop('checked', nowChecked);

            var currentStatus = $(this).data('status') || 0;
            var newStatus = nowChecked ? (currentStatus === 2 ? 2 : 1) : 0;
            $(this).data('status', newStatus);

            $(this).toggleClass('checked', nowChecked);

            if (nowChecked) {
                var iconColor = (newStatus === 2) ? '#28a745' : '#6256d4';
                $(this).find('.prod-step-icon').css({
                    'background': iconColor,
                    'color': '#fff'
                });
                $(this).find('.prod-step-check svg').css('display', 'block');
                $(this).find('.prod-step-check').css('opacity', '1');

                if (newStatus === 2) {
                    $(this).addClass('step-done');
                }

                var $badge = $(this).find('.step-status-badge-done, .step-status-badge-active');
                if ($badge.length === 0) {
                    var badgeHtml = '';
                    if (newStatus === 2) {
                        badgeHtml = '<span class="step-status-badge-done ms-2">✓ Done</span>';
                    } else if (newStatus === 1) {
                        badgeHtml = '<span class="step-status-badge-active ms-2">Active</span>';
                    }
                    if (badgeHtml) {
                        $(this).find('.prod-step-name').after(badgeHtml);
                    }
                }
            } else {
                $(this).removeClass('step-done');
                $(this).find('.prod-step-icon').css({
                    'background': '#f4f5f7',
                    'color': '#999'
                });
                $(this).find('.prod-step-check svg').css('display', 'none');
                $(this).find('.prod-step-check').css('opacity', '0.5');
                $(this).find('.step-status-badge-done, .step-status-badge-active').remove();
            }

            updateActiveCount();
        });

        /**
         * Select All Steps
         * Aktifkan semua checkbox dan update visual
         */
        $('#btnSelectAllSteps').click(function() {
            $('.step-check').prop('checked', true);

            $('.prod-step-card').each(function() {
                var currentStatus = $(this).data('status') || 0;
                var newStatus = (currentStatus === 2) ? 2 : 1;
                $(this).data('status', newStatus);
                $(this).addClass('checked');

                var iconColor = (newStatus === 2) ? '#28a745' : '#6256d4';
                $(this).find('.prod-step-icon').css({
                    'background': iconColor,
                    'color': '#fff'
                });
                $(this).find('.prod-step-check svg').css('display', 'block');
                $(this).find('.prod-step-check').css('opacity', '1');

                $(this).find('.step-status-badge-done, .step-status-badge-active').remove();
                if (newStatus === 2) {
                    $(this).find('.prod-step-name').after('<span class="step-status-badge-done ms-2">✓ Done</span>');
                    $(this).addClass('step-done');
                } else if (newStatus === 1) {
                    $(this).find('.prod-step-name').after('<span class="step-status-badge-active ms-2">Active</span>');
                    $(this).removeClass('step-done');
                }
            });

            updateActiveCount();
        });

        /**
         * Deselect All Steps
         * Nonaktifkan semua checkbox dan reset visual
         */
        $('#btnDeselectAllSteps').click(function() {
            $('.step-check').prop('checked', false);

            $('.prod-step-card').each(function() {
                $(this).removeClass('checked');
                $(this).removeClass('step-done');
                $(this).data('status', 0);
                $(this).find('.prod-step-icon').css({
                    'background': '#f4f5f7',
                    'color': '#999'
                });
                $(this).find('.prod-step-check svg').css('display', 'none');
                $(this).find('.prod-step-check').css('opacity', '0.5');
                $(this).find('.step-status-badge-done, .step-status-badge-active').remove();
            });

            updateActiveCount();
        });

        /* ============================================================
           12. FILTER BULAN
           ============================================================ */

        /**
         * Render grid filter bulan
         * Menampilkan 12 bulan dengan status aktif/inaktif
         */
        function renderFilterMonthGrid() {
            $('#filterYearLabel').text(filterYear);
            var $grid = $('#filterMonthGrid');
            $grid.empty();
            MONTH_NAMES.forEach(function(name, idx) {
                var isActive = (filterMonth === idx);
                var $btn = $('<div class="col-3">' +
                    '<button type="button" class="btn btn-sm w-100 month-pick-btn ' + (isActive ? 'btn-primary' : 'btn-outline-light text-dark border') + '" data-month="' + idx + '">' +
                    name + '</button></div>');
                $grid.append($btn);
            });
        }

        // Navigasi tahun
        $('#filterYearPrev').click(function(e) {
            e.stopPropagation();
            filterYear--;
            renderFilterMonthGrid();
        });
        $('#filterYearNext').click(function(e) {
            e.stopPropagation();
            filterYear++;
            renderFilterMonthGrid();
        });

        // Pilih bulan
        $(document).on('click', '.month-pick-btn', function(e) {
            e.stopPropagation();
            filterMonth = parseInt($(this).data('month'));
            renderFilterMonthGrid();
            applyFilterBulan();
        });

        // Clear filter
        $('#btnClearFilterBulan').click(function(e) {
            e.stopPropagation();
            filterMonth = null;
            filterYear = new Date().getFullYear();
            renderFilterMonthGrid();
            applyFilterBulan();
        });

        /**
         * Apply filter bulan ke DataTable
         */
        function applyFilterBulan() {
            if (filterMonth === null) {
                $('#filterBulanLabel').text('Filter Bulan ETD');
                $('#filterActiveBadge').hide();
            } else {
                var label = MONTH_NAMES[filterMonth] + ' ' + filterYear;
                $('#filterBulanLabel').text(label);
                $('#filterActiveBadge').text('Filter: ' + label).show();
            }
            dataTable.ajax.reload(); // reload data sesuai filter
        }

        // Render filter grid awal
        renderFilterMonthGrid();

        /* ============================================================
           13. DETAIL, EDIT, DELETE
           ============================================================ */

        /**
         * Detail Event - Tampilkan modal dengan detail lengkap
         * Termasuk status production steps (Done/Active/Inactive)
         */
        $('#eventTable').on('click', '.btn-detail', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Loading...',
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: 'EventController.php',
                type: 'GET',
                data: {
                    action: 'getDetail',
                    id: id
                },
                success: function(response) {
                    Swal.close();
                    if (response.status === 'success') {
                        var d = response.data;
                        var html = '';

                        // Fields untuk detail
                        var fields = ['ID', 'Kode Event', 'Segment', 'Customer', 'Model', 'Part Number', 'Event Name', 'Qty Production', 'Progress', 'Status Event', 'Status Delivery', 'ETD', 'ETA'];
                        var values = [d.id, d.kode_event, d.segment, d.customer, d.model, d.part_number, d.event_name, d.qty_prod, (d.progress || 0) + '%', d.status_event, d.status_delivery, d.etd, d.eta];

                        for (var i = 0; i < fields.length; i++) {
                            html += '<div class="col-md-6 mb-3"><label class="fw-bold d-block" style="font-size:11px;color:#999;">' + fields[i] + '</label><p style="font-size:14px;">' + (values[i] || '—') + '</p></div>';
                        }
                        html += '<div class="col-12"><label class="fw-bold d-block" style="font-size:11px;color:#999;">Notes</label><p>' + (d.notes || '—') + '</p></div>';

                        // Production Steps
                        if (d.steps) {
                            html += '<div class="col-12 mt-2"><label class="fw-bold d-block" style="font-size:11px;color:#999;">Production Steps</label>';
                            var activeSteps = [],
                                doneSteps = [],
                                inactiveSteps = [];

                            PROD_STEPS.forEach(function(step) {
                                var status = d.steps[step.key];
                                if (typeof status === 'object') {
                                    status = status.status;
                                }
                                if (status === 1) activeSteps.push(step.label);
                                else if (status === 2) doneSteps.push(step.label);
                                else inactiveSteps.push(step.label);
                            });

                            if (doneSteps.length > 0) {
                                html += '<div class="mt-1"><strong style="font-size:12px;color:#28a745;">✅ Done:</strong> ';
                                html += doneSteps.map(function(s) {
                                    return '<span class="badge" style="background:#28a745;color:#fff;margin:2px;">' + s + '</span>';
                                }).join('');
                                html += '</div>';
                            }

                            if (activeSteps.length > 0) {
                                html += '<div class="mt-1"><strong style="font-size:12px;color:#ffc107;">🟡 Active:</strong> ';
                                html += activeSteps.map(function(s) {
                                    return '<span class="badge" style="background:#ffc107;color:#212529;margin:2px;">' + s + '</span>';
                                }).join('');
                                html += '</div>';
                            }

                            if (inactiveSteps.length > 0) {
                                html += '<div class="mt-1"><strong style="font-size:12px;color:#999;">⭕ Inactive:</strong> ';
                                html += inactiveSteps.map(function(s) {
                                    return '<span class="badge" style="background:#adb5bd;color:#fff;margin:2px;">' + s + '</span>';
                                }).join('');
                                html += '</div>';
                            }
                            html += '</div>';
                        }

                        $('#detailContent').html(html);
                        $('#detailModal').modal('show');
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.close();
                    Swal.fire('Error!', 'Gagal mengambil detail', 'error');
                }
            });
        });

        /**
         * Load steps untuk edit mode
         * @param {string} kode_event - Kode event untuk load steps
         * @returns {Promise} Promise yang resolve saat selesai
         */
        function loadStepsForEdit(kode_event) {
            return new Promise((resolve, reject) => {
                $.ajax({
                    url: 'EventController.php',
                    type: 'GET',
                    data: {
                        action: 'getSteps',
                        kode_event: kode_event
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const steps = response.data.steps;
                            PROD_STEPS.forEach(function(step) {
                                var status = steps[step.key] ?? 0;
                                var $cb = $('#step_' + step.key);
                                if ($cb.length === 0) {
                                    $('body').append('<input type="checkbox" class="step-check d-none" id="step_' + step.key + '" name="steps[' + step.key + ']" value="1">');
                                    $cb = $('#step_' + step.key);
                                }
                                var isChecked = (status === 1 || status === 2);
                                $cb.prop('checked', isChecked);
                                var $card = $('.prod-step-card[data-key="' + step.key + '"]');
                                if ($card.length) {
                                    $card.data('status', status);
                                    if (status === 2) {
                                        $card.addClass('step-done');
                                    } else {
                                        $card.removeClass('step-done');
                                    }
                                }
                            });
                            setTimeout(function() {
                                step2Built = false;
                                syncStepCardsWithStatus();
                                resolve(true);
                            }, 200);
                        } else {
                            resolve(false);
                        }
                    },
                    error: function() {
                        reject(error);
                    }
                });
            });
        }

        /**
         * Edit Event - Load data ke wizard untuk diedit
         */
        $('#eventTable').on('click', '.btn-edit', function() {
            var id = $(this).data('id');

            Swal.fire({
                title: 'Loading...',
                text: 'Mengambil data event...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            // Reset checkbox
            PROD_STEPS.forEach(function(step) {
                $('#step_' + step.key).prop('checked', false);
            });

            $.ajax({
                url: 'EventController.php',
                type: 'GET',
                data: {
                    action: 'getDetail',
                    id: id
                },
                success: function(response) {
                    if (response.status === 'success') {
                        var d = response.data;

                        // Isi form
                        $('#eventId').val(d.id);
                        $('#formAction').val('update');
                        $('#segment').val(d.segment || '');
                        $('#customer').val(d.customer || '');
                        $('#model').val(d.model || '');
                        $('#part_number').val(d.part_number || '');
                        $('#event_name').val(d.event_name || '');
                        $('#qty_prod').val(d.qty_prod || 0);
                        $('#kode_event').val(d.kode_event || '');
                        $('#etd').val(d.etd || '');
                        $('#eta').val(d.eta || '');
                        $('#status_event').val(d.status_event || '');
                        $('#status_delivery').val(d.status_delivery || '');
                        $('#notes').val(d.notes || '');

                        // Set radio button status_event
                        if (d.status_event) {
                            var radioValue = d.status_event.toUpperCase();
                            $('input[name="status_event"]').each(function() {
                                if ($(this).val() === radioValue) {
                                    $(this).prop('checked', true);
                                }
                            });
                        }

                        // Load steps
                        if (d.kode_event) {
                            loadStepsForEdit(d.kode_event).then(function() {
                                Swal.close();
                                step2Built = false;
                                showStep(1);
                                $('#eventModal').modal('show');
                                $('#modalTitle').text('Edit Event — ' + d.kode_event);
                            }).catch(function() {
                                Swal.close();
                                step2Built = false;
                                showStep(1);
                                $('#eventModal').modal('show');
                                $('#modalTitle').text('Edit Event — ' + d.kode_event);
                            });
                        } else {
                            Swal.close();
                            step2Built = false;
                            showStep(1);
                            $('#eventModal').modal('show');
                            $('#modalTitle').text('Edit Event');
                        }
                    } else {
                        Swal.close();
                        Swal.fire('Error!', response.message || 'Gagal mengambil data event', 'error');
                    }
                },
                error: function() {
                    Swal.close();
                    Swal.fire('Error!', 'Gagal mengambil data event', 'error');
                }
            });
        });

        /**
         * Delete Event - Konfirmasi dan hapus
         */
        $('#eventTable').on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then(function(result) {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Processing...',
                        didOpen: () => Swal.showLoading()
                    });
                    $.ajax({
                        url: 'EventController.php',
                        type: 'POST',
                        data: {
                            action: 'delete',
                            id: id
                        },
                        success: function(response) {
                            Swal.close();
                            if (response.status === 'success') {
                                Swal.fire('Terhapus!', response.message, 'success');
                                dataTable.ajax.reload(null, false);
                            } else {
                                Swal.fire('Error!', response.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.close();
                            Swal.fire('Error!', 'Gagal menghapus data', 'error');
                        }
                    });
                }
            });
        });

        /* ============================================================
           14. IMPORT FUNCTIONALITY
           ============================================================ */

        /**
         * Buka modal import
         */
        $('#btnImport').click(function() {
            $('#importForm')[0].reset();
            $('#importOverwriteHidden').val('0');
            $('#importSkipErrorsHidden').val('0');
            $('#importOverwrite').prop('checked', false);
            $('#importSkipErrors').prop('checked', false);
            $('#importProgress').hide();
            $('#importProgressBar').css('width', '0%');
            $('#importProgressText').text('0%');
            $('#importStatus').text('Mempersiapkan...');
            $('#btnImportSubmit').prop('disabled', false).show();
            $('#importModal').modal('show');
        });

        /**
         * Download template import
         */
        $('#btnDownloadTemplateModal').click(function() {
            Swal.fire({
                title: 'Download Template',
                text: 'Template akan diunduh dalam format Excel (.xlsx)',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2d7a3a',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Download',
                cancelButtonText: 'Batal'
            }).then(function(result) {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Mengunduh...',
                        text: 'Template sedang diproses',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                    window.location.href = 'download_template.php';
                    setTimeout(function() {
                        Swal.close();
                        Swal.fire({
                            icon: 'success',
                            title: 'Download Dimulai',
                            text: 'File template sedang diunduh...',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }, 1000);
                }
            });
        });

        // Toggle hidden fields untuk overwrite dan skip_errors
        $('#importOverwrite').on('change', function() {
            $('#importOverwriteHidden').val($(this).is(':checked') ? '1' : '0');
        });

        $('#importSkipErrors').on('change', function() {
            $('#importSkipErrorsHidden').val($(this).is(':checked') ? '1' : '0');
        });

        /**
         * Submit import - Validasi file dan kirim ke server
         */
        $('#btnImportSubmit').click(function() {
            var fileInput = $('#importFile')[0];
            var file = fileInput.files[0];

            if (!file) {
                Swal.fire('Error!', 'Silakan pilih file terlebih dahulu', 'error');
                return;
            }

            // Validasi ekstensi file
            var validExtensions = ['xlsx', 'xls', 'csv'];
            var ext = file.name.split('.').pop().toLowerCase();
            if (!validExtensions.includes(ext)) {
                Swal.fire('Error!', 'Format file tidak didukung. Gunakan .xlsx, .xls, atau .csv', 'error');
                return;
            }

            // Validasi ukuran file (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                Swal.fire('Error!', 'Ukuran file maksimal 5MB', 'error');
                return;
            }

            // Konfirmasi import
            Swal.fire({
                title: 'Konfirmasi Import',
                text: 'Apakah Anda yakin ingin mengimport data dari file ' + file.name + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6256d4',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Import!',
                cancelButtonText: 'Batal'
            }).then(function(result) {
                if (result.isConfirmed) {
                    doImport();
                }
            });
        });

        /**
         * Proses import file ke server
         * Menampilkan progress upload dan hasil
         */
        function doImport() {
            var formData = new FormData();
            var file = $('#importFile')[0].files[0];
            formData.append('file_excel', file);
            formData.append('overwrite', $('#importOverwrite').is(':checked') ? '1' : '0');
            formData.append('skip_errors', $('#importSkipErrors').is(':checked') ? '1' : '0');

            // Tampilkan progress
            $('#importProgress').show();
            $('#btnImportSubmit').prop('disabled', true);
            $('#importStatus').text('Mengupload file...');
            $('#importProgressBar').css('width', '0%');
            $('#importProgressText').text('0%');

            $.ajax({
                url: 'import_events.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener('progress', function(e) {
                        if (e.lengthComputable) {
                            var percent = Math.round((e.loaded / e.total) * 100);
                            $('#importProgressBar').css('width', percent + '%');
                            $('#importProgressText').text(percent + '%');
                            if (percent < 100) {
                                $('#importStatus').text('Upload file... ' + percent + '%');
                            }
                        }
                    });
                    return xhr;
                },
                success: function(response) {
                    $('#importProgressBar').css('width', '100%');
                    $('#importProgressText').text('100%');

                    if (response.success) {
                        $('#importStatus').text('Import selesai!');
                        var message = response.message || 'Data berhasil diimport';

                        // Detail hasil import
                        if (response.detail) {
                            message += '\n\nDetail:\n';
                            message += '• Total: ' + response.detail.total + ' baris\n';
                            message += '• Insert baru: ' + (response.detail.inserted || 0) + '\n';
                            message += '• Update: ' + (response.detail.updated || 0);
                            if (response.detail.reopened > 0) {
                                message += '\n• Reopen: ' + response.detail.reopened;
                            }
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Import Berhasil!',
                            text: message,
                            confirmButtonColor: '#6256d4'
                        }).then(function() {
                            $('#importModal').modal('hide');
                            dataTable.ajax.reload(null, false);
                            $('#importForm')[0].reset();
                            $('#importOverwriteHidden').val('0');
                            $('#importSkipErrorsHidden').val('0');
                            $('#importProgress').hide();
                            $('#btnImportSubmit').prop('disabled', false);
                        });
                    } else {
                        $('#importStatus').text('Import gagal');
                        Swal.fire({
                            icon: 'error',
                            title: 'Import Gagal',
                            text: response.message || 'Terjadi kesalahan saat import data',
                            confirmButtonColor: '#6256d4'
                        });
                        $('#btnImportSubmit').prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    $('#importStatus').text('Terjadi kesalahan');
                    var msg = 'Terjadi kesalahan saat import data';
                    try {
                        var resp = JSON.parse(xhr.responseText);
                        if (resp.message) msg = resp.message;
                    } catch (e) {
                        if (xhr.responseText) {
                            msg = xhr.responseText.substring(0, 200);
                        }
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: msg,
                        confirmButtonColor: '#6256d4'
                    });
                    $('#btnImportSubmit').prop('disabled', false);
                }
            });
        }

        /* ============================================================
           15. MODAL CLOSE HANDLER
           ============================================================ */

        /**
         * Reset wizard saat modal event ditutup
         */
        $('#eventModal').on('hidden.bs.modal', function() {
            resetWizard();
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
            $('#prodStepsGrid').prev('.alert-edit-mode').remove();
        });

        /* ============================================================
           16. INIT
           ============================================================ */

        // Inisialisasi Feather icons
        feather.replace();

        // Reset wizard ke step 1
        resetWizard();
    });
</script>