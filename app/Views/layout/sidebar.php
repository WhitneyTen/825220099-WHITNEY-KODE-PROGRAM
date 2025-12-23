<!-- <div id="sidebar" class="collapse show bg-light vh-100" style="width: 250px;">
    <div class="p-3">
        <h5 class="text-center">HRMS</h5>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="fa-solid fa-tachograph-digital me-2"></i>Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="fa-solid fa-users me-2"></i>Users</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="fa-solid fa-gears me-2"></i>Settings</a>
            </li>
        </ul>
    </div>
</div> -->

<?php
// ==================== DETEKSI ROLE USER ====================
$isHRD = auth()->user()->inGroup('hrd');
$isEmployee = auth()->user()->inGroup('employee');

// ==================== DETEKSI MODE AKTIF (untuk HRD) ====================
$activeMode = session()->get('active_mode');
if ($isHRD && $activeMode === 'employee') {
    // HRD sedang dalam mode employee - tampilkan menu employee
    $isHRD = false;
    $isEmployee = true;
}
?>



<!-- Sidebar -->
<div id="sidebar" style="width:260px; min-width:260px; max-width:260px;">
    <div class="p-3">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="m-0 fw-bold text-brand">APLIKASI BUYMORE</h5>
        </div>

        <a class="btn btn-brand w-100 mb-3 d-flex align-items-center gap-2" href="<?= base_url('dashboard') ?>">
            <i class="fa-solid fa-chart-line"></i> Dashboard
        </a>

        <ul class="nav flex-column sidebar-nav">

            <?php if ($isHRD): ?>
                <!-- ==================== MENU UNTUK HRD ==================== -->

                <!-- Presensi (dropdown) - HRD -->
                <li class="nav-item">
                    <button class="nav-link d-flex align-items-center justify-content-between w-100"
                        data-bs-toggle="collapse" data-bs-target="#menuPresensi" aria-expanded="false">
                        <span class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-calendar-check"></i> Presensi
                        </span>
                        <i class="fa-solid fa-chevron-down chevron"></i>
                    </button>
                    <div id="menuPresensi" class="collapse">
                        <ul class="nav flex-column subnav">
                            <li><a class="subnav-link" href="<?= base_url('presensi') ?>">Daftar Presensi</a></li>
                            <li><a class="subnav-link" href="<?= base_url('presensi/create') ?>">Input Presensi</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Izin - HRD -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="<?= base_url('izin') ?>">
                        <i class="fa-solid fa-clipboard-check"></i> Izin
                    </a>
                </li>


                <!-- Cuti - HRD -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="<?= base_url('cuti') ?>">
                        <i class="fa-solid fa-clipboard-check"></i> Cuti
                    </a>
                </li>

                <!-- Karyawan - HRD -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="<?= base_url('karyawan') ?>">
                        <i class="fa-solid fa-user-tie"></i> Karyawan
                    </a>
                </li>

                <!-- Kandidat - HRD -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="<?= base_url('kandidat') ?>">
                        <i class="fa-solid fa-user-check"></i> Kandidat
                    </a>
                </li>

                <!-- Lamaran - HRD -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="<?= base_url('lamaran') ?>">
                        <i class="fa-solid fa-envelope-open-text"></i> Lamaran & Rekrutmen
                    </a>
                </li>

                <!-- Posisi - HRD -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="<?= base_url('posisi') ?>">
                        <i class="fa-solid fa-id-badge"></i> Posisi
                    </a>
                </li>

                <!-- Lowongan - HRD -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="<?= base_url('lowongan') ?>">
                        <i class="fa-solid fa-briefcase"></i> Lowongan
                    </a>
                </li>

                <!-- Laporan - HRD -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="<?= base_url('laporan') ?>">
                        <i class="fa-solid fa-chart-line"></i> Laporan
                    </a>
                </li>

                <!-- Offboarding - HRD -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="<?= base_url('keluar') ?>">
                        <i class="fa-solid fa-box-archive"></i> Offboarding
                    </a>
                </li>

            <?php else: ?>
                <!-- ==================== MENU UNTUK EMPLOYEE ==================== -->

                <!-- Presensi Saya - Employee -->
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="<?= base_url('presensi/saya') ?>">
                        <i class="fa-solid fa-calendar-check"></i> Presensi
                    </a>
                </li>

                <!-- Izin Saya (dropdown) - Employee -->
                <li class="nav-item">
                    <button class="nav-link d-flex align-items-center justify-content-between w-100"
                        data-bs-toggle="collapse" data-bs-target="#menuIzin" aria-expanded="false">
                        <span class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-clipboard-check"></i> Izin
                        </span>
                        <i class="fa-solid fa-chevron-down chevron"></i>
                    </button>
                    <div id="menuIzin" class="collapse">
                        <ul class="nav flex-column subnav">
                            <li><a class="subnav-link" href="<?= base_url('izin/saya') ?>">Riwayat Izin</a></li>
                            <li><a class="subnav-link" href="<?= base_url('izin/create') ?>">Pengajuan Izin</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Cuti Saya (dropdown) - Employee -->
                <li class="nav-item">
                    <button class="nav-link d-flex align-items-center justify-content-between w-100"
                        data-bs-toggle="collapse" data-bs-target="#menuCuti" aria-expanded="false">
                        <span class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-clipboard-check"></i> Cuti
                        </span>
                        <i class="fa-solid fa-chevron-down chevron"></i>
                    </button>
                    <div id="menuCuti" class="collapse">
                        <ul class="nav flex-column subnav">
                            <li><a class="subnav-link" href="<?= base_url('cuti/saya') ?>">Riwayat Cuti</a></li>
                            <li><a class="subnav-link" href="<?= base_url('cuti/create') ?>">Pengajuan Cuti</a></li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>

            <?php if (auth()->user()->inGroup('hrd') && $activeMode !== 'employee'): ?>
                <!-- Button Switch ke Mode Karyawan untuk HRD -->
                <a class="btn btn-brand w-100 mt-3 d-flex align-items-center gap-2" href="<?= base_url('dashboard/switch-mode/employee') ?>">
                    <i class="fa-solid fa-user"></i> Mode Karyawan
                </a>
            <?php endif; ?>

            <?php if (auth()->user()->inGroup('hrd') && $activeMode === 'employee'): ?>
                <!-- Button Kembali ke Mode HRD -->
                <a class="btn btn-brand w-100 mt-3 d-flex align-items-center gap-2" href="<?= base_url('dashboard/switch-mode/hrd') ?>">
                    <i class="fa-solid fa-user-tie"></i> Kembali ke Mode HRD
                </a>
            <?php endif; ?>
        </ul>
    </div>
</div>

<!-- Minimal styles for the palette/hover/active -->
<style>
    :root {
        --brand: #009B4D;
        /* hijau */
        --accent: #FFCC00;
        /* tangerine */
        --ivory: #FAF5E9;
        /* putih gading */
        --ink: #1c1c1c;
    }

    /* Pastikan body dan html juga memiliki background */
    html,
    body {
        height: 100%;
        background: var(--ivory);
    }

    .bg-ivory {
        background-color: var(--ivory);

        /* supaya warnanya sampai bawah layar */
    }

    #sidebar {

        min-height: 100vh;
        /* buat tinggi sidebar penuh */
        background: var(--ivory);
        /* warna latar sidebar */
        border-right: 2px solid var(--brand);
    }


    .text-brand {
        color: var(--brand);
    }

    */ .btn-brand {
        background: var(--brand);
        color: #fff;
        border: 0;
        border-radius: 14px;
        padding: .9rem 1rem;
        box-shadow: 0 10px 18px rgba(0, 155, 77, .18);
    }

    .btn-brand:hover {
        filter: brightness(0.95);
        color: #fff;
    }

    .sidebar-nav .nav-link {
        color: var(--ink);
        padding: .65rem .9rem;
        border-radius: 10px;
        transition: .2s ease;
    }

    .sidebar-nav .nav-link:hover {
        background: rgba(0, 155, 77, .08);
        color: var(--brand);
    }

    .sidebar-nav .nav-item+.nav-item {
        margin-top: .25rem;
    }

    /* Submenu */
    .subnav {
        margin: .25rem 0 .6rem 2.15rem;
        border-left: 3px solid var(--accent);
        padding-left: .75rem;
    }

    .subnav-link {
        display: block;
        padding: .45rem .2rem;
        border-radius: 8px;
        color: #333;
        text-decoration: none;
    }

    .subnav-link:hover {
        background: rgba(255, 204, 0, .18);
        color: #000;
    }

    /* Chevron rotate on open */
    button[aria-expanded="true"] .chevron {
        transform: rotate(180deg);
        color: var(--accent);
    }

    .chevron {
        transition: transform .2s ease;
    }

    /* Active state helper (optional add .active on current page link) */
    .nav-link.active,
    .subnav-link.active {
        background: rgba(0, 155, 77, .15);
        color: var(--brand) !important;
        font-weight: 600;
        box-shadow: inset 0 0 0 1px rgba(0, 155, 77, .35);
    }
</style>

<!-- Optional helper: auto-open dropdown if one of its links is active -->
<script>
    document.querySelectorAll('#sidebar .collapse').forEach(c => {
        const hasActive = c.querySelector('.active');
        if (hasActive) {
            const bsCollapse = new bootstrap.Collapse(c, {
                toggle: false
            });
            bsCollapse.show();
            c.previousElementSibling?.setAttribute('aria-expanded', 'true');
        }
    });
</script>