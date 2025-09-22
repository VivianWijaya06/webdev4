<?php
require_once "hewan.php";

class HwnMamalia extends Hewan {
    public $jumlahKaki; 
    public $jenisPernapasan;

    public function __construct($id=null, $nama=null, $keahlian=null, $warna=null, $foto=null, $jumlahKaki=null, $jenisPernapasan=null){
        parent::__construct($id, $nama, $keahlian, $warna, $foto);
        $this->jumlahKaki = $jumlahKaki;
        $this->jenisPernapasan = $jenisPernapasan;
    }

    public function setJumlahKaki($jumlahKaki){
        $this->jumlahKaki=$jumlahKaki;
    }

    public function getJumlahKaki($jumlahKaki){
        return $this->$jumlahKaki;
    }

    public function setJenisPernapasan($jenisPernapasan){
        $this->jenisPernapasan=$jenisPernapasan;
    }

    public function getJenisPernapasan($jenisPernapasan){
        return $this->$jenisPernapasan;
    }

    public function tampilkanData(){
        parent::tampilkanData();
        echo "Jumlah Kaki : $this->jumlahKaki <br>";
        echo "Jenis Pernapasan : $this->jenisPernapasan <br><br>";
        echo "<hr>";
    }
}
?>