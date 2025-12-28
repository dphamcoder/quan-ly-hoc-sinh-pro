<?php
require_once __DIR__ . '/../db.php';
class LOPHOC
{
    private $MaLop;
    private $TenLop;
    private $SiSoThucTe;
    private $SiSoDuKien;
    private $MaKhoi;
    private $NamHoc;
    private $MaGV_CN;
    private $MaTruong;

    // Constructor
    public function __construct(
        $MaLop,
        $TenLop,
        $SiSoThucTe,
        $SiSoDuKien,
        $MaKhoi,
        $NamHoc,
        $MaGV_CN,
        $MaTruong
    ) {
        $this->MaLop = $MaLop;
        $this->TenLop = $TenLop;
        $this->SiSoThucTe = $SiSoThucTe;
        $this->SiSoDuKien = $SiSoDuKien;
        $this->MaKhoi = $MaKhoi;
        $this->NamHoc = $NamHoc;
        $this->MaGV_CN = $MaGV_CN;
        $this->MaTruong = $MaTruong;
    }

    // Getter & Setter
    public function getMaLop() {
        return $this->MaLop;
    }

    public function setMaLop($MaLop) {
        $this->MaLop = $MaLop;
    }

    public function getTenLop() {
        return $this->TenLop;
    }

    public function setTenLop($TenLop) {
        $this->TenLop = $TenLop;
    }

    public function getSiSoThucTe() {
        return $this->SiSoThucTe;
    }

    public function setSiSoThucTe($SiSoThucTe) {
        $this->SiSoThucTe = $SiSoThucTe;
    }

    public function getSiSoDuKien() {
        return $this->SiSoDuKien;
    }

    public function setSiSoDuKien($SiSoDuKien) {
        $this->SiSoDuKien = $SiSoDuKien;
    }

    public function getMaKhoi() {
        return $this->MaKhoi;
    }

    public function setMaKhoi($MaKhoi) {
        $this->MaKhoi = $MaKhoi;
    }

    public function getNamHoc() {
        return $this->NamHoc;
    }

    public function setNamHoc($NamHoc) {
        $this->NamHoc = $NamHoc;
    }

    public function getMaGV_CN() {
        return $this->MaGV_CN;
    }

    public function setMaGV_CN($MaGV_CN) {
        $this->MaGV_CN = $MaGV_CN;
    }

    public function getMaTruong() {
        return $this->MaTruong;
    }

    public function setMaTruong($MaTruong) {
        $this->MaTruong = $MaTruong;
    }
}

function getAllLopHoc(): array {
    $conn = getConnection();

    $sql = "SELECT * FROM  LOPHOC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $listLopHoc = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $lopHoc = new LOPHOC(
            $row['MaLop'],
            $row['TenLop'],
            $row['SiSoThucTe'],
            $row['SiSoDuKien'],
            $row['MaKhoi'],
            $row['NamHoc'],
            $row['MaGV_CN'],
            $row['MaTruong']
        );

        $listLopHoc[] = $lopHoc;
    }

    return $listLopHoc;
}

function getLopHocByMaLop($MaLop): LOPHOC|null {
    $conn = getConnection();

    $sql = "SELECT * FROM LOPHOC WHERE MaLop = :MaLop";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':MaLop', $MaLop);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        return new LOPHOC(
            $row['MaLop'],
            $row['TenLop'],
            $row['SiSoThucTe'],
            $row['SiSoDuKien'],
            $row['MaKhoi'],
            $row['NamHoc'],
            $row['MaGV_CN'],
            $row['MaTruong']
        );
    }

    return null;

    
}


// ==================================================================
// PHẦN BỔ SUNG: DÙNG CHO CHỨC NĂNG GIÁO VIÊN
// ==================================================================

// 1. Class chứa thông tin Lớp + Môn học
class LopGiangDay {
    public $MaLop;
    public $TenLop;
    public $MaMon;
    public $TenMon;

    public function __construct($MaLop, $TenLop, $MaMon, $TenMon) {
        $this->MaLop = $MaLop;
        $this->TenLop = $TenLop;
        $this->MaMon = $MaMon;
        $this->TenMon = $TenMon;
    }
}

// 2. Hàm lấy danh sách lớp và môn theo mã Giáo Viên (Từ bảng PCGD)
function getLopByGiaoVien($maGV): array {
    $conn = getConnection();
    
    // Join 3 bảng: PCGD (Phân công) - LOPHOC (Lấy tên lớp) - MONHOC (Lấy tên môn)
    $sql = "SELECT L.MaLop, L.TenLop, M.MaMon, M.TenMon 
            FROM PCGD P
            JOIN LOPHOC L ON P.MaLop = L.MaLop
            JOIN MONHOC M ON P.MaMon = M.MaMon
            WHERE P.MaGV = :maGV";
            
    $stmt = $conn->prepare($sql);
    $stmt->execute(['maGV' => $maGV]);
    
    $result = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Trả về đối tượng LopGiangDay chứa cả tên lớp và tên môn
        $result[] = new LopGiangDay(
            $row['MaLop'], 
            $row['TenLop'], 
            $row['MaMon'], 
            $row['TenMon']
        );
    }
    return $result;
}
// Hàm lấy danh sách lớp mà Giáo viên làm CHỦ NHIỆM
function getLopChuNhiem($maGV) {
    $conn = getConnection();
    // Tìm trong bảng LOPHOC, cột MaGV_CN
    $sql = "SELECT * FROM LOPHOC WHERE MaGV_CN = :maGV";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute(['maGV' => $maGV]);
    
    $result = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Tận dụng class LopGiangDay để trả về dữ liệu cho đồng bộ giao diện
        // Vì là GVCN nên coi như môn học là "Chủ Nhiệm"
        $result[] = new LopGiangDay(
            $row['MaLop'], 
            $row['TenLop'], 
            'CN',          // Mã môn giả
            'Chủ Nhiệm'    // Tên môn hiển thị
        );
    }
    return $result;
}

?>
