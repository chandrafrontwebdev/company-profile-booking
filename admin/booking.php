<?php
$judulHalaman = "Semua Booking";
$halamanAktif = "booking";
require_once __DIR__ . "/header.php";

$filterStatus = $_GET["status"] ?? "";
$filterTanggal = $_GET["tanggal"] ?? "";
$cari = trim($_GET["cari"] ?? "");

$sql = "SELECT b.*, l.nama AS layanan, l.harga, br.nama AS barber FROM tb_booking b JOIN tb_layanan l ON l.id = b.layanan_id JOIN tb_barber br ON br.id = b.barber_id WHERE 1 = 1";
$tipe = "";
$nilai = [];

if (in_array($filterStatus, ["pending", "disetujui", "ditolak", "selesai"], true)) {
    $sql .= " AND b.status = ?";
    $tipe .= "s";
    $nilai[] = $filterStatus;
}
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $filterTanggal)) {
    $sql .= " AND b.tanggal = ?";
    $tipe .= "s";
    $nilai[] = $filterTanggal;
}
if ($cari !== "") {
    $sql .= " AND (b.kode LIKE ? OR b.nama LIKE ? OR b.telepon LIKE ?)";
    $tipe .= "sss";
    $pola = "%" . $cari . "%";
    $nilai[] = $pola;
    $nilai[] = $pola;
    $nilai[] = $pola;
}
$sql .= " ORDER BY b.tanggal DESC, b.jam ASC LIMIT 200";

$stmt = mysqli_prepare($conn, $sql);
if ($tipe !== "") {
    mysqli_stmt_bind_param($stmt, $tipe, ...$nilai);
}
mysqli_stmt_execute($stmt);
$daftar = mysqli_stmt_get_result($stmt);
?>

<h1 class="h3 mb-3">Semua Booking</h1>

<form method="get" class="bg-white border p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                <?php foreach (["pending", "disetujui", "ditolak", "selesai"] as $status) :
                    [$label] = labelStatus($status);
                ?>
                <option value="<?= $status ?>" <?= $filterStatus === $status ? "selected" : "" ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?= e($filterTanggal) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Cari kode / nama / WhatsApp</label>
            <input type="text" name="cari" class="form-control" value="<?= e($cari) ?>" placeholder="ARKA-XXXXXX">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-brass flex-grow-1">Filter</button>
            <a href="booking.php" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="bg-white border table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr><th>Tanggal</th><th>Jam</th><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Barber</th><th>Status</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($daftar) === 0) : ?>
            <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada booking yang cocok dengan filter.</td></tr>
            <?php endif; ?>
            <?php while ($row = mysqli_fetch_assoc($daftar)) :
                [$label, $warna] = labelStatus($row["status"]);
            ?>
            <tr>
                <td><?= e(date("d M Y", strtotime($row["tanggal"]))) ?></td>
                <td class="fw-semibold"><?= e(substr($row["jam"], 0, 5)) ?></td>
                <td><code><?= e($row["kode"]) ?></code></td>
                <td><?= e($row["nama"]) ?><br><small class="text-muted"><?= e($row["telepon"]) ?></small>
                    <?php if ($row["catatan"] !== "") : ?><br><small class="text-muted fst-italic">&ldquo;<?= e($row["catatan"]) ?>&rdquo;</small><?php endif; ?>
                </td>
                <td><?= e($row["layanan"]) ?><br><small class="text-muted"><?= rupiah($row["harga"]) ?></small></td>
                <td><?= e($row["barber"]) ?></td>
                <td><span class="badge text-bg-<?= $warna ?>"><?= e($label) ?></span></td>
                <td class="text-end">
                    <?php if ($row["status"] === "pending") : ?>
                    <form method="post" action="aksi-booking.php" class="d-inline">
                        <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                        <input type="hidden" name="kembali" value="booking.php">
                        <button type="submit" name="aksi" value="setujui" class="btn btn-success btn-sm">Setujui</button>
                        <button type="submit" name="aksi" value="tolak" class="btn btn-outline-danger btn-sm">Tolak</button>
                    </form>
                    <?php elseif ($row["status"] === "disetujui") : ?>
                    <form method="post" action="aksi-booking.php" class="d-inline">
                        <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                        <input type="hidden" name="kembali" value="booking.php">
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

<?php require_once __DIR__ . "/footer.php"; ?>
