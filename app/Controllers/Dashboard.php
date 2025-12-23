<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KaryawanModel;
use App\Models\LamaranModel;
use App\Models\IzinModel;
use App\Models\LowonganModel;
use App\Models\CutiModel;
use App\Models\PresensiModel;

/**
 * ============================================================================
 * CONTROLLER: Dashboard
 * ============================================================================
 * 
 * Controller untuk menampilkan dashboard HRD dan Employee.
 * Setiap user akan melihat dashboard sesuai dengan rolenya.
 * 
 * ============================================================================
 */
class Dashboard extends BaseController
{
    /**
     * INDEX - Dashboard utama (deteksi role user)
     * URL: /dashboard
     * 
     * Method ini otomatis mendeteksi role user dan menampilkan
     * dashboard yang sesuai.
     */
    public function index()
    {
        $user = auth()->user();
        // auth() = fungsi untuk cek siapa user yang login
        // ->user() = fungsi untuk ambil data user yang login
        //$user = simpen data user ke variable $user

        // CEK SESSION ACTIVE_MODE DULU (untuk HRD yang switch mode)
        $activeMode = session()->get('active_mode');

        // Jika HRD sedang dalam mode employee, tampilkan employee dashboard
        if ($user && $user->inGroup('hrd') && $activeMode === 'employee') {
            return $this->employeeDashboard();
        }

        // Cek HRD dulu (karena HRD juga punya group employee)
        if ($user && $user->inGroup('hrd')) {
            return $this->hrdDashboard();
        }

        // Kalau user adalah Employee (dan bukan HRD), tampilkan dashboard karyawan
        if ($user && $user->inGroup('employee')) {
            return $this->employeeDashboard();
        }

        // Fallback: tampilkan dashboard HRD (default)
        return $this->hrdDashboard();
    }

    /**
     * SWITCH MODE - Switch antara mode HRD dan Employee
     * URL: /dashboard/switch-mode/{mode}
     * 
     * Method ini mengatur session untuk mode aktif dan redirect
     * ke dashboard yang sesuai.
     */
    public function switchMode($mode = 'hrd')
    {
        // Validasi mode
        if (!in_array($mode, ['hrd', 'employee'])) {
            return redirect()->back()->with('error', 'Mode tidak valid.');
        }

        // Set session untuk mode aktif, session ini dari bawaan CI4 , set (kunci, nilai)
        session()->set('active_mode', $mode);

        // Redirect berdasarkan mode
        if ($mode === 'employee') {
            return redirect()->to(base_url('dashboard/employee'))
                ->with('success', 'Berpindah ke Mode Karyawan');
        } else {
            return redirect()->to(base_url('dashboard'))
                ->with('success', 'Berpindah ke Mode HRD');
        }
    }

    /**
     * EMPLOYEE DASHBOARD - Dashboard untuk karyawan
     * 
     * Menampilkan ringkasan data pribadi karyawan tahunan
     * =
     */
    public function employeeDashboard()
    {
        $karyawanModel = new KaryawanModel();
        $izinModel     = new IzinModel();
        $cutiModel     = new CutiModel();
        $presensiModel  = new PresensiModel();

        // Cari data karyawan berdasarkan id dengan JOIN ke kandidat untuk mengambil nama
        $karyawan = $karyawanModel->getKaryawanWithDetails(auth()->id());

        if (!$karyawan) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Data karyawan tidak ditemukan.');
        }

        $idKaryawan = $karyawan['id'];

        // Hitung rekap TAHUN INI, jadi date('Y') = tahun sekarang
        $tahunIni = (int) date('Y');
        $rekapTahunan = $this->hitungRekapTahunanKaryawan($idKaryawan, $tahunIni, $presensiModel, $izinModel, $cutiModel);

        // Kirim data ke view
        $data = [
            'title'    => 'Dashboard Karyawan',
            'karyawan' => $karyawan,
            'rekapTahunan' => $rekapTahunan,
            'tahunIni' => $tahunIni,
        ];

        return view('dashboard/dashboard_employee', $data);
    }

    /**
     * Helper: Hitung rekap TAHUNAN untuk karyawan
     * 
     * @param int $idKaryawan ID karyawan
     * @param int $tahun Tahun (contoh: 2025)
     * @param object $presensiModel Model presensi
     * @param object $izinModel Model izin
     * @param object $cutiModel Model cuti
     * @return array Array dengan key: hadir, izin, cuti
     */
    private function hitungRekapTahunanKaryawan($idKaryawan, $tahun, $presensiModel, $izinModel, $cutiModel)
    {
        // 1. Hitung HADIR (tahun ini)
        $hadir = $presensiModel
            ->where('id_karyawan', $idKaryawan)
            ->where('YEAR(tanggal)', $tahun)
            ->countAllResults();

        // 2. Hitung IZIN (sum durasi izin yang approved di tahun ini)
        $izinData = $izinModel
            ->where('id_karyawan', $idKaryawan)
            ->where('status_persetujuanIzin', 'APPROVED')
            ->where('YEAR(tanggal_izin)', $tahun)
            ->findAll();

        $izin = 0;
        foreach ($izinData as $i) {
            $izin += (int) $i['durasi_izin'];
        }

        // 3. Hitung CUTI (sum durasi cuti yang approved di tahun ini)
        $cutiData = $cutiModel
            ->where('id_karyawan', $idKaryawan)
            ->where('status_persetujuanCuti', 'APPROVED')
            ->where('YEAR(tanggal_cuti)', $tahun)
            ->findAll();

        $cuti = 0;
        foreach ($cutiData as $c) {
            $cuti += (int) $c['durasi_cuti'];
        }

        return [
            'hadir' => $hadir,
            'izin' => $izin,
            'cuti' => $cuti
        ];
    }

    /**
     * HRD DASHBOARD - Dashboard untuk HRD
     * 
     * Menampilkan statistik lengkap sistem seperti total karyawan,
     * lamaran baru, izin pending, dan lowongan aktif.
     */
    private function hrdDashboard()
    {
        // Inisialisasi models yang dibutuhkan
        $karyawanModel = new KaryawanModel();
        $lamaranModel = new LamaranModel();
        $izinModel = new IzinModel();
        $lowonganModel = new LowonganModel();

        // Ringkasan data
        // 1. Total karyawan aktif
        $totalKaryawan = $karyawanModel
            ->where('status', 'Aktif')
            ->countAllResults();

        // 2. Lamaran bulan ini
        // MONTH(tanggal_lamaran) = bulan sekarang di database
        // date('m') = bulan sekarang di PHP
        // kode ini berarti bandingkan bulan/tahun dari database dengan buulan/tahun sekarang di php
        $lamaranBulanIni = $lamaranModel
            ->where('MONTH(tanggal_lamaran)', date('m'))
            ->where('YEAR(tanggal_lamaran)', date('Y'))
            ->countAllResults();

        // 3. Izin yang pending (menunggu approval)
        $izinPending = $izinModel
            ->where('status_persetujuanIzin', 'PENDING')
            ->countAllResults();

        // 4. Lowongan yang aktif
        $lowonganAktif = $lowonganModel
            ->where('status_lowongan', 'dibuka')
            ->where('tanggal_ditutup >=', date('Y-m-d'))
            ->countAllResults();

        // 5. Karyawan yang akan pensiun (3 bulan ke depan)
        $karyawanWillPensiun = $karyawanModel->getKaryawanWillPensiun(59, 3);
        $jumlahWillPensiun = count($karyawanWillPensiun);

        // Data terbaru
        // Lamaran terbaru (5 terakhir)
        $lamaranTerbaru = $lamaranModel->getLamaranWithDetails(null)->limit(5)->findAll();

        // Izin pending terbaru (5 terakhir)
        $builder = $izinModel->getIzinWithKaryawan(null, ['status' => 'PENDING']);
        $izinPendingList = $builder->limit(5)->findAll();

        // Siapkan data untuk dikirim ke view
        $data = [
            'title' => 'Dashboard',
            // Ringkasan
            'totalKaryawan' => $totalKaryawan,
            'lamaranBulanIni' => $lamaranBulanIni,
            'izinPending' => $izinPending,
            'lowonganAktif' => $lowonganAktif,
            'jumlahWillPensiun' => $jumlahWillPensiun,
            'karyawanWillPensiun' => $karyawanWillPensiun,
            // Data terbaru
            'lamaranTerbaru' => $lamaranTerbaru,
            'izinPendingList' => $izinPendingList,
        ];

        return view('dashboard/dashboard_hrd', $data);
    }
}