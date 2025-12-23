# Cara Menghapus Tabel `auth_token_logins`

Dokumentasi ini menjelaskan langkah-langkah untuk menghapus tabel `auth_token_logins` dari database karena aplikasi tidak menggunakan API token authentication.

## Penjelasan

Tabel `auth_token_logins` digunakan oleh Shield untuk mencatat login attempts melalui API token authentication (Bearer tokens). Karena aplikasi ini hanya menggunakan session-based authentication dan tidak menggunakan API tokens, tabel ini tidak diperlukan dan bisa dihapus.

## Langkah-langkah

### 1. Buat TokenLoginModel Override

Buat file baru: `app/Models/Shield/TokenLoginModel.php`

```php
<?php

namespace CodeIgniter\Shield\Models;

use CodeIgniter\I18n\Time;
use CodeIgniter\Shield\Entities\Login;
use Faker\Generator;

/**
 * Override Shield's TokenLoginModel untuk mencegah query ke tabel auth_token_logins
 * 
 * File ini di-load melalui composer classmap untuk override class asli dari vendor.
 * Aplikasi tidak menggunakan API token authentication, jadi hanya override initialize().
 */
class TokenLoginModel extends LoginModel
{
    protected function initialize(): void
    {
        parent::initialize();
        
        // Handle jika key 'token_logins' tidak ada di config
        if (!isset($this->tables['token_logins'])) {
            // Set ke dummy table name (tidak akan digunakan karena tidak ada token auth)
            $this->table = 'auth_token_logins_dummy';
        } else {
            $this->table = $this->tables['token_logins'];
        }
    }

    /**
     * Override: Return fake login untuk testing (jika diperlukan)
     */
    public function fake(Generator &$faker): Login
    {
        return new Login([
            'ip_address' => $faker->ipv4(),
            'identifier' => 'token: ' . random_string('crypto', 64),
            'user_id'    => 1,
            'date'       => Time::parse('-1 day'),
            'success'    => true,
        ]);
    }
}
```

### 2. Update composer.json

Tambahkan `TokenLoginModel` ke classmap di `composer.json`:

```json
"autoload": {
    "psr-4": {
        "App\\": "app/",
        "Config\\": "app/Config/"
    },
    "classmap": [
        "app/Models/Shield/PermissionModel.php",
        "app/Models/Shield/RememberModel.php",
        "app/Models/Shield/TokenLoginModel.php"
    ],
    "exclude-from-classmap": [
        "**/Database/Migrations/**"
    ]
}
```

### 3. Jalankan Composer Dump-Autoload

Setelah membuat file, jalankan:

```bash
composer dump-autoload
```

Ini akan memastikan Composer menggunakan custom `TokenLoginModel` dari `app/Models/Shield/` bukan dari vendor.

### 4. (Opsional) Nonaktifkan Token Auth di Config

Jika ingin menonaktifkan token authentication sepenuhnya, edit `app/Config/Auth.php`:

**Line 123** - Comment atau hapus dari authenticators:
```php
public array $authenticators = [
    // 'tokens'  => AccessTokens::class, // Disable karena tidak digunakan
    'session' => Session::class,
    // 'hmac'    => HmacSha256::class, // Juga bisa di-disable jika tidak digunakan
],
```

**Line 150** - Hapus dari authentication chain:
```php
public array $authenticationChain = [
    'session',
    // 'tokens', // Disable karena tidak digunakan
    // 'hmac',   // Juga bisa di-disable jika tidak digunakan
],
```

### 5. (Opsional) Update AuthToken Config

Di `app/Config/AuthToken.php` line 34, ubah menjadi:

```php
public int $recordLoginAttempt = Auth::RECORD_LOGIN_ATTEMPT_NONE; // Disable logging
```

Ini akan mencegah Shield mencoba mencatat login attempts ke tabel.

### 6. Hapus Tabel dari Database

Setelah semua perubahan di atas, hapus tabel dari database:

```sql
DROP TABLE IF EXISTS auth_token_logins;
```

## Verifikasi

Setelah menghapus tabel, pastikan aplikasi masih berjalan normal:

1. ✅ Login dengan session masih bekerja
2. ✅ Tidak ada error "Table doesn't exist" untuk `auth_token_logins`
3. ✅ Semua fitur aplikasi berfungsi normal

## Catatan

- **TokenLoginModel** extends `LoginModel`, jadi kita hanya perlu override `initialize()` untuk mengubah table name
- Method lainnya (`recordLoginAttempt`, dll) diwariskan dari `LoginModel` dan akan otomatis menggunakan table yang sudah di-override
- Jika di masa depan aplikasi perlu menggunakan API tokens, cukup hapus override ini dan buat kembali tabel `auth_token_logins`

## Status

✅ **Tabel `auth_token_logins` sudah aman untuk dihapus** setelah semua langkah di atas dilakukan.

