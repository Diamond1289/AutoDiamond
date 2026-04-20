<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'auto_portal'; 
    private $username = 'root';
    private $password = '';
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            // Убираем вывод ошибок PDO на экран, чтобы не ломать верстку
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);
        } catch(PDOException $e) {
            die("<div style='background:#05080a; color:#00f2ff; padding:50px; text-align:center; font-family:sans-serif;'>
                 <h1>Ошибка подключения к базе данных</h1>
                 <p>Проверь, создана ли база <b>saitegoraa</b> в PHPMyAdmin.</p>
                 </div>");
        }
        return $this->conn;
    }
}
?>