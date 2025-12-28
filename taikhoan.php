<?php
require_once __DIR__ . '/../db.php';
class TAIKHOAN
{
    // Thuộc tính
    private $MaTK;
    private $TenTK;
    private $MatKhau;
    private $ChucVu;
    private $SDT;
    private $Email;
    private $TrangThai;

    // Constructor
    public function __construct($MaTK, $TenTK, $MatKhau, $ChucVu, $SDT, $Email, $TrangThai)
    {
        $this->MaTK = $MaTK;
        $this->TenTK = $TenTK;
        $this->MatKhau = $MatKhau;
        $this->ChucVu = $ChucVu;
        $this->SDT = $SDT;
        $this->Email = $Email;
        $this->TrangThai = $TrangThai;
    }

    // Getter & Setter
    public function getMaTK() {
        return $this->MaTK;
    }
    public function setMaTK($MaTK) {
        $this->MaTK = $MaTK;
    }

    public function getTenTK() {
        return $this->TenTK;
    }
    public function setTenTK($TenTK) {
        $this->TenTK = $TenTK;
    }

    public function getMatKhau() {
        return $this->MatKhau;
    }
    public function setMatKhau($MatKhau) {
        $this->MatKhau = $MatKhau;
    }

    public function getChucVu() {
        return $this->ChucVu;
    }
    public function setChucVu($ChucVu) {
        $this->ChucVu = $ChucVu;
    }

    public function getSDT() {
        return $this->SDT;
    }
    public function setSDT($SDT) {
        $this->SDT = $SDT;
    }

    public function getEmail() {
        return $this->Email;
    }
    public function setEmail($Email) {
        $this->Email = $Email;
    }

    public function getTrangThai() {
        return $this->TrangThai;
    }
    public function setTrangThai($TrangThai) {
        $this->TrangThai = $TrangThai;
    }
}

function getAllTaiKhoan(){
    $conn = getConnection();

    $sql = "SELECT * FROM TAIKHOAN";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':MaLop', $maLop);
    $stmt->execute();

    $taikhoan =[];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){  
        $taikhoan[] = new TAIKHOAN(
            $row['MaTK'],
            $row['TenTK'],
            $row['MatKhau'],
            $row['ChucVu'],
            $row['SDT'],
            $row['Email'],
            $row['TrangThai']
        );
    }
    return $taikhoan;
}




?>
