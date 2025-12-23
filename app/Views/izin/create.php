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
              <h1 class="page-title mb-0">Tambah Pengajuan Izin</h1>
              <div class="title-underline"></div>
              <p class="page-subtitle mt-2 mb-0">Buat pengajuan izin baru untuk karyawan</p>
            </div>
          </div>
          <a href="<?= base_url('izin/saya') ?>" class="btn btn-outline-secondary">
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
          <h5 class="mb-0 fw-semibold text-white">Form Pengajuan Izin</h5>
        </div>
        <div class="card-body p-4">
          <form action="<?= base_url('izin/store') ?>" method="post" enctype="multipart/form-data" novalidate>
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


              <!-- Jenis Izin -->
              <div class="col-12 col-md-6">
                <label for="jenis_izin" class="form-label">
                  <i class="fas fa-tags me-2"></i>
                  Jenis Izin <span class="text-danger">*</span>
                </label>
                <select id="jenis_izin" name="jenis_izin"
                  class="form-select <?= hasError($errors, 'jenis_izin') ?>">
                  <option value="">-- Pilih Jenis Izin --</option>
                  <option value="Sakit" <?= old('jenis_izin') === 'Sakit' ? 'selected' : '' ?>>Sakit</option>
                  <option value="Keperluan Pribadi" <?= old('jenis_izin') === 'Keperluan Pribadi' ? 'selected' : '' ?>>Keperluan Pribadi</option>
                  <option value="Keperluan Keluarga" <?= old('jenis_izin') === 'Keperluan Keluarga' ? 'selected' : '' ?>>Keperluan Keluarga</option>
                  <option value="Lainnya" <?= old('jenis_izin') === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                </select>
                <div class="invalid-feedback"><?= $errors['jenis_izin'] ?? '' ?></div>
              </div>

              <!-- Tanggal Izin -->
              <div class="col-12 col-md-6">
                <label for="tanggal_izin" class="form-label">
                  <i class="fas fa-calendar me-2"></i>
                  Tanggal Izin <span class="text-danger">*</span>
                </label>
                <input id="tanggal_izin" type="date" name="tanggal_izin"
                  class="form-control <?= hasError($errors, 'tanggal_izin') ?>"
                  value="<?= old('tanggal_izin') ?>">
                <div class="invalid-feedback"><?= $errors['tanggal_izin'] ?? '' ?></div>
                <small class="text-muted">Tanggal mulai izin</small>
              </div>

              <!-- Durasi Izin -->
              <div class="col-12 col-md-6">
                <label for="durasi_izin" class="form-label">
                  <i class="fas fa-clock me-2"></i>
                  Durasi Izin (Hari) <span class="text-danger">*</span>
                </label>
                <input id="durasi_izin" type="number" name="durasi_izin"
                  class="form-control <?= hasError($errors, 'durasi_izin') ?>"
                  placeholder="1" min="1" value="<?= old('durasi_izin') ?>">
                <div class="invalid-feedback"><?= $errors['durasi_izin'] ?? '' ?></div>
                <small class="text-muted">Jumlah hari izin</small>
              </div>

              <!-- Alasan Izin -->
              <div class="col-12">
                <label for="alasan_izin" class="form-label">
                  <i class="fas fa-file-alt me-2"></i>
                  Alasan Izin <span class="text-danger">*</span>
                </label>
                <textarea id="alasan_izin" name="alasan_izin" rows="5"
                  class="form-control <?= hasError($errors, 'alasan_izin') ?>"
                  placeholder="Jelaskan alasan pengajuan izin..."><?= old('alasan_izin') ?></textarea>
                <div class="invalid-feedback"><?= $errors['alasan_izin'] ?? '' ?></div>
                <small class="text-muted">Minimal 10 karakter</small>
              </div>

              <!-- Bukti Izin (Opsional) -->
              <div class="col-12">
                <label for="bukti_izin" class="form-label">
                  <i class="fas fa-file-upload me-2"></i>
                  Upload Bukti Izin (Opsional)
                </label>
                <input type="file" id="bukti_izin" name="bukti_izin"
                  class="form-control"
                  accept=".pdf,.jpg,.jpeg,.png">
                <small class="text-muted">Format: PDF, JPG, atau PNG. Maksimal 2MB</small>
              </div>

              <!-- Info Badge -->
              <div class="col-12">
                <div class="alert alert-info mb-0">
                  <i class="fas fa-info-circle me-2"></i>
                  <strong>Catatan:</strong> Pengajuan izin akan otomatis berstatus <span class="badge bg-warning">PENDING</span> dan menunggu persetujuan dari HR.
                </div>
              </div>

            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-end gap-3 mt-5 pt-4 border-top">
              <a href="<?= base_url('izin') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-times me-2"></i>
                Batal
              </a>
              <button type="submit" class="btn btn-brand">
                <i class="fas fa-paper-plane me-2"></i>
                Ajukan Izin
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<?= $this->endSection() ?>