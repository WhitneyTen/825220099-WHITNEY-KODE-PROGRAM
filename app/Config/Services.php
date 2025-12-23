<?php

namespace Config;

use CodeIgniter\Config\BaseService;
use App\Models\PermissionModel as AppPermissionModel;
use CodeIgniter\Shield\Models\PermissionModel as ShieldPermissionModel;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    /**
     * Override Shield's PermissionModel dengan custom model
     * Agar tidak query ke tabel auth_permissions_users yang sudah dihapus
     * 
     * @param bool $getShared
     * @return AppPermissionModel
     */
    public static function permissionModel(bool $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('permissionModel');
        }

        return new AppPermissionModel();
    }

    /**
     * Override getSharedInstance untuk intercept Shield's PermissionModel
     */
    public static function getSharedInstance(string $key, ...$params)
    {
        // Jika Shield meminta PermissionModel, return custom model
        if ($key === ShieldPermissionModel::class) {
            return static::getSharedInstance(AppPermissionModel::class, ...$params);
        }
        
        return parent::getSharedInstance($key, ...$params);
    }
}
