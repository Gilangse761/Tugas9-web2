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
$xnim = $_GET['nim'];

//panggil data yang akan diubah bedasarkan nim
$data = mysqli_query($conn, "SELECT * FROM tbl_mahasiswa
WHERE nim = '$xnim'");

//pindahkan data ke variabel baru
$mhs = mysqli_fetch_array($data);


?>

<html lang="en">

<head>
    <title>Form Edit </title>
</head>

<body>
    <h3>Edit Data Mahasiswa</h3>
    <form action="proses_edit_mhs.php" method="post" enctype="multipart/form-data">
        <table>
            <tr>
                <td>NIM</td>
                <td><input type="text" name="nim" value="<?php echo $mhs['nim']; ?>" readonly></input></td>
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

            <td>ANGKATAN</td>
            <td><select name="angkatan" id="">
                    <option value="">---pilih angkatan</option>
                    <option value="2018" <?= $mhs['angkatan'] == '2018' ? 'selected' : '' ?>>2018</option>
                    <option value="2019" <?= $mhs['angkatan'] == '2019' ? 'selected' : '' ?>>2019</option>
                    <option value="2020" <?= $mhs['angkatan'] == '2020' ? 'selected' : '' ?>>2020</option>
                    <option value="2021" <?= $mhs['angkatan'] == '2021' ? 'selected' : '' ?>>2021</option>
                    <option value="2022" <?= $mhs['angkatan'] == '2022' ? 'selected' : '' ?>>2022</option>
                    <option value="2023" <?= $mhs['angkatan'] == '2023' ? 'selected' : '' ?>>2023</option>
                    <option value="2024" <?= $mhs['angkatan'] == '2024' ? 'selected' : '' ?>>2024</option>
                    <option value="2025" <?= $mhs['angkatan'] == '2025' ? 'selected' : '' ?>>2025</option>

                </select>
            </td>
            </tr>

            <tr>
                <td>EMAIL</td>
                <td><input type="email" name="email" value="<?php echo $mhs['email']; ?>"></input></td>
            </tr>

            <td>FOTO</td>
            <td>
                <img src="<?php echo $mhs['foto']; ?>" width="100px" height="auto">
                <input type="file" name="fileFoto" id="">
            </td>
            </tr>


            <tr>
                <td><input type="submit" value="Simpan"></input></td>
        </table>

    </form>
</body>

</html>