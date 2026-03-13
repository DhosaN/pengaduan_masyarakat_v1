<?php

require_once __DIR__ . "/BaseController.php";
require_once __DIR__ . "/../models/Pengaduan.php";
require_once __DIR__ . "/../models/PengaduanInterface.php";

class PengaduanController extends BaseController implements PengaduanInterface {

    // READ
    public function getAll(){

        $sql = "SELECT * FROM pengaduan";
        $result = $this->conn->query($sql);

        return $result;

    }

    // CREATE
    public function create($nama,$laporan){

        $pengaduan = new Pengaduan($nama,$laporan);

        $sql = "INSERT INTO pengaduan(nama,laporan,status)
                VALUES('$pengaduan->nama','$pengaduan->laporan','$pengaduan->status')";

        return $this->conn->query($sql);

    }

    // DELETE
    public function delete($id){

        $sql = "DELETE FROM pengaduan WHERE id=$id";

        return $this->conn->query($sql);

    }

    // GET BY ID
    public function getById($id){

        $sql = "SELECT * FROM pengaduan WHERE id=$id";

        $result = $this->conn->query($sql);

        return $result->fetch_assoc();

    }

    // UPDATE
    public function update($id,$nama,$laporan,$status){

        $sql = "UPDATE pengaduan
                SET nama='$nama',
                    laporan='$laporan',
                    status='$status'
                WHERE id=$id";

        return $this->conn->query($sql);

    }

}

?>