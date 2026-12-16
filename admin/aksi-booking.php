<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = (int) ($_POST["id"] ?? 0);
$aksi = $_POST["aksi"] ?? "";
$kembali = $_POST["kembali"] ?? "index.php";

if (!in_array($kembali, ["index.php", "booking.php"], true)) {
    $kembali = "index.php";
}

$statusBaru = [
    "setujui" => "disetujui",
    "tolak"   => "ditolak",
    "selesai" => "selesai",
][$aksi] ?? null;

if ($id > 0 && $statusBaru !== null) {
    $stmt = mysqli_prepare($conn, "UPDATE tb_booking SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $statusBaru, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location: " . $kembali);
exit;
