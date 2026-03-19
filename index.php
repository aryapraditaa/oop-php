<?php
include "Mahasiswa.php";

echo "<h2>Data Mahasiswa:</h2>";

// Objek 1
$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData('A11.2000.00001', 'Fulan', 'Teknik Informatika');
$mahasiswaTI->cetakData();

echo "<br>";

// Objek 2
$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData('A12.2000.00001', 'Junior', 'Sistem Informasi');
$mahasiswaSI->cetakData();

echo "<br>";

// Objek 3
$mahasiswaLain = new Mahasiswa();
$mahasiswaLain->setData('A11.2024.15671', 'I Arya Pradita', 'Teknik Informatika');
$mahasiswaLain->cetakData();