<?php
header('Content-Type: application/json; charset=utf-8');

if (file_exists('../db.php')) require_once '../db.php'; 
elseif (file_exists('../../db.php')) require_once '../../db.php'; 
else { echo json_encode([]); exit; }

$maLop = $_GET['MaLop'] ?? '';
$maMon = $_GET['MaMon'] ?? '';

if ($maLop && $maMon) {
    try {
        $conn = getConnection();
        
        // 1. Lấy danh sách HS
        $stmtHS = $conn->prepare("SELECT MaHS, HoTenHS FROM HOCSINH WHERE MaLop = :maLop ORDER BY HoTenHS");
        $stmtHS->execute(['maLop' => $maLop]);
        $hocSinhs = $stmtHS->fetchAll(PDO::FETCH_ASSOC);

        // 2. Lấy điểm
        $stmtDiem = $conn->prepare("
            SELECT B.MaHS, D.HeSo, D.Diem 
            FROM BANGDIEM B 
            JOIN DIEMTHANHPHAN D ON B.MaBD = D.MaBD 
            WHERE B.MaMon = :maMon AND B.MaHS IN (SELECT MaHS FROM HOCSINH WHERE MaLop = :maLop)
        ");
        $stmtDiem->execute(['maMon' => $maMon, 'maLop' => $maLop]);
        $diems = $stmtDiem->fetchAll(PDO::FETCH_ASSOC);

        // 3. Ghép dữ liệu
        foreach ($hocSinhs as &$hs) {
            $hs['DiemM1_1'] = ''; $hs['DiemM1_2'] = ''; $hs['DiemM1_3'] = '';
            $hs['DiemM2_1'] = ''; $hs['DiemM2_2'] = '';
            $hs['DiemThi'] = '';
            $hs['DTB'] = '';

            $myGrades = array_filter($diems, function($d) use ($hs) { return $d['MaHS'] == $hs['MaHS']; });

            $countM1=1; $countM2=1; $total=0; $countTotal=0;

            foreach ($myGrades as $g) {
                $val = floatval($g['Diem']);
                $heso = intval($g['HeSo']);
                if ($heso == 1) {
                    if ($countM1 <= 3) { $hs["DiemM1_$countM1"] = $val; $countM1++; }
                    $total += $val; $countTotal++;
                } elseif ($heso == 2) {
                    if ($countM2 <= 2) { $hs["DiemM2_$countM2"] = $val; $countM2++; }
                    $total += $val * 2; $countTotal += 2;
                } elseif ($heso == 3) {
                    $hs["DiemThi"] = $val;
                    $total += $val * 3; $countTotal += 3;
                }
            }
            if ($countTotal > 0) $hs['DTB'] = round($total / $countTotal, 1);
        }
        echo json_encode($hocSinhs);
    } catch (Exception $e) { echo json_encode([]); }
} else { echo json_encode([]); }
?>