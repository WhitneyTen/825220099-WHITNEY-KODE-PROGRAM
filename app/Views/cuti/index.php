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
            <h1 class="page-title mb-0">CUTI KARYAWAN</h1>
            <div class="title-underline"></div>
          </div>
        </div>
        <p class="page-subtitle mt-2">Kelola dan setujui pengajuan cuti karyawan</p>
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
          <form method="GET" action="<?= base_url('cuti') ?>">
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

      <div class="card border-0 shadow-sm">
        <div class="card-header-custom">
          <div class="d-flex align-items-center justify-content-between">
            <h5 class="mb-0 fw-semibold text-white">Daftar Pengajuan Cuti</h5>
            <span class="badge bg-white text-dark"><?= count($cuti) ?> pengajuan</span>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-header-custom">
                <tr>
                  <th class="p-3">ID Cuti</th>
                  <th class="p-3">Nama Karyawan</th>
                  <th class="p-3">Tanggal Cuti</th>
                  <th class="p-3">Jenis Cuti</th>
                  <th class="p-3">Durasi</th>
                  <th class="p-3">Status</th>
                  <th class="p-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($cuti)): ?>
                  <tr>
                    <td colspan="7" class="text-center py-5">
                      <div class="empty-state">
                        <div class="empty-icon">
                          <i class="fas fa-clipboard-list fa-4x text-muted mb-4"></i>
                        </div>
                        <h5 class="text-muted mb-2">Tidak ada pengajuan cuti</h5>
                      </div>
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($cuti as $c): ?>
                    <tr>
                      <td class="p-3">
                        <span class="fw-bold text-primary">#<?= $c['id_cuti'] ?></span>
                      </td>
                      <td class="p-3">
                        <div class="fw-bold"><?= esc($c['nama_lengkap']) ?></div>
                      </td>
                      <td class="p-3"><?= date('d M Y', strtotime($c['tanggal_cuti'])) ?></td>
                      <td class="p-3">
                        <span class="badge bg-secondary"><?= esc($c['jenis_cuti']) ?></span>
                      </td>
                      <td class="p-3"><?= $c['durasi_cuti'] ?> Hari</td>
                      <td class="p-3">
                        <span class="badge bg-<?= $c['badge_class'] ?>"><?= esc($c['status_persetujuanCuti']) ?></span>
                      </td>
                      <td class="p-3 text-center">
                        <?php if ($c['status_persetujuanCuti'] === 'PENDING'): ?>
                          <a href="<?= base_url('cuti/show/' . $c['id_cuti']) ?>" class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-clipboard-check"></i>
                          </a>
                        <?php else: ?>
                          <a href="<?= base_url('cuti/show/' . $c['id_cuti']) ?>" class="btn btn-outline-success btn-sm">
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

        <?= view('templates/pagination', ['pager' => $pager ?? null, 'itemName' => 'pengajuan cuti']) ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>