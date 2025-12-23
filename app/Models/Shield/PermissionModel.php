<?php

namespace CodeIgniter\Shield\Models;

use CodeIgniter\Shield\Entities\User;

/**
 * Override Shield's PermissionModel untuk mencegah query ke tabel auth_permissions_users
 * 
 * File ini di-load melalui composer classmap untuk override class asli dari vendor.
 * Aplikasi tidak menggunakan permission per user, hanya menggunakan group-based authorization.
 */
class PermissionModel extends \CodeIgniter\Shield\Models\BaseModel
{
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [
        'user_id',
        'permission',
        'created_at',
    ];
    protected $useTimestamps      = false;
    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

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
     */
    public function getForUser(User $user): array
    {
        return []; // Tidak ada permission per user
    }

    /**
     * Override: Return empty array karena tidak ada permission per user
     * Dipanggil oleh UserModel->fetchPermissions() saat afterFind
     */
    public function getPermissionsByUserIds(array $userIds): array
    {
        return []; // Tidak ada permission per user
    }

    /**
     * Override: Do nothing karena tidak ada permission per user
     */
    public function deleteAll($userId): void
    {
        // Do nothing - tidak ada permission per user
    }

    /**
     * Override: Do nothing karena tidak ada permission per user
     */
    public function deleteNotIn($userId, mixed $cache): void
    {
        // Do nothing - tidak ada permission per user
    }
}

