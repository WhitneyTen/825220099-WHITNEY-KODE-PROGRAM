<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CutiModel;
use App\Models\KaryawanModel;

/**
 * Controller Cuti
 * 
 * Mengelola pengajuan dan persetujuan cuti karyawan.
 * URL: /cuti
 */
class Cuti extends BaseController
{
    protected $cutiModel;
    protected $karyawanModel;

    public function __construct()
    {
        $this->cutiModel = new CutiModel();
        $this->karyawanModel = new KaryawanModel();
    }

    // =============================================================================
    // INDEX - Halaman daftar cuti (HRD)
    // =============================================================================

    /**
     * Menampilkan semua data cuti karyawan untuk HRD
     * URL: /cuti
     */
    public function index()
    {
        $cutiModel = new CutiModel();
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

        // Ambil data cuti dengan filter dan pagination
        $builder = $cutiModel->getCutiWithKaryawan(null, $filters, $search);
        $cuti = $builder->paginate($perPage, 'default', $page);

        // Tambahkan badge class untuk setiap cuti
        foreach ($cuti as $key => $c) {
            $cuti[$key]['badge_class'] = $this->getBadgeClass($c['status_persetujuanCuti']);
        }

        $data = [
            'cuti' => $cuti,
            'pager' => $cutiModel->pager,
            'search' => $search,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $statusFilter,
        ];
        
        return view('cuti/index', $data);
    }

    // =============================================================================
    // CREATE - Halaman form pengajuan cuti
    // =============================================================================

    /**
     * Menampilkan form pengajuan cuti baru
     * URL: /cuti/create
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

        return view('cuti/create', $data);
    }

    // =============================================================================
    // STORE - Proses simpan pengajuan cuti
    // =============================================================================

    /**
     * Menghandle penyimpanan pengajuan cuti baru ke database
     * URL: /cuti/store (POST)
     */
    public function store()
    {
        $cutiModel = new CutiModel();
        $karyawanModel = new KaryawanModel();

        // Ambil karyawan dari user yang login (server-side, anti-tampering)
        $userId = auth()->user()->id;
        $karyawan = $karyawanModel->find($userId);

        if (!$karyawan) {
            return redirect()->to(base_url('dashboard'))
                             ->with('error', 'Data karyawan tidak ditemukan.');
        }

        // Data dari form
        $data = [
            'id_karyawan'            => $karyawan['id'],
            'jenis_cuti'             => $this->request->getPost('jenis_cuti'),
            'tanggal_cuti'           => $this->request->getPost('tanggal_cuti'),
            'durasi_cuti'            => (int) $this->request->getPost('durasi_cuti'),
            'alasan_cuti'            => trim($this->request->getPost('alasan_cuti')),
            'status_persetujuanCuti' => 'PENDING',
        ];

        // Validasi & simpan
        if (!$cutiModel->insert($data)) {
            // Jika gagal validasi, kembali ke form dengan error
            return redirect()->back()
                           ->with('errors', $cutiModel->errors())
                           ->withInput();
        }

        // Berhasil - redirect berdasarkan role 
        $newId = $cutiModel->getInsertID();
        return redirect()->to(base_url('cuti/saya'))
            ->with('success', "Pengajuan cuti #{$newId} berhasil dibuat dengan status PENDING.");
    }

    // =============================================================================
    // SHOW - Halaman detail cuti
    // =============================================================================

    /**
     * Menampilkan detail cuti dan form approval (untuk HRD)
     * URL: /cuti/show/{id}
     */
    public function show($id)
    {
        $cutiModel = new CutiModel();

        // Ambil data cuti beserta data karyawan
        $cuti = $cutiModel->getCutiWithKaryawan($id);
        
        if (!$cuti) {
            return redirect()->to(base_url('cuti'))
                ->with('error', 'Data cuti tidak ditemukan.');
        }

        // Tambahkan badge class
        $cuti['badge_class'] = $this->getBadgeClass($cuti['status_persetujuanCuti']);

        // Hitung tanggal sampai (tanggal cuti + durasi)
        $tanggalMulai = strtotime($cuti['tanggal_cuti']);
        $tanggalSelesai = strtotime('+' . ($cuti['durasi_cuti'] - 1) . ' days', $tanggalMulai);

        $cuti['tanggal_mulai_formatted'] = date('d M Y', $tanggalMulai);
        $cuti['tanggal_selesai_formatted'] = date('d M Y', $tanggalSelesai);

        $data = [
            'cuti' => $cuti,
        ];
        
        return view('cuti/show', $data);
    }

    // =============================================================================
    // APPROVE - Persetujuan cuti
    // =============================================================================

    /**
     * Menyetujui pengajuan cuti (HRD action)
     * URL: /cuti/approve/{id}
     */
    public function approve($id)
    {
        $cutiModel = new CutiModel();
        $karyawanModel = new KaryawanModel();
        
        // Cek apakah cuti ada
        $cuti = $cutiModel->find($id);
        if (!$cuti) {
            return redirect()->to(base_url('cuti'))
                ->with('error', 'Data cuti tidak ditemukan.');
        }

        // Cek apakah sudah diproses
        if ($cuti['status_persetujuanCuti'] !== 'PENDING') {
            return redirect()->to(base_url('cuti'))
                           ->with('error', 'Cuti ini sudah diproses sebelumnya.');
        }

        // Ambil id_karyawan dari user yang login (HRD)
        $userId = auth()->user()->id;
        $karyawanHRD = $karyawanModel->find($userId);

        if (!$karyawanHRD) {
            return redirect()->back()
                ->with('error', 'Data HRD tidak ditemukan.');
        }

        // VALIDASI: HRD tidak bisa reject cuti sendiri
        if ($cuti['id_karyawan'] == $karyawanHRD['id']) {
            return redirect()->back()
                ->with('error', 'Anda tidak dapat menyetujui cuti Anda sendiri. Silakan minta HRD lain untuk memprosesnya.');
        }

        // Update status menjadi APPROVED
        $updateData = [
            'status_persetujuanCuti'  => 'APPROVED',
            'tanggal_persetujuanCuti' => date('Y-m-d'),
            'id_approver'             => $karyawanHRD['id'],
            'alasan_penolakanCuti'    => null,
        ];

        if (!$cutiModel->update($id, $updateData)) {
            return redirect()->back()
                ->with('error', 'Gagal menyetujui cuti.');
        }

        return redirect()->to(base_url('cuti'))
                       ->with('success', "Cuti #{$id} berhasil disetujui.");
    }

    // =============================================================================
    // REJECT - Penolakan cuti
    // =============================================================================

    /**
     * Menolak pengajuan cuti (HRD action)
     * URL: /cuti/reject/{id} (POST)
     */
    public function reject($id)
    {
        $cutiModel = new CutiModel();
        $karyawanModel = new KaryawanModel();

        // Cek apakah cuti ada
        $cuti = $cutiModel->find($id);
        if (!$cuti) {
            return redirect()->to(base_url('cuti'))
                           ->with('error', 'Data cuti tidak ditemukan.');
        }

        // Cek apakah sudah diproses
        if ($cuti['status_persetujuanCuti'] !== 'PENDING') {
            return redirect()->to(base_url('cuti'))
                           ->with('error', 'Cuti ini sudah diproses sebelumnya.');
        }

        // Ambil id_karyawan dari user yang login (HRD)
        $userId = auth()->user()->id;
        $karyawanHRD = $karyawanModel->find($userId);

        if (!$karyawanHRD) {
            return redirect()->back()
                ->with('error', 'Data HRD tidak ditemukan.');
        }

        // VALIDASI: HRD tidak bisa reject cuti sendiri
        if ($cuti['id_karyawan'] == $karyawanHRD['id']) {
            return redirect()->back()
                ->with('error', 'Anda tidak dapat menyetujui cuti Anda sendiri. Silakan minta HRD lain untuk memprosesnya.');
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
            'status_persetujuanCuti'  => 'REJECTED',
            'tanggal_persetujuanCuti' => date('Y-m-d'),
            'id_approver'             => $karyawanHRD['id'],
            'alasan_penolakanCuti'    => $alasanPenolakan,
        ];

        if (!$cutiModel->update($id, $updateData)) {
            return redirect()->back()
                ->with('error', 'Gagal menolak cuti.');
        }

        return redirect()->to(base_url('cuti'))
                       ->with('success', "Cuti #{$id} berhasil ditolak.");
    }

    // =============================================================================
    // MY CUTI - Data cuti karyawan yang login
    // =============================================================================

    /**
     * Menampilkan data cuti milik karyawan yang sedang login
     * URL: /cuti/my-cuti
     */
    public function myCuti()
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

        // Ambil data cuti dengan filter dan pagination
        $builder = $this->cutiModel->getCutiByKaryawan($karyawan['id'], $filters);
        $cuti = $builder->paginate($perPage, 'default', $page);

        // Tambahkan badge class untuk setiap cuti
        foreach ($cuti as $key => $c) {
            $cuti[$key]['badge_class'] = $this->getBadgeClass($c['status_persetujuanCuti']);
        }

        // Siapkan data untuk dikirim ke view
        $data = [
            'title' => 'Cuti Saya',
            'cuti' => $cuti,
            'pager' => $this->cutiModel->pager,
            'karyawan' => $karyawan,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];

        return view('cuti/my_cuti', $data);
    }

    // =============================================================================
    // HELPER METHODS
    // =============================================================================

    /**
     * Helper method untuk menentukan badge class berdasarkan status
     * 
     * @param string $status Status cuti (PENDING, APPROVED, REJECTED)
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
