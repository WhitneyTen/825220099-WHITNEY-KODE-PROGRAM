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
            <i class="fas fa-id-badge fa-lg"></i>
          </div>
          <div>
            <h1 class="page-title mb-0">POSISI</h1>
            <div class="title-underline"></div>
          </div>
        </div>
        <p class="page-subtitle mt-2">Kelola posisi dalam perusahaan</p>
      </div>

      <!-- Action Section -->
      <div class="action-section mb-4">
        <a href="<?= base_url('posisi/create') ?>" class="btn btn-brand">
          <i class="fas fa-plus fa-lg"></i>
          Tambah Posisi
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
          <form method="GET" action="<?= base_url('posisi') ?>">
            <div class="row g-3 align-items-end">
              <div class="col-md-4">
                <label class="form-label">Nama Posisi</label>
                <input type="text" name="search" class="form-control" placeholder="Cari posisi..." value="<?= esc($search ?? '') ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label">Level</label>
                <select name="level" class="form-select">
                  <option value="">Semua Level</option>
                  <option value="Staff" <?= ($level ?? '') === 'Staff' ? 'selected' : '' ?>>Staff</option>
                  <option value="Manager" <?= ($level ?? '') === 'Manager' ? 'selected' : '' ?>>Manager</option>
                </select>
              </div>
              <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                  <option value="">Semua Status</option>
                  <option value="terpenuhi" <?= ($status ?? '') === 'terpenuhi' ? 'selected' : '' ?>>Terpenuhi</option>
                  <option value="tidak-terpenuhi" <?= ($status ?? '') === 'tidak-terpenuhi' ? 'selected' : '' ?>>Tidak Terpenuhi</option>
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
            <h5 class="mb-0 fw-semibold text-white">Daftar Posisi</h5>
            <span class="badge bg-white text-dark"><?= count($posisi) ?> posisi</span>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0" id="posisiTable">
              <thead class="table-header-custom">
                <tr>
                  <th class="border-0 p-3">ID Posisi</th>
                  <th class="border-0 p-3">Nama Posisi</th>
                  <th class="border-0 p-3">Level</th>
                  <th class="border-0 p-3">Gaji Awal</th>
                  <th class="border-0 p-3">Karyawan Ideal</th>
                  <th class="border-0 p-3">Karyawan Sekarang</th>
                  <th class="border-0 p-3">Status</th>
                  <th class="border-0 p-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($posisi)): ?>
                  <tr>
                    <td colspan="8" class="text-center py-5">
                      <div class="empty-state">
                        <div class="empty-icon">
                          <i class="fas fa-briefcase fa-4x text-muted mb-4"></i>
                        </div>
                        <h5 class="text-muted mb-2">Belum ada posisi yang tersedia</h5>
                        <p class="text-muted mb-3">Mulai dengan menambahkan posisi baru untuk mengelola Posisi di Perusahaan Buymore </p>
                        <a href="<?= base_url('posisi/create') ?>" class="btn btn-brand">
                          <i class="fas fa-plus me-2"></i>Tambah Posisi Pertama
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($posisi as $p): ?>
                    <tr>
                      <td class="p-3">
                        <span class="fw-bold text-primary">#<?= $p['id_posisi'] ?></span>
                      </td>
                      <td class="p-3">
                        <div class="fw-bold text-dark"><?= esc($p['nama_posisi']) ?></div>
                      </td>
                      <td class="p-3">
                        <span class="level-badge"><?= esc($p['level_posisi']) ?></span>
                      </td>
                      <td class="p-3">
                        <span class="salary-amount">Rp <?= number_format($p['gaji_awal'], 0, ',', '.') ?></span>
                      </td>
                      <td class="p-3">
                        <span class="fw-bold text-dark"><?= $p['jumlah_karyawan_ideal'] ?></span>
                      </td>
                      <td class="p-3">
                        <span class="fw-bold text-dark"><?= $p['karyawan_sekarang'] ?? 0 ?></span>
                      </td>
                      <td class="p-3">
                        <span class="status-badge <?= $p['badge_class'] ?>">
                          <?php if ($p['badge_class'] === 'success'): ?>
                            <i class="fas fa-check-circle"></i>
                          <?php else: ?>
                            <i class="fas fa-exclamation-circle"></i>
                          <?php endif; ?>
                          <?= esc($p['status_text']) ?>
                        </span>
                      </td>
                      <td class="p-3 text-center">
                        <div class="btn-group" role="group">
                          <a href="<?= base_url('posisi/show/' . $p['id_posisi']) ?>" class="btn btn-outline-success" title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                          </a>
                          <a href="<?= base_url('posisi/edit/' . $p['id_posisi']) ?>" class="btn btn-outline-primary" title="Edit">
                            <i class="fas fa-edit"></i>
                          </a>
                          <form method="post" action="<?= base_url('posisi/delete/' . $p['id_posisi']) ?>" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus posisi ini?')">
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
        <?= view('templates/pagination', ['pager' => $pager ?? null, 'itemName' => 'posisi']) ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>