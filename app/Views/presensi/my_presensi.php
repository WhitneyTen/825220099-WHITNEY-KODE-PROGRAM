<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
// Helper untuk flash messages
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
            <i class="fas fa-clipboard-check fa-lg"></i>
          </div>
          <div>
            <h1 class="page-title mb-0">PRESENSI</h1>
            <div class="title-underline"></div>
          </div>
        </div>
        <p class="page-subtitle mt-2">Riwayat presensi Anda</p>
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

      <!-- Search Section -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
          <form method="GET" action="<?= base_url('presensi/saya') ?>">
            <div class="row g-3 align-items-end">
              <div class="col-md-5">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="<?= esc($start_date ?? '') ?>">
              </div>
              <div class="col-md-5">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="<?= esc($end_date ?? '') ?>">
              </div>
              <div class="col-md-2">
                <button type="submit" class="btn btn-brand w-100">
                  <i class="fas fa-search me-2"></i>Cari
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Table Section -->
      <div class="card border-0 shadow-sm">
        <div class="card-header-custom">
          <h5 class="mb-0 fw-semibold text-white">Riwayat Presensi</h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-header-custom">
                <tr>
                  <th>Tanggal</th>
                  <th>Jam Masuk</th>
                  <th>Jam Keluar</th>
                  <th>Durasi Kerja</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($presensi)): ?>
                  <tr>
                    <td colspan="4" class="text-center py-5">
                      <div class="empty-state">
                        <i class="fas fa-clipboard-list fa-4x text-muted mb-4"></i>
                        <h5 class="text-muted mb-2">Tidak ada Riwayat Presensi</h5>
                      </div>
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($presensi as $a): ?>
                    <tr>
                      <td><?= date('d M Y', strtotime($a['tanggal'])) ?></td>
                      <td><?= !empty($a['jam_masuk']) ? date('H:i', strtotime($a['jam_masuk'])) : '-' ?></td>
                      <td><?= !empty($a['jam_keluar']) ? date('H:i', strtotime($a['jam_keluar'])) : '-' ?></td>
                      <td>
                        <?php if (!empty($a['durasi_kerja']) && $a['durasi_kerja'] > 0): ?>
                          <?= number_format($a['durasi_kerja'], 2) ?> jam
                        <?php else: ?>
                          -
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagination Section -->
        <?= view('templates/pagination', ['pager' => $pager ?? null, 'itemName' => 'presensi']) ?>
      </div>

    </div>
  </div>
</div>

<?= $this->endSection() ?>