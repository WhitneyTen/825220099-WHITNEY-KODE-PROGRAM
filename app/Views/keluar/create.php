<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
/** Flash & error helpers */
$success = session()->getFlashdata('success');
$errors  = session()->getFlashdata('errors') ?? [];
$error   = session()->getFlashdata('error');

// Helper function untuk cek apakah field punya error
function hasError($errors, $fieldName)
{
    if (isset($errors[$fieldName])) {
        return 'is-invalid';
    }
    return '';
}
?>

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12 col-xxl-10 mx-auto">
      <!-- Header Section -->
      <div class="page-header mb-4">
        <div class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <div class="header-icon me-3">
              <i class="fas fa-box-archive fa-lg"></i>
            </div>
            <div>
              <h1 class="page-title mb-0">PROSES KELUAR KARYAWAN</h1>
              <div class="title-underline"></div>
            </div>
          </div>
          <a href="<?= base_url('karyawan') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
          </a>
        </div>
        <p class="page-subtitle mt-2">Catat proses karyawan keluar dari perusahaan</p>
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

      <!-- Validation Errors -->
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-circle me-2"></i>
          <strong>Validasi Gagal:</strong>
          <ul class="mb-0 mt-2">
            <?php foreach ($errors as $field => $error): ?>
              <li><?= esc($error) ?></li>
            <?php endforeach; ?>
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Info Karyawan -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <i class="fas fa-user-circle fa-3x text-primary"></i>
            </div>
            <div class="flex-grow-1 ms-3">
              <h5 class="mb-1"><?= esc($karyawan['namadepan'] . ' ' . $karyawan['namabelakang']) ?></h5>
              <p class="text-muted mb-1">NIK: <?= esc($karyawan['NIK']) ?> | ID: <?= esc($karyawan['id'] ?? '-') ?></p>
              <span class="badge bg-primary"><?= esc($karyawan['username']) ?></span>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Proses Keluar -->
      <div class="card border-0 shadow-sm">
        <div class="card-header-custom">
          <h5 class="mb-0 fw-semibold text-white">Form Proses Keluar</h5>
        </div>
        <div class="card-body p-4">
          <form action="<?= base_url('keluar/store/' . $karyawan['id']) ?>" method="post" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>

            <div class="row g-4">
              <!-- Jenis Keluar -->
              <div class="col-12 col-md-6">
                <label for="status_keluar" class="form-label">
                  <i class="fas fa-sign-out-alt me-2"></i>
                  Jenis Keluar <span class="text-danger">*</span>
                </label>
                <select id="status_keluar" name="status_keluar" class="form-select <?= hasError($errors, 'status_keluar') ?>" required>
                  <option value="">-- Pilih Jenis Keluar --</option>
                  <option value="RESIGN" <?= old('status_keluar') == 'RESIGN' ? 'selected' : '' ?>>Resign (Pengunduran Diri)</option>
                  <option value="PHK" <?= old('status_keluar') == 'PHK' ? 'selected' : '' ?>>PHK (Pemutusan Hubungan Kerja)</option>
                  <option value="PENSIUN" <?= old('status_keluar') == 'PENSIUN' ? 'selected' : '' ?>>Pensiun</option>
                </select>
                <div class="invalid-feedback"><?= $errors['status_keluar'] ?? '' ?></div>
                <small class="text-muted">Pilih jenis keluar karyawan</small>
              </div>

              <!-- Tanggal Keluar -->
              <div class="col-12 col-md-6">
                <label for="tanggal_keluar" class="form-label">
                  <i class="fas fa-calendar me-2"></i>
                  Tanggal Keluar
                </label>
                <input id="tanggal_keluar" type="date" name="tanggal_keluar"
                  class="form-control <?= hasError($errors, 'tanggal_keluar') ?>"
                  value="<?= old('tanggal_keluar', date('Y-m-d')) ?>">
                <div class="invalid-feedback"><?= $errors['tanggal_keluar'] ?? '' ?></div>
                <small class="text-muted">Tanggal efektif karyawan keluar</small>
              </div>

              <!-- Alasan Keluar -->
              <div class="col-12">
                <label for="alasan_keluar" class="form-label">
                  <i class="fas fa-comment me-2"></i>
                  Alasan Keluar
                </label>
                <textarea id="alasan_keluar" name="alasan_keluar" rows="4"
                  class="form-control <?= hasError($errors, 'alasan_keluar') ?>"
                  placeholder="Jelaskan alasan karyawan keluar..."><?= old('alasan_keluar') ?></textarea>
                <div class="invalid-feedback"><?= $errors['alasan_keluar'] ?? '' ?></div>
                <small class="text-muted">Opsional: Tuliskan alasan keluar karyawan</small>
              </div>

              <!-- Upload Surat -->
              <div class="col-12">
                <label for="surat" class="form-label">
                  <i class="fas fa-file-pdf me-2"></i>
                  Upload Surat
                </label>
                <input id="surat" type="file" name="surat" accept=".pdf,.jpg,.jpeg,.png"
                  class="form-control <?= hasError($errors, 'surat') ?>">
                <div class="invalid-feedback"><?= $errors['surat'] ?? '' ?></div>
                <small class="text-muted">Opsional: Surat resign/PHK/pensiun (PDF, JPG, PNG maks. 2MB)</small>
              </div>
            </div>

            <!-- Info Warning -->
            <div class="alert alert-warning mt-4">
              <i class="fas fa-exclamation-triangle me-2"></i>
              <strong>Peringatan:</strong> Status karyawan akan otomatis berubah menjadi "Non-aktif" (untuk Resign/PHK) atau "Pensiun" setelah proses ini disimpan.
            </div>

            <!-- Submit Buttons -->
            <div class="d-flex justify-content-end gap-2 mt-4">
              <a href="<?= base_url('karyawan') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-times me-2"></i>
                Batal
              </a>
              <button type="submit" class="btn btn-brand">
                <i class="fas fa-save me-2"></i>
                Simpan Proses Keluar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

