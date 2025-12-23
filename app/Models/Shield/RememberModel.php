<?php

namespace CodeIgniter\Shield\Models;

use CodeIgniter\I18n\Time;
use CodeIgniter\Shield\Entities\User;
use Faker\Generator;
use stdClass;

/**
 * Override Shield's RememberModel untuk mencegah query ke tabel auth_remember_tokens
 * 
 * File ini di-load melalui composer classmap untuk override class asli dari vendor.
 * Aplikasi tidak menggunakan fitur remember me, jadi semua method di-override untuk do nothing.
 */
class RememberModel extends \CodeIgniter\Shield\Models\BaseModel
{
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields  = [
        'selector',
        'hashedValidator',
        'user_id',
        'expires',
    ];
    protected $useTimestamps = true;

    protected function initialize(): void
    {
        parent::initialize();
        
        // Handle jika key 'remember_tokens' tidak ada di config
        if (!isset($this->tables['remember_tokens'])) {
            // Set ke dummy table name (tidak akan digunakan karena kita override semua method)
            $this->table = 'auth_remember_tokens_dummy';
        } else {
            $this->table = $this->tables['remember_tokens'];
        }
    }

    public function fake(Generator &$faker): stdClass
    {
        return (object) [
            'user_id'         => 1,
            'selector'        => 'selector',
            'hashedValidator' => 'validator',
            'expires'         => Time::parse('+1 day'),
        ];
    }

    /**
     * Override: Do nothing - tidak ada remember me
     */
    public function rememberUser(User $user, string $selector, string $hashedValidator, string $expires): void
    {
        // Do nothing - tidak ada remember me
    }

    /**
     * Override: Return null - tidak ada remember me
     */
    public function getRememberToken(string $selector): ?stdClass
    {
        return null; // Tidak ada remember me
    }

    /**
     * Override: Do nothing - tidak ada remember me
     */
    public function updateRememberValidator(stdClass $token): void
    {
        // Do nothing - tidak ada remember me
    }

    /**
     * Override: Do nothing - tidak ada remember me
     */
    public function purgeRememberTokens(User $user): void
    {
        // Do nothing - tidak ada remember me
    }

    /**
     * Override: Do nothing - tidak ada remember me
     */
    public function purgeOldRememberTokens(): void
    {
        // Do nothing - tidak ada remember me
    }
}

