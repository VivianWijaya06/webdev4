<?php
require_once "hewan.php";
require_once "habitat.php";
require_once "hwnMamalia.php";

// Langsung menggunakan constructor
$hwn1 = new HwnMamalia (1, "Angsa", "Berenang", "Putih", "angsa.jpg", 2, "Kantung udara");

// diisi lewat setter
$hwn2 = new HwnMamalia;
$hwn2->setId(2);
$hwn2->setNama("Anjing"); 
$hwn2->setKeahlian("Menjaga rumah");
$hwn2->setWarna("Coklat");
$hwn2->setFoto("anjing.jpg");
$hwn2->setJumlahKaki(4);
$hwn2->setJenisPernapasan("Paru-paru");

// Masukkan ke kelas
$habitat1 = new Habitat ("Danau", $hwn1);
$habitat2 = new Habitat ("Daratan", $hwn2);

// Tampilkan
$habitat1->tampilkanHabitat();
$habitat2->tampilkanHabitat();
?>