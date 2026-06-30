<?php include '../layouts/head.php'; ?>
<?php include '../layouts/sidebar.php'; ?>
<?php include '../layouts/header.php'; ?>

<!-- ============================================================
     CSS DASHBOARD - MENGIKUTI TEMPLATE
============================================================ -->
<style>
    /* ── Layout ── */
    .dashboard-grid {
        display: grid;
        grid-template-rows: minmax(0, 0.7fr) minmax(0, 3.2fr) minmax(0, auto);
        gap: 6px;
        flex: 1;
        min-height: 0;
        overflow: hidden;
        height: 100%;
        padding: 4px 0
    }

    .row-1 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 6px;
        min-height: 0
    }

    .row-2 {
        display: grid;
        grid-template-columns: 55fr 45fr;
        gap: 6px;
        min-height: 0;
        overflow: hidden
    }

    .col-left {
        display: grid;
        grid-template-rows: minmax(0, 1fr) minmax(0, 1fr);
        gap: 6px;
        min-height: 0;
        overflow: hidden
    }

    .inner-row {
        display: grid;
        grid-template-columns: 1fr 1.65fr;
        gap: 6px;
        min-height: 0;
        overflow: hidden
    }

    .inner-col,
    .col-right {
        display: flex;
        flex-direction: column;
        min-height: 0;
        overflow: hidden
    }

    .inner-col .card,
    .col-right .card {
        flex: 1;
        min-height: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column
    }

    .monthly-card {
        flex: 1;
        min-height: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column
    }

    .monthly-card .card-body {
        flex: 1;
        min-height: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        padding: 6px 12px 8px !important
    }

    /* ── Stat Cards ── */
    .stat-card {
        position: relative;
        overflow: hidden;
        border-radius: 8px;
        transition: all .3s;
        padding: 10px 14px 14px;
        border: 1px solid var(--border-color, #e9ecef);
        box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
    }

    .stat-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
        transform: translateY(-2px)
    }

    .stat-card--cyan {
        border-left: 4px solid #00f5ff
    }

    .stat-card--magenta {
        border-left: 4px solid #ff2d78
    }

    .stat-card--green {
        border-left: 4px solid #00ff9d
    }

    .sc-inner {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        height: 100%
    }

    .sc-header {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 4px
    }

    .sc-icon {
        font-size: 16px;
        color: var(--text-muted, #6c757d)
    }

    .sc-title {
        font-size: 9px;
        letter-spacing: 1px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--text-muted, #6c757d)
    }

    .sc-body {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 1
    }

    .sc-col {
        flex: 1;
        text-align: center
    }

    .sc-harness-lbl {
        font-size: 8px;
        font-weight: 700;
        letter-spacing: .5px;
        margin-bottom: 2px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        color: var(--text-muted, #6c757d)
    }

    .sc-num {
        font-size: 28px;
        font-weight: 800;
        line-height: 1;
        color: var(--text-muted, #6c757d)
    }

    .sc-num--accent {
        font-size: 24px !important
    }

    .sc-slash {
        font-size: 20px;
        font-weight: 100;
        line-height: 1;
        padding: 0 6px;
        flex-shrink: 0;
        color: var(--text-muted, #6c757d)
    }

    /* ── Chart ── */
    #segmentPieChart,
    #perfBarChart,
    #monthlyChart {
        height: 160px !important;
        max-height: 160px !important;
        min-height: 120px;
        width: 100%;
        overflow: hidden;
    }

    .chart-canvas-wrap {
        flex: 1;
        min-height: 120px;
        max-height: 100%;
        overflow: hidden;
        position: relative
    }

    .chart-legend {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-shrink: 0;
        padding: 4px 0 0
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 9px !important;
        color: var(--text-muted, #6c757d) !important;
        font-weight: 600;
        white-space: nowrap
    }

    .legend-dot {
        width: 10px;
        height: 3px
    }

    /* ── Performance Lead Time ── */
    .perf-lead-time {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        margin-top: 4px;
        padding: 4px 10px;
        border: 1px solid var(--border-color, #e9ecef);
        border-radius: 6px;
        flex-shrink: 0;
    }

    .plt-left {
        display: flex;
        flex-direction: column;
        gap: 1px
    }

    .plt-label {
        font-size: 7px !important;
        color: var(--text-muted, #6c757d) !important;
        letter-spacing: 1px;
        font-weight: 700;
        text-transform: uppercase
    }

    .plt-val2 {
        font-size: 16px !important;
        font-weight: 700;
        color: var(--primary, #6256d4);
        display: flex;
        align-items: baseline;
        gap: 4px;
        min-height: 24px
    }

    .plt-unit {
        font-size: 10px !important;
        color: var(--text-muted, #6c757d);
        margin-left: 2px
    }

    /* ── Alert Table ── */
    .alert-wrap {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-height: 0;
        overflow: hidden
    }

    .table-scroll {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        min-height: 0
    }

    .table-scroll::-webkit-scrollbar {
        width: 3px
    }

    .table-scroll::-webkit-scrollbar-thumb {
        background: var(--primary, #6256d4);
        border-radius: 4px
    }

    .table-scroll::-webkit-scrollbar-track {
        background: var(--bg-light, #f8f9fa)
    }

    table.alert-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed
    }

    table.alert-table thead th {
        font-size: 9px !important;
        letter-spacing: .5px;
        font-weight: 700;
        text-transform: uppercase;
        border-bottom: 2px solid var(--border-color, #e9ecef);
        position: sticky;
        top: 0;
        z-index: 10;
        text-align: left;
        white-space: nowrap;
        padding: 4px 6px !important;
    }

    table.alert-table tbody td {
        font-size: 10px !important;
        border-bottom: 1px solid var(--border-color, #e9ecef);
        text-align: left;
        vertical-align: middle;
        padding: 4px 6px !important;
        /* color: var(--text-dark, #ffffff) */
    }

    .proj-name {
        font-weight: 600;
        font-size: 10px !important;
        letter-spacing: .5px;
        /* color: var(--text-dark, #212529) */
    }

    .prog-track {
        flex: 1;
        height: 4px;
        background: var(--bg-light, #e9ecef);
        position: relative;
        overflow: hidden;
        border-radius: 10px
    }

    .prog-fill {
        height: 100%;
        border-radius: 10px
    }

    .prog-wrap {
        display: flex;
        align-items: center;
        gap: 4px
    }

    .prog-pct {
        font-size: 9px !important;
        font-weight: 600;
        min-width: 28px;
        text-align: right;
        color: var(--text-dark, #212529)
    }

    .status-chip {
        font-size: 8px !important;
        letter-spacing: .5px;
        padding: 1px 8px;
        display: inline-block;
        font-weight: 600;
        white-space: nowrap;
        border-radius: 10px;
        cursor: pointer;
        transition: all .3s
    }

    .chip-overdue {
        background: rgba(255, 45, 120, .15);
        color: #ff2d78
    }

    .chip-urgent {
        background: rgba(255, 119, 0, .15);
        color: #ff7700
    }

    .chip-onschedule {
        background: rgba(0, 245, 255, .12);
        color: #00b8c4
    }

    /* ── Alert Footer ── */
    .alert-footer {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        padding: 4px 10px;
        gap: 4px;
        border-top: 1px solid var(--border-color, #e9ecef);
        flex-shrink: 0;
    }

    .alert-counts {
        display: flex;
        flex-wrap: nowrap;
        gap: 8px;
        align-items: center
    }

    .alert-count-item {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 9px !important;
        color: var(--text-muted, #6c757d) !important;
        font-weight: 600;
        white-space: nowrap
    }

    .alert-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%
    }

    .cyber-badge {
        font-size: 9px !important;
        letter-spacing: .5px;
        padding: 1px 10px;
        font-weight: 700;
        border: 1px solid currentColor;
        border-radius: 10px
    }

    .cyber-badge.cyan {
        color: var(--primary, #6256d4);
        background: rgba(98, 86, 212, .08)
    }

    /* ── Warn Button ── */
    .warn-btn {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 1px solid var(--border-color, #e9ecef);
        background: transparent;
        color: var(--text-muted, #6c757d);
        font-size: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all .25s;
        outline: none;
        flex-shrink: 0
    }

    .warn-btn:hover {
        transform: scale(1.1);
        border-color: var(--primary, #6256d4)
    }

    .warn-btn.active-red {
        background: rgba(255, 45, 120, .15);
        border-color: #ff2d78;
        color: #ff2d78
    }

    .warn-btn.active-orange {
        background: rgba(255, 119, 0, .15);
        border-color: #ff7700;
        color: #ff7700
    }

    .warn-btn.silenced {
        opacity: .4;
        border-color: var(--border-color, #e9ecef)
    }

    /* ── Blink Animation ── */
    @keyframes rowBlink {

        0%,
        100% {
            background: rgba(255, 45, 120, 0.05);
        }

        50% {
            background: rgba(255, 45, 120, 0.25);
        }
    }

    @keyframes rowBlinkOrange {

        0%,
        100% {
            background: rgba(255, 119, 0, 0.05);
        }

        50% {
            background: rgba(255, 119, 0, 0.25);
        }
    }

    @keyframes rowBlinkBlue {

        0%,
        100% {
            background: rgba(0, 245, 255, 0.05);
        }

        50% {
            background: rgba(0, 245, 255, 0.25);
        }
    }

    /* STATUS BLINK - AKTIF */
    table.alert-table tbody tr.blink-alert-red {
        animation: rowBlink 1.5s ease-in-out infinite !important;
        border-left: 3px solid #ff2d78 !important;
    }

    table.alert-table tbody tr.blink-alert-orange {
        animation: rowBlinkOrange 1.5s ease-in-out infinite !important;
        border-left: 3px solid #ff7700 !important;
    }

    table.alert-table tbody tr.blink-onschedule {
        animation: rowBlinkBlue 1.5s ease-in-out infinite !important;
        border-left: 3px solid #00f5ff !important;
    }

    /* STATUS BLINK - MATI (SILENCED) */
    table.alert-table tbody tr.blink-muted {
        animation: none !important;
        background: transparent !important;
        border-left: 3px solid transparent !important;
        opacity: 0.7;
    }

    table.alert-table tbody tr.blink-muted td {
        opacity: 0.7;
    }

    /* TOMBOL WARN */
    .warn-btn {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 1px solid var(--border-color, #e9ecef);
        background: transparent;
        color: var(--text-muted, #6c757d);
        font-size: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all .3s;
        outline: none;
        flex-shrink: 0;
        position: relative;
    }

    .warn-btn:hover {
        transform: scale(1.15);
        border-color: var(--primary, #6256d4);
    }

    /* TOMBOL AKTIF - DELAY (MERAH) */
    .warn-btn.active-red {
        background: rgba(255, 45, 120, 0.2);
        border-color: #ff2d78;
        color: #ff2d78;
        box-shadow: 0 0 10px rgba(255, 45, 120, 0.2);
    }

    /* TOMBOL AKTIF - WARNING (ORANGE) */
    .warn-btn.active-orange {
        background: rgba(255, 119, 0, 0.2);
        border-color: #ff7700;
        color: #ff7700;
        box-shadow: 0 0 10px rgba(255, 119, 0, 0.2);
    }

    /* TOMBOL AKTIF - ON SCHEDULE (BIRU) */
    .warn-btn.active-blue {
        background: rgba(0, 245, 255, 0.2);
        border-color: #00f5ff;
        color: #00f5ff;
        box-shadow: 0 0 10px rgba(0, 245, 255, 0.2);
    }

    /* TOMBOL SILENCED (MATI) */
    .warn-btn.silenced {
        opacity: 0.4;
        border-color: var(--border-color, #e9ecef);
        background: transparent;
        box-shadow: none;
    }

    /* ── Live Dot ── */
    .live-dot {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 9px;
        color: #28a745;
        font-weight: 700;
        letter-spacing: .5px
    }

    .live-dot::before {
        content: '';
        width: 5px;
        height: 5px;
        background: #28a745;
        border-radius: 50%;
        animation: livePulse 1.8s ease infinite
    }

    @keyframes livePulse {
        0% {
            box-shadow: 0 0 0 0 rgba(40, 167, 69, .5)
        }

        60% {
            box-shadow: 0 0 0 6px rgba(40, 167, 69, 0)
        }

        100% {
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0)
        }
    }

    /* ── Footer ── */
    .dash-footer {
        flex: 0 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 4px 12px;
        border: 1px solid var(--border-color, #e9ecef);
        border-radius: 6px;
        font-size: 9px !important;
        color: var(--text-muted, #6c757d) !important;
        font-weight: 600;
    }

    /* ── Card Title ── */
    .card-title {
        font-weight: 700;
        color: var(--text-dark, #212529);
        font-size: 11px;
        letter-spacing: 0.3px;
    }

    /* ── Responsive ── */
    @media(max-width:1200px) {
        .row-2 {
            grid-template-columns: 1fr
        }

        .inner-row {
            grid-template-columns: 1fr 1fr
        }
    }

    @media(max-width:768px) {
        .row-1 {
            grid-template-columns: 1fr
        }

        .inner-row {
            grid-template-columns: 1fr
        }

        .sc-num {
            font-size: 22px
        }

        .sc-num--accent {
            font-size: 18px !important
        }

        .sc-slash {
            font-size: 16px
        }
    }

    /* Icon Bell */
    .warn-btn .fa-bell {
        color: inherit;
    }

    .warn-btn .fa-bell-slash {
        color: inherit;
    }

    /* Tooltip untuk tombol */
    .warn-btn::after {
        position: absolute;
        background: rgba(0, 0, 0, 0.85);
        color: #fff;
        padding: 3px 10px;
        border-radius: 4px;
        font-size: 8px;
        font-weight: 600;
        white-space: nowrap;
        bottom: calc(100% + 5px);
        left: 50%;
        transform: translateX(-50%);
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
        z-index: 100;
        content: attr(title);
    }

    .warn-btn:hover::after {
        opacity: 1;
    }
</style>

<!--! ================================================================ !-->
<!--! [Start] Main Content !-->
<!--! ================================================================ !-->
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Dashboard Production</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-sm btn-outline-primary" id="btnRefreshDashboard">
                            <i class="feather-refresh-cw me-1"></i> Refresh
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ page-header ] end -->

        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="dashboard-grid">

                <!-- ── ROW 1: STAT CARDS ──────────────────────────────────────────── -->
                <div class="row-1">
                    <div class="stat-card stat-card--cyan">
                        <div class="sc-inner">
                            <div class="sc-header"><i class="fas fa-folder-open sc-icon"></i><span class="sc-title">TOTAL PROJECT</span></div>
                            <div class="sc-body">
                                <div class="sc-col">
                                    <div class="sc-harness-lbl"><i class="fas fa-folder-open"></i> QTY PROJECT</div>
                                    <div class="sc-num sc-num--accent" id="totalProject">—</div>
                                </div>
                                <div class="sc-slash">/</div>
                                <div class="sc-col">
                                    <div class="sc-harness-lbl"><i class="fas fa-microchip"></i> QTY HARNESS</div>
                                    <div class="sc-num sc-num--accent" id="harnessTotal">—</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card stat-card--magenta">
                        <div class="sc-inner">
                            <div class="sc-header"><i class="fas fa-spinner sc-icon"></i><span class="sc-title">OPEN PROJECT</span></div>
                            <div class="sc-body">
                                <div class="sc-col">
                                    <div class="sc-harness-lbl"><i class="fas fa-spinner"></i> QTY PROJECT</div>
                                    <div class="sc-num sc-num--accent" id="inProgressTotal">—</div>
                                </div>
                                <div class="sc-slash">/</div>
                                <div class="sc-col">
                                    <div class="sc-harness-lbl"><i class="fas fa-microchip"></i> QTY HARNESS</div>
                                    <div class="sc-num sc-num--accent" id="harnessOpen">—</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card stat-card--green">
                        <div class="sc-inner">
                            <div class="sc-header"><i class="fas fa-check-circle sc-icon"></i><span class="sc-title">CLOSED PROJECT</span></div>
                            <div class="sc-body">
                                <div class="sc-col">
                                    <div class="sc-harness-lbl"><i class="fas fa-check-circle"></i> QTY PROJECT</div>
                                    <div class="sc-num sc-num--accent" id="closedTotal">—</div>
                                </div>
                                <div class="sc-slash">/</div>
                                <div class="sc-col">
                                    <div class="sc-harness-lbl"><i class="fas fa-microchip"></i> QTY HARNESS</div>
                                    <div class="sc-num sc-num--accent" id="harnessClosed">—</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── ROW 2 ──────────────────────────────────────────────────────── -->
                <div class="row-2">
                    <div class="col-left">
                        <div class="inner-row">
                            <!-- SEGMENT PIE -->
                            <div class="inner-col">
                                <div class="card">
                                    <div class="card-header"><span class="card-title"><i class="fas fa-car me-2"></i>SEGMENT</span></div>
                                    <div class="card-body" style="display:flex;flex-direction:column;padding:6px 10px;flex:1;min-height:0;overflow:hidden;">
                                        <div id="segmentPieChart" style="width:100%;flex:1;min-height:0;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- PERFORMANCE BAR -->
                            <div class="inner-col">
                                <div class="card">
                                    <div class="card-header"><span class="card-title"><i class="fas fa-chart-line me-2"></i>PERFORMANCE</span></div>
                                    <div class="card-body" style="display:flex;flex-direction:column;padding:6px 10px 8px;flex:1;min-height:0;overflow:hidden;">
                                        <div id="perfBarChart" style="width:100%;flex:1;min-height:0;"></div>
                                        <div class="perf-lead-time">
                                            <div class="plt-left">
                                                <span class="plt-label">AVG DAYS IN PROGRESS</span>
                                                <span class="plt-val2" id="avgCompletion">— <span class="plt-unit">day</span></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- MONTHLY CHART -->
                        <div class="card monthly-card">
                            <div class="card-header">
                                <span class="card-title"><i class="fas fa-calendar-alt me-2"></i>MONTHLY PROGRESS</span>
                                <div style="display:flex;align-items:center;gap:6px;font-size:9px;font-weight:600;color:var(--text-muted, #6c757d);">
                                    OPEN <span id="totalOpenMonth" style="color:#ff2d78;font-weight:700;">0</span>
                                    <span style="color:var(--border-color, #e9ecef);">|</span>
                                    CLOSED <span id="totalClosedMonth" style="color:#28a745;font-weight:700;">0</span>
                                    <span style="color:var(--border-color, #e9ecef);">|</span>
                                    RATE <span id="completionRate" style="color:#ffc107;font-weight:700;">0%</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="chart-canvas-wrap">
                                    <div id="monthlyChart" style="width:100%;height:100%;"></div>
                                </div>
                                <div class="chart-legend">
                                    <div class="legend-item">
                                        <div class="legend-dot" style="background:#ff2d78;"></div>OPEN
                                    </div>
                                    <div class="legend-item">
                                        <div class="legend-dot" style="background:#28a745;"></div>CLOSED
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TRIAL PROGRESS TABLE -->
                    <div class="col-right">
                        <div class="card">
                            <div class="card-header">
                                <span class="card-title"><i class="fas fa-exclamation-triangle me-2"></i>TRIAL PROGRESS</span>
                                <span class="live-dot">LIVE</span>
                            </div>
                            <div class="card-body" style="padding:0;display:flex;flex-direction:column;flex:1;min-height:0;overflow:hidden;">
                                <div class="alert-wrap">
                                    <div class="table-scroll">
                                        <table class="alert-table">
                                            <thead>
                                                <tr>
                                                    <th style="width:24%">PROJECT</th>
                                                    <th style="width:12%">DUE DATE</th>
                                                    <th style="width:12%">DEADLINE</th>
                                                    <th style="width:24%">PROGRESS</th>
                                                    <th style="width:16%">STATUS</th>
                                                    <th style="width:12%;text-align:center;"><i class="fas fa-exclamation-triangle"></i></th>
                                                </tr>
                                            </thead>
                                            <tbody id="alertTableBody">
                                                <tr>
                                                    <td colspan="6" style="text-align:center;padding:20px;color:var(--text-muted, #6c757d);">LOADING...</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="alert-footer">
                                        <div class="alert-counts">
                                            <div class="alert-count-item">
                                                <div class="alert-dot"></div>DELAY: <span id="criticalCount" style="color:#ff2d78;font-weight:700;">0</span>
                                            </div>
                                            <div class="alert-count-item">
                                                <div class="alert-dot"></div>WARNING: <span id="urgentCount" style="color:#ff7700;font-weight:700;">0</span>
                                            </div>
                                            <div class="alert-count-item">
                                                <div class="alert-dot"></div>ON SCHEDULE: <span id="onScheduleBadgeCount" style="color:#00b8c4;font-weight:700;">0</span>
                                            </div>
                                        </div>
                                        <span class="cyber-badge cyan" id="totalAlerts">TOTAL: 0</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── FOOTER ─────────────────────────────────────────────────────── -->
                <div class="dash-footer">
                    <span>◈ PT INDOPRIMA GEMILANG — TRIAL ENGINEERING</span>
                    <span id="dashClock"></span>
                </div>

            </div>
        </div>
        <!-- [ Main Content ] end -->
    </div>
</main>
<!--! ================================================================ !-->
<!--! [End] Main Content !-->
<!--! ================================================================ !-->

<?php include '../layouts/footer.php'; ?>

<!-- ============================================================
     JAVASCRIPT DASHBOARD (MENGGUNAKAN CSS VARIABLES DARI TEMPLATE)
============================================================ -->
<script>
    const DASHBOARD = {
        API_URL: 'dashboardController.php',
        REFRESH_INTERVAL: 300000,
        charts: {
            segment: null,
            performance: null,
            monthly: null
        },
        lastData: null,
        silencedSet: new Set(),

        init() {
            this.loadSilencedSet();
            this.loadData();
            this.startClock();
            this.startAutoRefresh();
            document.getElementById('btnRefreshDashboard')?.addEventListener('click', () => this.loadData());
        },

        async loadData() {
            try {
                const res = await fetch(`${this.API_URL}?action=get_all_dashboard`);
                const json = await res.json();
                if (!json.success) {
                    this.showError(json.error || 'Gagal memuat data');
                    return;
                }
                this.lastData = this.processData(json);
                this.renderAll();
            } catch (e) {
                console.error(e);
                this.showError('Koneksi ke server gagal');
            }
        },

        processData(json) {
            const c = json.cards || {},
                tp = this.safeNum(c.total_project),
                to = this.safeNum(c.inprogress_total),
                th = this.safeNum(c.total_harner);
            if (c.harness_open === undefined || isNaN(c.harness_open)) c.harness_open = tp > 0 ? Math.round(th * to / tp) : 0;
            if (c.harness_closed === undefined || isNaN(c.harness_closed)) c.harness_closed = th - this.safeNum(c.harness_open);
            return {
                cards: c,
                segment_chart: json.segment_chart || {
                    labels: [],
                    values: []
                },
                monthly_chart: json.monthly_chart || {
                    months: [],
                    open_data: [],
                    closed_data: []
                },
                alert_table: json.alert_table || [],
                performance: json.performance || {}
            };
        },

        renderAll() {
            this.renderCards(this.lastData.cards);
            this.renderSegmentChart(this.lastData.segment_chart);
            this.renderMonthlyChart(this.lastData.monthly_chart);
            this.renderPerformanceChart(this.lastData.performance);
            this.renderAlertTable(this.lastData.alert_table);
        },

        renderCards(d) {
            const s = (id, v) => {
                const el = document.getElementById(id);
                if (el) el.textContent = v.toLocaleString('id-ID');
            };
            const tp = this.safeNum(d.total_project),
                ip = this.safeNum(d.inprogress_total),
                th = this.safeNum(d.total_harner),
                ct = this.safeNum(d.closed_total, tp - ip);
            let ho = this.safeNum(d.harness_open, -1),
                hc = this.safeNum(d.harness_closed, -1);
            if (ho < 0) ho = tp > 0 ? Math.round(th * ip / tp) : 0;
            if (hc < 0) hc = th - ho;
            s('totalProject', tp);
            s('harnessTotal', th);
            s('inProgressTotal', ip);
            s('harnessOpen', Math.max(0, ho));
            s('closedTotal', Math.max(0, ct));
            s('harnessClosed', Math.max(0, hc));
        },

        resetChartContainer(el) {
            if (!el) return;
            // Bersihkan semua child element
            el.innerHTML = '';
            // Reset style
            el.style.cssText = '';
            el.style.width = '100%';
            el.style.height = '100%';
            el.style.minHeight = '120px';
            el.style.display = 'block';
            el.style.position = 'relative';
        },

        getTextColor() {
            // Ambil dari CSS variable template atau fallback
            return getComputedStyle(document.documentElement).getPropertyValue('--text-muted').trim() || '#6c757d';
        },

        getBorderColor() {
            return getComputedStyle(document.documentElement).getPropertyValue('--border-color').trim() || '#e9ecef';
        },

        getTextDark() {
            return getComputedStyle(document.documentElement).getPropertyValue('--text-dark').trim() || '#212529';
        },

        renderSegmentChart(d) {
            const labels = d.labels || [],
                values = d.values || [],
                total = values.reduce((a, b) => a + this.safeNum(b), 0);
            const colors = ['#00f5ff', '#ff2d78', '#00ff9d', '#ffe600', '#ff7700', '#a855f7'];
            const opts = {
                series: values.map(v => this.safeNum(v)),
                chart: {
                    type: 'donut',
                    height: 160,
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: true
                    },
                    redrawOnParentResize: false,
                    redrawOnWindowResize: false
                },
                labels,
                colors,
                legend: {
                    position: 'bottom',
                    labels: {
                        colors: this.getTextColor()
                    },
                    fontFamily: "'Inter',sans-serif",
                    fontSize: '10px',
                    itemMargin: {
                        horizontal: 6,
                        vertical: 2
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '55%',
                            labels: {
                                show: false
                            }
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: (val, o) => {
                        const p = total > 0 ? ((o.w.globals.series[o.seriesIndex] / total) * 100).toFixed(1) : 0;
                        return o.w.globals.labels[o.seriesIndex] + '\n' + p + '%';
                    },
                    style: {
                        colors: ['#fff'],
                        fontSize: '9px',
                        fontFamily: "'Inter',sans-serif",
                        fontWeight: '600'
                    },
                    dropShadow: {
                        enabled: true,
                        top: 1,
                        left: 1,
                        blur: 2,
                        color: '#000',
                        opacity: .5
                    }
                },
                tooltip: {
                    y: {
                        formatter: val => val + ' project (' + (total > 0 ? ((val / total) * 100).toFixed(1) : 0) + '%)'
                    }
                }
            };
            const el = document.getElementById('segmentPieChart');
            if (this.charts.segment) {
                this.charts.segment.destroy();
                this.charts.segment = null;
            }
            this.resetChartContainer(el);
            this.charts.segment = new ApexCharts(el, opts);
            this.charts.segment.render();
        },

        renderMonthlyChart(d) {
            const m = d.months || [],
                od = (d.open_data || []).map(v => this.safeNum(v)),
                cd = (d.closed_data || []).map(v => this.safeNum(v));
            const to = od.reduce((a, b) => a + b, 0),
                tc = cd.reduce((a, b) => a + b, 0);
            document.getElementById('totalOpenMonth').textContent = to;
            document.getElementById('totalClosedMonth').textContent = tc;
            document.getElementById('completionRate').textContent = (to > 0 ? ((tc / to) * 100).toFixed(1) : 0) + '%';

            const opts = {
                series: [{
                        name: 'CLOSED', // CLOSED dulu (bawah)
                        data: cd.map(v => v === 0 ? null : v)
                    },
                    {
                        name: 'OPEN', // OPEN kedua (atas)
                        data: od.map(v => v === 0 ? null : v)
                    }
                ],
                chart: {
                    type: 'bar',
                    height: 160,
                    toolbar: {
                        show: false
                    },
                    stacked: true,
                    stackType: 'normal', // 'normal' untuk stacked biasa
                    animations: {
                        enabled: true
                    },
                    redrawOnParentResize: false,
                    redrawOnWindowResize: false
                },
                colors: ['#28a745', '#ff2d78'], // CLOSED=hijau (bawah), OPEN=merah (atas)
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '38%',
                        borderRadius: 3,
                        borderRadiusApplication: 'end',
                        borderRadiusWhenStacked: 'all'
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: v => v || '',
                    style: {
                        colors: ['#fff'],
                        fontSize: '10px',
                        fontFamily: "'Inter',sans-serif",
                        fontWeight: '700'
                    },
                    offsetY: -2,
                    position: 'center' // Biar di tengah-tengah stack
                },
                xaxis: {
                    categories: m,
                    labels: {
                        colors: this.getTextColor(),
                        fontFamily: "'Inter',sans-serif",
                        fontSize: '11px',
                        fontWeight: '700'
                    }
                },
                yaxis: {
                    labels: {
                        colors: this.getTextColor(),
                        fontFamily: "'Inter',sans-serif",
                        fontSize: '9px'
                    },
                    min: 0,
                    forceNiceScale: true
                },
                grid: {
                    borderColor: this.getBorderColor(),
                    strokeDashArray: 3
                },
                tooltip: {
                    y: {
                        formatter: v => v + ' project'
                    }
                },
                legend: {
                    show: false // Legend sudah ada di luar chart
                }
            };

            const el = document.getElementById('monthlyChart');
            if (this.charts.monthly) {
                this.charts.monthly.destroy();
                this.charts.monthly = null;
            }
            this.resetChartContainer(el);
            this.charts.monthly = new ApexCharts(el, opts);
            this.charts.monthly.render();
        },

        renderPerformanceChart(p) {
            console.log('Performance Data:', p);

            // Ambil nilai dengan aman
            const delay = this.safeNum(p.delay, 0);
            const faster = this.safeNum(p.faster, 0);
            const onSchedule = this.safeNum(p.on_schedule, 0);
            const total = delay + faster + onSchedule || 1;

            console.log('Chart Values - DELAY:', delay, 'FASTER:', faster, 'ON SCHEDULE:', onSchedule);
            console.log('Total:', total);

            const opts = {
                series: [{
                    name: 'Projects',
                    data: [delay, faster, onSchedule]
                }],
                chart: {
                    type: 'bar',
                    height: 160,
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: true,
                        speed: 500,
                        animateGradually: {
                            enabled: true,
                            delay: 100
                        }
                    },
                    background: 'transparent'
                },
                // Warna sesuai permintaan: DELAY=merah, FASTER=hijau, ON SCHEDULE=biru
                colors: ['#ff2d78', '#28a745', '#00f5ff'],
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '45%',
                        borderRadius: 4,
                        borderRadiusApplication: 'end',
                        distributed: true // ← TAMBAHKAN INI
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: (val) => {
                        const pct = total > 0 ? ((val / total) * 100).toFixed(0) : 0;
                        return val > 0 ? pct + '%' : '';
                    },
                    style: {
                        colors: ['#fff'],
                        fontSize: '10px',
                        fontFamily: "'Inter', sans-serif",
                        fontWeight: '700'
                    },
                    offsetY: -4,
                    dropShadow: {
                        enabled: true,
                        top: 1,
                        left: 1,
                        blur: 2,
                        color: 'rgba(0,0,0,0.3)'
                    }
                },
                xaxis: {
                    categories: ['DELAY', 'FASTER', 'ON SCHEDULE'],
                    labels: {
                        style: {
                            colors: ['#ff2d78', '#28a745', '#00f5ff'],
                            fontSize: '11px',
                            fontFamily: "'Inter', sans-serif",
                            fontWeight: '700'
                        }
                    },
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: this.getTextColor(),
                            fontSize: '9px',
                            fontFamily: "'Inter', sans-serif"
                        }
                    },
                    min: 0,
                    max: Math.max(delay, faster, onSchedule) * 1.2 || 10,
                    forceNiceScale: true
                },
                grid: {
                    borderColor: this.getBorderColor(),
                    strokeDashArray: 3,
                    position: 'back',
                    xaxis: {
                        lines: {
                            show: false
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: (val) => {
                            const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                            return val + ' project (' + pct + '%)';
                        }
                    },
                    style: {
                        fontSize: '12px',
                        fontFamily: "'Inter', sans-serif"
                    }
                },
                legend: {
                    show: false
                },
                states: {
                    hover: {
                        filter: {
                            type: 'darken',
                            value: 0.1
                        }
                    }
                }
            };

            const el = document.getElementById('perfBarChart');
            if (!el) {
                console.error('Element #perfBarChart not found');
                return;
            }

            // Destroy existing chart
            if (this.charts.performance) {
                try {
                    this.charts.performance.destroy();
                } catch (e) {
                    console.warn('Error destroying chart:', e);
                }
                this.charts.performance = null;
            }

            // Reset container
            this.resetChartContainer(el);

            // Render new chart
            try {
                this.charts.performance = new ApexCharts(el, opts);
                this.charts.performance.render();
                console.log('Performance chart rendered successfully with colors: DELAY=red, FASTER=green, ON SCHEDULE=blue');
            } catch (err) {
                console.error('Error rendering performance chart:', err);
                el.innerHTML = '<div style="padding:20px;text-align:center;color:#ff2d78;">Error loading chart</div>';
            }

            // Update average completion
            const avg = this.safeNum(p.avg_completion, 0);
            const avgEl = document.getElementById('avgCompletion');
            if (avgEl) {
                if (avg > 0) {
                    avgEl.innerHTML = `${avg} <span class="plt-unit">day</span>`;
                } else {
                    avgEl.innerHTML = `<span style="font-size:14px;color:${this.getTextColor()};">—</span><span class="plt-unit">NO DATA</span>`;
                }
            }
        },

        renderAlertTable(d) {
            const tbody = document.getElementById('alertTableBody');
            tbody.innerHTML = '';
            let cc = 0,
                uc = 0,
                oc = 0;
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            if (!d || !d.length) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:20px;color:${this.getTextColor()};">TIDAK ADA DATA</td></tr>`;
                ['criticalCount', 'urgentCount', 'onScheduleBadgeCount'].forEach(id => document.getElementById(id).textContent = '0');
                document.getElementById('totalAlerts').textContent = 'TOTAL: 0';
                return;
            }

            d.forEach(it => {
                let dl = null;
                if (it.deadline) {
                    const e = new Date(it.deadline);
                    e.setHours(0, 0, 0, 0);
                    dl = Math.ceil((e - today) / 86400000);
                }
                if (dl !== null && dl < 0) cc++;
                else if (dl !== null && dl <= 1) uc++;
                else oc++;
            });

            const filtered = d.filter(it => {
                if (!it.deadline) return false;
                const e = new Date(it.deadline);
                e.setHours(0, 0, 0, 0);
                return Math.ceil((e - today) / 86400000) <= 30;
            });

            filtered.sort((a, b) => {
                const A = a.deadline ? Math.ceil((new Date(a.deadline) - today) / 86400000) : 9999;
                const B = b.deadline ? Math.ceil((new Date(b.deadline) - today) / 86400000) : 9999;
                return A - B;
            });

            const top10 = filtered.slice(0, 10);

            if (!top10.length) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:20px;color:${this.getTextColor()};">TIDAK ADA PROJECT MENDEKATI DEADLINE (H-30)</td></tr>`;
                document.getElementById('criticalCount').textContent = cc;
                document.getElementById('urgentCount').textContent = uc;
                document.getElementById('onScheduleBadgeCount').textContent = oc;
                document.getElementById('totalAlerts').textContent = 'TOTAL: ' + d.length;
                return;
            }

            const silenced = this.getSilencedSet();

            top10.forEach(it => {
                const prog = this.safeNum(it.progress);
                let dl = null;
                if (it.deadline) {
                    const e = new Date(it.deadline);
                    e.setHours(0, 0, 0, 0);
                    dl = Math.ceil((e - today) / 86400000);
                }

                // TENTUKAN STATUS
                let st, chip, bar, blinkClass, activeClass;
                if (dl !== null && dl < 0) {
                    st = 'DELAY';
                    chip = 'chip-overdue';
                    bar = '#ff2d78';
                    blinkClass = 'blink-alert-red';
                    activeClass = 'active-red';
                } else if (dl !== null && dl <= 1) {
                    st = 'WARNING';
                    chip = 'chip-urgent';
                    bar = '#ff7700';
                    blinkClass = 'blink-alert-orange';
                    activeClass = 'active-orange';
                } else {
                    st = 'ON SCHEDULE';
                    chip = 'chip-onschedule';
                    bar = '#00f5ff';
                    blinkClass = 'blink-onschedule';
                    activeClass = 'active-blue';
                }

                let hd, hc;
                if (dl === null) {
                    hd = '—';
                    hc = this.getTextColor();
                } else if (dl === 0) {
                    hd = 'H-0';
                    hc = '#ff7700';
                } else if (dl > 0) {
                    hd = 'H-' + dl;
                    hc = dl === 1 ? '#ff7700' : '#00f5ff';
                } else {
                    hd = 'H+' + Math.abs(dl);
                    hc = '#ff2d78';
                }

                const name = it.project_name || it.project_code || '—';
                const id = String(it.id || '');

                // CEK SILENCED
                const isSilenced = id && silenced.has(id);

                // TENTUKAN CLASS ROW
                let rbc = '';
                let isBlinkActive = false;

                if (st === 'DELAY' || st === 'WARNING') {
                    // DELAY dan WARNING: default nyala
                    if (!isSilenced) {
                        rbc = blinkClass;
                        isBlinkActive = true;
                    } else {
                        rbc = 'blink-muted';
                    }
                } else {
                    // ON SCHEDULE: default mati, tapi bisa dinyalakan
                    if (isSilenced) {
                        // Kalau ada di localStorage, artinya user sudah mengaktifkan blink
                        rbc = blinkClass;
                        isBlinkActive = true;
                    } else {
                        rbc = ''; // default mati
                        isBlinkActive = false;
                    }
                }

                // TENTUKAN CLASS TOMBOL
                let wbc = 'warn-btn';
                if (isBlinkActive) {
                    // Blink aktif
                    wbc += ' ' + activeClass;
                } else {
                    // Blink mati
                    wbc += ' silenced';
                }

                // BUAT ROW
                const tr = document.createElement('tr');
                if (rbc) tr.className = rbc;

                // TD1: Project Name
                const td1 = document.createElement('td');
                const span = document.createElement('span');
                span.className = 'proj-name';
                span.textContent = name;
                td1.appendChild(span);
                tr.appendChild(td1);

                // TD2: Due Date
                const td2 = document.createElement('td');
                td2.style.cssText = 'color:' + bar + ';font-size:10px;font-weight:600;';
                td2.textContent = this.formatDueDate(it.deadline);
                tr.appendChild(td2);

                // TD3: Deadline
                const td3 = document.createElement('td');
                td3.style.cssText = 'color:' + hc + ';font-size:14px;font-weight:700;text-align:center;';
                td3.textContent = hd;
                tr.appendChild(td3);

                // TD4: Progress
                const td4 = document.createElement('td');
                const pw = document.createElement('div');
                pw.className = 'prog-wrap';
                const pt = document.createElement('div');
                pt.className = 'prog-track';
                const pf = document.createElement('div');
                pf.className = 'prog-fill';
                pf.style.cssText = 'width:' + prog + '%;background:' + bar + ';';
                pt.appendChild(pf);
                const pp = document.createElement('span');
                pp.className = 'prog-pct';
                pp.style.color = this.getTextDark();
                pp.textContent = prog + '%';
                pw.appendChild(pt);
                pw.appendChild(pp);
                td4.appendChild(pw);
                tr.appendChild(td4);

                // TD5: Status Chip
                const td5 = document.createElement('td');
                const chipEl = document.createElement('span');
                chipEl.className = 'status-chip ' + chip;
                chipEl.textContent = st;
                chipEl.dataset.id = id;
                chipEl.dataset.name = name;
                chipEl.dataset.etd = this.formatDueDateFull(it.deadline);
                chipEl.dataset.deadline = it.deadline || '';
                chipEl.dataset.progress = prog;
                chipEl.dataset.status = st;
                chipEl.dataset.notes = it.notes || '';
                chipEl.addEventListener('click', () => this.showDetail(chipEl));
                td5.appendChild(chipEl);
                tr.appendChild(td5);

                // TD6: Tombol Toggle
                const td6 = document.createElement('td');
                td6.style.textAlign = 'center';

                const btn = document.createElement('button');
                btn.className = wbc;
                btn.dataset.id = id;
                btn.dataset.status = st;
                btn.dataset.blinkActive = String(isBlinkActive);

                // Set icon dan title
                if (isBlinkActive) {
                    btn.innerHTML = '<i class="fas fa-bell"></i>';
                    btn.title = 'Matikan efek kedip';
                } else {
                    btn.innerHTML = '<i class="fas fa-bell-slash"></i>';
                    btn.title = 'Aktifkan efek kedip';
                }

                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    console.log('🖱️ Tombol diklik:', id, 'Status:', st, 'Blink Active:', isBlinkActive);
                    this.toggleBlink(btn);
                });

                td6.appendChild(btn);
                tr.appendChild(td6);
                tbody.appendChild(tr);
            });

            document.getElementById('criticalCount').textContent = cc;
            document.getElementById('urgentCount').textContent = uc;
            document.getElementById('onScheduleBadgeCount').textContent = oc;
            document.getElementById('totalAlerts').textContent = 'TOTAL: ' + d.length + (filtered.length < d.length ? ' (H-30: ' + filtered.length + ')' : '');
        },

        toggleBlink(btn) {
            console.log('🔔 Toggle Blink clicked');

            const id = btn.dataset.id;
            const status = btn.dataset.status;
            const isBlinkActive = btn.dataset.blinkActive === 'true';

            console.log('ID:', id, 'Status:', status, 'Blink Active:', isBlinkActive);

            const row = btn.closest('tr');
            if (!row) {
                console.error('Row tidak ditemukan');
                return;
            }

            // Tentukan class berdasarkan status
            let blinkClass, activeClass;
            if (status === 'DELAY') {
                blinkClass = 'blink-alert-red';
                activeClass = 'active-red';
            } else if (status === 'WARNING') {
                blinkClass = 'blink-alert-orange';
                activeClass = 'active-orange';
            } else {
                blinkClass = 'blink-onschedule';
                activeClass = 'active-blue';
            }

            if (isBlinkActive) {
                // ============================================
                // MATIKAN EFEK KEDIP
                // ============================================
                console.log('🔴 Memadamkan efek kedip');

                // Hapus class blink dari row
                row.classList.remove(blinkClass);

                // Tambahkan class muted
                row.classList.add('blink-muted');

                // Ubah tombol
                btn.classList.remove(activeClass);
                btn.classList.add('silenced');
                btn.innerHTML = '<i class="fas fa-bell-slash"></i>';
                btn.title = 'Aktifkan efek kedip';
                btn.dataset.blinkActive = 'false';

                // Simpan ke localStorage
                if (id) {
                    if (status === 'DELAY' || status === 'WARNING') {
                        // DELAY/WARNING: simpan sebagai silenced
                        localStorage.setItem('dash_silence_' + id, '1');
                    } else {
                        // ON SCHEDULE: hapus dari localStorage (karena default mati)
                        localStorage.removeItem('dash_silence_' + id);
                    }
                    console.log('💾 LocalStorage diupdate untuk ID:', id);
                }

            } else {
                // ============================================
                // AKTIFKAN EFEK KEDIP
                // ============================================
                console.log('🟢 Mengaktifkan efek kedip');

                // Hapus class muted dari row
                row.classList.remove('blink-muted');

                // Tambahkan class blink
                row.classList.add(blinkClass);

                // Ubah tombol
                btn.classList.remove('silenced');
                btn.classList.add(activeClass);
                btn.innerHTML = '<i class="fas fa-bell"></i>';
                btn.title = 'Matikan efek kedip';
                btn.dataset.blinkActive = 'true';

                // Simpan ke localStorage
                if (id) {
                    if (status === 'DELAY' || status === 'WARNING') {
                        // DELAY/WARNING: hapus silenced
                        localStorage.removeItem('dash_silence_' + id);
                    } else {
                        // ON SCHEDULE: simpan sebagai aktif
                        localStorage.setItem('dash_silence_' + id, '1');
                    }
                    console.log('💾 LocalStorage diupdate untuk ID:', id);
                }
            }

            // Log final state
            console.log('✅ Final state - row classes:', row.className);
            console.log('✅ Final state - btn classes:', btn.className);
        },

        showDetail(chip) {
            const name = chip.dataset.name || '—',
                etdFull = chip.dataset.etd || '—',
                st = chip.dataset.status || chip.textContent.trim(),
                prog = parseInt(chip.dataset.progress) || 0,
                notes = chip.dataset.notes || '',
                deadline = chip.dataset.deadline || '';
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            let dlD = '—',
                dlBox = '';
            if (deadline) {
                const dd = new Date(deadline);
                dd.setHours(0, 0, 0, 0);
                const df = Math.ceil((dd - today) / 86400000);
                if (df < 0) {
                    dlD = 'H+' + Math.abs(df) + ' (Lewat)';
                    dlBox = 'border-left:3px solid #ff2d78;';
                } else if (df === 0) {
                    dlD = 'H-0 (Hari ini)';
                    dlBox = 'border-left:3px solid #ff7700;';
                } else if (df === 1) {
                    dlD = 'H-1 (Besok)';
                    dlBox = 'border-left:3px solid #ff7700;';
                } else {
                    dlD = 'H-' + df;
                }
            }
            const safeNotes = notes.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            const textDark = this.getTextDark();
            const textMuted = this.getTextColor();
            Swal.fire({
                title: 'Detail Project',
                html: `<div style="text-align:left;padding:8px 0;"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;"><span style="font-size:18px;font-weight:700;color:${textDark};">${name}</span><span style="font-size:10px;font-weight:700;letter-spacing:1px;padding:3px 10px;border-radius:6px;text-transform:uppercase;${st==='DELAY'?'background:rgba(255,45,120,.15);color:#ff2d78;':st==='WARNING'?'background:rgba(255,119,0,.15);color:#ff7700;':'background:rgba(0,245,255,.12);color:#00b8c4;'}">${st}</span></div><div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px;"><div style="border-radius:6px;padding:8px 12px;background:var(--bg-light, #f8f9fa);border:1px solid var(--border-color, #e9ecef);"><div style="font-size:9px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:${textMuted};margin-bottom:2px;">ETD (Due Date)</div><div style="font-size:17px;font-weight:700;color:${textDark};">${etdFull}</div></div><div style="border-radius:6px;padding:8px 12px;background:var(--bg-light, #f8f9fa);border:1px solid var(--border-color, #e9ecef);${dlBox}"><div style="font-size:9px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:${textMuted};margin-bottom:2px;">Sisa Waktu</div><div style="font-size:17px;font-weight:700;color:${textDark};">${dlD}</div></div></div><div style="font-size:9px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:${textMuted};margin-bottom:4px;">Progress Trial</div><div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;"><div style="flex:1;height:7px;border-radius:50px;background:var(--bg-light, #e9ecef);overflow:hidden;"><div style="height:100%;border-radius:50px;width:${prog}%;background:${st==='DELAY'?'linear-gradient(90deg,#ff2d78,#ff5599)':st==='WARNING'?'linear-gradient(90deg,#ff7700,#ffaa44)':'linear-gradient(90deg,#00c8e0,#00f5ff)'};transition:width .5s ease;"></div></div><span style="font-size:15px;font-weight:700;min-width:36px;text-align:right;color:${textDark};">${prog}%</span></div><div style="font-size:9px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:${textMuted};margin-bottom:4px;">Catatan</div><div style="border-radius:6px;padding:8px 12px;background:var(--bg-light, #f8f9fa);border:1px solid var(--border-color, #e9ecef);margin-bottom:12px;min-height:36px;">${safeNotes?`<div style="font-size:13px;color:${textDark};line-height:1.5;">${safeNotes}</div>`:`<div style="font-size:12px;color:${textMuted};font-style:italic;">Tidak ada catatan</div>`}</div></div>`,
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'swal2-popup swal-detail',
                    confirmButton: 'btn btn-primary'
                },
                width: '450px'
            });
        },

        safeNum(v, f = 0) {
            const n = Number(v);
            return (isFinite(n) && !isNaN(n)) ? n : f;
        },

        getSilencedSet() {
            const s = new Set();
            for (let i = 0; i < localStorage.length; i++) {
                const k = localStorage.key(i);
                if (k && k.startsWith('dash_silence_')) s.add(k.replace('dash_silence_', ''));
            }
            return s;
        },

        loadSilencedSet() {
            this.silencedSet = this.getSilencedSet();
        },

        formatDueDate(s) {
            if (!s) return '—';
            const b = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            try {
                const d = new Date(s);
                if (isNaN(d)) return s;
                return d.getDate() + ' ' + b[d.getMonth()];
            } catch (e) {
                return s;
            }
        },

        formatDueDateFull(s) {
            if (!s) return '—';
            const b = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            try {
                const d = new Date(s);
                if (isNaN(d)) return s;
                return d.getDate() + ' ' + b[d.getMonth()] + ' ' + d.getFullYear();
            } catch (e) {
                return s;
            }
        },

        showError(msg) {
            const t = document.getElementById('alertTableBody');
            if (t) t.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:16px;color:#ff2d78;font-size:12px;">⚠️ ${msg}</td></tr>`;
            console.error('Dashboard Error:', msg);
        },

        startClock() {
            const el = document.getElementById('dashClock');
            if (!el) return;

            let currentTime = null;

            const fetchServerTime = async () => {
                try {
                    const res = await fetch(`${this.API_URL}?action=get_server_time&_=${Date.now()}`);
                    const data = await res.json();

                    if (data.success) {
                        // Simpan waktu server
                        currentTime = new Date(data.datetime);
                        el.textContent = data.formatted;

                        // Jika pertama kali, start interval
                        if (!this._clockInterval) {
                            this._clockInterval = setInterval(() => {
                                if (currentTime) {
                                    currentTime.setSeconds(currentTime.getSeconds() + 1);
                                    el.textContent = currentTime.toLocaleDateString('id-ID', {
                                        dateStyle: 'medium',
                                        timeStyle: 'medium'
                                    });
                                }
                            }, 1000);
                        }
                    }
                } catch (e) {
                    console.warn('Gagal ambil waktu server:', e);
                }
            };

            // Ambil pertama kali
            fetchServerTime();

            // Refresh setiap 30 detik untuk sinkronisasi
            setInterval(fetchServerTime, 30000);
        },

        startAutoRefresh() {
            setInterval(() => this.loadData(), this.REFRESH_INTERVAL);
        }
    };
    document.addEventListener('DOMContentLoaded', () => DASHBOARD.init());
</script>

<!-- Style SweetAlert2 Detail Modal -->
<style>
    .swal2-popup.swal-detail {
        border-radius: 12px !important;
        font-family: 'Inter', sans-serif !important;
        padding: 0 !important;
        overflow: hidden !important
    }

    .swal2-popup.swal-detail .swal2-title {
        font-size: 10px !important;
        font-weight: 700 !important;
        letter-spacing: 2px !important;
        text-transform: uppercase !important;
        padding: 12px 16px 10px !important;
        margin: 0 !important;
        border-bottom: 1px solid var(--border-color, #e9ecef) !important;
        background: var(--bg-light, #f8f9fa) !important;
        justify-content: flex-start !important;
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        color: var(--text-muted, #6c757d) !important
    }

    .swal2-popup.swal-detail .swal2-title::before {
        content: '';
        display: inline-block !important;
        width: 4px !important;
        height: 4px !important;
        background: var(--primary, #6256d4) !important;
        transform: rotate(45deg) !important;
        flex-shrink: 0 !important
    }

    .swal2-popup.swal-detail .swal2-html-container {
        margin: 0 !important;
        padding: 0 !important;
        font-size: 13px !important;
        text-align: left !important
    }

    .swal2-popup.swal-detail .swal2-actions {
        padding: 0 16px 14px !important;
        margin: 0 !important;
        justify-content: stretch !important
    }

    .swal2-popup.swal-detail .swal2-confirm {
        width: 100% !important;
        padding: 9px !important;
        border-radius: 6px !important;
        border: 1px solid var(--primary, #6256d4) !important;
        background: var(--primary, #6256d4) !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 1.5px !important;
        text-transform: uppercase !important;
        color: #fff !important;
        flex: 1 !important
    }

    .swal2-popup.swal-detail .swal2-confirm:hover {
        opacity: .9 !important
    }
</style>

<?php include '../layouts/footer.php'; ?>