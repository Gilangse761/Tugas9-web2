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
        <title>Form Tambah Matkul</title>
    </head>

    <body>
        <h3>Tambah Data Mata Kuliah</h3>
        <form action="simpan_mtkl.php" method="post">
            <table>
                <tr>
                    <td>KODE MATKUL</td>
                    <td><input type="text" name="kodematkul"></td>
                </tr>

                <tr>
                    <td>NAMA MATKUL</td>
                    <td><input type="text" name="namamatkul"></td>
                </tr>

                <tr>
                    <td>SKS</td>
                    <td><input type="number" name="sks"></td>
                </tr>

                <tr>
                    <td>NIDN</td>
                    <td>
                        <select name="nidn" id="">
                            <option value="">---Pilih NIDN---</option>
                            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                                <option value="<?php echo $row['nidn']; ?>">
                                    <?php echo $row['nidn'] . " - " . $row['nama']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" value="Simpan">
                    </td>
                </tr>
            </table>
        </form>
    </body>

    </html>