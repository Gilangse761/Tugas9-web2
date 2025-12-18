<?php
include 'blok.php';
if ($_SESSION['role'] == 'mhs') {
    header("location: index.php");
    exit();
}
?>
<?php
include 'koneksi.php';
$query = "SELECT 
tbl_dosen.nidn,
tbl_dosen.nama FROM tbl_dosen";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Form Tambah </title>
</head>

<body>
    <h3>Tambah Data Nilai</h3>
    <form action="simpan_nilai.php" method="post">
        <table>`
            <tr>
                <td>ID NILAI</td>
                <td><input type="text" name="id_nilai"></input></td>
            </tr>

            <tr>
                <td>NILAI</td>
                <td><input type="text" name="nilai"></input></td>
            </tr>

            <tr>
                <td>NILAI HURUF</td>
                <td><select name="nilaiHuruf" id="">
                        <option value="">---pilih nilai huruf</option>
                        <option value="A">A </option>
                        <option value="B">B </option>
                        <option value="C">C </option>
                        <option value="D">D </option>
                        <option value="E">E </option>

                    </select>
                </td>
            </tr>




            <tr>
                <td>KODE MATKUL</td>
                <td><input type="text" name="kodeMatkul"></input></td>
            </tr>

            <tr>
                <td>NIM</td>
                <td><input type="text" name="nim"></input></td>
            </tr>

            <tr>
                <td>NIDN</td>
                <td>
                    <select name="nidn" id="">
                        <option value="">---Pilih NIDN---</option>
                        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                            <option value="<?php echo $row['nidn']; ?>"><?php echo $row['nidn'] . " - " . $row['nama']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
            </tr>


            <tr>
                <td><input type="submit" value="Update"></input></td>
        </table>

    </form>
</body>

</html>