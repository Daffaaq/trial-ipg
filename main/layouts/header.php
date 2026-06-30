<?php
$noreg = isset($_SESSION['noregeng']) ? htmlspecialchars($_SESSION['noregeng']) : 'default';
$ext   = isset($_SESSION['ext'])      ? htmlspecialchars($_SESSION['ext'])      : 'jpg';
$foto  = "http://122.144.4.194:31985/indoprima_gemilang/public/img/" . $noreg . "." . $ext;
?>
<!--! ================================================================ !-->
<!--! [Start] Header !-->
<!--! ================================================================ !-->
<header class="nxl-header">
    <div class="header-wrapper">
        <!--! [Start] Header Left !-->
        <div class="header-left d-flex align-items-center gap-4">
            <!--! [Start] nxl-head-mobile-toggler !-->
            <a href="javascript:void(0);" class="nxl-head-mobile-toggler" id="mobile-collapse">
                <div class="hamburger hamburger--arrowturn">
                    <div class="hamburger-box">
                        <div class="hamburger-inner"></div>
                    </div>
                </div>
            </a>
            <!--! [Start] nxl-head-mobile-toggler !-->
            <!--! [Start] nxl-navigation-toggle !-->
            <div class="nxl-navigation-toggle">
                <a href="javascript:void(0);" id="menu-mini-button">
                    <i class="feather-align-left"></i>
                </a>
                <a href="javascript:void(0);" id="menu-expend-button" style="display: none">
                    <i class="feather-arrow-right"></i>
                </a>
            </div>
            <!--! [End] nxl-navigation-toggle !-->
            <!--! [Start] nxl-lavel-mega-menu-toggle !-->
            <div class="nxl-lavel-mega-menu-toggle d-flex d-lg-none">
                <a href="javascript:void(0);" id="nxl-lavel-mega-menu-open">
                    <i class="feather-align-left"></i>
                </a>
            </div>
            <!--! [End] nxl-lavel-mega-menu-toggle !-->
            <!--! [Start] nxl-lavel-mega-menu !-->
            <div class="nxl-drp-link nxl-lavel-mega-menu">
                <div class="nxl-lavel-mega-menu-toggle d-flex d-lg-none">
                    <a href="javascript:void(0)" id="nxl-lavel-mega-menu-hide">
                        <i class="feather-arrow-left me-2"></i>
                        <span>Back</span>
                    </a>
                </div>
            </div>
            <!--! [End] nxl-lavel-mega-menu !-->
        </div>
        <!--! [End] Header Left !-->

        <!--! [Start] Header Center - Jam & Title !-->
        <div class="header-center d-flex align-items-center justify-content-center" style="flex:1;">
            <div class="d-flex align-items-center gap-3">
                <!-- Jam -->
                <div class="d-flex align-items-center gap-2" style="border-right:1px solid var(--border-color, #e9ecef);padding-right:14px;">
                    <i class="fas fa-clock" style="font-size:13px;color:var(--text-muted, #6c757d);"></i>
                    <span id="headerClock" style="font-size:13px;font-weight:600;letter-spacing:0.5px;color:var(--text-dark, #212529);">--:--:--</span>
                </div>
                <!-- Title - SIMPLE VERSION -->
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-microchip" style="font-size:14px;color:var(--primary, #6256d4);"></i>
                    <span style="font-size:13px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--primary, #6256d4);">
                        CONTROL NEW PROTO PROJECT
                    </span>
                </div>
            </div>
        </div>
        <!--! [End] Header Center !-->

        <!--! [Start] Header Right !-->
        <div class="header-right ms-auto">
            <div class="d-flex align-items-center">

                <div class="nxl-h-item dark-light-theme">
                    <a href="javascript:void(0);" class="nxl-head-link me-0 dark-button">
                        <i class="feather-moon"></i>
                    </a>
                    <a href="javascript:void(0);" class="nxl-head-link me-0 light-button" style="display: none">
                        <i class="feather-sun"></i>
                    </a>
                </div>
                <div class="dropdown nxl-h-item">
                    <a href="javascript:void(0);" data-bs-toggle="dropdown" role="button" data-bs-auto-close="outside">
                        <img src="<?=$foto?>" alt="user-image" class="img-fluid user-avtar me-0" />
                    </a>
                    <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-user-dropdown">
                        <div class="dropdown-header">
                            <div class="d-flex align-items-center">
                                <img src="<?=$foto?>" alt="user-image" class="img-fluid user-avtar" />
                                <div>
                                    <h6 class="text-dark mb-0"><?php echo isset($_SESSION['nama'])     ? htmlspecialchars($_SESSION['nama'])     : 'Guest'; ?><span class="badge bg-soft-success text-success ms-1">Active</span></h6>
                                    <span class="fs-12 fw-medium text-muted"><?php echo isset($_SESSION['noregeng']) ? htmlspecialchars($_SESSION['noregeng']) : '-'; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="../../logout.php" class="dropdown-item">
                            <i class="feather-log-out"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!--! [End] Header Right !-->
    </div>
</header>
<!--! ================================================================ !-->
<!--! [End] Header !-->
<!--! ================================================================ !-->

<script>
    /**
         * ============================================================
         * HEADER CLOCK - SERVER TIME
         * ============================================================
         * 
         * Script untuk menampilkan jam real-time di header berdasarkan
         * waktu server (bukan waktu lokal client).
         * 
         * Fitur:
         * - Mengambil waktu dari server via API
         * - Update real-time setiap detik
        - Refresh sinkronisasi setiap 5 menit
        * - Fallback ke placeholder jika server down
        * - Auto-detect path API
        * - Indikator error jika gagal fetch
        * 
        * @package GlobalComponent
        * @author [Your Name]
        * @version 1.0
    */

    document.addEventListener('DOMContentLoaded', function() {
        // ============================================================
        // 1. INISIALISASI
        // ============================================================
        const clockEl = document.getElementById('headerClock');
        if (!clockEl) return; // Exit jika elemen tidak ditemukan

        // ============================================================
        // 2. AMBIL WAKTU DARI SERVER
        // ============================================================
        function fetchServerTime() {
            // Deteksi path otomatis (relatif terhadap halaman saat ini)
            // Coba beberapa kemungkinan path
            let apiUrl = '../../services/getTimeDate.php?action=getTimeDate&_=' + Date.now();

            fetch(apiUrl)
                .then(response => response.json())
                .then(result => {
                    if (result.success && result.data) {
                        // Ambil waktu dari response (dalam format HH:MM:SS)
                        const time = result.data.time_only || result.data.current_time;
                        clockEl.textContent = time;
                        clockEl.title = 'Waktu server'; // Tooltip

                        // ============================================================
                        // 3. SIMPAN WAKTU SERVER SEBAGAI BASE UNTUK UPDATE REAL-TIME
                        // ============================================================
                        if (!window._serverTimeBase) {
                            // Parse full_datetime dari server
                            const serverDate = new Date(result.data.full_datetime);
                            if (!isNaN(serverDate.getTime())) {
                                window._serverTimeBase = serverDate;
                            } else {
                                // Fallback: gunakan waktu saat ini + selisih waktu
                                const localNow = new Date();
                                const serverTime = result.data.full_datetime;
                                const serverDateObj = new Date(serverTime);
                                if (!isNaN(serverDateObj.getTime())) {
                                    window._serverTimeBase = serverDateObj;
                                } else {
                                    window._serverTimeBase = new Date(localNow);
                                }
                            }

                            // ============================================================
                            // 4. START INTERVAL UPDATE PER DETIK
                            // ============================================================
                            if (!window._clockInterval) {
                                window._clockInterval = setInterval(function() {
                                    if (window._serverTimeBase) {
                                        // Tambah 1 detik
                                        window._serverTimeBase.setSeconds(window._serverTimeBase.getSeconds() + 1);

                                        // Format waktu
                                        const h = String(window._serverTimeBase.getHours()).padStart(2, '0');
                                        const m = String(window._serverTimeBase.getMinutes()).padStart(2, '0');
                                        const s = String(window._serverTimeBase.getSeconds()).padStart(2, '0');

                                        // Update display
                                        clockEl.textContent = h + ':' + m + ':' + s;
                                    }
                                }, 1000);
                            }
                        }
                    } else {
                        // Response sukses tapi data tidak valid
                        console.warn('Server time response invalid:', result);
                        handleFallback(clockEl);
                    }
                })
                .catch(function(err) {
                    // ============================================================
                    // 5. HANDLE ERROR / FALLBACK
                    // ============================================================
                    console.warn('Gagal ambil waktu server:', err);
                    handleFallback(clockEl);
                });
        }

        /**
         * Handle fallback jika server time gagal
         * Tampilkan placeholder dengan indikator error
         * 
         * @param {HTMLElement} clockEl - Elemen clock
         */
        function handleFallback(clockEl) {
            // Tampilkan placeholder statis (bukan waktu lokal client)
            // Tujuannya agar user tahu bahwa jam tidak berfungsi
            clockEl.textContent = '--:--:--';
            clockEl.style.color = '#ff2d78'; // Warna merah sebagai indikator error
            clockEl.title = '⚠️ Gagal mengambil waktu server';

            // Opsional: log ke console untuk debugging
            console.warn('⚠️ Jam menggunakan placeholder karena gagal fetch dari server');
        }

        // ============================================================
        // 6. EKSEKUSI PERTAMA & AUTO-REFRESH
        // ============================================================

        // Fetch pertama
        fetchServerTime();

        // Refresh waktu server setiap 5 menit (sinkronisasi ulang)
        setInterval(fetchServerTime, 300000); // 300.000 ms = 5 menit

        // ============================================================
        // 7. CLEANUP INTERVAL (OPSIONAL)
        // ============================================================
        // Jika menggunakan SPA (Single Page Application), 
        // bersihkan interval saat halaman di-unload untuk mencegah memory leak
        window.addEventListener('beforeunload', function() {
            if (window._clockInterval) {
                clearInterval(window._clockInterval);
                window._clockInterval = null;
            }
        });
    });
</script>

<style>
    .header-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
        height: 60px;
        border-bottom: 1px solid var(--border-color, #e9ecef);
    }

    .header-left,
    .header-right {
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }

    .header-center {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 20px;
    }

    @media (max-width: 768px) {
        .header-center {
            display: none !important;
        }
    }

    #headerClock {
        font-family: 'Inter', 'Courier New', monospace;
        color: var(--text-dark, #212529);
        /* 🔥 PASTIKAN INI ADA */
        transition: color 0.3s ease;
    }

    /* Dark mode support */
    html.app-skin-dark #headerClock {
        color: var(--text-dark, #f8f9fa);
        /* Warna terang di dark mode */
    }

    /* 🔥 TAMBAHKAN INI UNTUK BORDER DI DARK MODE */
    html.app-skin-dark .header-center .d-flex .gap-2 {
        border-right-color: var(--border-color, #444) !important;
    }
</style>