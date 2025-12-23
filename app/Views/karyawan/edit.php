<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>

<?php
/** Flash & error helpers */
$success = session()->getFlashdata('success');
$errors  = session()->getFlashdata('errors') ?? [];

// Helper function untuk cek apakah field punya error
function hasError($errors, $fieldName)
{
  if (isset($errors[$fieldName])) {
    return 'is-invalid';
  }
  return '';
}
?>

<div class="container-fluid py-4">
  <div class="row">
    <div class="col-12 col-xxl-10 mx-auto">
      <!-- Header Section -->
      <div class="page-header mb-4">
        <div class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <i class="fas fa-edit fa-lg me-3"></i>
            <div>
              <h1 class="page-title mb-0">Edit Data Karyawan</h1>
              <div class="title-underline"></div>
            </div>
          </div>
          <a href="<?= base_url('karyawan/show/' . $karyawan['id']) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-2"></i>Kembali
          </a>
        </div>
      </div>

      <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show">
          <i class="fas fa-check-circle me-2"></i><?= esc($success) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
          <i class="fas fa-exclamation-circle me-2"></i>
          <strong>Terdapat kesalahan:</strong>
          <ul class="mb-0 mt-2">
            <?php foreach ($errors as $field => $error): ?>
              <li><?= esc($error) ?></li>
            <?php endforeach; ?>
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
          <i class="fas fa-exclamation-circle me-2"></i><?= esc(session()->getFlashdata('error')) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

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
          <!-- FORM untuk Tab General & Dokumen (bukan untuk Tab Akun) -->
          <form id="formUpdateKaryawan" action="<?= base_url('karyawan/update/' . $karyawan['id']) ?>" method="post" enctype="multipart/form-data" novalidate class="needs-validation">
            <?= csrf_field() ?>

            <!-- Hidden input untuk id_kandidat -->
            <input type="hidden" name="id_kandidat" value="<?= esc($karyawan['id_kandidat'] ?? '') ?>">

            <div class="tab-content">
              <!-- TAB 1: GENERAL / FORM EDIT -->
              <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">

                <h6 class="mb-3 fw-semibold"><i class="fas fa-user me-2"></i>Data Pribadi</h6>

                <?php if (!empty($kandidatData)): ?>
                  <div class="alert alert-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Data dari Kandidat:</strong> Nama Depan, Nama Belakang, Tanggal Lahir, dan Jenis Kelamin diambil dari kandidat (readonly). Telepon, Domisili, dan Pendidikan Terakhir dapat diubah dan akan tersinkronisasi dengan kandidat.
                  </div>
                <?php endif; ?>

                <div class="row g-4">
                  <!-- NIK -->
                  <div class="col-12 col-md-6">
                    <label for="NIK" class="form-label">
                      <i class="fas fa-id-card me-2"></i>
                      NIK <span class="text-danger">*</span>
                    </label>
                    <input id="NIK" type="text" name="NIK"
                      class="form-control <?= hasError($errors, 'NIK') ?>"
                      placeholder="16 digit NIK"
                      value="<?= old('NIK', $karyawan['NIK']) ?>"
                      maxlength="50">
                    <div class="invalid-feedback"><?= $errors['NIK'] ?? '' ?></div>
                  </div>

                  <!-- Nomor Karyawan -->
                  <div class="col-12 col-md-6">
                    <label for="nomor_karyawan" class="form-label">
                      <i class="fas fa-hashtag me-2"></i>
                      Nomor Karyawan
                    </label>
                    <input id="nomor_karyawan" type="text" name="nomor_karyawan"
                      class="form-control <?= hasError($errors, 'nomor_karyawan') ?>"
                      placeholder="Contoh: EMP001"
                      value="<?= old('nomor_karyawan', $karyawan['nomor_karyawan']) ?>">
                    <small class="text-muted">Nomor identitas untuk presensi fingerprint</small>
                    <div class="invalid-feedback"><?= $errors['nomor_karyawan'] ?? '' ?></div>
                  </div>

                  <!-- Nama Depan (Readonly dari Kandidat) -->
                  <div class="col-12 col-md-6">
                    <label for="namadepan" class="form-label">
                      <i class="fas fa-user me-2"></i>
                      Nama Depan
                    </label>
                    <input id="namadepan" type="text" name="namadepan"
                      class="form-control bg-light"
                      placeholder="Nama depan"
                      value="<?= old('namadepan', isset($kandidatData) && !empty($kandidatData['namadepan']) ? $kandidatData['namadepan'] : '') ?>"
                      readonly>
                    <small class="text-muted"><i class="fas fa-info-circle"></i> Data dari kandidat (readonly)</small>
                  </div>

                  <!-- Nama Belakang (Readonly dari Kandidat) -->
                  <div class="col-12 col-md-6">
                    <label for="namabelakang" class="form-label">
                      <i class="fas fa-user me-2"></i>
                      Nama Belakang
                    </label>
                    <input id="namabelakang" type="text" name="namabelakang"
                      class="form-control bg-light"
                      placeholder="Nama belakang"
                      value="<?= old('namabelakang', isset($kandidatData) && !empty($kandidatData['namabelakang']) ? $kandidatData['namabelakang'] : '') ?>"
                      readonly>
                    <small class="text-muted"><i class="fas fa-info-circle"></i> Data dari kandidat (readonly)</small>
                  </div>

                  <!-- Email Login (READONLY) -->
                  <div class="col-12 col-md-6">
                    <label for="username" class="form-label">
                      <i class="fas fa-envelope me-2"></i>
                      Email Login <span class="badge bg-warning ms-2">Login Active</span>
                    </label>
                    <input id="username" type="email" name="username"
                      class="form-control bg-light"
                      value="<?= old('username', $karyawan['username']) ?>"
                      readonly>
                    <small class="text-danger">
                      <i class="fas fa-lock me-1"></i>
                      Email digunakan untuk login dan tidak dapat diubah
                    </small>
                  </div>

                  <!-- Telepon (Bisa diubah, akan sinkron ke kandidat) -->
                  <div class="col-12 col-md-6">
                    <label for="telepon" class="form-label">
                      <i class="fas fa-phone me-2"></i>
                      Telepon <span class="text-danger">*</span>
                    </label>
                    <input id="telepon" type="text" name="telepon"
                      class="form-control <?= hasError($errors, 'telepon') ?>"
                      placeholder="08xxxxxxxxxx"
                      value="<?= old('telepon', isset($kandidatData) && !empty($kandidatData['telepon']) ? $kandidatData['telepon'] : '') ?>">
                    <?php if (isset($kandidatData) && !empty($kandidatData)): ?>
                      <small class="text-muted"><i class="fas fa-sync-alt"></i> Perubahan akan tersinkronisasi ke kandidat</small>
                    <?php endif; ?>
                    <div class="invalid-feedback"><?= $errors['telepon'] ?? '' ?></div>
                  </div>

                  <!-- Tanggal Lahir (Readonly dari Kandidat) -->
                  <div class="col-12 col-md-6">
                    <label for="tanggal_lahir" class="form-label">
                      <i class="fas fa-calendar me-2"></i>
                      Tanggal Lahir
                    </label>
                    <input id="tanggal_lahir" type="date" name="tanggal_lahir"
                      class="form-control bg-light"
                      value="<?= old('tanggal_lahir', isset($kandidatData) && !empty($kandidatData['tanggal_lahir']) ? $kandidatData['tanggal_lahir'] : '') ?>"
                      readonly>
                    <small class="text-muted"><i class="fas fa-info-circle"></i> Data dari kandidat (readonly)</small>
                  </div>

                  <!-- Jenis Kelamin (Readonly dari Kandidat) -->
                  <div class="col-12 col-md-6">
                    <label for="jenis_kelamin" class="form-label">
                      <i class="fas fa-venus-mars me-2"></i>
                      Jenis Kelamin
                    </label>
                    <?php
                    $jenisKelaminValue = old('jenis_kelamin', isset($kandidatData) && !empty($kandidatData['jenis_kelamin']) ? $kandidatData['jenis_kelamin'] : '');
                    ?>
                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-select bg-light" disabled>
                      <option value="">-- Pilih --</option>
                      <option value="Laki-laki" <?= $jenisKelaminValue === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                      <option value="Perempuan" <?= $jenisKelaminValue === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                    <input type="hidden" name="jenis_kelamin" value="<?= esc($jenisKelaminValue) ?>">
                    <small class="text-muted"><i class="fas fa-info-circle"></i> Data dari kandidat (readonly)</small>
                  </div>

                  <!-- Alamat -->
                  <div class="col-12">
                    <label for="alamat" class="form-label">
                      <i class="fas fa-map-marker-alt me-2"></i>
                      Alamat KTP
                    </label>
                    <textarea id="alamat" name="alamat" class="form-control <?= hasError($errors, 'alamat') ?>"
                      rows="2" placeholder="Alamat lengkap sesuai KTP"><?= old('alamat', $karyawan['alamat']) ?></textarea>
                    <div class="invalid-feedback"><?= $errors['alamat'] ?? '' ?></div>
                  </div>

                  <!-- Domisili (Bisa diubah, akan sinkron ke kandidat) -->
                  <div class="col-12 col-md-6">
                    <label for="domisili" class="form-label">
                      <i class="fas fa-home me-2"></i>
                      Domisili
                    </label>
                    <input id="domisili" type="text" name="domisili"
                      class="form-control <?= hasError($errors, 'domisili') ?>"
                      placeholder="Kota domisili saat ini"
                      value="<?= old('domisili', isset($kandidatData) && !empty($kandidatData['domisili']) ? $kandidatData['domisili'] : '') ?>">
                    <?php if (isset($kandidatData) && !empty($kandidatData)): ?>
                      <small class="text-muted"><i class="fas fa-sync-alt"></i> Perubahan akan tersinkronisasi ke kandidat</small>
                    <?php endif; ?>
                    <div class="invalid-feedback"><?= $errors['domisili'] ?? '' ?></div>
                  </div>

                  <!-- Agama -->
                  <div class="col-12 col-md-6">
                    <label for="agama" class="form-label">
                      <i class="fas fa-pray me-2"></i>
                      Agama
                    </label>
                    <select id="agama" name="agama" class="form-select <?= hasError($errors, 'agama') ?>">
                      <option value="">-- Pilih --</option>
                      <?php $agamaList = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']; ?>
                      <?php foreach ($agamaList as $ag): ?>
                        <option value="<?= $ag ?>" <?= old('agama', $karyawan['agama']) === $ag ? 'selected' : '' ?>><?= $ag ?></option>
                      <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= $errors['agama'] ?? '' ?></div>
                  </div>

                  <!-- Status Pernikahan -->
                  <div class="col-12 col-md-6">
                    <label for="status_pernikahan" class="form-label">
                      <i class="fas fa-ring me-2"></i>
                      Status Pernikahan
                    </label>
                    <select id="status_pernikahan" name="status_pernikahan" class="form-select <?= hasError($errors, 'status_pernikahan') ?>">
                      <option value="">-- Pilih --</option>
                      <option value="Belum Menikah" <?= old('status_pernikahan', $karyawan['status_pernikahan']) === 'Belum Menikah' ? 'selected' : '' ?>>Belum Menikah</option>
                      <option value="Menikah" <?= old('status_pernikahan', $karyawan['status_pernikahan']) === 'Menikah' ? 'selected' : '' ?>>Menikah</option>
                      <option value="Cerai" <?= old('status_pernikahan', $karyawan['status_pernikahan']) === 'Cerai' ? 'selected' : '' ?>>Cerai</option>
                    </select>
                    <div class="invalid-feedback"><?= $errors['status_pernikahan'] ?? '' ?></div>
                  </div>

                  <!-- Pendidikan Terakhir -->
                  <div class="col-12 col-md-6">
                    <label for="pendidikan_terakhir" class="form-label">
                      <i class="fas fa-graduation-cap me-2"></i>
                      Pendidikan Terakhir
                    </label>
                    <input id="pendidikan_terakhir" type="text" name="pendidikan_terakhir"
                      class="form-control <?= hasError($errors, 'pendidikan_terakhir') ?>"
                      placeholder="Contoh: S1 Akuntansi"
                      value="<?= old('pendidikan_terakhir', isset($kandidatData) && !empty($kandidatData['pendidikan_terakhir']) ? $kandidatData['pendidikan_terakhir'] : '') ?>">
                    <?php if (isset($kandidatData) && !empty($kandidatData)): ?>
                      <small class="text-muted"><i class="fas fa-sync-alt"></i> Perubahan akan tersinkronisasi ke kandidat</small>
                    <?php endif; ?>
                    <div class="invalid-feedback"><?= $errors['pendidikan_terakhir'] ?? '' ?></div>
                  </div>
                </div>

                <hr class="my-4">
                <h6 class="mb-3 fw-semibold"><i class="fas fa-briefcase me-2"></i>Data Pekerjaan</h6>

                <div class="row g-4">
                  <!-- Posisi -->
                  <div class="col-12 col-md-6">
                    <label for="id_posisi" class="form-label">
                      <i class="fas fa-user-tie me-2"></i>
                      Posisi <span class="text-danger">*</span>
                    </label>
                    <select id="id_posisi" name="id_posisi" class="form-select <?= hasError($errors, 'id_posisi') ?>">
                      <option value="">-- Pilih Posisi --</option>
                      <?php foreach ($posisi as $p): ?>
                        <option value="<?= $p['id_posisi'] ?>" <?= old('id_posisi', $karyawan['id_posisi']) == $p['id_posisi'] ? 'selected' : '' ?>>
                          <?= esc($p['nama_posisi']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= $errors['id_posisi'] ?? '' ?></div>
                  </div>

                  <!-- Tanggal Masuk -->
                  <div class="col-12 col-md-6">
                    <label for="tanggal_masuk" class="form-label">
                      <i class="fas fa-calendar-check me-2"></i>
                      Tanggal Masuk <span class="text-danger">*</span>
                    </label>
                    <input id="tanggal_masuk" type="date" name="tanggal_masuk"
                      class="form-control <?= hasError($errors, 'tanggal_masuk') ?>"
                      value="<?= old('tanggal_masuk', $karyawan['tanggal_masuk']) ?>">
                    <div class="invalid-feedback"><?= $errors['tanggal_masuk'] ?? '' ?></div>
                  </div>

                  <!-- Status Karyawan -->
                  <div class="col-12 col-md-6">
                    <label for="status" class="form-label">
                      <i class="fas fa-toggle-on me-2"></i>
                      Status Karyawan
                    </label>
                    <select id="status" name="status" class="form-select <?= hasError($errors, 'status') ?>">
                      <option value="Aktif" <?= old('status', $karyawan['status']) === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                      <option value="Non-aktif" <?= old('status', $karyawan['status']) === 'Non-aktif' ? 'selected' : '' ?>>Non-aktif</option>
                      <option value="Pensiun" <?= old('status', $karyawan['status']) === 'Pensiun' ? 'selected' : '' ?>>Pensiun</option>
                    </select>
                    <div class="invalid-feedback"><?= $errors['status'] ?? '' ?></div>
                  </div>

                  <!-- Nomor Rekening -->
                  <div class="col-12 col-md-6">
                    <label for="nomor_rekening" class="form-label">
                      <i class="fas fa-credit-card me-2"></i>
                      Nomor Rekening
                    </label>
                    <input id="nomor_rekening" type="text" name="nomor_rekening"
                      class="form-control <?= hasError($errors, 'nomor_rekening') ?>"
                      placeholder="Nomor rekening untuk gaji"
                      value="<?= old('nomor_rekening', $karyawan['nomor_rekening']) ?>">
                    <div class="invalid-feedback"><?= $errors['nomor_rekening'] ?? '' ?></div>
                  </div>
                </div>

              </div>
              <!-- End Tab General -->

              <!-- TAB 2: AKUN (Manage Account) -->
              <div class="tab-pane fade" id="akun" role="tabpanel" aria-labelledby="akun-tab">
                <h5 class="mb-3 fw-semibold">Manajemen Akun Login</h5>

                <?php
                // Get user data from Shield
                try {
                  $userProvider = auth()->getProvider();
                  $user = $userProvider->findById($karyawan['id']);
                } catch (\Exception $e) {
                  $user = null;
                }
                ?>

                <div class="row g-4">
                  <!-- Info Akun (Read-only) -->
                  <div class="col-12">
                    <div class="card border">
                      <div class="card-body">
                        <h6 class="card-title mb-3">Informasi Akun</h6>
                        <div class="row g-3">
                          <div class="col-md-6">
                            <label class="text-muted small">Email Login</label>
                            <div class="fw-semibold"><?= esc($karyawan['username']) ?></div>
                          </div>

                          <div class="col-md-6">
                            <label class="text-muted small">Status</label>
                            <div>
                              <?php if ($user && $user->active): ?>
                                <span class="badge bg-success">Aktif</span>
                              <?php else: ?>
                                <span class="badge bg-secondary">Non-Aktif</span>
                              <?php endif; ?>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- Form Reset Password oleh Admin -->
                  <div class="col-12 mt-4">
                    <div class="card border">
                      <div class="card-body">
                        <h6 class="card-title mb-3">Reset Password</h6>
                        <p class="text-muted small mb-3">Reset password karyawan ke default: <code>password123</code></p>

                        <!-- Button yang akan submit form hidden di luar -->
                        <button type="button" class="btn btn-brand" onclick="if(confirm('Yakin reset password karyawan ini? Password akan diubah ke password123 dan karyawan harus ganti password saat login berikutnya.')) { document.getElementById('formResetPassword').submit(); }">
                          <i class="fas fa-key me-2"></i>Reset Password
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- End Tab Akun -->

              <!-- TAB 3: DOKUMEN (Upload/Edit Form) -->
              <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                <div class="alert alert-info">
                  <i class="fas fa-info-circle me-2"></i>
                  <strong>Perbarui Dokumen:</strong> Upload file baru untuk mengganti dokumen yang sudah ada. Kosongkan jika tidak ingin mengubah.
                </div>

                <h6 class="mb-3 fw-semibold"><i class="fas fa-file-alt me-2"></i>Dokumen Karyawan</h6>
                <p class="text-muted mb-4">File format: PDF, JPG, PNG (Max 2MB per file)</p>

                <div class="row g-4">
                  <!-- KTP -->
                  <div class="col-md-6">
                    <label for="dokumen_KTP" class="form-label">
                      <i class="fas fa-id-card me-2"></i>KTP
                      <?php if (!empty($karyawan['dokumen_KTP'])): ?>
                        <span class="badge bg-success ms-2">Sudah Ada</span>
                      <?php endif; ?>
                    </label>
                    <input type="file" class="form-control" id="dokumen_KTP" name="dokumen_KTP"
                      accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">
                      <?php if (!empty($karyawan['dokumen_KTP'])): ?>
                        File saat ini: <?= esc($karyawan['dokumen_KTP']) ?>
                      <?php else: ?>
                        Belum ada file
                      <?php endif; ?>
                    </small>
                  </div>

                  <!-- Kartu Keluarga -->
                  <div class="col-md-6">
                    <label for="dokumen_KK" class="form-label">
                      <i class="fas fa-users me-2"></i>Kartu Keluarga
                      <?php if (!empty($karyawan['dokumen_KK'])): ?>
                        <span class="badge bg-success ms-2">Sudah Ada</span>
                      <?php endif; ?>
                    </label>
                    <input type="file" class="form-control" id="dokumen_KK" name="dokumen_KK"
                      accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">
                      <?php if (!empty($karyawan['dokumen_KK'])): ?>
                        File saat ini: <?= esc($karyawan['dokumen_KK']) ?>
                      <?php else: ?>
                        Belum ada file
                      <?php endif; ?>
                    </small>
                  </div>

                  <!-- NPWP -->
                  <div class="col-md-6">
                    <label for="dokumen_NPWP" class="form-label">
                      <i class="fas fa-file-invoice me-2"></i>NPWP
                      <?php if (!empty($karyawan['dokumen_NPWP'])): ?>
                        <span class="badge bg-success ms-2">Sudah Ada</span>
                      <?php endif; ?>
                    </label>
                    <input type="file" class="form-control" id="dokumen_NPWP" name="dokumen_NPWP"
                      accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">
                      <?php if (!empty($karyawan['dokumen_NPWP'])): ?>
                        File saat ini: <?= esc($karyawan['dokumen_NPWP']) ?>
                      <?php else: ?>
                        Belum ada file
                      <?php endif; ?>
                    </small>
                  </div>

                  <!-- Ijazah -->
                  <div class="col-md-6">
                    <label for="dokumen_ijazah" class="form-label">
                      <i class="fas fa-graduation-cap me-2"></i>Ijazah
                      <?php if (!empty($karyawan['dokumen_ijazah'])): ?>
                        <span class="badge bg-success ms-2">Sudah Ada</span>
                      <?php endif; ?>
                    </label>
                    <input type="file" class="form-control" id="dokumen_ijazah" name="dokumen_ijazah"
                      accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">
                      <?php if (!empty($karyawan['dokumen_ijazah'])): ?>
                        File saat ini: <?= esc($karyawan['dokumen_ijazah']) ?>
                      <?php else: ?>
                        Belum ada file
                      <?php endif; ?>
                    </small>
                  </div>

                  <!-- Kontrak Kerja -->
                  <div class="col-md-6">
                    <label for="dokumen_kontrak" class="form-label">
                      <i class="fas fa-file-contract me-2"></i>Kontrak Kerja
                      <?php if (!empty($karyawan['dokumen_kontrak'])): ?>
                        <span class="badge bg-success ms-2">Sudah Ada</span>
                      <?php endif; ?>
                    </label>
                    <input type="file" class="form-control" id="dokumen_kontrak" name="dokumen_kontrak"
                      accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">
                      <?php if (!empty($karyawan['dokumen_kontrak'])): ?>
                        File saat ini: <?= esc($karyawan['dokumen_kontrak']) ?>
                      <?php else: ?>
                        Belum ada file
                      <?php endif; ?>
                    </small>
                  </div>
                  <!-- End col-md-6 for Kontrak -->
                </div>
                <!-- End row g-4 for all dokumen -->

                <!-- Action Buttons (Untuk General + Dokumen) -->
                <hr class="my-4">
                <div class="d-flex justify-content-end gap-2">
                  <a href="<?= base_url('karyawan/show/' . $karyawan['id']) ?>" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>Batal
                  </a>
                  <button type="submit" class="btn btn-brand">
                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                  </button>
                </div>
              </div>
              <!-- End Dokumen Tab -->

            </div>
            <!-- End All Tabs Content -->
          </form>
          <!-- End Form Update (General + Dokumen) -->

          <!-- Hidden form untuk reset password (hanya akan dipanggil dari tab Akun) -->
          <form id="formResetPassword" method="post" action="<?= base_url('karyawan/reset-password/' . $karyawan['id']) ?>" style="display: none;">
            <?= csrf_field() ?>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>