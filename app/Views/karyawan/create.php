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
            <div class="header-icon me-3">
              <i class="fas fa-user-plus fa-lg"></i>
            </div>
            <div>
              <h1 class="page-title mb-0">Tambah Karyawan Baru</h1>
              <div class="title-underline"></div>
              <p class="page-subtitle mt-2 mb-0">Daftarkan karyawan baru ke dalam sistem</p>
            </div>
          </div>
          <a href="<?= base_url('karyawan') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
          </a>
        </div>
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

      <!-- Tabs Navigation -->
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
          <ul class="nav nav-tabs">
            <li class="nav-item">
              <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general">
                <i class="fas fa-user me-2"></i>General
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" id="akun-tab" data-bs-toggle="tab" data-bs-target="#akun">
                <i class="fas fa-key me-2"></i>Akun
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" id="dokumen-tab" data-bs-toggle="tab" data-bs-target="#dokumen">
                <i class="fas fa-file-alt me-2"></i>Dokumen
              </button>
            </li>
          </ul>
        </div>

        <div class="card-body p-4">
          <form action="<?= base_url('karyawan/store') ?>" method="post" enctype="multipart/form-data" novalidate class="needs-validation">
            <?= csrf_field() ?>

            <div class="tab-content">
              <!-- TAB 1: GENERAL -->
              <div class="tab-pane fade show active" id="general">

                <?php if ($kandidatData): ?>
                  <div class="alert alert-success mb-3">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Data dari Kandidat #<?= $kandidatData['id_kandidat'] ?>:</strong>
                    <?= esc($kandidatData['namadepan'] . ' ' . $kandidatData['namabelakang']) ?>
                    <input type="hidden" name="id_kandidat" value="<?= $kandidatData['id_kandidat'] ?>">
                  </div>
                <?php else: ?>
                  <div class="alert alert-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Informasi:</strong> Data Informasi Karyawan didapat dari kandidat.
                  </div>
                  <div class="row g-3 mb-3">
                    <div class="col-md-6">
                      <label for="id_kandidat_display" class="form-label">ID Kandidat</label>
                      <input type="text" id="id_kandidat_display" class="form-control bg-light" readonly placeholder="Auto terisi">
                    </div>
                    <div class="col-md-6">
                      <label for="id_kandidat" class="form-label">Pilih Kandidat</label>
                      <select id="id_kandidat" name="id_kandidat" class="form-select">
                        <option value="">-- Pilih Kandidat --</option>
                        <?php if (!empty($kandidatList)): ?>
                          <?php foreach ($kandidatList as $k): ?>
                            <option value="<?= $k['id_kandidat'] ?>"><?= esc($k['namadepan'] . ' ' . $k['namabelakang']) ?></option>
                          <?php endforeach; ?>
                        <?php endif; ?>
                      </select>
                    </div>
                  </div>
                <?php endif; ?>

                <hr class="my-3">
                <h6 class="mb-3"><i class="fas fa-user me-2"></i>Data Pribadi</h6>

                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="NIK" class="form-label">NIK <span class="text-danger">*</span></label>
                    <input id="NIK" type="text" name="NIK" class="form-control <?= hasError($errors, 'NIK') ?>"
                      placeholder="16 digit NIK" value="<?= old('NIK', $kandidatData['nik'] ?? '') ?>" maxlength="50">
                    <div class="invalid-feedback"><?= $errors['NIK'] ?? '' ?></div>
                  </div>

                  <div class="col-md-6">
                    <label for="nomor_karyawan" class="form-label">Nomor Karyawan</label>
                    <input id="nomor_karyawan" type="text" name="nomor_karyawan" class="form-control <?= hasError($errors, 'nomor_karyawan') ?>"
                      placeholder="Contoh: EMP001" value="<?= old('nomor_karyawan') ?>">
                    <div class="invalid-feedback"><?= $errors['nomor_karyawan'] ?? '' ?></div>
                  </div>
                  <div class="col-md-6">
                    <label for="namadepan" class="form-label">Nama Depan</label>
                    <input id="namadepan" type="text" name="namadepan" class="form-control bg-light" readonly
                      placeholder="Nama depan" value="<?= old('namadepan', $kandidatData['namadepan'] ?? '') ?>">
                    <small class="text-muted"><i class="fas fa-info-circle"></i> Data dari kandidat (readonly)</small>
                  </div>
                  <div class="col-md-6">
                    <label for="namabelakang" class="form-label">Nama Belakang</label>
                    <input id="namabelakang" type="text" name="namabelakang" class="form-control bg-light" readonly
                      placeholder="Nama belakang" value="<?= old('namabelakang', $kandidatData['namabelakang'] ?? '') ?>">
                    <small class="text-muted"><i class="fas fa-info-circle"></i> Data dari kandidat (readonly)</small>
                  </div>
                  <div class="col-md-6">
                    <label for="username" class="form-label">Email Login <span class="text-danger">*</span></label>
                    <input id="username" type="email" name="username" class="form-control <?= hasError($errors, 'username') ?>"
                      placeholder="email@example.com" value="<?= old('username', $kandidatData['email'] ?? '') ?>">
                    <div class="invalid-feedback"><?= $errors['username'] ?? '' ?></div>
                  </div>
                  <div class="col-md-6">
                    <label for="telepon" class="form-label">Telepon</label>
                    <input id="telepon" type="text" name="telepon" class="form-control bg-light" readonly
                      placeholder="08xxxxxxxxxx" value="<?= old('telepon', $kandidatData['telepon'] ?? '') ?>">
                    <small class="text-muted"><i class="fas fa-info-circle"></i> Data dari kandidat (readonly)</small>
                  </div>
                  <div class="col-md-6">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input id="tanggal_lahir" type="date" name="tanggal_lahir" class="form-control bg-light" readonly
                      value="<?= old('tanggal_lahir', $kandidatData['tanggal_lahir'] ?? '') ?>">
                    <small class="text-muted"><i class="fas fa-info-circle"></i> Data dari kandidat (readonly)</small>
                  </div>
                  <div class="col-md-6">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-select bg-light" disabled>
                      <option value="">-- Pilih --</option>
                      <option value="Laki-laki" <?= old('jenis_kelamin', $kandidatData['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                      <option value="Perempuan" <?= old('jenis_kelamin', $kandidatData['jenis_kelamin'] ?? '') === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                    <input type="hidden" name="jenis_kelamin" value="<?= esc($kandidatData['jenis_kelamin'] ?? '') ?>">
                    <small class="text-muted"><i class="fas fa-info-circle"></i> Data dari kandidat (readonly)</small>
                  </div>
                  <div class="col-12">
                    <label for="alamat" class="form-label">Alamat KTP</label>
                    <textarea id="alamat" name="alamat" class="form-control <?= hasError($errors, 'alamat') ?>" rows="2"
                      placeholder="Alamat lengkap sesuai KTP"><?= old('alamat') ?></textarea>
                    <div class="invalid-feedback"><?= $errors['alamat'] ?? '' ?></div>
                  </div>
                  <div class="col-md-6">
                    <label for="domisili" class="form-label">Domisili</label>
                    <input id="domisili" type="text" name="domisili" class="form-control bg-light" readonly
                      placeholder="Kota domisili" value="<?= old('domisili', $kandidatData['domisili'] ?? '') ?>">
                    <small class="text-muted"><i class="fas fa-info-circle"></i> Data dari kandidat (readonly)</small>
                  </div>
                  <div class="col-md-6">
                    <label for="agama" class="form-label">Agama</label>
                    <select id="agama" name="agama" class="form-select <?= hasError($errors, 'agama') ?>">
                      <option value="">-- Pilih --</option>
                      <?php $agamaList = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']; ?>
                      <?php foreach ($agamaList as $ag): ?>
                        <option value="<?= $ag ?>" <?= old('agama', $kandidatData['agama'] ?? '') === $ag ? 'selected' : '' ?>><?= $ag ?></option>
                      <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= $errors['agama'] ?? '' ?></div>
                  </div>
                  <div class="col-md-6">
                    <label for="status_pernikahan" class="form-label">Status Pernikahan</label>
                    <select id="status_pernikahan" name="status_pernikahan" class="form-select <?= hasError($errors, 'status_pernikahan') ?>">
                      <option value="">-- Pilih --</option>
                      <option value="Belum Menikah" <?= old('status_pernikahan', $kandidatData['status_pernikahan'] ?? '') === 'Belum Menikah' ? 'selected' : '' ?>>Belum Menikah</option>
                      <option value="Menikah" <?= old('status_pernikahan', $kandidatData['status_pernikahan'] ?? '') === 'Menikah' ? 'selected' : '' ?>>Menikah</option>
                      <option value="Cerai" <?= old('status_pernikahan', $kandidatData['status_pernikahan'] ?? '') === 'Cerai' ? 'selected' : '' ?>>Cerai</option>
                    </select>
                    <div class="invalid-feedback"><?= $errors['status_pernikahan'] ?? '' ?></div>
                  </div>
                  <div class="col-md-6">
                    <label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir</label>
                    <input id="pendidikan_terakhir" type="text" name="pendidikan_terakhir" class="form-control <?= hasError($errors, 'pendidikan_terakhir') ?>"
                      placeholder="Contoh: S1 Akuntansi" value="<?= old('pendidikan_terakhir', $kandidatData['pendidikan_terakhir'] ?? '') ?>">
                    <div class="invalid-feedback"><?= $errors['pendidikan_terakhir'] ?? '' ?></div>
                  </div>
                </div>

                <hr class="my-3">
                <h6 class="mb-3"><i class="fas fa-briefcase me-2"></i>Data Pekerjaan</h6>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="id_posisi" class="form-label">Posisi <span class="text-danger">*</span></label>
                    <select id="id_posisi" name="id_posisi" class="form-select <?= hasError($errors, 'id_posisi') ?>">
                      <option value="">-- Pilih Posisi --</option>
                      <?php foreach ($posisi as $p): ?>
                        <option value="<?= $p['id_posisi'] ?>" <?= old('id_posisi') == $p['id_posisi'] ? 'selected' : '' ?>><?= esc($p['nama_posisi']) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= $errors['id_posisi'] ?? '' ?></div>
                  </div>
                  <div class="col-md-6">
                    <label for="tanggal_masuk" class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                    <input id="tanggal_masuk" type="date" name="tanggal_masuk" class="form-control <?= hasError($errors, 'tanggal_masuk') ?>"
                      value="<?= old('tanggal_masuk', date('Y-m-d')) ?>">
                    <div class="invalid-feedback"><?= $errors['tanggal_masuk'] ?? '' ?></div>
                  </div>
                  <div class="col-md-6">
                    <label for="status" class="form-label">Status Karyawan</label>
                    <select id="status" name="status" class="form-select <?= hasError($errors, 'status') ?>">
                      <option value="Aktif" <?= old('status', 'Aktif') === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                      <option value="Non-aktif" <?= old('status') === 'Non-aktif' ? 'selected' : '' ?>>Non-aktif</option>
                      <option value="Pensiun" <?= old('status') === 'Pensiun' ? 'selected' : '' ?>>Pensiun</option>
                    </select>
                    <div class="invalid-feedback"><?= $errors['status'] ?? '' ?></div>
                  </div>
                  <div class="col-md-6">
                    <label for="nomor_rekening" class="form-label">Nomor Rekening</label>
                    <input id="nomor_rekening" type="text" name="nomor_rekening" class="form-control <?= hasError($errors, 'nomor_rekening') ?>"
                      placeholder="Nomor rekening untuk gaji" value="<?= old('nomor_rekening') ?>">
                    <div class="invalid-feedback"><?= $errors['nomor_rekening'] ?? '' ?></div>
                  </div>
                </div>
                <hr class="my-3">
                <div class="d-flex justify-content-between">
                  <a href="<?= base_url('karyawan') ?>" class="btn btn-secondary">Batal</a>
                  <button type="button" class="btn btn-brand" onclick="$('#akun-tab').tab('show')">Lanjut <i class="fas fa-arrow-right ms-2"></i></button>
                </div>

              </div>

              <!-- TAB 2: AKUN -->
              <div class="tab-pane fade" id="akun">
                <div class="alert alert-info mb-3">
                  <i class="fas fa-info-circle me-2"></i>
                  <strong>Akun login akan dibuat otomatis</strong> untuk karyawan ini
                </div>
                <h6 class="mb-3"><i class="fas fa-key me-2"></i>Konfigurasi Akun Login</h6>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="text-muted small">Email Login</label>
                    <div class="border rounded p-2 bg-light" id="preview_login_email">
                      <?php $loginEmailPreview = old('username', $kandidatData['email'] ?? ''); ?>
                      <?php if (!empty($loginEmailPreview)): ?>
                        <i class="fas fa-envelope me-2"></i><?= esc($loginEmailPreview) ?>
                      <?php else: ?>
                        <em class="text-muted">Isi email login di tab General terlebih dahulu</em>
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <label for="user_group" class="form-label">Role <span class="text-danger">*</span></label>
                    <select id="user_group" name="user_group" class="form-select">
                      <option value="employee" selected>Karyawan</option>
                      <option value="hrd">HRD</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="text-muted small">Password Default</label>
                    <div><code>password123</code></div>
                    <small class="text-muted">Harus diganti saat login pertama</small>
                  </div>
                  <div class="col-md-6">
                    <label class="text-muted small">Wajib Ganti Password</label>
                    <div><span class="badge bg-success">Ya</span></div>
                  </div>
                </div>
                <hr class="my-3">
                <div class="d-flex justify-content-between">
                  <button type="button" class="btn btn-secondary" onclick="$('#general-tab').tab('show')">Kembali</button>
                  <button type="button" class="btn btn-brand" onclick="$('#dokumen-tab').tab('show')">Lanjut <i class="fas fa-arrow-right ms-2"></i></button>
                </div>
              </div>

              <!-- TAB 3: DOKUMEN -->
              <div class="tab-pane fade" id="dokumen">
                <div class="alert alert-info mb-3">
                  <i class="fas fa-info-circle me-2"></i>
                  <strong>Opsional:</strong> Upload dokumen sekarang atau nanti saat edit.
                </div>
                <h6 class="mb-3"><i class="fas fa-file-alt me-2"></i>Upload Dokumen</h6>
                <p class="text-muted mb-3">Format: PDF, JPG, PNG (Max 2MB per file)</p>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="dokumen_KTP" class="form-label">KTP</label>
                    <input type="file" class="form-control" id="dokumen_KTP" name="dokumen_KTP" accept=".pdf,.jpg,.jpeg,.png">
                  </div>
                  <div class="col-md-6">
                    <label for="dokumen_KK" class="form-label">Kartu Keluarga</label>
                    <input type="file" class="form-control" id="dokumen_KK" name="dokumen_KK" accept=".pdf,.jpg,.jpeg,.png">
                  </div>
                  <div class="col-md-6">
                    <label for="dokumen_NPWP" class="form-label">NPWP</label>
                    <input type="file" class="form-control" id="dokumen_NPWP" name="dokumen_NPWP" accept=".pdf,.jpg,.jpeg,.png">
                  </div>
                  <div class="col-md-6">
                    <label for="dokumen_ijazah" class="form-label">Ijazah</label>
                    <input type="file" class="form-control" id="dokumen_ijazah" name="dokumen_ijazah" accept=".pdf,.jpg,.jpeg,.png">
                  </div>
                  <div class="col-md-6">
                    <label for="dokumen_kontrak" class="form-label">Kontrak Kerja</label>
                    <input type="file" class="form-control" id="dokumen_kontrak" name="dokumen_kontrak" accept=".pdf,.jpg,.jpeg,.png">
                  </div>
                </div>
                <hr class="my-3">
                <div class="d-flex justify-content-between">
                  <button type="button" class="btn btn-secondary" onclick="$('#akun-tab').tab('show')">Kembali</button>
                  <button type="submit" class="btn btn-brand"><i class="fas fa-save me-2"></i>Simpan Data Karyawan</button>
                </div>
              </div>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  $(document).ready(function() {
    <?php if (!$kandidatData): ?>
      // Auto-fill form saat pilih kandidat dari dropdown
      $('#id_kandidat').on('change', function() {
        var kandidatId = $(this).val();

        // Update ID display
        $('#id_kandidat_display').val(kandidatId);

        // Jika tidak ada kandidat dipilih, clear form
        if (!kandidatId) {
          clearForm();
          return;
        }

        // Fetch detail kandidat via AJAX untuk auto-fill form
        $.ajax({
          url: '<?= base_url('karyawan/kandidat-detail') ?>/' + kandidatId,
          type: 'GET',
          dataType: 'json',
          success: function(response) {
            if (response.success) {
              var kandidat = response.data;

              // Auto-fill form fields (readonly dari kandidat)
              $('#NIK').val(kandidat.nik || '');
              $('#namadepan').val(kandidat.namadepan || '').prop('readonly', true).addClass('bg-light');
              $('#namabelakang').val(kandidat.namabelakang || '').prop('readonly', true).addClass('bg-light');
              $('#username').val(kandidat.email || '');
              $('#telepon').val(kandidat.telepon || '').prop('readonly', true).addClass('bg-light');
              $('#tanggal_lahir').val(kandidat.tanggal_lahir || '').prop('readonly', true).addClass('bg-light');
              $('#jenis_kelamin').val(kandidat.jenis_kelamin || '').prop('disabled', true).addClass('bg-light');

              // Tambahkan hidden input untuk jenis_kelamin (karena disabled field tidak dikirim)
              if (!$('#jenis_kelamin_hidden').length) {
                $('#jenis_kelamin').after('<input type="hidden" id="jenis_kelamin_hidden" name="jenis_kelamin" value="' + (kandidat.jenis_kelamin || '') + '">');
              } else {
                $('#jenis_kelamin_hidden').val(kandidat.jenis_kelamin || '');
              }

              // Field lain tetap bisa diisi manual
              $('#alamat').val(kandidat.alamat || '');
              $('#domisili').val(kandidat.domisili || '').prop('readonly', true).addClass('bg-light');
              $('#agama').val(kandidat.agama || '').trigger('change');
              $('#status_pernikahan').val(kandidat.status_pernikahan || '').trigger('change');
              $('#pendidikan_terakhir').val(kandidat.pendidikan_terakhir || '');
            } else {
              alert('Gagal mengambil data kandidat');
            }
          },
          error: function() {
            alert('Terjadi kesalahan saat mengambil data kandidat');
          }
        });
      });

      // Fungsi untuk clear form
      function clearForm() {
        $('#id_kandidat_display').val('');
        $('#NIK').val('');
        $('#namadepan').val('').prop('readonly', false).removeClass('bg-light');
        $('#namabelakang').val('').prop('readonly', false).removeClass('bg-light');
        $('#username').val('');
        $('#telepon').val('').prop('readonly', false).removeClass('bg-light');
        $('#tanggal_lahir').val('').prop('readonly', false).removeClass('bg-light');
        $('#jenis_kelamin').val('').prop('disabled', false).removeClass('bg-light').trigger('change');
        $('#jenis_kelamin_hidden').remove();
        $('#alamat').val('');
        $('#domisili').val('').prop('readonly', false).removeClass('bg-light');
        $('#agama').val('').trigger('change');
        $('#status_pernikahan').val('').trigger('change');
        $('#pendidikan_terakhir').val('');
      }
    <?php endif; ?>

    // ===== TAB AKUN: Preview email login (realtime) =====

    // Update preview email secara realtime dari tab General
    function updateLoginEmailPreview(value) {
      if (value) {
        $('#preview_login_email').html('<i class="fas fa-envelope me-2"></i>' + value);
      } else {
        $('#preview_login_email').html('<em class="text-muted">Isi email login di tab General terlebih dahulu</em>');
      }
    }

    $('#username').on('input blur', function() {
      updateLoginEmailPreview($(this).val());
    });

    // Set preview on load
    updateLoginEmailPreview($('#username').val());

    // Validasi saat submit: pastikan email terisi (wajib untuk akun)
    $('form').on('submit', function(e) {
      var email = $('#username').val();

      if (!email) {
        e.preventDefault();
        alert('Email login harus diisi di tab General. Email diperlukan untuk akun login karyawan.');
        // Pindah ke tab General
        $('#general-tab').tab('show');
        $('#username').focus();
        return false;
      }
    });
  });
</script>
<?= $this->endSection() ?>