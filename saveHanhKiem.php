<?php
// api/saveHanhKiem.php
header('Content-Type: application/json; charset=utf-8');

if (file_exists('../db.php')) require_once '../db.php'; 
elseif (file_exists('../../db.php')) require_once '../../db.php'; 
else { http_response_code(500); echo json_encode(['success'=>false, 'message'=>'Thiếu db.php']); exit; }

$input = json_decode(file_get_contents('php://input'), true);
$data = $input['Data'] ?? [];
$hocKy = 1; // Mặc định HK1

if (!empty($data)) {
    try {
        $conn = getConnection();
        $conn->beginTransaction();

        foreach ($data as $item) {
            $maHS = $item['id'];
            $xepLoai = $item['rank'];

            // Bỏ qua nếu không có đánh giá
            if ($xepLoai === "" || $xepLoai === null) continue;

            // 1. Kiểm tra xem HS này đã có hạnh kiểm HK1 chưa
            $checkSql = "SELECT MaHK FROM HANHKIEM WHERE MaHS = :maHS AND HocKy = :hk";
            $stmtCheck = $conn->prepare($checkSql);
            $stmtCheck->execute(['maHS' => $maHS, 'hk' => $hocKy]);
            $existingRow = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if ($existingRow) {
                // 2A. Đã có -> UPDATE
                $updateSql = "UPDATE HANHKIEM SET MaLHK = :xl WHERE MaHK = :maHK";
                $stmtUpdate = $conn->prepare($updateSql);
                $stmtUpdate->execute(['xl' => $xepLoai, 'maHK' => $existingRow['MaHK']]);
            } else {
                // 2B. Chưa có -> INSERT
                // Tạo MaHK ngẫu nhiên (HK + 8 số) để tránh trùng
                $newMaHK = "HK" . rand(10000000, 99999999);
                
                $insertSql = "INSERT INTO HANHKIEM (MaHK, MaHS, HocKy, MaLHK) VALUES (:maHK, :maHS, :hk, :xl)";
                $stmtInsert = $conn->prepare($insertSql);
                $stmtInsert->execute([
                    'maHK' => $newMaHK,
                    'maHS' => $maHS,
                    'hk' => $hocKy,
                    'xl' => $xepLoai
                ]);
            }
        }
        $conn->commit();
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        $conn->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Không có dữ liệu']);
}
?>