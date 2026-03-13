<?php

interface PengaduanInterface {

    public function create($nama,$laporan);

    public function update($id,$nama,$laporan,$status);

    public function delete($id);

    public function getAll();

}

?>