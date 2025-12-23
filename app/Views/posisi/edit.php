<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
/** Flash & error helpers */
$success = session()->getFlashdata('success');
$errors  = session()->getFlashdata('errors') ?? [];

/** Helper function untuk error class */
function hasError($errors, $fieldName)
{
  return isset($errors[$fieldName]) ? 'is-invalid' : '';
}
?>

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12 col-xxl-10 mx-auto">
      <!-- Header Section -->
      <div class="page-header warning-theme mb-4">
        <div class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <div class="header-icon me-3">
              <i class="fas fa-edit fa-lg"></i>
            </div>
            <div>
              <h1 class="page-title mb-0">Edit Posisi</h1>
              <div class="title-underline"></div>
            </div>
          </div>
          <a href="<?= base_url('posisi') ?>" class="btn btn-outline-light">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
          </a>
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

      <div class="card border-0 shadow-sm">
        <div class="card-header-custom">
          <h5 class="mb-0 fw-semibold text-white">Form Edit Posisi</h5>
        </div>
        <div class="card-body p-4">
          <form action="<?= base_url('posisi/update/' . $posisi['id_posisi']) ?>" method="post" novalidate class="needs-validation">
            <?= csrf_field() ?>

            <div class="row g-4">
              <!-- Nama Posisi -->
              <div class="col-md-6">
                <label for="nama_posisi" class="form-label">
                  <i class="fas fa-user-tie me-2"></i>
                  Nama Posisi <span class="text-danger">*</span>
                </label>
                <input id="nama_posisi" type="text" name="nama_posisi"
                  class="form-control <?= hasError($errors, 'nama_posisi') ?>"
                  placeholder="Contoh: Manager HRD"
                  value="<?= old('nama_posisi', $posisi['nama_posisi']) ?>">
                <div class="invalid-feedback"><?= $errors['nama_posisi'] ?? '' ?></div>
              </div>

              <!-- Level Posisi -->
              <div class="col-md-4">
                <label for="level_posisi" class="form-label">
                  <i class="fas fa-layer-group me-2"></i>
                  Level <span class="text-danger">*</span>
                </label>
                <select id="level_posisi" name="level_posisi" class="form-select <?= hasError($errors, 'level_posisi') ?>">
                  <option value="">-- Pilih Level --</option>
                  <option value="Staff" <?= old('level_posisi', $posisi['level_posisi']) === 'Staff' ? 'selected' : '' ?>>Staff</option>
                  <option value="Manager" <?= old('level_posisi', $posisi['level_posisi']) === 'Manager' ? 'selected' : '' ?>>Manager</option>
                </select>
                <div class="invalid-feedback"><?= $errors['level_posisi'] ?? '' ?></div>
              </div>

              <!-- Gaji Awal -->
              <div class="col-md-4">
                <label for="gaji_awal" class="form-label">
                  <i class="fas fa-money-bill-wave me-2"></i>
                  Gaji Awal <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text">Rp</span>
                  <input id="gaji_awal" type="number" name="gaji_awal" inputmode="numeric" min="0" step="100000"
                    class="form-control <?= hasError($errors, 'gaji_awal') ?>"
                    placeholder="5000000"
                    value="<?= old('gaji_awal', $posisi['gaji_awal']) ?>">
                </div>
                <div class="invalid-feedback"><?= $errors['gaji_awal'] ?? '' ?></div>
                <small class="text-muted">Masukkan gaji dalam Rupiah</small>
              </div>

              <!-- Jumlah Karyawan Ideal -->
              <div class="col-md-4">
                <label for="jumlah_karyawan_ideal" class="form-label">
                  <i class="fas fa-users me-2"></i>
                  Jumlah Karyawan Ideal <span class="text-danger">*</span>
                </label>
                <input id="jumlah_karyawan_ideal" type="number" name="jumlah_karyawan_ideal" inputmode="numeric" min="0"
                  class="form-control <?= hasError($errors, 'jumlah_karyawan_ideal') ?>"
                  placeholder="5"
                  value="<?= old('jumlah_karyawan_ideal', $posisi['jumlah_karyawan_ideal']) ?>">
                <div class="invalid-feedback"><?= $errors['jumlah_karyawan_ideal'] ?? '' ?></div>
                <small class="text-muted">Jumlah karyawan yang dibutuhkan</small>
              </div>

              <!-- Deskripsi Posisi -->
              <div class="col-12">
                <label for="deskripsi_posisi" class="form-label">
                  <i class="fas fa-align-left me-2"></i>
                  Deskripsi Posisi <span class="text-danger">*</span>
                </label>
                <textarea id="deskripsi_posisi" name="deskripsi_posisi" rows="6"
                  class="form-control <?= hasError($errors, 'deskripsi_posisi') ?>"
                  placeholder="Jelaskan tugas, tanggung jawab, dan kualifikasi yang dibutuhkan untuk posisi ini..."><?= old('deskripsi_posisi', $posisi['deskripsi_posisi']) ?></textarea>
                <div class="invalid-feedback"><?= $errors['deskripsi_posisi'] ?? '' ?></div>
                <small class="text-muted">Minimal 5 karakter</small>
              </div>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-end mt-5 pt-4 border-top">
              <div class="d-flex gap-3">
                <a href="<?= base_url('posisi') ?>" class="btn btn-outline-secondary">
                  <i class="fas fa-times me-2"></i>
                  Batal
                </a>
                <button type="submit" class="btn btn-brand">
                  <i class="fas fa-save me-2"></i>
                  Update Posisi
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Page-specific Styles -->
<style>
  /* Orange theme for edit page */
  .page-header.warning-theme {
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    box-shadow: 0 4px 20px rgba(245, 158, 11, 0.15);
  }
</style>

<?= $this->endSection() ?>