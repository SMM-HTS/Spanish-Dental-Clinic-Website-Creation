<?php
// Database configuration
class Config {
    private static $config = [
        'db_host' => 'localhost',
        'db_user' => 'root',
        'db_pass' => '',
        'db_name' => 'dental_clinic',
        'admin_username' => 'admin',
        'admin_password' => 'DentalAdmin2025!Secure',
        'site_url' => 'http://localhost/dental-clinic',
        'site_name' => 'Clínica Dental',
        'site_email' => 'info@clinicadental.com',
        'site_phone' => '+34 912 345 678'
    ];

    public static function get($key) {
        return self::$config[$key] ?? null;
    }

    public static function loadEnv() {
        $envFile = __DIR__ . '/.env';
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos($line, '#') === 0) continue;
                if (strpos($line, '=') === false) continue;
                
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                if (array_key_exists($key, self::$config)) {
                    self::$config[$key] = $value;
                }
            }
        }
    }
}

Config::loadEnv();
?>
