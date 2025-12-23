<?php

namespace App\Models;

use CodeIgniter\Model;

class IzinModel extends Model
{
    // Nama tabel di database
    protected $table            = 'izin';
    protected $primaryKey       = 'id_izin';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    // Field yang boleh diisi (sesuai dengan tabel database)
    protected $allowedFields    = [
        'id_karyawan',
        'jenis_izin',
        'tanggal_izin',
        'durasi_izin',
        'alasan_izin',
        'bukti_izin',
        'status_persetujuanIzin',
        'tanggal_persetujuanIzin',
        'id_approver',
        'alasan_penolakanIzin',
    ];

    // Aturan validasi untuk form input
    protected $validationRules = [
        'id_karyawan'   => 'required|integer',
        'jenis_izin'    => 'required|in_list[Sakit,Keperluan Pribadi,Keperluan Keluarga,Lainnya]',
        'tanggal_izin'  => 'required|valid_date',
        'durasi_izin'   => 'required|integer|greater_than[0]',
        'alasan_izin'   => 'required|min_length[10]|max_length[500]',
    ];

    // Pesan error validasi (bahasa Indonesia)
    protected $validationMessages = [
        'id_karyawan' => [
            'required' => 'Karyawan harus dipilih',
            'integer'  => 'ID Karyawan tidak valid',
        ],
        'jenis_izin' => [
            'required' => 'Jenis izin harus dipilih',
            'in_list'  => 'Jenis izin tidak valid',
        ],
        'tanggal_izin' => [
            'required'   => 'Tanggal izin harus diisi',
            'valid_date' => 'Format tanggal tidak valid',
        ],
        'durasi_izin' => [
            'required'     => 'Durasi izin harus diisi',
            'integer'      => 'Durasi harus berupa angka',
            'greater_than' => 'Durasi minimal 1 hari',
        ],
        'alasan_izin' => [
            'required'   => 'Alasan izin harus diisi',
            'min_length' => 'Alasan minimal 10 karakter',
            'max_length' => 'Alasan maksimal 500 karakter',
        ],
    ];

    /**
     * Get izin dengan detail karyawan (JOIN)
     * Untuk menampilkan nama karyawan di list
     * 
     * @param int|null $id ID izin spesifik (jika null, return builder untuk pagination)
     * @param array $filters Filter untuk query (start_date, end_date, status)
     * @param string|null $search Search by nama karyawan
     * @return object|array Builder untuk pagination atau array jika ada $id
     */
    public function getIzinWithKaryawan($id = null, $filters = [], $search = null)
    {
        // JOIN ke kandidat melalui karyawan untuk mengambil nama dari kandidat
        $builder = $this->select('
                izin.*,
                kandidat.namadepan,
                kandidat.namabelakang,
                CONCAT(kandidat.namadepan, " ", kandidat.namabelakang) as nama_lengkap,
                approver_kandidat.namadepan as approver_namadepan,
                approver_kandidat.namabelakang as approver_namabelakang,
                CONCAT(approver_kandidat.namadepan, " ", approver_kandidat.namabelakang) as approver_nama_lengkap
            ')
            ->join('karyawan', 'karyawan.id = izin.id_karyawan', 'left')
            ->join('kandidat', 'kandidat.id_kandidat = karyawan.id_kandidat', 'left')
            ->join('karyawan as approver', 'approver.id = izin.id_approver', 'left')
            ->join('kandidat as approver_kandidat', 'approver_kandidat.id_kandidat = approver.id_kandidat', 'left')
            ->orderBy('izin.id_izin', 'DESC');

        // Filter by date range
        if (!empty($filters['start_date'])) {
            $builder->where('izin.tanggal_izin >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $builder->where('izin.tanggal_izin <=', $filters['end_date']);
        }
        if (!empty($filters['bulan'])) {
            $builder->where('izin.tanggal_izin <=', $filters['bulan']);
        }
        // Filter by status
        if (!empty($filters['status'])) {
            $builder->where('izin.status_persetujuanIzin', $filters['status']);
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
            return $builder->where('izin.id_izin', $id)->first();
        }

        // Jika tidak, return builder untuk pagination
        return $builder;
    }

    /**
     * Get izin by karyawan ID (untuk karyawan melihat izin sendiri)
     * 
     * @param int $idKaryawan ID karyawan
     * @param array $filters Filter untuk query (start_date, end_date)
     * @return object Model Builder untuk pagination
     */
    public function getIzinByKaryawan($idKaryawan, $filters = [])
    {
        $builder = $this->select('izin.*')
            ->where('izin.id_karyawan', $idKaryawan);

        // Filter by date range
        if (!empty($filters['start_date'])) {
            $builder->where('izin.tanggal_izin >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $builder->where('izin.tanggal_izin <=', $filters['end_date']);
        }

        return $builder->orderBy('izin.tanggal_izin', 'DESC');
    }

    /**
     * Get data izin untuk laporan CSV
     * 
     * Mengambil data izin dengan filter bulan dan tahun.
     * Menggunakan date range (portable) bukan MONTH()/YEAR().
     * 
     * @param int|null $bulan Bulan (1-12)
     * @param int|null $tahun Tahun (contoh: 2024)
     * @return array Array data izin
     */
    public function getDataForLaporan($bulan = null, $tahun = null)
    {
        // JOIN ke kandidat melalui karyawan untuk mengambil nama dari kandidat
        $builder = $this->select('
                izin.id_karyawan,
                kandidat.namadepan, 
                kandidat.namabelakang,
                izin.jenis_izin, 
                izin.tanggal_izin, 
                izin.durasi_izin, 
                izin.alasan_izin, 
                izin.status_persetujuanIzin
            ')
            ->join('karyawan', 'karyawan.id = izin.id_karyawan', 'left')
            ->join('kandidat', 'kandidat.id_kandidat = karyawan.id_kandidat', 'left')
            ->orderBy('izin.tanggal_izin', 'DESC');

        // Filter menggunakan date range (PORTABLE - bisa dipakai di database apapun!)
        if ($bulan && $tahun) {
            // Hitung tanggal awal bulan
            $startDate = sprintf('%04d-%02d-01', $tahun, $bulan); // Contoh: 2024-07-01

            // Hitung tanggal akhir bulan (hari terakhir)
            $endDate = date('Y-m-t', strtotime($startDate)); // t = hari terakhir bulan

            $builder->where('izin.tanggal_izin >=', $startDate);
            $builder->where('izin.tanggal_izin <=', $endDate);
        }

        return $builder->findAll();
    }
}