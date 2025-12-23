<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
/** Flash & error helpers */
$success = session()->getFlashdata('success');
$error   = session()->getFlashdata('error');
?>

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12 col-xxl-10 mx-auto">
      <!-- Header Section -->
      <div class="page-header mb-4">
        <div class="d-flex align-items-center">
          <div class="header-icon me-3">
            <i class="fas fa-box-archive fa-lg"></i>
          </div>
          <div>
            <h1 class="page-title mb-0">OFFBOARDING</h1>
            <div class="title-underline"></div>
          </div>
        </div>
        <p class="page-subtitle mt-2">Arsip karyawan yang keluar dari perusahaan</p>
      </div>

      <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="fas fa-check-circle me-2"></i><?= esc($success) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fas fa-exclamation-circle me-2"></i><?= esc($error) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Search and Filter Section -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
          <form method="GET" action="<?= base_url('keluar') ?>">
            <div class="row g-3 align-items-end">
              <div class="col-md-3">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="<?= esc($start_date ?? '') ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="<?= esc($end_date ?? '') ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label">Nama Karyawan</label>
                <input type="text" name="search" class="form-control" placeholder="Cari nama..." value="<?= esc($search ?? '') ?>">
              </div>
              <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                  <option value="">Semua Status</option>
                  <option value="RESIGN" <?= ($status ?? '') === 'RESIGN' ? 'selected' : '' ?>>RESIGN</option>
                  <option value="PHK" <?= ($status ?? '') === 'PHK' ? 'selected' : '' ?>>PHK</option>
                  <option value="PENSIUN" <?= ($status ?? '') === 'PENSIUN' ? 'selected' : '' ?>>PENSIUN</option>
                </select>
              </div>
              <div class="col-md-1">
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
            <h5 class="mb-0 fw-semibold text-white">Daftar Karyawan Keluar</h5>
            <span class="badge bg-white text-dark"><?= count($keluar) ?> arsip</span>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-header-custom">
                <tr>
                  <th class="border-0 py-3 px-4">ID</th>
                  <th class="border-0 py-3 px-4">Nama Karyawan</th>
                  <th class="border-0 py-3 px-4">Jenis Keluar</th>
                  <th class="border-0 py-3 px-4">Tanggal Keluar</th>
                  <th class="border-0 py-3 px-4">Alasan</th>
                  <th class="border-0 py-3 px-4 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($keluar)): ?>
                  <tr>
                    <td colspan="6" class="text-center py-5">
                      <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                      <p class="text-muted">Belum ada arsip karyawan keluar</p>
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($keluar as $k): ?>
                    <tr>
                      <td class="py-3 px-4"><?= $k['id_keluar'] ?></td>
                      <td class="py-3 px-4">
                        <div class="fw-bold text-dark"><?= esc($k['namadepan'] . ' ' . $k['namabelakang']) ?></div>
                      </td>
                      <td class="py-3 px-4">
                        <span class="badge <?= $k['badge_class'] ?>"><?= esc($k['status_keluar']) ?></span>
                      </td>
                      <td class="py-3 px-4">
                        <?= date('d-m-Y', strtotime($k['tanggal_keluar'])) ?>
                      </td>
                      <td class="py-3 px-4">
                        <?php if (!empty($k['alasan_keluar'])): ?>
                          <?= esc(mb_substr($k['alasan_keluar'], 0, 50)) . (mb_strlen($k['alasan_keluar']) > 50 ? '...' : '') ?>
                        <?php else: ?>
                          <span class="text-muted">-</span>
                        <?php endif; ?>
                      </td>
                      <td class="py-3 px-4 text-center">
                        <a href="<?= base_url('keluar/show/' . $k['id_keluar']) ?>" class="btn btn-outline-success" title="Lihat Detail">
                          <i class="fas fa-eye"></i>
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagination Section -->
        <?= view('templates/pagination', ['pager' => $pager ?? null, 'itemName' => 'arsip']) ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
