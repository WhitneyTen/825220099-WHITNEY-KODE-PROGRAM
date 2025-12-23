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
              <i class="fas fa-envelope-open-text fa-lg"></i>
            </div>
            <div>
              <h1 class="page-title mb-0">Proses Lamaran & Rekrutmen</h1>
              <div class="title-underline"></div>
            </div>
          </div>
          <div class="d-flex gap-2">
            <a href="<?= base_url('lamaran') ?>" class="btn btn-outline-secondary">
              <i class="fas fa-arrow-left me-2"></i>
              Kembali
            </a>
          </div>
        </div>
      </div>

      <!-- Flash Messages -->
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

      <?php
      $lamaranModel = new \App\Models\LamaranModel();
      $badge = $lamaranModel->getStatusBadge($lamaran['smart_status']);
      $nextAction = $lamaranModel->getNextAction($lamaran['smart_status']);
      ?>

      <!-- Action Buttons (Berdasarkan Smart Status) -->
      <?php if ($nextAction): ?>
        <div class="d-flex justify-content-end mb-4">
          <?php if ($nextAction['action'] === 'screening'): ?>
            <button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#screeningModal">
              <i class="fas fa-clipboard-check me-2"></i>Proses Screening
            </button>
          <?php elseif ($nextAction['action'] === 'wawancara'): ?>
            <button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#wawancaraModal">
              <i class="fas fa-calendar-check me-2"></i>Jadwal Wawancara
            </button>
          <?php elseif ($nextAction['action'] === 'percobaan'): ?>
            <button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#percobaanModal">
              <i class="fas fa-user-clock me-2"></i>Mulai Percobaan
            </button>
          <?php elseif ($nextAction['action'] === 'finalisasi'): ?>
            <button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#finalisasiModal">
              <i class="fas fa-check-circle me-2"></i>Finalisasi
            </button>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <!-- Main Detail Card -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header-custom">
          <div class="d-flex align-items-center justify-content-between">
            <h5 class="mb-0 fw-semibold text-white">Informasi Lamaran</h5>
            <!-- Badge: Smart Status yang didapat dari Model LamaranModel.php getstatusbadge()-->
            <!-- $badge = $lamaranModel->getStatusBadge($l['smart_status']); Hasil: ['class' => 'bg-success', 'text' => 'DITERIMA'] -->
            <span class="badge <?= $badge['class'] ?> px-3 py-2">
              <?= $badge['text'] ?>
            </span>
          </div>
        </div>
        <div class="card-body p-3">
          <div class="row g-3">
            
            <!-- ID Lamaran -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-hashtag me-2"></i>
                  ID Lamaran
                </label>
                <div class="detail-value"><?= $lamaran['id_lamaran'] ?></div>
              </div>
            </div>

            <!-- Tanggal Lamaran -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-calendar me-2"></i>
                  Tanggal Lamaran
                </label>
                <div class="detail-value"><?= date('d M Y', strtotime($lamaran['tanggal_lamaran'])) ?></div>
              </div>
            </div>

            <!-- Nama Kandidat -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-user me-2"></i>
                  Nama Kandidat
                </label>
                <div class="detail-value fw-bold text-dark"><?= esc($lamaran['nama_kandidat']) ?></div>
              </div>
            </div>

            <!-- Email Kandidat -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-envelope me-2"></i>
                  Email
                </label>
                <div class="detail-value"><?= esc($lamaran['email']) ?></div>
              </div>
            </div>

            <!-- Telepon Kandidat -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-phone me-2"></i>
                  Telepon
                </label>
                <div class="detail-value"><?= esc($lamaran['telepon']) ?></div>
              </div>
            </div>

            <!-- Posisi -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-user-tie me-2"></i>
                  Posisi
                </label>
                <div class="detail-value fw-bold text-dark"><?= esc($lamaran['nama_posisi']) ?></div>
              </div>
            </div>

            <!-- Lowongan -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-briefcase me-2"></i>
                  Lowongan
                </label>
                <div class="detail-value"><?= esc($lamaran['judul_lowongan']) ?></div>
              </div>
            </div>

            <!-- Lokasi Kerja -->
            <div class="col-md-6">
              <div class="detail-item">
                <label class="detail-label">
                  <i class="fas fa-map-marker-alt me-2"></i>
                  Lokasi Kerja
                </label>
                <div class="detail-value"><?= esc($lamaran['lokasi_kerja']) ?></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Riwayat Proses Recruitment -->
      <?php if (!empty($lamaran['tanggal_screening']) || !empty($lamaran['tanggal_wawancara']) || !empty($lamaran['tanggal_mulaiPercobaan'])): ?>
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header-custom">
            <h5 class="mb-0 fw-semibold text-white">Riwayat Proses</h5>
          </div>
          <div class="card-body p-3">
            <div class="row g-3">
              
              <!-- Screening -->
              <?php if (!empty($lamaran['tanggal_screening'])): ?>
                <div class="col-md-6">
                  <div class="detail-item">
                    <label class="detail-label">
                      <i class="fas fa-clipboard-check me-2"></i>
                      Screening
                    </label>
                    <div class="detail-value">
                      <strong>Tanggal:</strong> <?= date('d M Y', strtotime($lamaran['tanggal_screening'])) ?><br>
                      <strong>Hasil:</strong> 
                      <span class="badge <?= $lamaran['hasil_screening'] == 'lulus' ? 'bg-success' : 'bg-danger' ?>">
                        <?= strtoupper($lamaran['hasil_screening']) ?>
                      </span>
                    </div>
                  </div>
                </div>
              <?php endif; ?>

              <!-- Wawancara -->
              <?php if (!empty($lamaran['tanggal_wawancara'])): ?>
                <div class="col-md-6">
                  <div class="detail-item">
                    <label class="detail-label">
                      <i class="fas fa-calendar-check me-2"></i>
                      Wawancara
                    </label>
                    <div class="detail-value">
                      <strong>Tanggal:</strong> <?= date('d M Y', strtotime($lamaran['tanggal_wawancara'])) ?><br>
                      <strong>Hasil:</strong> 
                      <span class="badge <?= $lamaran['hasil_wawancara'] == 'lulus' ? 'bg-success' : 'bg-danger' ?>">
                        <?= strtoupper($lamaran['hasil_wawancara']) ?>
                      </span>
                    </div>
                  </div>
                </div>
              <?php endif; ?>

              <!-- Percobaan -->
              <?php if (!empty($lamaran['tanggal_mulaiPercobaan'])): ?>
                <div class="col-md-6">
                  <div class="detail-item">
                    <label class="detail-label">
                      <i class="fas fa-user-clock me-2"></i>
                      Percobaan
                    </label>
                    <div class="detail-value">
                      <strong>Mulai:</strong> <?= date('d M Y', strtotime($lamaran['tanggal_mulaiPercobaan'])) ?><br>
                      <strong>Selesai:</strong> <?= $lamaran['tanggal_selesaiPercobaan'] ? date('d M Y', strtotime($lamaran['tanggal_selesaiPercobaan'])) : '-' ?><br>
                      <?php if (!empty($lamaran['hasilPercobaan'])): ?>
                        <strong>Hasil:</strong> 
                        <span class="badge <?= $lamaran['hasilPercobaan'] == 'lulus' ? 'bg-success' : 'bg-danger' ?>">
                          <?= strtoupper($lamaran['hasilPercobaan']) ?>
                        </span>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endif; ?>

              <!-- Catatan Percobaan -->
              <?php if (!empty($lamaran['catatanPercobaan'])): ?>
                <div class="col-12">
                  <div class="detail-item">
                    <label class="detail-label">
                      <i class="fas fa-file-alt me-2"></i>
                      Catatan Percobaan
                    </label>
                    <div class="detail-value description-box">
                      <?= nl2br(esc($lamaran['catatanPercobaan'])) ?>
                    </div>
                  </div>
                </div>
              <?php endif; ?>

            </div>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<!-- Modal Screening -->
<div class="modal fade" id="screeningModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Proses Screening</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?= base_url('lamaran/process-screening/' . $lamaran['id_lamaran']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Tanggal Screening <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="tanggal_screening" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Hasil Screening <span class="text-danger">*</span></label>
            <select class="form-select" name="hasil_screening" required>
              <option value="">Pilih Hasil...</option>
              <option value="lulus">Lulus</option>
              <option value="tidak lulus">Tidak Lulus</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-brand">
            <i class="fas fa-save me-2"></i>Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Wawancara -->
<div class="modal fade" id="wawancaraModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Jadwal Wawancara</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?= base_url('lamaran/process-wawancara/' . $lamaran['id_lamaran']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Tanggal Wawancara <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="tanggal_wawancara" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Hasil Wawancara <span class="text-danger">*</span></label>
            <select class="form-select" name="hasil_wawancara" required>
              <option value="">Pilih Hasil...</option>
              <option value="lulus">Lulus</option>
              <option value="tidak lulus">Tidak Lulus</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-brand">
            <i class="fas fa-save me-2"></i>Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Percobaan -->
<div class="modal fade" id="percobaanModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Mulai Percobaan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?= base_url('lamaran/process-percobaan/' . $lamaran['id_lamaran']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Tanggal Mulai Percobaan <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="tanggal_mulaiPercobaan" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Tanggal Selesai Percobaan <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="tanggal_selesaiPercobaan" required>
            <small class="text-muted">Biasanya 3 hari dari tanggal mulai</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-brand">
            <i class="fas fa-save me-2"></i>Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Finalisasi -->
<div class="modal fade" id="finalisasiModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Finalisasi Percobaan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?= base_url('lamaran/process-finalisasi/' . $lamaran['id_lamaran']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Hasil Percobaan <span class="text-danger">*</span></label>
            <select class="form-select" name="hasilPercobaan" required>
              <option value="">Pilih Hasil...</option>
              <option value="lulus">Lulus (Diterima)</option>
              <option value="tidak lulus">Tidak Lulus (Ditolak)</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Catatan Percobaan (Opsional)</label>
            <textarea class="form-control" name="catatanPercobaan" rows="3" placeholder="Catatan evaluasi percobaan..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-brand">
            <i class="fas fa-save me-2"></i>Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

