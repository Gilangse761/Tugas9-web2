<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'gilang1';
$db_name = 'kampus';
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    die("Gagal Terhubungan Ke Mysql: " . mysqli_connect_error());
}
$sql = 'SELECT * FROM tbl_nilai';
$query =  mysqli_query($conn, $sql);
if (!$query) {
    die("Sql Error: " . mysqli_error($conn));
}
?>

<?php
require('komponen/header.php');
require('komponen/sidebar.php');
require('komponen/topbar.php');
?>

<!--begin::App Main-->
<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">DATA NILAI</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Unfixed Layout</li>
                    </ol>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content Header-->
    <!--begin::App Content-->
    <a href="tambah_nilai.php">*Tambah Data Nilai</a>
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-12">
                    <!-- Default box -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Title</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse"
                                    title="Collapse">
                                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove" title="Remove">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                        <table border="1">

                            <thead>
                                <tr>
                                    <th>ID NILAI</th>
                                    <th>NILAI</th>
                                    <th>NILAI HURUF</th>
                                    <th>KODE MATKUL</th>
                                    <th>NIM</th>
                                    <th>NIDN</th>
                                    <th>AKSI</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                                    <tr>
                                        <td><?php echo $row['id_nilai']; ?></td>
                                        <td><?php echo $row['nilai']; ?></td>
                                        <td><?php echo $row['nilaiHuruf']; ?></td>
                                        <td><?php echo $row['kodeMatkul']; ?></td>
                                        <td><?php echo $row['nim']; ?></td>
                                        <td><?php echo $row['nidn']; ?></td>
                                        <td>
                                            <a href="edit_nilai.php?id_nilai=<?php echo $row['id_nilai']; ?>">Edit</a>
                                            <a href="delete_nilai.php?id_nilai=<?php echo $row['id_nilai']; ?>"> Hapus</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>

                        <?php
                        mysqli_free_result($query);
                        ?>

                        <div class="card-body">Start creating your amazing application!</div>
                        <!-- /.card-body -->
                        <div class="card-footer">Footer</div>
                        <!-- /.card-footer-->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            <!--end::Row-->
        </div>
    </div>
    <!--end::App Content-->
</main>
<!--end::App Main-->

<?php
require('komponen/footer.php');
?>