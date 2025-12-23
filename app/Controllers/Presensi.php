<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PresensiModel;
use App\Models\KaryawanModel;

/**
 * Controller Presensi
 * 
 * Mengelola upload dan manajemen data presensi karyawan dari file CSV.
 * URL: /presensi
 */
class Presensi extends BaseController
{
    protected $presensiModel;
    protected $karyawanModel;

    public function __construct()
    {
        $this->presensiModel = new PresensiModel();
        $this->karyawanModel = new KaryawanModel();
    }

    // =============================================================================
    // INDEX - Halaman daftar presensi
    // =============================================================================

    /**
     * Menampilkan semua data presensi karyawan
     * URL: /presensi
     */
    public function index()
    {
        // Ambil parameter dari URL
        $search = $this->request->getGet('search');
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

        // Ambil data presensi dengan filter dan pagination
        $builder = $this->presensiModel->getPresensiWithKaryawan($filters, $search);
        $presensi = $builder->paginate($perPage, 'default', $page);

        // TAMBAHKAN KODE INI (hitung durasi_kerja untuk setiap data)
        foreach ($presensi as &$a) {
            $a['durasi_kerja'] = $this->calculateDuration($a['jam_masuk'], $a['jam_keluar']);
        }
        unset($a); // Hapus reference

        // Siapkan data untuk dikirim ke view
        $data = [
            'title' => 'Daftar Presensi',
            'presensi' => $presensi,
            'pager' => $this->presensiModel->pager,
            'search' => $search,
            'start_date' => $startDate,
            'end_date' => $endDate
        ];

        return view('presensi/index', $data);
    }

    // =============================================================================
    // CREATE - Halaman form upload CSV
    // =============================================================================

    /**
     * Menampilkan form upload file CSV
     * URL: /presensi/create
     */
    public function create()
    {
        $data = [
            'title' => 'Upload Presensi CSV',
        ];

        return view('presensi/create', $data);
    }

    /**
     * UPLOAD - Proses import data dari CSV
     * URL: /presensi/upload (POST)
     * 
     * Menghandle upload dan import data presensi dari file CSV
     * URL: /presensi/upload (POST)
     */
    public function upload()
    {
        // Validasi file CSV
        $rules = [
            'file_presensi' => [
                'label' => 'File CSV',
                'rules' => 'uploaded[file_presensi]|ext_in[file_presensi,csv]|max_size[file_presensi,10240]',
                'errors' => [
                    'uploaded' => 'File CSV wajib diupload',
                    'ext_in' => 'File harus CSV',
                    'max_size' => 'Ukuran maksimal 10MB',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }

        $file = $this->request->getFile('file_presensi');

        if (!$file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid');
        }

        // Baca file CSV (tanpa try-catch, gunakan validasi sederhana)
        $fileLines = file($file->getTempName());

        if ($fileLines === false) {
            return redirect()->back()->with('error', 'Gagal membaca file CSV');
        }

        // Parse setiap baris CSV (menggunakan loop biasa)
        $csvData = [];
        foreach ($fileLines as $index => $line) {
            // Skip baris pertama (header)
            if ($index == 0) {
                continue;
            }

            // Parse baris CSV menjadi array
            $row = str_getcsv($line);
            $csvData[] = $row;
        }

        // Buat cache data karyawan untuk mapping
        $karyawanCache = [];
        $allKaryawan = $this->karyawanModel->select('id, nomor_karyawan')->findAll();

        foreach ($allKaryawan as $k) {
            if ($k['nomor_karyawan']) {
                $karyawanCache[$k['nomor_karyawan']] = $k['id'];
            }
        }

        // Proses dan import data
        $imported = 0;
        $skipped = 0;

        foreach ($csvData as $row) {
            // Skip baris kosong
            if (!$this->isValidRow($row)) {
                continue;
            }

            // Parse kolom CSV: User ID, Date, Time In, Time Out
            $parsedData = $this->parseRowData($row);

            // Validasi data wajib
            if (!$this->validateRowData($parsedData)) {
                $skipped++;
                continue;
            }

            // Cari ID karyawan berdasarkan nomor karyawan
            if (!isset($karyawanCache[$parsedData['userId']])) {
                $skipped++;
                continue;
            }

            $idKaryawan = $karyawanCache[$parsedData['userId']];

            // Skip jika data sudah ada (duplikat)
            if ($this->isDuplicate($idKaryawan, $parsedData['tanggal'])) {
                $skipped++;
                continue;
            }

            // Simpan data presensi
            if ($this->savePresensiData($idKaryawan, $parsedData)) {
                $imported++;
            } else {
                $skipped++;
            }
        }

        // Tampilkan hasil import
        if ($imported > 0) {
            $message = "Berhasil import {$imported} data presensi";

            if ($skipped > 0) {
                $message .= " ({$skipped} data dilewati karena duplikat atau tidak valid)";
            }

            return redirect()->to(base_url('presensi'))
                ->with('success', $message);
        } else {
            return redirect()->back()
                ->with('error', 'Tidak ada data yang berhasil diimport. Periksa format CSV dan pastikan nomor karyawan sudah sesuai.');
        }
    }

    // =============================================================================
    // MY PRESENSI - Data presensi karyawan yang login
    // =============================================================================

    /**
     * Menampilkan data presensi milik karyawan yang sedang login
     * URL: /presensi/my-presensi
     */
    public function myPresensi()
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

        // Ambil data presensi dengan filter dan pagination
        $builder = $this->presensiModel->getPresensiByKaryawan($karyawan['id'], $filters);
        $presensi = $builder->paginate($perPage, 'default', $page);

        // TAMBAHKAN KODE INI (hitung durasi_kerja untuk setiap data)
        foreach ($presensi as &$a) {
            $a['durasi_kerja'] = $this->calculateDuration($a['jam_masuk'], $a['jam_keluar']);
        }
        unset($a); // Hapus reference

        // Siapkan data untuk dikirim ke view
        $data = [
            'title' => 'Presensi Saya',
            'presensi' => $presensi,
            'pager' => $this->presensiModel->pager,
            'karyawan' => $karyawan,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];

        return view('presensi/my_presensi', $data);
    }

    // =============================================================================
    // HELPER METHODS - Fungsi helper untuk memecahkan nested conditions
    // =============================================================================

    /**
     * Cek apakah baris CSV memiliki data (tidak kosong)
     * 
     * @param array $row Baris CSV
     * @return bool True jika baris memiliki data, false jika kosong
     */
    private function isValidRow($row)
    {
        foreach ($row as $cell) {
            if (trim($cell) != '') {
                return true; // Ada data
            }
        }
        return false; // Baris kosong
    }

    /**
     * Parse baris CSV menjadi array data
     * 
     * @param array $row Baris CSV
     * @return array Array dengan key: userId, tanggal, jamMasuk, jamKeluar
     */
    private function parseRowData($row)
    {
        return [
            'userId'    => trim($row[0] ?? ''),
            'tanggal'   => trim($row[1] ?? ''),
            'jamMasuk'  => trim($row[2] ?? ''),
            'jamKeluar' => trim($row[3] ?? ''),
        ];
    }

    /**
     * Validasi data wajib dari baris CSV
     * 
     * @param array $data Data yang sudah di-parse
     * @return bool True jika valid, false jika tidak valid
     */
    private function validateRowData($data)
    {
        // Validasi data wajib: userId dan tanggal harus ada
        if (empty($data['userId']) || empty($data['tanggal'])) {
            return false;
        }
        return true;
    }

    /**
     * Cek apakah data presensi sudah ada (duplikat)
     * 
     * @param int $idKaryawan ID karyawan
     * @param string $tanggal Tanggal presensi
     * @return bool True jika duplikat, false jika belum ada
     */
    private function isDuplicate($idKaryawan, $tanggal)
    {
        $exists = $this->presensiModel
            ->where('id_karyawan', $idKaryawan)
            ->where('tanggal', $tanggal)
            ->first();

        return $exists !== null;
    }

    /**
     * Simpan data presensi ke database
     * 
     * @param int $idKaryawan ID karyawan
     * @param array $data Data presensi yang sudah di-parse
     * @return bool True jika berhasil disimpan, false jika gagal
     */
    private function savePresensiData($idKaryawan, $data)
    {
        $dataPresensi = [
            'id_karyawan'  => $idKaryawan,
            'tanggal'      => $data['tanggal'],
            'jam_masuk'    => $data['jamMasuk'] ?: null,
            'jam_keluar'   => $data['jamKeluar'] ?: null,
        ];

        return $this->presensiModel->insert($dataPresensi);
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
        // Contoh: 32400 detik = 9 jam = 9.00
        // Contoh: 33000 detik = 9 jam 10 menit = 9.17 (10/60 = 0.17)
        $durasiJam = round($selisihDetik / 3600, 2);

        return $durasiJam;
    }
}
