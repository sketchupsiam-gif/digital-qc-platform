<?php
// backend/src/api/get_qc_logs.php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// เรียกใช้ไฟล์เชื่อมต่อ Database (ถอยออกไป 1 ชั้นเพื่อหาไฟล์ db_connect.php)
include_once '../db_connect.php';

$database = new Database();
$db = $database->getConnection();

try {
    // คำสั่ง SQL ดึงข้อมูลล่าสุดขึ้นก่อน
    $query = "SELECT * FROM qc_logs ORDER BY created_at DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();

    $num = $stmt->rowCount();

    if($num > 0) {
        $qc_arr = array();
        $qc_arr["records"] = array();

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            extract($row);
            
            $qc_item = array(
                "id" => $id,
                "part_name" => $part_name,
                "batch_no" => $batch_no,
                "inspector" => $inspector,
                "qc_status" => $qc_status,
                "remark" => $remark,
                "created_at" => $created_at
            );

            array_push($qc_arr["records"], $qc_item);
        }

        // JSON_UNESCAPED_UNICODE ช่วยให้แสดงภาษาไทยใน JSON สวยๆ (เผื่อคุณเปิดดู port 8080)
        echo json_encode($qc_arr, JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(["message" => "ไม่พบข้อมูล QC"]);
    }
} catch (PDOException $e) {
    echo json_encode(["message" => "Error: " . $e->getMessage()]);
}
?>