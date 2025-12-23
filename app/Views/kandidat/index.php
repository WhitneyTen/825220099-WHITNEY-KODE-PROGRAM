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
            <i class="fas fa-user-check fa-lg"></i>
          </div>
          <div>
            <h1 class="page-title mb-0">KANDIDAT</h1>
            <div class="title-underline"></div>
          </div>
        </div>
        <p class="page-subtitle mt-2">Kelola kandidat yang melamar di perusahaan</p>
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
          <form method="GET" action="<?= base_url('kandidat') ?>">
            <div class="row g-3 align-items-end">
              <div class="col-md-10">
                <label class="form-label">Nama Kandidat</label>
                <input type="text" name="search" class="form-control" placeholder="Cari nama kandidat..." value="<?= esc($search ?? '') ?>">
              </div>
              <div class="col-md-1">
                <button type="submit" class="btn btn-brand w-100">
                  <i class="fas fa-search"></i>
                </button>
              </div>
              <div class="col-md-1">
                <a href="<?= base_url('kandidat/create') ?>" class="btn btn-success w-100" title="Tambah Kandidat">
                  <i class="fas fa-plus"></i>
                </a>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Table Section -->
      <div class="card border-0 shadow-sm">
        <div class="card-header-custom">
          <div class="d-flex align-items-center justify-content-between">
            <h5 class="mb-0 fw-semibold text-white">Daftar Kandidat</h5>
            <span class="badge bg-white text-dark"><?= count($kandidat) ?> kandidat</span>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-header-custom">
                <tr>
                  <th class="p-3">ID Kandidat</th>
                  <th class="p-3">Nama Kandidat</th>
                  <th class="p-3">Umur</th>
                  <th class="p-3">Email</th>
                  <th class="p-3">Dokumen CV</th>
                  <th class="p-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($kandidat)): ?>
                  <tr>
                    <td colspan="8" class="text-center py-5">
                      <div class="empty-state">
                        <div class="empty-icon">
                          <i class="fas fa-briefcase fa-4x text-muted mb-4"></i>
                        </div>
                        <h5 class="text-muted mb-2">Belum ada kandidat yang tersedia</h5>
                      </div>
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($kandidat as $k): ?>
                    <tr>
                      <td class="p-3">
                        <span class="fw-bold text-primary">#<?= $k['id_kandidat'] ?></span>
                      </td>
                      <td class="p-3">
                        <div class="fw-bold"><?= esc($k['namadepan']) ?> <?= esc($k['namabelakang']) ?></div>
                      </td>
                      <td class="p-3">
                        <?= esc($k['umur']) ?>
                      </td>
                      <td class="p-3">
                        <?= esc($k['email']) ?>
                      </td>
                      <td class="p-3">
                        <a href="<?= base_url('kandidat/download-cv/' . $k['dokumen_cv']) ?>"
                          class="btn btn-sm btn-outline-success"
                          target="_blank"
                          title="Lihat CV">
                          <i class="fas fa-file-pdf me-1"></i> Lihat CV
                        </a>
                      </td>

                      <td class="p-3 text-center">
                        <div class="btn-group" role="group">
                          <a href="<?= base_url('kandidat/show/' . $k['id_kandidat']) ?>" class="btn btn-outline-success" title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                          </a>
                          <a href="<?= base_url('kandidat/edit/' . $k['id_kandidat']) ?>" class="btn btn-outline-primary" title="Edit">
                            <i class="fas fa-edit"></i>
                          </a>
                          <form method="post" action="<?= base_url('kandidat/delete/' . $k['id_kandidat']) ?>" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Kandidat ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger" title="Hapus">
                              <i class="fas fa-trash-alt"></i>
                            </button>
                          </form>
                        </div>
                      </td>

                    <?php endforeach; ?>
                  <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagination Section -->
        <?= view('templates/pagination', ['pager' => $pager ?? null, 'itemName' => 'kandidat']) ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>