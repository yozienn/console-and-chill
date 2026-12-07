<?php
class Config {
    private static $config = [
        'db_host' => '127.0.0.1',
        'db_name' => 'consoleandchill',
        'db_user' => 'root',
        'db_pass' => '',
        'base_url' => '/CAC',
        'site_name' => 'Console and Chill',
        'email' => [
            'from_address' => 'noreply@example.com',
            'from_name' => 'Console and Chill'
        ]
    ];

    public static function load($file) {
        if (file_exists($file)) {
            self::$config = require $file;
        }
    }

    public static function get($key) {
        return self::$config[$key] ?? null;
    }
} 