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
        <div class="d-flex align-items-center">
          <div class="header-icon me-3">
            <i class="fas fa-clipboard-check fa-lg"></i>
          </div>
          <div>
            <h1 class="page-title mb-0">IZIN</h1>
            <div class="title-underline"></div>
          </div>
        </div>
        <p class="page-subtitle mt-2">Riwayat pengajuan izin Anda</p>
      </div>

      <!-- Action Section -->
      <div class="action-section mb-4">
        <a href="<?= base_url('izin/create') ?>" class="btn btn-brand">
          <i class="fas fa-plus fa-lg"></i>
          Ajukan Izin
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

      <!-- Search Section -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
          <form method="GET" action="<?= base_url('izin/my-izin') ?>">
            <div class="row g-3 align-items-end">
              <div class="col-md-5">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="<?= esc($start_date ?? '') ?>">
              </div>
              <div class="col-md-5">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="<?= esc($end_date ?? '') ?>">
              </div>
              <div class="col-md-2">
                <button type="submit" class="btn btn-brand w-100">
                  <i class="fas fa-search me-2"></i>Cari
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Table Section -->
      <div class="card border-0 shadow-sm">
        <div class="card-header-custom">
          <h5 class="mb-0 fw-semibold text-white">Riwayat Izin</h5>
        </div>

        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-header-custom">
                <tr>
                  <th class="p-3">Tanggal Izin</th>
                  <th class="p-3">Jenis Izin</th>
                  <th class="p-3">Durasi</th>
                  <th class="p-3">Status</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($izin)): ?>
                  <tr>
                    <td colspan="4" class="text-center py-5">
                      <div class="empty-state">
                        <div class="empty-icon">
                          <i class="fas fa-clipboard-list fa-4x text-muted mb-4"></i>
                        </div>
                        <h5 class="text-muted mb-2">Belum ada pengajuan izin</h5>
                        <p class="text-muted mb-3">Mulai dengan menambahkan pengajuan izin baru</p>
                        <a href="<?= base_url('izin/create') ?>" class="btn btn-brand">
                          <i class="fas fa-plus me-2"></i>Ajukan Izin
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($izin as $i): ?>
                    <tr>
                      <td><?= date('d M Y', strtotime($i['tanggal_izin'])) ?></td>
                      <td><?= esc($i['jenis_izin']) ?></td>
                      <td><?= $i['durasi_izin'] ?> hari</td>
                      <td>
                        <span class="badge bg-<?= esc($i['badge_class']) ?>"><?= esc($i['status_persetujuanIzin']) ?></span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagination Section -->
        <?= view('templates/pagination', ['pager' => $pager ?? null, 'itemName' => 'izin']) ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>