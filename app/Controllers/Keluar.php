<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CatatanKeluarModel;
use App\Models\KaryawanModel;

/**
 * Controller Keluar
 * 
 * Mengelola proses offboarding karyawan (resign, PHK, pensiun).
 * URL: /keluar
 * 
 * @package    App\Controllers
 * @category   Controllers
 */
class Keluar extends BaseController
{
    // =============================================================================
    // INDEX - Halaman Daftar Arsip Offboarding
    // =============================================================================

    /**
     * INDEX - Menampilkan daftar arsip karyawan yang keluar
     * URL: /keluar
     * 
     * Menampilkan semua catatan karyawan yang pernah melakukan offboarding.
     * Mendukung pagination, search, dan filter berdasarkan tanggal dan status.
     */
    public function index()
    {
        $model = new CatatanKeluarModel();
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 10;

        // Ambil parameter filter dari URL (SAMA PERSIS DENGAN IZIN/CUTI!)
        $search = $this->request->getGet('search');
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $statusFilter = $this->request->getGet('status');

        // Siapkan filter untuk query (SAMA PERSIS DENGAN IZIN/CUTI!)
        $filters = [];
        if ($startDate) {
            $filters['start_date'] = $startDate;
        }
        if ($endDate) {
            $filters['end_date'] = $endDate;
        }
        if ($statusFilter) {
            $filters['status'] = $statusFilter;
        }

        // Ambil data dengan filter dan pagination (SAMA PERSIS DENGAN IZIN/CUTI!)
        $builder = $model->getKeluarWithKaryawan(null, $filters, $search);
        $keluar = $builder->paginate($perPage, 'default', $page);

        // Tambahkan badge class untuk setiap catatan keluar (SEMUA LOGIC BADGE DI CONTROLLER!)
        foreach ($keluar as $key => $k) {
            $keluar[$key]['badge_class'] = $this->getBadgeClass($k['status_keluar']);
        }

        $data = [
            'keluar' => $keluar,
            'pager' => $model->pager,
            'search' => $search,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $statusFilter,
        ];

        return view('keluar/index', $data);
    }

    // =============================================================================
    // CREATE - Form Proses Keluar
    // =============================================================================

    /**
     * CREATE - Menampilkan form proses keluar untuk karyawan tertentu
     * URL: /keluar/create/{id}
     * 
     * Menampilkan form untuk memproses keluar karyawan (resign, PHK, pensiun).
     * 
     * @param int $idKaryawan ID karyawan yang akan diproses keluar
     */
    public function create($idKaryawan)
    {
        // Inisialisasi model
        $karyawanModel = new KaryawanModel();
        
        // Ambil data karyawan yang akan diproses dengan JOIN ke kandidat untuk mengambil nama
        $karyawan = $karyawanModel->getKaryawanWithDetails($idKaryawan);
        
        // Cek apakah karyawan ditemukan
        if (!$karyawan) {
            return redirect()->to('/karyawan')->with('error', 'Karyawan tidak ditemukan.');
        }

        // Siapkan data untuk dikirim ke view
        return view('keluar/create', ['karyawan' => $karyawan]);
    }

    // =============================================================================
    // STORE - Proses Simpan Offboarding
    // =============================================================================

    /**
     * STORE - Menyimpan proses keluar karyawan ke database
     * URL: /keluar/store/{id} (POST)
     * 
     * Memproses data offboarding karyawan (resign/PHK/pensiun), upload surat,
     * dan mengupdate status karyawan di tabel karyawan.
     * 
     * @param int $idKaryawan ID karyawan yang akan diproses keluar
     */
    public function store($idKaryawan)
    {
        // Load helper untuk upload file
        helper('upload');

        // Inisialisasi model
        $karyawanModel = new KaryawanModel();
        
        // Cek apakah karyawan ditemukan
        $karyawan = $karyawanModel->find($idKaryawan);
        if (!$karyawan) {
            return redirect()->to('/karyawan')->with('error', 'Karyawan tidak ditemukan.');
        }

        // Ambil data dari form POST
        $status  = $this->request->getPost('status_keluar'); // RESIGN | PHK | PENSIUN
        $tanggal = $this->request->getPost('tanggal_keluar') ?: date('Y-m-d');
        $alasan  = trim($this->request->getPost('alasan_keluar'));

        // Proses upload surat jika ada
        $fileSurat = $this->request->getFile('surat');
        $suratName = null;

        if ($fileSurat && $fileSurat->isValid() && !$fileSurat->hasMoved()) {
            // Validasi file
            $val = validateFile($fileSurat);
            if (!$val['valid']) {
                return redirect()->back()->withInput()->with('error', $val['message']);
            }
            
            // Simpan file ke folder keluar
            $suratName = moveFile($fileSurat, 'keluar');
            if ($suratName === false) {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupload file.');
            }
        }

        // Inisialisasi model untuk catatan keluar
        $model = new CatatanKeluarModel();
        
        // Siapkan data untuk disimpan
        $data  = [
            'id_karyawan'    => (int) $idKaryawan,
            'status_keluar'  => $status,
            'tanggal_keluar' => $tanggal,
            'alasan_keluar'  => $alasan ?: null,
            'surat'          => $suratName,
        ];

        // Simpan catatan keluar ke database
        if (!$model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        // Update status karyawan berdasarkan jenis keluar (GUNAKAN IF-ELSE UNTUK PEMULA!)
        if ($status === 'RESIGN') {
            $karyawanModel->update($idKaryawan, ['status' => 'Non-aktif']);
        } elseif ($status === 'PHK') {
            $karyawanModel->update($idKaryawan, ['status' => 'Non-aktif']);
        } elseif ($status === 'PENSIUN') {
            $karyawanModel->update($idKaryawan, ['status' => 'Pensiun']);
        }

        // Kalau berhasil, redirect ke halaman arsip
        return redirect()->to('/keluar')->with('success', 'Proses keluar berhasil disimpan.');
    }

    // =============================================================================
    // SHOW - Detail Arsip Offboarding
    // =============================================================================

    /**
     * SHOW - Menampilkan detail arsip offboarding
     * URL: /keluar/show/{id}
     * 
     * Menampilkan informasi lengkap tentang proses keluar karyawan tertentu.
     * 
     * @param int $id ID catatan keluar yang ingin dilihat
     */
    public function show($id)
    {
        // Inisialisasi model
        $model = new CatatanKeluarModel();
        
        // Ambil data arsip dengan informasi karyawan menggunakan method Model (SEMUA LOGIC QUERY DI MODEL!)
        $row = $model->getKeluarWithKaryawan($id);

        // Cek apakah arsip ditemukan
        if (!$row) {
            return redirect()->to('/keluar')->with('error', 'Arsip tidak ditemukan.');
        }

        // Tambahkan badge class (SEMUA LOGIC BADGE DI CONTROLLER!)
        $row['badge_class'] = $this->getBadgeClass($row['status_keluar']);

        // Siapkan data untuk dikirim ke view
        return view('keluar/show', ['row' => $row]);
    }

    // =============================================================================
    // DOWNLOAD - Download Surat Keluar
    // =============================================================================

    /**
     * DOWNLOAD SURAT - Download surat keluar karyawan
     * URL: /keluar/download-surat/{id}
     * 
     * Menampilkan atau mendownload surat keluar karyawan (resign/PHK/pensiun).
     * 
     * @param int $id ID catatan keluar yang ingin diunduh suratnya
     */
    public function downloadSurat($id)
    {
        // Load helper untuk download dokumen , oh ini untuk panggil helper nya aja 
        helper('upload');

        // Ambil data arsip
        $row = (new CatatanKeluarModel())->find($id);

        // Cek apakah arsip ditemukan
        if (!$row) {
            return redirect()->to('/keluar')->with('error', 'Arsip tidak ditemukan.');
        }

        // Cek apakah ada file surat
        if (empty($row['surat'])) {
            return redirect()->to('/keluar')->with('error', 'Surat tidak ditemukan.');
        }

        // Download surat menggunakan helper
        return downloadDocument('keluar', $row['surat']);
    }

    // =============================================================================
    // HELPER METHODS
    // =============================================================================

    /**
     * Helper: Tentukan badge class berdasarkan status keluar
     * 
     * @param string $statusKeluar Status keluar (RESIGN, PHK, PENSIUN)
     * @return string Bootstrap badge class (warning, danger, atau info)
     */
    private function getBadgeClass($statusKeluar)
    {
        if ($statusKeluar === 'RESIGN') {
            return 'bg-warning text-dark';
        } elseif ($statusKeluar === 'PHK') {
            return 'bg-danger';
        } elseif ($statusKeluar === 'PENSIUN') {
            return 'bg-info text-dark';
        }

        return 'bg-secondary';
    }
}