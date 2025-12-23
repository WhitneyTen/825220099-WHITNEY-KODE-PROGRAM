<?php

namespace App\Models;

use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;

class UserModel extends ShieldUserModel
{
    protected $useSoftDeletes = false;

    /**
     * Override: Disable fetchPermissions untuk mencegah query ke auth_permissions_users
     * Karena aplikasi tidak menggunakan permission per user
     */
    protected function fetchPermissions(array $data): array
    {
        // Skip fetch permissions - tidak pakai permission per user
        // Return data as-is tanpa menambahkan permissions
        return $data;
    }
}