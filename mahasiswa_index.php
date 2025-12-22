<?php
include 'blok.php';
include 'koneksi.php';
$sql = 'SELECT * FROM tbl_mahasiswa';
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
                    <h3 class="mb-0">MAHASISWA</h3>
                    <p>user ini : <?php echo $_SESSION['login_user']; ?></p>
                    <p>role ini : <?php echo $_SESSION['role']; ?></p>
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
    <a href="tambah_mhs.php">*Tambah Data Mahasiswa</a>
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
                                    <th>FOTO</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Prodi</th>
                                    <th>Angkatan</th>
                                    <th>Email</th>
                                    <th>Aksi</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                                    <tr>
                                        <td><img src="<?php echo $row['foto']; ?>" alt="" width="100px"></td>``
                                        <td><?php echo $row['nim']; ?></td>
                                        <td><?php echo $row['nama']; ?></td>
                                        <td><?php echo $row['prodi']; ?></td>
                                        <td><?php echo $row['angkatan']; ?></td>
                                        <td><?php echo $row['email']; ?></td>

                                        <td>
                                            <a href="edit_mhs.php?nim=<?php echo $row['nim']; ?>">Edit</a>
                                            <a href="delete_mhs.php?nim=<?php echo $row['nim']; ?>"> Hapus</a>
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