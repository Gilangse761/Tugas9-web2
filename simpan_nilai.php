<?php

include 'koneksi.php';
//membuka jalur koneksi ke database
$vid_nilai = $_POST['id_nilai'];
$vnilai = $_POST['nilai'];
$vnilaiHuruf = $_POST['nilaiHuruf'];
$vkodeMatkul = $_POST['kodeMatkul'];
$vnim = $_POST['nim'];
$vnidn = $_POST['nidn'];


//sintak query untuk insert data ke tabel 
$querySimpan = "INSERT INTO tbl_nilai (id_nilai, nilai, nilaiHuruf, kodeMatkul, nim, nidn) 
VALUES ('$vid_nilai', '$vnilai', '$vnilaiHuruf', '$vkodeMatkul', '$vnim', '$vnidn')";
//eksekusi query
mysqli_query($conn, $querySimpan);
//pindah ke halaman query 
header('location: nilai_index.php');
