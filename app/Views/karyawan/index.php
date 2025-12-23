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
            <i class="fas fa-users fa-lg"></i>
          </div>
          <div>
            <h1 class="page-title mb-0">KARYAWAN</h1>
            <div class="title-underline"></div>
          </div>
        </div>
        <p class="page-subtitle mt-2">Kelola data karyawan perusahaan</p>
      </div>

      <!-- Action Section -->
      <div class="action-section mb-4">
        <a href="<?= base_url('karyawan/create') ?>" class="btn btn-brand">
          <i class="fas fa-plus fa-lg"></i>
          Tambah Karyawan
        </a>
        <!-- <button type="button" class="btn btn-outline-primary ms-auto" onclick="window.print()">
          <i class="fa fa-print"></i> Cetak
        </button> -->
      </div>

      <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show">
          <i class="fas fa-check-circle me-2"></i><?= esc($success) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
          <i class="fas fa-exclamation-circle me-2"></i><?= esc(session()->getFlashdata('error')) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Search and Filter Section -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
          <form method="get" action="<?= base_url('karyawan') ?>">
            <div class="row g-3 align-items-center">
              <div class="col-md-6">
                <input type="text" class="form-control" name="search" placeholder="Cari NIK, nama, email login..."
                  value="<?= esc($search ?? '') ?>">
              </div>
              <div class="col-md-4">
                <select class="form-select" name="status">
                  <option value="">Semua Status</option>
                  <option value="Aktif" <?= ($filterStatus == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                  <option value="Non-aktif" <?= ($filterStatus == 'Non-aktif') ? 'selected' : '' ?>>Non-aktif</option>
                  <option value="Pensiun" <?= ($filterStatus == 'Pensiun') ? 'selected' : '' ?>>Pensiun</option>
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
            <h5 class="mb-0 fw-semibold text-white">Daftar Karyawan</h5>
            <span class="badge bg-white text-dark"><?= count($karyawan) ?> karyawan</span>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-header-custom">
                <tr>
                  <th class="p-3">ID</th>
                  <th class="p-3">NIK</th>
                  <th class="p-3">Nama Lengkap</th>
                  <th class="p-3">Email Login</th>
                  <th class="p-3">Posisi</th>
                  <th class="p-3">Status</th>
                  <th class="p-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($karyawan)): ?>
                  <tr>
                    <td colspan="7" class="text-center py-5">
                      <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                      <p class="text-muted">Belum ada data karyawan</p>
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($karyawan as $k): ?>
                    <tr>
                      <td class="p-3"><?= $k['id'] ?></td>
                      <td class="p-3"><?= esc($k['NIK']) ?></td>
                      <td class="p-3 fw-bold"><?= esc($k['namadepan'] . ' ' . $k['namabelakang']) ?></td>
                      <td class="p-3"><?= esc($k['username']) ?></td>
                      <td class="p-3">
                        <?php if (!empty($k['nama_posisi'])): ?>
                          <span class="badge bg-light text-dark"><?= esc($k['nama_posisi']) ?></span>
                        <?php else: ?>
                          <span class="text-muted">-</span>
                        <?php endif; ?>
                      </td>
                      <td class="p-3">
                        <span class="badge bg-<?= $k['badge_class'] ?>"><?= esc($k['status']) ?></span>
                      </td>
                      <td class="p-3 text-center">
                        <div class="btn-group">
                          <a href="<?= base_url('karyawan/show/' . $k['id']) ?>" class="btn btn-outline-success btn-sm" title="Lihat">
                            <i class="fas fa-eye"></i>
                          </a>
                          <a href="<?= base_url('karyawan/edit/' . $k['id']) ?>" class="btn btn-outline-primary btn-sm" title="Edit">
                            <i class="fas fa-edit"></i>
                          </a>
                          <?php if ($k['status'] === 'Aktif'): ?>
                            <a href="<?= base_url('keluar/create/' . $k['id']) ?>" class="btn btn-outline-warning btn-sm" title="Keluar">
                              <i class="fas fa-sign-out-alt"></i>
                            </a>
                          <?php endif; ?>
                          <form method="post" action="<?= base_url('karyawan/delete/' . $k['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus karyawan ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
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

        <?= view('templates/pagination', ['pager' => $pager ?? null, 'itemName' => 'karyawan']) ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>