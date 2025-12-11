<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'gilang1';
$db_name = 'kampus';
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    die("Gagal Terhubungan Ke Mysql: " . mysqli_connect_error());
}
