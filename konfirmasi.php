<?php
$judulHalaman = "Booking Diterima — ARKA Barbershop";
require_once __DIR__ . "/header.php";

$kode = trim($_GET["kode"] ?? "");
$booking = null;

if ($kode !== "") {
    $stmt = mysqli_prepare($conn, "SELECT b.*, l.nama AS layanan, l.harga, br.nama AS barber FROM tb_booking b JOIN tb_layanan l ON l.id = b.layanan_id JOIN tb_barber br ON br.id = b.barber_id WHERE b.kode = ?");
    mysqli_stmt_bind_param($stmt, "s", $kode);
    mysqli_stmt_execute($stmt);
    $booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}
?>

<section class="py-5">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <?php if ($booking) :
                    [$label, $warna] = labelStatus($booking["status"]);
                ?>
                <div class="bg-white border p-4 p-md-5 text-center">
                    <p class="section-title">Booking Diterima</p>
                    <h1 class="display-6">Sampai jumpa, <?= e($booking["nama"]) ?>!</h1>
                    <p class="text-muted">Simpan kode booking berikut untuk mengecek status dan ditunjukkan saat kedatangan.</p>
                    <div class="kode-booking my-3"><?= e($booking["kode"]) ?></div>
                    <span class="badge text-bg-<?= $warna ?> fs-6"><?= e($label) ?></span>

                    <table class="table text-start mt-4 mb-0">
                        <tr><th style="width: 40%">Layanan</th><td><?= e($booking["layanan"]) ?> (<?= rupiah($booking["harga"]) ?>)</td></tr>
                        <tr><th>Barber</th><td><?= e($booking["barber"]) ?></td></tr>
                        <tr><th>Tanggal</th><td><?= e(date("d F Y", strtotime($booking["tanggal"]))) ?></td></tr>
                        <tr><th>Jam</th><td><?= e(substr($booking["jam"], 0, 5)) ?> WIB</td></tr>
                        <tr><th>WhatsApp</th><td><?= e($booking["telepon"]) ?></td></tr>
                        <?php if ($booking["catatan"] !== "") : ?>
                        <tr><th>Catatan</th><td><?= e($booking["catatan"]) ?></td></tr>
                        <?php endif; ?>
                    </table>

                    <p class="text-muted small mt-4">Tim kami akan mengonfirmasi booking ini lewat WhatsApp. Mohon datang 5 menit sebelum jam yang dipilih. Pembayaran dilakukan di studio setelah layanan selesai.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
                        <a href="cek-booking.php?kode=<?= urlencode($booking["kode"]) ?>" class="btn btn-outline-dark">Cek Status Booking</a>
                        <a href="index.php" class="btn btn-brass">Kembali ke Beranda</a>
                    </div>
                </div>
                <?php else : ?>
                <div class="alert alert-warning text-center">
                    Kode booking tidak ditemukan. <a href="cek-booking.php">Coba cek status booking</a> atau <a href="booking.php">buat booking baru</a>.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . "/footer.php"; ?>
