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
            <i class="fas fa-envelope-open-text fa-lg"></i>
          </div>
          <div>
            <h1 class="page-title mb-0">LAMARAN & REKRUTMEN</h1>
            <div class="title-underline"></div>
          </div>
        </div>
        <p class="page-subtitle mt-2">Kelola lamaran kandidat yang masuk</p>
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
          <form method="get" action="<?= base_url('lamaran') ?>">
            <div class="row g-3 align-items-center">
              <div class="col-md-6">
                <input type="text" class="form-control" name="search" placeholder="Cari nama kandidat..."
                  value="<?= esc($search ?? '') ?>">
              </div>
              <div class="col-md-4">
                <select class="form-select" name="status">
                  <option value="">Semua Status</option>
                  <option value="pending" <?= ($statusFilter == 'pending') ? 'selected' : '' ?>>Belum Diproses</option>
                  <option value="screening" <?= ($statusFilter == 'screening') ? 'selected' : '' ?>>Screening</option>
                  <option value="interview" <?= ($statusFilter == 'interview') ? 'selected' : '' ?>>Interview</option>
                  <option value="percobaan" <?= ($statusFilter == 'percobaan') ? 'selected' : '' ?>>Masa Percobaan</option>
                  <option value="diterima" <?= ($statusFilter == 'diterima') ? 'selected' : '' ?>>Diterima</option>
                  <option value="ditolak" <?= ($statusFilter == 'ditolak') ? 'selected' : '' ?>>Ditolak</option>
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
            <h5 class="mb-0 fw-semibold text-white">Daftar Lamaran</h5>
            <span class="badge bg-white text-dark"><?= count($lamaran) ?> lamaran</span>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-header-custom">
                <tr>
                  <th class="p-3">ID Lamaran</th>
                  <th class="p-3">Nama Kandidat</th>
                  <th class="p-3">Posisi</th>
                  <th class="p-3">Status Lamaran</th>
                  <th class="p-3">Tanggal Lamaran</th>
                  <th class="p-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($lamaran)): ?>
                  <tr>
                    <td colspan="6" class="text-center py-5">
                      <div class="empty-state">
                        <div class="empty-icon">
                          <i class="fas fa-envelope-open fa-4x text-muted mb-4"></i>
                        </div>
                        <h5 class="text-muted mb-2">Belum ada lamaran yang masuk</h5>
                      </div>
                    </td>
                  </tr>
                <?php else: ?>
                  <?php
                  $lamaranModel = new \App\Models\LamaranModel();
                  foreach ($lamaran as $l):
                    $badge = $lamaranModel->getStatusBadge($l['smart_status']);
                    $nextAction = $lamaranModel->getNextAction($l['smart_status']);
                  ?>
                    <tr>
                      <td class="p-3">
                        <span class="fw-bold text-primary">#<?= $l['id_lamaran'] ?></span>
                      </td>
                      <td class="p-3">
                        <div class="fw-bold"><?= esc($l['nama_kandidat']) ?></div>
                      </td>
                      <td class="p-3">
                        <span class="badge bg-light text-dark"><?= esc($l['nama_posisi']) ?></span>
                      </td>
                      <td class="p-3">
                        <span class="badge <?= $badge['class'] ?>">
                          <?= $badge['text'] ?>
                        </span>
                      </td>
                      <td class="p-3">
                        <span class="text-muted"><?= date('d M Y', strtotime($l['tanggal_lamaran'])) ?></span>
                      </td>
                      <td class="p-3 text-center">
                        <div class="btn-group" role="group">
                          <a href="<?= base_url('lamaran/show/' . $l['id_lamaran']) ?>" class="btn btn-outline-success" title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                          </a>
                          <form method="post" action="<?= base_url('lamaran/delete/' . $l['id_lamaran']) ?>" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Lamaran ini?')">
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

        <?= view('templates/pagination', ['pager' => $pager ?? null, 'itemName' => 'lamaran']) ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>