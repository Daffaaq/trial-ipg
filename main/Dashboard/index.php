<?php include '../layouts/head.php'; ?>
<?php include '../layouts/sidebar.php'; ?>
<?php include '../layouts/header.php'; ?>

<!-- ============================================================
     CSS DASHBOARD - REDESIGN v2 (2-column bottom, Trial tall right)
============================================================ -->
<style>
    .main-content {
        padding: 4px 0;
    }

    /* ── MAIN GRID ── */
    /* 4 section bertumpuk full-width:
       1. stat cards | 2. segment + performance | 3. trial progress | 4. monthly progress */
    .dg {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* ── Section 1: stat cards row ── */
    .dg-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    /* ── Section 2: segment + performance side by side ── */
    .dg-charts-top {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    /* ── Section 3: Trial Progress, full width, fixed height ── */
    .dg-right {
        height: 400px;
    }

    /* ── Footer ── */
    .dg-footer {
        width: 100%;
    }

    /* ── Card dasar ── */
    .card {
        background: var(--bg-card, #fff);
        border: 1px solid var(--border-color, #e9ecef);
        border-radius: 10px;
        box-shadow: 0 1px 2px rgba(20, 20, 43, .04);
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px 8px;
        border-bottom: 1px solid var(--border-color, #e9ecef);
        flex-wrap: wrap;
        gap: 6px;
        flex-shrink: 0;
    }

    .card-title {
        font-weight: 700;
        color: var(--text-dark, #212529);
        font-size: 11px;
        letter-spacing: .3px;
    }

    /* ── Stat Cards ── */
    .stat-card {
        position: relative;
        overflow: hidden;
        border-radius: 10px;
        transition: all .3s;
        padding: 0;
        border: 1px solid var(--border-color, #e9ecef);
        box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
        /* background: var(--bg-card, #fff); */
    }

    .stat-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
        transform: translateY(-2px);
    }

    .stat-card--cyan {
        border-top: 3px solid #00f5ff;
    }

    .stat-card--magenta {
        border-top: 3px solid #ff2d78;
    }

    .stat-card--green {
        border-top: 3px solid #00ff9d;
    }

    .sc-inner {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        padding: 12px 16px;
    }

    .sc-header {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
    }

    .sc-icon {
        font-size: 13px;
        color: var(--text-muted, #6c757d);
    }

    .sc-title {
        font-size: 9.5px;
        letter-spacing: 1px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--text-muted, #6c757d);
    }

    .sc-body {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .sc-col {
        flex: 1;
        text-align: left;
    }

    .sc-col:last-child {
        text-align: right;
    }

    .sc-harness-lbl {
        font-size: 8.5px;
        font-weight: 700;
        letter-spacing: .5px;
        margin-bottom: 3px;
        display: flex;
        align-items: center;
        gap: 4px;
        color: var(--text-muted, #6c757d);
    }

    .sc-col:last-child .sc-harness-lbl {
        justify-content: flex-end;
    }

    .sc-num {
        font-size: 24px;
        font-weight: 800;
        line-height: 1;
    }

    .sc-slash {
        width: 1px;
        height: 32px;
        background: var(--border-color, #e9ecef);
        flex-shrink: 0;
        margin: 0 10px;
    }

    /* ── Chart cards ── */
    .chart-card .card-body {
        padding: 8px 12px 10px;
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    #segmentPieChart {
        width: 100%;
        height: 180px;
        flex-shrink: 0;
    }

    #perfBarChart {
        width: 100%;
        height: 180px;
        flex-shrink: 0;
    }

    #monthlyChart {
        width: 100%;
        height: 180px;
        flex-shrink: 0;
    }

    /* ── Monthly card full width (left bottom) ── */
    .monthly-card {
        min-height: 0;
    }

    .monthly-card .card-body {
        padding: 8px 12px 10px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    #monthlyChart {
        height: 100%;
        min-height: 140px;
        max-height: 200px;
    }

    .chart-legend {
        display: flex;
        justify-content: center;
        gap: 14px;
        flex-shrink: 0;
        padding: 4px 0 0;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 10px !important;
        color: var(--text-muted, #6c757d) !important;
        font-weight: 600;
        white-space: nowrap;
    }

    .legend-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
    }

    /* ── Performance Lead Time ── */
    .perf-lead-time {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 6px;
        padding: 6px 10px;
        border: 1px solid var(--border-color, #e9ecef);
        border-radius: 8px;
        flex-shrink: 0;
    }

    .plt-label {
        font-size: 9px !important;
        color: var(--text-muted, #6c757d) !important;
        letter-spacing: 1px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .plt-val2 {
        font-size: 16px !important;
        font-weight: 800;
        color: var(--primary, #6256d4);
        display: flex;
        align-items: baseline;
        gap: 4px;
    }

    .plt-unit {
        font-size: 10px !important;
        color: var(--text-muted, #6c757d);
        font-weight: 500;
        margin-left: 2px;
    }

    /* ── Monthly meta ── */
    .monthly-meta {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 9px;
        font-weight: 600;
        color: var(--text-muted, #6c757d);
    }

    /* ── Trial Progress (right, tall) ── */
    .trial-card {
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .trial-card .card-body {
        padding: 0;
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .alert-wrap {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-height: 0;
        height: 100%;
        /* Tambahkan ini */
    }

    .table-scroll {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        min-height: 0;
        position: relative;
        /* Tambahkan ini */
    }

    .table-scroll::-webkit-scrollbar {
        width: 4px;
    }

    .table-scroll::-webkit-scrollbar-thumb {
        background: var(--primary, #6256d4);
        border-radius: 4px;
    }

    .table-scroll::-webkit-scrollbar-track {
        background: var(--bg-light, #f8f9fa);
    }

    table.alert-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        border-spacing: 0;
    }

    table.alert-table thead th {
        font-size: 9.5px !important;
        letter-spacing: .5px;
        font-weight: 700;
        text-transform: uppercase;
        border-bottom: 2px solid var(--border-color, #e9ecef);
        position: sticky;
        top: 0;
        z-index: 10;
        text-align: left;
        white-space: nowrap;
        background: var(--bg-card, #fff);
        padding: 9px 10px !important;
    }

    table.alert-table tbody td {
        font-size: 11px !important;
        border-bottom: 1px solid var(--border-color, #e9ecef);
        text-align: left;
        vertical-align: middle;
        padding: 9px 10px !important;
    }

    .proj-name {
        font-weight: 700;
        font-size: 11px !important;
        letter-spacing: .2px;
    }

    .prog-track {
        flex: 1;
        height: 5px;
        background: var(--bg-light, #e9ecef);
        position: relative;
        overflow: hidden;
        border-radius: 10px;
    }

    .prog-fill {
        height: 100%;
        border-radius: 10px;
    }

    .prog-wrap {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .prog-pct {
        font-size: 10px !important;
        font-weight: 700;
        min-width: 28px;
        text-align: right;
        color: var(--text-dark, #212529);
    }

    .status-chip {
        font-size: 9.5px !important;
        letter-spacing: .3px;
        padding: 3px 9px;
        display: inline-block;
        font-weight: 700;
        white-space: nowrap;
        border-radius: 20px;
        cursor: pointer;
        transition: all .3s;
    }

    .chip-overdue {
        background: rgba(255, 45, 120, .12);
        color: #ff2d78;
    }

    .chip-urgent {
        background: rgba(255, 119, 0, .12);
        color: #ff7700;
    }

    .chip-onschedule {
        background: rgba(0, 184, 196, .10);
        color: #00b8c4;
    }

    /* ── Alert Footer ── */
    .alert-footer {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        padding: 8px 10px;
        gap: 6px;
        border-top: 1px solid var(--border-color, #e9ecef);
        flex-shrink: 0;
    }

    .alert-counts {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .alert-count-item {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 10px !important;
        color: var(--text-muted, #6c757d) !important;
        font-weight: 600;
        white-space: nowrap;
    }

    .alert-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
    }

    .cyber-badge {
        font-size: 10px !important;
        letter-spacing: .5px;
        padding: 3px 10px;
        font-weight: 700;
        border: 1px solid currentColor;
        border-radius: 20px;
    }

    .cyber-badge.cyan {
        color: var(--primary, #6256d4);
        background: rgba(98, 86, 212, .06);
    }

    /* ── Warn Button ── */
    .warn-btn {
        width: 26px;
        height: 26px;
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
        flex-shrink: 0;
        position: relative;
    }

    .warn-btn:hover {
        transform: scale(1.1);
        border-color: var(--primary, #6256d4);
    }

    .warn-btn.active-red {
        background: rgba(255, 45, 120, .15);
        border-color: #ff2d78;
        color: #ff2d78;
        box-shadow: 0 0 8px rgba(255, 45, 120, .2);
    }

    .warn-btn.active-orange {
        background: rgba(255, 119, 0, .15);
        border-color: #ff7700;
        color: #ff7700;
        box-shadow: 0 0 8px rgba(255, 119, 0, .2);
    }

    .warn-btn.active-blue {
        background: rgba(0, 245, 255, .15);
        border-color: #00f5ff;
        color: #00b8c4;
        box-shadow: 0 0 8px rgba(0, 245, 255, .2);
    }

    .warn-btn.silenced {
        opacity: .4;
        border-color: var(--border-color, #e9ecef);
        background: transparent;
        box-shadow: none;
    }

    .warn-btn::after {
        position: absolute;
        background: rgba(0, 0, 0, .85);
        color: #fff;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 8px;
        font-weight: 600;
        white-space: nowrap;
        bottom: calc(100% + 5px);
        left: 50%;
        transform: translateX(-50%);
        opacity: 0;
        transition: opacity .3s;
        pointer-events: none;
        z-index: 100;
        content: attr(title);
    }

    .warn-btn:hover::after {
        opacity: 1;
    }

    /* ── Blink animations ── */
    @keyframes rowBlink {

        0%,
        100% {
            background: rgba(255, 45, 120, .05)
        }

        50% {
            background: rgba(255, 45, 120, .22)
        }
    }

    @keyframes rowBlinkOrange {

        0%,
        100% {
            background: rgba(255, 119, 0, .05)
        }

        50% {
            background: rgba(255, 119, 0, .22)
        }
    }

    @keyframes rowBlinkBlue {

        0%,
        100% {
            background: rgba(0, 245, 255, .05)
        }

        50% {
            background: rgba(0, 245, 255, .22)
        }
    }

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

    table.alert-table tbody tr.blink-muted {
        animation: none !important;
        background: transparent !important;
        border-left: 3px solid transparent !important;
        opacity: .7;
    }

    table.alert-table tbody tr.blink-muted td {
        opacity: .7;
    }

    /* ── Live Dot ── */
    .live-dot {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 10px;
        color: #28a745;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .live-dot::before {
        content: '';
        width: 6px;
        height: 6px;
        background: #28a745;
        border-radius: 50%;
        animation: livePulse 1.8s ease infinite;
    }

    @keyframes livePulse {
        0% {
            box-shadow: 0 0 0 0 rgba(40, 167, 69, .5);
        }

        60% {
            box-shadow: 0 0 0 6px rgba(40, 167, 69, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
        }
    }

    /* ── Footer ── */
    .dash-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 7px 14px;
        border: 1px solid var(--border-color, #e9ecef);
        border-radius: 8px;
        font-size: 10px !important;
        color: var(--text-muted, #6c757d) !important;
        font-weight: 600;
    }

    /* ── Responsive ── */
    @media(max-width: 1100px) {
        .dg-stats {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 768px) {
        .dg-charts-top {
            grid-template-columns: 1fr;
        }

        .dg-right {
            height: 350px;
        }

        .sc-num {
            font-size: 20px;
        }
    }

    /* ── Eye Button for Avg Detail ── */
    .plt-eye-btn {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: 1px solid var(--border-color, #e9ecef);
        background: transparent;
        color: var(--text-muted, #6c757d);
        font-size: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all .25s;
        outline: none;
        flex-shrink: 0;
        margin-left: 4px;
    }

    .plt-eye-btn:hover {
        transform: scale(1.1);
        border-color: var(--primary, #6256d4);
        color: var(--primary, #6256d4);
        background: rgba(98, 86, 212, .06);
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
                    <button class="btn btn-sm btn-outline-primary" id="btnRefreshDashboard">
                        <i class="feather-refresh-cw me-1"></i> Refresh
                    </button>
                </div>
            </div>
        </div>
        <!-- [ page-header ] end -->

        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="dg">

                <!-- ══════════════════════════════════════════
                     ROW 1 — STAT CARDS (3 kolom penuh)
                ══════════════════════════════════════════ -->
                <div class="dg-stats">

                    <div class="stat-card stat-card--cyan">
                        <div class="sc-inner">
                            <div class="sc-header">
                                <i class="fas fa-folder-open sc-icon"></i>
                                <span class="sc-title">TOTAL PROJECT</span>
                            </div>
                            <div class="sc-body">
                                <div class="sc-col">
                                    <div class="sc-harness-lbl"><i class="fas fa-folder-open"></i> QTY PROJECT</div>
                                    <div class="sc-num" id="totalProject">—</div>
                                </div>
                                <div class="sc-slash"></div>
                                <div class="sc-col">
                                    <div class="sc-harness-lbl"><i class="fas fa-microchip"></i> QTY HARNESS</div>
                                    <div class="sc-num" id="harnessTotal">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card stat-card--magenta">
                        <div class="sc-inner">
                            <div class="sc-header">
                                <i class="fas fa-spinner sc-icon"></i>
                                <span class="sc-title">OPEN PROJECT</span>
                            </div>
                            <div class="sc-body">
                                <div class="sc-col">
                                    <div class="sc-harness-lbl"><i class="fas fa-spinner"></i> QTY PROJECT</div>
                                    <div class="sc-num" id="inProgressTotal">—</div>
                                </div>
                                <div class="sc-slash"></div>
                                <div class="sc-col">
                                    <div class="sc-harness-lbl"><i class="fas fa-microchip"></i> QTY HARNESS</div>
                                    <div class="sc-num" id="harnessOpen">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card stat-card--green">
                        <div class="sc-inner">
                            <div class="sc-header">
                                <i class="fas fa-check-circle sc-icon"></i>
                                <span class="sc-title">CLOSED PROJECT</span>
                            </div>
                            <div class="sc-body">
                                <div class="sc-col">
                                    <div class="sc-harness-lbl"><i class="fas fa-check-circle"></i> QTY PROJECT</div>
                                    <div class="sc-num" id="closedTotal">—</div>
                                </div>
                                <div class="sc-slash"></div>
                                <div class="sc-col">
                                    <div class="sc-harness-lbl"><i class="fas fa-microchip"></i> QTY HARNESS</div>
                                    <div class="sc-num" id="harnessClosed">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div><!-- /dg-stats -->

                <!-- ══════════════════════════════════════════
                     SECTION 2 — Segment + Performance side by side
                ══════════════════════════════════════════ -->
                <div class="dg-charts-top">

                    <div class="card chart-card">
                        <div class="card-header">
                            <span class="card-title"><i class="fas fa-car me-2"></i>SEGMENT</span>
                        </div>
                        <div class="card-body">
                            <div id="segmentPieChart"></div>
                        </div>
                    </div>

                    <div class="card chart-card">
                        <div class="card-header">
                            <span class="card-title"><i class="fas fa-chart-line me-2"></i>PERFORMANCE</span>
                        </div>
                        <div class="card-body">
                            <div id="perfBarChart"></div>
                            <div class="perf-lead-time">
                                <span class="plt-label">AVG DAYS IN PROGRESS</span>
                                <span class="plt-val2" id="avgCompletion">— <span class="plt-unit">day</span></span>
                                <button class="plt-eye-btn" id="avgDetailBtn" title="Lihat detail perbandingan">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </div><!-- /dg-charts-top -->

                <!-- ══════════════════════════════════════════
                     SECTION 3 — Trial Progress (full width, fixed height)
                ══════════════════════════════════════════ -->
                <div class="dg-right">
                    <div class="card trial-card">
                        <div class="card-header">
                            <span class="card-title"><i class="fas fa-exclamation-triangle me-2"></i>TRIAL PROGRESS</span>
                            <span class="live-dot">LIVE</span>
                        </div>
                        <div class="card-body">
                            <div class="alert-wrap">
                                <div class="table-scroll">
                                    <table class="alert-table">
                                        <thead>
                                            <tr>
                                                <th style="width:30%">PROJECT</th>
                                                <th style="width:16%">DUE DATE</th>
                                                <th style="width:13%">DEADLINE</th>
                                                <th style="width:20%">PROGRESS</th>
                                                <th style="width:14%">STATUS</th>
                                                <th style="width:7%;text-align:center;"><i class="fas fa-exclamation-triangle"></i></th>
                                            </tr>
                                        </thead>
                                        <tbody id="alertTableBody">
                                            <tr>
                                                <td colspan="6" style="text-align:center;padding:20px;color:var(--text-muted,#6c757d);">LOADING...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="alert-footer">
                                    <div class="alert-counts">
                                        <div class="alert-count-item">
                                            <div class="alert-dot" style="background:#ff2d78;"></div>DELAY: <span id="criticalCount" style="color:#ff2d78;font-weight:700;">0</span>
                                        </div>
                                        <div class="alert-count-item">
                                            <div class="alert-dot" style="background:#ff7700;"></div>WARNING: <span id="urgentCount" style="color:#ff7700;font-weight:700;">0</span>
                                        </div>
                                        <div class="alert-count-item">
                                            <div class="alert-dot" style="background:#00b8c4;"></div>ON SCHEDULE: <span id="onScheduleBadgeCount" style="color:#00b8c4;font-weight:700;">0</span>
                                        </div>
                                    </div>
                                    <span class="cyber-badge cyan" id="totalAlerts">TOTAL: 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- /dg-right -->

                <!-- ══════════════════════════════════════════
                     SECTION 4 — Monthly Progress (full width)
                ══════════════════════════════════════════ -->
                <div class="card monthly-card">
                    <div class="card-header">
                        <span class="card-title"><i class="fas fa-calendar-alt me-2"></i>MONTHLY PROGRESS</span>
                        <div class="monthly-meta">
                            OPEN <span id="totalOpenMonth" style="color:#ff2d78;font-weight:700;">0</span>
                            <span style="color:var(--border-color,#e9ecef);">|</span>
                            CLOSED <span id="totalClosedMonth" style="color:#28a745;font-weight:700;">0</span>
                            <span style="color:var(--border-color,#e9ecef);">|</span>
                            RATE <span id="completionRate" style="color:#ffc107;font-weight:700;">0%</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="monthlyChart"></div>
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

                <!-- ══════════════════════════════════════════
                     FOOTER
                ══════════════════════════════════════════ -->
                <div class="dg-footer">
                    <div class="dash-footer">
                        <span>◈ PT INDOPRIMA GEMILANG — TRIAL ENGINEERING</span>
                        <span id="dashClock"></span>
                    </div>
                </div>

            </div><!-- /dg -->
        </div>
        <!-- [ Main Content ] end -->

    </div>
</main>
<!--! ================================================================ !-->
<!--! [End] Main Content !-->
<!--! ================================================================ !-->

<?php include '../layouts/footer.php'; ?>

<!-- ============================================================
     JAVASCRIPT DASHBOARD — TIDAK DIUBAH
     ============================================================ -->
<script>
    /**
     * Dashboard Main Controller
     * 
     * Mengelola seluruh fungsi dashboard termasuk:
     * - Load data dari server
     * - Render chart (ApexCharts)
     * - Render tabel alert dengan pagination
     * - Fitur blink/silence notifikasi
     * - Server time clock
     * - Auto refresh
     * 
     * @namespace DASHBOARD
     */
    const DASHBOARD = {
        // Konfigurasi dasar
        API_URL: 'dashboardController.php', // Endpoint API
        REFRESH_INTERVAL: 300000, // Auto refresh setiap 5 menit (300.000 ms)

        // Cache chart instances untuk destroy & re-render
        charts: {
            segment: null, // Donut chart segment
            performance: null, // Bar chart performance
            monthly: null // Stacked bar chart monthly
        },

        lastData: null, // Cache data terakhir dari server
        silencedSet: new Set(), // Cache set ID yang di-silence

        /**
         * Inisialisasi dashboard
         * Dipanggil saat DOM ready
         */
        init() {
            this.loadSilencedSet(); // Load status silence dari localStorage
            this.loadData(); // Load data pertama
            this.startClock(); // Mulai jam server
            this.startAutoRefresh(); // Mulai auto refresh

            // Event listener untuk tombol refresh manual
            document.getElementById('btnRefreshDashboard')?.addEventListener('click', () => this.loadData());
        },

        /**
         * Load data dari server via API
         * Mengambil semua data dashboard sekaligus (batch)
         */
        async loadData() {
            try {
                const res = await fetch(`${this.API_URL}?action=get_all_dashboard`);
                const json = await res.json();

                if (!json.success) {
                    this.showError(json.error || 'Gagal memuat data');
                    return;
                }

                // Proses dan cache data
                this.lastData = this.processData(json);
                this.renderAll(); // Render semua komponen
            } catch (e) {
                console.error(e);
                this.showError('Koneksi ke server gagal');
            }
        },

        /**
         * Proses data mentah dari server
         * - Normalisasi nilai numerik
         * - Handle missing fields dengan fallback
         * - Hitung derived values (harness_open, harness_closed)
         * 
         * @param {Object} json - Raw data dari API
         * @returns {Object} Data yang sudah diproses
         */
        processData(json) {
            const c = json.cards || {},
                tp = this.safeNum(c.total_project),
                to = this.safeNum(c.inprogress_total),
                th = this.safeNum(c.total_harner);

            // Fallback: hitung harness_open jika tidak tersedia
            if (c.harness_open === undefined || isNaN(c.harness_open)) {
                c.harness_open = tp > 0 ? Math.round(th * to / tp) : 0;
            }

            // Fallback: hitung harness_closed jika tidak tersedia
            if (c.harness_closed === undefined || isNaN(c.harness_closed)) {
                c.harness_closed = th - this.safeNum(c.harness_open);
            }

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

        /**
         * Render semua komponen dashboard
         */
        renderAll() {
            this.renderCards(this.lastData.cards);
            this.renderSegmentChart(this.lastData.segment_chart);
            this.renderMonthlyChart(this.lastData.monthly_chart);
            this.renderPerformanceChart(this.lastData.performance);
            this.renderAlertTable(this.lastData.alert_table);
        },

        /**
         * Render summary cards di bagian atas dashboard
         * 
         * @param {Object} d - Data cards
         */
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

        /**
         * Reset container chart ke kondisi awal
         * Digunakan sebelum render ulang chart
         * 
         * @param {HTMLElement} el - Element container chart
         */
        resetChartContainer(el) {
            if (!el) return;
            el.innerHTML = '';
            el.style.cssText = '';
            el.style.width = '100%';
            el.style.height = '180px';
            el.style.display = 'block';
            el.style.position = 'relative';
        },

        /**
         * Helper: ambil warna teks dari CSS variable
         * @returns {string} Hex color code
         */
        getTextColor() {
            return getComputedStyle(document.documentElement).getPropertyValue('--text-muted').trim() || '#6c757d';
        },

        /**
         * Helper: ambil warna border dari CSS variable
         * @returns {string} Hex color code
         */
        getBorderColor() {
            return getComputedStyle(document.documentElement).getPropertyValue('--border-color').trim() || '#e9ecef';
        },

        /**
         * Helper: ambil warna teks dark dari CSS variable
         * @returns {string} Hex color code
         */
        getTextDark() {
            return getComputedStyle(document.documentElement).getPropertyValue('--text-dark').trim() || '#212529';
        },

        /**
         * Render chart segment (donut/pie)
         * Menampilkan distribusi project berdasarkan segment
         * 
         * @param {Object} d - Data segment chart
         */
        renderSegmentChart(d) {
            const labels = d.labels || [],
                values = d.values || [],
                total = values.reduce((a, b) => a + this.safeNum(b), 0);

            const colors = ['#00f5ff', '#ff2d78', '#00ff9d', '#ffe600', '#ff7700', '#a855f7'];

            const opts = {
                series: values.map(v => this.safeNum(v)),
                chart: {
                    type: 'donut',
                    height: 180,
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
                    fontSize: '9px',
                    itemMargin: {
                        horizontal: 5,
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

        /**
         * Render chart bulanan (stacked bar)
         * Menampilkan trend project OPEN vs CLOSED per bulan
         * 
         * @param {Object} d - Data monthly chart
         */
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
                    name: 'CLOSED',
                    data: cd.map(v => v === 0 ? null : v)
                }, {
                    name: 'OPEN',
                    data: od.map(v => v === 0 ? null : v)
                }],
                chart: {
                    type: 'bar',
                    height: 180,
                    toolbar: {
                        show: false
                    },
                    stacked: true,
                    stackType: 'normal',
                    animations: {
                        enabled: true
                    },
                    redrawOnParentResize: false,
                    redrawOnWindowResize: false
                },
                colors: ['#28a745', '#ff2d78'],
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
                    position: 'center'
                },
                xaxis: {
                    categories: m,
                    labels: {
                        colors: this.getTextColor(),
                        fontFamily: "'Inter',sans-serif",
                        fontSize: '10px',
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
                    show: false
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

        /**
         * Render detail modal perbandingan AVG Lead Time
         * Menampilkan perbandingan 3 data: CLOSED, OPEN, GABUNGAN
         * 
         * @param {Object} p - Data performance
         */
        renderAvgDetailModal(p) {
            const avgClosed = this.safeNum(p.avg_completion, 0);
            const avgOpen = this.safeNum(p.avg_completion_open, 0);
            const avgAll = this.safeNum(p.avg_all, 0);

            const textDark = this.getTextDark();
            const textMuted = this.getTextColor();

            // Warna berbeda untuk setiap kategori
            const colors = {
                closed: '#6256d4', // Ungu
                open: '#00f5ff', // Cyan
                all: '#ff2d78' // Pink
            };

            Swal.fire({
                title: '📊 AVG LEAD TIME COMPARISON',
                html: `
            <div style="text-align:left;padding:4px 0;">
            
            <!-- CLOSED -->
            <div style="margin-bottom:12px;padding:14px 18px;border-radius:10px;border-left:5px solid ${colors.closed};background:var(--bg-light,#f8f9fa);border:1px solid var(--border-color,#e9ecef);display:flex;justify-content:space-between;align-items:center;">
                <div style="display:flex;flex-direction:column;max-width:65%;">
                    <span style="font-size:14px;font-weight:700;color:${textDark};">📦 CLOSED</span>
                    <small style="font-size:11px;color:${textMuted};margin-top:4px;line-height:1.3;">Historical Lead Time Performance (Murni proyek selesai delivery).</small>
                </div>
                <span style="font-size:24px;font-weight:800;color:${colors.closed};">${avgClosed > 0 ? avgClosed : '—'} <span style="font-size:12px;font-weight:500;color:${textMuted};">days</span></span>
            </div>
            
            <!-- OPEN -->
            <div style="margin-bottom:12px;padding:14px 18px;border-radius:10px;border-left:5px solid ${colors.open};background:var(--bg-light,#f8f9fa);border:1px solid var(--border-color,#e9ecef);display:flex;justify-content:space-between;align-items:center;">
                <div style="display:flex;flex-direction:column;max-width:65%;">
                    <span style="font-size:14px;font-weight:700;color:${textDark};">🔄 OPEN</span>
                    <small style="font-size:11px;color:${textMuted};margin-top:4px;line-height:1.3;">WIP (Work in Progress) Cycle Age (Rata-rata umur proyek aktif saat ini).</small>
                </div>
                <span style="font-size:24px;font-weight:800;color:${colors.open};">${avgOpen > 0 ? avgOpen : '—'} <span style="font-size:12px;font-weight:500;color:${textMuted};">days</span></span>
            </div>
            
            <!-- GABUNGAN / ALL -->
            <div style="margin-bottom:4px;padding:14px 18px;border-radius:10px;border-left:5px solid ${colors.all};background:var(--bg-light,#f8f9fa);border:1px solid var(--border-color,#e9ecef);display:flex;justify-content:space-between;align-items:center;">
                <div style="display:flex;flex-direction:column;max-width:65%;">
                    <span style="font-size:14px;font-weight:700;color:${textDark};">📊 GABUNGAN</span>
                    <small style="font-size:11px;color:${textMuted};margin-top:4px;line-height:1.3;">Overall Factory Throughput Time (Proyek berjalan dikalkulasi s/d hari ini).</small>
                </div>
                <span style="font-size:24px;font-weight:800;color:${colors.all};">${avgAll > 0 ? avgAll : '—'} <span style="font-size:12px;font-weight:500;color:${textMuted};">days</span></span>
            </div>
            
            </div>
            `,
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'swal2-popup swal-detail',
                    confirmButton: 'btn btn-primary'
                },
                width: '420px', // Sedikit dilebarkan dari 400px agar teks penjelasan tidak terlalu sesak
                padding: '0'
            });
        },

        /**
         * Render chart performa (bar)
         * Menampilkan jumlah project: DELAY, FASTER, ON SCHEDULE
         * 
         * @param {Object} p - Data performance
         */
        renderPerformanceChart(p) {
            const delay = this.safeNum(p.delay, 0),
                faster = this.safeNum(p.faster, 0),
                onSchedule = this.safeNum(p.on_schedule, 0);
            const total = delay + faster + onSchedule || 1;

            const opts = {
                series: [{
                    name: 'Projects',
                    data: [delay, faster, onSchedule]
                }],
                chart: {
                    type: 'bar',
                    height: 180,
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
                colors: ['#ff2d78', '#28a745', '#00f5ff'],
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '45%',
                        borderRadius: 4,
                        borderRadiusApplication: 'end',
                        distributed: true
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
                            fontSize: '10px',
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
            if (!el) return;

            if (this.charts.performance) {
                try {
                    this.charts.performance.destroy();
                } catch (e) {}
                this.charts.performance = null;
            }

            this.resetChartContainer(el);

            try {
                this.charts.performance = new ApexCharts(el, opts);
                this.charts.performance.render();
            } catch (err) {
                console.error('Error rendering performance chart:', err);
                el.innerHTML = '<div style="padding:20px;text-align:center;color:#ff2d78;">Error loading chart</div>';
            }

            // Update average completion display
            const avg = this.safeNum(p.avg_completion, 0);
            const avgEl = document.getElementById('avgCompletion');
            if (avgEl) {
                if (avg > 0) {
                    avgEl.innerHTML = `${avg} <span class="plt-unit">day</span>`;
                } else {
                    avgEl.innerHTML = `<span style="font-size:14px;color:${this.getTextColor()};">—</span><span class="plt-unit">NO DATA</span>`;
                }
            }

            // Setup event listener untuk tombol mata detail
            const eyeBtn = document.getElementById('avgDetailBtn');
            if (eyeBtn) {
                // Hapus listener lama (jika ada) dengan clone
                const newBtn = eyeBtn.cloneNode(true);
                eyeBtn.parentNode.replaceChild(newBtn, eyeBtn);
                newBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    this.renderAvgDetailModal(p);
                });
            }
        },

        /**
         * Render tabel alert dengan pagination
         * Menampilkan project yang deadline <= 30 hari
         * 
         * @param {Array} d - Data alert table
         */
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

            // Hitung statistik: Critical (overdue), Urgent (<=1 hari), On Schedule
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

            // Filter: hanya yang <= 30 hari
            const filtered = d.filter(it => {
                if (!it.deadline) return false;
                const e = new Date(it.deadline);
                e.setHours(0, 0, 0, 0);
                return Math.ceil((e - today) / 86400000) <= 30;
            });

            // Sort: dari deadline terdekat
            filtered.sort((a, b) => {
                const A = a.deadline ? Math.ceil((new Date(a.deadline) - today) / 86400000) : 9999;
                const B = b.deadline ? Math.ceil((new Date(b.deadline) - today) / 86400000) : 9999;
                return A - B;
            });

            if (!filtered.length) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:20px;color:${this.getTextColor()};">TIDAK ADA PROJECT MENDEKATI DEADLINE (H-30)</td></tr>`;
                document.getElementById('criticalCount').textContent = cc;
                document.getElementById('urgentCount').textContent = uc;
                document.getElementById('onScheduleBadgeCount').textContent = oc;
                document.getElementById('totalAlerts').textContent = 'TOTAL: ' + d.length;
                return;
            }

            // ============================================================
            // PAGINATION SETUP
            // ============================================================
            const rowsPerPage = 10;
            let currentPage = 1;
            const totalPages = Math.ceil(filtered.length / rowsPerPage);

            /**
             * Render halaman tertentu dari tabel
             * @param {number} page - Nomor halaman (1-based)
             */
            const renderPage = (page) => {
                tbody.innerHTML = '';
                const start = (page - 1) * rowsPerPage;
                const end = Math.min(start + rowsPerPage, filtered.length);
                const pageData = filtered.slice(start, end);

                // Ambil status silence terbaru
                const silenced = this.getSilencedSet();

                pageData.forEach(it => {
                    const prog = this.safeNum(it.progress);

                    // Hitung days left
                    let dl = null;
                    if (it.deadline) {
                        const e = new Date(it.deadline);
                        e.setHours(0, 0, 0, 0);
                        dl = Math.ceil((e - today) / 86400000);
                    }

                    // Tentukan status, warna, dan class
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

                    // Format days left display
                    let hd, hc;
                    if (dl === null) {
                        hd = '—';
                        hc = this.getTextColor();
                    } else if (dl === 0) {
                        hd = 'H-0';
                        hc = '#ff7700';
                    } else if (dl > 0) {
                        hd = 'H-' + dl;
                        hc = dl === 1 ? '#ff7700' : '#00b8c4';
                    } else {
                        hd = 'H+' + Math.abs(dl);
                        hc = '#ff2d78';
                    }

                    const name = it.project_name || it.project_code || '—';
                    const id = String(it.id || '');

                    // Cek status silence dari localStorage
                    const isSilenced = id && silenced.has(id);

                    // ============================================================
                    // LOGIKA BLINK / SILENCE
                    // ============================================================
                    let rbc = '',
                        isBlinkActive = false;

                    if (st === 'DELAY' || st === 'WARNING') {
                        // DELAY & WARNING: default aktif (blink), kecuali di-silence
                        if (!isSilenced) {
                            rbc = blinkClass;
                            isBlinkActive = true;
                        } else {
                            rbc = 'blink-muted';
                            isBlinkActive = false;
                        }
                    } else {
                        // ON SCHEDULE: default tidak aktif (no blink), aktif jika di-silence
                        if (isSilenced) {
                            rbc = blinkClass;
                            isBlinkActive = true;
                        } else {
                            rbc = '';
                            isBlinkActive = false;
                        }
                    }

                    // Class untuk tombol warning/silence
                    let wbc = 'warn-btn';
                    if (isBlinkActive) {
                        wbc += ' ' + activeClass;
                    } else {
                        wbc += ' silenced';
                    }

                    // ============================================================
                    // BUID ROW
                    // ============================================================
                    const tr = document.createElement('tr');
                    if (rbc) tr.className = rbc;

                    // 1. Project Name
                    const td1 = document.createElement('td');
                    const span = document.createElement('span');
                    span.className = 'proj-name';
                    span.textContent = name;
                    td1.appendChild(span);
                    tr.appendChild(td1);

                    // 2. Due Date (short)
                    const td2 = document.createElement('td');
                    td2.style.cssText = 'color:' + bar + ';font-size:11px;font-weight:600;';
                    td2.textContent = this.formatDueDate(it.deadline);
                    tr.appendChild(td2);

                    // 3. Days Left
                    const td3 = document.createElement('td');
                    td3.style.cssText = 'color:' + hc + ';font-size:13px;font-weight:700;text-align:center;';
                    td3.textContent = hd;
                    tr.appendChild(td3);

                    // 4. Progress Bar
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

                    // 5. Status Chip (clickable for detail)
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

                    // 6. Bell/Silence Button
                    const td6 = document.createElement('td');
                    td6.style.textAlign = 'center';
                    const btn = document.createElement('button');
                    btn.className = wbc;
                    btn.dataset.id = id;
                    btn.dataset.status = st;
                    btn.dataset.blinkActive = String(isBlinkActive);

                    if (isBlinkActive) {
                        btn.innerHTML = '<i class="fas fa-bell"></i>';
                        btn.title = 'Matikan efek kedip';
                    } else {
                        btn.innerHTML = '<i class="fas fa-bell-slash"></i>';
                        btn.title = 'Aktifkan efek kedip';
                    }

                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        this.toggleBlink(btn);
                    });
                    td6.appendChild(btn);
                    tr.appendChild(td6);
                    tbody.appendChild(tr);
                });

                // Update pagination controls
                this.updatePaginationControls(currentPage, totalPages, filtered.length);
            };

            // ============================================================
            // PAGINATION UI
            // ============================================================
            let paginationContainer = document.getElementById('alertPagination');
            if (!paginationContainer) {
                const footer = document.querySelector('.alert-footer');
                paginationContainer = document.createElement('div');
                paginationContainer.id = 'alertPagination';
                paginationContainer.style.cssText = 'display:flex;align-items:center;gap:8px;margin-left:auto;';
                footer.appendChild(paginationContainer);
            }

            /**
             * Update tombol navigasi pagination
             */
            this.updatePaginationControls = (page, total, totalItems) => {
                paginationContainer.innerHTML = '';

                // Info total data
                const info = document.createElement('span');
                info.style.cssText = 'font-size:10px;color:var(--text-muted,#6c757d);font-weight:600;margin-right:8px;';
                info.textContent = `${totalItems} data`;
                paginationContainer.appendChild(info);

                // Prev button
                const prevBtn = document.createElement('button');
                prevBtn.className = 'pagination-btn';
                prevBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
                prevBtn.style.cssText = `
                    width:28px;height:28px;border-radius:6px;border:1px solid var(--border-color,#e9ecef);
                    background:transparent;color:var(--text-muted,#6c757d);cursor:pointer;
                    display:flex;align-items:center;justify-content:center;transition:all .2s;
                    font-size:10px;
                `;
                prevBtn.disabled = page <= 1;
                prevBtn.style.opacity = page <= 1 ? '0.4' : '1';
                prevBtn.style.cursor = page <= 1 ? 'not-allowed' : 'pointer';
                prevBtn.addEventListener('click', () => {
                    if (page > 1) {
                        currentPage = page - 1;
                        renderPage(currentPage);
                    }
                });
                paginationContainer.appendChild(prevBtn);

                // Page numbers
                const maxVisible = 5;
                let startPage = Math.max(1, page - Math.floor(maxVisible / 2));
                let endPage = Math.min(total, startPage + maxVisible - 1);
                if (endPage - startPage < maxVisible - 1) {
                    startPage = Math.max(1, endPage - maxVisible + 1);
                }

                for (let i = startPage; i <= endPage; i++) {
                    const pageBtn = document.createElement('button');
                    pageBtn.textContent = i;
                    pageBtn.style.cssText = `
                        width:28px;height:28px;border-radius:6px;border:1px solid ${i === page ? 'var(--primary,#6256d4)' : 'var(--border-color,#e9ecef)'};
                        background:${i === page ? 'var(--primary,#6256d4)' : 'transparent'};
                        color:${i === page ? '#fff' : 'var(--text-muted,#6c757d)'};
                        cursor:pointer;display:flex;align-items:center;justify-content:center;
                        transition:all .2s;font-size:10px;font-weight:${i === page ? '700' : '600'};
                    `;
                    pageBtn.addEventListener('click', () => {
                        if (i !== page) {
                            currentPage = i;
                            renderPage(currentPage);
                        }
                    });
                    paginationContainer.appendChild(pageBtn);
                }

                // Next button
                const nextBtn = document.createElement('button');
                nextBtn.className = 'pagination-btn';
                nextBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
                nextBtn.style.cssText = `
                    width:28px;height:28px;border-radius:6px;border:1px solid var(--border-color,#e9ecef);
                    background:transparent;color:var(--text-muted,#6c757d);cursor:pointer;
                    display:flex;align-items:center;justify-content:center;transition:all .2s;
                    font-size:10px;
                `;
                nextBtn.disabled = page >= total;
                nextBtn.style.opacity = page >= total ? '0.4' : '1';
                nextBtn.style.cursor = page >= total ? 'not-allowed' : 'pointer';
                nextBtn.addEventListener('click', () => {
                    if (page < total) {
                        currentPage = page + 1;
                        renderPage(currentPage);
                    }
                });
                paginationContainer.appendChild(nextBtn);
            };

            // Render halaman pertama
            renderPage(1);

            // Update statistik counts
            document.getElementById('criticalCount').textContent = cc;
            document.getElementById('urgentCount').textContent = uc;
            document.getElementById('onScheduleBadgeCount').textContent = oc;
            document.getElementById('totalAlerts').textContent = 'TOTAL: ' + d.length + (filtered.length < d.length ? ' (H-30: ' + filtered.length + ')' : '');
        },

        /**
         * Toggle blink effect pada row tabel
         * Menyimpan state ke localStorage untuk persistensi
         * 
         * @param {HTMLElement} btn - Tombol yang diklik
         */
        toggleBlink(btn) {
            const id = btn.dataset.id,
                status = btn.dataset.status,
                isBlinkActive = btn.dataset.blinkActive === 'true';

            const row = btn.closest('tr');
            if (!row) return;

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
                // MATIKAN BLINK (silence)
                row.classList.remove(blinkClass);
                row.classList.add('blink-muted');
                btn.classList.remove(activeClass);
                btn.classList.add('silenced');
                btn.innerHTML = '<i class="fas fa-bell-slash"></i>';
                btn.title = 'Aktifkan efek kedip';
                btn.dataset.blinkActive = 'false';

                if (id) {
                    if (status === 'DELAY' || status === 'WARNING') {
                        localStorage.setItem('dash_silence_' + id, '1');
                    } else {
                        localStorage.removeItem('dash_silence_' + id);
                    }
                }
            } else {
                // AKTIFKAN BLINK (un-silence)
                row.classList.remove('blink-muted');
                row.classList.add(blinkClass);
                btn.classList.remove('silenced');
                btn.classList.add(activeClass);
                btn.innerHTML = '<i class="fas fa-bell"></i>';
                btn.title = 'Matikan efek kedip';
                btn.dataset.blinkActive = 'true';

                if (id) {
                    if (status === 'DELAY' || status === 'WARNING') {
                        localStorage.removeItem('dash_silence_' + id);
                    } else {
                        localStorage.setItem('dash_silence_' + id, '1');
                    }
                }
            }
        },

        /**
         * Tampilkan detail project menggunakan SweetAlert2
         * Menampilkan: nama, status, ETD, sisa waktu, progress, catatan
         * 
         * @param {HTMLElement} chip - Element status chip yang diklik
         */
        showDetail(chip) {
            const name = chip.dataset.name || '—',
                etdFull = chip.dataset.etd || '—',
                st = chip.dataset.status || chip.textContent.trim(),
                prog = parseInt(chip.dataset.progress) || 0,
                notes = chip.dataset.notes || '',
                deadline = chip.dataset.deadline || '';

            // Hitung days left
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

            // Escape notes untuk keamanan (XSS prevention)
            const safeNotes = notes.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            const textDark = this.getTextDark(),
                textMuted = this.getTextColor();

            Swal.fire({
                title: 'Detail Project',
                html: `<div style="text-align:left;padding:12px 4px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:12px;">
                        <span style="font-size:20px;font-weight:700;color:${textDark};flex:1;">${name}</span>
                        <span style="font-size:10px;font-weight:700;letter-spacing:1px;padding:4px 14px;border-radius:6px;text-transform:uppercase;flex-shrink:0;${
                            st === 'DELAY' ? 'background:rgba(255,45,120,.15);color:#ff2d78;' :
                            st === 'WARNING' ? 'background:rgba(255,119,0,.15);color:#ff7700;' :
                            'background:rgba(0,245,255,.12);color:#00b8c4;'
                        }">${st}</span>
                    </div>
                    
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
                        <div style="border-radius:8px;padding:12px 16px;background:var(--bg-light,#f8f9fa);border:1px solid var(--border-color,#e9ecef);">
                            <div style="font-size:9px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:${textMuted};margin-bottom:4px;">ETD (Due Date)</div>
                            <div style="font-size:18px;font-weight:700;color:${textDark};">${etdFull}</div>
                        </div>
                        <div style="border-radius:8px;padding:12px 16px;background:var(--bg-light,#f8f9fa);border:1px solid var(--border-color,#e9ecef);${dlBox}">
                            <div style="font-size:9px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:${textMuted};margin-bottom:4px;">Sisa Waktu</div>
                            <div style="font-size:18px;font-weight:700;color:${textDark};">${dlD}</div>
                        </div>
                    </div>
                    
                    <div style="font-size:9px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:${textMuted};margin-bottom:6px;">Progress Trial</div>
                    <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;">
                        <div style="flex:1;height:8px;border-radius:50px;background:var(--bg-light,#e9ecef);overflow:hidden;">
                            <div style="height:100%;border-radius:50px;width:${prog}%;background:${
                                st === 'DELAY' ? 'linear-gradient(90deg,#ff2d78,#ff5599)' :
                                st === 'WARNING' ? 'linear-gradient(90deg,#ff7700,#ffaa44)' :
                                'linear-gradient(90deg,#00c8e0,#00f5ff)'
                            };transition:width .5s ease;"></div>
                        </div>
                        <span style="font-size:16px;font-weight:700;min-width:40px;text-align:right;color:${textDark};">${prog}%</span>
                    </div>
                    
                    <div style="font-size:9px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:${textMuted};margin-bottom:6px;">Catatan</div>
                    <div style="border-radius:8px;padding:12px 16px;background:var(--bg-light,#f8f9fa);border:1px solid var(--border-color,#e9ecef);min-height:44px;">
                        ${safeNotes ? `<div style="font-size:13px;color:${textDark};line-height:1.6;">${safeNotes}</div>` : `<div style="font-size:12px;color:${textMuted};font-style:italic;">Tidak ada catatan</div>`}
                    </div>
                </div>`,
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'swal2-popup swal-detail',
                    confirmButton: 'btn btn-primary'
                },
                width: '520px',
                padding: '0'
            });
        },

        /**
         * Safe numeric parser - mengembalikan nilai default jika invalid
         * 
         * @param {any} v - Nilai yang akan diparse
         * @param {number} f - Nilai default jika invalid
         * @returns {number}
         */
        safeNum(v, f = 0) {
            const n = Number(v);
            return (isFinite(n) && !isNaN(n)) ? n : f;
        },

        /**
         * Ambil set ID yang di-silence dari localStorage
         * 
         * @returns {Set} Set berisi string ID
         */
        getSilencedSet() {
            const s = new Set();
            for (let i = 0; i < localStorage.length; i++) {
                const k = localStorage.key(i);
                if (k && k.startsWith('dash_silence_')) {
                    s.add(k.replace('dash_silence_', ''));
                }
            }
            return s;
        },

        /**
         * Load status silence ke memory cache
         */
        loadSilencedSet() {
            this.silencedSet = this.getSilencedSet();
        },

        /**
         * Format tanggal pendek: "29 Jun"
         * 
         * @param {string} s - Tanggal string
         * @returns {string} Formatted date
         */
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

        /**
         * Format tanggal lengkap: "29 Jun 2026"
         * 
         * @param {string} s - Tanggal string
         * @returns {string} Formatted date
         */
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

        /**
         * Tampilkan pesan error di tabel alert
         * 
         * @param {string} msg - Pesan error
         */
        showError(msg) {
            const t = document.getElementById('alertTableBody');
            if (t) t.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:16px;color:#ff2d78;font-size:12px;">⚠️ ${msg}</td></tr>`;
            console.error('Dashboard Error:', msg);
        },

        /**
         * Start server time clock
         * - Ambil waktu dari server via API
         * - Update setiap detik secara real-time
         */
        startClock() {
            const el = document.getElementById('dashClock');
            if (!el) return;

            let currentTime = null;

            const fetchServerTime = async () => {
                try {
                    const res = await fetch(`${this.API_URL}?action=get_server_time&_=${Date.now()}`);
                    const data = await res.json();

                    if (data.success) {
                        currentTime = new Date(data.datetime);
                        el.textContent = data.formatted;

                        // Mulai interval update per detik jika belum berjalan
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

            // Fetch pertama
            fetchServerTime();
            // Refresh waktu server setiap 30 detik (sinkronisasi)
            setInterval(fetchServerTime, 30000);
        },

        /**
         * Start auto refresh dashboard
         * Refresh data setiap interval yang ditentukan
         */
        startAutoRefresh() {
            setInterval(() => this.loadData(), this.REFRESH_INTERVAL);
        }
    };

    // Inisialisasi saat DOM ready
    document.addEventListener('DOMContentLoaded', () => DASHBOARD.init());
</script>

<!-- Style SweetAlert2 Detail Modal -->
<style>
    .swal2-popup.swal-detail {
        border-radius: 12px !important;
        font-family: 'Inter', sans-serif !important;
        padding: 0 !important;
        overflow: hidden !important;
        max-width: 95vw !important;
    }

    .swal2-popup.swal-detail .swal2-title {
        font-size: 10px !important;
        font-weight: 700 !important;
        letter-spacing: 2px !important;
        text-transform: uppercase !important;
        padding: 14px 20px 12px !important;
        margin: 0 !important;
        border-bottom: 1px solid var(--border-color, #e9ecef) !important;
        background: var(--bg-light, #f8f9fa) !important;
        justify-content: flex-start !important;
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        color: var(--text-muted, #6c757d) !important;
    }

    .swal2-popup.swal-detail .swal2-title::before {
        content: '';
        display: inline-block !important;
        width: 4px !important;
        height: 4px !important;
        background: var(--primary, #6256d4) !important;
        transform: rotate(45deg) !important;
        flex-shrink: 0 !important;
    }

    .swal2-popup.swal-detail .swal2-html-container {
        margin: 0 !important;
        padding: 0 20px 12px !important;
        font-size: 13px !important;
        text-align: left !important;
        max-height: 80vh !important;
        overflow-y: auto !important;
    }

    .swal2-popup.swal-detail .swal2-actions {
        padding: 0 20px 16px !important;
        margin: 0 !important;
        justify-content: stretch !important;
        border-top: 1px solid var(--border-color, #e9ecef) !important;
        padding-top: 14px !important;
    }

    .swal2-popup.swal-detail .swal2-confirm {
        width: 100% !important;
        padding: 10px !important;
        border-radius: 6px !important;
        border: 1px solid var(--primary, #6256d4) !important;
        background: var(--primary, #6256d4) !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 1.5px !important;
        text-transform: uppercase !important;
        color: #fff !important;
        flex: 1 !important;
    }

    .swal2-popup.swal-detail .swal2-confirm:hover {
        opacity: .9 !important;
    }
</style>

<?php include '../layouts/footer.php'; ?>