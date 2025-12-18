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
$xid_nilai = $_GET['id_nilai'];

//panggil data yang akan diubah bedasarkan nim
$data = mysqli_query($conn, "SELECT * FROM tbl_nilai    
WHERE id_nilai = '$xid_nilai'");

//pindahkan data ke variabel baru
$mhs = mysqli_fetch_array($data);

?>


<html lang="en">

<head>
    <title>Form Edit </title>
</head>

<body>
    <h3>Edit Data Dosen</h3>
    <form action="proses_edit_nilai.php" method="post">
        <table>
            <tr>
                <td>ID NILAI</td>
                <td><input type="text" name="id_nilai" value="<?php echo $mhs['id_nilai']; ?>"></input>
                </td>
            </tr>

            <tr>
                <td>NILAI</td>
                <td><input type="text" name="nilai" value="<?php echo $mhs['nilai']; ?> "></input></td>
            </tr>

            <tr>
                <td>NILAI HURUF</td>
                <td><input type="text" name="nilaihuruf" value="<?php echo $mhs['nilaiHuruf']; ?>"></input></td>
            </tr>

            <tr>
                <td>KODE MATKUL</td>
                <td><input type="text" name="kodeMatkul" value="<?php echo $mhs['kodeMatkul']; ?>"></input></td>

            </tr>


            <tr>
                <td>NIDN</td>
                <td><input type="text" name="nidn" value="<?php echo $mhs['nidn']; ?>"></input></td>
            </tr>


            <tr>
                <td>NIM</td>
                <td><input type="text" name="nim" value="<?php echo $mhs['nim']; ?>"></input></td>
            </tr>
            <td><input type="submit" value="Simpan"></input></td>
        </table>

    </form>
</body>

</html>