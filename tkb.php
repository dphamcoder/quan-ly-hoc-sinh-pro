<?php
require_once __DIR__ . '/../db.php';
class THOIKHOABIEU
{
    // Thuộc tính
    private $MaTKB;
    private $MaLop;
    private $MaMon;
    private $TenMon;
    private $Thu;
    private $Tiet;
    private $HocKy;
    private $NamHoc;

    // Constructor
      public function __construct($MaTKB, $MaLop, $MaMon, $TenMon, $Thu, $Tiet, $HocKy, $NamHoc) {
        $this->MaTKB = $MaTKB;
        $this->MaLop = $MaLop;
        $this->MaMon = $MaMon;
        $this->TenMon = $TenMon;
        $this->Thu = $Thu;
        $this->Tiet = $Tiet;
        $this->HocKy = $HocKy;
        $this->NamHoc = $NamHoc;
    }

    // Getter & Setter
    public function getMaTKB() {
        return $this->MaTKB;
    }
    public function setMaTKB($MaTKB) {
        $this->MaTKB = $MaTKB;
    }

    public function getMaLop() {
        return $this->MaLop;
    }
    public function setMaLop($MaLop) {
        $this->MaLop = $MaLop;
    }

    public function getMaMon() {
        return $this->MaMon;
    }
    public function setMaMon($MaMon) {
        $this->MaMon = $MaMon;
    }
    public function getTenMon() {
        return $this->TenMon;
    }
    public function setTenMon($TenMon) {
        $this->TenMon = $TenMon;
    }
    public function getThu() {
        return $this->Thu;
    }
    public function setThu($Thu) {
        $this->Thu = $Thu;
    }

    public function getTiet() {
        return $this->Tiet;
    }
    public function setTiet($Tiet) {
        $this->Tiet = $Tiet;
    }

    public function getHocKy() {
        return $this->HocKy;
    }
    public function setHocKy($HocKy) {
        $this->HocKy = $HocKy;
    }

    public function getNamHoc() {
        return $this->NamHoc;
    }
    public function setNamHoc($NamHoc) {
        $this->NamHoc = $NamHoc;
    }
}

function getTKBByMaLop($malop, $hocKy, $namHoc) {
    $conn = getConnection();

    $sql = "SELECT 
                tkb.MaTKB,
                tkb.MaLop,
                tkb.MaMon,
                mh.TenMon,
                tkb.Thu,
                tkb.Tiet,
                tkb.HocKy,
                tkb.NamHoc
            FROM THOIKHOABIEU tkb
            JOIN MONHOC mh ON tkb.MaMon = mh.MaMon
            WHERE tkb.MaLop = :MaLop
              AND tkb.HocKy = :HocKy
              AND tkb.NamHoc = :NamHoc
            ORDER BY tkb.Thu, tkb.Tiet";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':MaLop', $malop);
    $stmt->bindParam(':HocKy', $hocKy);
    $stmt->bindParam(':NamHoc', $namHoc);
    $stmt->execute();

    $tkbList = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $tkbList[] = new THOIKHOABIEU(
            $row['MaTKB'],
            $row['MaLop'],
            $row['MaMon'],
            $row['TenMon'],
            $row['Thu'],
            $row['Tiet'],
            $row['HocKy'],
            $row['NamHoc']
        );
    }

    return $tkbList;
}

?>
