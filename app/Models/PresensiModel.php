<?php

namespace App\Models;

use CodeIgniter\Model;

class PresensiModel extends Model
{
    protected $table            = 'presensi';
    protected $primaryKey       = 'id_presensi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_karyawan',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        
    ];

    // Validation rules
    protected $validationRules = [
        'id_karyawan' => 'required|integer',
        'tanggal'     => 'required|valid_date',
        'jam_masuk'   => 'permit_empty', // Boleh kosong (handled by controller)
        'jam_keluar'  => 'permit_empty', // Boleh kosong (handled by controller)
    ];

    protected $validationMessages = [
        'id_karyawan' => [
            'required' => 'ID Karyawan harus diisi',
            'integer'  => 'ID Karyawan harus berupa angka',
        ],
        'tanggal' => [
            'required'   => 'Tanggal harus diisi',
            'valid_date' => 'Format tanggal tidak valid',
        ],
    ];

    /**
     * Get presensi with karyawan info (JOIN)
     * 
     * @param array $filters Filter untuk query
     * @param string|null $search Search by nama karyawan
     * @return object Model Builder untuk pagination
     */
    public function getPresensiWithKaryawan($filters = [], $search = null)
    {
        // Gunakan Model Builder (bukan Query Builder) agar bisa paginate
        // JOIN ke kandidat melalui karyawan untuk mengambil nama dari kandidat
        $builder = $this->select('
                presensi.*, 
                karyawan.nomor_karyawan, 
                kandidat.namadepan, 
                kandidat.namabelakang
            ')
            ->join('karyawan', 'karyawan.id = presensi.id_karyawan', 'left')
            ->join('kandidat', 'kandidat.id_kandidat = karyawan.id_kandidat', 'left');

        // Filter by date range
        if (!empty($filters['start_date'])) {
            $builder->where('presensi.tanggal >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $builder->where('presensi.tanggal <=', $filters['end_date']);
        }

        // Filter by employee
        if (!empty($filters['id_karyawan'])) {
            $builder->where('presensi.id_karyawan', $filters['id_karyawan']);
        }

        // Filter by search (nama dari kandidat)
        if (!empty($search)) {
            $builder->groupStart()
                ->like('kandidat.namadepan', $search)
                ->orLike('kandidat.namabelakang', $search)
                ->groupEnd();
        }

        return $builder->orderBy('presensi.tanggal', 'DESC');
    }

    /**
     * Get presensi by karyawan ID (untuk karyawan melihat presensi sendiri)
     * 
     * @param int $idKaryawan ID karyawan
     * @param array $filters Filter untuk query (start_date, end_date)
     * @return object Model Builder untuk pagination
     */
    public function getPresensiByKaryawan($idKaryawan, $filters = [])
    {
        $builder = $this->select('presensi.*')
            ->where('presensi.id_karyawan', $idKaryawan);

        // Filter by date range
        if (!empty($filters['start_date'])) {
            $builder->where('presensi.tanggal >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $builder->where('presensi.tanggal <=', $filters['end_date']);
        }

        return $builder->orderBy('presensi.tanggal', 'DESC');
    }

    /**
     * Bulk insert presensi (untuk CSV upload)
     */
    public function bulkInsert(array $data)
    {
        return $this->insertBatch($data); //insertBatch adalah function untuk insert data secara batch bawaan dari codeigniter
    }

    /**
     * Check if presensi exists for specific karyawan & date
     */
    public function existsForDate($idKaryawan, $tanggal) //function untuk cek apakah presensi sudah ada untuk karyawan dan tanggal tertentu
    {
        return $this->where([
            'id_karyawan' => $idKaryawan,
            'tanggal'     => $tanggal,
        ])->countAllResults() > 0;
    }

    /**
     * Get data presensi untuk laporan CSV
     * 
     * Mengambil data presensi dengan filter bulan dan tahun.
     * Menggunakan date range (portable) bukan MONTH()/YEAR().
     * 
     * @param int|null $bulan Bulan (1-12)
     * @param int|null $tahun Tahun (contoh: 2024)
     * @return array Array data presensi
     */
    public function getDataForLaporan($bulan = null, $tahun = null)
    {
        $builder = $this->select('
                presensi.id_karyawan,
                kandidat.namadepan, 
                kandidat.namabelakang, 
                presensi.tanggal, 
                presensi.jam_masuk, 
                presensi.jam_keluar, 
            ')
            ->join('karyawan', 'karyawan.id = presensi.id_karyawan', 'left')
            ->join('kandidat', 'kandidat.id_kandidat = karyawan.id_kandidat', 'left')
            ->orderBy('presensi.id_presensi', 'ASC')
            ->orderBy('presensi.tanggal', 'ASC');

        // Filter menggunakan date range (PORTABLE - bisa dipakai di database apapun!)
        if ($bulan && $tahun) {
            // Hitung tanggal awal bulan
            $startDate = sprintf('%04d-%02d-01', $tahun, $bulan); // Contoh: 2024-07-01

            // Hitung tanggal akhir bulan (hari terakhir)
            $endDate = date('Y-m-t', strtotime($startDate)); // t = hari terakhir bulan

            $builder->where('presensi.tanggal >=', $startDate);
            $builder->where('presensi.tanggal <=', $endDate);
        }

        return $builder->findAll();
    }
}