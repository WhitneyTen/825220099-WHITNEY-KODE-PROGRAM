<?php

namespace App\Models;

use CodeIgniter\Shield\Models\PermissionModel as ShieldPermissionModel;
use CodeIgniter\Shield\Entities\User;

/**
 * Custom PermissionModel untuk mencegah query ke tabel auth_permissions_users
 * 
 * Aplikasi tidak menggunakan permission per user, hanya menggunakan group-based authorization.
 * Model ini override semua method untuk return empty/do nothing.
 */
class PermissionModel extends ShieldPermissionModel
{
    protected function initialize(): void
    {
        parent::initialize();
        
        // Handle jika key 'permissions_users' tidak ada di config
        if (!isset($this->tables['permissions_users'])) {
            // Set ke dummy table name (tidak akan digunakan karena kita override semua method)
            $this->table = 'auth_permissions_users_dummy';
        } else {
            $this->table = $this->tables['permissions_users'];
        }
    }

    /**
     * Override: Return empty array karena tidak ada permission per user
     * Dipanggil oleh Authorizable trait saat populatePermissions()
     * 
     * @param User $user
     * @return array
     */
    public function getForUser(User $user): array
    {
        return []; // Tidak ada permission per user
    }

    /**
     * Override: Return empty array karena tidak ada permission per user
     * Dipanggil oleh UserModel->fetchPermissions() saat afterFind
     * 
     * @param array $userIds
     * @return array<int, array>
     */
    public function getPermissionsByUserIds(array $userIds): array
    {
        return []; // Tidak ada permission per user
    }

    /**
     * Override: Do nothing karena tidak ada permission per user
     * Dipanggil saat addPermission() atau syncPermissions()
     * 
     * @param int|string $userId
     * @return void
     */
    public function deleteAll($userId): void
    {
        // Do nothing - tidak ada permission per user
    }

    /**
     * Override: Do nothing karena tidak ada permission per user
     * Dipanggil saat syncPermissions()
     * 
     * @param int|string $userId
     * @param mixed $cache
     * @return void
     */
    public function deleteNotIn($userId, mixed $cache): void
    {
        // Do nothing - tidak ada permission per user
    }
}

