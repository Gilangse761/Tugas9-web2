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
$xnidn = $_GET['nidn'];

//panggil data yang akan diubah bedasarkan nim
$data = mysqli_query($conn, "SELECT * FROM tbl_dosen
WHERE nidn = '$xnidn'");

//pindahkan data ke variabel baru
$mhs = mysqli_fetch_array($data);


?>

<html lang="en">

<head>
    <title>Form Edit </title>
</head>

<body>
    <h3>Edit Data Dosen</h3>
    <form action="proses_edit_dsn.php" method="post">
        <table>
            <tr>
                <td>NIDN</td>
                <td><input type="text" name="nidn" value="<?php echo $mhs['nidn']; ?>" readonly></input></td>
            </tr>

            <tr>
                <td>NAMA</td>
                <td><input type="text" name="nama" value="<?php echo $mhs['nama']; ?> "></input></td>
            </tr>

            <tr>
                <td>PRODI</td>
                <td><select name="prodi" id="">
                        <option value="">---pilih prodi</option>
                        <option value="TL" <?= $mhs['prodi'] == 'TL' ? 'selected' : '' ?>>TL</option>
                        <option value="TRPL" <?= $mhs['prodi'] == 'TRPL' ? 'selected' : '' ?>>TRPL</option>
                        <option value="TRM" <?= $mhs['prodi'] == 'TRM' ? 'selected' : '' ?>>TRM</option>
                        <option value="TRMK" <?= $mhs['prodi'] == 'TRMK' ? 'selected' : '' ?>>TRMK</option>
                    </select>
                </td>
            </tr>



            <tr>
                <td>EMAIL</td>
                <td><input type="email" name="email" value="<?php echo $mhs['email']; ?>"></input></td>
            </tr>


            <tr>
                <td><input type="submit" value="Simpan"></input></td>
        </table>

    </form>
</body>

</html>