<?php
include 'Mahasiswa.php';

$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData('A11.2000.0001', 'Fulan', 'Teknik Informatika');

$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData('A12.2000.00001', 'Junior', 'Sistem Informasi');

$mahasiswaTI->tampilData();
$mahasiswaSI->tampilData();
?>