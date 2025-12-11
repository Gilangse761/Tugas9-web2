<?php
include "koneksi.php";

// ambil variabel sesuai name="" di form
$id_nilai = $_POST['id_nilai'];
$nilai = $_POST['nilai'];
$nilaihuruf = $_POST['nilaihuruf'];
$kodeMatkul = $_POST['kodeMatkul'];
$nidn = $_POST['nidn'];
$nim = $_POST['nim'];

// query update
$queryUpdate = "UPDATE tbl_nilai SET 
            nilai='$nilai',
            nilaihuruf='$nilaihuruf',
            kodeMatkul='$kodeMatkul',
            nidn='$nidn',
            nim='$nim'
        WHERE id_nilai='$id_nilai'";
mysqli_query($conn, $queryUpdate);

// kembali ke halaman tampil
header("location:nilai_index.php");
