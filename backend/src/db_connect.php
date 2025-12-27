<?php
// backend/src/db_connect.php

class Database {
    // ใช้ชื่อ Service ใน docker-compose (ไม่ใช่ localhost นะครับ เพราะมันคุยกันใน Docker)
    private $host = "db"; 
    private $db_name = "PCSGH";
    private $username = "jek";
    private $password = "1234";
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            // ใช้ PDO (PHP Data Objects) ทันสมัยและปลอดภัยกว่า mysqli
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            
            // ตั้งค่าให้รองรับภาษาไทย UTF-8
            $this->conn->exec("set names utf8");
            
            // ตั้งค่าให้แสดง Error ถ้ามีปัญหา
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } catch(PDOException $exception) {
            // ถ้าเชื่อมต่อไม่ได้ ให้ส่ง Error กลับไป
            echo json_encode([
                "status" => "error", 
                "message" => "Database Connection Error: " . $exception->getMessage()
            ]);
            exit; // จบการทำงานทันที
        }

        return $this->conn;
    }
}
?>