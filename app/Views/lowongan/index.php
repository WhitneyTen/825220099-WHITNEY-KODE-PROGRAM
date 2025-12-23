<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
/** Flash & error helpers */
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
            <i class="fas fa-briefcase fa-lg"></i>
          </div>
          <div>
            <h1 class="page-title mb-0">LOWONGAN KERJA</h1>
            <div class="title-underline"></div>
          </div>
        </div>
        <p class="page-subtitle mt-2">Kelola lowongan pekerjaan perusahaan</p>
      </div>

      <!-- Action Section -->
      <div class="action-section mb-4">
        <a href="<?= base_url('lowongan/create') ?>" class="btn btn-brand">
          <i class="fas fa-plus me-2"></i>
          Tambah Lowongan
        </a>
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

      <!-- Search and Filter Section -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
          <form method="GET" action="<?= base_url('lowongan') ?>">
            <div class="row g-3 align-items-end">
              <div class="col-md-6">
                <label class="form-label">Judul Lowongan</label>
                <input type="text" name="search" class="form-control" placeholder="Cari lowongan..." value="<?= esc($search ?? '') ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                  <option value="">Semua Status</option>
                  <option value="dibuka" <?= ($status ?? '') === 'dibuka' ? 'selected' : '' ?>>Dibuka</option>
                  <option value="ditutup" <?= ($status ?? '') === 'ditutup' ? 'selected' : '' ?>>Ditutup</option>
                </select>
              </div>
              <div class="col-md-2">
                <button type="submit" class="btn btn-brand w-100">
                  <i class="fas fa-search"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Table Section -->
      <div class="card border-0 shadow-sm">
        <div class="card-header-custom">
          <div class="d-flex align-items-center justify-content-between">
            <h5 class="mb-0 fw-semibold text-white">Daftar Lowongan</h5>
            <span class="badge bg-white text-dark"><?= count($lowongan) ?> lowongan</span>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0" id="lowonganTable">
              <thead class="table-header-custom">
                <tr>
                  <th class="border-0 p-3">ID</th>
                  <th class="border-0 p-3">Judul Lowongan</th>
                  <th class="border-0 p-3">Posisi</th>
                  <th class="border-0 p-3">Lokasi</th>
                  <th class="border-0 p-3">Tanggal Tutup</th>
                  <th class="border-0 p-3">Status</th>
                  <th class="border-0 p-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($lowongan)): ?>
                  <tr>
                    <td colspan="7" class="text-center py-5">
                      <div class="empty-state">
                        <div class="empty-icon">
                          <i class="fas fa-rectangle-ad fa-4x text-muted mb-4"></i>
                        </div>
                        <h5 class="text-muted mb-2">Belum ada lowongan yang tersedia</h5>
                        <p class="text-muted mb-3">Mulai dengan menambahkan lowongan baru untuk merekrut kandidat</p>
                        <a href="<?= base_url('lowongan/create') ?>" class="btn btn-brand">
                          <i class="fas fa-plus me-2"></i>Tambah Lowongan Pertama
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($lowongan as $l): ?>
                    <tr>
                      <td class="p-3">
                        <span class="fw-bold text-primary">#<?= $l['id_lowongan'] ?></span>
                      </td>
                      <td class="p-3">
                        <div class="fw-bold text-dark"><?= esc($l['judul_lowongan']) ?></div>
                      </td>
                      <td class="p-3">
                        <span class="level-badge"><?= esc($l['nama_posisi'] ?? 'N/A') ?></span>
                      </td>
                      <td class="p-3">
                        <span class="text-muted">
                          <i class="fas fa-map-marker-alt me-1"></i><?= esc($l['lokasi_kerja']) ?>
                        </span>
                      </td>
                      <td class="p-3">
                        <span class="<?= $l['is_expired'] ? 'text-danger fw-bold' : 'text-dark' ?>">
                          <?= date('d M Y', strtotime($l['tanggal_ditutup'])) ?>
                        </span>
                      </td>
                      <td class="p-3">
                        <span class="status-badge <?= $l['status_badge_class'] ?>">
                          <?= ucfirst($l['status_lowongan']) ?>
                        </span>
                      </td>
                      <td class="p-3 text-center">
                        <div class="btn-group" role="group">
                          <a href="<?= base_url('lowongan/show/' . $l['id_lowongan']) ?>" class="btn btn-outline-success" title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                          </a>
                          <a href="<?= base_url('lowongan/edit/' . $l['id_lowongan']) ?>" class="btn btn-outline-primary" title="Edit">
                            <i class="fas fa-edit"></i>
                          </a>
                          <form method="post" action="<?= base_url('lowongan/delete/' . $l['id_lowongan']) ?>" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger" title="Hapus">
                              <i class="fas fa-trash-alt"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagination Section -->
        <?= view('templates/pagination', ['pager' => $pager ?? null, 'itemName' => 'lowongan']) ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>