<!--! ================================================================ !-->
<!--! [Start] Navigation Manu !-->
<!--! ================================================================ !-->
<nav class="nxl-navigation">
    <div class="navbar-wrapper" style="position:relative; min-height:100vh;">
        <div class="m-header">
            <a href="index.html" class="b-brand">
                <!-- ========   change your logo hear   ============ -->
                <img src="../../assets/images/header magang.png" alt="" class="logo logo-lg" style="height: 60px; width: auto;" />
                <img src="../../assets/images/logo pt.png" alt="" class="logo logo-sm" />
            </a>
        </div>
        <div class="navbar-content">
            <ul class="nxl-navbar">
                <li class="nxl-item nxl-caption">
                    <label>Navigation</label>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="../Dashboard/index.php" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-home"></i></span>
                        <span class="nxl-mtext">Dashboards</span>
                    </a>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="../Event/index.php" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-cast"></i></span>
                        <span class="nxl-mtext">Event</span>
                    </a>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="../Progress/index.php" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-trending-up"></i></span>
                        <span class="nxl-mtext">Progress</span>
                    </a>
                </li>
            </ul>
            <!-- <div class="card text-center">
                <div class="card-body">
                    <i class="feather-sunrise fs-4 text-dark"></i>
                    <h6 class="mt-4 text-dark fw-bolder">Downloading Center</h6>
                    <p class="fs-11 my-3 text-dark">Duralux is a production ready CRM to get started up and running easily.</p>
                    <a href="https://www.themewagon.com/themes/Duralux-admin" target="_blank" class="btn btn-primary text-dark w-100">Download Now</a>
                </div>
            </div> -->
        </div>

        <div class="sidebar-footer">
            <a href="../Portal/index.php" class="btn btn-primary w-100 back-btn">
                <i class="feather-arrow-left"></i>
                <span class="btn-text">Back to Portal</span>
            </a>
        </div>
    </div>
</nav>
<!--! ================================================================ !-->
<!--! [End]  Navigation Manu !-->
<!--! ================================================================ !-->

<style>
    .sidebar-footer {
        position: absolute;
        bottom: 20px;
        left: 15px;
        right: 15px;
    }

    .back-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    /* Saat sidebar minim */
    html.minimenu .sidebar-footer {
        left: 8px;
        right: 8px;
    }

    html.minimenu .back-btn {
        width: 46px;
        height: 46px;
        padding: 0;
    }

    html.minimenu .back-btn .btn-text {
        display: none;
    }
</style>