<?php
header("Content-Type: application/json; charset=utf-8"); // ✅ ให้ browser อ่านเป็น UTF-8
include 'db.php';

// บังคับให้ PostgreSQL ส่งข้อมูลเป็น UTF-8
$pdo->query("SET NAMES 'UTF8'");

$sql = "SELECT * FROM agi_67";
$stmt = $pdo->query($sql);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ✅ ให้ json_encode แสดงภาษาไทยตรงๆ
echo json_encode($result, JSON_UNESCAPED_UNICODE);
?>
