<?php
/**
 * Database Configuration
 */

class Database {
    private static $instance = null;
    private $conn;

    private $host = "localhost";
    private $db_name = "pharmacy_db";
    private $username = "root";
    private $password = "";

    private function __construct() {
        if (!class_exists('\PDO')) {
            die("<strong>Fatal Error:</strong> The PDO extension is not enabled. <br>1. Open XAMPP Control Panel <br>2. Click 'Config' next to Apache -> PHP (php.ini) <br>3. Remove the semicolon from <code>;extension=pdo_mysql</code> <br>4. Restart XAMPP Apache.");
        }

        try {
            $this->conn = new \PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            // Using raw integers to bypass constant resolution issues:
            // 3 = ATTR_ERR_MODE, 2 = ERR_MODE_EXCEPTION
            $this->conn->setAttribute(3, 2);
            // 19 = ATTR_DEFAULT_FETCH_MODE, 2 = FETCH_ASSOC
            $this->conn->setAttribute(19, 2);
            $this->conn->exec("set names utf8mb4");
        } catch (\PDOException $exception) {
            die("Connection error: " . $exception->getMessage());
        }
    }

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>
