<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../DAL/hocsinh.php';

header('Content-Type: application/json; charset=utf-8');

try {

    if (!isset($_GET['MaHS']) || empty($_GET['MaHS'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Thiếu mã học sinh']);
        exit;
    }

    $mahs = $_GET['MaHS'];

    $hocSinhs = getHocSinhByMaHS($mahs);

    if (count($hocSinhs) === 0) {
        echo json_encode([]);
        exit;
    }

    // Convert object → array
    $result = array_map(function ($hs) {
        return [
            'MaHS' => $hs->getMaHS(),
            'HoTenHS' => $hs->getHoTenHS(),
            'MaDinhDanh' => $hs->getMaDinhDanh(),
            'GioiTinh' => $hs->getGioiTinh(),
            'NgaySinh' => $hs->getNgaySinh(),
            'SoDT' => $hs->getSoDT(),
            'Email' => $hs->getEmail(),
            'DanToc' => $hs->getDanToc(),
            'TonGiao' => $hs->getTonGiao(),
            'HoKhau' => $hs->getHoKhau(),
            'QueQuan' => $hs->getQueQuan(),
            'HoTenBo' => $hs->getHoTenBo(),
            'NgheNghiepBo' => $hs->getNgheNghiepBo(),
            'HoTenMe' => $hs->getHoTenMe(),
            'NgheNghiepMe' => $hs->getNgheNghiepMe(),
            'MaTinhTrang' => $hs->getMaTinhTrang(),
            'MaTruong' => $hs->getMaTruong(),
            'MaLop' => $hs->getMaLop()
        ];
    }, $hocSinhs);

    echo json_encode($result);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>