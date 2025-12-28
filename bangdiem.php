<?php
require_once __DIR__ . '/../db.php';
class BANGDIEM
{
    // Thuộc tính
    private $MaBD;
    private $HocKy;
    private $MaHS;
    private $MaMon;

    // Constructor
    public function __construct($MaBD, $HocKy, $MaHS, $MaMon)
    {
        $this->MaBD = $MaBD;
        $this->HocKy = $HocKy;
        $this->MaHS = $MaHS;
        $this->MaMon = $MaMon;
    }

    // Getter & Setter
    public function getMaBD() {
        return $this->MaBD;
    }
    public function setMaBD($MaBD) {
        $this->MaBD = $MaBD;
    }

    public function getHocKy() {
        return $this->HocKy;
    }
    public function setHocKy($HocKy) {
        $this->HocKy = $HocKy;
    }

    public function getMaHS() {
        return $this->MaHS;
    }
    public function setMaHS($MaHS) {
        $this->MaHS = $MaHS;
    }

    public function getMaMon() {
        return $this->MaMon;
    }
    public function setMaMon($MaMon) {
        $this->MaMon = $MaMon;
    }
}
function getDiemByMaHS($maHS, $hocKy)
{
    $conn = getConnection();

    $sql = "
        SELECT
            MaMon,
            TenMon,

            MAX(CASE WHEN HeSo = 1 AND rn = 1 THEN Diem END) AS HS1_1,
            MAX(CASE WHEN HeSo = 1 AND rn = 2 THEN Diem END) AS HS1_2,
            MAX(CASE WHEN HeSo = 1 AND rn = 3 THEN Diem END) AS HS1_3,

            MAX(CASE WHEN HeSo = 2 AND rn = 1 THEN Diem END) AS HS2_1,
            MAX(CASE WHEN HeSo = 2 AND rn = 2 THEN Diem END) AS HS2_2,

            MAX(CASE WHEN HeSo = 3 AND rn = 1 THEN Diem END) AS HS3,

            ROUND(SUM(Diem * HeSo) / SUM(HeSo), 2) AS DiemTrungBinh

        FROM (
            SELECT
                mh.MaMon,
                mh.TenMon,
                dtp.HeSo,
                dtp.Diem,

                @rn := IF(@curMon = mh.MaMon AND @curHeSo = dtp.HeSo, @rn + 1, 1) AS rn,
                @curMon := mh.MaMon,
                @curHeSo := dtp.HeSo

            FROM bangdiem bd
            JOIN diemthanhphan dtp ON bd.MaBD = dtp.MaBD
            JOIN monhoc mh ON bd.MaMon = mh.MaMon
            JOIN (SELECT @rn := 0, @curMon := NULL, @curHeSo := NULL) vars

            WHERE bd.MaHS = ?
              AND bd.HocKy = ?

            ORDER BY mh.MaMon, dtp.HeSo, dtp.MaDTP
        ) t
        GROUP BY MaMon, TenMon
        ORDER BY TenMon
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$maHS, $hocKy]);

    $result = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $result[] = [
            'maMon' => $row['MaMon'],
            'name'  => $row['TenMon'],

            // HS1 (3 cột)
            'hs1' => [
                $row['HS1_1'] !== null ? (float)$row['HS1_1'] : '',
                $row['HS1_2'] !== null ? (float)$row['HS1_2'] : '',
                $row['HS1_3'] !== null ? (float)$row['HS1_3'] : ''
            ],

            // HS2 (2 cột)
            'hs2' => [
                $row['HS2_1'] !== null ? (float)$row['HS2_1'] : '',
                $row['HS2_2'] !== null ? (float)$row['HS2_2'] : ''
            ],

            // HS3 (1 cột)
            'hs3' => $row['HS3'] !== null ? (float)$row['HS3'] : '',

            // ĐTB đã tính sẵn
            'avg' => $row['DiemTrungBinh'] !== null
                        ? (float)$row['DiemTrungBinh']
                        : ''
        ];
    }

    return $result;
}

?>
