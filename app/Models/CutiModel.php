<?php

namespace App\Models;

use CodeIgniter\Model;

class CutiModel extends Model
{
    protected $table            = 'cuti';
    protected $primaryKey       = 'id_cuti';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields    = [
        'id_karyawan',
        'jenis_cuti',
        'tanggal_cuti',
        'durasi_cuti',
        'alasan_cuti',
        'status_persetujuanCuti',
        'tanggal_persetujuanCuti',
        'id_approver',
        'alasan_penolakanCuti',
    ];

    protected $validationRules = [
        'id_karyawan'  => 'required|integer',
        'jenis_cuti'   => 'required|in_list[Cuti Tahunan,Cuti Sakit,Cuti Melahirkan, Cuti Alasan Penting, Lainnya]',
        'tanggal_cuti' => 'required|valid_date',
        'durasi_cuti'  => 'required|integer|greater_than[0]',
        'alasan_cuti'  => 'required|min_length[10]|max_length[500]',
    ];

    protected $validationMessages = [
        'id_karyawan' => [
            'required' => 'Karyawan harus dipilih',
            'integer'  => 'ID Karyawan tidak valid',
        ],
        'jenis_cuti' => [
            'required' => 'Jenis cuti harus dipilih',
            'in_list'  => 'Jenis cuti tidak valid',
        ],
        'tanggal_cuti' => [
            'required'   => 'Tanggal cuti harus diisi',
            'valid_date' => 'Format tanggal tidak valid',
        ],
        'durasi_cuti' => [
            'required'     => 'Durasi cuti harus diisi',
            'integer'      => 'Durasi harus berupa angka',
            'greater_than' => 'Durasi minimal 1 hari',
        ],
        'alasan_cuti' => [
            'required'   => 'Alasan cuti harus diisi',
            'min_length' => 'Alasan minimal 10 karakter',
            'max_length' => 'Alasan maksimal 500 karakter',
        ],
    ];

    /**
     * Get cuti dengan detail karyawan (JOIN)
     * Untuk menampilkan nama karyawan di list
     * 
     * @param int|null $id ID cuti spesifik (jika null, return builder untuk pagination)
     * @param array $filters Filter untuk query (start_date, end_date, status)
     * @param string|null $search Search by nama karyawan
     * @return object|array Builder untuk pagination atau array jika ada $id
     */
    public function getCutiWithKaryawan($id = null, $filters = [], $search = null)
    {
        // JOIN ke kandidat melalui karyawan untuk mengambil nama dari kandidat
        $builder = $this->select('
                cuti.*,
                karyawan.nomor_karyawan,
                kandidat.namadepan,
                kandidat.namabelakang,
                CONCAT(kandidat.namadepan, " ", kandidat.namabelakang) as nama_lengkap,
                approver_kandidat.namadepan as approver_namadepan,
                approver_kandidat.namabelakang as approver_namabelakang,
                CONCAT(approver_kandidat.namadepan, " ", approver_kandidat.namabelakang) as approver_nama_lengkap
            ')
            ->join('karyawan', 'karyawan.id = cuti.id_karyawan', 'left')
            ->join('kandidat', 'kandidat.id_kandidat = karyawan.id_kandidat', 'left')
            ->join('karyawan as approver', 'approver.id = cuti.id_approver', 'left')
            ->join('kandidat as approver_kandidat', 'approver_kandidat.id_kandidat = approver.id_kandidat', 'left')
            ->orderBy('cuti.id_cuti', 'DESC');

        // Filter by date range
        if (!empty($filters['start_date'])) {
            $builder->where('cuti.tanggal_cuti >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $builder->where('cuti.tanggal_cuti <=', $filters['end_date']);
        }
        // Filter by status
        if (!empty($filters['status'])) {
            $builder->where('cuti.status_persetujuanCuti', $filters['status']);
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
            return $builder->where('cuti.id_cuti', $id)->first();
        }

        // Jika tidak, return builder untuk pagination
        return $builder;
    }

    /**
     * Get cuti by karyawan ID (untuk karyawan melihat cuti sendiri)
     * 
     * @param int $idKaryawan ID karyawan
     * @param array $filters Filter untuk query (start_date, end_date)
     * @return object Model Builder untuk pagination
     */
    public function getCutiByKaryawan($idKaryawan, $filters = [])
    {
        $builder = $this->select('cuti.*')
            ->where('cuti.id_karyawan', $idKaryawan);

        // Filter by date range
        if (!empty($filters['start_date'])) {
            $builder->where('cuti.tanggal_cuti >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $builder->where('cuti.tanggal_cuti <=', $filters['end_date']);
        }

        return $builder->orderBy('cuti.tanggal_cuti', 'DESC');
    }
}