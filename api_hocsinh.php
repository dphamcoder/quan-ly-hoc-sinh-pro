<?php
// File: API/api_hocsinh.php
require_once '../db.php';
header('Content-Type: text/plain; charset=utf-8');

$action = $_POST['action'] ?? '';

// --- 1. NHẬN TOÀN BỘ DỮ LIỆU TỪ FORM ---
$maHS = $_POST['MaHS'] ?? '';
$tenHS = $_POST['HoTenHS'] ?? '';
$maDinhDanh = $_POST['MaDinhDanh'] ?? ''; 
$ngaySinh = $_POST['NgaySinh'] ?? '';     
$gioiTinh = $_POST['GioiTinh'] ?? '';
$maLop = $_POST['MaLop'] ?? '';
$sdt = $_POST['SoDT'] ?? '';
$email = $_POST['Email'] ?? '';
$hoKhau = $_POST['HoKhau'] ?? '';
$queQuan = $_POST['QueQuan'] ?? '';       
$danToc = $_POST['DanToc'] ?? '';
$tonGiao = $_POST['TonGiao'] ?? '';
$hoTenBo = $_POST['HoTenBo'] ?? '';
$ngheBo = $_POST['NgheNghiepBo'] ?? '';
$hoTenMe = $_POST['HoTenMe'] ?? '';
$ngheMe = $_POST['NgheNghiepMe'] ?? '';

// Mặc định
$maTruong = 'THPT01'; 
$maTinhTrang = 'Đang học';

try {
    // --- VALIDATION CƠ BẢN ---
    if ($action === 'add' || $action === 'edit') {
        if (empty($maHS) || empty($tenHS)) {
            echo "Lỗi: Mã học sinh và Họ tên là bắt buộc!"; 
            exit;
        }
    }

    if ($action === 'add') {
        // --- THÊM MỚI ---
        
        // 1. Kiểm tra trùng mã bên HOCSINH
        $check = $conn->prepare("SELECT MaHS FROM HOCSINH WHERE MaHS = ?");
        $check->execute([$maHS]);
        if ($check->rowCount() > 0) { echo "Lỗi: Mã học sinh '$maHS' đã tồn tại!"; exit; }

        // 2. Kiểm tra trùng mã bên TAIKHOAN (để tránh lỗi)
        $checkTK = $conn->prepare("SELECT MaTK FROM TAIKHOAN WHERE MaTK = ?");
        $checkTK->execute([$maHS]);
        if ($checkTK->rowCount() > 0) { echo "Lỗi: Tài khoản '$maHS' đã tồn tại trong hệ thống!"; exit; }

        // 3. Insert vào bảng HOCSINH
        $sql = "INSERT INTO HOCSINH (
                    MaHS, HoTenHS, MaDinhDanh, GioiTinh, NgaySinh, S0DT, Email, 
                    DanToc, TonGiao, HoKhau, QueQuan, 
                    HoTenBo, NgheNghiepBo, HoTenMe, NgheNghiepMe, 
                    MaTinhTrang, MaTruong, MaLop
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $result = $stmt->execute([
            $maHS, $tenHS, $maDinhDanh, $gioiTinh, $ngaySinh, $sdt, $email,
            $danToc, $tonGiao, $hoKhau, $queQuan,
            $hoTenBo, $ngheBo, $hoTenMe, $ngheMe,
            $maTinhTrang, $maTruong, $maLop
        ]);

        if ($result) {
            // --- LOGIC TỰ TẠO TÀI KHOẢN ---
            try {
                $defaultPass = '123456'; 
                $role = 'HOCSINH';
                $status = 1; // 1 = Kích hoạt

                $sqlTK = "INSERT INTO TAIKHOAN (MaTK, TenTK, MatKhau, ChucVu, SDT, Email, TrangThai) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)";
                
                $stmtTK = $conn->prepare($sqlTK);
                $stmtTK->execute([$maHS, $tenHS, $defaultPass, $role, $sdt, $email, $status]);

                echo "Thêm học sinh và tạo tài khoản thành công!";
            } catch (PDOException $e) {
                // Nếu thêm HS được nhưng tạo TK lỗi (ít khi xảy ra vì đã check trùng)
                echo "Thêm HS thành công, nhưng lỗi tạo Tài khoản: " . $e->getMessage();
            }
        } else {
            echo "Thêm thất bại!";
        }
    } 
    
    elseif ($action === 'edit') {
        // --- CẬP NHẬT ---
        $sql = "UPDATE HOCSINH SET 
                HoTenHS=?, MaDinhDanh=?, GioiTinh=?, NgaySinh=?, S0DT=?, Email=?, 
                DanToc=?, TonGiao=?, HoKhau=?, QueQuan=?, 
                HoTenBo=?, NgheNghiepBo=?, HoTenMe=?, NgheNghiepMe=?, MaLop=?
                WHERE MaHS=?";
        
        $stmt = $conn->prepare($sql);
        $result = $stmt->execute([
            $tenHS, $maDinhDanh, $gioiTinh, $ngaySinh, $sdt, $email,
            $danToc, $tonGiao, $hoKhau, $queQuan,
            $hoTenBo, $ngheBo, $hoTenMe, $ngheMe, $maLop,
            $maHS // Điều kiện WHERE
        ]);

        if ($result) {
            // Đồng bộ cập nhật thông tin sang bảng TAIKHOAN
            try {
                $sqlUpdateTK = "UPDATE TAIKHOAN SET TenTK=?, SDT=?, Email=? WHERE MaTK=?";
                $stmtUpdateTK = $conn->prepare($sqlUpdateTK);
                $stmtUpdateTK->execute([$tenHS, $sdt, $email, $maHS]);
            } catch (Exception $ex) {
                // Bỏ qua lỗi cập nhật tài khoản nếu có (không quá quan trọng)
            }
            echo "Cập nhật thành công!";
        } else {
            echo "Cập nhật thất bại (Có thể dữ liệu không thay đổi)!";
        }
    } 
    
    elseif ($action === 'delete') {
        // --- XÓA ---
        try {
            // 1. Xóa Tài khoản trước để tránh lỗi khóa ngoại
            $conn->prepare("DELETE FROM TAIKHOAN WHERE MaTK = ?")->execute([$maHS]);
            
            // 2. Xóa Học sinh
            $stmt = $conn->prepare("DELETE FROM HOCSINH WHERE MaHS = ?");
            if ($stmt->execute([$maHS])) echo "Xóa học sinh và tài khoản thành công!";
            else echo "Xóa thất bại (Có thể do học sinh đã có điểm số)!";
        } catch (PDOException $e) {
            echo "Lỗi xóa: " . $e->getMessage();
        }
    }

} catch (PDOException $e) {
    echo "Lỗi hệ thống: " . $e->getMessage();
}
?>