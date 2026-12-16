<?php
$judulHalaman = "Kelola Barber";
$halamanAktif = "barber";
require_once __DIR__ . "/header.php";

$pesan = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "";
    $id = (int) ($_POST["id"] ?? 0);

    if ($aksi === "simpan") {
        $nama = trim($_POST["nama"] ?? "");
        $spesialisasi = trim($_POST["spesialisasi"] ?? "");
        $bio = trim($_POST["bio"] ?? "");
        $aktif = isset($_POST["aktif"]) ? 1 : 0;

        if ($nama === "") {
            $error = "Nama barber wajib diisi.";
        } elseif ($id > 0) {
            $stmt = mysqli_prepare($conn, "UPDATE tb_barber SET nama = ?, spesialisasi = ?, bio = ?, aktif = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssii", $nama, $spesialisasi, $bio, $aktif, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $pesan = "Data barber berhasil diperbarui.";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO tb_barber (nama, spesialisasi, bio, aktif) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssi", $nama, $spesialisasi, $bio, $aktif);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $pesan = "Barber baru berhasil ditambahkan.";
        }
    } elseif ($aksi === "hapus" && $id > 0) {
        $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM tb_booking WHERE barber_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $dipakai = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))["total"];
        mysqli_stmt_close($stmt);

        if ($dipakai > 0) {
            $stmt = mysqli_prepare($conn, "UPDATE tb_barber SET aktif = 0 WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $pesan = "Barber sudah punya riwayat booking, jadi dinonaktifkan saja agar riwayat tetap utuh.";
        } else {
            $stmt = mysqli_prepare($conn, "DELETE FROM tb_barber WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $pesan = "Barber berhasil dihapus.";
        }
    }
}

$edit = null;
if (isset($_GET["edit"])) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM tb_barber WHERE id = ?");
    $editId = (int) $_GET["edit"];
    mysqli_stmt_bind_param($stmt, "i", $editId);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

$daftar = mysqli_query($conn, "SELECT br.*, COUNT(b.id) AS total_booking FROM tb_barber br LEFT JOIN tb_booking b ON b.barber_id = br.id GROUP BY br.id ORDER BY br.aktif DESC, br.id ASC");
?>

<h1 class="h3 mb-3">Kelola Barber</h1>

<?php if ($pesan !== "") : ?><div class="alert alert-success"><?= e($pesan) ?></div><?php endif; ?>
<?php if ($error !== "") : ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <form method="post" class="bg-white border p-4">
            <h2 class="h5 mb-3"><?= $edit ? "Edit Barber" : "Tambah Barber" ?></h2>
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?= $edit ? (int) $edit["id"] : 0 ?>">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Barber</label>
                <input type="text" name="nama" class="form-control" required maxlength="100" value="<?= e($edit["nama"] ?? "") ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Spesialisasi</label>
                <input type="text" name="spesialisasi" class="form-control" maxlength="100" value="<?= e($edit["spesialisasi"] ?? "") ?>" placeholder="Contoh: Skin Fade &amp; Modern Cut">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Bio Singkat</label>
                <textarea name="bio" class="form-control" rows="3" maxlength="255"><?= e($edit["bio"] ?? "") ?></textarea>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" name="aktif" class="form-check-input" id="aktif" <?= (!$edit || $edit["aktif"]) ? "checked" : "" ?>>
                <label class="form-check-label" for="aktif">Aktif (tampil di website &amp; bisa dibooking)</label>
            </div>
            <button type="submit" class="btn btn-brass w-100"><?= $edit ? "Simpan Perubahan" : "Tambah Barber" ?></button>
            <?php if ($edit) : ?>
            <a href="barber.php" class="btn btn-outline-secondary w-100 mt-2">Batal Edit</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="bg-white border table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr><th>Barber</th><th>Spesialisasi</th><th>Total Booking</th><th>Status</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($daftar)) : ?>
                    <tr>
                        <td><strong><?= e($row["nama"]) ?></strong><br><small class="text-muted"><?= e($row["bio"]) ?></small></td>
                        <td><?= e($row["spesialisasi"]) ?></td>
                        <td><?= (int) $row["total_booking"] ?></td>
                        <td><?= $row["aktif"] ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="barber.php?edit=<?= (int) $row["id"] ?>" class="btn btn-outline-dark btn-sm">Edit</a>
                            <form method="post" class="d-inline" onsubmit="return confirm('Hapus barber ini?')">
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
