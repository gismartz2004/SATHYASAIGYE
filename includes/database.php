<?php
// Solo iniciar sesión si no está activa
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class Database {
    public $conn;
    
    public function __construct() {
        $this->connect();
    }
    
    private function connect() {
        try {
            $this->conn = new PDO("mysql:host=localhost;dbname=sathya_sai_db", "root", "");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("SET NAMES utf8");
            
        } catch(PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}

// Crear instancia global
$database = new Database();
$db = $database->conn;
?>