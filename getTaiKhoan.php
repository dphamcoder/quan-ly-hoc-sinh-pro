<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../DAL/taikhoan.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $taiKhoans = getAllTaiKhoan();

    // Convert object → array
    $result = array_map(fn($tk) => [
        'id' => $tk->getMaTK(),
        'name' => $tk->getTenTK(),
        'role' => $tk->getChucVu(),
        'email' => $tk->getEmail(),
        'phone' => $tk->getSDT(),
        'status' => $tk->getTrangThai() == 1 ? 'Đã kích hoạt' : 'Chưa kích hoạt'
    ], $taiKhoans);

    echo json_encode($result);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
