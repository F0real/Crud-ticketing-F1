<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['login']) && $_SESSION['login'] === true;
$isAdmin    = $isLoggedIn && (($_SESSION['role'] ?? '') === 'admin');
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>F1 Ticketing - Katalog Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/f1-style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-f1">
    <div class="container">
        <a class="navbar-brand" href="index.php"><span class="f1-logo">F1</span> <span>TICKETING</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#pubNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="pubNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Katalog Tiket</a></li>
                <?php if ($isAdmin): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="tiket.php">Kelola Tiket</a></li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if ($isLoggedIn): ?>
                    <span class="text-light small">Halo, <?= htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="login/logout.php" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin logout?')">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-f1-red">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<div class="container page-shell">