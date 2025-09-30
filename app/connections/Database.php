<?php 

class Database {
    private  $connection;
    private  $config;

    public function __construct() {
        $this->config = new Config();
    }

    public function connect() {
        try {
            $conn = $this->config::get('database') ?: $this->config::get('');
            $this->connection = new PDO (
                $conn['dsn'], 
                $conn['username'], 
                $$conn['password'], 
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
            return self::$connection;
            
        } catch (PDOException $e) {
            throw new Exception("Database connection failed: " . $e->getMessage());
        }
    }

    public static function disconnect() {
        self::$connection = null; 
    }

}