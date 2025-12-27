<?php
// backend/src/index.php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once './db_connect.php';

// 1. ลองเชื่อมต่อ Database
$database = new Database();
$db = $database->getConnection();

// 2. ถ้ามาถึงตรงนี้แปลว่าเชื่อมต่อสำเร็จ ลอง Query ข้อมูลง่ายๆ
try {
    // ลองดึง Version ของ MySQL ดู
    $stmt = $db->query("SELECT VERSION() as version");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    $data = [
        "status" => "success",
        "message" => "เชื่อมต่อ Database สำเร็จแล้ว! พร้อมใช้งาน",
        "mysql_version" => $result['version'],
        "timestamp" => date("Y-m-d H:i:s")
    ];

    echo json_encode($data);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Query Error: " . $e->getMessage()
    ]);
}
?>