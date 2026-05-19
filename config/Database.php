<?php
require_once __DIR__ . '/app.php';

class DBConnection {
    private $host = '127.0.0.1';
    private $username = 'root';
    private $password = '';
    private $database = 'memb';
    private $port = 4306; // If your MySQL uses 3306, this file will try 3306 also.
    private $connection;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        mysqli_report(MYSQLI_REPORT_OFF);

        $this->connection = @new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database,
            $this->port
        );

        // fallback for normal XAMPP MySQL port
        if ($this->connection->connect_error && $this->port != 3306) {
            $this->connection = @new mysqli(
                $this->host,
                $this->username,
                $this->password,
                $this->database,
                3306
            );
        }

        if ($this->connection->connect_error) {
            die('Database connection failed: ' . $this->connection->connect_error);
        }

        $this->connection->set_charset('utf8mb4');
    }

    public function getConnection() {
        return $this->connection;
    }
}

function getDB() {
    $db = new DBConnection();
    return $db->getConnection();
}
?>
