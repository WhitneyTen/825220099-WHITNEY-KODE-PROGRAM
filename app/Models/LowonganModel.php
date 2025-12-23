<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * LowonganModel
 * 
 * Model untuk mengelola data lowongan pekerjaan dalam perusahaan.
 * 
 * @package    App\Models
 * @category   Models
 */
class LowonganModel extends Model
{
    // =============================================================================
    // CONFIGURATION
    // =============================================================================

    /** Nama table di database */
    protected $table            = 'lowongan';

    /** Primary key */
    protected $primaryKey       = 'id_lowongan';

    /** Auto increment */
    protected $useAutoIncrement = true;

    /** Tipe return data */
    protected $returnType       = 'array';

    /** Soft delete (tidak digunakan) */
    protected $useSoftDeletes   = false;

    /** Proteksi field (security) */
    protected $protectFields    = true;

    /** Field yang boleh diisi (security) */
    protected $allowedFields    = [
        'id_posisi',
        'judul_lowongan',
        'lokasi_kerja',
        'kualifikasi',
        'tanggal_dibuka',
        'tanggal_ditutup',
        'status_lowongan',
    ];

    // =============================================================================
    // VALIDATION
    // =============================================================================

    /** Aturan validasi untuk setiap field */
    protected $validationRules = [
        'id_posisi'        => 'required|integer|is_not_unique[posisi.id_posisi]',
        'judul_lowongan'   => 'required|min_length[5]|max_length[200]',
        'lokasi_kerja'     => 'required|min_length[3]|max_length[200]',
        'kualifikasi'      => 'required|min_length[10]',
        'tanggal_dibuka'   => 'required|valid_date',
        'tanggal_ditutup'  => 'required|valid_date',
        'status_lowongan'  => 'required|in_list[dibuka,ditutup]',
    ];

    protected $validationMessages = [
        'id_posisi' => [
            'required'       => 'Posisi harus dipilih.',
            'is_not_unique'  => 'Posisi yang dipilih tidak valid.',
        ],
        'judul_lowongan' => [
            'required'    => 'Judul lowongan harus diisi.',
            'min_length'  => 'Judul lowongan minimal 5 karakter.',
        ],
        'tanggal_ditutup' => [
            'valid_date' => 'Format tanggal tidak valid.',
        ],
    ];

    // =============================================================================
    // CUSTOM METHODS
    // =============================================================================

    /**
     * Get lowongan dengan informasi posisi yang terhubung
     * 
     * Mengambil data lowongan beserta informasi posisi yang terkait,
     * dilakukan dengan join ke tabel posisi menggunakan Model Builder.
     * 
     * @param int|null $id ID lowongan (null untuk mendapatkan semua)
     * @return array|array|null Data lowongan dengan posisi
     */
    public function getLowonganWithPosisi($id = null)
    {
        // Query dengan JOIN ke tabel posisi menggunakan Model Builder
        $builder = $this->select('lowongan.*, posisi.nama_posisi, posisi.level_posisi')
            ->join('posisi', 'posisi.id_posisi = lowongan.id_posisi', 'left');

        // Kalau ada ID, ambil 1 data saja
        if ($id !== null) {
            return $builder->where('lowongan.id_lowongan', $id)->first();
        }

        // Kalau tidak ada ID, return builder untuk pagination atau ambil semua
        return $builder->findAll();
    }

    /**
     * Get lowongan dengan filter dan search
     * 
     * Mengambil data lowongan dengan opsi filtering berdasarkan keyword pencarian
     * dan status. Method ini mengembalikan builder yang dapat digunakan untuk pagination.
     * 
     * @param array $filters Array filter (status, dll)
     * @param string|null $search Keyword pencarian (judul lowongan)
     * @return object Builder untuk pagination
     */
    public function getLowonganWithFilter($filters = [], $search = null)
    {
        // Query dengan JOIN ke tabel posisi menggunakan Model Builder
        $builder = $this->select('lowongan.*, posisi.nama_posisi, posisi.level_posisi')
            ->join('posisi', 'posisi.id_posisi = lowongan.id_posisi', 'left');

        // Filter by search (judul lowongan)
        if ($search) {
            $builder->like('judul_lowongan', $search);
        }

        // Filter by status
        if (!empty($filters['status'])) {
            $builder->where('lowongan.status_lowongan', $filters['status']);
        }

        // Order by ID descending
        $builder->orderBy('lowongan.id_lowongan', 'DESC');

        return $builder;
    }

    /**
     * Get lowongan yang sudah diposting untuk publik
     * 
     * Mengambil lowongan dengan status dibuka untuk ditampilkan di halaman publik.
     * 
     * @return object Builder untuk query lebih lanjut
     */
    public function getLowonganPosted()
    {
        // Query dengan JOIN ke tabel posisi, hanya ambil field yang diperlukan
        $builder = $this->select('
                lowongan.id_lowongan,
                lowongan.judul_lowongan,
                lowongan.lokasi_kerja,
                lowongan.kualifikasi,
                lowongan.tanggal_ditutup,
                posisi.nama_posisi,
                posisi.level_posisi,
                posisi.gaji_awal
            ')
            ->join('posisi', 'posisi.id_posisi = lowongan.id_posisi', 'left')
            ->where('lowongan.status_lowongan', 'dibuka')
            ->where('lowongan.tanggal_ditutup >=', date('Y-m-d')) //hanya yang belum expired
            ->orderBy('lowongan.tanggal_dibuka', 'DESC');

        return $builder;
    }

    /**
     * Get lowongan yang masih dibuka
     * 
     * Mengambil lowongan dengan status dibuka dan tanggal ditutup
     * masih belum lewat dari hari ini.
     * 
     * @return array Array lowongan yang dibuka
     */
    public function getLowonganDibuka()
    {
        return $this->where('status_lowongan', 'dibuka')
                    ->where('tanggal_ditutup >=', date('Y-m-d'))
                    ->findAll();
    }

    /**
     * Auto-close lowongan yang sudah lewat tanggal ditutup
     * 
     * Mengubah status lowongan menjadi "ditutup" secara otomatis
     * jika tanggal_ditutup sudah lewat dari hari ini.
     * 
     * @return int Jumlah lowongan yang ditutup
     */
    public function autoCloseExpiredLowongan()
    {
        return $this->where('status_lowongan', 'dibuka')
            ->where('tanggal_ditutup <', date('Y-m-d'))
            ->set('status_lowongan', 'ditutup')
            ->update();
    }
}

