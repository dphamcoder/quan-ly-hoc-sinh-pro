<?php
require_once __DIR__ . '/../db.php';
class DIEMTHANHPHAN
{
    // Thuộc tính
    private $MaDTP;
    private $MaBD;
    private $MaMon;
    private $HeSo;
    private $Diem;

    // Constructor
    public function __construct($MaDTP, $MaBD, $MaMon, $HeSo, $Diem)
    {
        $this->MaDTP = $MaDTP;
        $this->MaBD = $MaBD;
        $this->MaMon = $MaMon;
        $this->HeSo = $HeSo;
        $this->Diem = $Diem;
    }

    // Getter & Setter
    public function getMaDTP() {
        return $this->MaDTP;
    }
    public function setMaDTP($MaDTP) {
        $this->MaDTP = $MaDTP;
    }

    public function getMaBD() {
        return $this->MaBD;
    }
    public function setMaBD($MaBD) {
        $this->MaBD = $MaBD;
    }

    public function getMaMon() {
        return $this->MaMon;
    }
    public function setMaMon($MaMon) {
        $this->MaMon = $MaMon;
    }

    public function getHeSo() {
        return $this->HeSo;
    }
    public function setHeSo($HeSo) {
        $this->HeSo = $HeSo;
    }

    public function getDiem() {
        return $this->Diem;
    }
    public function setDiem($Diem) {
        $this->Diem = $Diem;
    }
}
?>
