<?php
declare(strict_types=1);
class Config {
   private static $config = null;
   public static function Config($key = null) {
        if (self::$config === null) {
            self::$config = [
                'database' => [
                    'host' => $_ENV['DB_HOST'] ?? 'localhost',
                    'dbname' => $_ENV['DB_NAME'] ?? 'church_mgr',
                    'username' => $_ENV['DB_USER'] ?? 'root',
                    'password' => $_ENV['DB_PASS'] ?? '',
                    'dsn'=> $_ENV['DB_DSN'] ??'',
                    'charset' => 'utf8mb4'
                ],
                'email' => [
                    'smtp_host' => $_ENV['SMTP_HOST'] ?? 'smtp.gmail.com',
                    'smtp_port' => $_ENV['SMTP_PORT'] ?? 465,
                    'smtp_username' => $_ENV['SMTP_USERNAME'] ?? '',
                    'smtp_password' => $_ENV['SMTP_PASSWORD'] ?? 'rthvvapclmtygzve',
                    'smtp_encryption' => $_ENV['SMTP_ENCRYPTION'] ?? 'ssl',
                    'from_email' => $_ENV['FROM_EMAIL'] ?? 'noreply@church.com',
                    'from_name' => $_ENV['FROM_NAME'] ?? 'Church Of Pentecost Barr Ass'
                ],
                'sms'=> []
            ];
        }
        return self::$config[$key];
   }

   public static function get($key, $default = null) {
        return self::Config($key);
   }
   
}

