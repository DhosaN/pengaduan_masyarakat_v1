<?php

class Pengaduan {

    public $nama;
    public $laporan;
    public $status;

    public function __construct($nama,$laporan,$status="Menunggu"){
        
        $this->nama = $nama;
        $this->laporan = $laporan;
        $this->status = $status;
    }
}

?>