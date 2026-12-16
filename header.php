<?php
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/functions.php";
$judulHalaman = $judulHalaman ?? "ARKA Barbershop & Grooming";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judulHalaman) ?></title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-arka sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">ARKA<span>.</span></a>
        <button class="navbar-toggler navbar-dark" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="index.php#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#layanan">Layanan</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#barber">Barber</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#galeri">Galeri</a></li>
                <li class="nav-item"><a class="nav-link" href="cek-booking.php">Cek Booking</a></li>
                <li class="nav-item"><a class="btn btn-brass px-4" href="booking.php">Booking Sekarang</a></li>
            </ul>
        </div>
    </div>
</nav>
