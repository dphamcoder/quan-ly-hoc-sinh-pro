<?php
// File: api/xuLyTaiKhoan.php
require_once '../db.php'; // Gọi file db.php từ thư mục cha
header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

switch ($action) {
    // 1. LẤY DANH SÁCH
    case 'fetch':
        try {
            $stmt = $conn->query("SELECT * FROM taikhoan ORDER BY TenTK ASC");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data);
        } catch (PDOException $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;

    // 2. LƯU (THÊM HOẶC SỬA)
    case 'save':
        $type = $_POST['action_type'] ?? ''; 
        $ma = $_POST['ma'] ?? '';
        $ten = $_POST['ten'] ?? '';
        $pass = $_POST['pass'] ?? '';
        $role = $_POST['role'] ?? '';
        $email = $_POST['email'] ?? '';
        $sdt = $_POST['sdt'] ?? '';
        $status = isset($_POST['status']) ? (int)$_POST['status'] : 0;

        try {
            if ($type === 'insert') {
                // --- XỬ LÝ THÊM MỚI ---
                // Kiểm tra trùng mã
                $check = $conn->prepare("SELECT MaTK FROM taikhoan WHERE MaTK = ?");
                $check->execute([$ma]);
                if ($check->rowCount() > 0) {
                    echo json_encode(['success' => false, 'error' => 'Mã tài khoản đã tồn tại!']);
                    exit;
                }

                $stmt = $conn->prepare("INSERT INTO taikhoan (MaTK, TenTK, MatKhau, ChucVu, Email, SDT, TrangThai) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $success = $stmt->execute([$ma, $ten, $pass, $role, $email, $sdt, $status]);
                
                echo json_encode(['success' => $success]);
            } 
            else if ($type === 'update') {
                // --- XỬ LÝ CẬP NHẬT ---
                if (empty($ma)) {
                    echo json_encode(['success' => false, 'error' => 'Thiếu mã tài khoản']);
                    exit;
                }

                // Câu lệnh SQL cơ bản
                $sql = "UPDATE taikhoan SET TenTK = :ten, ChucVu = :role, Email = :email, SDT = :sdt, TrangThai = :status";
                $params = [
                    ':ten' => $ten,
                    ':role' => $role,
                    ':email' => $email,
                    ':sdt' => $sdt,
                    ':status' => $status,
                    ':ma' => $ma
                ];

                // Chỉ cập nhật mật khẩu nếu người dùng có nhập mới (tránh bị reset thành rỗng)
                if (!empty($pass)) {
                    $sql .= ", MatKhau = :pass";
                    $params[':pass'] = $pass;
                }

                $sql .= " WHERE MaTK = :ma";

                $stmt = $conn->prepare($sql);
                $stmt->execute($params);

                echo json_encode(['success' => true]);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Lỗi Database: ' . $e->getMessage()]);
        }
        break;

    // 3. XÓA TÀI KHOẢN
    case 'delete':
        $ma = $_POST['ma'] ?? '';
        try {
            // Kiểm tra ràng buộc khóa ngoại (nếu có)
            $stmt = $conn->prepare("DELETE FROM taikhoan WHERE MaTK = ?");
            $success = $stmt->execute([$ma]);
            
            if ($success && $stmt->rowCount() > 0) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => "Không tìm thấy tài khoản hoặc không thể xóa!"]);
            }
        } catch (PDOException $e) {
            // Lỗi 23000 là lỗi ràng buộc dữ liệu (FK)
            if ($e->getCode() == '23000') {
                echo json_encode(['success' => false, 'error' => "Không thể xóa: Tài khoản đang được sử dụng ở bảng khác."]);
            } else {
                echo json_encode(['success' => false, 'error' => "Lỗi xóa: " . $e->getMessage()]);
            }
        }
        break;

    default:
        echo json_encode(['error' => 'Hành động không hợp lệ']);
        break;
}
?>