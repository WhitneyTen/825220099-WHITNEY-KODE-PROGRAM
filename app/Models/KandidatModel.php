<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model: KandidatModel
 * 
 * Model untuk mengelola data kandidat yang melamar di perusahaan.
 * 
 * Table: kandidat
 * Primary Key: id_kandidat
 */
class KandidatModel extends Model
{
    // =============================================================================
    // CONFIGURATION
    // =============================================================================

    /** Nama table di database */
    protected $table            = 'kandidat';

    /** Primary key */
    protected $primaryKey       = 'id_kandidat';

    /** Auto increment */
    protected $useAutoIncrement = true;

    /** Tipe return (array atau object) */
    protected $returnType       = 'array';

    /** Soft delete (set true kalau pakai deleted_at) */
    protected $useSoftDeletes   = false;

    /** Proteksi field (set true untuk security) */
    protected $protectFields    = true;

    /** Field apa saja yang boleh diisi */
    protected $allowedFields    = [
        'namadepan',
        'namabelakang',
        'jenis_kelamin',
        'tanggal_lahir',
        'domisili',
        'email',
        'telepon',
        'sumber_rekrutmen',
        'dokumen_cv',
        'pendidikan_terakhir',
        'keahlian',
        'pengalaman_kerja',
    ];

    // =============================================================================
    // VALIDATION
    // =============================================================================

    /** Aturan validasi */
    protected $validationRules = [
        'namadepan'           => 'required|min_length[2]|max_length[100]',
        'namabelakang'        => 'required|min_length[2]|max_length[100]',
        'jenis_kelamin'       => 'required|in_list[Laki-laki,Perempuan]',
        'tanggal_lahir'       => 'required|valid_date',
        'domisili'            => 'required|max_length[255]',
        'email'               => 'required|valid_email|max_length[100]',
        'telepon'             => 'required|min_length[10]|max_length[20]',
        'sumber_rekrutmen'    => 'required|max_length[100]',
        'pendidikan_terakhir' => 'required|max_length[100]',
        'keahlian'            => 'required|max_length[255]',
        'pengalaman_kerja'    => 'required|max_length[255]',
    ];

    /** Pesan error kustom */
    protected $validationMessages = [
        'namadepan' => [
            'required'    => 'Nama depan harus diisi.',
            'min_length'  => 'Nama depan minimal 2 karakter.',
        ],
        'namabelakang' => [
            'required'    => 'Nama belakang harus diisi.',
            'min_length'  => 'Nama belakang minimal 2 karakter.',
        ],
        'jenis_kelamin' => [
            'required'  => 'Jenis kelamin harus dipilih.',
            'in_list'   => 'Pilihan jenis kelamin tidak valid.',
        ],
        'tanggal_lahir' => [
            'required'    => 'Tanggal lahir harus diisi.',
            'valid_date'  => 'Format tanggal tidak valid.',
        ],
        'domisili' => [
            'required'    => 'Domisili harus diisi.',
        ],
        'email' => [
            'required'     => 'Email harus diisi.',
            'valid_email'  => 'Format email tidak valid.',
        ],
        'telepon' => [
            'required'    => 'Nomor telepon harus diisi.',
            'min_length'  => 'Nomor telepon minimal 10 digit.',
        ],
        'sumber_rekrutmen' => [
            'required' => 'Sumber rekrutmen harus dipilih.',
        ],
        'pendidikan_terakhir' => [
            'required' => 'Pendidikan terakhir harus diisi.',
        ],
        'keahlian' => [
            'required' => 'Keahlian harus diisi.',
        ],
        'pengalaman_kerja' => [
            'required' => 'Pengalaman kerja harus diisi.',
        ],
    ];

    // =============================================================================
    // CUSTOM METHODS
    // =============================================================================

    /**
     * Get kandidat dengan filter dan search
     *         // Query dengan JOIN ke tabel posisi
     *  $builder = $this->select('kandidat.*, lamaran.statusLamaran')
     * ->join('lamaran', 'lamaran.id_kandidat = kandidat.id_kandidat', 'left');
     * Mengambil data kandidat dengan opsi filtering berdasarkan keyword pencarian.
     * Method ini mengembalikan builder yang dapat digunakan untuk pagination.
     * 
     * @param array $filters Array filter (kosong untuk kandidat, untuk konsistensi)
     * @param string|null $search Keyword pencarian (nama kandidat)
     * @return object Builder untuk pagination
     */
    public function getKandidatWithFilter($filters = [], $search = null)
    {
        $builder = $this->orderBy('id_kandidat', 'DESC');

        // Filter by search (nama kandidat)
        if ($search) {
            $builder->groupStart()
                ->like('namadepan', $search)
                ->orLike('namabelakang', $search)
                ->groupEnd();
        }

        return $builder;
    }

    /**
     * Get kandidat yang belum jadi karyawan
     * 
     * Mengambil daftar kandidat yang belum pernah dijadikan karyawan.
     * Berguna untuk dropdown di form create karyawan.
     * 
     * @return array Array kandidat yang belum jadi karyawan
     */
    public function getKandidatBelumJadiKaryawan()
    {
        // Query dengan LEFT JOIN ke tabel karyawan, filter yang belum ada di tabel karyawan
        $builder = $this->select('kandidat.id_kandidat, kandidat.namadepan, kandidat.namabelakang')
            ->join('karyawan', 'karyawan.id_kandidat = kandidat.id_kandidat', 'left')
            ->where('karyawan.id_kandidat IS NULL') // Filter: belum ada di tabel karyawan
            ->orderBy('kandidat.namadepan', 'ASC');

        return $builder->findAll();
    }
}

