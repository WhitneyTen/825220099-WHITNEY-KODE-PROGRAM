<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
/** Flash & error helpers */
$success = session()->getFlashdata('success');
$error   = session()->getFlashdata('error');
?>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

      <!-- Back Button -->
      <div class="mb-3">
        <a href="<?= base_url('izin') ?>" class="btn btn-outline-secondary btn-sm">
          <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Izin
        </a>
      </div>

      <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show">
          <i class="fas fa-check-circle me-2"></i><?= esc($success) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
          <i class="fas fa-exclamation-circle me-2"></i><?= esc($error) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Card Detail Izin -->
      <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0">Persetujuan Izin</h3>
            <span class="badge bg-<?= $izin['badge_class'] ?>">
              <?= esc($izin['status_persetujuanIzin']) ?>
            </span>
          </div>

          <hr class="mb-4">

          <!-- Info Karyawan -->
          <div class="mb-4">
            <h6 class="text-muted mb-2">Informasi Karyawan</h6>
            <div class="d-flex align-items-center">
              <div class="avatar-placeholder me-3">
                <i class="fas fa-user fa-2x text-muted"></i>
              </div>
              <h5 class="mb-0"><?= esc($izin['nama_lengkap']) ?></h5>
            </div>
          </div>

          <hr class="mb-4">

          <!-- Detail Izin -->
          <div class="row g-3 mb-4">

            <!-- Tanggal -->
            <div class="col-6">
              <label class="text-muted">Dari</label>
              <div class="fw-bold fs-5"><?= $izin['tanggal_mulai_formatted'] ?></div>
            </div>
            <div class="col-6">
              <label class="text-muted">Sampai</label>
              <div class="fw-bold fs-5"><?= $izin['tanggal_selesai_formatted'] ?></div>
            </div>

            <!-- Durasi -->
            <div class="col-6">
              <label class="text-muted">Total</label>
              <div class="fw-bold fs-5"><?= $izin['durasi_izin'] ?> Hari</div>
            </div>

            <!-- Jenis -->
            <div class="col-6">
              <label class="text-muted">Tipe</label>
              <div class="fw-bold fs-5"><?= esc($izin['jenis_izin']) ?></div>
            </div>

            <!-- Alasan -->
            <div class="col-12 mt-4">
              <label class="text-muted">Alasan Izin</label>
              <div class="p-3 bg-light rounded">
                <?= nl2br(esc($izin['alasan_izin'])) ?>
              </div>
            </div>

            <?php if (!empty($izin['bukti_izin'])): ?>
              <div class="mb-3">
                <label class="form-label fw-semibold">Bukti Izin</label>
                <div>
                  <a href="<?= base_url('izin/download-bukti/' . $izin['id_izin']) ?>"
                    class="btn btn-outline-primary" target="_blank">
                    <i class="fas fa-file-download me-2"></i>
                    Lihat/Download Bukti Izin
                  </a>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($izin['status_persetujuanIzin'] !== 'PENDING'): ?>
              <!-- Tanggal Persetujuan -->
              <div class="col-6 mt-4">
                <label class="text-muted">Tanggal Diproses</label>
                <div class="fw-bold"><?= $izin['tanggal_persetujuanIzin'] ? date('d M Y', strtotime($izin['tanggal_persetujuanIzin'])) : '-' ?></div>
              </div>

              <!-- Disetujui/Ditolak Oleh -->
              <div class="col-6 mt-4">
                <label class="text-muted">Disetujui/Ditolak Oleh</label>
                <div class="fw-bold"><?= $izin['approver_nama_lengkap'] ?? '-' ?></div>
              </div>

              <?php if ($izin['status_persetujuanIzin'] === 'REJECTED' && $izin['alasan_penolakanIzin']): ?>
                <!-- Alasan Penolakan -->
                <div class="col-12 mt-3">
                  <label class="text-muted">Alasan Penolakan</label>
                  <div class="p-3 bg-danger bg-opacity-10 border-danger rounded">
                    <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                    <?= nl2br(esc($izin['alasan_penolakanIzin'])) ?>
                  </div>
                </div>
              <?php endif; ?>
            <?php endif; ?>

          </div>

          <!-- Action Buttons (Hanya untuk PENDING) -->
          <?php if ($izin['status_persetujuanIzin'] === 'PENDING'): ?>
            <hr class="my-4">
            <div class="d-flex justify-content-end">
              <!-- Tombol Tolak (Modal) -->
              <button type="button" class="btn btn-outline-secondary me-2"
                data-bs-toggle="modal" data-bs-target="#rejectModal">
                Tolak
              </button>

              <!-- Tombol Terima -->
              <form action="<?= base_url('izin/approve/' . $izin['id_izin']) ?>" method="post"
                onsubmit="return confirm('Apakah Anda yakin ingin menyetujui izin ini?')">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-dark">Terima</button>
              </form>
            </div>
          <?php endif; ?>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- Modal Tolak Izin -->
<div class="modal fade" id="rejectModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tolak Pengajuan Izin</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?= base_url('izin/reject/' . $izin['id_izin']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label for="alasan_penolakan" class="form-label">
              Alasan Penolakan <span class="text-danger">*</span>
            </label>
            <textarea id="alasan_penolakan" name="alasan_penolakan"
              class="form-control" rows="4" required
              placeholder="Jelaskan alasan penolakan izin..."></textarea>
            <small class="text-muted">Wajib diisi untuk memberikan feedback kepada karyawan</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">
            <i class="fas fa-times-circle me-2"></i>Tolak Izin
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>