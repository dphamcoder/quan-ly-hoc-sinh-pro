<?php
// api/getTongHop.php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0); // Tắt lỗi hiển thị ra màn hình để tránh hỏng JSON
error_reporting(E_ALL);

if (file_exists('../db.php')) require_once '../db.php'; 
elseif (file_exists('../../db.php')) require_once '../../db.php'; 
else { echo json_encode([]); exit; }

$maLop = $_GET['MaLop'] ?? '';
$hocKy = 1; // Mặc định HK1, bạn có thể lấy từ $_GET['HocKy']

if (!$maLop) { echo json_encode([]); exit; }

try {
    $conn = getConnection();

    // 1. Lấy danh sách học sinh và Hạnh kiểm
    $sqlHS = "SELECT H.MaHS, H.HoTenHS, HK.MaLHK AS HanhKiem
              FROM HOCSINH H
              LEFT JOIN HANHKIEM HK ON H.MaHS = HK.MaHS AND HK.HocKy = :hk
              WHERE H.MaLop = :maLop
              ORDER BY H.HoTenHS";
    $stmtHS = $conn->prepare($sqlHS);
    $stmtHS->execute(['maLop' => $maLop, 'hk' => $hocKy]);
    $students = $stmtHS->fetchAll(PDO::FETCH_ASSOC);

    // 2. Lấy tất cả điểm của lớp này
    $sqlDiem = "SELECT B.MaHS, M.TenMon, M.MaMon, D.HeSo, D.Diem
                FROM BANGDIEM B
                JOIN DIEMTHANHPHAN D ON B.MaBD = D.MaBD
                JOIN MONHOC M ON B.MaMon = M.MaMon
                WHERE B.MaHS IN (SELECT MaHS FROM HOCSINH WHERE MaLop = :maLop)";
    $stmtDiem = $conn->prepare($sqlDiem);
    $stmtDiem->execute(['maLop' => $maLop]);
    $allScores = $stmtDiem->fetchAll(PDO::FETCH_ASSOC);

    // 3. Xử lý tính toán
    $result = [];

    foreach ($students as $hs) {
        $maHS = $hs['MaHS'];
        $myScores = array_filter($allScores, function($item) use ($maHS) {
            return $item['MaHS'] === $maHS;
        });

        // Nhóm điểm theo môn
        $subjects = [];
        foreach ($myScores as $s) {
            $maMon = $s['MaMon'];
            if (!isset($subjects[$maMon])) {
                $subjects[$maMon] = ['total' => 0, 'count' => 0];
            }
            // Tính tổng điểm * hệ số
            $subjects[$maMon]['total'] += $s['Diem'] * $s['HeSo'];
            $subjects[$maMon]['count'] += $s['HeSo'];
        }

        // Tính ĐTB từng môn
        $finalSubjectScores = [];
        $sumDTB = 0;
        $countSubjects = 0;

        // Danh sách các môn cần hiển thị (Mapping theo DB của bạn)
        // MH01: Toán, MH02: Lý, MH03: Hóa, MH04: Sinh, MH05: Tin, MH06: Văn
        // MH07: Sử, MH08: Địa, MH09: GDCD, MH10: Anh, MH11: TD
        $listMon = ['MH01', 'MH06', 'MH10', 'MH02', 'MH03', 'MH04', 'MH07', 'MH08', 'MH09', 'MH05', 'MH11'];

        foreach ($listMon as $monCode) {
            if (isset($subjects[$monCode]) && $subjects[$monCode]['count'] > 0) {
                $dtbMon = round($subjects[$monCode]['total'] / $subjects[$monCode]['count'], 1);
                $finalSubjectScores[$monCode] = $dtbMon;
                
                // Các môn tính điểm (trừ Thể dục nếu môn này chỉ đánh giá Đạt/Không Đạt)
                // Ở đây giả sử Thể dục cũng tính điểm số
                $sumDTB += $dtbMon;
                $countSubjects++;
            } else {
                $finalSubjectScores[$monCode] = ""; // Chưa có điểm
            }
        }

        // Tính ĐTB Cả Học Kỳ
        $dtbChung = ($countSubjects > 0) ? round($sumDTB / $countSubjects, 1) : "";

        // Xét Danh Hiệu (Logic cơ bản)
        $danhHieu = "";
        $hk = $hs['HanhKiem'];
        
        if ($dtbChung !== "" && $hk) {
            if ($dtbChung >= 8.0 && $hk == 'Tốt') {
                $danhHieu = "HS Giỏi";
            } elseif ($dtbChung >= 6.5 && ($hk == 'Tốt' || $hk == 'Khá')) {
                $danhHieu = "HS Tiên Tiến";
            }
        }

        $result[] = [
            'name' => $hs['HoTenHS'],
            'scores' => $finalSubjectScores, // Mảng điểm các môn
            'dtb' => $dtbChung,
            'hk' => $hk,
            'danhHieu' => $danhHieu
        ];
    }

    echo json_encode($result);

} catch (Exception $e) {
    echo json_encode([]);
}
?>