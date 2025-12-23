<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
$success = session()->getFlashdata('success');
$error   = session()->getFlashdata('error');
?>

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12 col-xxl-10 mx-auto">
      <!-- Header Section -->
      <div class="page-header mb-4">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <h1 class="page-title mb-0">Detail Karyawan</h1>
            <div class="title-underline"></div>
          </div>
          <div class="d-flex gap-2">
            <?php if ($karyawan['status'] === 'Aktif'): ?>
              <a href="<?= base_url('keluar/create/' . $karyawan['id']) ?>" class="btn btn-warning btn-sm">
                <i class="fas fa-sign-out-alt me-2"></i>Proses Keluar
              </a>
            <?php endif; ?>
            <a href="<?= base_url('karyawan') ?>" class="btn btn-outline-secondary btn-sm">
              <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
          </div>
        </div>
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

      <!-- Title with ID Kandidat -->
      <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h4 class="mb-0 fw-semibold"><?= esc($karyawan['namadepan'] . ' ' . $karyawan['namabelakang']) ?></h4>
              <?php if (!empty($karyawan['id_kandidat'])): ?>
                <small class="text-muted">ID Kandidat: <?= $karyawan['id_kandidat'] ?></small>
              <?php endif; ?>
            </div>
            <span class="badge bg-<?= $karyawan['badge_class'] ?>"><?= esc($karyawan['status']) ?></span>
          </div>
        </div>
      </div>

      <!-- Tabs Navigation -->
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom-0">
          <ul class="nav nav-tabs card-header-tabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general"
                type="button" role="tab" aria-controls="general" aria-selected="true">
                <i class="fas fa-user me-2"></i>General
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="akun-tab" data-bs-toggle="tab" data-bs-target="#akun"
                type="button" role="tab" aria-controls="akun" aria-selected="false">
                <i class="fas fa-key me-2"></i>Akun
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="dokumen-tab" data-bs-toggle="tab" data-bs-target="#dokumen"
                type="button" role="tab" aria-controls="dokumen" aria-selected="false">
                <i class="fas fa-file-alt me-2"></i>Dokumen
              </button>
            </li>
          </ul>
        </div>

        <div class="card-body p-4">
          <div class="tab-content">
            <!-- TAB 1: GENERAL / PERSONAL INFO -->
            <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fw-semibold">Personal Info</h5>
                <a href="<?= base_url('karyawan/edit/' . $karyawan['id']) ?>" class="btn btn-sm btn-outline-primary">
                  <i class="fas fa-edit me-1"></i>Edit
                </a>
              </div>

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="text-muted small">Nama Lengkap</label>
                  <div class="fw-semibold"><?= esc($karyawan['namadepan'] . ' ' . $karyawan['namabelakang']) ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Domisili</label>
                  <div class="fw-semibold"><?= esc($karyawan['domisili']) ?: '-' ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Tanggal Lahir</label>
                  <div class="fw-semibold"><?= $karyawan['tanggal_lahir'] ? date('d M Y', strtotime($karyawan['tanggal_lahir'])) : '-' ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Jenis Kelamin</label>
                  <div class="fw-semibold"><?= esc($karyawan['jenis_kelamin']) ?: '-' ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">NIK</label>
                  <div class="fw-semibold"><?= esc($karyawan['NIK']) ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Agama</label>
                  <div class="fw-semibold"><?= esc($karyawan['agama']) ?: '-' ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Email Login</label>
                  <div class="fw-semibold"><?= esc($karyawan['username']) ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Pendidikan Terakhir</label>
                  <div class="fw-semibold"><?= esc($karyawan['pendidikan_terakhir']) ?: '-' ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Status Pernikahan</label>
                  <div class="fw-semibold"><?= esc($karyawan['status_pernikahan']) ?: '-' ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Nomor Telepon</label>
                  <div class="fw-semibold"><?= esc($karyawan['telepon']) ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Nomor Rekening</label>
                  <div class="fw-semibold"><?= esc($karyawan['nomor_rekening']) ?: '-' ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Posisi</label>
                  <div class="fw-semibold"><?= esc($karyawan['nama_posisi']) ?: '-' ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Tanggal Masuk</label>
                  <div class="fw-semibold"><?= $karyawan['tanggal_masuk'] ? date('d M Y', strtotime($karyawan['tanggal_masuk'])) : '-' ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Status Karyawan</label>
                  <div><span class="badge bg-<?= $karyawan['badge_class'] ?>"><?= esc($karyawan['status']) ?></span></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Alamat</label>
                  <div class="fw-semibold"><?= esc($karyawan['alamat']) ?: '-' ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Nomor Karyawan</label>
                  <div class="fw-semibold"><?= esc($karyawan['nomor_karyawan']) ?: '-' ?></div>
                </div>
              </div>
            </div>

            <!-- TAB 2: AKUN -->
            <div class="tab-pane fade" id="akun" role="tabpanel" aria-labelledby="akun-tab">
              <h5 class="mb-3">Account Information</h5>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="text-muted small">Email Login</label>
                  <div class="fw-semibold"><?= esc($karyawan['username']) ?></div>
                </div>
                <div class="col-md-6">
                  <label class="text-muted small">Password</label>
                  <div class="fw-semibold">-</div>
                </div>
              </div>
            </div>

            <!-- TAB 3: DOKUMEN -->
            <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
              <div class="alert alert-info mb-3">
                <i class="fas fa-info-circle me-2"></i>
                Untuk menambah atau mengubah dokumen, gunakan halaman <a href="<?= base_url('karyawan/edit/' . $karyawan['id']) ?>" class="alert-link">Edit Karyawan</a>.
              </div>

              <h5 class="mb-3">Dokumen Karyawan</h5>
              <div class="row g-3">
                <?php
                $dokumenList = [
                  'KTP' => ['icon' => 'fa-id-card', 'label' => 'KTP'],
                  'KK' => ['icon' => 'fa-users', 'label' => 'Kartu Keluarga'],
                  'NPWP' => ['icon' => 'fa-file-invoice', 'label' => 'NPWP'],
                  'ijazah' => ['icon' => 'fa-graduation-cap', 'label' => 'Ijazah'],
                  'kontrak' => ['icon' => 'fa-file-contract', 'label' => 'Kontrak Kerja'],
                ];
                ?>

                <?php foreach ($dokumenList as $type => $info): ?>
                  <?php $field = 'dokumen_' . $type; ?>
                  <div class="col-12 col-md-6">
                    <div class="card border">
                      <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                          <div class="d-flex align-items-center">
                            <i class="fas <?= $info['icon'] ?> fa-lg text-primary me-3"></i>
                            <div>
                              <h6 class="mb-0"><?= $info['label'] ?></h6>
                              <?php if (!empty($karyawan[$field])): ?>
                                <small class="text-success"><i class="fas fa-check-circle me-1"></i>Sudah upload</small>
                              <?php else: ?>
                                <small class="text-muted"><i class="fas fa-times-circle me-1"></i>Belum ada</small>
                              <?php endif; ?>
                            </div>
                          </div>
                          <?php if (!empty($karyawan[$field])): ?>
                            <a href="<?= base_url('karyawan/download-dokumen/' . $karyawan['id'] . '/' . $type) ?>" class="btn btn-sm btn-info" target="_blank">
                              <i class="fas fa-eye me-1"></i>Lihat
                            </a>
                          <?php else: ?>
                            <button type="button" class="btn btn-sm btn-secondary" disabled>Tidak Tersedia</button>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>