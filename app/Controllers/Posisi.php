<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PosisiModel;

/**
 * Controller Posisi
 * 
 * Mengelola data posisi/jabatan dalam perusahaan.
 * URL: /posisi
 * 
 * @package    App\Controllers
 * @category   Controllers
 */
class Posisi extends BaseController
{
    // =============================================================================
    // INDEX - Halaman Daftar Posisi
    // =============================================================================

    /**
     * INDEX - Menampilkan daftar posisi dengan pagination
     * URL: /posisi
     * 
     * Menampilkan semua posisi yang ada dalam perusahaan dengan informasi
     * jumlah karyawan saat ini dan status terpenuhi/tidak terpenuhi.
     */
    public function index()
    {
        $posisiModel = new PosisiModel();

        // Pagination setup
        $perPage = 10;
        $page = $this->request->getGet('page') ?? 1;

        // Ambil parameter filter dari URL yang udah disubmit di index.php
        $search = $this->request->getGet('search');
        $levelFilter = $this->request->getGet('level');
        $statusFilter = $this->request->getGet('status');

        // Ambil builder dari Model dengan filter (SEMUA LOGIC QUERY DI MODEL!)
        // Semua filter (search, level, status) dilakukan di Model menggunakan Query Builder
        $builder = $posisiModel->getPosisiBuilder(
            [
                'level' => $levelFilter,
                'status' => $statusFilter
            ],
            $search
        );

        // Get data dengan pagination menggunakan Query Builder (TIDAK MANUAL!)
        $posisi = $builder->paginate($perPage, 'default', $page);

        // Tambahkan badge class untuk setiap posisi (SEMUA LOGIC BADGE DI CONTROLLER!)
        foreach ($posisi as $key => $p) {
            $karyawanSekarang = (int)($p['karyawan_sekarang'] ?? 0);
            $posisi[$key]['karyawan_sekarang'] = $karyawanSekarang;
            $posisi[$key]['badge_class'] = $this->getStatusBadgeClass($karyawanSekarang, $p['jumlah_karyawan_ideal']);
            $posisi[$key]['status_text'] = $this->getStatusText($karyawanSekarang, $p['jumlah_karyawan_ideal']);
        }

        $data = [
            'posisi' => $posisi,
            'pager' => $posisiModel->pager,
            'search' => $search,
            'level' => $levelFilter,
            'status' => $statusFilter,
        ];

        return view('posisi/index', $data);
    }

    // =============================================================================
    // CREATE - Form Tambah Posisi Baru
    // =============================================================================

    /**
     * CREATE - Menampilkan form tambah posisi baru
     * URL: /posisi/create
     * 
     * Menampilkan form untuk menambahkan posisi baru dalam perusahaan.
     */
    public function create()
    {
        return view('posisi/create');
    }

    // =============================================================================
    // STORE - Proses Simpan Posisi Baru
    // =============================================================================

    /**
     * STORE - Menyimpan posisi baru ke database
     * URL: /posisi/store (POST)
     * 
     * Memproses data dari form create dan menyimpan ke database.
     * Redirect ke index jika berhasil, kembali ke form jika gagal.
     */
    public function store()
    {
        $posisi = new PosisiModel();

        // Ambil data dari form POST
        $data = [
            'nama_posisi'           => trim($this->request->getPost('nama_posisi')),
            'level_posisi'          => trim($this->request->getPost('level_posisi')),
            'gaji_awal'             => (int) $this->request->getPost('gaji_awal'),
            'jumlah_karyawan_ideal' => (int) $this->request->getPost('jumlah_karyawan_ideal'),
            'deskripsi_posisi'      => trim($this->request->getPost('deskripsi_posisi')),
        ];

        // Validasi composite unique (nama_posisi + level_posisi) - SESUAI KAIDAH!, pokoknya kalau create id nya dicek semua, kalau update id nya dicek semua kecuali id yang akan diupdate, makanya bentuk fungsinya agak beda
        if ($posisi->existsCompositeUnique($data['nama_posisi'], $data['level_posisi'])) {
            return redirect()->back()
                ->with('errors', [
                    'nama_posisi' => "Kombinasi Nama Posisi '{$data['nama_posisi']}' dengan Level '{$data['level_posisi']}' sudah ada."
                ])
                ->withInput();
        }

        // Simpan ke database
        // saat insert (data) dipanggil, model akan cek allowfields yang ada di model, validasi di model, model akan eksekusi query Insert.
        if (! $posisi->insert($data)) {
            return redirect()->back()->with('errors', $posisi->errors())->withInput();
        }

        // setelah berhasil disimpan , Redirect ke index dengan success message
        $newId = $posisi->getInsertID();
        return redirect()->to(base_url('posisi'))
            ->with('success', "Posisi #{$newId} berhasil dibuat.");
    }

    // =============================================================================
    // SHOW - Detail Posisi
    // =============================================================================

    /**
     * SHOW - Menampilkan detail posisi
     * URL: /posisi/show/{id}
     * 
     * Menampilkan informasi lengkap tentang satu posisi termasuk
     * jumlah karyawan saat ini dan perbandingan dengan jumlah ideal.
     * 
     * @param int $id ID posisi yang ingin dilihat
     */
    public function show($id)
    {
        $posisiModel = new PosisiModel();

        $posisi = $posisiModel->find($id);
        
        if (!$posisi) {
            return redirect()->to(base_url('posisi'))
                           ->with('error', 'Posisi tidak ditemukan.');
        }

        // Hitung jumlah karyawan di posisi ini menggunakan method Model
        $karyawanCount = $posisiModel->getKaryawanCount($id);

        // Hitung badge class dan status text (SEMUA LOGIC BADGE DI CONTROLLER!)
        $posisi['badge_class'] = $this->getStatusBadgeClass($karyawanCount, $posisi['jumlah_karyawan_ideal']);
        $posisi['status_text'] = $this->getStatusText($karyawanCount, $posisi['jumlah_karyawan_ideal']);
        $posisi['status'] = $karyawanCount >= $posisi['jumlah_karyawan_ideal'] ? 'terpenuhi' : 'tidak-terpenuhi';

        $data = [
            'posisi' => $posisi,
            'karyawanCount' => $karyawanCount
        ];
        
        return view('posisi/show', $data);
    }

    // =============================================================================
    // EDIT - Form Edit Posisi
    // =============================================================================

    /**
     * EDIT - Menampilkan form edit posisi
     * URL: /posisi/edit/{id}
     * 
     * Menampilkan form untuk mengubah informasi posisi yang sudah ada.
     * 
     * @param int $id ID posisi yang ingin diedit
     */
    public function edit($id)
    {
        $posisiModel = new PosisiModel();
        $posisi = $posisiModel->find($id);
        
        if (!$posisi) {
            return redirect()->to(base_url('posisi'))
                           ->with('error', 'Posisi tidak ditemukan.');
        }
        
        $data = [
            'posisi' => $posisi
        ];
        
        return view('posisi/edit', $data);
    }

    // =============================================================================
    // UPDATE - Proses Update Posisi
    // =============================================================================

    /**
     * UPDATE - Mengupdate data posisi ke database
     * URL: /posisi/update/{id} (POST)
     * 
     * Memproses data dari form edit dan mengupdate ke database.
     * Redirect ke index jika berhasil, kembali ke form jika gagal.
     * 
     * @param int $id ID posisi yang ingin diupdate
     */
    public function update($id)
    {
        $posisiModel = new PosisiModel();

        // Cek apakah posisi ada dan ambil data lama
        $posisiLama = $posisiModel->find($id);
        if (!$posisiLama) {
            return redirect()->to(base_url('posisi'))
                           ->with('error', 'Posisi tidak ditemukan.');
        }
        // Ambil data dari form POST
        $data = [
            'nama_posisi'           => trim($this->request->getPost('nama_posisi')),
            'level_posisi'          => trim($this->request->getPost('level_posisi')),
            'gaji_awal'             => (int) $this->request->getPost('gaji_awal'),
            'jumlah_karyawan_ideal' => $this->request->getPost('jumlah_karyawan_ideal'),
            'deskripsi_posisi'      => trim($this->request->getPost('deskripsi_posisi')),
        ];

        // Validasi composite unique HANYA jika nama_posisi atau level_posisi berubah
        // Jika tidak berubah, skip validasi ini karena tidak akan duplicate dengan dirinya sendiri
        // DICOMMENT - Ada masalah dengan perbandingan string
        /*
        $namaBerubah = $data['nama_posisi'] !== $posisiLama['nama_posisi'];
        $levelBerubah = $data['level_posisi'] !== $posisiLama['level_posisi'];

        if ($namaBerubah || $levelBerubah) {
            // Hanya validasi jika ada perubahan pada nama atau level
            if ($posisiModel->existsCompositeUnique($data['nama_posisi'], $data['level_posisi'], $id)) {
                return redirect()->back()
                    ->with('errors', [
                        'nama_posisi' => "Kombinasi Nama Posisi '{$data['nama_posisi']}' dengan Level '{$data['level_posisi']}' sudah ada."
                    ])
                    ->withInput();
            }
        }
        */

        // Update ke database
        if (!$posisiModel->update($id, $data)) {
            return redirect()->back()->with('errors', $posisiModel->errors())->withInput();
        }

        return redirect()->to(base_url('posisi'))
                         ->with('success', "Posisi #{$id} berhasil diupdate.");
    }

    // =============================================================================
    // DELETE - Hapus Posisi
    // =============================================================================

    /**
     * DELETE - Menghapus posisi dari database
     * URL: /posisi/delete/{id} (POST)
     * 
     * Menghapus posisi dari database. Akan gagal jika masih ada
     * karyawan, lowongan, atau lamaran yang terhubung dengan posisi ini.
     * 
     * @param int $id ID posisi yang ingin dihapus
     */
    public function delete($id)
    {
        $posisiModel = new PosisiModel();

        // Coba hapus posisi dengan error handling
        try {
            if (!$posisiModel->delete($id)) {
                return redirect()->to(base_url('posisi'))
                    ->with('error', 'Posisi tidak ditemukan.');
            }
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            // Foreign key constraint error
            return redirect()->to(base_url('posisi'))
                ->with('error', 'Maaf, posisi tidak bisa dihapus karena terhubung dengan tabel lain (karyawan, lowongan, atau lamaran).');
        }

        return redirect()->to(base_url('posisi'))
                         ->with('success', "Posisi #{$id} berhasil dihapus.");
    }

    // =============================================================================
    // HELPER METHODS
    // =============================================================================

    /**
     * Helper: Tentukan badge class berdasarkan status terpenuhi/tidak terpenuhi
     * 
     * @param int $karyawanSekarang Jumlah karyawan saat ini
     * @param int $karyawanIdeal Jumlah karyawan ideal
     * @return string Bootstrap badge class (success atau warning)
     */
    private function getStatusBadgeClass($karyawanSekarang, $karyawanIdeal)
    {
        return $karyawanSekarang >= $karyawanIdeal ? 'success' : 'warning';
    }

    /**
     * Helper: Tentukan text status berdasarkan status terpenuhi/tidak terpenuhi
     * 
     * @param int $karyawanSekarang Jumlah karyawan saat ini
     * @param int $karyawanIdeal Jumlah karyawan ideal
     * @return string Text status (Sudah terpenuhi atau Tidak terpenuhi)
     */
    private function getStatusText($karyawanSekarang, $karyawanIdeal)
    {
        return $karyawanSekarang >= $karyawanIdeal ? 'Sudah terpenuhi' : 'Tidak terpenuhi';
    }
}
