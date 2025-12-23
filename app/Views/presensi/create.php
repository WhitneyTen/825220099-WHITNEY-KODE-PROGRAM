<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
// Helper untuk flash messages
$success = session()->getFlashdata('success');
$errors  = session()->getFlashdata('errors') ?? [];
?>

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12 col-xxl-10 mx-auto">

      <!-- Header Section -->
      <div class="page-header mb-4">
        <div class="d-flex align-items-center">
          <div class="header-icon me-3">
            <i class="fas fa-file-upload fa-lg"></i>
          </div>
          <div>
            <h1 class="page-title mb-0">UPLOAD PRESENSI CSV</h1>
            <div class="title-underline"></div>
          </div>
        </div>
        <p class="page-subtitle mt-2">Upload file CSV untuk import data presensi karyawan</p>
      </div>

      <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="fas fa-check-circle me-2"></i><?= esc($success) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-circle me-2"></i>
          <strong>Terdapat kesalahan:</strong>
          <ul class="mb-0 mt-2">
            <?php foreach ($errors as $error): ?>
              <li><?= esc($error) ?></li>
            <?php endforeach; ?>
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Upload Card -->
      <div class="card border-0 shadow-sm">
        <div class="card-header-custom">
          <h5 class="mb-0 fw-semibold text-white">
            <i class="fas fa-file-csv me-2"></i>Upload File CSV
          </h5>
        </div>
        <div class="card-body p-4">
          <form action="<?= base_url('presensi/upload') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="mb-4">
              <label class="form-label">
                <i class="fas fa-file-csv me-2"></i>Pilih File CSV
              </label>
              <input type="file" name="file_presensi" class="form-control" accept=".csv" required>
              <small class="text-muted">File harus dalam format .csv, ukuran maksimal 10 MB</small>
            </div>

            <!-- Submit Button -->
            <div class="d-grid">
              <button type="submit" class="btn btn-brand">
                <i class="fas fa-upload me-2"></i>Upload & Proses
              </button>
            </div>
          </form>

          <!-- Info Section -->
          <div class="alert alert-light border mt-4">
            <h6 class="fw-semibold mb-2">
              <i class="fas fa-info-circle me-2"></i>Format CSV
            </h6>
            <ul class="mb-0 small">
              <li>File harus dalam format <strong>.csv</strong></li>
              <li>Ukuran maksimal file: <strong>10 MB</strong></li>
              <li>Format: <code>User ID, Date, Time In, Time Out</code></li>
              <li>1 baris = 1 hari kerja karyawan</li>
              <li>Durasi kerja akan dihitung otomatis dari Time In dan Time Out</li>
            </ul>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?= $this->endSection() ?>