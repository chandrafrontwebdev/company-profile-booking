<?php
$judulHalaman = "Booking Online — ARKA Barbershop";
require_once __DIR__ . "/header.php";

$layananDipilih = (int) ($_GET["layanan"] ?? 0);
$barberDipilih  = (int) ($_GET["barber"] ?? 0);
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama      = trim($_POST["nama"] ?? "");
    $telepon   = trim($_POST["telepon"] ?? "");
    $layananId = (int) ($_POST["layanan"] ?? 0);
    $barberId  = (int) ($_POST["barber"] ?? 0);
    $tanggal   = $_POST["tanggal"] ?? "";
    $jam       = $_POST["jam"] ?? "";
    $catatan   = trim($_POST["catatan"] ?? "");

    $layananDipilih = $layananId;
    $barberDipilih  = $barberId;

    if ($nama === "" || $telepon === "" || $layananId <= 0 || $barberId <= 0) {
        $error = "Nama, nomor WhatsApp, layanan, dan barber wajib diisi.";
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || $tanggal < date("Y-m-d")) {
        $error = "Tanggal booking tidak valid. Pilih hari ini atau setelahnya.";
    } elseif (!in_array($jam, daftarJam(), true)) {
        $error = "Pilih jam booking yang tersedia.";
    } elseif ($tanggal === date("Y-m-d") && $jam <= date("H:i")) {
        $error = "Jam tersebut sudah lewat. Pilih jam lain hari ini.";
    } else {
        mysqli_begin_transaction($conn);

        $stmt = mysqli_prepare($conn, "SELECT id FROM tb_barber WHERE id = ? AND aktif = 1 FOR UPDATE");
        mysqli_stmt_bind_param($stmt, "i", $barberId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $barberAda = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        $jamDb = $jam . ":00";
        $stmt = mysqli_prepare($conn, "SELECT id FROM tb_booking WHERE barber_id = ? AND tanggal = ? AND jam = ? AND status IN ('pending','disetujui')");
        mysqli_stmt_bind_param($stmt, "iss", $barberId, $tanggal, $jamDb);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $slotPenuh = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        if (!$barberAda) {
            mysqli_rollback($conn);
            $error = "Barber yang dipilih tidak tersedia.";
        } elseif ($slotPenuh) {
            mysqli_rollback($conn);
            $error = "Maaf, slot jam " . $jam . " pada tanggal tersebut baru saja terisi. Silakan pilih jam atau barber lain.";
        } else {
            $kode = buatKodeBooking($conn);
            $stmt = mysqli_prepare($conn, "INSERT INTO tb_booking (kode, nama, telepon, layanan_id, barber_id, tanggal, jam, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssiisss", $kode, $nama, $telepon, $layananId, $barberId, $tanggal, $jamDb, $catatan);
            $berhasil = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($berhasil) {
                mysqli_commit($conn);
                header("Location: konfirmasi.php?kode=" . urlencode($kode));
                exit;
            }
            mysqli_rollback($conn);
            $error = "Booking gagal disimpan. Silakan coba lagi.";
        }
    }
}

$daftarLayanan = mysqli_query($conn, "SELECT * FROM tb_layanan WHERE aktif = 1 ORDER BY harga ASC");
$daftarBarber  = mysqli_query($conn, "SELECT * FROM tb_barber WHERE aktif = 1 ORDER BY id ASC");
?>

<section class="py-5">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <p class="section-title">Booking Online</p>
                    <h1 class="display-6">Amankan kursimu</h1>
                    <hr class="garis-brass mx-auto">
                    <p class="text-muted">Isi formulir berikut, lalu simpan kode booking yang kamu terima. Tim kami akan mengonfirmasi lewat WhatsApp.</p>
                </div>

                <?php if ($error !== "") : ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="post" class="bg-white border p-4 p-md-5" id="formBooking">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="nama">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" required maxlength="100" value="<?= e($_POST["nama"] ?? "") ?>" placeholder="Contoh: Andi Wijaya">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="telepon">Nomor WhatsApp</label>
                            <input type="tel" class="form-control" id="telepon" name="telepon" required maxlength="30" value="<?= e($_POST["telepon"] ?? "") ?>" placeholder="0812xxxxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="layanan">Layanan</label>
                            <select class="form-select" id="layanan" name="layanan" required>
                                <option value="">— Pilih layanan —</option>
                                <?php while ($row = mysqli_fetch_assoc($daftarLayanan)) : ?>
                                <option value="<?= (int) $row["id"] ?>" <?= $layananDipilih === (int) $row["id"] ? "selected" : "" ?>>
                                    <?= e($row["nama"]) ?> — <?= rupiah($row["harga"]) ?> (±<?= (int) $row["durasi_menit"] ?> menit)
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="barber">Barber</label>
                            <select class="form-select" id="barber" name="barber" required>
                                <option value="">— Pilih barber —</option>
                                <?php while ($row = mysqli_fetch_assoc($daftarBarber)) : ?>
                                <option value="<?= (int) $row["id"] ?>" <?= $barberDipilih === (int) $row["id"] ? "selected" : "" ?>>
                                    <?= e($row["nama"]) ?> (<?= e($row["spesialisasi"]) ?>)
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="tanggal">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" required min="<?= date("Y-m-d") ?>" max="<?= date("Y-m-d", strtotime("+30 days")) ?>" value="<?= e($_POST["tanggal"] ?? date("Y-m-d")) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Jam Tersedia</label>
                            <div class="slot-jam" id="daftarSlot">
                                <?php foreach (daftarJam() as $jam) : ?>
                                <label data-jam="<?= $jam ?>">
                                    <input type="radio" name="jam" value="<?= $jam ?>" <?= (($_POST["jam"] ?? "") === $jam) ? "checked" : "" ?>>
                                    <span><?= $jam ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                            <div class="form-text" id="infoSlot">Pilih barber dan tanggal untuk melihat slot yang masih kosong. Jam yang dicoret sudah terisi.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="catatan">Catatan (opsional)</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="2" maxlength="255" placeholder="Contoh: samping lebih tipis, atas jangan terlalu pendek"><?= e($_POST["catatan"] ?? "") ?></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-brass btn-lg w-100">Kirim Booking</button>
                        </div>
                    </div>
                </form>

                <p class="text-center text-muted mt-3">Sudah booking sebelumnya? <a href="cek-booking.php">Cek status booking di sini</a>.</p>
            </div>
        </div>
    </div>
</section>

<script>
const barberSelect = document.getElementById('barber');
const tanggalInput = document.getElementById('tanggal');
const infoSlot = document.getElementById('infoSlot');

async function muatSlot() {
    const barber = barberSelect.value;
    const tanggal = tanggalInput.value;
    document.querySelectorAll('#daftarSlot label').forEach(function (label) {
        label.classList.remove('penuh');
        label.querySelector('input').disabled = false;
    });
    if (!barber || !tanggal) {
        infoSlot.textContent = 'Pilih barber dan tanggal untuk melihat slot yang masih kosong. Jam yang dicoret sudah terisi.';
        return;
    }
    try {
        const respon = await fetch('slots.php?barber=' + encodeURIComponent(barber) + '&tanggal=' + encodeURIComponent(tanggal));
        const data = await respon.json();
        let kosong = 0;
        document.querySelectorAll('#daftarSlot label').forEach(function (label) {
            const jam = label.getAttribute('data-jam');
            const input = label.querySelector('input');
            if (data.penuh.includes(jam)) {
                label.classList.add('penuh');
                input.disabled = true;
                if (input.checked) input.checked = false;
            } else {
                kosong++;
            }
        });
        infoSlot.textContent = kosong > 0
            ? kosong + ' slot masih tersedia pada tanggal tersebut.'
            : 'Semua slot pada tanggal tersebut sudah penuh. Coba tanggal atau barber lain.';
    } catch (err) {
        infoSlot.textContent = 'Gagal memuat ketersediaan slot. Ketersediaan tetap diperiksa ulang saat booking dikirim.';
    }
}

barberSelect.addEventListener('change', muatSlot);
tanggalInput.addEventListener('change', muatSlot);
muatSlot();
</script>

<?php require_once __DIR__ . "/footer.php"; ?>
