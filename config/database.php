<?php
class Database {
    private $host = "localhost:3309";
    private $db_name = "facebook_clone";
    private $username = "root";  // change si besoin dans MAMP
    private $password = "root";  // change si besoin dans MAMP
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                $this->username, 
                $this->password
            );
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>
