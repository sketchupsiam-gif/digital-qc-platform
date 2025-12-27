<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../db_connect.php';

$database = new Database();
$db = $database->getConnection();

// รับข้อมูล JSON
$data = json_decode(file_get_contents("php://input"), true);

// ตรวจสอบ Action ว่าจะให้ทำอะไร
$action = isset($data['action']) ? $data['action'] : '';
$table = isset($data['table']) ? $data['table'] : '';

// ฟังก์ชันป้องกัน SQL Injection สำหรับชื่อตาราง/คอลัมน์ (สำคัญมาก)
function sanitize($input) {
    return preg_replace('/[^a-zA-Z0-9_]/', '', $input);
}

try {
    switch ($action) {
        
        // 1. ดึงรายชื่อตารางทั้งหมด (สำหรับ Dropdown)
        case 'get_tables':
            $query = "SHOW TABLES";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            echo json_encode(["status" => "success", "tables" => $tables]);
            break;

        // 2. ดึงข้อมูลในตาราง + Primary Key + Column Names
        case 'get_data':
            if(empty($table)) throw new Exception("ไม่ระบุชื่อตาราง");
            $safeTable = sanitize($table);
            $limit = isset($data['limit']) && $data['limit'] != 'ALL' ? (int)$data['limit'] : 1000;
            $limitSql = $data['limit'] == 'ALL' ? "" : "LIMIT $limit";

            // หา Primary Key
            $pkQuery = "SHOW KEYS FROM $safeTable WHERE Key_name = 'PRIMARY'";
            $stmtPk = $db->query($pkQuery);
            $pkRow = $stmtPk->fetch(PDO::FETCH_ASSOC);
            $primaryKey = $pkRow ? $pkRow['Column_name'] : null;

            // ดึงข้อมูล
            $query = "SELECT * FROM $safeTable $limitSql";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // ดึงชื่อคอลัมน์ (เผื่อตารางว่าง)
            $colQuery = "SHOW COLUMNS FROM $safeTable";
            $stmtCol = $db->query($colQuery);
            $columns = $stmtCol->fetchAll(PDO::FETCH_COLUMN);

            echo json_encode([
                "status" => "success",
                "primaryKey" => $primaryKey,
                "columns" => $columns,
                "data" => $result
            ]);
            break;

        // 3. ลบข้อมูล (Delete)
        case 'delete':
            $safeTable = sanitize($table);
            $pk = sanitize($data['pk_field']);
            $id = $data['id']; // ID อาจเป็น string หรือ int ก็ได้
            
            $query = "DELETE FROM $safeTable WHERE `$pk` = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $id);
            
            if($stmt->execute()) {
                echo json_encode(["status" => "success", "message" => "ลบข้อมูลสำเร็จ"]);
            } else {
                throw new Exception("ลบข้อมูลไม่สำเร็จ");
            }
            break;

        // 4. แก้ไขข้อมูล (Update)
        case 'update':
            $safeTable = sanitize($table);
            $pkField = sanitize($data['pk_field']);
            $pkValue = $data['pk_value'];
            $updateData = $data['data']; // Array ของ field => value

            $setParts = [];
            foreach ($updateData as $col => $val) {
                $safeCol = sanitize($col);
                if ($safeCol !== $pkField) { // ไม่แก้ PK
                    $setParts[] = "`$safeCol` = :$safeCol";
                }
            }
            
            $sql = "UPDATE $safeTable SET " . implode(', ', $setParts) . " WHERE `$pkField` = :pkValue";
            $stmt = $db->prepare($sql);
            
            $stmt->bindValue(':pkValue', $pkValue);
            foreach ($updateData as $col => $val) {
                if ($col !== $pkField) {
                    $stmt->bindValue(":$col", $val);
                }
            }

            if($stmt->execute()) {
                echo json_encode(["status" => "success", "message" => "อัปเดตข้อมูลสำเร็จ"]);
            } else {
                throw new Exception("อัปเดตไม่สำเร็จ");
            }
            break;

        // 5. สร้างข้อมูลสำหรับกราฟ (Chart)
        case 'get_chart_data':
            $safeTable = sanitize($table);
            $col = sanitize($data['column']);
            
            $query = "SELECT `$col`, COUNT(*) as cnt FROM $safeTable GROUP BY `$col` ORDER BY cnt DESC LIMIT 20";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(["status" => "success", "data" => $result]);
            break;

        // 6. Custom SQL (โหมดอันตราย)
        case 'custom_sql':
            $sql = $data['sql'];
            // ระวัง: ตรงนี้อันตรายมาก ควรเปิดเฉพาะ Admin
            // อาจจะเพิ่ม logic เช็คคำสั่งต้องห้าม เช่น DROP, TRUNCATE ถ้าต้องการ
            
            $stmt = $db->prepare($sql);
            if($stmt->execute()) {
                // ถ้าเป็น SELECT ให้ส่งข้อมูลกลับ
                if (stripos(trim($sql), 'SELECT') === 0 || stripos(trim($sql), 'SHOW') === 0) {
                    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    echo json_encode(["status" => "success", "data" => $result, "is_select" => true]);
                } else {
                    echo json_encode(["status" => "success", "message" => "Executed: " . $stmt->rowCount() . " rows affected", "is_select" => false]);
                }
            } else {
                throw new Exception("SQL Error");
            }
            break;

        default:
            echo json_encode(["status" => "error", "message" => "Invalid Action"]);
    }

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>