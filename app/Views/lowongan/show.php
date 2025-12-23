<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
/** Flash message helpers */
$success = session()->getFlashdata('success');
$error   = session()->getFlashdata('error');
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
              <h1 class="page-title mb-0">Detail Lowongan</h1>
              <div class="title-underline"></div>
            </div>
          </div>
          <div class="d-flex gap-2">
            <a href="<?= base_url('lowongan/edit/' . $lowongan['id_lowongan']) ?>" class="btn btn-warning">
              <i class="fas fa-edit me-2"></i>
              Edit
            </a>
            <a href="<?= base_url('lowongan') ?>" class="btn btn-outline-secondary">
              <i class="fas fa-arrow-left me-2"></i>
              Kembali
            </a>
          </div>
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
          <h5 class="mb-0 fw-semibold text-white">Informasi Lowongan</h5>
        </div>
        <div class="card-body p-4">
          <div class="row g-4">

            <!-- ID Lowongan -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-hashtag me-2"></i>
                  ID Lowongan
                </label>
                <div class="detail-value"><?= $lowongan['id_lowongan'] ?></div>
              </div>
            </div>

            <!-- Judul Lowongan -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-heading me-2"></i>
                  Judul Lowongan
                </label>
                <div class="detail-value fw-bold text-dark"><?= esc($lowongan['judul_lowongan']) ?></div>
              </div>
            </div>

            <!-- Posisi -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-user-tie me-2"></i>
                  Posisi
                </label>
                <div class="detail-value fw-bold text-dark"><?= esc($lowongan['nama_posisi']) ?></div>
              </div>
            </div>

            <!-- Lokasi Kerja -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-map-marker-alt me-2"></i>
                  Lokasi Kerja
                </label>
                <div class="detail-value"><?= esc($lowongan['lokasi_kerja']) ?></div>
              </div>
            </div>

            <!-- Tanggal Dibuka -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-calendar-check me-2"></i>
                  Tanggal Dibuka
                </label>
                <div class="detail-value"><?= date('d M Y', strtotime($lowongan['tanggal_dibuka'])) ?></div>
              </div>
            </div>

            <!-- Tanggal Ditutup -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-calendar-times me-2"></i>
                  Tanggal Ditutup
                </label>
                <div class="detail-value"><?= date('d M Y', strtotime($lowongan['tanggal_ditutup'])) ?></div>
              </div>
            </div>

            <!-- Status Lowongan -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-toggle-on me-2"></i>
                  Status
                </label>
                <div class="detail-value">
                  <span class="status-badge <?= $lowongan['status_lowongan'] === 'dibuka' ? 'success' : 'secondary' ?>">
                    <?= ucfirst($lowongan['status_lowongan']) ?>
                  </span>
                </div>
              </div>
            </div>

            <!-- Kualifikasi -->
            <div class="col-12">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-clipboard-list me-2"></i>
                  Kualifikasi
                </label>
                <div class="detail-value description-box">
                  <?= nl2br(esc($lowongan['kualifikasi'])) ?>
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