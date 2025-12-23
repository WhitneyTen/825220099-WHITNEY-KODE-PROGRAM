<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * CatatanKeluarModel
 * 
 * Model untuk mengelola data arsip karyawan yang keluar (offboarding).
 * 
 * @package    App\Models
 * @category   Models
 */
class CatatanKeluarModel extends Model
{
    // =============================================================================
    // CONFIGURATION
    // =============================================================================

    /** Nama table di database */
    protected $table            = 'catatan_keluar';

    /** Primary key */
    protected $primaryKey       = 'id_keluar';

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
        'id_karyawan',
        'tanggal_keluar',
        'status_keluar',
        'alasan_keluar',
        'surat'
    ];
// ini hapus saja
    // /** Use timestamps (created_at, updated_at) */
    // protected $useTimestamps    = true;

    // =============================================================================
    // VALIDATION
    // =============================================================================

    /** Aturan validasi untuk setiap field */
    protected $validationRules = [
        'id_karyawan'    => 'required|integer',
        'status_keluar'  => 'required|in_list[RESIGN,PHK,PENSIUN]',
        'alasan_keluar'  => 'permit_empty|max_length[500]',
        'tanggal_keluar' => 'permit_empty|valid_date',
        'surat'          => 'permit_empty|string'
    ];

    protected $validationMessages = [
        'id_karyawan' => [
            'required' => 'ID karyawan harus diisi.',
            'integer'  => 'ID karyawan harus berupa angka.',
        ],
        'status_keluar' => [
            'required' => 'Status keluar harus diisi.',
            'in_list'  => 'Status keluar harus RESIGN, PHK, atau PENSIUN.',
        ],
        'alasan_keluar' => [
            'max_length' => 'Alasan keluar maksimal 500 karakter.',
        ],
        'tanggal_keluar' => [
            'valid_date' => 'Format tanggal tidak valid.',
        ],
    ];

    // =============================================================================
    // CUSTOM METHODS
    // =============================================================================

    /**
     * Get catatan keluar dengan informasi karyawan (JOIN)
     * 
     * Mengambil data catatan keluar beserta informasi karyawan.
     * Mendukung filtering berdasarkan search dan status untuk kebutuhan pagination.
     * 
     * @param int|null $id ID catatan keluar (opsional, jika null return builder untuk pagination)
     * @param array $filters Array filter (start_date, end_date, status)
     * @param string|null $search Keyword pencarian (nama karyawan)
     * @return object|array Builder untuk pagination atau array jika ada $id
     */
    public function getKeluarWithKaryawan($id = null, $filters = [], $search = null)
    {
        // Query dengan JOIN ke tabel kandidat melalui karyawan untuk mengambil nama dari kandidat
        // Catatan: Mengambil id_karyawan dari catatan_keluar (sudah ada di catatan_keluar.*)
        $builder = $this->select('catatan_keluar.*, kandidat.namadepan, kandidat.namabelakang')
            ->join('karyawan', 'karyawan.id = catatan_keluar.id_karyawan', 'left')
            ->join('kandidat', 'kandidat.id_kandidat = karyawan.id_kandidat', 'left')
            ->orderBy('catatan_keluar.id_keluar', 'DESC');

        // Filter by date range (SAMA PERSIS DENGAN IZIN/CUTI!)
        if (!empty($filters['start_date'])) {
            $builder->where('catatan_keluar.tanggal_keluar >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $builder->where('catatan_keluar.tanggal_keluar <=', $filters['end_date']);
        }

        // Filter by status (SAMA PERSIS DENGAN IZIN/CUTI!)
        if (!empty($filters['status'])) {
            $builder->where('catatan_keluar.status_keluar', $filters['status']);
        }

        // Filter by search (nama dari kandidat)
        if (!empty($search)) {
            $builder->groupStart()
                ->like('kandidat.namadepan', $search)
                ->orLike('kandidat.namabelakang', $search)
                ->groupEnd();
        }

        // Jika ada $id, ambil data spesifik
        if ($id !== null) {
            return $builder->where('catatan_keluar.id_keluar', $id)->first();
        }

        // Jika tidak ada $id, return builder untuk pagination
        return $builder;
    }
}