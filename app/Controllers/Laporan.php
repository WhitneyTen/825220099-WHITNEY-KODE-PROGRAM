<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PresensiModel;
use App\Models\IzinModel;
use App\Models\CutiModel;
use App\Models\KaryawanModel;
use App\Models\LamaranModel;

/**
 * Controller Laporan
 * 
 * Mengelola laporan untuk berbagai modul dalam perusahaan.
 * URL: /laporan
 * 
 * @package    App\Controllers
 * @category   Controllers
 */
class Laporan extends BaseController
{
    // Model properties
    protected $presensiModel;
    protected $izinModel;
    protected $cutiModel;
    protected $karyawanModel;
    protected $lamaranModel;

    // =============================================================================
    // CONSTRUCTOR
    // =============================================================================

    /**
     * Constructor - Inisialisasi model yang diperlukan
     */
    public function __construct()
    {
        $this->presensiModel = new PresensiModel();
        $this->izinModel = new IzinModel();
        $this->cutiModel = new CutiModel();
        $this->karyawanModel = new KaryawanModel();
        $this->lamaranModel = new LamaranModel();
    }

    // =============================================================================
    // INDEX - Halaman Utama Laporan
    // =============================================================================

    /**
     * INDEX - Menampilkan halaman utama laporan
     * URL: /laporan
     * 
     * Menampilkan halaman laporan dengan tab untuk berbagai jenis laporan.
     */
    public function index()
    {
        // Ambil semua karyawan aktif dengan JOIN ke kandidat untuk dropdown/checkbox di tab rekap
        // Menggunakan getKaryawanWithFilter untuk mendapatkan nama dari kandidat
        $builder = $this->karyawanModel->getKaryawanWithFilter(['status' => 'Aktif'], null);
        $karyawan = $builder->orderBy('kandidat.namadepan', 'ASC')->findAll();

        // Siapkan data untuk dikirim ke view
        $data = [
            'title' => 'Laporan',
            'karyawan' => $karyawan, // Kirim ke view untuk tab rekap
        ];

        return view('laporan/index', $data);
    }

    // =============================================================================
    // DOWNLOAD LAPORAN - Fungsi Download Laporan
    // =============================================================================

    /**
     * DOWNLOAD LAPORAN PRESENSI - Download laporan presensi dalam format CSV
     * URL: /laporan/download-presensi (POST)
     * 
     * Menggenerate dan mendownload laporan presensi berdasarkan filter bulan dan tahun.
     * File akan didownload dalam format CSV yang bisa dibuka di Excel.
     */
    public function downloadPresensi()
    {
        // Load helper untuk download CSV
        helper('upload');

        // Validasi input (MUDAH DIPAHAMI PEMULA!)
        $bulan = (int) $this->request->getPost('bulan');
        $tahun = (int) $this->request->getPost('tahun');

        // Cek apakah bulan valid (1-12)
        if ($bulan < 1 || $bulan > 12) {
            return redirect()->back()->with('error', 'Bulan tidak valid.');
        }

        // Cek apakah tahun valid (2020 - tahun sekarang + 1)
        if ($tahun < 2020 || $tahun > date('Y') + 1) {
            return redirect()->back()->with('error', 'Tahun tidak valid.');
        }

        // Ambil data dari Model (SEMUA LOGIC QUERY DI MODEL!)
        $data = $this->presensiModel->getDataForLaporan($bulan, $tahun);

        // Siapkan headers CSV (nama kolom) - GUNAKAN ID_KARYAWAN!
        $headers = [
            'ID Karyawan',
            'Nama Karyawan',
            'Tanggal',
            'Jam Masuk',
            'Jam Keluar',
            'Durasi Kerja (Jam)'
        ];

        // Format data untuk CSV
        $csvData = [];
        foreach ($data as $row) {
            // TAMBAHKAN: Hitung durasi_kerja dari jam_masuk dan jam_keluar
            $durasiKerja = $this->calculateDuration($row['jam_masuk'], $row['jam_keluar']);

            $csvData[] = [
                $row['id_karyawan'],
                $row['namadepan'] . ' ' . $row['namabelakang'],
                date('d-m-Y', strtotime($row['tanggal'])),
                $row['jam_masuk'] ?: '-',
                $row['jam_keluar'] ?: '-',
                // UBAH: dari $row['durasi_kerja'] menjadi hasil perhitungan
                $durasiKerja !== null ? number_format($durasiKerja, 2) : '-',
            ];
        }

        // Generate filename
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
        $filename = 'Laporan_Presensi_' . ($namaBulan[$bulan] ?? $bulan) . '_' . $tahun;

        // Download menggunakan helper (MUDAH DAN AMAN!)
        return downloadCsv($headers, $csvData, $filename);
    }


    /**
     * DOWNLOAD LAPORAN IZIN - Download laporan izin dalam format CSV
     * URL: /laporan/download-izin (POST)
     * 
     * Menggenerate dan mendownload laporan izin berdasarkan filter bulan dan tahun.
     * File akan didownload dalam format CSV yang bisa dibuka di Excel.
     */
    public function downloadIzin()
    {
        // Load helper untuk download CSV
        helper('upload');

        // Validasi input
        $bulan = (int) $this->request->getPost('bulan');
        $tahun = (int) $this->request->getPost('tahun');

        // Cek apakah bulan valid (1-12)
        if ($bulan < 1 || $bulan > 12) {
            return redirect()->back()->with('error', 'Bulan tidak valid.');
        }

        // Cek apakah tahun valid (2020 - tahun sekarang + 1)
        if ($tahun < 2020 || $tahun > date('Y') + 1) {
            return redirect()->back()->with('error', 'Tahun tidak valid.');
        }

        // Ambil data dari Model (SEMUA LOGIC QUERY DI MODEL!)
        $data = $this->izinModel->getDataForLaporan($bulan, $tahun);

        // Siapkan headers CSV (nama kolom) - GUNAKAN ID_KARYAWAN!
        $headers = [
            'ID Karyawan',
            'Nama Karyawan',
            'Jenis Izin',
            'Tanggal Izin',
            'Durasi (Hari)',
            'Alasan',
            'Status'
        ];

        // Format data untuk CSV
        $csvData = [];
        foreach ($data as $row) {
            $csvData[] = [
                $row['id_karyawan'],
                $row['namadepan'] . ' ' . $row['namabelakang'],
                $row['jenis_izin'],
                date('d-m-Y', strtotime($row['tanggal_izin'])),
                $row['durasi_izin'],
                $row['alasan_izin'],
                $row['status_persetujuanIzin'],
            ];
        }

        // Generate filename
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
        $filename = 'Laporan_Izin_' . ($namaBulan[$bulan] ?? $bulan) . '_' . $tahun;

        // Download menggunakan helper (MUDAH DAN AMAN!)
        return downloadCsv($headers, $csvData, $filename);
    }

    /**
     * DOWNLOAD LAPORAN LAMARAN - Download laporan lamaran dalam format CSV
     * URL: /laporan/download-lamaran (POST)
     * 
     * Menggenerate dan mendownload laporan lamaran berdasarkan filter tahun.
     * File akan didownload dalam format CSV yang berisi data kandidat dan seluruh tahapan lamaran.
     */
    public function downloadLamaran()
    {
        // Load helper untuk download CSV
        helper('upload');

        // Validasi input
        $tahun = (int) $this->request->getPost('tahun');

        // Cek apakah tahun valid (2020 - tahun sekarang + 1)
        if ($tahun < 2020 || $tahun > date('Y') + 1) {
            return redirect()->back()->with('error', 'Tahun tidak valid.');
        }

        // Ambil data dari Model (SEMUA LOGIC QUERY DI MODEL!)
        $data = $this->lamaranModel->getDataForLaporan($tahun);

        // Siapkan headers CSV (nama kolom)
        $headers = [
            'Nama Kandidat',
            'Email',
            'Telepon',
            'Posisi',
            'Judul Lowongan',
            'Tanggal Lamaran',
            'Status Lamaran',
            'Tanggal Screening',
            'Hasil Screening',
            'Tanggal Wawancara',
            'Hasil Wawancara',
            'Tanggal Mulai Percobaan',
            'Tanggal Selesai Percobaan',
            'Hasil Percobaan',
            'Catatan Percobaan'
        ];

        // Format data untuk CSV
        $csvData = [];
        foreach ($data as $row) {
            $csvData[] = [
                $row['namadepan'] . ' ' . $row['namabelakang'],
                $row['email'],
                $row['telepon'],
                $row['nama_posisi'],
                $row['judul_lowongan'],
                !empty($row['tanggal_lamaran']) ? date('d-m-Y', strtotime($row['tanggal_lamaran'])) : '-',
                $row['statusLamaran'] ?: 'PENDING',
                !empty($row['tanggal_screening']) ? date('d-m-Y', strtotime($row['tanggal_screening'])) : '-',
                $row['hasil_screening'] ?: '-',
                !empty($row['tanggal_wawancara']) ? date('d-m-Y', strtotime($row['tanggal_wawancara'])) : '-',
                $row['hasil_wawancara'] ?: '-',
                !empty($row['tanggal_mulaiPercobaan']) ? date('d-m-Y', strtotime($row['tanggal_mulaiPercobaan'])) : '-',
                !empty($row['tanggal_selesaiPercobaan']) ? date('d-m-Y', strtotime($row['tanggal_selesaiPercobaan'])) : '-',
                $row['hasilPercobaan'] ?: '-',
                $row['catatanPercobaan'] ?: '-'
            ];
        }

        // Generate filename
        $filename = 'Laporan_Lamaran_' . $tahun;

        // Download menggunakan helper (MUDAH DAN AMAN!)
        return downloadCsv($headers, $csvData, $filename);
    }


    // =============================================================================
    // DOWNLOAD REKAP KARYAWAN - Download rekap presensi karyawan (HRD)
    // =============================================================================

    /**
     * DOWNLOAD REKAP KARYAWAN - Download rekap presensi karyawan dalam format CSV
     * URL: /laporan/download-rekap-karyawan (POST)
     * 
     * Menggenerate dan mendownload rekap presensi berdasarkan filter:
     * - Bulan dan tahun
     * - Karyawan yang dipilih (bisa semua atau tertentu)
     * 
     * Format CSV: ID Karyawan, Nama, Bulan, Tahun, Hadir, Izin, Cuti
     */
    public function downloadRekapKaryawan()
    {
        // Load helper untuk download CSV
        helper('upload');

        // Validasi input
        $bulan = (int) $this->request->getPost('bulan');
        $tahun = (int) $this->request->getPost('tahun');
        $karyawanIds = $this->request->getPost('karyawan_ids'); // Array ID karyawan yang dipilih

        // Cek apakah bulan valid (1-12)
        if ($bulan < 1 || $bulan > 12) {
            return redirect()->back()->with('error', 'Bulan tidak valid.');
        }

        // Cek apakah tahun valid (2020 - tahun sekarang + 1)
        if ($tahun < 2020 || $tahun > date('Y') + 1) {
            return redirect()->back()->with('error', 'Tahun tidak valid.');
        }

        // Jika tidak ada karyawan yang dipilih, ambil semua karyawan aktif dengan JOIN ke kandidat
        if (empty($karyawanIds)) {
            $builder = $this->karyawanModel->getKaryawanWithFilter(['status' => 'Aktif'], null);
            $karyawanList = $builder->findAll();
        } else {
            // Ambil karyawan yang dipilih dengan JOIN ke kandidat
            $builder = $this->karyawanModel->getKaryawanWithFilter(['status' => 'Aktif'], null);
            $karyawanList = $builder->whereIn('karyawan.id', $karyawanIds)->findAll();
        }

        // Siapkan headers CSV
        $headers = [
            'ID Karyawan',
            'Nama Karyawan',
            'Bulan',
            'Tahun',
            'Hadir (Hari)',
            'Izin (Hari)',
            'Cuti (Hari)'
        ];

        // Format data untuk CSV
        $csvData = [];
        foreach ($karyawanList as $k) {
            // Hitung rekapan untuk setiap karyawan
            $rekap = $this->hitungRekapBulanan($k['id'], $bulan, $tahun);

            $csvData[] = [
                $k['id'],
                $k['namadepan'] . ' ' . $k['namabelakang'],
                $bulan,
                $tahun,
                $rekap['hadir'],
                $rekap['izin'],
                $rekap['cuti'],
            ];
        }

        // Generate filename
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $filename = 'Rekap_Karyawan_' . ($namaBulan[$bulan] ?? $bulan) . '_' . $tahun;

        // Download menggunakan helper
        return downloadCsv($headers, $csvData, $filename);
    }

    // =============================================================================
    // HELPER METHODS
    // =============================================================================

    /**
     * Hitung rekapan presensi bulanan
     * 
     * Helper method untuk menghitung hadir, izin, dan cuti
     * dalam periode bulan tertentu.
     * 
     * @param int $idKaryawan ID karyawan
     * @param int $bulan Bulan (1-12)
     * @param int $tahun Tahun (contoh: 2025)
     * @return array Array dengan key: hadir, izin, cuti
     */
    private function hitungRekapBulanan($idKaryawan, $bulan, $tahun)
    {
        // Hitung tanggal awal dan akhir bulan
        $startDate = sprintf('%04d-%02d-01', $tahun, $bulan);
        $endDate = date('Y-m-t', strtotime($startDate));

        // 1. Hitung HADIR (jumlah presensi dalam bulan)
        $hadir = $this->presensiModel
            ->where('id_karyawan', $idKaryawan)
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->countAllResults();

        // 2. Hitung IZIN (hitung hari yang overlap dengan bulan)
        $izinData = $this->izinModel
            ->where('id_karyawan', $idKaryawan)
            ->where('status_persetujuanIzin', 'APPROVED')
            ->findAll();

        $izin = 0;
        foreach ($izinData as $i) {
            $izin += $this->hitungHariOverlap(
                $i['tanggal_izin'],
                (int) $i['durasi_izin'],
                $startDate,
                $endDate
            );
        }

        // 3. Hitung CUTI (hitung hari yang overlap dengan bulan)
        $cutiData = $this->cutiModel
            ->where('id_karyawan', $idKaryawan)
            ->where('status_persetujuanCuti', 'APPROVED')
            ->findAll();

        $cuti = 0;
        foreach ($cutiData as $c) {
            $cuti += $this->hitungHariOverlap(
                $c['tanggal_cuti'],
                (int) $c['durasi_cuti'],
                $startDate,
                $endDate
            );
        }

        return [
            'hadir' => $hadir,
            'izin' => $izin,
            'cuti' => $cuti
        ];
    }

    /**
     * Helper: Hitung hari yang overlap antara periode izin/cuti dengan bulan target
     * 
     * @param string $tanggalMulai Tanggal mulai izin/cuti (Y-m-d)
     * @param int $durasi Durasi dalam hari
     * @param string $startDate Tanggal awal bulan target (Y-m-d)
     * @param string $endDate Tanggal akhir bulan target (Y-m-d)
     * @return int Jumlah hari yang overlap
     */
    private function hitungHariOverlap($tanggalMulai, $durasi, $startDate, $endDate)
    {
        // Hitung tanggal selesai (tanggal mulai + durasi - 1 hari)
        $tanggalSelesai = date('Y-m-d', strtotime($tanggalMulai . ' +' . ($durasi - 1) . ' days'));

        // Cek apakah ada overlap
        if ($tanggalSelesai < $startDate || $tanggalMulai > $endDate) {
            return 0; // Tidak ada overlap
        }

        // Hitung overlap menggunakan DateTime (lebih mudah dibaca)
        $start = new \DateTime(max($tanggalMulai, $startDate));
        $end = new \DateTime(min($tanggalSelesai, $endDate));
        $diff = $start->diff($end);

        return $diff->days + 1; // +1 karena inclusive (hari pertama dan terakhir dihitung)
    }

    /**
     * Hitung durasi kerja dari jam masuk dan jam keluar
     * 
     * @param string $jamMasuk Jam masuk (format: HH:MM:SS atau HH:MM)
     * @param string $jamKeluar Jam keluar (format: HH:MM:SS atau HH:MM)
     * @return float|null Durasi kerja dalam jam (desimal), null jika tidak bisa dihitung
     */
    private function calculateDuration($jamMasuk, $jamKeluar)
    {
        // Jika jam masuk atau jam keluar kosong, return null
        if (empty($jamMasuk) || empty($jamKeluar)) {
            return null;
        }

        // Parse jam masuk dan jam keluar ke timestamp
        $timeMasuk = strtotime($jamMasuk);
        $timeKeluar = strtotime($jamKeluar);

        // Jika parsing gagal, return null
        if ($timeMasuk === false || $timeKeluar === false) {
            return null;
        }

        // Hitung selisih dalam detik
        $selisihDetik = $timeKeluar - $timeMasuk;

        // Jika jam keluar lebih kecil dari jam masuk (misal shift malam), tambahkan 24 jam
        if ($selisihDetik < 0) {
            $selisihDetik += 24 * 3600; // Tambah 24 jam dalam detik
        }

        // Konversi detik ke jam (desimal)
        $durasiJam = round($selisihDetik / 3600, 2);

        return $durasiJam;
    }
}
