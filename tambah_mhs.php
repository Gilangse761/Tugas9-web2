<?php
include 'blok.php';
if ($_SESSION['role'] == 'mhs') {
    header("location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Form Tambah </title>
</head>

<body>
    <h3>Tambah Data Mahasiswa</h3>
    <form action="simpan_mhs.php" method="post" enctype="multipart/form-data">
        <table>
            <tr>
                <td>NIM</td>
                <td><input type="text" name="nim"></input></td>
            </tr>

            <tr>
                <td>NAMA</td>
                <td><input type="text" name="nama"></input></td>
            </tr>

            <tr>
                <td>PRODI</td>
                <td><select name="prodi" id="">
                        <option value="">---pilih prodi</option>
                        <option value="TL">TL</option>
                        <option value="TRPL">TRPL</option>
                        <option value="TRM">TRM</option>
                        <option value="TRMK">TRMK</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>ANGKATAN</td>
                <td><select name="angkatan" id="">
                        <option value="">---pilih angkatan</option>
                        <option value="2018">2018</option>
                        <option value="2019">2019</option>
                        <option value="2020">2020</option>
                        <option value="2021">2021</option>
                        <option value="2018">2022</option>
                        <option value="2019">2023</option>
                        <option value="2020">2024</option>
                        <option value="2021">2025</option>

                    </select>
                </td>
            </tr>


            <tr>
                <td>EMAIL</td>
                <td><input type="email" name="email"></input></td>
            </tr>

            <tr>
                <td>FOTO</td>
                <td>
                    <img src="<?php echo $mhs['foto']; ?>" width="100px" height="auto">
                    <input type="file" name="fileFoto" id="">
                </td>
            </tr>


            <tr>
                <td><input type="submit" value="Update"></input></td>
        </table>

    </form>
</body>

</html>