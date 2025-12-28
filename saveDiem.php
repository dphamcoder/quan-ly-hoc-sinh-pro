<?php
// api/saveDiem.php
header('Content-Type: application/json; charset=utf-8');

if (file_exists('../db.php')) { require_once '../db.php'; } 
elseif (file_exists('../../db.php')) { require_once '../../db.php'; } 
else { http_response_code(500); echo json_encode(['error' => 'Không tìm thấy db.php']); exit; }

$input = json_decode(file_get_contents('php://input'), true);

$maLop = $input['MaLop'] ?? '';
$maMon = $input['MaMon'] ?? '';
$data  = $input['Data']  ?? [];

if ($maLop && $maMon && !empty($data)) {
    try {
        $conn = getConnection();
        $conn->beginTransaction();

        foreach ($data as $student) {
            $maHS = $student['MaHS'];
            $hocKy = 1; 
            
            // 1. Kiểm tra xem đã có Bảng điểm chưa
            $stmtCheck = $conn->prepare("SELECT MaBD FROM BANGDIEM WHERE MaHS = :maHS AND MaMon = :maMon");
            $stmtCheck->execute(['maHS' => $maHS, 'maMon' => $maMon]);
            $rowBD = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if ($rowBD) {
                $maBD = $rowBD['MaBD'];
                // Xóa điểm cũ
                $stmtDel = $conn->prepare("DELETE FROM DIEMTHANHPHAN WHERE MaBD = :maBD");
                $stmtDel->execute(['maBD' => $maBD]);
            } else {
                // === SỬA LỖI TẠI ĐÂY: Tạo mã ngắn hơn (8 số ngẫu nhiên) ===
                // Tổng độ dài: 2 chữ "BD" + 8 số = 10 ký tự (Vừa đủ VARCHAR(10))
                $maBD = "BD" . rand(10000000, 99999999);
                
                // Kiểm tra trùng lặp (tuy xác suất thấp nhưng cho an toàn)
                while(true) {
                    $checkID = $conn->prepare("SELECT MaBD FROM BANGDIEM WHERE MaBD = :id");
                    $checkID->execute(['id' => $maBD]);
                    if($checkID->rowCount() == 0) break;
                    $maBD = "BD" . rand(10000000, 99999999);
                }

                $stmtIns = $conn->prepare("INSERT INTO BANGDIEM (MaBD, HocKy, MaHS, MaMon) VALUES (:maBD, :hk, :maHS, :maMon)");
                $stmtIns->execute(['maBD' => $maBD, 'hk' => $hocKy, 'maHS' => $maHS, 'maMon' => $maMon]);
            }

            // 2. Lưu điểm thành phần
            $scores = $student['Diem'];
            foreach ($scores as $heSo => $listDiem) {
                foreach ($listDiem as $diemVal) {
                    if ($diemVal !== "" && $diemVal !== null) {
                        // === SỬA LỖI TẠI ĐÂY: Tạo mã ngắn cho Điểm TP ===
                        // "D" + 9 số ngẫu nhiên = 10 ký tự
                        $maDTP = "D" . rand(100000000, 999999999);

                        $sqlDiem = "INSERT INTO DIEMTHANHPHAN (MaDTP, MaBD, MaMon, HeSo, Diem) VALUES (:id, :maBD, :maMon, :hs, :val)";
                        $stmtDiem = $conn->prepare($sqlDiem);
                        $stmtDiem->execute([
                            'id' => $maDTP,
                            'maBD' => $maBD,
                            'maMon' => $maMon,
                            'hs' => $heSo,
                            'val' => $diemVal
                        ]);
                    }
                }
            }
        }

        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Lưu điểm thành công!']);

    } catch (Exception $e) {
        $conn->rollBack();
        // Trả về lỗi chi tiết để dễ debug
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Lỗi SQL: ' . $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
}
?>