<?php
header("Content-Type: application/json; charset=utf-8"); // ✅ เพิ่มบรรทัดนี้

include 'db.php';

// ตั้งค่าภาษาให้ PostgreSQL ส่งข้อมูลเป็น UTF-8
$pdo->query("SET NAMES 'UTF8'");

$sql = "SELECT * FROM agi_67";
$stmt = $pdo->query($sql);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ใช้ JSON_UNESCAPED_UNICODE เพื่อให้ภาษาไทยไม่กลายเป็น \u0e01\u0e32...
echo json_encode($result, JSON_UNESCAPED_UNICODE);
?>
