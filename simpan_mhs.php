<?php

include 'koneksi.php';
//membuka jalur koneksi ke database
$vnim = $_POST['nim'];
$vnama = $_POST['nama'];
$vprodi = $_POST['prodi'];
$vangkatan = $_POST['angkatan'];
$vemail = $_POST['email'];


//sintak query untuk insert data ke tabel 
$querySimpan = "INSERT INTO tbl_mahasiswa (nim, nama, prodi, angkatan, email) VALUES ('$vnim', '$vnama', '$vprodi','$vangkatan', '$vemail')";
//eksekusi query
mysqli_query($conn, $querySimpan);
//pindah ke halaman query 
header('location: dosen_index.php');
