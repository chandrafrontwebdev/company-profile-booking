<?php
$judulHalaman = "Cek Status Booking — ARKA Barbershop";
require_once __DIR__ . "/header.php";

$kode = strtoupper(trim($_GET["kode"] ?? ""));
$booking = null;
$dicari = $kode !== "";

if ($dicari) {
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
                <div class="text-center mb-4">
                    <p class="section-title">Cek Booking</p>
                    <h1 class="display-6">Status booking kamu</h1>
                    <hr class="garis-brass mx-auto">
                    <p class="text-muted">Masukkan kode booking yang kamu terima saat mendaftar, contoh: ARKA-AB12CD.</p>
                </div>

                <form method="get" class="bg-white border p-4 mb-4">
                    <div class="input-group input-group-lg">
                        <input type="text" class="form-control text-uppercase" name="kode" value="<?= e($kode) ?>" placeholder="ARKA-XXXXXX" required>
                        <button type="submit" class="btn btn-brass">Cek Status</button>
                    </div>
                </form>

                <?php if ($dicari && $booking) :
                    [$label, $warna] = labelStatus($booking["status"]);
                ?>
                <div class="bg-white border p-4 p-md-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="kode-booking fs-3"><?= e($booking["kode"]) ?></div>
                        <span class="badge text-bg-<?= $warna ?> fs-6"><?= e($label) ?></span>
                    </div>
                    <table class="table mt-3 mb-0">
                        <tr><th style="width: 40%">Nama</th><td><?= e($booking["nama"]) ?></td></tr>
                        <tr><th>Layanan</th><td><?= e($booking["layanan"]) ?> (<?= rupiah($booking["harga"]) ?>)</td></tr>
                        <tr><th>Barber</th><td><?= e($booking["barber"]) ?></td></tr>
                        <tr><th>Tanggal</th><td><?= e(date("d F Y", strtotime($booking["tanggal"]))) ?></td></tr>
                        <tr><th>Jam</th><td><?= e(substr($booking["jam"], 0, 5)) ?> WIB</td></tr>
                    </table>
                    <?php if ($booking["status"] === "pending") : ?>
                    <p class="text-muted small mt-3 mb-0">Booking kamu sedang menunggu konfirmasi admin. Kami akan menghubungimu lewat WhatsApp <?= e($booking["telepon"]) ?>.</p>
                    <?php elseif ($booking["status"] === "disetujui") : ?>
                    <p class="text-muted small mt-3 mb-0">Booking terkonfirmasi. Mohon datang 5 menit sebelum jam yang dipilih dan tunjukkan kode ini.</p>
                    <?php elseif ($booking["status"] === "ditolak") : ?>
                    <p class="text-muted small mt-3 mb-0">Maaf, booking ini tidak dapat kami terima. Silakan <a href="booking.php">buat booking baru</a> di jam lain atau hubungi WhatsApp 0812-3456-7890.</p>
                    <?php else : ?>
                    <p class="text-muted small mt-3 mb-0">Layanan sudah selesai. Terima kasih sudah mampir ke ARKA, sampai jumpa di kunjungan berikutnya.</p>
                    <?php endif; ?>
                </div>
                <?php elseif ($dicari) : ?>
                <div class="alert alert-warning text-center mb-0">
                    Kode <strong><?= e($kode) ?></strong> tidak ditemukan. Periksa kembali kodenya, atau hubungi kami lewat WhatsApp 0812-3456-7890.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . "/footer.php"; ?>
