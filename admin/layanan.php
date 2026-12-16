<?php
$judulHalaman = "Kelola Layanan";
$halamanAktif = "layanan";
require_once __DIR__ . "/header.php";

$pesan = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "";
    $id = (int) ($_POST["id"] ?? 0);

    if ($aksi === "simpan") {
        $nama = trim($_POST["nama"] ?? "");
        $deskripsi = trim($_POST["deskripsi"] ?? "");
        $harga = max(0, (int) ($_POST["harga"] ?? 0));
        $durasi = max(5, (int) ($_POST["durasi_menit"] ?? 30));
        $aktif = isset($_POST["aktif"]) ? 1 : 0;

        if ($nama === "") {
            $error = "Nama layanan wajib diisi.";
        } elseif ($id > 0) {
            $stmt = mysqli_prepare($conn, "UPDATE tb_layanan SET nama = ?, deskripsi = ?, harga = ?, durasi_menit = ?, aktif = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ssiiii", $nama, $deskripsi, $harga, $durasi, $aktif, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $pesan = "Layanan berhasil diperbarui.";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO tb_layanan (nama, deskripsi, harga, durasi_menit, aktif) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssiii", $nama, $deskripsi, $harga, $durasi, $aktif);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $pesan = "Layanan baru berhasil ditambahkan.";
        }
    } elseif ($aksi === "hapus" && $id > 0) {
        $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM tb_booking WHERE layanan_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $dipakai = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))["total"];
        mysqli_stmt_close($stmt);

        if ($dipakai > 0) {
            $stmt = mysqli_prepare($conn, "UPDATE tb_layanan SET aktif = 0 WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $pesan = "Layanan sudah pernah dibooking, jadi dinonaktifkan saja agar riwayat tetap utuh.";
        } else {
            $stmt = mysqli_prepare($conn, "DELETE FROM tb_layanan WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $pesan = "Layanan berhasil dihapus.";
        }
    }
}

$edit = null;
if (isset($_GET["edit"])) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM tb_layanan WHERE id = ?");
    $editId = (int) $_GET["edit"];
    mysqli_stmt_bind_param($stmt, "i", $editId);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

$daftar = mysqli_query($conn, "SELECT * FROM tb_layanan ORDER BY aktif DESC, harga ASC");
?>

<h1 class="h3 mb-3">Kelola Layanan</h1>

<?php if ($pesan !== "") : ?><div class="alert alert-success"><?= e($pesan) ?></div><?php endif; ?>
<?php if ($error !== "") : ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <form method="post" class="bg-white border p-4">
            <h2 class="h5 mb-3"><?= $edit ? "Edit Layanan" : "Tambah Layanan" ?></h2>
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?= $edit ? (int) $edit["id"] : 0 ?>">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Layanan</label>
                <input type="text" name="nama" class="form-control" required maxlength="100" value="<?= e($edit["nama"] ?? "") ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="2" maxlength="255"><?= e($edit["deskripsi"] ?? "") ?></textarea>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" required min="0" step="1000" value="<?= e($edit["harga"] ?? "") ?>">
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label fw-semibold">Durasi (menit)</label>
                    <input type="number" name="durasi_menit" class="form-control" required min="5" step="5" value="<?= e($edit["durasi_menit"] ?? 30) ?>">
                </div>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" name="aktif" class="form-check-input" id="aktif" <?= (!$edit || $edit["aktif"]) ? "checked" : "" ?>>
                <label class="form-check-label" for="aktif">Aktif (tampil di website &amp; bisa dibooking)</label>
            </div>
            <button type="submit" class="btn btn-brass w-100"><?= $edit ? "Simpan Perubahan" : "Tambah Layanan" ?></button>
            <?php if ($edit) : ?>
            <a href="layanan.php" class="btn btn-outline-secondary w-100 mt-2">Batal Edit</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="bg-white border table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr><th>Layanan</th><th>Harga</th><th>Durasi</th><th>Status</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($daftar)) : ?>
                    <tr>
                        <td><strong><?= e($row["nama"]) ?></strong><br><small class="text-muted"><?= e($row["deskripsi"]) ?></small></td>
                        <td><?= rupiah($row["harga"]) ?></td>
                        <td><?= (int) $row["durasi_menit"] ?> menit</td>
                        <td><?= $row["aktif"] ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="layanan.php?edit=<?= (int) $row["id"] ?>" class="btn btn-outline-dark btn-sm">Edit</a>
                            <form method="post" class="d-inline" onsubmit="return confirm('Hapus layanan ini?')">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . "/footer.php"; ?>
