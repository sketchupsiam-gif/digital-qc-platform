<?php
// backend/src/api/add_health_data.php

// --- 1. จัดการ CORS Header ให้ครบถ้วน ---
if (isset($_SERVER['HTTP_ORIGIN'])) {
    header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Max-Age: 86400');    // cache for 1 day
}

// --- 2. ดักจับ Preflight Request (OPTIONS) ---
// Browser จะส่ง OPTIONS มาก่อน POST ถ้าเราไม่ตอบกลับ มันจะฟ้อง Failed to fetch
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");         

    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
        header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");

    exit(0); // จบการทำงานทันที ไม่ต้องรันโค้ดข้างล่างต่อ
}

// --- 3. Header ปกติ ---
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

// ... (โค้ดเชื่อมต่อ Database และ Logic เดิมต่อจากตรงนี้) ...
include_once '../db_connect.php';


$database = new Database();
$db = $database->getConnection();

// รับข้อมูล JSON
$data = json_decode(file_get_contents("php://input"));

// ตรวจสอบข้อมูล
if(empty($data)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "ไม่พบข้อมูล JSON"]);
    exit();
}

// ต้องมีน้ำหนักเป็นอย่างน้อย
if(!empty($data->weight_kg)) {
    try {
        $query = "INSERT INTO body_composition_logs SET 
                    record_datetime = :record_datetime,
                    weight_kg = :weight_kg,
                    bmi = :bmi,
                    body_score = :body_score,
                    body_fat_percent = :body_fat_percent,
                    muscle_mass_kg = :muscle_mass_kg,
                    muscle_percent = :muscle_percent,
                    body_water_percent = :body_water_percent,
                    protein_percent = :protein_percent,
                    bone_mineral_percent = :bone_mineral_percent,
                    skeletal_muscle_mass_kg = :skeletal_muscle_mass_kg,
                    visceral_fat_level = :visceral_fat_level,
                    bmr_kcal = :bmr_kcal,
                    waist_to_hip_ratio = :waist_to_hip_ratio,
                    body_age = :body_age,
                    fat_free_mass_kg = :fat_free_mass_kg,
                    heart_rate_bpm = :heart_rate_bpm";

        $stmt = $db->prepare($query);

        // เตรียมข้อมูล (ใช้ ?? null เพื่อป้องกัน Error ถ้า Frontend ไม่ส่งมา)
        $params = [
            ":record_datetime" => !empty($data->record_datetime) ? $data->record_datetime : date('Y-m-d H:i:s'),
            ":weight_kg" => $data->weight_kg,
            ":bmi" => $data->bmi ?? null,
            ":body_score" => $data->body_score ?? null,
            ":body_fat_percent" => $data->body_fat_percent ?? null,
            ":muscle_mass_kg" => $data->muscle_mass_kg ?? null,
            ":muscle_percent" => $data->muscle_percent ?? null,
            ":body_water_percent" => $data->body_water_percent ?? null,
            ":protein_percent" => $data->protein_percent ?? null,
            ":bone_mineral_percent" => $data->bone_mineral_percent ?? null,
            ":skeletal_muscle_mass_kg" => $data->skeletal_muscle_mass_kg ?? null,
            ":visceral_fat_level" => $data->visceral_fat_level ?? null,
            ":bmr_kcal" => $data->bmr_kcal ?? null,
            ":waist_to_hip_ratio" => $data->waist_to_hip_ratio ?? null,
            ":body_age" => $data->body_age ?? null,
            ":fat_free_mass_kg" => $data->fat_free_mass_kg ?? null,
            ":heart_rate_bpm" => $data->heart_rate_bpm ?? null
        ];

        // วนลูป Bind Parameter
        foreach($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }

        if($stmt->execute()){
            http_response_code(201);
            echo json_encode(["status" => "success", "message" => "บันทึกข้อมูลสำเร็จ"]);
        } else {
            throw new Exception("บันทึกข้อมูลไม่สำเร็จ");
        }

    } catch (Exception $e) {
        http_response_code(503);
        echo json_encode(["status" => "error", "message" => "Database Error: " . $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "กรุณาระบุน้ำหนัก (Weight)"]);
}
?>