<?php
// File: api/getBangDiemHS.php
header('Content-Type: application/json; charset=utf-8');

if (file_exists('../db.php')) require_once '../db.php'; 
elseif (file_exists('../../db.php')) require_once '../../db.php'; 
else { echo json_encode([]); exit; }

$maHS = $_GET['MaHS'] ?? '';
$hocKy = $_GET['HocKy'] ?? 1;

if ($maHS) {
    try {
        $conn = getConnection();
        
        // 1. Lấy tất cả môn học
        $stmtMon = $conn->query("SELECT MaMon, TenMon FROM MONHOC");
        $dsMon = $stmtMon->fetchAll(PDO::FETCH_ASSOC);

        // 2. Lấy tất cả điểm của HS này trong học kỳ
        $sql = "SELECT B.MaMon, D.HeSo, D.Diem 
                FROM BANGDIEM B
                JOIN DIEMTHANHPHAN D ON B.MaBD = D.MaBD
                WHERE B.MaHS = :maHS AND B.HocKy = :hk";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['maHS' => $maHS, 'hk' => $hocKy]);
        $allScores = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 3. Ghép điểm vào từng môn để trả về JSON chuẩn
        $result = [];
        foreach ($dsMon as $mon) {
            $maMon = $mon['MaMon'];
            
            // Lọc điểm của môn này
            $myScores = array_filter($allScores, function($item) use ($maMon) {
                return $item['MaMon'] === $maMon;
            });

            // Cấu trúc dữ liệu trả về cho JS
            $subjectData = [
                'name' => $mon['TenMon'],
                'hs1' => [],
                'hs2' => [],
                'hs3' => '',
                'avg' => null
            ];

            $total = 0; 
            $count = 0;

            foreach ($myScores as $s) {
                $val = floatval($s['Diem']);
                $heso = intval($s['HeSo']);

                if ($heso == 1) {
                    $subjectData['hs1'][] = $val;
                    $total += $val; $count++;
                } elseif ($heso == 2) {
                    $subjectData['hs2'][] = $val;
                    $total += $val * 2; $count += 2;
                } elseif ($heso == 3) {
                    $subjectData['hs3'] = $val;
                    $total += $val * 3; $count += 3;
                }
            }

            // Tính ĐTB Môn
            if ($count > 0) {
                $subjectData['avg'] = round($total / $count, 1);
            }

            // Đảm bảo mảng hs1, hs2 đủ độ dài để bảng không bị lệch
            while(count($subjectData['hs1']) < 3) $subjectData['hs1'][] = '';
            while(count($subjectData['hs2']) < 2) $subjectData['hs2'][] = '';

            $result[] = $subjectData;
        }

        echo json_encode($result);

    } catch (Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
} else {
    echo json_encode([]);
}
?>