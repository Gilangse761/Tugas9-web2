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
if (isset($_GET['id_nilai'])) {
    $xid_nilai = $_GET['id_nilai'];
}
//var_dump($xnim);
//die();

$queryHapus = "DELETE FROM tbl_nilai WHERE id_nilai = '$xid_nilai'";

$hasil = mysqli_query($conn, $queryHapus);

if ($hasil) {
    header('location: nilai_index.php');
} else {
    die("Hapus Data GAGAL: " . mysqli_error($conn));
}
