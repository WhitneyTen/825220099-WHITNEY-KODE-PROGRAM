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
      <div class="page-header mb-4">
        <div class="d-flex align-items-center">
          <div class="header-icon me-3">
            <i class="fas fa-clipboard-check fa-lg"></i>
          </div>
          <div>
            <h1 class="page-title mb-0">IZIN KARYAWAN</h1>
            <div class="title-underline"></div>
          </div>
        </div>
        <p class="page-subtitle mt-2">Kelola dan setujui pengajuan izin karyawan</p>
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

      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
          <form method="GET" action="<?= base_url('izin') ?>">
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
                  <option value="PENDING" <?= ($status ?? '') === 'PENDING' ? 'selected' : '' ?>>PENDING</option>
                  <option value="APPROVED" <?= ($status ?? '') === 'APPROVED' ? 'selected' : '' ?>>APPROVED</option>
                  <option value="REJECTED" <?= ($status ?? '') === 'REJECTED' ? 'selected' : '' ?>>REJECTED</option>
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
            <h5 class="mb-0 fw-semibold text-white">Daftar Pengajuan Izin</h5>
            <span class="badge bg-white text-dark"><?= count($izin) ?> pengajuan</span>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-header-custom">
                <tr>
                  <th class="p-3">ID Izin</th>
                  <th class="p-3">Nama Karyawan</th>
                  <th class="p-3">Tanggal Izin</th>
                  <th class="p-3">Jenis Izin</th>
                  <th class="p-3">Durasi</th>
                  <th class="p-3">Status</th>
                  <th class="p-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($izin)): ?>
                  <tr>
                    <td colspan="7" class="text-center py-5">
                      <div class="empty-state">
                        <div class="empty-icon">
                          <i class="fas fa-clipboard-list fa-4x text-muted mb-4"></i>
                        </div>
                        <h5 class="text-muted mb-2">Tidak ada pengajuan izin</h5>
                      </div>
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($izin as $i): ?>
                    <tr>
                      <td class="p-3">
                        <span class="fw-bold text-primary">#<?= $i['id_izin'] ?></span>
                      </td>
                      <td class="p-3">
                        <div class="fw-bold"><?= esc($i['nama_lengkap']) ?></div>
                      </td>
                      <td class="p-3"><?= date('d M Y', strtotime($i['tanggal_izin'])) ?></td>
                      <td class="p-3">
                        <span class="badge bg-secondary"><?= esc($i['jenis_izin']) ?></span>
                      </td>
                      <td class="p-3"><?= $i['durasi_izin'] ?> Hari</td>
                      <td class="p-3">
                        <span class="badge bg-<?= $i['badge_class'] ?>"><?= esc($i['status_persetujuanIzin']) ?></span>
                      </td>
                      <td class="p-3 text-center">
                        <?php if ($i['status_persetujuanIzin'] === 'PENDING'): ?>
                          <a href="<?= base_url('izin/show/' . $i['id_izin']) ?>" class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-clipboard-check"></i>
                          </a>
                        <?php else: ?>
                          <a href="<?= base_url('izin/show/' . $i['id_izin']) ?>" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-eye"></i>
                          </a>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <?= view('templates/pagination', ['pager' => $pager ?? null, 'itemName' => 'pengajuan izin']) ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>