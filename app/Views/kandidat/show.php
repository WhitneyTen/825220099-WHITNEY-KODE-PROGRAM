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
              <h1 class="page-title mb-0">Detail Kandidat</h1>
              <div class="title-underline"></div>
            </div>
          </div>
          <div class="d-flex gap-2">
            <a href="<?= base_url('kandidat/edit/' . $kandidat['id_kandidat']) ?>" class="btn btn-warning">
              <i class="fas fa-edit me-2"></i>
              Edit
            </a>
            <a href="<?= base_url('kandidat') ?>" class="btn btn-outline-secondary">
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
            <!-- Nama Lengkap -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-user me-2"></i>
                  Nama Lengkap
                </label>
                <div class="detail-value"><?= esc($kandidat['namadepan'] . ' ' . $kandidat['namabelakang']) ?></div>
              </div>
            </div>

            <!-- Jenis Kelamin -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-venus-mars me-2"></i>
                  Jenis Kelamin
                </label>
                <div class="detail-value"><?= esc($kandidat['jenis_kelamin']) ?></div>
              </div>
            </div>

            <!-- Tanggal Lahir -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-birthday-cake me-2"></i>
                  Tanggal Lahir
                </label>
                <div class="detail-value">
                  <?= esc($kandidat['tanggal_lahir_formatted']) ?>
                </div>
              </div>
            </div>

            <!-- Email -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-envelope me-2"></i>
                  Email
                </label>
                <div class="detail-value"><?= esc($kandidat['email']) ?></div>
              </div>
            </div>

            <!-- Telepon -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-phone me-2"></i>
                  Telepon
                </label>
                <div class="detail-value"><?= esc($kandidat['telepon']) ?></div>
              </div>
            </div>

            <!-- Domisili -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-map-marker-alt me-2"></i>
                  Domisili
                </label>
                <div class="detail-value"><?= esc($kandidat['domisili']) ?></div>
              </div>
            </div>

            <!-- Pendidikan Terakhir -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-graduation-cap me-2"></i>
                  Pendidikan Terakhir
                </label>
                <div class="detail-value"><?= esc($kandidat['pendidikan_terakhir']) ?></div>
              </div>
            </div>

            <!-- Sumber Rekrutmen -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-users me-2"></i>
                  Sumber Rekrutmen
                </label>
                <div class="detail-value"><?= esc($kandidat['sumber_rekrutmen']) ?></div>
              </div>
            </div>

            <!-- Keahlian -->
            <div class="col-12">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-star me-2"></i>
                  Keahlian
                </label>
                <div class="detail-value description-box">
                  <?= nl2br(esc($kandidat['keahlian'])) ?>
                </div>
              </div>
            </div>

            <!-- Pengalaman Kerja -->
            <div class="col-12">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-briefcase me-2"></i>
                  Pengalaman Kerja
                </label>
                <div class="detail-value description-box">
                  <?= nl2br(esc($kandidat['pengalaman_kerja'])) ?>
                </div>
              </div>
            </div>

            <!-- Dokumen CV -->
            <div class="col-12">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-file-pdf me-2"></i>
                  Dokumen CV
                </label>
                <div class="detail-value">
                  <?php if (!empty($kandidat['dokumen_cv'])): ?>
                    <a href="<?= base_url('kandidat/download-cv/' . $kandidat['dokumen_cv']) ?>" 
                       class="btn btn-outline-success" 
                       target="_blank">
                      <i class="fas fa-file-pdf me-2"></i>
                      Lihat CV
                    </a>
                  <?php else: ?>
                    <span class="text-muted">Tidak ada dokumen CV</span>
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

