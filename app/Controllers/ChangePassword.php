<?php

namespace App\Controllers;

use CodeIgniter\Shield\Models\UserModel;
use CodeIgniter\Shield\Models\UserIdentityModel;

class ChangePassword extends BaseController
{
    /**
     * Menampilkan form ganti password
     * URL: /change-password
     */
    public function index()
    {
        // Cek apakah user sudah login
        if (!auth()->loggedIn()) {
            return redirect()->to('/login');
        }

        // Jika tidak perlu ganti password, redirect ke dashboard
        $user = auth()->user();
        if (!$user->requiresPasswordReset()) {
            return redirect()->to('/dashboard');
        }

        return view('shield/change_password');
    }

    /**
     * Proses update password
     * URL: /change-password (POST)
     */
    public function update()
    {
        // Cek apakah user sudah login
        if (!auth()->loggedIn()) {
            return redirect()->to('/login');
        }

        $user = auth()->user();
        
        // Jika tidak perlu ganti password, redirect ke dashboard
        if (!$user->requiresPasswordReset()) {
            return redirect()->to('/dashboard');
        }

        // Validasi input

        $rules = [
            'password'         => 'required|min_length[6]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Ambil password baru dari form
        $newPassword = $this->request->getPost('password');

        // Update password user
        $userModel = model(UserModel::class);
        $user->password = $newPassword;
        $userModel->save($user);

        // Hapus flag force_reset (set ke 0)
        $user->undoForcePasswordReset();

        // Redirect ke dashboard dengan pesan sukses
        return redirect()->to('/dashboard')
            ->with('success', 'Password berhasil diubah!');
    }
}