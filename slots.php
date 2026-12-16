<?php
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/functions.php";

header("Content-Type: application/json");

$barberId = (int) ($_GET["barber"] ?? 0);
$tanggal  = $_GET["tanggal"] ?? "";

if ($barberId <= 0 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    echo json_encode(["penuh" => []]);
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT TIME_FORMAT(jam, '%H:%i') AS jam FROM tb_booking WHERE barber_id = ? AND tanggal = ? AND status IN ('pending','disetujui')");
mysqli_stmt_bind_param($stmt, "is", $barberId, $tanggal);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$penuh = [];
while ($row = mysqli_fetch_assoc($hasil)) {
    $penuh[] = $row["jam"];
}

echo json_encode(["penuh" => $penuh]);
