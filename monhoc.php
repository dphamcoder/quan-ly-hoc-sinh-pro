<?php
require_once __DIR__ . '/../db.php';
class MONHOC
{
    // Thuộc tính
    private $MaMon;
    private $TenMon;

    // Constructor
    public function __construct($MaMon, $TenMon)
    {
        $this->MaMon = $MaMon;
        $this->TenMon = $TenMon;
    }

    // Getter & Setter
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
}
?>
