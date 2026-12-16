<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../koneksi.php";
require_once __DIR__ . "/../functions.php";
$judulHalaman = $judulHalaman ?? "Admin ARKA";
$halamanAktif = $halamanAktif ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judulHalaman) ?> — ARKA Barbershop</title>
<link rel="stylesheet" href="../css/bootstrap.min.css">
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 sidebar-admin p-3">
            <div class="display-font fs-3 text-white px-2" style="letter-spacing: .3em;">ARKA<span style="color: var(--brass)">.</span></div>
            <p class="px-2 small" style="color: #b8b0a0;">Halo, <?= e($_SESSION["admin_nama"] ?? "Admin") ?></p>
            <nav class="nav flex-column">
                <a class="nav-link <?= $halamanAktif === "dashboard" ? "active" : "" ?>" href="index.php">Dashboard</a>
                <a class="nav-link <?= $halamanAktif === "booking" ? "active" : "" ?>" href="booking.php">Semua Booking</a>
                <a class="nav-link <?= $halamanAktif === "layanan" ? "active" : "" ?>" href="layanan.php">Layanan</a>
                <a class="nav-link <?= $halamanAktif === "barber" ? "active" : "" ?>" href="barber.php">Barber</a>
                <a class="nav-link" href="../index.php">Lihat Website</a>
                <a class="nav-link" href="../logout.php">Keluar</a>
            </nav>
        </aside>
        <main class="col-md-9 col-lg-10 p-4">
