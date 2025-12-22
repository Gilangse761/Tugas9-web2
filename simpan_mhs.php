<?php

include 'koneksi.php';
//membuka jalur koneksi ke database

$namaFile = $_FILES['fileFoto']['name'];
$lokasiSementara = $_FILES['fileFoto']['tmp_name'];
$lokasiTujuan = 'folderFoto/' . $namaFile;

$terupload = move_uploaded_file($lokasiSementara, $lokasiTujuan);
if ($terupload) {
    $vnim = $_POST['nim'];
    $vnama = $_POST['nama'];
    $vprodi = $_POST['prodi'];
    $vemail = $_POST['email'];
    $vfoto = $lokasiTujuan;
    //sintak query untuk insert data ke tabel 
    $querySimpan = "INSERT INTO tbl_mahasiswa (nim, nama, prodi, email, foto) VALUES ('$vnim', '$vnama', '$vprodi', '$vemail', '$vfoto')";
    //eksekusi query
    mysqli_query($conn, $querySimpan);
    //pindah ke halaman query 
    header('location: index.php');
} else {
    echo "upload gagal";
}
echo "<a href='latihan1.php'>Kembali</a>";
