<?php
header('Content-Type: application/json; charset=utf-8');

// Kết nối DB
if (file_exists('../db.php')) { require_once '../db.php'; } 
elseif (file_exists('../../db.php')) { require_once '../../db.php'; } 
else { echo json_encode([]); exit; }

$maLop = $_GET['MaLop'] ?? '';

if ($maLop) {
    try {
        $conn = getConnection();
        // Lấy đúng tên cột gốc: HoTenHS
        $sql = "SELECT MaHS, HoTenHS, GioiTinh, NgaySinh 
                FROM HOCSINH 
                WHERE MaLop = :maLop";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute(['maLop' => $maLop]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        
    } catch (Exception $e) { echo json_encode([]); }
} else { echo json_encode([]); }
?>