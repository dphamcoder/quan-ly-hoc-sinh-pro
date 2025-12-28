<?php
// File: api/saveTKB.php
header('Content-Type: application/json; charset=utf-8');
require_once '../db.php'; 

// Nhận dữ liệu JSON gửi lên
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
    exit;
}

$maLop = $input['maLop'] ?? '';
$hocKy = $input['hocKy'] ?? 1;
$namHoc = $input['namHoc'] ?? '2023-2024';
$dataTKB = $input['data'] ?? []; // Mảng gồm {thu, tiet, maMon}

if (!$maLop) {
    echo json_encode(['success' => false, 'message' => 'Chưa chọn lớp']);
    exit;
}

try {
    $conn = getConnection();
    $conn->beginTransaction();

    // 1. Xóa TKB cũ của lớp này trong học kỳ/năm học đó
    $sqlDel = "DELETE FROM THOIKHOABIEU WHERE MaLop = :maLop AND HocKy = :hocKy AND NamHoc = :namHoc";
    $stmtDel = $conn->prepare($sqlDel);
    $stmtDel->execute(['maLop' => $maLop, 'hocKy' => $hocKy, 'namHoc' => $namHoc]);

    // 2. Thêm các tiết học mới
    if (!empty($dataTKB)) {
        $sqlInsert = "INSERT INTO THOIKHOABIEU (MaTKB, MaLop, MaMon, Thu, Tiet, HocKy, NamHoc) VALUES (:id, :ml, :mm, :thu, :tiet, :hk, :nh)";
        $stmtInsert = $conn->prepare($sqlInsert);

        foreach ($dataTKB as $item) {
            // Tạo ID ngẫu nhiên cho TKB (Ví dụ: TKB_TimeStamp_Random)
            $maTKB = uniqid('TKB_'); 
            
            $stmtInsert->execute([
                'id' => $maTKB,
                'ml' => $maLop,
                'mm' => $item['maMon'],
                'thu' => $item['thu'],
                'tiet' => $item['tiet'],
                'hk' => $hocKy,
                'nh' => $namHoc
            ]);
        }
    }

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Đã lưu thời khóa biểu thành công!']);

} catch (Exception $e) {
    $conn->rollBack();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Lỗi SQL: ' . $e->getMessage()]);
}
?>