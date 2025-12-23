<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KandidatModel;
use App\Models\LamaranModel;

/**
 * Controller: Kandidat
 * - Saat user melamar di lowongan, data kandidat akan disimpan di database dan di data lamaran jga ada dari form hidden input
 * Controller untuk mengelola data kandidat yang melamar di perusahaan.
 * URL: /kandidat
 * 
 * Fitur:
 * - Index: Daftar kandidat
 * - Show: Detail kandidat
 * - Edit: Form edit kandidat
 * - Update: Proses update data
 * - Delete: Hapus kandidat
 * - Download CV: Lihat/download dokumen CV
 * - 
 */
class Kandidat extends BaseController
{
    // =============================================================================
    // READ
    // =============================================================================

    /**
     * INDEX - Halaman daftar kandidat (dengan pagination dan server-side filtering)
     * URL: /kandidat
     * 
     * Menampilkan semua kandidat dengan pagination dan server-side filtering.
     * Menggunakan form submit (bukan client-side JavaScript filtering).
     */
    public function index()
    {
        $kandidatModel = new KandidatModel();

        // Ambil parameter filter dari GET request
        $search = $this->request->getGet('search');

        // Pagination setup
        $perPage = 10;
        $page = $this->request->getGet('page') ?? 1;

        // Ambil builder dari Model dengan filter (SEMUA LOGIC QUERY DI MODEL!)
        $builder = $kandidatModel->getKandidatWithFilter([], $search);

        // Paginate hasil query
        $kandidat = $builder->paginate($perPage, 'default', $page);

        // Format tanggal lahir untuk semua kandidat (untuk display di index)
        foreach ($kandidat as $key => $k) {
            if (!empty($k['tanggal_lahir'])) {
                $kandidat[$key]['tanggal_lahir_formatted'] = date('d M Y', strtotime($k['tanggal_lahir']));
                $tanggalLahir = new \DateTime($k['tanggal_lahir']);
                $sekarang = new \DateTime();
                $kandidat[$key]['umur'] = $sekarang->diff($tanggalLahir)->y;
            } else {
                $kandidat[$key]['tanggal_lahir_formatted'] = '-';
                $kandidat[$key]['umur'] = null;
            }
        }

        $data = [
            'kandidat' => $kandidat,
            'pager' => $kandidatModel->pager,
            'search' => $search,
        ];
        
        return view('kandidat/index', $data);
    }

    /**
     * SHOW - Halaman detail kandidat
     * URL: /kandidat/show/{id}
     * 
     * Menampilkan informasi lengkap kandidat dalam format read-only.
     */
    public function show($id)
    {
        $kandidatModel = new KandidatModel();
        $kandidat = $kandidatModel->find($id);

        if (!$kandidat) {
            return redirect()->to('/kandidat')
                ->with('error', 'Kandidat tidak ditemukan.');
        }

        // Format tanggal lahir untuk display dan hitung umur
        if (!empty($kandidat['tanggal_lahir'])) {
            // Format tanggal lahir untuk tampilan yang mudah dibaca
            // strotime() = convert string tanggal ke timestamp
            // date('d M Y') = Format : tanggal bulan tahun (contoh: "15 May 1990")
            $kandidat['tanggal_lahir_formatted'] = date('d M Y', strtotime($kandidat['tanggal_lahir']));
            // Buat objek DateTime dari tanggal lahir untuk menghitung umur
            // new \DateTime() = buat objek DateTime dari string tanggal 
            // $tanggalLahir = Object yang berisi tanggal lahir (contoh : 1990-05-15)
            $tanggalLahir = new \DateTime($kandidat['tanggal_lahir']);
            // $sekarang = Object yang berisi tanggal sekarang (contoh : 2025-12-07)
            $sekarang = new \DateTime();
            // hitung umur dari selisih tanggal sekarang dan tanggal lahir
            // diff() = hitung selisih antara dua tanggal, return object DateInterval
            // ->y = Ambil bagian tahun dari selisih
            // Hasil: Umur dalam tahun
            $kandidat['umur'] = $sekarang->diff($tanggalLahir)->y;
        } else {
            // Jika tanggal lahir kosong, tampilkan '-' dan umur null kalau kode diatas ga berlaku
            $kandidat['tanggal_lahir_formatted'] = '-';
            $kandidat['umur'] = null;
        }

        return view('kandidat/show', ['kandidat' => $kandidat]);
    }

    /**
     * DOWNLOAD CV - Lihat/download dokumen CV kandidat
     * URL: /kandidat/download-cv/{filename}
     * 
     * downloadCv($filename) terhubung ke:
     * View: Kandidat/show.php (klik link download CV)
     * Routes → app/Config/Routes.php (baris 52) - URL /kandidat/download-cv/{filename}
     * Controller: Kandidat.php (function downloadCv($filename))
     * Helper function → app/Helpers/upload_helper.php (baris 107)
     * File system → writable/uploads/cv/ (folder tempat file CV) - Baca File CV
     * View → app/Views/kandidat/show.php (link download CV , tampilkan di browser PDF viewer)

     */
    public function downloadCv($filename)
    {
        return downloadCv($filename);
    }

    // =============================================================================
    // CREATE
    // =============================================================================

    /**
     * CREATE - Form tambah kandidat baru
     * URL: /kandidat/create
     * 
     * Menampilkan form untuk menambahkan kandidat baru.
     * Form ini digunakan oleh HR untuk menambahkan kandidat manual tanpa melalui lamaran.
     */
    public function create()
    {
        return view('kandidat/create');
    }

    // =============================================================================
    // EDIT & UPDATE
    // =============================================================================

    /**
     * EDIT - Form edit kandidat
     * URL: /kandidat/edit/{id}
     * 
     * Menampilkan form untuk mengedit data kandidat yang sudah ada.
     */
    public function edit($id)
    {
        $kandidatModel = new KandidatModel();
        $kandidat = $kandidatModel->find($id);

        if (!$kandidat) {
            return redirect()->to('/kandidat')
                ->with('error', 'Kandidat tidak ditemukan.');
        }

        return view('kandidat/edit', ['kandidat' => $kandidat]);
    }

    /**
     * UPDATE - Proses update data kandidat
     * URL: /kandidat/update/{id} (POST)
     * 
     * Memproses data yang dikirim dari form edit dan menyimpan ke database.
     */
    public function update($id)
    {
        $kandidatModel = new KandidatModel();
        $kandidat = $kandidatModel->find($id);

        if (!$kandidat) {
            return redirect()->to('/kandidat')
                ->with('error', 'Kandidat tidak ditemukan.');
        }

        // =============================================================================
        // STEP 1: HANDLE UPLOAD CV BARU (JIKA ADA)
        // =============================================================================
        $file = $this->request->getFile('dokumen_cv');
        $cvFileName = $kandidat['dokumen_cv']; // Default: pakai CV lama

        // Cek apakah ada file CV baru yang diupload
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Upload CV baru menggunakan helper
            $uploadResult = uploadCv($file);

            if (!$uploadResult['success']) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', $uploadResult['message']);
            }

            // Hapus CV lama jika ada
            if (!empty($kandidat['dokumen_cv'])) {
                deleteCv($kandidat['dokumen_cv']);
            }

            // Update nama file CV baru
            $cvFileName = $uploadResult['filename'];
        }

        // =============================================================================
        // STEP 2: SIAPKAN DATA UNTUK UPDATE
        // =============================================================================
        // Ambil data dari form
        $data = [
            'namadepan'           => trim($this->request->getPost('namadepan')),
            'namabelakang'        => trim($this->request->getPost('namabelakang')),
            'jenis_kelamin'       => $this->request->getPost('jenis_kelamin'),
            'tanggal_lahir'       => $this->request->getPost('tanggal_lahir'),
            'domisili'            => trim($this->request->getPost('domisili')),
            'email'               => trim($this->request->getPost('email')),
            'telepon'             => $this->request->getPost('telepon'),
            'sumber_rekrutmen'    => $this->request->getPost('sumber_rekrutmen'),
            'pendidikan_terakhir' => trim($this->request->getPost('pendidikan_terakhir')),
            'keahlian'            => trim($this->request->getPost('keahlian')),
            'pengalaman_kerja'    => trim($this->request->getPost('pengalaman_kerja')),
        ];

        // Tambahkan dokumen_cv ke data hanya jika ada CV baru
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $data['dokumen_cv'] = $cvFileName;
        }

        // =============================================================================
        // STEP 3: UPDATE DATABASE
        // =============================================================================
        if (!$kandidatModel->update($id, $data)) {
            // ROLLBACK: Jika update gagal dan ada CV baru, hapus CV baru yang sudah diupload
            if ($file && $file->isValid() && !$file->hasMoved() && !empty($cvFileName)) {
                deleteCv($cvFileName);
            }

            return redirect()->back()
                ->with('errors', $kandidatModel->errors())
                ->withInput();
        }

        return redirect()->to('/kandidat')
            ->with('success', 'Data kandidat berhasil diupdate.');
    }

    /**
     * DELETE - Hapus kandidat
     * URL: /kandidat/delete/{id} (POST)
     * 
     * Menghapus kandidat dari database beserta file CV yang terkait.
     * Menggunakan helper deleteCv() untuk menghapus file CV.
     * Tidak bisa menghapus kandidat yang sudah jadi karyawan.
     */
    public function delete($id)
    {
        $kandidatModel = new KandidatModel();
        $kandidat = $kandidatModel->find($id);

        if (!$kandidat) {
            return redirect()->to('/kandidat')
                ->with('error', 'Kandidat tidak ditemukan.');
        }

        // =============================================================================
        // CEK APAKAH KANDIDAT SUDAH JADI KARYAWAN
        // =============================================================================
        $karyawanModel = model('App\Models\KaryawanModel');
        $karyawan = $karyawanModel->where('id_kandidat', $id)->first();

        if ($karyawan) {
            return redirect()->to('/kandidat')
                ->with('error', 'Kandidat tidak bisa dihapus karena sudah menjadi karyawan.');
        }

        // =============================================================================
        // HAPUS FILE CV (HANYA JIKA BELUM JADI KARYAWAN)
        // =============================================================================
        deleteCv($kandidat['dokumen_cv']);

        // =============================================================================
        // HAPUS DARI DATABASE
        // =============================================================================
        try {
            if ($kandidatModel->delete($id)) {
                return redirect()->to('/kandidat')
                    ->with('success', 'Kandidat berhasil dihapus.');
            } else {
                return redirect()->to('/kandidat')
                    ->with('error', 'Gagal menghapus kandidat.');
            }
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            // Backup: Jika masih ada foreign key constraint lain (misal dari lamaran)
            return redirect()->to('/kandidat')
                ->with('error', 'Maaf, kandidat tidak bisa dihapus karena terhubung dengan data lain (lamaran).');
        }
    }

    /**
     * STORE - Proses simpan kandidat baru (form submit biasa)
     * URL: /kandidat/store (POST)
     * 
     * Memproses data yang dikirim dari form lamaran dan menyimpan ke database.
     * Menggunakan helper uploadCv() dan deleteCv() untuk handle file CV.
     */
    public function store()
    {
        $kandidatModel = new KandidatModel();
        $lamaranModel = new LamaranModel();

        // =============================================================================
        // STEP 1: VALIDASI DAN UPLOAD FILE CV
        // =============================================================================
        // Ambil file dari form
        $file = $this->request->getFile('dokumen_cv');

        // Upload file CV menggunakan helper khusus
        // writable/uploads/cv/ disimpen disini
        $uploadResult = uploadCv($file);

        if (!$uploadResult['success']) {
            return redirect()->back()
                ->withInput()
                ->with('error', $uploadResult['message']);
        }

        $newFileName = $uploadResult['filename'];

        // =============================================================================
        // STEP 2: SIAPKAN DATA KANDIDAT
        // =============================================================================
        $data = [
            'namadepan'           => $this->request->getPost('namadepan'),
            'namabelakang'        => $this->request->getPost('namabelakang'),
            'jenis_kelamin'       => $this->request->getPost('jenis_kelamin'),
            'tanggal_lahir'       => $this->request->getPost('tanggal_lahir'),
            'domisili'            => $this->request->getPost('domisili'),
            'email'               => $this->request->getPost('email'),
            'telepon'             => $this->request->getPost('telepon'),
            'sumber_rekrutmen'    => $this->request->getPost('sumber_rekrutmen'),
            'dokumen_cv'          => $newFileName,
            'pendidikan_terakhir' => $this->request->getPost('pendidikan_terakhir'),
            'keahlian'            => $this->request->getPost('keahlian'),
            'pengalaman_kerja'    => $this->request->getPost('pengalaman_kerja'),
        ];

        // =============================================================================
        // STEP 3: INSERT DATA KANDIDAT KE DATABASE
        // =============================================================================
        if (!$kandidatModel->insert($data)) {
            // ROLLBACK: Jika insert kandidat gagal, hapus file CV yang sudah diupload
            deleteCv($newFileName);

            return redirect()->back()
                ->withInput()
                ->with('errors', $kandidatModel->errors());
        }

        // ✅ Berhasil insert kandidat, ambil ID yang baru saja dibuat
        $idKandidat = $kandidatModel->getInsertID();

        // =============================================================================
        // STEP 4: INSERT DATA LAMARAN KE DATABASE
        // =============================================================================
        $idLowongan = $this->request->getPost('id_lowongan');
        
        if ($idLowongan) {
            $dataLamaran = [
                'id_kandidat'     => $idKandidat,
                'id_lowongan'     => $idLowongan,
                'tanggal_lamaran' => date('Y-m-d'),
                'statusLamaran'   => 'pending'
            ];

            if (!$lamaranModel->insert($dataLamaran)) {
                // ❌ ROLLBACK: Jika insert lamaran gagal, hapus SEMUA yang sudah dibuat:
                // 1. Hapus kandidat dari database
                // 2. Hapus file CV dari server
                $kandidatModel->delete($idKandidat);
                deleteCv($newFileName);

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Gagal menyimpan lamaran. ' . implode(', ', $lamaranModel->errors()));
            }

            $idLamaran = $lamaranModel->getInsertID();
        } else {
            $idLamaran = null;
        }

        // =============================================================================
        // STEP 5: REDIRECT DENGAN FLASH MESSAGE (FORM SUBMIT BIASA)
        // =============================================================================
        // Redirect berdasarkan sumber form:
        // - Jika ada id_lowongan: dari form lamaran di lowongan/posting → redirect ke lowongan/posting
        // - Jika tidak ada id_lowongan: dari form create di kandidat/create → redirect ke kandidat
        if ($idLowongan) {
            // Dari form lamaran (lowongan/posting) - TIDAK DIUBAH
            return redirect()->to(base_url('lowongan/posting'))
                ->with('success', 'Lamaran berhasil dikirim! ID Lamaran: #' . $idLamaran);
        } else {
            // Dari form create (kandidat/create) - YANG BARU
            return redirect()->to(base_url('kandidat'))
                ->with('success', 'Kandidat berhasil ditambahkan! ID Kandidat: #' . $idKandidat);
        }
    }
}
