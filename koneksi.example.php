<?php
$host     = "sqlXXX.infinityfree.com";
$username = "if0_XXXXXXXX";
$password = "your-database-password";
$database = "if0_XXXXXXXX_db_arka_barbershop";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
date_default_timezone_set("Asia/Jakarta");
