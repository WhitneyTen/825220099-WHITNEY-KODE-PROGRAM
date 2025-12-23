<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LowonganModel;
use App\Models\PosisiModel;

/**
 * Controller Lowongan
 * 
 * Mengelola data lowongan pekerjaan dalam perusahaan.
 * URL: /lowongan
 * 
 * @package    App\Controllers
 * @category   Controllers
 */
class Lowongan extends BaseController
{
    // =============================================================================
    // INDEX - Halaman Daftar Lowongan
    // =============================================================================

    /**
     * INDEX - Menampilkan daftar lowongan dengan pagination
     * URL: /lowongan
     * 
     * Menampilkan semua lowongan yang ada dengan informasi posisi terkait.
     */
    public function index()
    {
        $lowonganModel = new LowonganModel();

        // Auto-close lowongan yang sudah lewat tanggal ditutup
        $lowonganModel->autoCloseExpiredLowongan();

        // Pagination setup
        $perPage = 10;
        $page = $this->request->getGet('page') ?? 1;

        // Ambil parameter filter dari URL
        $search = $this->request->getGet('search');
        $statusFilter = $this->request->getGet('status');

        // Ambil builder dari Model dengan filter (SEMUA LOGIC QUERY DI MODEL!)
        $builder = $lowonganModel->getLowonganWithFilter(
            ['status' => $statusFilter],
            $search
        );

        // Get lowongan with posisi info dan pagination
        $lowongan = $builder->paginate($perPage, 'default', $page);

        // Tambahkan badge class untuk setiap lowongan (SEMUA LOGIC BADGE DI CONTROLLER!)
        foreach ($lowongan as $key => $l) {
            $lowongan[$key]['status_badge_class'] = $this->getStatusBadgeClass($l['status_lowongan'], $l['tanggal_ditutup']);
            $lowongan[$key]['is_expired'] = $this->isExpired($l['tanggal_ditutup'], $l['status_lowongan']);
        }

        $data = [
            'lowongan' => $lowongan,
            'pager'    => $lowonganModel->pager,
            'search'   => $search,
            'status'   => $statusFilter,
        ];

        return view('lowongan/index', $data);
    }

    // =============================================================================
    // CREATE - Form Tambah Lowongan Baru
    // =============================================================================

    /**
     * CREATE - Menampilkan form tambah lowongan baru
     * URL: /lowongan/create
     * 
     * Menampilkan form untuk menambahkan lowongan pekerjaan baru.
     */
    public function create()
    {
        $posisiModel = new PosisiModel();

        // Get semua posisi untuk dropdown
        $posisiList = $posisiModel->findAll();

        $data = [
            'posisiList' => $posisiList
        ];

        return view('lowongan/create', $data);
    }

    // =============================================================================
    // STORE - Proses Simpan Lowongan Baru
    // =============================================================================

    /**
     * STORE - Menyimpan lowongan baru ke database
     * URL: /lowongan/store (POST)
     * 
     * Memproses data dari form create dan menyimpan ke database.
     * Jika status dibuka, redirect ke konfirmasi posting.
     * 
     */
    public function store()
    {
        // Inisialisasi model
        $lowonganModel = new LowonganModel();
        $statusLowongan = $this->request->getPost('status_lowongan');

        // Ambil data dari form POST
        $data = [
            'id_posisi'        => $this->request->getPost('id_posisi'),
            'judul_lowongan'   => trim($this->request->getPost('judul_lowongan')),
            'lokasi_kerja'     => trim($this->request->getPost('lokasi_kerja')),
            'kualifikasi'      => trim($this->request->getPost('kualifikasi')),
            'tanggal_dibuka'   => $this->request->getPost('tanggal_dibuka'),
            'tanggal_ditutup'  => $this->request->getPost('tanggal_ditutup'),
            'status_lowongan'  => $statusLowongan,
        ];

        // Simpan ke database
        // 1. Insert data ke database, database otomatis buat ID baru karena ID nya autoincrement
        if (!$lowonganModel->insert($data)) {
            // Kalau gagal, kembali ke form dengan error
            return redirect()->back()->with('errors', $lowonganModel->errors())->withInput();
        }

        // Ambil ID lowongan yang baru dibuat
        $newId = $lowonganModel->getInsertID();

        // Langsung ke index (semua lowongan langsung dipublikasikan jika status = dibuka)
        return redirect()->to(base_url('lowongan'))
            ->with('success', "Lowongan #{$newId} berhasil dibuat" . ($statusLowongan === 'dibuka' ? ' dan langsung dipublikasikan.' : '.'));
    }

    // =============================================================================
    // SHOW - Detail Lowongan
    // =============================================================================

    /**
     * SHOW - Menampilkan detail lowongan
     * URL: /lowongan/show/{id}
     * 
     * Menampilkan informasi lengkap tentang lowongan tertentu.
     * 
     * @param int $id ID lowongan yang ingin dilihat
     */
    public function show($id)
    {
        // Inisialisasi model
        $lowonganModel = new LowonganModel();

        // Ambil data lowongan dengan informasi posisi
        $lowongan = $lowonganModel->getLowonganWithPosisi($id);

        // Cek apakah lowongan ditemukan
        if (!$lowongan) {
            return redirect()->to(base_url('lowongan'))
                           ->with('error', 'Lowongan tidak ditemukan.');
        }

        // Siapkan data untuk dikirim ke view
        $data = [
            'lowongan' => $lowongan
        ];

        return view('lowongan/show', $data);
    }

    // =============================================================================
    // EDIT - Form Edit Lowongan
    // =============================================================================

    /**
     * EDIT - Menampilkan form edit lowongan
     * URL: /lowongan/edit/{id}
     * 
     * Menampilkan form untuk mengubah informasi lowongan yang sudah ada.
     * 
     * @param int $id ID lowongan yang ingin diedit
     */
    public function edit($id)
    {
        // Inisialisasi model
        $lowonganModel = new LowonganModel();
        $posisiModel = new PosisiModel();

        // Ambil data lowongan yang akan diedit
        $lowongan = $lowonganModel->find($id);

        // Cek apakah lowongan ditemukan
        if (!$lowongan) {
            return redirect()->to(base_url('lowongan'))
                           ->with('error', 'Lowongan tidak ditemukan.');
        }

        // Ambil semua posisi untuk dropdown
        $posisiList = $posisiModel->findAll();

        // Siapkan data untuk dikirim ke view
        $data = [
            'lowongan' => $lowongan,
            'posisiList' => $posisiList
        ];
        
        return view('lowongan/edit', $data);
    }

    // =============================================================================
    // UPDATE - Proses Update Lowongan
    // =============================================================================

    /**
     * UPDATE - Mengupdate data lowongan ke database
     * URL: /lowongan/update/{id} (POST)
     * 
     * Memproses data dari form edit dan mengupdate ke database.
     * 
     * @param int $id ID lowongan yang ingin diupdate
     */
    public function update($id)
    {
        // Inisialisasi model
        $lowonganModel = new LowonganModel();

        // Cek apakah lowongan ditemukan
        if (!$lowonganModel->find($id)) {
            return redirect()->to(base_url('lowongan'))
                           ->with('error', 'Lowongan tidak ditemukan.');
        }

        // Ambil data dari form POST
        $data = [
            'id_posisi'        => $this->request->getPost('id_posisi'),
            'judul_lowongan'   => trim($this->request->getPost('judul_lowongan')),
            'lokasi_kerja'     => trim($this->request->getPost('lokasi_kerja')),
            'kualifikasi'      => trim($this->request->getPost('kualifikasi')),
            'tanggal_dibuka'   => $this->request->getPost('tanggal_dibuka'),
            'tanggal_ditutup'  => $this->request->getPost('tanggal_ditutup'),
            'status_lowongan'  => $this->request->getPost('status_lowongan'),
        ];

        // Update data ke database
        if (!$lowonganModel->update($id, $data)) {
            // Kalau gagal, kembali ke form dengan error
            return redirect()->back()->with('errors', $lowonganModel->errors())->withInput();
        }

        // Kalau berhasil, redirect ke halaman list
        return redirect()->to(base_url('lowongan'))
                         ->with('success', "Lowongan #{$id} berhasil diupdate.");
    }

    // =============================================================================
    // DELETE - Hapus Lowongan
    // =============================================================================

    /**
     * DELETE - Menghapus lowongan dari database
     * URL: /lowongan/delete/{id} (POST)
     * 
     * Menghapus lowongan dari database. Akan gagal jika masih ada lamaran
     * yang terhubung dengan lowongan ini.
     * 
     * @param int $id ID lowongan yang ingin dihapus
     */
    public function delete($id)
    {
        // Inisialisasi model
        $lowonganModel = new LowonganModel();

        // Cek apakah lowongan ditemukan
        $lowongan = $lowonganModel->find($id);
        if (!$lowongan) {
            return redirect()->to(base_url('lowongan'))
                           ->with('error', 'Lowongan tidak ditemukan.');
        }

        // Coba hapus lowongan dengan error handling
        try {
            if (!$lowonganModel->delete($id)) {
                return redirect()->to(base_url('lowongan'))
                    ->with('error', 'Gagal menghapus lowongan.');
            }
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            // Tangani error foreign key constraint
            return redirect()->to(base_url('lowongan'))
                ->with('error', 'Maaf, lowongan tidak bisa dihapus karena terhubung dengan tabel lain (lamaran).');
        }

        // Kalau berhasil, redirect ke halaman list
        return redirect()->to(base_url('lowongan'))
                         ->with('success', "Lowongan #{$id} berhasil dihapus.");
    }

    /**
     * POSTING - Halaman lowongan yang sudah dipublikasikan
     * URL: /lowongan/posting
     * 
     * Menampilkan daftar lowongan yang sudah diposting dan dibuka untuk publik.
     */
    public function posting()
    {
        // Inisialisasi model
        $lowonganModel = new LowonganModel();

        // Auto-close lowongan yang sudah lewat tanggal ditutup
        $lowonganModel->autoCloseExpiredLowongan();

        // Ambil lowongan yang sudah diposting menggunakan method Model (SEMUA LOGIC QUERY DI MODEL!)
        $builder = $lowonganModel->getLowonganPosted();
        $lowongan = $builder->findAll();

        // Siapkan data untuk dikirim ke view
        $data = [
            'lowongan' => $lowongan
        ];

        return view('lowongan/posting', $data);
    }

    // =============================================================================
    // HELPER METHODS
    // =============================================================================

    /**
     * Helper: Tentukan badge class berdasarkan status lowongan
     * 
     * @param string $status Status lowongan (dibuka/ditutup)
     * @param string $tanggalDitutup Tanggal ditutup lowongan
     * @return string Bootstrap badge class (success, secondary, atau danger)
     */
    private function getStatusBadgeClass($status, $tanggalDitutup)
    {
        // Cek jika expired (tanggal ditutup sudah lewat dan status masih dibuka)
        if ($status === 'dibuka' && strtotime($tanggalDitutup) < time()) {
            return 'danger';
        }

        if ($status === 'dibuka') {
            return 'success';
        } elseif ($status === 'ditutup') {
            return 'secondary';
        }

        return 'secondary';
    }

    /**
     * Helper: Cek apakah lowongan sudah expired
     * 
     * @param string $tanggalDitutup Tanggal ditutup lowongan
     * @param string $status Status lowongan
     * @return bool True jika expired, false jika tidak
     */
    private function isExpired($tanggalDitutup, $status)
    {
        return ($status === 'dibuka' && strtotime($tanggalDitutup) < time());
    }
}

