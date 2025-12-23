<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\IzinModel;
use App\Models\KaryawanModel;

/**
 * Controller Izin
 * 
 * Mengelola pengajuan dan persetujuan izin karyawan.
 * URL: /izin
 */
class Izin extends BaseController
{
    protected $izinModel;
    protected $karyawanModel;

    public function __construct()
    {
        $this->izinModel = new IzinModel();
        $this->karyawanModel = new KaryawanModel();
    }

    // =============================================================================
    // INDEX - Halaman daftar izin (HRD)
    // =============================================================================

    /**
     * Menampilkan semua data izin karyawan untuk HRD
     * URL: /izin
     */
    public function index()
    {
        $izinModel = new IzinModel();
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 10;

        // Ambil parameter filter dari URL
        $search = $this->request->getGet('search');
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $statusFilter = $this->request->getGet('status');

        // Siapkan filter untuk query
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

        // Ambil data izin dengan filter dan pagination
        $builder = $izinModel->getIzinWithKaryawan(null, $filters, $search);
        $izin = $builder->paginate($perPage, 'default', $page);

        // Tambahkan badge class untuk setiap izin
        foreach ($izin as $key => $i) {
            $izin[$key]['badge_class'] = $this->getBadgeClass($i['status_persetujuanIzin']);
        }

        $data = [
            'izin' => $izin,
            'pager' => $izinModel->pager,
            'search' => $search,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $statusFilter,
        ];

        return view('izin/index', $data);
    }

    // =============================================================================
    // CREATE - Halaman form pengajuan izin
    // =============================================================================

    /**
     * Menampilkan form pengajuan izin baru
     * URL: /izin/create
     */
    public function create()
    {
        $karyawanModel = new KaryawanModel();

        // Ambil data karyawan dari user yang sedang login dengan JOIN ke kandidat untuk mengambil nama
        $userId = auth()->user()->id;
        $karyawan = $karyawanModel->getKaryawanWithDetails($userId);

        $data = [
            'karyawan' => $karyawan,
        ];

        return view('izin/create', $data);
    }

    // =============================================================================
    // STORE - Proses simpan pengajuan izin
    // =============================================================================

    /**
     * Menghandle penyimpanan pengajuan izin baru ke database
     * URL: /izin/store (POST)
     */
    public function store()
    {
        $izinModel = new IzinModel();
        $karyawanModel = new KaryawanModel();

        // Ambil karyawan dari user yang login (server-side, anti-tampering)
        $userId = auth()->user()->id;
        $karyawan = $karyawanModel->find($userId);

        if (!$karyawan) {
            return redirect()->to(base_url('dashboard'))
                             ->with('error', 'Data karyawan tidak ditemukan.');
        }
        // Handle upload bukti izin DULU (sebelum buat array $data)
        $buktiIzinFilename = null;
        $file = $this->request->getFile('bukti_izin');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Validasi file
            $validation = validateFile($file);
            if (!$validation['valid']) {
                return redirect()->back()
                    ->with('error', $validation['message'])
                    ->withInput();
            }

            // Upload file ke folder izin
            $buktiIzinFilename = moveFile($file, 'izin');
            if (!$buktiIzinFilename) {
                return redirect()->back()
                    ->with('error', 'Gagal mengupload bukti izin.')
                    ->withInput();
            }
        }
        // Data dari form
        $data = [
            'id_karyawan'            => $karyawan['id'],
            'jenis_izin'             => $this->request->getPost('jenis_izin'),
            'tanggal_izin'           => $this->request->getPost('tanggal_izin'),
            'durasi_izin'            => (int) $this->request->getPost('durasi_izin'),
            'alasan_izin'            => trim($this->request->getPost('alasan_izin')),
            'bukti_izin'             => $buktiIzinFilename,  // <-- kalau ada bukti izin
            'status_persetujuanIzin' => 'PENDING',
        ];

        // Validasi & simpan
        if (!$izinModel->insert($data)) {
            // Jika gagal validasi, kembali ke form dengan error
            return redirect()->back()
                           ->with('errors', $izinModel->errors())
                           ->withInput();
        }


        // Berhasil - redirect berdasarkan role
        $newId = $izinModel->getInsertID();
        $redirectFor = auth()->user()->inGroup('employee') ? 'izin/saya' : 'izin';
        return redirect()->to(base_url($redirectFor))
            ->with('success', "Pengajuan izin #{$newId} berhasil dibuat dengan status PENDING.");
    }

    // Method download di controller izin
    /**
     * Download bukti izin
     * URL: /izin/download-bukti/{id}
     */
    public function downloadBukti($id)
    {
        $izinModel = new IzinModel();
        $izin = $izinModel->find($id);

        if (!$izin || empty($izin['bukti_izin'])) {
            return redirect()->back()
                ->with('error', 'Bukti izin tidak ditemukan.');
        }

        return downloadDocument('izin', $izin['bukti_izin']);
    }

    // =============================================================================
    // SHOW - Halaman detail izin
    // =============================================================================

    /**
     * Menampilkan detail izin dan form approval (untuk HRD)
     * URL: /izin/show/{id}
     */
    public function show($id)
    {
        $izinModel = new IzinModel();
        
        // Ambil data izin beserta data karyawan
        $izin = $izinModel->getIzinWithKaryawan($id);
        
        if (!$izin) {
            return redirect()->to(base_url('izin'))
                           ->with('error', 'Data izin tidak ditemukan.');
        }

        // Tambahkan badge class
        $izin['badge_class'] = $this->getBadgeClass($izin['status_persetujuanIzin']);

        // Hitung tanggal sampai (tanggal izin + durasi)
        $tanggalMulai = strtotime($izin['tanggal_izin']);
        $tanggalSelesai = strtotime('+' . ($izin['durasi_izin'] - 1) . ' days', $tanggalMulai);

        $izin['tanggal_mulai_formatted'] = date('d M Y', $tanggalMulai);
        $izin['tanggal_selesai_formatted'] = date('d M Y', $tanggalSelesai);

        $data = [
            'izin' => $izin,
        ];
        
        return view('izin/show', $data);
    }

    // =============================================================================
    // APPROVE - Persetujuan izin
    // =============================================================================

    /**
     * Menyetujui pengajuan izin (HRD action)
     * URL: /izin/approve/{id}
     */
    public function approve($id)
    {
        $izinModel = new IzinModel();
        $karyawanModel = new KaryawanModel();
        
        // Cek apakah izin ada
        $izin = $izinModel->find($id);
        if (!$izin) {
            return redirect()->to(base_url('izin'))
                           ->with('error', 'Data izin tidak ditemukan.');
        }

        // Cek apakah sudah diproses
        if ($izin['status_persetujuanIzin'] !== 'PENDING') {
            return redirect()->to(base_url('izin'))
                           ->with('error', 'Izin ini sudah diproses sebelumnya.');
        }
        // Ambil id_karyawan dari user yang login (HRD)
        $userId = auth()->user()->id;
        $karyawanHRD = $karyawanModel->find($userId);

        if (!$karyawanHRD) {
            return redirect()->back()
                ->with('error', 'Data HRD tidak ditemukan.');
        }

        // VALIDASI: HRD tidak bisa approve izinnya sendiri
        if ($izin['id_karyawan'] == $karyawanHRD['id']) {
            return redirect()->back()
                ->with('error', 'Anda tidak dapat menyetujui izin Anda sendiri. Silakan minta HRD lain untuk menyetujuinya.');
        }


        // Update status menjadi APPROVED
        $updateData = [
            'status_persetujuanIzin'  => 'APPROVED',
            'tanggal_persetujuanIzin' => date('Y-m-d'),
            'id_approver'             => $karyawanHRD['id'],
            'alasan_penolakanIzin'    => null
        ];

        if (!$izinModel->update($id, $updateData)) {
            return redirect()->back()
                           ->with('error', 'Gagal menyetujui izin.');
        }

        return redirect()->to(base_url('izin'))
                       ->with('success', "Izin #{$id} berhasil disetujui.");
    }

    // =============================================================================
    // REJECT - Penolakan izin
    // =============================================================================

    /**
     * Menolak pengajuan izin (HRD action)
     * URL: /izin/reject/{id} (POST)
     */
    public function reject($id)
    {
        $izinModel = new IzinModel();
        $karyawanModel = new KaryawanModel();
        
        // Cek apakah izin ada
        $izin = $izinModel->find($id);
        if (!$izin) {
            return redirect()->to(base_url('izin'))
                           ->with('error', 'Data izin tidak ditemukan.');
        }

        // Cek apakah sudah diproses
        if ($izin['status_persetujuanIzin'] !== 'PENDING') {
            return redirect()->to(base_url('izin'))
                           ->with('error', 'Izin ini sudah diproses sebelumnya.');
        }
        // Ambil id_karyawan dari user yang login (HRD)
        $userId = auth()->user()->id;
        $karyawanHRD = $karyawanModel->find($userId);

        if (!$karyawanHRD) {
            return redirect()->back()
                ->with('error', 'Data HRD tidak ditemukan.');
        }

        // VALIDASI: HRD tidak bisa reject izinnya sendiri
        if ($izin['id_karyawan'] == $karyawanHRD['id']) {
            return redirect()->back()
                ->with('error', 'Anda tidak dapat menolak izin Anda sendiri. Silakan minta HRD lain untuk memprosesnya.');
        }

        // Ambil alasan penolakan dari form
        $alasanPenolakan = trim($this->request->getPost('alasan_penolakan'));
        
        // Validasi alasan penolakan
        if (empty($alasanPenolakan)) {
            return redirect()->back()
                           ->with('error', 'Alasan penolakan harus diisi.')
                           ->withInput();
        }

        // Update status menjadi REJECTED
        $updateData = [
            'status_persetujuanIzin'  => 'REJECTED',
            'tanggal_persetujuanIzin' => date('Y-m-d'),
            'alasan_penolakanIzin'    => $alasanPenolakan,
            'id_approver' => $karyawanHRD['id'],
        ];

        if (!$izinModel->update($id, $updateData)) {
            return redirect()->back()
                           ->with('error', 'Gagal menolak izin.');
        }

        return redirect()->to(base_url('izin'))
                       ->with('success', "Izin #{$id} berhasil ditolak.");
    }

    // =============================================================================
    // MY IZIN - Data izin karyawan yang login
    // =============================================================================

    /**
     * Menampilkan data izin milik karyawan yang sedang login
     * URL: /izin/my-izin
     */
    public function myIzin()
    {
        // Ambil data karyawan berdasarkan id yang sedang login (sekarang id = user_id)
        $userId = auth()->user()->id;
        $karyawan = $this->karyawanModel->find($userId);

        if (!$karyawan) {
            return redirect()->to(base_url('dashboard'))
                ->with('error', 'Data karyawan tidak ditemukan.');
        }

        // Ambil parameter dari URL
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 10;

        // Siapkan filter untuk model
        $filters = [];
        if ($startDate) {
            $filters['start_date'] = $startDate;
        }
        if ($endDate) {
            $filters['end_date'] = $endDate;
        }

        // Ambil data izin dengan filter dan pagination
        $builder = $this->izinModel->getIzinByKaryawan($karyawan['id'], $filters);
        $izin = $builder->paginate($perPage, 'default', $page);

        // Tambahkan badge class untuk setiap izin
        foreach ($izin as $key => $i) {
            $izin[$key]['badge_class'] = $this->getBadgeClass($i['status_persetujuanIzin']);
        }

        // Siapkan data untuk dikirim ke view
        $data = [
            'title' => 'Izin Saya',
            'izin' => $izin,
            'pager' => $this->izinModel->pager,
            'karyawan' => $karyawan,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];

        return view('izin/my_izin', $data);
    }

    // =============================================================================
    // HELPER METHODS
    // =============================================================================

    /**
     * Helper: Tentukan warna badge berdasarkan status
     * 
     * @param string $status Status izin
     * @return string Bootstrap badge class
     */
    private function getBadgeClass($status)
    {
        if ($status === 'PENDING') {
            return 'warning';
        } elseif ($status === 'APPROVED') {
            return 'success';
        } elseif ($status === 'REJECTED') {
            return 'danger';
        } else {
            return 'secondary';
        }
    }
}
