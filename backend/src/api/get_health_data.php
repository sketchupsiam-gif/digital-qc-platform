<?php
// backend/src/api/get_health_data.php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../db_connect.php';

$database = new Database();
$db = $database->getConnection();

try {
    // ดึงข้อมูลทั้งหมดเรียงตามเวลา
    $query = "SELECT * FROM body_composition_logs ORDER BY record_datetime ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $count = count($data);

    // หาข้อมูลล่าสุด (ตัวสุดท้ายของ Array)
    $latest = ($count > 0) ? $data[$count - 1] : null;

    echo json_encode([
        "status" => "success",
        "count" => $count,
        "latest" => $latest,
        "data" => $data
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error", 
        "message" => "Database Error: " . $e->getMessage()
    ]);
}
?>