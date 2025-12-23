<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * KaryawanModel
 * 
 * Model untuk mengelola data karyawan perusahaan.
 * 
 * @package    App\Models
 * @category   Models
 */
class KaryawanModel extends Model
{
    // =============================================================================
    // CONFIGURATION
    // =============================================================================

    /** Nama table di database */
    protected $table            = 'karyawan';

    /** Primary key */
    protected $primaryKey       = 'id';

    /** Auto increment */
    protected $useAutoIncrement = true;

    /** Tipe return data */
    protected $returnType       = 'array';

    /** Soft delete */
    protected $useSoftDeletes   = false;

    /** Proteksi field */
    protected $protectFields    = true;

    /** Field yang boleh diisi (security) */
    protected $allowedFields    = [
        'id_kandidat',
        'id_posisi',
        'NIK',
        // HAPUS: 'namadepan', 'namabelakang', 'telepon', 'domisili', 'tanggal_lahir', 'jenis_kelamin', 'pendidikan_terakhir' (tidak disimpan ke karyawan, hanya dari kandidat)
        'nomor_karyawan',
        'alamat',
        'agama',
        'status_pernikahan',
        'tanggal_masuk',
        'status',
        'nomor_rekening',
        'dokumen_KTP',
        'dokumen_KK',
        'dokumen_NPWP',
        'dokumen_ijazah',
        'dokumen_kontrak',
        'username',
        'active',
        'created_at',
        'updated_at',
    ];

    // =============================================================================
    // VALIDATION
  //  'username' => 'required|valid_email|regex_match[/^(?=.*[A-Z])(?=.*\d).+$/]|is_unique[karyawan.username,id,{id}]',
    // =============================================================================

    /** Aturan validasi untuk setiap field */
    protected $validationRules = [
        'id' => 'permit_empty|integer',
        'id_kandidat' => 'if_exist|permit_empty|integer', // Opsional - karyawan bisa dibuat tanpa kandidat
        'NIK'         => 'required|is_unique[karyawan.NIK,id,{id}]|min_length[16]|max_length[50]',
        // HAPUS validasi untuk: 'namadepan', 'namabelakang', 'telepon', 'domisili', 'tanggal_lahir', 'jenis_kelamin', 'pendidikan_terakhir' (tidak disimpan ke karyawan)
        'username'    => 'required|valid_email|is_unique[karyawan.username,id,{id}]',
        'id_posisi'   => 'required|integer',
        'tanggal_masuk' => 'required|valid_date',
        'alamat'      => 'required|min_length[10]',
        'agama'       => 'required|min_length[3]',
        'status_pernikahan' => 'required|in_list[Belum Menikah,Menikah,Cerai]',
    ];

    protected $validationMessages = [
        'NIK' => [
            'required'   => 'NIK harus diisi',
            'is_unique'  => 'NIK sudah terdaftar',
            'min_length' => 'NIK minimal 16 karakter',
        ],
        // HAPUS validationMessages untuk: 'namadepan', 'namabelakang', 'telepon', 'domisili', 'tanggal_lahir', 'jenis_kelamin' (tidak disimpan ke karyawan)
        'username' => [
            'required'    => 'Email harus diisi',
            'valid_email' => 'Format email tidak valid',
            'is_unique'   => 'Email sudah terdaftar di sistem. Silakan gunakan email lain.',
        ],
        'id_posisi' => [
            'required' => 'Posisi harus dipilih',
        ],
        'tanggal_masuk' => [
            'required' => 'Tanggal masuk harus diisi',
        ],
    ];

    // =============================================================================
    // CUSTOM METHODS
    // =============================================================================

    /**
     * Get karyawan dengan data kandidat dan posisi (JOIN)
     * 
     * Mengambil data karyawan beserta informasi dari tabel kandidat dan posisi.
     * Berguna untuk menampilkan informasi lengkap di halaman detail.
     * 
     * @param int|null $id ID karyawan (opsional, jika null ambil semua)
     * @return array|null Data karyawan atau null jika tidak ditemukan
     */
    public function getKaryawanWithDetails($id = null)
    {
        $builder = $this->select('
                karyawan.*,
                kandidat.namadepan,
                kandidat.namabelakang,
                kandidat.telepon,
                kandidat.domisili,
                kandidat.tanggal_lahir,
                kandidat.jenis_kelamin,
                kandidat.pendidikan_terakhir,
                CONCAT(kandidat.namadepan, " ", kandidat.namabelakang) as nama_kandidat,
                posisi.nama_posisi,
                posisi.id_posisi as posisi_id
            ')
            ->join('kandidat', 'kandidat.id_kandidat = karyawan.id_kandidat', 'left')
            ->join('posisi', 'posisi.id_posisi = karyawan.id_posisi', 'left')
            ->orderBy('karyawan.id', 'DESC');

        if ($id !== null) {
            return $builder->where('karyawan.id', $id)->first();
        }

        return $builder->findAll();
    }


    /**
     * Get karyawan yang akan pensiun dalam 3 bulan ke depan
     * 
     * Mengambil daftar karyawan aktif yang akan mencapai usia pensiun (59 tahun)
     * dalam 90 hari (3 bulan) ke depan. Berguna untuk notifikasi dashboard.
     * 
     * @param int $umurPensiun Umur pensiun (default: 59)
     * @param int $bulanPerhatian Periode notifikasi dalam bulan (default: 3)
     * @return array Daftar karyawan yang akan pensiun
     */
    public function getKaryawanWillPensiun($umurPensiun = 59, $bulanPerhatian = 3)
    {
        // Ambil semua karyawan aktif
        $karyawan = $this->where('status', 'Aktif')
            ->where('tanggal_lahir IS NOT NULL')
            ->findAll();

        // Hitung hari tersisa sampai pensiun untuk setiap karyawan
        $result = [];
        $hariMaks = $bulanPerhatian * 30; // 3 bulan = 90 hari

        foreach ($karyawan as $k) {
            // Hitung tanggal pensiun (tanggal_lahir + umur pensiun tahun)
            $tanggalLahir = new \DateTime($k['tanggal_lahir']);
            $tanggalPensiun = clone $tanggalLahir;
            $tanggalPensiun->modify("+{$umurPensiun} years"); //years nunjukin kalau yang ditambahkan itu tahun

            // Hitung selisih hari dari hari ini sampai pensiun
            $hariIni = new \DateTime();
            $selisih = $hariIni->diff($tanggalPensiun);
            $hariTersisa = $selisih->days;

            // Jika tanggal pensiun sudah lewat, hari_tersisa akan negatif
            // Kita hanya ambil yang masih akan pensiun (hari_tersisa >= 0)
            // dan dalam periode perhatian (hari_tersisa <= 90)
            if ($tanggalPensiun >= $hariIni && $hariTersisa <= $hariMaks) {
                $k['hari_tersisa'] = $hariTersisa;
                $result[] = $k;
            }
        }

        // Urutkan berdasarkan hari tersisa (yang paling dekat pensiun di atas)
        usort($result, function ($a, $b) {
            return $a['hari_tersisa'] <=> $b['hari_tersisa'];
        });

        return $result;
    }

    /**
     * Get karyawan dengan filter dan search
     * 
     * Mengambil data karyawan dengan opsi filtering berdasarkan keyword pencarian
     * dan status. Method ini menggunakan JOIN ke tabel posisi untuk mendapatkan
     * informasi posisi karyawan.
     * 
     * @param array $filters Array filter (status, dll)
     * @param string|null $search Keyword pencarian (NIK, nama, email login)
     * @return object Builder untuk pagination
     */
    public function getKaryawanWithFilter($filters = [], $search = null)
    {
        // Query dengan JOIN ke tabel kandidat dan posisi
        $builder = $this->select('
                karyawan.*, 
                kandidat.namadepan,
                kandidat.namabelakang,
                posisi.nama_posisi
            ')
            ->join('kandidat', 'kandidat.id_kandidat = karyawan.id_kandidat', 'left')
            ->join('posisi', 'posisi.id_posisi = karyawan.id_posisi', 'left');

        // Filter by search (NIK, nama dari kandidat, email)
        if ($search) {
            $builder->groupStart()
                ->like('karyawan.NIK', $search)
                ->orLike('kandidat.namadepan', $search)
                ->orLike('kandidat.namabelakang', $search)
                ->orLike('karyawan.username', $search)
                ->groupEnd();
        }

        // Filter by status
        if (!empty($filters['status'])) {
            $builder->where('karyawan.status', $filters['status']);
        }

        // Order by ID descending
        $builder->orderBy('karyawan.id', 'DESC');

        return $builder;
    }
}

