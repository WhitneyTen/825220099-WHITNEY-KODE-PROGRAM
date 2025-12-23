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
      <div class="page-header mb-4">
        <div class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <div class="header-icon me-3">
              <i class="fas fa-plus fa-lg"></i>
            </div>
            <div>
              <h1 class="page-title mb-0">TAMBAH LOWONGAN BARU</h1>
              <div class="title-underline"></div>
            </div>
          </div>
          <a href="<?= base_url('lowongan') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
          </a>
        </div>
        <p class="page-subtitle mt-2">Buat lowongan pekerjaan baru untuk menarik kandidat</p>
      </div>

      <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="fas fa-check-circle me-2"></i><?= esc($success) ?>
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

      <div class="card border-0 shadow-sm">
        <div class="card-header-custom">
          <h5 class="mb-0 fw-semibold text-white">Form Tambah Lowongan</h5>
        </div>
        <div class="card-body p-4">
          <form action="<?= base_url('lowongan/store') ?>" method="post" novalidate class="needs-validation">
            <?= csrf_field() ?>

            <div class="row g-4">
              <!-- Posisi -->
              <div class="col-12 col-md-6">
                <label for="id_posisi" class="form-label">
                  <i class="fas fa-user-tie me-2"></i>
                  Posisi <span class="text-danger">*</span>
                </label>
                <select id="id_posisi" name="id_posisi" class="form-select <?= hasError($errors, 'id_posisi') ?>">
                  <option value="">-- Pilih Posisi --</option>
                  <?php foreach ($posisiList as $posisi): ?>
                    <option value="<?= $posisi['id_posisi'] ?>" <?= old('id_posisi') == $posisi['id_posisi'] ? 'selected' : '' ?>>
                      <?= esc($posisi['nama_posisi']) ?> (<?= esc($posisi['level_posisi']) ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
                <div class="invalid-feedback"><?= $errors['id_posisi'] ?? '' ?></div>
              </div>

              <!-- Judul Lowongan -->
              <div class="col-12 col-md-6">
                <label for="judul_lowongan" class="form-label">
                  <i class="fas fa-heading me-2"></i>
                  Judul Lowongan <span class="text-danger">*</span>
                </label>
                <input id="judul_lowongan" type="text" name="judul_lowongan"
                  class="form-control <?= hasError($errors, 'judul_lowongan') ?>"
                  placeholder="Contoh: Rekrutmen Manager HRD - Jakarta" value="<?= old('judul_lowongan') ?>">
                <div class="invalid-feedback"><?= $errors['judul_lowongan'] ?? '' ?></div>
                <small class="text-muted">Minimal 5 karakter</small>
              </div>



              <!-- Tanggal Dibuka -->
              <div class="col-12 col-md-6">
                <label for="tanggal_dibuka" class="form-label">
                  <i class="fas fa-calendar-check me-2"></i>
                  Tanggal Dibuka <span class="text-danger">*</span>
                </label>
                <input id="tanggal_dibuka" type="date" name="tanggal_dibuka"
                  class="form-control <?= hasError($errors, 'tanggal_dibuka') ?>"
                  value="<?= old('tanggal_dibuka', date('Y-m-d')) ?>">
                <div class="invalid-feedback"><?= $errors['tanggal_dibuka'] ?? '' ?></div>
              </div>

              <!-- Tanggal Ditutup -->
              <div class="col-12 col-md-6">
                <label for="tanggal_ditutup" class="form-label">
                  <i class="fas fa-calendar-times me-2"></i>
                  Tanggal Ditutup <span class="text-danger">*</span>
                </label>
                <input id="tanggal_ditutup" type="date" name="tanggal_ditutup"
                  class="form-control <?= hasError($errors, 'tanggal_ditutup') ?>"
                  value="<?= old('tanggal_ditutup') ?>">
                <div class="invalid-feedback"><?= $errors['tanggal_ditutup'] ?? '' ?></div>
              </div>

              <!-- Lokasi Kerja -->
              <div class="col-12 col-md-6">
                <label for="lokasi_kerja" class="form-label">
                  <i class="fas fa-map-marker-alt me-2"></i>
                  Lokasi Kerja <span class="text-danger">*</span>
                </label>
                <input id="lokasi_kerja" type="text" name="lokasi_kerja"
                  class="form-control <?= hasError($errors, 'lokasi_kerja') ?>"
                  placeholder="Jakarta" value="<?= old('lokasi_kerja') ?>">
                <div class="invalid-feedback"><?= $errors['lokasi_kerja'] ?? '' ?></div>
              </div>

              <!-- Status Lowongan - Hidden karena selalu dibuka -->
              <input type="hidden" name="status_lowongan" value="dibuka">

              <!-- Kualifikasi -->
              <div class="col-12">
                <label for="kualifikasi" class="form-label">
                  <i class="fas fa-clipboard-list me-2"></i>
                  Deskripsi Pekerjaan dan Kualifikasi<span class="text-danger">*</span>
                </label>
                <textarea id="kualifikasi" name="kualifikasi" rows="8"
                  class="form-control <?= hasError($errors, 'kualifikasi') ?>"
                  placeholder="Jelaskan kualifikasi yang dibutuhkan untuk posisi ini, seperti:&#10;- Pendidikan minimal S1&#10;- Pengalaman kerja minimal 2 tahun&#10;- Menguasai bahasa Inggris&#10;- dll..."><?= old('kualifikasi') ?></textarea>
                <div class="invalid-feedback"><?= $errors['kualifikasi'] ?? '' ?></div>
                <small class="text-muted">Minimal 10 karakter</small>
              </div>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-end gap-3 mt-5 pt-4 border-top">
              <a href="<?= base_url('lowongan') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-times me-2"></i>
                Batal
              </a>
              <button type="submit" class="btn btn-brand">
                <i class="fas fa-save me-2"></i>
                Posting Lowongan
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<?= $this->endSection() ?>