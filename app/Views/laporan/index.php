<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
/** Flash & error helpers */
$success = session()->getFlashdata('success');
$error   = session()->getFlashdata('error');
?>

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
            <h1 class="page-title mb-0">LAPORAN</h1>
            <div class="title-underline"></div>
          </div>
        </div>
        <p class="page-subtitle mt-2">Download laporan presensi, izin, Lamaran dan Rekap Karyawan</p>
      </div>

      <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="fas fa-check-circle me-2"></i><?= esc($success) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-circle me-2"></i><?= esc($error) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Tabs Section -->
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <!-- Nav Tabs -->
          <ul class="nav nav-tabs" id="laporanTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="presensi-tab" data-bs-toggle="tab" data-bs-target="#presensi" type="button">
                <i class="fas fa-calendar-check me-2"></i>Presensi
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="izin-tab" data-bs-toggle="tab" data-bs-target="#izin" type="button">
                <i class="fas fa-clipboard-check me-2"></i>Izin
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="lamaran-tab" data-bs-toggle="tab" data-bs-target="#lamaran" type="button">
                <i class="fas fa-users me-2"></i>Lamaran
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="rekap-tab" data-bs-toggle="tab" data-bs-target="#rekap" type="button">
                <i class="fas fa-user-check me-2"></i>Rekap Karyawan
              </button>
            </li>
          </ul>

          <!-- Tab Content -->
          <div class="tab-content mt-4" id="laporanTabsContent">

            <!-- TAB 1: PRESENSI -->
            <div class="tab-pane fade show active" id="presensi" role="tabpanel">
              <div class="row">
                <div class="col-md-8 mx-auto">
                  <div class="text-center mb-4">
                    <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                    <h4 class="fw-bold">Laporan Presensi Karyawan</h4>
                    <p class="text-muted">Download rekap presensi berdasarkan periode tertentu</p>
                  </div>

                  <form action="<?= base_url('laporan/download-presensi') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="card border-0 bg-light">
                      <div class="card-body">
                        <div class="row g-3">
                          <!-- Filter Bulan -->
                          <div class="col-md-6">
                            <label class="form-label fw-bold">Bulan</label>
                            <select name="bulan" class="form-select" required>
                              <option value="">Pilih Bulan</option>
                              <option value="1">Januari</option>
                              <option value="2">Februari</option>
                              <option value="3">Maret</option>
                              <option value="4">April</option>
                              <option value="5">Mei</option>
                              <option value="6">Juni</option>
                              <option value="7">Juli</option>
                              <option value="8">Agustus</option>
                              <option value="9">September</option>
                              <option value="10">Oktober</option>
                              <option value="11">November</option>
                              <option value="12">Desember</option>
                            </select>
                          </div>

                          <!-- Filter Tahun -->
                          <div class="col-md-6">
                            <label class="form-label fw-bold">Tahun</label>
                            <select name="tahun" class="form-select" required>
                              <option value="">Pilih Tahun</option>
                              <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                                <option value="<?= $y ?>"><?= $y ?></option>
                              <?php endfor; ?>
                            </select>
                          </div>
                        </div>

                        <!-- Info -->
                        <div class="alert alert-info mt-3 mb-0">
                          <i class="fas fa-info-circle me-2"></i>
                          <small>File akan didownload dalam format CSV (Excel)</small>
                        </div>
                      </div>
                    </div>

                    <!-- Button Download -->
                    <div class="text-center mt-4">
                      <button type="submit" class="btn btn-brand">
                        <i class="fas fa-download me-2"></i>Download Laporan Presensi
                      </button>
                    </div>
                  </form>
                </div>
              </div>
            </div>

            <!-- TAB 2: IZIN -->
            <div class="tab-pane fade" id="izin" role="tabpanel">
              <div class="row">
                <div class="col-md-8 mx-auto">
                  <div class="text-center mb-4">
                    <i class="fas fa-clipboard-check fa-3x text-success mb-3"></i>
                    <h4 class="fw-bold">Laporan Izin Karyawan</h4>
                    <p class="text-muted">Download rekap izin berdasarkan periode tertentu</p>
                  </div>

                  <form action="<?= base_url('laporan/download-izin') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="card border-0 bg-light">
                      <div class="card-body">
                        <div class="row g-3">
                          <!-- Filter Bulan -->
                          <div class="col-md-6">
                            <label class="form-label fw-bold">Bulan</label>
                            <select name="bulan" class="form-select" required>
                              <option value="">Pilih Bulan</option>
                              <option value="1">Januari</option>
                              <option value="2">Februari</option>
                              <option value="3">Maret</option>
                              <option value="4">April</option>
                              <option value="5">Mei</option>
                              <option value="6">Juni</option>
                              <option value="7">Juli</option>
                              <option value="8">Agustus</option>
                              <option value="9">September</option>
                              <option value="10">Oktober</option>
                              <option value="11">November</option>
                              <option value="12">Desember</option>
                            </select>
                          </div>

                          <!-- Filter Tahun -->
                          <div class="col-md-6">
                            <label class="form-label fw-bold">Tahun</label>
                            <select name="tahun" class="form-select" required>
                              <option value="">Pilih Tahun</option>
                              <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                                <option value="<?= $y ?>"><?= $y ?></option>
                              <?php endfor; ?>
                            </select>
                          </div>
                        </div>

                        <!-- Info -->
                        <div class="alert alert-info mt-3 mb-0">
                          <i class="fas fa-info-circle me-2"></i>
                          <small>File akan didownload dalam format CSV (Excel)</small>
                        </div>
                      </div>
                    </div>

                    <!-- Button Download -->
                    <div class="text-center mt-4">
                      <button type="submit" class="btn btn-brand">
                        <i class="fas fa-download me-2"></i>Download Laporan Izin
                      </button>
                    </div>
                  </form>
                </div>
              </div>
            </div>

            <!-- TAB 3: LAMARAN -->
            <div class="tab-pane fade" id="lamaran" role="tabpanel">
              <div class="row">
                <div class="col-md-8 mx-auto">
                  <div class="text-center mb-4">
                    <i class="fas fa-users fa-3x text-warning mb-3"></i>
                    <h4 class="fw-bold">Laporan Lamaran</h4>
                    <p class="text-muted">Download data lamaran dan kandidat</p>
                  </div>

                  <form action="<?= base_url('laporan/download-lamaran') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="card border-0 bg-light">
                      <div class="card-body">
                        <div class="row g-3">
                          <!-- Filter Tahun -->
                          <div class="col-md-12">
                            <label class="form-label fw-bold">Tahun</label>
                            <select name="tahun" class="form-select" required>
                              <option value="">Pilih Tahun</option>
                              <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                                <option value="<?= $y ?>"><?= $y ?></option>
                              <?php endfor; ?>
                            </select>
                          </div>
                        </div>

                        <!-- Info -->
                        <div class="alert alert-info mt-3 mb-0">
                          <i class="fas fa-info-circle me-2"></i>
                          <small>Laporan berisi data Lamaran</small>
                        </div>
                      </div>
                    </div>

                    <!-- Button Download -->
                    <div class="text-center mt-4">
                      <button type="submit" class="btn btn-brand">
                        <i class="fas fa-download me-2"></i>Download Laporan Lamaran
                      </button>
                    </div>
                  </form>
                </div>
              </div>
            </div>

            <!-- TAB 4: REKAP KARYAWAN -->
            <div class="tab-pane fade" id="rekap" role="tabpanel">
              <div class="row">
                <div class="col-md-10 mx-auto">
                  <div class="text-center mb-4">
                    <i class="fas fa-user-check fa-3x text-info mb-3"></i>
                    <h4 class="fw-bold">Rekap Presensi Karyawan</h4>
                    <p class="text-muted">Download rekap hadir, izin, dan cuti per karyawan</p>
                  </div>

                  <form action="<?= base_url('laporan/download-rekap-karyawan') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="card border-0 bg-light">
                      <div class="card-body">
                        <div class="row g-3 mb-3">
                          <!-- Filter Bulan -->
                          <div class="col-md-6">
                            <label class="form-label fw-bold">Bulan</label>
                            <select name="bulan" class="form-select" required>
                              <option value="">Pilih Bulan</option>
                              <option value="1">Januari</option>
                              <option value="2">Februari</option>
                              <option value="3">Maret</option>
                              <option value="4">April</option>
                              <option value="5">Mei</option>
                              <option value="6">Juni</option>
                              <option value="7">Juli</option>
                              <option value="8">Agustus</option>
                              <option value="9">September</option>
                              <option value="10">Oktober</option>
                              <option value="11">November</option>
                              <option value="12">Desember</option>
                            </select>
                          </div>

                          <!-- Filter Tahun -->
                          <div class="col-md-6">
                            <label class="form-label fw-bold">Tahun</label>
                            <select name="tahun" class="form-select" required>
                              <option value="">Pilih Tahun</option>
                              <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                                <option value="<?= $y ?>"><?= $y ?></option>
                              <?php endfor; ?>
                            </select>
                          </div>
                        </div>

                        <!-- Pilih Karyawan -->
                        <div class="mb-3">
                          <label class="form-label fw-bold">Pilih Karyawan</label>
                          <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="selectAll" onchange="toggleAll(this)">
                            <label class="form-check-label" for="selectAll">
                              <strong>Pilih Semua</strong>
                            </label>
                          </div>
                          <div style="max-height: 300px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; background: white;">
                            <?php foreach ($karyawan as $k): ?>
                              <div class="form-check">
                                <input class="form-check-input karyawan-checkbox"
                                  type="checkbox"
                                  name="karyawan_ids[]"
                                  value="<?= $k['id'] ?>"
                                  id="karyawan_<?= $k['id'] ?>"
                                  checked>
                                <label class="form-check-label" for="karyawan_<?= $k['id'] ?>">
                                  <?= esc($k['namadepan'] . ' ' . $k['namabelakang']) ?>
                                </label>
                              </div>
                            <?php endforeach; ?>
                          </div>
                          <small class="text-muted">Kosongkan semua untuk memilih semua karyawan</small>
                        </div>

                        <!-- Info -->
                        <div class="alert alert-info mt-3 mb-0">
                          <i class="fas fa-info-circle me-2"></i>
                          <small>File akan didownload dalam format CSV (Excel)</small>
                        </div>
                      </div>
                    </div>

                    <!-- Button Download -->
                    <div class="text-center mt-4">
                      <button type="submit" class="btn btn-brand">
                        <i class="fas fa-download me-2"></i>Download Rekap Karyawan
                      </button>
                    </div>
                  </form>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Script untuk toggle checkbox -->
<script>
  function toggleAll(checkbox) {
    const checkboxes = document.querySelectorAll('.karyawan-checkbox');
    checkboxes.forEach(cb => {
      cb.checked = checkbox.checked;
    });
  }
</script>

<!-- Page Styles -->
<style>
  .nav-tabs .nav-link {
    color: #6c757d;
    border: none;
    border-bottom: 3px solid transparent;
    font-weight: 500;
  }

  .nav-tabs .nav-link:hover {
    border-bottom: 3px solid #dee2e6;
  }

  .nav-tabs .nav-link.active {
    color: #0d6efd;
    border-bottom: 3px solid #0d6efd;
    background: none;
  }
</style>

<?= $this->endSection() ?>