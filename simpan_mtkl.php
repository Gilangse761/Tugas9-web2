<?php

include 'koneksi.php';
//membuka jalur koneksi ke database
$vkodematkul = $_POST['kodematkul'];
$vnamamatkul = $_POST['namamatkul'];
$vsks = $_POST['sks'];
$vnidn = $_POST['nidn'];


//sintak query untuk insert data ke tabel 
$querySimpan = "INSERT INTO tbl_matkul (kodematkul, namamatkul, sks, nidn) VALUES ('$vkodematkul', '$vnamamatkul', '$vsks', '$vnidn')";
//eksekusi query
mysqli_query($conn, $querySimpan);
//pindah ke halaman query 
header('location: matkul_index.php');
