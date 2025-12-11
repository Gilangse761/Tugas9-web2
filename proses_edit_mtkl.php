<?php
include "koneksi.php";

// ambil variabel sesuai name="" di form
$kodematkul = $_POST['kodematkul'];
$namamatkul = $_POST['namamatkul'];
$sks        = $_POST['sks'];
$nidn       = $_POST['nidn'];

// query update
$queryUpdate = "UPDATE tbl_matkul SET 
            namamatkul='$namamatkul',
            sks='$sks',
            nidn='$nidn'
        WHERE kodematkul='$kodematkul'";

mysqli_query($conn, $queryUpdate);

// kembali ke halaman tampil
header("location:matkul_index.php");
