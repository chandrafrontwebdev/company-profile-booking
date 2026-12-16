<?php
$judulHalaman = "Dashboard";
$halamanAktif = "dashboard";
require_once __DIR__ . "/header.php";

function hitung($conn, $sql) {
    return (int) mysqli_fetch_assoc(mysqli_query($conn, $sql))["total"];
}

$bookingHariIni = hitung($conn, "SELECT COUNT(*) AS total FROM tb_booking WHERE tanggal = CURDATE() AND status IN ('pending','disetujui')");
$menunggu       = hitung($conn, "SELECT COUNT(*) AS total FROM tb_booking WHERE status = 'pending'");
$selesaiBulan   = hitung($conn, "SELECT COUNT(*) AS total FROM tb_booking WHERE status = 'selesai' AND MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())");
$pendapatan     = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(l.harga), 0) AS total FROM tb_booking b JOIN tb_layanan l ON l.id = b.layanan_id WHERE b.status = 'selesai' AND MONTH(b.tanggal) = MONTH(CURDATE()) AND YEAR(b.tanggal) = YEAR(CURDATE())"))["total"];

$hariIni = mysqli_query($conn, "SELECT b.*, l.nama AS layanan, br.nama AS barber FROM tb_booking b JOIN tb_layanan l ON l.id = b.layanan_id JOIN tb_barber br ON br.id = b.barber_id WHERE b.tanggal = CURDATE() ORDER BY b.jam ASC");
$perluKonfirmasi = mysqli_query($conn, "SELECT b.*, l.nama AS layanan, br.nama AS barber FROM tb_booking b JOIN tb_layanan l ON l.id = b.layanan_id JOIN tb_barber br ON br.id = b.barber_id WHERE b.status = 'pending' ORDER BY b.tanggal ASC, b.jam ASC LIMIT 10");
?>

<h1 class="h3 mb-1">Dashboard</h1>
<p class="text-muted"><?= e(date("l, d F Y")) ?></p>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="kartu-stat p-3">
            <div class="text-muted small text-uppercase">Booking Hari Ini</div>
            <div class="angka"><?= $bookingHariIni ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kartu-stat p-3">
            <div class="text-muted small text-uppercase">Menunggu Konfirmasi</div>
            <div class="angka"><?= $menunggu ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kartu-stat p-3">
            <div class="text-muted small text-uppercase">Selesai Bulan Ini</div>
            <div class="angka"><?= $selesaiBulan ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kartu-stat p-3">
            <div class="text-muted small text-uppercase">Pendapatan Bulan Ini</div>
            <div class="angka fs-3 pt-1"><?= rupiah($pendapatan) ?></div>
        </div>
    </div>
</div>

<h2 class="h5 mt-4">Jadwal Hari Ini</h2>
<div class="bg-white border table-responsive mb-4">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr><th>Jam</th><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Barber</th><th>Status</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($hariIni) === 0) : ?>
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada booking untuk hari ini.</td></tr>
            <?php endif; ?>
            <?php while ($row = mysqli_fetch_assoc($hariIni)) :
                [$label, $warna] = labelStatus($row["status"]);
            ?>
            <tr>
                <td class="fw-semibold"><?= e(substr($row["jam"], 0, 5)) ?></td>
                <td><code><?= e($row["kode"]) ?></code></td>
                <td><?= e($row["nama"]) ?><br><small class="text-muted"><?= e($row["telepon"]) ?></small></td>
                <td><?= e($row["layanan"]) ?></td>
                <td><?= e($row["barber"]) ?></td>
                <td><span class="badge text-bg-<?= $warna ?>"><?= e($label) ?></span></td>
                <td class="text-end">
                    <?php if ($row["status"] === "pending") : ?>
                    <form method="post" action="aksi-booking.php" class="d-inline">
                        <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                        <input type="hidden" name="kembali" value="index.php">
                        <button type="submit" name="aksi" value="setujui" class="btn btn-success btn-sm">Setujui</button>
                        <button type="submit" name="aksi" value="tolak" class="btn btn-outline-danger btn-sm">Tolak</button>
                    </form>
                    <?php elseif ($row["status"] === "disetujui") : ?>
                    <form method="post" action="aksi-booking.php" class="d-inline">
                        <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                        <input type="hidden" name="kembali" value="index.php">
                        <button type="submit" name="aksi" value="selesai" class="btn btn-dark btn-sm">Tandai Selesai</button>
                    </form>
                    <?php else : ?>
                    <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<h2 class="h5 mt-4">Perlu Konfirmasi</h2>
<div class="bg-white border table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr><th>Tanggal</th><th>Jam</th><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Barber</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($perluKonfirmasi) === 0) : ?>
            <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada booking yang menunggu konfirmasi.</td></tr>
            <?php endif; ?>
            <?php while ($row = mysqli_fetch_assoc($perluKonfirmasi)) : ?>
            <tr>
                <td><?= e(date("d M Y", strtotime($row["tanggal"]))) ?></td>
                <td class="fw-semibold"><?= e(substr($row["jam"], 0, 5)) ?></td>
                <td><code><?= e($row["kode"]) ?></code></td>
                <td><?= e($row["nama"]) ?><br><small class="text-muted"><?= e($row["telepon"]) ?></small></td>
                <td><?= e($row["layanan"]) ?></td>
                <td><?= e($row["barber"]) ?></td>
                <td class="text-end">
                    <form method="post" action="aksi-booking.php" class="d-inline">
                        <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                        <input type="hidden" name="kembali" value="index.php">
                        <button type="submit" name="aksi" value="setujui" class="btn btn-success btn-sm">Setujui</button>
                        <button type="submit" name="aksi" value="tolak" class="btn btn-outline-danger btn-sm">Tolak</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . "/footer.php"; ?>
