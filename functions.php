<?php
function rupiah($angka) {
    return "Rp" . number_format((float) $angka, 0, ",", ".");
}

function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}

function labelStatus($status) {
    $label = [
        "pending"   => ["Menunggu Konfirmasi", "warning"],
        "disetujui" => ["Disetujui", "success"],
        "ditolak"   => ["Ditolak", "danger"],
        "selesai"   => ["Selesai", "secondary"],
    ];
    return $label[$status] ?? [$status, "secondary"];
}

function daftarJam() {
    $jam = [];
    for ($j = 10; $j <= 20; $j++) {
        $jam[] = sprintf("%02d:00", $j);
        if ($j < 20) {
            $jam[] = sprintf("%02d:30", $j);
        }
    }
    return $jam;
}

function buatKodeBooking($conn) {
    do {
        $kode = "ARKA-" . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
        $stmt = mysqli_prepare($conn, "SELECT id FROM tb_booking WHERE kode = ?");
        mysqli_stmt_bind_param($stmt, "s", $kode);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $ada = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);
    } while ($ada);
    return $kode;
}
