<?php
session_start();
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/functions.php";

if (!empty($_SESSION["admin_id"])) {
    header("Location: admin/index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = mysqli_prepare($conn, "SELECT * FROM tb_admin WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($admin && password_verify($password, $admin["password"])) {
        session_regenerate_id(true);
        $_SESSION["admin_id"] = (int) $admin["id"];
        $_SESSION["admin_nama"] = $admin["nama"];
        header("Location: admin/index.php");
        exit;
    }
    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin — ARKA Barbershop</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="style.css">
</head>
<body style="background: var(--ink);">
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-md-5 col-lg-4">
            <div class="text-center mb-4">
                <div class="display-font fs-1" style="color: var(--cream); letter-spacing: .35em;">ARKA<span style="color: var(--brass)">.</span></div>
                <p style="color: #b8b0a0;">Panel Admin</p>
            </div>
            <form method="post" class="bg-white p-4">
                <?php if ($error !== "") : ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required autocomplete="username">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-brass w-100 btn-lg">Masuk</button>
            </form>
            <p class="text-center mt-3"><a href="index.php" style="color: var(--brass);">Kembali ke beranda</a></p>
        </div>
    </div>
</div>
</body>
</html>
