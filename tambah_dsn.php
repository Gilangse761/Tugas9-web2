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
    <h3>Tambah Data Dosen</h3>
    <form action="simpan_dsn.php" method="post">
        <table>
            <tr>
                <td>NIDN</td>
                <td><input type="text" name="nidn"></input></td>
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
                <td>EMAIL</td>
                <td><input type="email" name="email"></input></td>
            </tr>

            <tr>
                <td><input type="submit" value="Update"></input></td>
        </table>

    </form>
</body>

</html>