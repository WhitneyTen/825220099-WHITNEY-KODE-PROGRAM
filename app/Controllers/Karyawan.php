<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KaryawanModel;
use App\Models\PosisiModel;

/**
 * Controller Karyawan
 * 
 * Mengelola data karyawan perusahaan beserta account management.
 * URL: /karyawan
 * 
 * @package    App\Controllers
 * @category   Controllers
 */
class Karyawan extends BaseController
{
    // =============================================================================
    // INDEX - Halaman Daftar Karyawan
    // =============================================================================

    /**
     * INDEX - Menampilkan daftar karyawan dengan search dan pagination
     * URL: /karyawan
     * 
     * Menampilkan semua karyawan dengan opsi pencarian berdasarkan NIK, nama,
     * atau email, serta filter berdasarkan status.
     */
    public function index()
    {
        $karyawanModel = new KaryawanModel();

        // Get parameter dari URL (search, filter, page)
        // Jadi getGet() digunakan untuk mengambil data dari URL, sedangkan getPost() untuk data dari form.
        $search = $this->request->getGet('search');
        // 'status' dapet dari form di view index.php
        $filterStatus = $this->request->getGet('status');
        $page = $this->request->getGet('page') ?? 1;

        // Ambil builder dari Model dengan filter (SEMUA LOGIC QUERY DI MODEL!)
        $builder = $karyawanModel->getKaryawanWithFilter(
            ['status' => $filterStatus],
            $search
        );

        // Get data dengan pagination (10 per page)
        $karyawan = $builder->paginate(10, 'default', $page);

        // Tambahkan badge class untuk setiap karyawan
        foreach ($karyawan as $key => $k) {
            $karyawan[$key]['badge_class'] = $this->getBadgeClass($k['status']);
        }

        // Kirim data ke view
        $data = [
            'karyawan' => $karyawan,
            'pager'    => $karyawanModel->pager,
            'search'   => $search,
            'filterStatus' => $filterStatus
        ];

        return view('karyawan/index', $data);
    }

    // =============================================================================
    // CREATE - Form Tambah Karyawan Baru
    // =============================================================================

    /**
     * CREATE - Menampilkan form tambah karyawan baru
     * URL: /karyawan/create
     * 
     * Menampilkan form untuk menambahkan karyawan baru beserta opsi
     * untuk memilih dari kandidat atau input manual.
     */
    public function create()
    {
        $posisiModel = new PosisiModel();
        $kandidatModel = model('App\Models\KandidatModel');

        // Ambil semua kandidat yang belum jadi karyawan menggunakan method Model (SEMUA LOGIC QUERY DI MODEL!)
        $kandidatList = $kandidatModel->getKandidatBelumJadiKaryawan();

        $data = [
            'posisi' => $posisiModel->findAll(), // Untuk dropdown posisi
            'kandidatData' => null, // Default: tidak ada kandidat (form manual)
            'kandidatList' => $kandidatList // Untuk dropdown kandidat
        ];

        return view('karyawan/create', $data);
    }

    /**
     * STORE - Proses simpan karyawan baru beserta account login
     * URL: /karyawan/store (POST)
     * 
     * Menyimpan data karyawan baru ke database, handle upload dokumen,
     * dan membuat akun login otomatis dengan password default.
     */
    public function store()
    {
        $karyawanModel = new KaryawanModel();

        // Ambil data dari form
        // Handle id_kandidat: convert empty string ke NULL (karena FK nullable)
        $idKandidat = $this->request->getPost('id_kandidat');
        // Perbaiki logika: cek apakah ada nilai dan bukan string kosong (lebih eksplisit)
        $idKandidat = ($idKandidat !== null && $idKandidat !== '') ? (int) $idKandidat : null;

        // Debug: Log id_kandidat yang diterima
        log_message('debug', '[Store] id_kandidat from POST: {id_kandidat}, processed: {processed}', [
            'id_kandidat' => var_export($this->request->getPost('id_kandidat'), true),
            'processed' => var_export($idKandidat, true)
        ]);

        // Handle nomor_karyawan: convert empty string ke NULL (karena UNIQUE constraint, NULL tidak duplicate)
        $nomorKaryawan = $this->request->getPost('nomor_karyawan');
        $nomorKaryawan = !empty(trim($nomorKaryawan)) ? trim($nomorKaryawan) : null;

        $loginEmail = trim($this->request->getPost('username'));

        // Data yang disimpan (TIDAK termasuk namadepan, namabelakang, telepon, domisili, tanggal_lahir, jenis_kelamin, pendidikan_terakhir)
        // Field tersebut hanya ditampilkan dari kandidat dan tidak disimpan ke database karyawan
        // telepon, domisili, dan pendidikan_terakhir BISA diubah di form, tapi hanya disimpan ke kandidat (tidak ke karyawan)
        $data = [
            'id_kandidat'        => $idKandidat, // NULL jika kosong (karyawan bisa dibuat tanpa kandidat)
            'id_posisi'          => $this->request->getPost('id_posisi'),
            'NIK'                => $this->request->getPost('NIK'),
            // HAPUS: 'namadepan', 'namabelakang', 'telepon', 'domisili', 'tanggal_lahir', 'jenis_kelamin', 'pendidikan_terakhir' (tidak disimpan ke karyawan)
            'username'           => $loginEmail,
            'nomor_karyawan'     => $nomorKaryawan, // NULL jika kosong (sesuai database DEFAULT NULL)
            'alamat'             => $this->request->getPost('alamat'),
            'agama'              => $this->request->getPost('agama'),
            'status_pernikahan'  => $this->request->getPost('status_pernikahan'),
            'tanggal_masuk'      => $this->request->getPost('tanggal_masuk'),
            'status'             => $this->request->getPost('status') ?: 'Aktif',
            'nomor_rekening'     => $this->request->getPost('nomor_rekening'),
        ];

        // =============================================================================
        // VALIDASI EMAIL UNIQUE (sebelum save apapun)
        // =============================================================================
        // Cek email di auth_identities (Shield)
        $identityModel = model(\CodeIgniter\Shield\Models\UserIdentityModel::class);
        $existingIdentity = $identityModel
            ->where('type', 'email_password')
            ->where('secret', $data['username'])
            ->first();

        if ($existingIdentity) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email sudah digunakan untuk akun login lain. Silakan gunakan email yang berbeda.');
        }

        // Cek juga di tabel karyawan (double check)
        $existingKaryawan = $karyawanModel->where('username', $data['username'])->first();
        if ($existingKaryawan) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email sudah terdaftar di sistem. Silakan gunakan email yang berbeda.');
        }

        // Handle upload dokumen
        $uploadResult = $this->handleFileUploads(['KTP', 'KK', 'NPWP', 'ijazah', 'kontrak']);

        if (!$uploadResult['success']) {
            return redirect()->back()->withInput()->with('error', $uploadResult['message']);
        }

        // Merge uploaded filenames ke data
        // Simpan id_kandidat terlebih dahulu untuk memastikan tidak hilang
        $preservedIdKandidat = $data['id_kandidat'] ?? null;
        $data = array_merge($data, $uploadResult['files']);
        // Pastikan id_kandidat tidak hilang setelah merge
        $data['id_kandidat'] = $preservedIdKandidat;

        // Pastikan id_kandidat selalu ada di data (bahkan jika null)
        // Ini penting karena CodeIgniter Model mungkin skip field yang tidak ada di array
        if (!array_key_exists('id_kandidat', $data)) {
            $data['id_kandidat'] = null;
        }

        // Debug: Log data sebelum save
        log_message('debug', '[Store] Data sebelum save - id_kandidat: {id_kandidat}, full data: {data}', [
            'id_kandidat' => var_export($data['id_kandidat'] ?? 'NOT SET', true),
            'data' => json_encode($data)
        ]);

        // Validasi manual sebelum save
        if (!$karyawanModel->validate($data)) {
            $errors = $karyawanModel->errors();
            log_message('error', '[Store] Validasi gagal - errors: {errors}', [
                'errors' => json_encode($errors)
            ]);
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        // Simpan ke database menggunakan insert langsung untuk memastikan id_kandidat tersimpan
        // Gunakan builder untuk insert langsung (bypass model save yang mungkin skip null)
        $db = \Config\Database::connect();
        $builder = $db->table('karyawan');

        // Insert data (termasuk id_kandidat yang null)
        if (!$builder->insert($data)) {
            $error = $db->error();
            log_message('error', '[Store] Insert gagal - error: {error}', [
                'error' => json_encode($error)
            ]);
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data karyawan: ' . ($error['message'] ?? 'Unknown error'));
        }

        $karyawanId = $db->insertID();

        // Debug: Verifikasi id_kandidat tersimpan
        $savedKaryawan = $karyawanModel->find($karyawanId);
        log_message('debug', '[Store] Data setelah save - id_kandidat: {id_kandidat}', [
            'id_kandidat' => var_export($savedKaryawan['id_kandidat'] ?? 'NULL', true)
        ]);

        // =============================================================================
        // SINKRONISASI TELEPON, DOMISILI, DAN PENDIDIKAN_TERAKHIR KE KANDIDAT (jika ada id_kandidat)
        // =============================================================================
        // Ambil telepon, domisili, dan pendidikan_terakhir dari form (tidak dari $data karena tidak disimpan ke karyawan)
        if (!empty($idKandidat)) {
            $kandidatModel = model('App\Models\KandidatModel');
            $kandidat = $kandidatModel->find($idKandidat);

            if ($kandidat) {
                // Update telepon, domisili, dan pendidikan_terakhir di kandidat (ambil dari form, bukan dari $data)
                $kandidatData = [
                    'telepon' => $this->request->getPost('telepon'),
                    'domisili' => $this->request->getPost('domisili'),
                    'pendidikan_terakhir' => $this->request->getPost('pendidikan_terakhir'),
                ];

                $kandidatModel->update($idKandidat, $kandidatData);
            }
        }

        // Buat akun login otomatis (update karyawan yang sudah ada dengan data Shield)
        $userId = $this->createUserAccount(
            $karyawanId,                                        // ID karyawan yang sudah dibuat
            $data['username'],                                  // Email untuk login
            'password123',                                      // Password default
            $this->request->getPost('user_group') ?: 'employee', // Role dari form
            true,                                               // Force reset password
        );

        // Karena email sudah dicek unique sebelumnya, createUserAccount pasti berhasil
        // Tapi tetap cek untuk safety
        if (!$userId) {
            // Rollback: hapus data karyawan yang sudah tersimpan
            $karyawanModel->delete($karyawanId);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat akun login. Silakan coba lagi.');
        }

        return redirect()->to('/karyawan')->with(
            'success',
            'Data karyawan dan akun login berhasil ditambahkan. Password default: password123'
        );
    }

    // =============================================================================
    // SHOW - Halaman Detail Karyawan
    // =============================================================================

    /**
     * SHOW - Menampilkan detail lengkap karyawan
     * URL: /karyawan/show/{id}
     * 
     * Menampilkan semua informasi karyawan termasuk data pribadi,
     * akun login, dan status dokumen.
     */
    public function show($id)
    {
        $karyawanModel = new KaryawanModel();
        $karyawan = $karyawanModel->getKaryawanWithDetails($id);

        if (!$karyawan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Karyawan tidak ditemukan.');
        }

        // Tambahkan badge class
        $karyawan['badge_class'] = $this->getBadgeClass($karyawan['status']);

        $data = ['karyawan' => $karyawan];
        
        return view('karyawan/show', $data);
    }

    // =============================================================================
    // EDIT - Form Edit Karyawan
    // =============================================================================

    /**
     * EDIT - Menampilkan form edit karyawan
     * URL: /karyawan/edit/{id}
     * 
     * Menampilkan form untuk mengubah data karyawan yang sudah ada.
     */
    public function edit($id)
    {
        $karyawanModel = new KaryawanModel();
        $posisiModel = new PosisiModel();
        $kandidatModel = model('App\Models\KandidatModel');

        $karyawan = $karyawanModel->find($id);
        
        if (!$karyawan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Karyawan tidak ditemukan.');
        }

        // Ambil data kandidat jika ada id_kandidat (untuk ditampilkan readonly)
        $kandidatData = null;
        if (isset($karyawan['id_kandidat']) && $karyawan['id_kandidat'] !== null && $karyawan['id_kandidat'] !== '') {
            $kandidatData = $kandidatModel->find($karyawan['id_kandidat']);
            // Jika data kandidat tidak ditemukan, set ke null
            if (!$kandidatData) {
                $kandidatData = null;
            }
        }

        $data = [
            'karyawan' => $karyawan,
            'posisi'   => $posisiModel->findAll(),
            'kandidatData' => $kandidatData // Data kandidat untuk ditampilkan readonly
        ];

        return view('karyawan/edit', $data);
    }

    /**
     * UPDATE - Proses update data karyawan beserta dokumen
     * URL: /karyawan/update/{id} (POST)
     * 
     * Memproses perubahan data karyawan dan handle upload dokumen baru
     * jika ada yang diupload.
     */
    public function update($id)
    {
        $karyawanModel = new KaryawanModel();
        $karyawan = $karyawanModel->find($id);

        if (!$karyawan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Karyawan tidak ditemukan.');
        }

        // Ambil nilai id_kandidat dari form
        // Jadi getPost() digunakan untuk mengambil data dari form, sedangkan getGet() untuk data dari URL.
        // id_kandidat dapet dari form di view edit.php
        // !empty($idKandidat) = jika id_kandidat tidak kosong, maka convert ke integer
        // : null = jika id_kandidat kosong, maka set ke NULL
        $idKandidat = $this->request->getPost('id_kandidat');
        $idKandidat = !empty($idKandidat) ? (int) $idKandidat : null;

        // Handle nomor_karyawan: convert empty string ke NULL (karena UNIQUE constraint, NULL tidak duplicate)
        $nomorKaryawan = $this->request->getPost('nomor_karyawan');
        $nomorKaryawan = !empty(trim($nomorKaryawan)) ? trim($nomorKaryawan) : null;

        // Data yang diupdate (TIDAK termasuk namadepan, namabelakang, telepon, domisili, tanggal_lahir, jenis_kelamin, pendidikan_terakhir)
        // Field tersebut hanya ditampilkan dari kandidat dan tidak disimpan ke database karyawan
        // telepon, domisili, dan pendidikan_terakhir BISA diubah di form, tapi hanya disimpan ke kandidat (tidak ke karyawan)
        $data = [
            'id'                 => $id,  // Primary key sekarang adalah 'id
            'id_kandidat'        => $idKandidat, // NULL jika kosong (karyawan bisa diupdate tanpa kandidat)
            'id_posisi'          => $this->request->getPost('id_posisi'),
            'NIK'                => $this->request->getPost('NIK'),
            // HAPUS: 'namadepan', 'namabelakang', 'telepon', 'domisili', 'tanggal_lahir', 'jenis_kelamin', 'pendidikan_terakhir' (tidak disimpan ke karyawan)
            'username'           => $karyawan['username'], // Keep existing email login (protected)
            'nomor_karyawan'     => $nomorKaryawan, // NULL jika kosong (sesuai database DEFAULT NULL)
            'alamat'             => $this->request->getPost('alamat'),
            'agama'              => $this->request->getPost('agama'),
            'status_pernikahan'  => $this->request->getPost('status_pernikahan'),
            'tanggal_masuk'      => $this->request->getPost('tanggal_masuk'),
            'status'             => $this->request->getPost('status'),
            'nomor_rekening'     => $this->request->getPost('nomor_rekening'),
        ];

        // Handle upload dokumen (replace yang lama jika ada upload baru)
        $uploadResult = $this->handleFileUploads(['KTP', 'KK', 'NPWP', 'ijazah', 'kontrak'], $karyawan);
        
        if (!$uploadResult['success']) {
            return redirect()->back()->withInput()->with('error', $uploadResult['message']);
        }
        
        // Merge uploaded filenames ke data
        $data = array_merge($data, $uploadResult['files']);

        // Update database
        if (!$karyawanModel->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $karyawanModel->errors());
        }

        // =============================================================================
        // SINKRONISASI TELEPON, DOMISILI, DAN PENDIDIKAN_TERAKHIR KE KANDIDAT (jika ada id_kandidat)
        // =============================================================================
        // Ambil telepon, domisili, dan pendidikan_terakhir dari form (tidak dari $data karena tidak disimpan ke karyawan)
        if (!empty($idKandidat)) {
            $kandidatModel = model('App\Models\KandidatModel');
            $kandidat = $kandidatModel->find($idKandidat);

            if ($kandidat) {
                // Update telepon, domisili, dan pendidikan_terakhir di kandidat (ambil dari form, bukan dari $data)
                $kandidatData = [
                    'telepon' => $this->request->getPost('telepon'),
                    'domisili' => $this->request->getPost('domisili'),
                    'pendidikan_terakhir' => $this->request->getPost('pendidikan_terakhir'),
                ];

                $kandidatModel->update($idKandidat, $kandidatData);
            }
        }

        // Success message
        $message = 'Data karyawan berhasil diupdate.';
        if (!empty($uploadResult['files'])) {
            $message .= ' (' . count($uploadResult['files']) . ' dokumen diupload)';
        }
        
        return redirect()->to('/karyawan/show/' . $id)->with('success', $message);
    }

    // =============================================================================
    // DELETE - Proses hapus karyawan beserta dokumen
    // =============================================================================
    public function delete($id)
    {
        $karyawanModel = new KaryawanModel();
        $karyawan = $karyawanModel->find($id);
        
        if (!$karyawan) {
            return redirect()->to('/karyawan')
                           ->with('error', 'Karyawan tidak ditemukan.');
        }

        // Delete semua file dokumen
        $this->deleteAllFiles($karyawan);

        // Coba hapus karyawan dengan error handling
        try {
            if (!$karyawanModel->delete($id)) {
                return redirect()->to('/karyawan')
                    ->with('error', 'Gagal menghapus data karyawan.');
            }
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            // Tangani error foreign key constraint
            return redirect()->to('/karyawan')
                ->with('error', 'Maaf, karyawan tidak bisa dihapus karena terhubung dengan tabel lain.');
        }

        return redirect()->to('/karyawan')
            ->with('success', 'Data karyawan berhasil dihapus.');
    }
    // =============================================================================
    // DOKUMEN MANAGEMENT
    // =============================================================================

    /**
     * DOWNLOAD DOKUMEN - View/download dokumen
     * URL: /karyawan/download-dokumen/{id}/{type}
     */
    public function downloadDokumen($id, $type)
    {
        $karyawanModel = new KaryawanModel();
        $karyawan = $karyawanModel->find($id);
        
        if (!$karyawan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Karyawan tidak ditemukan.');
        }

        $field = 'dokumen_' . $type;
        $filename = $karyawan[$field] ?? null;

        if (!$filename) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Dokumen tidak ditemukan.');
        }

        return downloadDocument(strtolower($type), $filename);
    }

    // =============================================================================
    // KANDIDAT DETAIL (untuk autofill form)
    // =============================================================================

    /**
     * GET KANDIDAT DETAIL - AJAX get detail kandidat by ID
     * URL: /karyawan/kandidat-detail/{id} (GET)
     * 
     * Digunakan untuk autofill form saat user memilih kandidat dari dropdown
     */
    public function getKandidatDetail($id)
    {
        $kandidatModel = model('App\Models\KandidatModel');
        $kandidat = $kandidatModel->find($id);
        
        if (!$kandidat) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Kandidat tidak ditemukan'
            ]);
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $kandidat
        ]);
    }

    // =============================================================================
    // USER ACCOUNT MANAGEMENT
    // =============================================================================

    /**
     * RESET PASSWORD - Reset password karyawan ke default
     * URL: /karyawan/reset-password/{id} (POST)
     * 
     * Reset password karyawan ke password123 dan set force reset
     * agar karyawan harus ganti password saat login berikutnya.
     */
    public function resetPassword($id)
    {
        $karyawanModel = new KaryawanModel();
        $karyawan = $karyawanModel->find($id);

        if (!$karyawan) {
            return redirect()->back()
                ->with('error', 'Karyawan tidak ditemukan.');
        }

        // Gunakan Shield API untuk reset password
        $userModel = model(\CodeIgniter\Shield\Models\UserModel::class);
        $user = $userModel->findById($id);

        if (!$user) {
            return redirect()->back()
                ->with('error', 'Akun login tidak ditemukan.');
        }

        // Reset password menggunakan Shield API (otomatis hash dan update database)
        // Reset password dan set force reset sekaligus
        $user->password = 'password123';
        $user->forcePasswordReset();

        // Save password dan force reset flag
        if (!$userModel->save($user)) {
            $errors = $userModel->errors();
            return redirect()->back()
                ->with('error', 'Gagal mereset password. ' . (empty($errors) ? 'Silakan coba lagi.' : implode(', ', $errors)));
        }

        return redirect()->back()
            ->with('success', 'Password berhasil direset ke password123. Karyawan harus ganti password saat login berikutnya.');
    }

    // =============================================================================
    // PRIVATE HELPER METHODS
    // =============================================================================

    /**
     * HELPER: Handle multiple file uploads
     * Menggunakan helper validateFile(), moveFile(), deleteFile() dari upload_helper.php
     * 
     * @param array $types Array of document types (e.g., ['KTP', 'KK'])
     * @param array|null $existingData Existing karyawan data (for update)
     * @return array ['success' => bool, 'message' => string, 'files' => array]
     */
    private function handleFileUploads($types, $existingData = null)
    {
        $uploadedFiles = [];

        // Loop untuk setiap jenis dokumen
        foreach ($types as $type) {
            // Ambil file dari form
            $file = $this->request->getFile('dokumen_' . $type);

            // Skip jika file tidak diupload
            if (!$file || !$file->isValid() || $file->hasMoved()) {
                continue;
            }

            // Validasi file menggunakan helper
            $validation = validateFile($file);
            if (!$validation['valid']) {
                return [
                    'success' => false,
                    'message' => $validation['message']
                ];
            }

            // Hapus file lama jika update
            if ($existingData) {
                $field = 'dokumen_' . $type;
                $oldFilename = $existingData[$field] ?? null;
                if ($oldFilename) {
                    deleteFile(strtolower($type), $oldFilename);
                }
            }

            // Upload file menggunakan helper
            $newFileName = moveFile($file, strtolower($type));
            if (!$newFileName) {
                return [
                    'success' => false,
                    'message' => 'Gagal mengupload file ' . $type . '.'
                ];
            }

            // Simpan nama file untuk update database
            $uploadedFiles['dokumen_' . $type] = $newFileName;
        }
        
        return [
            'success' => true,
            'files' => $uploadedFiles
        ];
    }

    /**
     * HELPER: Delete all document files for a karyawan
     * Menggunakan helper deleteFile() dari upload_helper.php
     * 
     * @param array $karyawan Karyawan data
     */
    private function deleteAllFiles($karyawan)
    {
        $dokumenTypes = ['KTP', 'KK', 'NPWP', 'ijazah', 'kontrak'];
        
        foreach ($dokumenTypes as $type) {
            $field = 'dokumen_' . $type;
            $filename = $karyawan[$field] ?? null;
            if ($filename) {
                deleteFile(strtolower($type), $filename);
            }
        }
    }

    /**
     * Create user account untuk karyawan
     * 
     * Membuat user account di sistem Shield untuk karyawan.
     * Setelah merge, ini akan update karyawan yang sudah ada dengan data Shield.
     * 
     * @param int $karyawanId ID karyawan yang sudah dibuat
     * @param string $loginEmail Email login (disimpan di kolom username)
     * @param string $password Password default
     * @param string $group Role (employee, hrd)
     * @param bool $forceReset Wajib ganti password?
     * @return int|false User ID jika berhasil, false jika gagal
     */
    private function createUserAccount($karyawanId, $loginEmail, $password, $group, $forceReset = true)
    {
        try {
            // Langkah 1: Inisialisasi model
            $karyawanModel = new KaryawanModel();
            $identityModel = model(\CodeIgniter\Shield\Models\UserIdentityModel::class);

            log_message('debug', '[CreateUserAccount] Start - karyawanId: {karyawanId}, email: {email}', [
                'karyawanId' => $karyawanId,
                'email' => $loginEmail,
            ]);

            // Langkah 2: Cek apakah email sudah terdaftar
            $existingIdentity = $identityModel
                ->where('type', 'email_password')
                ->where('secret', $loginEmail)
                ->first();

            if ($existingIdentity) {
                log_message('error', '[CreateUserAccount] Email sudah digunakan di auth_identities: {email}', [
                    'email' => $loginEmail,
                ]);
                return false;
            }

            // Langkah 3: Ambil data karyawan yang sudah ada (untuk preserve id_kandidat dan field lain)
            $existingKaryawan = $karyawanModel->find($karyawanId);
            if (!$existingKaryawan) {
                log_message('error', '[CreateUserAccount] Karyawan tidak ditemukan: {karyawanId}', [
                    'karyawanId' => $karyawanId,
                ]);
                return false;
            }

            // Langkah 4: Update karyawan dengan data Shield (preserve id_kandidat dan field lain)
            $shieldData = [
                'id' => $karyawanId,
                'username' => $loginEmail,
                'active' => 1,
                'created_at' => $existingKaryawan['created_at'] ?? date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            // PRESERVE id_kandidat dan field penting lainnya yang sudah ada
            if (isset($existingKaryawan['id_kandidat'])) {
                $shieldData['id_kandidat'] = $existingKaryawan['id_kandidat'];
            }

            if (!$karyawanModel->update($karyawanId, $shieldData)) {
                log_message('error', '[CreateUserAccount] Update karyawan gagal: {errors}', [
                    'errors' => json_encode($karyawanModel->errors()),
                ]);
                return false;
            }

            // Langkah 5: Buat identity (email/password) di auth_identities
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $identityData = [
                'user_id' => $karyawanId,
                'type' => 'email_password',
                'secret' => $loginEmail,
                'secret2' => $hashedPassword,
                'force_reset' => $forceReset ? 1 : 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            if (!$identityModel->insert($identityData)) {
                log_message('error', '[CreateUserAccount] Insert auth identity gagal: {errors}', [
                    'errors' => json_encode($identityModel->errors()),
                ]);
                return false;
            }

            // Langkah 6: Assign role/group ke user
            $userModel = model(\CodeIgniter\Shield\Models\UserModel::class);
            $user = $userModel->findById($karyawanId);

            if ($user) {
                $user->addGroup($group);

                // Jika group adalah HRD, juga tambahkan group employee
                // karena HRD juga adalah karyawan yang bisa akses fitur employee
                if ($group === 'hrd') {
                    $user->addGroup('employee');
                }
            }

            // Return user ID (sama dengan karyawan ID)
            return $karyawanId;
        } catch (\Exception $e) {
            log_message('error', '[CreateUserAccount] Exception: {message}', [
                'message' => $e->getMessage(),
            ]);
            return false;
        }
    }

    // =============================================================================
    // HELPER METHODS
    // =============================================================================

    /**
     * Helper: Tentukan warna badge berdasarkan status karyawan
     * 
     * @param string $status Status karyawan (Aktif, Non-aktif, Pensiun)
     * @return string Bootstrap badge class
     */
    private function getBadgeClass($status)
    {
        if ($status === 'Aktif') {
            return 'success';
        } elseif ($status === 'Non-aktif') {
            return 'secondary';
        } elseif ($status === 'Pensiun') {
            return 'info';
        } else {
            return 'secondary';
        }
    }
}
