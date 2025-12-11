<?php

include 'koneksi.php';
//membuka jalur koneksi ke database
$vnidn = $_POST['nidn'];
$vnama = $_POST['nama'];
$vprodi = $_POST['prodi'];
$vemail = $_POST['email'];


//sintak query untuk insert data ke tabel 
$querySimpan = "INSERT INTO tbl_dosen (nidn, nama, prodi, email) VALUES ('$vnidn', '$vnama', '$vprodi', '$vemail')";
//eksekusi query
mysqli_query($conn, $querySimpan);
//pindah ke halaman query 
header('location: dosen_index.php');
