<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12 col-xxl-10 mx-auto">

            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="d-flex align-items-center">
                    <div class="header-icon me-3">
                        <i class="fas fa-chart-line fa-lg"></i>
                    </div>
                    <div>
                        <h1 class="page-title mb-0">DASHBOARD</h1>
                        <div class="title-underline"></div>
                    </div>
                </div>
                <p class="page-subtitle mt-2">Ringkasan sistem informasi Karyawan</p>
            </div>

            <!-- Baris 1: 3 Card -->
            <div class="row g-4 mb-4">
                <!-- Card 1: Total Karyawan -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <h6 class="text-muted mb-2 text-uppercase small fw-semibold">Total Karyawan</h6>
                                    <h1 class="mb-0 fw-bold text-primary"><?= $totalKaryawan ?></h1>
                                    <small class="text-muted">karyawan aktif</small>
                                </div>
                                <div class="bg-primary bg-opacity-10 rounded-4 p-4">
                                    <i class="fas fa-users fa-3x text-primary"></i>
                                </div>
                            </div>
                            <a href="<?= base_url('karyawan') ?>" class="btn btn-sm btn-outline-primary w-100 mt-3">
                                <i class="fas fa-arrow-right me-2"></i>Kelola Karyawan
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Lamaran Bulan Ini -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <h6 class="text-muted mb-2 text-uppercase small fw-semibold">Lamaran Baru</h6>
                                    <h1 class="mb-0 fw-bold text-success"><?= $lamaranBulanIni ?></h1>
                                    <small class="text-muted">bulan ini</small>
                                </div>
                                <div class="bg-success bg-opacity-10 rounded-4 p-4">
                                    <i class="fas fa-file-alt fa-3x text-success"></i>
                                </div>
                            </div>
                            <a href="<?= base_url('lamaran') ?>" class="btn btn-sm btn-outline-success w-100 mt-3">
                                <i class="fas fa-arrow-right me-2"></i>Lihat Lamaran
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Izin Pending -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <h6 class="text-muted mb-2 text-uppercase small fw-semibold">Izin Pending</h6>
                                    <h1 class="mb-0 fw-bold text-warning"><?= $izinPending ?></h1>
                                    <small class="text-muted">perlu diproses</small>
                                </div>
                                <div class="bg-warning bg-opacity-10 rounded-4 p-4">
                                    <i class="fas fa-clock fa-3x text-warning"></i>
                                </div>
                            </div>
                            <a href="<?= base_url('izin') ?>" class="btn btn-sm btn-outline-warning w-100 mt-3">
                                <i class="fas fa-arrow-right me-2"></i>Proses Izin
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Baris 2: 2 Card (Ukuran sama dengan atas) -->
            <div class="row g-4">
                <!-- Card 4: Lowongan Aktif -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <h6 class="text-muted mb-2 text-uppercase small fw-semibold">Lowongan Aktif</h6>
                                    <h1 class="mb-0 fw-bold text-info"><?= $lowonganAktif ?></h1>
                                    <small class="text-muted">posisi dibuka</small>
                                </div>
                                <div class="bg-info bg-opacity-10 rounded-4 p-4">
                                    <i class="fas fa-briefcase fa-3x text-info"></i>
                                </div>
                            </div>
                            <a href="<?= base_url('lowongan') ?>" class="btn btn-sm btn-outline-info w-100 mt-3">
                                <i class="fas fa-arrow-right me-2"></i>Kelola Lowongan
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 5: Akan Pensiun -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <h6 class="text-muted mb-2 text-uppercase small fw-semibold">Akan Pensiun</h6>
                                    <h1 class="mb-0 fw-bold text-danger"><?= $jumlahWillPensiun ?></h1>
                                    <small class="text-muted">dalam 3 bulan ke depan</small>
                                </div>
                                <div class="bg-danger bg-opacity-10 rounded-4 p-4">
                                    <i class="fas fa-birthday-cake fa-3x text-danger"></i>
                                </div>
                            </div>

                            <?php if (!empty($karyawanWillPensiun)): ?>
                                <div class="border-top pt-3 mt-3">
                                    <?php foreach ($karyawanWillPensiun as $kp): ?>
                                        <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded mb-2">
                                            <div>
                                                <span class="fw-semibold"><?= esc($kp['namadepan'] . ' ' . $kp['namabelakang']) ?></span>
                                                <small class="text-muted d-block">#<?= $kp['id'] ?></small>
                                            </div>
                                            <span class="badge bg-danger"><?= $kp['hari_tersisa'] ?> hari</span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-3 text-muted">
                                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                                    <p class="mb-0 small">Tidak ada karyawan yang akan pensiun</p>
                                </div>
                            <?php endif; ?>

                            <a href="<?= base_url('karyawan') ?>" class="btn btn-sm btn-outline-danger w-100 mt-3">
                                <i class="fas fa-arrow-right me-2"></i>Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>