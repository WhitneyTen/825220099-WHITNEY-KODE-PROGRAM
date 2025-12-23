<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * =============================================================================
 * MODEL: LamaranModel
 * =============================================================================
 * 
 * Model untuk mengelola data lamaran kandidat dengan smart status tracking
 * untuk monitoring tahap recruitment secara dinamis.
 * =============================================================================
 */
class LamaranModel extends Model
{
    // =============================================================================
    // CONFIGURATION
    // =============================================================================

    /** Nama tabel di database */
    protected $table            = 'lamaran';

    /** Primary key */
    protected $primaryKey       = 'id_lamaran';

    /** Auto increment */
    protected $useAutoIncrement = true;

    /** Tipe return data */
    protected $returnType       = 'array';

    /** Soft delete (false = hard delete) */
    protected $useSoftDeletes   = false;

    /** Proteksi field */
    protected $protectFields    = true;

    /** Field yang boleh diisi */
    protected $allowedFields    = [
        'id_kandidat',
        'id_lowongan',
        'tanggal_lamaran',
        'statusLamaran',
        'tanggal_screening',
        'hasil_screening',
        'tanggal_wawancara',
        'hasil_wawancara',
        'tanggal_mulaiPercobaan',
        'tanggal_selesaiPercobaan',
        'hasilPercobaan',
        'catatanPercobaan'
    ];

    // Validation
    protected $validationRules = [
        'id_kandidat'     => 'required|integer',
        'id_lowongan'     => 'required|integer',
        'tanggal_lamaran' => 'required|valid_date',
    ];

    protected $validationMessages = [
        'id_kandidat' => [
            'required' => 'Kandidat harus dipilih',
        ],
        'id_lowongan' => [
            'required' => 'Lowongan harus dipilih',
        ],
    ];

    // =============================================================================
    // CUSTOM METHODS
    // =============================================================================

    /**
     * Get lamaran dengan detail kandidat dan lowongan (JOIN)
     * 
     * Mengambil data lamaran beserta informasi dari tabel kandidat, lowongan, dan posisi.
     * Mendukung filtering berdasarkan search dan status untuk kebutuhan pagination.
     * 
     * @param int|null $id ID lamaran (optional, jika null return builder untuk pagination)
     * @param array $filters Array filter (status, dll)
     * @param string|null $search Keyword pencarian (nama kandidat)
     * @return object|array Builder untuk pagination atau array jika ada $id
     */
    // Jika $id = null → Ambil semua data (untuk list/index)
    public function getLamaranWithDetails($id = null, $filters = [], $search = null)
    {
        // Query dengan JOIN ke tabel kandidat, lowongan, dan posisi
        $builder = $this->select('
                lamaran.*,
                CONCAT(kandidat.namadepan, " ", kandidat.namabelakang) as nama_kandidat,
                kandidat.email,
                kandidat.telepon,
                lowongan.judul_lowongan,
                lowongan.lokasi_kerja,
                posisi.nama_posisi
            ')
            ->join('kandidat', 'kandidat.id_kandidat = lamaran.id_kandidat')
            ->join('lowongan', 'lowongan.id_lowongan = lamaran.id_lowongan')
            ->join('posisi', 'posisi.id_posisi = lowongan.id_posisi');

        // Filter berdasarkan search (nama kandidat)
        if ($search) {
            $builder->groupStart()
                ->like('kandidat.namadepan', $search)
                ->orLike('kandidat.namabelakang', $search)
                ->groupEnd();
        }

        // Filter berdasarkan status
        if (!empty($filters['status'])) {
            $statusFilter = $filters['status'];
            if ($statusFilter === 'pending') {
                $builder->where('lamaran.tanggal_screening IS NULL');
            } elseif ($statusFilter === 'screening') {
                $builder->where('lamaran.tanggal_screening IS NOT NULL')
                    ->where('lamaran.hasil_screening IS NULL');
            } elseif ($statusFilter === 'interview') {
                $builder->where('lamaran.tanggal_wawancara IS NOT NULL')
                    ->where('lamaran.hasil_wawancara IS NULL');
            } elseif ($statusFilter === 'percobaan') {
                $builder->where('lamaran.tanggal_mulaiPercobaan IS NOT NULL')
                    ->where('lamaran.hasilPercobaan IS NULL');
            } elseif ($statusFilter === 'diterima') {
                $builder->where('lamaran.hasilPercobaan', 'lulus');
            } elseif ($statusFilter === 'ditolak') {
                $builder->where('lamaran.statusLamaran', 'Ditolak');
            }
        }

        // Order by ID descending
        $builder->orderBy('lamaran.id_lamaran', 'DESC');

        // Jika ada $id, ambil data spesifik
        if ($id !== null) {
            return $builder->where('lamaran.id_lamaran', $id)->first();
        }

        // Jika tidak ada $id, return builder untuk pagination
        return $builder;
    }

    /**
     * Get data lamaran untuk laporan CSV
     * 
     * Mengambil data lamaran dengan filter tahun.
     * Menggunakan date range (portable) bukan YEAR().
     * 
     * @param int|null $tahun Tahun (contoh: 2024)
     * @return array Array data lamaran
     */
    public function getDataForLaporan($tahun = null)
    {
        $builder = $this->select('
                kandidat.namadepan, 
                kandidat.namabelakang, 
                kandidat.email, 
                kandidat.telepon,
                posisi.nama_posisi,
                lowongan.judul_lowongan,
                lamaran.tanggal_lamaran,
                lamaran.statusLamaran,
                lamaran.tanggal_screening,
                lamaran.hasil_screening,
                lamaran.tanggal_wawancara,
                lamaran.hasil_wawancara,
                lamaran.tanggal_mulaiPercobaan,
                lamaran.tanggal_selesaiPercobaan,
                lamaran.hasilPercobaan,
                lamaran.catatanPercobaan
            ')
            ->join('kandidat', 'kandidat.id_kandidat = lamaran.id_kandidat', 'left')
            ->join('lowongan', 'lowongan.id_lowongan = lamaran.id_lowongan', 'left')
            ->join('posisi', 'posisi.id_posisi = lowongan.id_posisi', 'left')
            ->orderBy('lamaran.tanggal_lamaran', 'DESC');

        // Filter berdasarkan tahun menggunakan date range (PORTABLE!)
        // Filter : hanya data lamaran di tahun yang dipilih (1 Jan - 31 Des)
        // Dari mana? Parameter $tahun = 2024 dari Controller
        if ($tahun) {
            $startDate = sprintf('%04d-01-01', $tahun); // 1 Januari
            $endDate = sprintf('%04d-12-31', $tahun);   // 31 Desember

            $builder->where('lamaran.tanggal_lamaran >=', $startDate);
            $builder->where('lamaran.tanggal_lamaran <=', $endDate);
        }

        return $builder->findAll();
    }

    /**
     * Get smart status berdasarkan tahap terakhir
     * 
     * @param array $lamaran Data lamaran
     * @return string Status smart (pending, screening, interview, percobaan, dll)
     */
    public function getSmartStatus($lamaran)
    {
        // Cek tahap mana yang aktif dari yang paling akhir
        if (!empty($lamaran['hasilPercobaan'])) {
            return $lamaran['hasilPercobaan'] == 'lulus' ? 'diterima' : 'gagal-percobaan';
        }
        if (!empty($lamaran['tanggal_mulaiPercobaan'])) {
            return 'percobaan';
        }
        if (!empty($lamaran['hasil_wawancara'])) {
            return $lamaran['hasil_wawancara'] == 'lulus' ? 'lulus-interview' : 'gagal-interview';
        }
        if (!empty($lamaran['tanggal_wawancara'])) {
            return 'interview';
        }
        if (!empty($lamaran['hasil_screening'])) {
            return $lamaran['hasil_screening'] == 'lulus' ? 'lulus-screening' : 'gagal-screening';
        }
        if (!empty($lamaran['tanggal_screening'])) {
            return 'screening';
        }
        return 'pending';
    }

    /**
     * Get konfigurasi badge status untuk tampilan
     * 
     * @param string $status Status smart
     * @return array Konfigurasi badge (class, text)
     */
    public function getStatusBadge($status)
    {
        $statusMap = [
            // Tahap Awal
            'pending'              => ['class' => 'bg-secondary', 'text' => 'BELUM DIPROSES'],
            
            // Tahap Screening
            'screening'            => ['class' => 'bg-info', 'text' => 'SCREENING'],
            'lulus-screening'      => ['class' => 'bg-primary', 'text' => 'LULUS SCREENING'],
            'gagal-screening'      => ['class' => 'bg-danger', 'text' => 'GAGAL SCREENING'],
            
            // Tahap Interview
            'interview'            => ['class' => 'bg-warning text-dark', 'text' => 'INTERVIEW'],
            'lulus-interview'      => ['class' => 'bg-primary', 'text' => 'LULUS INTERVIEW'],
            'gagal-interview'      => ['class' => 'bg-danger', 'text' => 'GAGAL INTERVIEW'],
            
            // Tahap Percobaan
            'percobaan'            => ['class' => 'bg-warning text-dark', 'text' => 'MASA PERCOBAAN'],
            'lulus-percobaan'      => ['class' => 'bg-success', 'text' => 'LULUS PERCOBAAN'],
            'gagal-percobaan'      => ['class' => 'bg-danger', 'text' => 'GAGAL PERCOBAAN'],
            
            // Final
            'diterima'             => ['class' => 'bg-success', 'text' => 'DITERIMA'],
            'ditolak'              => ['class' => 'bg-danger', 'text' => 'DITOLAK'],
        ];

        return $statusMap[strtolower($status)] ?? ['class' => 'bg-secondary', 'text' => strtoupper($status)];
    }

    /**
     * Get next action button berdasarkan smart status
     * 
     * @param string $smartStatus Smart status saat ini
     * @return array|null Konfigurasi action button (action, label, icon, class)
     */
    public function getNextAction($smartStatus)
    {
        $actionMap = [
            'pending'         => ['action' => 'screening', 'label' => 'Proses Screening', 'icon' => 'fa-clipboard-check', 'class' => 'btn-info'],
            'lulus-screening' => ['action' => 'wawancara', 'label' => 'Jadwal Wawancara', 'icon' => 'fa-calendar-check', 'class' => 'btn-warning'],
            'lulus-interview' => ['action' => 'percobaan', 'label' => 'Mulai Percobaan', 'icon' => 'fa-user-clock', 'class' => 'btn-primary'],
            'percobaan'       => ['action' => 'finalisasi', 'label' => 'Finalisasi', 'icon' => 'fa-check-circle', 'class' => 'btn-success'],
        ];

        return $actionMap[strtolower($smartStatus)] ?? null;
    }
}

