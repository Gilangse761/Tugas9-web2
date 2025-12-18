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
//ambil data nim sebagai acuan
$xkodematkul = $_GET['kodematkul'];

//panggil data yang akan diubah bedasarkan nim
$data = mysqli_query($conn, "SELECT * FROM tbl_matkul
WHERE kodematkul = '$xkodematkul'");

//pindahkan data ke variabel baru
$mhs = mysqli_fetch_array($data);

?>
<?php echo $mhs['kodematkul']; ?>

<html lang="en">

<head>
    <title>Form Edit </title>
</head>

<body>
    <h3>Edit Data Dosen</h3>
    <form action="proses_edit_mtkl.php" method="post">
        <table>
            <tr>
                <td>KODE MATKUL</td>
                <td><input type="text" name="kodematkul" value="<?php echo $mhs['kodematkul']; ?>"></input>
                </td>
            </tr>

            <tr>
                <td>NAMA MATKUL</td>
                <td><input type="text" name="namamatkul" value="<?php echo $mhs['namamatkul']; ?> "></input></td>
            </tr>

            <tr>
                <td>SKS</td>
                <td><input type="text" name="sks" value="<?php echo $mhs['sks']; ?>"></input></td>
            </tr>

            <tr>
                <td>NIDN</td>
                <td><input type="text" name="nidn" value="<?php echo $mhs['nidn']; ?>"></input></td>
            </tr>


            <tr>
                <td><input type="submit" value="Simpan"></input></td>
        </table>

    </form>
</body>

</html>