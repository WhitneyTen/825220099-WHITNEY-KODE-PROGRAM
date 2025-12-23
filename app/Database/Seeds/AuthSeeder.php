<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\UserModel;
use App\Models\KaryawanModel;
use App\Models\PosisiModel;

class AuthSeeder extends Seeder
{
    public function run()
    {
        $users = new UserModel();
        $karyawanModel = new KaryawanModel();
        $posisiModel = new PosisiModel();

        // =============================================================================
        // STEP 1: Pastikan ada posisi di database (ambil yang pertama atau buat default)
        // =============================================================================
        $posisi = $posisiModel->first();

        if (!$posisi) {
            // Buat posisi default jika belum ada
            $posisiModel->insert([
                'nama_posisi' => 'HRD',
                'level_posisi' => 'Manager',
                'gaji_awal' => 5000000,
                'jumlah_karyawan_ideal' => 1,
                'deskripsi_posisi' => 'Posisi HRD untuk admin sistem'
            ]);
            $idPosisi = $posisiModel->getInsertID();
        } else {
            $idPosisi = $posisi['id_posisi'];
        }

        // =============================================================================
        // STEP 2: Create HRD user di Shield
        // =============================================================================
        $hrdUser = new User([
            'username' => 'hrd@example.com',
            'email'    => 'hrd@example.com',
            'password' => 'password123',
        ]);
        $users->save($hrdUser);

        $hrdUserId = $users->getInsertID();
        $savedHrdUser = $users->findById($hrdUserId);
        $savedHrdUser->addGroup('hrd');
        $savedHrdUser->addGroup('employee'); // HRD juga employee

        // =============================================================================
        // STEP 3: Create HRD sebagai karyawan (id harus sama dengan user_id)
        // =============================================================================
        $karyawanModel->insert([
            'id' => $hrdUserId, // ID harus sama dengan user_id
            'id_posisi' => '1',
            'NIK' => '1234567890123456', // 16 karakter
            'nomor_karyawan' => '0',
            'alamat' => 'Jl. Contoh No. 123, Jakarta',
            'agama' => 'Islam',
            'status_pernikahan' => 'Belum Menikah',
            'tanggal_masuk' => date('Y-m-d'),
            'status' => 'Aktif',
            'username' => 'hrd@example.com',
            'active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // =============================================================================
        // STEP 4: Create Employee user (untuk testing)
        // =============================================================================
        $employeeUser = new User([
            'username' => 'employee@example.com',
            'email'    => 'employee@example.com',
            'password' => 'password123',
        ]);

        $users->save($employeeUser);
        $employeeUserId = $users->getInsertID();
        $savedEmployeeUser = $users->findById($employeeUserId);
        $savedEmployeeUser->addGroup('employee');

        echo "✅ HRD dan Employee user berhasil dibuat!\n";
        echo "✅ HRD juga sudah ditambahkan sebagai karyawan!\n";
        echo "📧 Login HRD: hrd@example.com / password123\n";
    }
}