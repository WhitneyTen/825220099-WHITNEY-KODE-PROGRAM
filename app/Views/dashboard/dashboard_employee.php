<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12 col-xxl-10 mx-auto">

            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="d-flex align-items-center">
                    <div class="header-icon me-3">
                        <i class="fas fa-user-circle fa-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title mb-0">DASHBOARD KARYAWAN</h1>
                        <div class="title-underline"></div>
                    </div>
                </div>
                <p class="page-subtitle mt-2">Ringkasan data pribadi karyawan</p>
            </div>

            <!-- Welcome Message -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h4 class="fw-bold mb-0">
                        Selamat Datang, <?php
                                        $nama = trim(($karyawan['namadepan'] ?? '') . ' ' . ($karyawan['namabelakang'] ?? ''));
                                        echo !empty($nama) ? $nama : 'Karyawan';
                                        ?>! </h4>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row g-4">
                <!-- Rekap Tahun Ini -->
                <?php
                $rekap = $rekapTahunan ?? ['hadir' => 0, 'izin' => 0, 'cuti' => 0];
                ?>

                <!-- Card Hadir -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <h6 class="text-muted mb-2 text-uppercase small fw-semibold">Hadir</h6>
                                    <h1 class="mb-0 fw-bold text-success"><?= $rekap['hadir'] ?></h1>
                                    <small class="text-muted">Tahun <?= $tahunIni ?></small>
                                </div>
                                <div class="bg-success bg-opacity-10 rounded-4 p-4">
                                    <i class="fas fa-calendar-check fa-3x text-success"></i>
                                </div>
                            </div>
                            <a href="<?= base_url('presensi/saya') ?>" class="btn btn-sm btn-outline-success w-100 mt-3">
                                <i class="fas fa-arrow-right me-2"></i>Lihat Presensi
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card Izin -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <h6 class="text-muted mb-2 text-uppercase small fw-semibold">Izin</h6>
                                    <h1 class="mb-0 fw-bold text-warning"><?= $rekap['izin'] ?></h1>
                                    <small class="text-muted">Tahun <?= $tahunIni ?></small>
                                </div>
                                <div class="bg-warning bg-opacity-10 rounded-4 p-4">
                                    <i class="fas fa-clipboard-check fa-3x text-warning"></i>
                                </div>
                            </div>
                            <a href="<?= base_url('izin/saya') ?>" class="btn btn-sm btn-outline-warning w-100 mt-3">
                                <i class="fas fa-arrow-right me-2"></i>Lihat Izin
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card Cuti -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <h6 class="text-muted mb-2 text-uppercase small fw-semibold">Cuti</h6>
                                    <h1 class="mb-0 fw-bold text-primary"><?= $rekap['cuti'] ?></h1>
                                    <small class="text-muted">Tahun <?= $tahunIni ?>, Sisa: <?= 12 - $rekap['cuti'] ?> hari</small>
                                </div>
                                <div class="bg-primary bg-opacity-10 rounded-4 p-4">
                                    <i class="fas fa-calendar-times fa-3x text-primary"></i>
                                </div>
                            </div>
                            <a href="<?= base_url('cuti/saya') ?>" class="btn btn-sm btn-outline-primary w-100 mt-3">
                                <i class="fas fa-arrow-right me-2"></i>Lihat Cuti
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>