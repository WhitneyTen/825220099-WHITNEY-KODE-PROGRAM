<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
/** Flash message helpers */
$success = session()->getFlashdata('success');
$error   = session()->getFlashdata('error');

// Helper untuk download surat
helper('upload');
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
              <h1 class="page-title mb-0">Detail Arsip Offboarding</h1>
              <div class="title-underline"></div>
            </div>
          </div>
          <a href="<?= base_url('keluar') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
          </a>
        </div>
      </div>

      <!-- Flash Messages -->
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

      <!-- Main Detail Card -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header-custom">
          <h5 class="mb-0 fw-semibold text-white">Informasi Karyawan Keluar</h5>
        </div>
        <div class="card-body p-4">
          <div class="row g-4">

            <!-- ID Arsip -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-hashtag me-2"></i>
                  ID Arsip
                </label>
                <div class="detail-value"><?= $row['id_keluar'] ?></div>
              </div>
            </div>

            <!-- ID Karyawan -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-id-card me-2"></i>
                  ID Karyawan
                </label>
                <div class="detail-value"><?= esc($row['id_karyawan'] ?? '-') ?></div>
              </div>
            </div>

            <!-- Nama Karyawan -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-user me-2"></i>
                  Nama Karyawan
                </label>
                <div class="detail-value fw-bold text-dark"><?= esc($row['namadepan'] . ' ' . $row['namabelakang']) ?></div>
              </div>
            </div>

            <!-- Jenis Keluar -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-sign-out-alt me-2"></i>
                  Jenis Keluar
                </label>
                <div class="detail-value">
                  <span class="badge <?= $row['badge_class'] ?>"><?= esc($row['status_keluar']) ?></span>
                </div>
              </div>
            </div>

            <!-- Tanggal Keluar -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-calendar me-2"></i>
                  Tanggal Keluar
                </label>
                <div class="detail-value"><?= date('d F Y', strtotime($row['tanggal_keluar'])) ?></div>
              </div>
            </div>


            <!-- Alasan Keluar -->
            <div class="col-12">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-comment me-2"></i>
                  Alasan Keluar
                </label>
                <div class="detail-value">
                  <?php if (!empty($row['alasan_keluar'])): ?>
                    <?= esc($row['alasan_keluar']) ?>
                  <?php else: ?>
                    <span class="text-muted">Tidak ada alasan</span>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <!-- Surat -->
            <div class="col-12">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-file-pdf me-2"></i>
                  Surat Keluar
                </label>
                <div class="detail-value">
                  <?php if (!empty($row['surat'])): ?>
                    <a href="<?= base_url('keluar/download-surat/' . $row['id_keluar']) ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                      <i class="fas fa-download me-2"></i>
                      Download Surat
                    </a>
                  <?php else: ?>
                    <span class="text-muted">Tidak ada surat</span>
                  <?php endif; ?>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?= $this->endSection() ?>

