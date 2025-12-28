<?php
// File: api/getHanhKiem.php
header('Content-Type: application/json; charset=utf-8');

// Bật báo lỗi
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. KẾT NỐI DATABASE
$dbPath = __DIR__ . '/../db.php';
if (file_exists($dbPath)) {
    require_once $dbPath;
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Không tìm thấy file db.php']);
    exit;
}

$maLop = $_GET['MaLop'] ?? '';
$hocKy = 1;

if ($maLop) {
    try {
        $conn = getConnection();
        
        // 2. TRUY VẤN (SỬA LỖI TẠI ĐÂY)
        // Thay vì dùng "AS rank" (gây lỗi), ta dùng "AS xepLoai"
        $sql = "SELECT H.MaHS, H.HoTenHS AS name, HK.MaLHK AS xepLoai
                FROM HOCSINH H
                LEFT JOIN HANHKIEM HK ON H.MaHS = HK.MaHS AND HK.HocKy = :hocKy
                WHERE H.MaLop = :maLop
                ORDER BY H.HoTenHS"; 
        
        $stmt = $conn->prepare($sql);
        $stmt->execute(['maLop' => $maLop, 'hocKy' => $hocKy]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 3. XỬ LÝ DỮ LIỆU TRƯỚC KHI TRẢ VỀ
        // JavaScript đang chờ key là 'rank', nên ta phải chuyển 'xepLoai' thành 'rank'
        $finalResult = [];
        foreach($result as $row) {
            $finalResult[] = [
                'MaHS' => $row['MaHS'],
                'name' => $row['name'],
                'rank' => $row['xepLoai'] ?? "" // Nếu null thì trả về chuỗi rỗng
            ];
        }
        
        echo json_encode($finalResult);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Lỗi SQL: ' . $e->getMessage()]);
    }
} else {
    echo json_encode([]); 
}
?>