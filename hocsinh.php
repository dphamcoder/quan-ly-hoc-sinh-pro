<?php
require_once __DIR__ . '/../db.php';
class HOCSINH
{
    // Thuộc tính
    private $MaHS;
    private $HoTenHS;
    private $MaDinhDanh;
    private $GioiTinh;
    private $NgaySinh;
    private $SoDT;
    private $Email;
    private $DanToc;
    private $TonGiao;
    private $HoKhau;
    private $QueQuan;

    private $HoTenBo;
    private $NgheNghiepBo;
    private $HoTenMe;
    private $NgheNghiepMe;

    private $MaTinhTrang;
    private $MaTruong;
    private $MaLop;

    // Constructor
    public function __construct(
        $MaHS,
        $HoTenHS,
        $MaDinhDanh,
        $GioiTinh,
        $NgaySinh,
        $SoDT,
        $Email,
        $DanToc,
        $TonGiao,
        $HoKhau,
        $QueQuan,
        $HoTenBo,
        $NgheNghiepBo,
        $HoTenMe,
        $NgheNghiepMe,
        $MaTinhTrang,
        $MaTruong,
        $MaLop
    ) {
        $this->MaHS = $MaHS;
        $this->HoTenHS = $HoTenHS;
        $this->MaDinhDanh = $MaDinhDanh;
        $this->GioiTinh = $GioiTinh;
        $this->NgaySinh = $NgaySinh;
        $this->SoDT = $SoDT;
        $this->Email = $Email;
        $this->DanToc = $DanToc;
        $this->TonGiao = $TonGiao;
        $this->HoKhau = $HoKhau;
        $this->QueQuan = $QueQuan;
        $this->HoTenBo = $HoTenBo;
        $this->NgheNghiepBo = $NgheNghiepBo;
        $this->HoTenMe = $HoTenMe;
        $this->NgheNghiepMe = $NgheNghiepMe;
        $this->MaTinhTrang = $MaTinhTrang;
        $this->MaTruong = $MaTruong;
        $this->MaLop = $MaLop;
    }

    // Getter & Setter
    public function getMaHS() {
        return $this->MaHS;
    }
    public function setMaHS($MaHS) {
        $this->MaHS = $MaHS;
    }

    public function getHoTenHS() {
        return $this->HoTenHS;
    }
    public function setHoTenHS($HoTenHS) {
        $this->HoTenHS = $HoTenHS;
    }

    public function getMaDinhDanh() {
        return $this->MaDinhDanh;
    }
    public function setMaDinhDanh($MaDinhDanh) {
        $this->MaDinhDanh = $MaDinhDanh;
    }

    public function getGioiTinh() {
        return $this->GioiTinh;
    }
    public function setGioiTinh($GioiTinh) {
        $this->GioiTinh = $GioiTinh;
    }

    public function getNgaySinh() {
        return $this->NgaySinh;
    }
    public function setNgaySinh($NgaySinh) {
        $this->NgaySinh = $NgaySinh;
    }

    public function getSoDT() {
        return $this->SoDT;
    }
    public function setSoDT($SoDT) {
        $this->SoDT = $SoDT;
    }

    public function getEmail() {
        return $this->Email;
    }
    public function setEmail($Email) {
        $this->Email = $Email;
    }

    public function getDanToc() {
        return $this->DanToc;
    }
    public function setDanToc($DanToc) {
        $this->DanToc = $DanToc;
    }

    public function getTonGiao() {
        return $this->TonGiao;
    }
    public function setTonGiao($TonGiao) {
        $this->TonGiao = $TonGiao;
    }

    public function getHoKhau() {
        return $this->HoKhau;
    }
    public function setHoKhau($HoKhau) {
        $this->HoKhau = $HoKhau;
    }

    public function getQueQuan() {
        return $this->QueQuan;
    }
    public function setQueQuan($QueQuan) {
        $this->QueQuan = $QueQuan;
    }

    public function getHoTenBo() {
        return $this->HoTenBo;
    }
    public function setHoTenBo($HoTenBo) {
        $this->HoTenBo = $HoTenBo;
    }

    public function getNgheNghiepBo() {
        return $this->NgheNghiepBo;
    }
    public function setNgheNghiepBo($NgheNghiepBo) {
        $this->NgheNghiepBo = $NgheNghiepBo;
    }

    public function getHoTenMe() {
        return $this->HoTenMe;
    }
    public function setHoTenMe($HoTenMe) {
        $this->HoTenMe = $HoTenMe;
    }

    public function getNgheNghiepMe() {
        return $this->NgheNghiepMe;
    }
    public function setNgheNghiepMe($NgheNghiepMe) {
        $this->NgheNghiepMe = $NgheNghiepMe;
    }

    public function getMaTinhTrang() {
        return $this->MaTinhTrang;
    }
    public function setMaTinhTrang($MaTinhTrang) {
        $this->MaTinhTrang = $MaTinhTrang;
    }

    public function getMaTruong() {
        return $this->MaTruong;
    }
    public function setMaTruong($MaTruong) {
        $this->MaTruong = $MaTruong;
    }

    public function getMaLop() {
        return $this->MaLop;
    }
    public function setMaLop($MaLop) {
        $this->MaLop = $MaLop;
    }
}

function getHocSinhByMaLop($maLop) {
    $conn = getConnection();

    $sql = "SELECT * FROM HOCSINH WHERE MaLop = :MaLop";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':MaLop', $maLop);
    $stmt->execute();

    $hocSinh = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $hocSinh[] = new HOCSINH(
            $row['MaHS'],
            $row['HoTenHS'],
            $row['MaDinhDanh'],
            $row['GioiTinh'],
            $row['NgaySinh'],
            $row['SoDT'],
            $row['Email'],
            $row['DanToc'],
            $row['TonGiao'],
            $row['HoKhau'],
            $row['QueQuan'],
            $row['HoTenBo'],
            $row['NgheNghiepBo'],
            $row['HoTenMe'],
            $row['NgheNghiepMe'],
            $row['MaTinhTrang'],
            $row['MaTruong'],
            $row['MaLop']
        );
    }
    return $hocSinh;
} 

function getHocSinhByMaHS($mahs){
     $conn = getConnection();

    $sql = "SELECT * FROM HOCSINH WHERE MaHS = :MaHS";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':MaHS', $mahs);
    $stmt->execute();

    $hocSinh = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $hocSinh[] = new HOCSINH(
            $row['MaHS'],
            $row['HoTenHS'],
            $row['MaDinhDanh'],
            $row['GioiTinh'],
            $row['NgaySinh'],
            $row['SoDT'],
            $row['Email'],
            $row['DanToc'],
            $row['TonGiao'],
            $row['HoKhau'],
            $row['QueQuan'],
            $row['HoTenBo'],
            $row['NgheNghiepBo'],
            $row['HoTenMe'],
            $row['NgheNghiepMe'],
            $row['MaTinhTrang'],
            $row['MaTruong'],
            $row['MaLop']
        );
    }
    return $hocSinh;
}


?>
