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
      <div class="page-header mb-4">
        <div class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <div class="header-icon me-3">
              <i class="fas fa-plus fa-lg"></i>
            </div>
            <div>
              <h1 class="page-title mb-0">Tambah Pengajuan Cuti</h1>
              <div class="title-underline"></div>
              <p class="page-subtitle mt-2 mb-0">Buat pengajuan cuti baru untuk karyawan</p>
            </div>
          </div>
          <a href="<?= base_url('cuti/saya') ?>" class="btn btn-outline-secondary">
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

      <div class="card border-0 shadow-sm">
        <div class="card-header-custom">
          <h5 class="mb-0 fw-semibold text-white">Form Pengajuan Cuti</h5>
        </div>
        <div class="card-body p-4">
          <form action="<?= base_url('cuti/store') ?>" method="post" novalidate>
            <?= csrf_field() ?>

            <div class="row g-4">
              <!-- Nama Karyawan -->
              <div class="col-12 col-md-6">
                <label for="nama_karyawan" class="form-label">
                  <i class="fas fa-file-alt me-2"></i>
                  Nama Karyawan <span class="text-danger">*</span>
                </label>
                <input type="text" id="nama_karyawan" class="form-control" value="<?= esc($karyawan['namadepan'] . ' ' . $karyawan['namabelakang']) ?>" readonly>
              </div>

              <!-- Jenis Cuti -->
              <div class="col-12 col-md-6">
                <label for="jenis_cuti" class="form-label">
                  <i class="fas fa-tags me-2"></i>
                  Jenis Cuti <span class="text-danger">*</span>
                </label>
                <select id="jenis_cuti" name="jenis_cuti"
                  class="form-select <?= hasError($errors, 'jenis_cuti') ?>">
                  <option value="">-- Pilih Jenis Cuti --</option>
                  <option value="Cuti Tahunan" <?= old('jenis_cuti') === 'Cuti Tahunan' ? 'selected' : '' ?>>Cuti Tahunan</option>
                  <option value="Cuti Sakit" <?= old('jenis_cuti') === 'Cuti Sakit' ? 'selected' : '' ?>>Cuti Sakit</option>
                  <option value="Cuti Melahirkan" <?= old('jenis_cuti') === 'Cuti Melahirkan' ? 'selected' : '' ?>>Cuti Melahirkan</option>
                  <option value="Cuti Alasan Penting" <?= old('jenis_cuti') === 'Cuti Alasan Penting' ? 'selected' : '' ?>>Cuti Alasan Penting</option>
                  <option value="Lainnya" <?= old('jenis_cuti') === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                </select>
                <div class="invalid-feedback"><?= $errors['jenis_cuti'] ?? '' ?></div>
              </div>

              <!-- Tanggal Cuti -->
              <div class="col-12 col-md-6">
                <label for="tanggal_cuti" class="form-label">
                  <i class="fas fa-calendar me-2"></i>
                  Tanggal Cuti <span class="text-danger">*</span>
                </label>
                <input id="tanggal_cuti" type="date" name="tanggal_cuti"
                  class="form-control <?= hasError($errors, 'tanggal_cuti') ?>"
                  value="<?= old('tanggal_cuti') ?>">
                <div class="invalid-feedback"><?= $errors['tanggal_cuti'] ?? '' ?></div>
                <small class="text-muted">Tanggal mulai cuti</small>
              </div>

              <!-- Durasi Cuti -->
              <div class="col-12 col-md-6">
                <label for="durasi_cuti" class="form-label">
                  <i class="fas fa-clock me-2"></i>
                  Durasi Cuti (Hari) <span class="text-danger">*</span>
                </label>
                <input id="durasi_cuti" type="number" name="durasi_cuti"
                  class="form-control <?= hasError($errors, 'durasi_cuti') ?>"
                  placeholder="1" min="1" value="<?= old('durasi_cuti') ?>">
                <div class="invalid-feedback"><?= $errors['durasi_cuti'] ?? '' ?></div>
                <small class="text-muted">Jumlah hari cuti</small>
              </div>

              <!-- Alasan Cuti -->
              <div class="col-12">
                <label for="alasan_cuti" class="form-label">
                  <i class="fas fa-file-alt me-2"></i>
                  Alasan Cuti <span class="text-danger">*</span>
                </label>
                <textarea id="alasan_cuti" name="alasan_cuti" rows="5"
                  class="form-control <?= hasError($errors, 'alasan_cuti') ?>"
                  placeholder="Jelaskan alasan pengajuan cuti..."><?= old('alasan_cuti') ?></textarea>
                <div class="invalid-feedback"><?= $errors['alasan_cuti'] ?? '' ?></div>
                <small class="text-muted">Minimal 10 karakter</small>
              </div>

              <!-- Info Badge -->
              <div class="col-12">
                <div class="alert alert-info mb-0">
                  <i class="fas fa-info-circle me-2"></i>
                  <strong>Catatan:</strong> Pengajuan cuti akan otomatis berstatus <span class="badge bg-warning">PENDING</span> dan menunggu persetujuan dari HR.
                </div>
              </div>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-end gap-3 mt-5 pt-4 border-top">
              <a href="<?= base_url('cuti') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-times me-2"></i>
                Batal
              </a>
              <button type="submit" class="btn btn-brand">
                <i class="fas fa-paper-plane me-2"></i>
                Ajukan Cuti
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<?= $this->endSection() ?>