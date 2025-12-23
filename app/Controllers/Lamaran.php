<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LamaranModel;

/**
 * =============================================================================
 * CONTROLLER: Lamaran (Application Management)
 * =============================================================================
 * URL: /lamaran
 * 
 * Mengelola seluruh proses lamaran kandidat, mulai dari screening hingga
 * finalisasi. Menggunakan smart status untuk tracking tahap secara dinamis.
 * Data lamaran didapat dari proses Kandidat.php saat user melamar di lowongan, data lamaran akan disimpan di database.
 * Fitur:
 * - List semua lamaran dengan status tracking
 * - Detail lamaran dengan informasi lengkap
 * - Update tahap proses (screening, wawancara, percobaan, finalisasi)
 * - Hapus lamaran
 * =============================================================================
 */
class Lamaran extends BaseController
{
    // =============================================================================
    // READ
    // =============================================================================

    /**
     * INDEX - Halaman daftar lamaran
     * URL: /lamaran
     * 
     * Menampilkan semua lamaran kandidat dengan smart status tracking
     * untuk memudahkan monitoring tahap proses recruitment.
     */
    public function index()
    {
        $lamaranModel = new LamaranModel();

        // Ambil parameter filter dari URL
        $search = $this->request->getGet('search');
        $statusFilter = $this->request->getGet('status');
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 10;

        // Ambil builder dari Model dengan filter (SEMUA LOGIC QUERY DI MODEL!)
        $builder = $lamaranModel->getLamaranWithDetails(
            null,
            ['status' => $statusFilter],
            $search
        );

        // Ambil data dengan pagination (10 per halaman)
        $allLamaran = $builder->paginate($perPage, 'default', $page);

        // Tambahkan smart status untuk setiap lamaran (tanpa reference)
        $lamaranWithStatus = [];
        foreach ($allLamaran as $lamaran) {
            $lamaran['smart_status'] = $lamaranModel->getSmartStatus($lamaran);
            $lamaranWithStatus[] = $lamaran;
        }
        
        $data = [
            'lamaran' => $lamaranWithStatus,
            'pager' => $lamaranModel->pager,
            'search' => $search,
            'statusFilter' => $statusFilter
        ];
        
        return view('lamaran/index', $data);
    }

    /**
     * SHOW - Detail lamaran
     * URL: /lamaran/show/{id}
     * 
     * Menampilkan informasi lengkap lamaran termasuk detail kandidat,
     * lowongan, dan riwayat proses recruitment.
     */
    public function show($id)
    {
        $lamaranModel = new LamaranModel();
        $lamaran = $lamaranModel->getLamaranWithDetails($id);
        
        if (!$lamaran) {
            return redirect()->to(base_url('lamaran'))
                           ->with('error', 'Lamaran tidak ditemukan.');
        }
        
        $lamaran['smart_status'] = $lamaranModel->getSmartStatus($lamaran);
        
        $data = [
            'lamaran' => $lamaran
        ];
        
        return view('lamaran/show', $data);
    }

    // =============================================================================
    // DELETE
    // =============================================================================

    /**
     * DELETE - Hapus lamaran
     * URL: /lamaran/delete/{id}
     * 
     * Menghapus lamaran dari database dengan error handling
     * untuk constraint foreign key.
     */
    public function delete($id)
    {
        $lamaranModel = new LamaranModel();
        
        // Cek apakah lamaran ada
        $lamaran = $lamaranModel->find($id);
        if (!$lamaran) {
            return redirect()->to(base_url('lamaran'))
                           ->with('error', 'Lamaran tidak ditemukan.');
        }

        try {
            if (!$lamaranModel->delete($id)) {
                return redirect()->to(base_url('lamaran'))
                    ->with('error', 'Gagal menghapus lamaran.');
            }
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return redirect()->to(base_url('lamaran'))
                ->with('error', 'Maaf, lamaran tidak bisa dihapus karena terhubung dengan data lain.');
        }

        return redirect()->to(base_url('lamaran'))
                         ->with('success', "Lamaran #{$id} berhasil dihapus.");
    }

    // =============================================================================
    // PROCESS MANAGEMENT
    // =============================================================================

    /**
     * PROCESS SCREENING - Proses screening lamaran
     * URL: /lamaran/process-screening/{id} (POST)
     * 
     * Menyimpan data screening lamaran (tanggal dan hasil).
     */
    public function processScreening($id)
    {
        $lamaranModel = new LamaranModel();
        
        // Cek apakah lamaran ada
        $lamaran = $lamaranModel->find($id);
        if (!$lamaran) {
            return redirect()->to(base_url('lamaran'))
                ->with('error', 'Lamaran tidak ditemukan.');
        }

        // Ambil data dari form
        $data = [
            'tanggal_screening' => $this->request->getPost('tanggal_screening'),
            'hasil_screening'   => $this->request->getPost('hasil_screening'),
        ];

        // Update status jika tidak lulus
        if ($data['hasil_screening'] == 'tidak lulus') {
            $data['statusLamaran'] = 'Ditolak';
        }

        // Update data
        if (!$lamaranModel->update($id, $data)) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data screening.')
                ->withInput();
        }

        return redirect()->to(base_url('lamaran/show/' . $id))
            ->with('success', 'Data screening berhasil disimpan.');
    }

    /**
     * PROCESS WAWANCARA - Proses wawancara lamaran
     * URL: /lamaran/process-wawancara/{id} (POST)
     * 
     * Menyimpan data wawancara lamaran (tanggal dan hasil).
     */
    public function processWawancara($id)
    {
        $lamaranModel = new LamaranModel();

        // Cek apakah lamaran ada
        $lamaran = $lamaranModel->find($id);
        if (!$lamaran) {
            return redirect()->to(base_url('lamaran'))
                ->with('error', 'Lamaran tidak ditemukan.');
        }

        // Ambil data dari form
        $data = [
            'tanggal_wawancara' => $this->request->getPost('tanggal_wawancara'),
            'hasil_wawancara'   => $this->request->getPost('hasil_wawancara'),
        ];

        // Update status
        if ($data['hasil_wawancara'] == 'tidak lulus') {
            $data['statusLamaran'] = 'Ditolak';
        } else {
            $data['statusLamaran'] = 'Wawancara';
        }

        // Update data
        if (!$lamaranModel->update($id, $data)) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data wawancara.')
                ->withInput();
        }

        return redirect()->to(base_url('lamaran/show/' . $id))
            ->with('success', 'Data wawancara berhasil disimpan.');
    }

    /**
     * PROCESS PERCOBAAN - Proses percobaan lamaran
     * URL: /lamaran/process-percobaan/{id} (POST)
     * 
     * Menyimpan data percobaan lamaran (tanggal mulai dan selesai).
     */
    public function processPercobaan($id)
    {
        $lamaranModel = new LamaranModel();

        // Cek apakah lamaran ada
        $lamaran = $lamaranModel->find($id);
        if (!$lamaran) {
            return redirect()->to(base_url('lamaran'))
                ->with('error', 'Lamaran tidak ditemukan.');
        }

        // Ambil data dari form
        $data = [
            'tanggal_mulaiPercobaan'   => $this->request->getPost('tanggal_mulaiPercobaan'),
            'tanggal_selesaiPercobaan' => $this->request->getPost('tanggal_selesaiPercobaan'),
            'statusLamaran'            => 'Percobaan',
        ];

        // Update data
        if (!$lamaranModel->update($id, $data)) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data percobaan.')
                ->withInput();
        }

        return redirect()->to(base_url('lamaran/show/' . $id))
            ->with('success', 'Data percobaan berhasil disimpan.');
    }

    /**
     * PROCESS FINALISASI - Finalisasi percobaan lamaran
     * URL: /lamaran/process-finalisasi/{id} (POST)
     * 
     * Menyimpan hasil final percobaan (lulus/tidak lulus dan catatan).
     */
    public function processFinalisasi($id)
    {
        $lamaranModel = new LamaranModel();

        // Cek apakah lamaran ada
        $lamaran = $lamaranModel->find($id);
        if (!$lamaran) {
            return redirect()->to(base_url('lamaran'))
                ->with('error', 'Lamaran tidak ditemukan.');
        }

        // Ambil data dari form
        $data = [
            'hasilPercobaan'   => $this->request->getPost('hasilPercobaan'),
            'catatanPercobaan' => $this->request->getPost('catatanPercobaan'),
        ];

        // Update status final
        if ($data['hasilPercobaan'] == 'lulus') {
            $data['statusLamaran'] = 'Selesai';
        } else {
            $data['statusLamaran'] = 'Ditolak';
        }

        // Update data
        if (!$lamaranModel->update($id, $data)) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan finalisasi.')
                ->withInput();
        }

        return redirect()->to(base_url('lamaran/show/' . $id))
            ->with('success', 'Finalisasi berhasil disimpan.');
    }
}

