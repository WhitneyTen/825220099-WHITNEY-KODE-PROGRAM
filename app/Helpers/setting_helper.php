<?php

/**
 * Custom setting() helper function
 * Menggantikan fungsi setting() dari codeigniter4/settings
 * Membaca dari config file, bukan database
 * 
 * @param string|null $key Key setting (contoh: 'Auth.sessionConfig', 'AuthGroups.groups')
 * @param mixed $default Default value jika key tidak ditemukan
 * @return mixed
 */
if (! function_exists('setting')) {
    function setting(?string $key = null, $default = null)
    {
        // Jika key null, return default
        if ($key === null) {
            return $default;
        }

        // Parse key seperti 'Auth.sessionConfig' atau 'AuthGroups.groups'
        $parts = explode('.', $key);
        
        if (count($parts) < 2) {
            return $default;
        }

        $configClass = 'Config\\' . $parts[0];
        $property = $parts[1];

        // Cek apakah class config ada
        if (! class_exists($configClass)) {
            return $default;
        }

        // Ambil instance config
        $config = config($configClass);
        
        if ($config === null) {
            return $default;
        }

        // Ambil property dari config
        if (! property_exists($config, $property)) {
            return $default;
        }

        $value = $config->$property;

        // Jika ada nested property seperti 'sessionConfig.field'
        if (count($parts) > 2) {
            $nestedProperty = $parts[2];
            if (is_array($value) && isset($value[$nestedProperty])) {
                return $value[$nestedProperty];
            }
            // Jika tidak ditemukan, return default
            return $default;
        }

        return $value;
    }
}

