<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
/** Flash & error helpers */
$success = session()->getFlashdata('success');
$errors  = session()->getFlashdata('errors') ?? [];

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
      <div class="page-header warning-theme mb-4">
        <div class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <div class="header-icon me-3">
              <i class="fas fa-edit fa-lg"></i>
            </div>
            <div>
              <h1 class="page-title mb-0">Edit Kandidat</h1>
              <div class="title-underline"></div>
            </div>
          </div>
          <a href="<?= base_url('kandidat') ?>" class="btn btn-outline-light">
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

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-circle me-2"></i>
          <strong>Terdapat kesalahan:</strong>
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
          <h5 class="mb-0 fw-semibold text-white">Form Edit Kandidat</h5>
        </div>
        <div class="card-body p-4">
          <form action="<?= base_url('kandidat/update/' . $kandidat['id_kandidat']) ?>" method="post" enctype="multipart/form-data" novalidate class="needs-validation">
            <?= csrf_field() ?>

            <div class="row g-4">
              <!-- Nama Depan -->
              <div class="col-md-6">
                <label for="namadepan" class="form-label">
                  <i class="fas fa-user me-2"></i>
                  Nama Depan <span class="text-danger">*</span>
                </label>
                <input id="namadepan" type="text" name="namadepan"
                  class="form-control <?= hasError($errors, 'namadepan') ?>"
                  placeholder="Nama depan"
                  value="<?= old('namadepan', $kandidat['namadepan']) ?>">
                <div class="invalid-feedback"><?= $errors['namadepan'] ?? '' ?></div>
              </div>

              <!-- Nama Belakang -->
              <div class="col-md-6">
                <label for="namabelakang" class="form-label">
                  <i class="fas fa-user me-2"></i>
                  Nama Belakang <span class="text-danger">*</span>
                </label>
                <input id="namabelakang" type="text" name="namabelakang"
                  class="form-control <?= hasError($errors, 'namabelakang') ?>"
                  placeholder="Nama belakang"
                  value="<?= old('namabelakang', $kandidat['namabelakang']) ?>">
                <div class="invalid-feedback"><?= $errors['namabelakang'] ?? '' ?></div>
              </div>

              <!-- Jenis Kelamin -->
              <div class="col-md-6">
                <label for="jenis_kelamin" class="form-label">
                  <i class="fas fa-venus-mars me-2"></i>
                  Jenis Kelamin <span class="text-danger">*</span>
                </label>
                <select id="jenis_kelamin" name="jenis_kelamin" class="form-select <?= hasError($errors, 'jenis_kelamin') ?>">
                  <option value="">-- Pilih --</option>
                  <option value="Laki-laki" <?= old('jenis_kelamin', $kandidat['jenis_kelamin']) === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                  <option value="Perempuan" <?= old('jenis_kelamin', $kandidat['jenis_kelamin']) === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                </select>
                <div class="invalid-feedback"><?= $errors['jenis_kelamin'] ?? '' ?></div>
              </div>

              <!-- Tanggal Lahir -->
              <div class="col-md-6">
                <label for="tanggal_lahir" class="form-label">
                  <i class="fas fa-birthday-cake me-2"></i>
                  Tanggal Lahir <span class="text-danger">*</span>
                </label>
                <input id="tanggal_lahir" type="date" name="tanggal_lahir"
                  class="form-control <?= hasError($errors, 'tanggal_lahir') ?>"
                  value="<?= old('tanggal_lahir', $kandidat['tanggal_lahir']) ?>">
                <div class="invalid-feedback"><?= $errors['tanggal_lahir'] ?? '' ?></div>
              </div>

              <!-- Email -->
              <div class="col-md-6">
                <label for="email" class="form-label">
                  <i class="fas fa-envelope me-2"></i>
                  Email <span class="text-danger">*</span>
                </label>
                <input id="email" type="email" name="email"
                  class="form-control <?= hasError($errors, 'email') ?>"
                  placeholder="email@example.com"
                  value="<?= old('email', $kandidat['email']) ?>">
                <div class="invalid-feedback"><?= $errors['email'] ?? '' ?></div>
              </div>

              <!-- Telepon -->
              <div class="col-md-6">
                <label for="telepon" class="form-label">
                  <i class="fas fa-phone me-2"></i>
                  Telepon <span class="text-danger">*</span>
                </label>
                <input id="telepon" type="text" name="telepon"
                  class="form-control <?= hasError($errors, 'telepon') ?>"
                  placeholder="08xxxxxxxxxx"
                  value="<?= old('telepon', $kandidat['telepon']) ?>">
                <div class="invalid-feedback"><?= $errors['telepon'] ?? '' ?></div>
              </div>

              <!-- Domisili -->
              <div class="col-12">
                <label for="domisili" class="form-label">
                  <i class="fas fa-map-marker-alt me-2"></i>
                  Domisili <span class="text-danger">*</span>
                </label>
                <textarea id="domisili" name="domisili" rows="2" class="form-control <?= hasError($errors, 'domisili') ?>"
                  placeholder="Domisili lengkap"><?= old('domisili', $kandidat['domisili']) ?></textarea>
                <div class="invalid-feedback"><?= $errors['domisili'] ?? '' ?></div>
              </div>

              <!-- Pendidikan Terakhir -->
              <div class="col-md-6">
                <label for="pendidikan_terakhir" class="form-label">
                  <i class="fas fa-graduation-cap me-2"></i>
                  Pendidikan Terakhir <span class="text-danger">*</span>
                </label>
                <input id="pendidikan_terakhir" type="text" name="pendidikan_terakhir"
                  class="form-control <?= hasError($errors, 'pendidikan_terakhir') ?>"
                  placeholder="Contoh: S1 Informatika"
                  value="<?= old('pendidikan_terakhir', $kandidat['pendidikan_terakhir']) ?>">
                <div class="invalid-feedback"><?= $errors['pendidikan_terakhir'] ?? '' ?></div>
              </div>

              <!-- Sumber Rekrutmen -->
              <div class="col-md-6">
                <label for="sumber_rekrutmen" class="form-label">
                  <i class="fas fa-users me-2"></i>
                  Sumber Rekrutmen <span class="text-danger">*</span>
                </label>
                <select id="sumber_rekrutmen" name="sumber_rekrutmen" class="form-select <?= hasError($errors, 'sumber_rekrutmen') ?>">
                  <option value="">-- Pilih --</option>
                  <option value="Job Fair" <?= old('sumber_rekrutmen', $kandidat['sumber_rekrutmen']) === 'Job Fair' ? 'selected' : '' ?>>Job Fair</option>
                  <option value="Jobstreet" <?= old('sumber_rekrutmen', $kandidat['sumber_rekrutmen']) === 'Jobstreet' ? 'selected' : '' ?>>Jobstreet</option>
                  <option value="LinkedIn" <?= old('sumber_rekrutmen', $kandidat['sumber_rekrutmen']) === 'LinkedIn' ? 'selected' : '' ?>>LinkedIn</option>
                  <option value="Referensi" <?= old('sumber_rekrutmen', $kandidat['sumber_rekrutmen']) === 'Referensi' ? 'selected' : '' ?>>Referensi</option>
                  <option value="Instagram" <?= old('sumber_rekrutmen', $kandidat['sumber_rekrutmen']) === 'Instagram' ? 'selected' : '' ?>>Instagram</option>
                  <option value="Website" <?= old('sumber_rekrutmen', $kandidat['sumber_rekrutmen']) === 'Website' ? 'selected' : '' ?>>Website</option>
                  <option value="Lainnya" <?= old('sumber_rekrutmen', $kandidat['sumber_rekrutmen']) === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                </select>
                <div class="invalid-feedback"><?= $errors['sumber_rekrutmen'] ?? '' ?></div>
              </div>

              <!-- Keahlian -->
              <div class="col-12">
                <label for="keahlian" class="form-label">
                  <i class="fas fa-star me-2"></i>
                  Keahlian <span class="text-danger">*</span>
                </label>
                <textarea id="keahlian" name="keahlian" rows="3"
                  class="form-control <?= hasError($errors, 'keahlian') ?>"
                  placeholder="Jelaskan keahlian yang dimiliki..."><?= old('keahlian', $kandidat['keahlian']) ?></textarea>
                <div class="invalid-feedback"><?= $errors['keahlian'] ?? '' ?></div>
                <small class="text-muted">Contoh: PHP, MySQL, JavaScript, dll</small>
              </div>

              <!-- Pengalaman Kerja -->
              <div class="col-12">
                <label for="pengalaman_kerja" class="form-label">
                  <i class="fas fa-briefcase me-2"></i>
                  Pengalaman Kerja <span class="text-danger">*</span>
                </label>
                <textarea id="pengalaman_kerja" name="pengalaman_kerja" rows="3"
                  class="form-control <?= hasError($errors, 'pengalaman_kerja') ?>"
                  placeholder="Jelaskan pengalaman kerja..."><?= old('pengalaman_kerja', $kandidat['pengalaman_kerja']) ?></textarea>
                <div class="invalid-feedback"><?= $errors['pengalaman_kerja'] ?? '' ?></div>
                <small class="text-muted">Contoh: 2 tahun sebagai Web Developer di PT ABC</small>
              </div>

              <!-- Upload CV (Optional) -->
              <div class="col-12">
                <label for="dokumen_cv" class="form-label">
                  <i class="fas fa-file-pdf me-2"></i>
                  Dokumen CV
                </label>
                <?php if (!empty($kandidat['dokumen_cv'])): ?>
                  <div class="mb-2">
                    <a href="<?= base_url('kandidat/download-cv/' . $kandidat['dokumen_cv']) ?>" 
                       class="btn btn-sm btn-outline-primary" 
                       target="_blank">
                      <i class="fas fa-file-pdf me-1"></i>
                      Lihat CV Saat Ini
                    </a>
                  </div>
                <?php endif; ?>
                <input id="dokumen_cv" type="file" name="dokumen_cv" accept=".pdf"
                  class="form-control <?= hasError($errors, 'dokumen_cv') ?>">
                <div class="invalid-feedback"><?= $errors['dokumen_cv'] ?? '' ?></div>
                <small class="text-muted">
                  <i class="fas fa-info-circle"></i> Kosongkan jika tidak ingin mengubah CV. Format: PDF, maksimal 2MB
                </small>
              </div>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-end mt-5 pt-4 border-top">
              <div class="d-flex gap-3">
                <a href="<?= base_url('kandidat') ?>" class="btn btn-outline-secondary">
                  <i class="fas fa-times me-2"></i>
                  Batal
                </a>
                <button type="submit" class="btn btn-brand">
                  <i class="fas fa-save me-2"></i>
                  Update Kandidat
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

