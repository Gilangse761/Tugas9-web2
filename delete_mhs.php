<?php
include 'blok.php';
if ($_SESSION['role'] == 'mhs') {
    header("location: index.php");
    exit();
}
?>
<?php
//buka jalur koneksi ke database
include 'koneksi.php';

//perikasa isi data data variabel GET dan pindahkan $xnim
if (isset($_GET['nim'])) {
    $xnim = $_GET['nim'];
}
// var_dump($xnim);
// die();

$queryHapus = "DELETE FROM tbl_mahasiswa WHERE nim = '$xnim'";

$hasil = mysqli_query($conn, $queryHapus);

if ($hasil) {
    header('location: mahasiswa_index.php');
} else {
    die("Hapus Data GAGAL: " . mysqli_error($conn));
}
