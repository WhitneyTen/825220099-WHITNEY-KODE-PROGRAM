<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * PosisiModel
 * 
 * Model untuk mengelola data posisi/jabatan dalam perusahaan.
 * 
 * @package    App\Models
 * @category   Models
 */
class PosisiModel extends Model
{
    // =============================================================================
    // CONFIGURATION
    // =============================================================================

    /** Nama table di database */
    protected $table            = 'posisi';

    /** Primary key */
    protected $primaryKey       = 'id_posisi';

    /** Auto increment */
    protected $useAutoIncrement = true;

    /** Tipe return data */
    protected $returnType       = 'array';

    /** Soft delete (false = hard delete) */
    protected $useSoftDeletes   = false;

    /** Proteksi field (security) */
    protected $protectFields    = true;


    // Field yang boleh diisi (security)
    protected $allowedFields = [
        'nama_posisi',
        'level_posisi',
        'gaji_awal',
        'jumlah_karyawan_ideal',
        'deskripsi_posisi',
    ];

    // =============================================================================
    // VALIDATION
    // =============================================================================

    /** Aturan validasi untuk setiap field */
    protected $validationRules = [
        'nama_posisi'            => 'required|min_length[2]|max_length[100]',
        'level_posisi'           => 'required|in_list[Staff,Manager]', // Hanya Staff dan Manager
        'gaji_awal'              => 'required|integer|greater_than_equal_to[0]',
        'jumlah_karyawan_ideal'  => 'required|integer|greater_than_equal_to[0]',
        'deskripsi_posisi'       => 'required|min_length[5]',
    ];

    protected $validationMessages = [
        'level_posisi' => [
            'required' => 'Level posisi harus dipilih.',
            'in_list'  => 'Level posisi hanya boleh Staff atau Manager.',
        ],
        'gaji_awal' => [
            'integer' => 'Gaji Awal harus berupa angka.',
        ],
        'jumlah_karyawan_ideal' => [
            'integer' => 'Jumlah Karyawan Ideal harus berupa angka.',
        ],
    ];

    // =============================================================================
    // CUSTOM METHODS
    // =============================================================================

    /**
     * Get jumlah karyawan di posisi tertentu
     * 
     * Mengambil jumlah karyawan yang saat ini berada di posisi tertentu.
     * Hanya menghitung karyawan dengan status = 'Aktif'.
     * 
     * @param int $idPosisi ID posisi
     * @return int Jumlah karyawan aktif
     */
    public function getKaryawanCount($idPosisi)
    {
        $karyawanModel = new \App\Models\KaryawanModel();
        return $karyawanModel->where('id_posisi', $idPosisi)
            ->where('status', 'Aktif')
            ->countAllResults(false);
    }

    /**
     * Get posisi dengan filter dan search (return builder untuk pagination)
     * 
     * Mengambil data posisi dengan opsi filtering berdasarkan keyword pencarian, level, dan status.
     * Method ini menggunakan subquery untuk menghitung jumlah karyawan dan HAVING clause
     * untuk filter status, sehingga bisa digunakan untuk pagination langsung dengan Query Builder.
     * 
     * @param array $filters Array filter (level, status)
     * @param string|null $search Keyword pencarian (nama posisi)
     * @return object Builder untuk pagination
     */
    public function getPosisiBuilder($filters = [], $search = null)
    {
        // Query builder dengan subquery untuk hitung jumlah karyawan (HANYA YANG STATUS = AKTIF!)
        $builder = $this->select('
                posisi.*,
                (SELECT COUNT(*) FROM karyawan WHERE karyawan.id_posisi = posisi.id_posisi AND karyawan.status = "Aktif") as karyawan_sekarang
            ');

        // Filter by search (nama posisi)
        if ($search) {
            $builder->like('nama_posisi', $search);
        }

        // Filter by level
        if (!empty($filters['level'])) {
            $builder->where('level_posisi', $filters['level']);
        }

        // Filter by status menggunakan HAVING clause
        // Karena filter status perlu membandingkan hasil subquery dengan field table
        if (!empty($filters['status'])) {
            if ($filters['status'] === 'terpenuhi') {
                // HAVING karyawan_sekarang >= jumlah_karyawan_ideal
                // Gunakan raw SQL untuk HAVING karena perlu membandingkan subquery dengan field
                $builder->having('karyawan_sekarang >=', 'jumlah_karyawan_ideal', false);
            } elseif ($filters['status'] === 'tidak-terpenuhi') {
                // HAVING karyawan_sekarang < jumlah_karyawan_ideal
                $builder->having('karyawan_sekarang <', 'jumlah_karyawan_ideal', false);
            }
        }

        // Order by ID descending
        $builder->orderBy('id_posisi', 'DESC');

        return $builder;
    }

    /**
     * Check apakah kombinasi nama_posisi + level_posisi sudah ada (composite unique)
     * 
     * Method untuk validasi composite unique sebelum insert/update.
     * Mengikuti pola yang sama dengan existsForDate() di PresensiModel.
     * 
     * @param string $namaPosisi Nama posisi
     * @param string $levelPosisi Level posisi
     * @param int|null $excludeId ID posisi yang di-exclude (untuk update)
     * @return bool True jika sudah ada (duplicate), False jika belum ada
     */
    public function existsCompositeUnique($namaPosisi, $levelPosisi, $excludeId = null)
    {
        $builder = $this->where('nama_posisi', $namaPosisi)
            ->where('level_posisi', $levelPosisi);

        // Jika update, exclude current record
        // ini dipake untuk cek duplicate saat update, excludeId adalah id posisi yang akan diupdate.
        if ($excludeId !== null) {
            $builder->where('id_posisi !=', $excludeId);
        }

        return $builder->countAllResults(false) > 0;
    }
}
