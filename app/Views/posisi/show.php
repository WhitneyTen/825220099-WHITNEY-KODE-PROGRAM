<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
/** Flash & error helpers */
$success = session()->getFlashdata('success');
$errors  = session()->getFlashdata('errors') ?? [];
?>

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12 col-xxl-10 mx-auto">
      <!-- Header Section -->
      <div class="page-header mb-4">
        <div class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <div class="header-icon me-3">
              <i class="fas fa-eye fa-lg"></i>
            </div>
            <div>
              <h1 class="page-title mb-0">Detail Posisi</h1>
              <div class="title-underline"></div>
            </div>
          </div>
          <div class="d-flex gap-2">
            <a href="<?= base_url('posisi/edit/' . $posisi['id_posisi']) ?>" class="btn btn-warning">
              <i class="fas fa-edit me-2"></i>
              Edit
            </a>
            <a href="<?= base_url('posisi') ?>" class="btn btn-outline-secondary">
              <i class="fas fa-arrow-left me-2"></i>
              Kembali
            </a>
          </div>
        </div>
      </div>

      <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="fas fa-check-circle me-2"></i><?= esc($success) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-circle me-2"></i><?= esc(session()->getFlashdata('error')) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Main Detail Card -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header-custom">
          <h5 class="mb-0 fw-semibold text-white">Informasi Lengkap</h5>
        </div>
        <div class="card-body p-4">
          <div class="row g-4">
            <!-- ID Posisi -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-hashtag me-2"></i>
                  ID Posisi
                </label>
                <div class="detail-value">
                  <span class="fw-bold text-primary">#<?= esc($posisi['id_posisi']) ?></span>
                </div>
              </div>
            </div>

            <!-- Nama Posisi -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-user-tie me-2"></i>
                  Nama Posisi
                </label>
                <div class="detail-value"><?= esc($posisi['nama_posisi']) ?></div>
              </div>
            </div>

            <!-- Level Posisi -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-layer-group me-2"></i>
                  Level
                </label>
                <div class="detail-value">
                  <span class="level-badge"><?= esc($posisi['level_posisi']) ?></span>
                </div>
              </div>
            </div>

            <!-- Gaji Awal -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-money-bill-wave me-2"></i>
                  Gaji Awal
                </label>
                <div class="detail-value">
                  <span class="salary-amount">Rp <?= number_format($posisi['gaji_awal'], 0, ',', '.') ?></span>
                </div>
              </div>
            </div>

            <!-- Jumlah Karyawan Ideal -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-users me-2"></i>
                  Jumlah Karyawan Ideal
                </label>
                <div class="detail-value">
                  <span class="fw-bold text-dark"><?= esc($posisi['jumlah_karyawan_ideal']) ?> orang</span>
                </div>
              </div>
            </div>

            <!-- Karyawan Sekarang -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-user-check me-2"></i>
                  Karyawan Sekarang
                </label>
                <div class="detail-value">
                  <span class="fw-bold text-dark"><?= $karyawanCount ?> orang</span>
                  <?php if ($posisi['status'] === 'terpenuhi'): ?>
                    <span class="ms-2 status-badge success">
                      <i class="fas fa-check-circle me-1"></i>
                      <?= esc($posisi['status_text']) ?>
                    </span>
                  <?php else: ?>
                    <span class="ms-2 status-badge warning">
                      <i class="fas fa-exclamation-circle me-1"></i>
                      <?= esc($posisi['status_text']) ?>
                    </span>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <!-- Deskripsi Posisi -->
            <div class="col-12">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-align-left me-2"></i>
                  Deskripsi Posisi
                </label>
                <div class="detail-value description-box">
                  <?= nl2br(esc($posisi['deskripsi_posisi'])) ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Page-specific Styles -->
<style>
  /* Show page specific styles */
  .level-badge {
    background: linear-gradient(135deg, #16A34A 0%, #10B981 100%);
    color: white;
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
  }
</style>

<?= $this->endSection() ?>