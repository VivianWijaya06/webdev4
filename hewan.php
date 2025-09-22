<?php
class Hewan{
    protected $id, $nama, $keahlian, $warna, $foto;

    public function __construct ($id=null, $nama=null, $keahlian=null, $warna=null, $foto=null, $jumlahKaki=null, $jenisPernapasan=null){
        $this->id = $id;
        $this->nama = $nama;
        $this->keahlian = $keahlian;
        $this->warna = $warna;
        $this->foto = $foto;
    }

    public function setId($id){
        $this->id=$id;
    }

    public function getId($id){
        return $this->$id;
    }

    public function setNama($nama){
        if(!is_string($nama)){
            throw new Exception("Nama harus string!");
        }
        $this->nama = $nama;
    }

    public function getNama($nama){
        return $this->$nama;
    }

    public function setKeahlian($keahlian){
        $this->keahlian=$keahlian;
    }

    public function getKeahlian($keahlian){
        return $this->$keahlian;
    }

    public function setWarna($warna){
        $this->warna=$warna;
    }

    public function getWarna($warna){
        return $this->$warna;
    }

    public function setFoto($foto){
        $this->foto=$foto;
    }

    public function getFoto($foto){
        return $this->$foto;
    }

    public function tampilkanData(){
        echo "NO       :". $this->id . "<br>";
        echo "Nama      :". $this->nama . "<br>";
        echo "Keahlian   :". $this->keahlian . "<br>";
        echo "Warna     :". $this->warna . "<br>";
        echo "Foto      : <img src='". $this->foto ."' width='150' height='150'><br>";
    }
}
?>
