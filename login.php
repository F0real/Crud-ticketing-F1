<?php
session_start();
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - F1 Ticketing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/f1-style.css">
</head>
<body class="login-bg flex-column">
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="eyebrow">Formula 1 Operations</div>
            <h2 class="fw-bold mb-1">Login Sistem</h2>
            <p class="text-muted small mb-0">Masuk menggunakan akun Admin atau User</p>
        </div>

        <form action="login/proses_login.php" method="post">
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-f1-red w-100 py-2">Masuk</button>
        </form>
    </div>

    <?php include 'Partials\login_footer.php'; ?>