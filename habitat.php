<?php
require_once "hewan.php";

class Habitat {
    protected Hewan $hewan;
    protected $tempatHabitat;

    public function __construct($tempatHabitat=null, Hewan $hewan=null){
        $this->tempatHabitat = $tempatHabitat;
        $this->hewan = $hewan;
    }

    public function setTempatHabitat($tempatHabitat){
        $this->tempatHabitat=$tempatHabitat;
    }

    public function getTempatHabitat($tempatHabitat){
        return $this->$tempatHabitat;
    }

    public function setHewan($hewan){
        $this->hewan=$hewan;
    }

    public function getHewan($hewan){
        return $this->$hewan;
    }

    public function tampilkanHabitat(){
        echo "Tempat Habitat : $this->tempatHabitat <br>";
        echo "Hewan :<br>";
        $this->hewan->tampilkanData();
    }
}
?>