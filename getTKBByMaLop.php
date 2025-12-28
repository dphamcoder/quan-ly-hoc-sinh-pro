<?php
// File: api/getTKBByMaLop.php
header('Content-Type: application/json; charset=utf-8');

// 1. Kết nối Database (Sửa đường dẫn nếu cần)
if (file_exists('../db.php')) require_once '../db.php'; 
elseif (file_exists('../../db.php')) require_once '../../db.php'; 
else { echo json_encode([]); exit; }

$maLop = $_GET['MaLop'] ?? '';
$hocKy = $_GET['HocKy'] ?? 1;
$namHoc = $_GET['NamHoc'] ?? '2025-2026'; // Bạn có thể sửa mặc định này

if ($maLop) {
    try {
        $conn = getConnection();
        
        // 2. Truy vấn Thời khóa biểu + Tên Môn
        $sql = "SELECT T.Thu, T.Tiet, M.TenMon
                FROM THOIKHOABIEU T
                JOIN MONHOC M ON T.MaMon = M.MaMon
                WHERE T.MaLop = :maLop 
                  AND T.HocKy = :hocKy 
                  AND T.NamHoc = :namHoc";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'maLop' => $maLop,
            'hocKy' => $hocKy,
            'namHoc' => $namHoc
        ]);
        
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($result);
        
    } catch (Exception $e) {
        // Ghi log lỗi và trả về rỗng
        error_log($e->getMessage());
        echo json_encode([]);
    }
} else {
    echo json_encode([]);
}
?>