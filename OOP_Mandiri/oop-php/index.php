<?php
include "Mahasiswa.php";

$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData("A11.2024.16074", "Nanang", "Hukum Perdata");

$mahasiswa2 = new Mahasiswa();
$mahasiswa2->setData("A12.2024.16075", "Bintang", "Hukum Pidana");

$mahasiswa3 = new Mahasiswa();
$mahasiswa3->setData("A11.2024.16076", "Akbar", "hukum Adat");

print_r($mahasiswaTI->getData());
echo "<br>";
print_r($mahasiswa2->getData());
echo "<br>";
print_r($mahasiswa3->getData());
echo "<hr>";

$mahasiswaTI->tampilkanData();
$mahasiswa2->tampilkanData();
$mahasiswa3->tampilkanData();
?>