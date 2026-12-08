<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentUserPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn      = isset($_SESSION['login']) && $_SESSION['login'] === true;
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
<nav class="navbar navbar-expand-lg navbar-dark navbar-f1 sticky-top">
    <div class="container">
        <a class="navbar-brand" href="katalog.php"><span class="f1-logo">F1</span> <span>TICKETING</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="userNavbar">
            <ul class="navbar-nav me-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= $currentUserPage === 'katalog.php' ? 'active' : '' ?>" href="katalog.php">
                        Katalog Tiket
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <?php if ($isLoggedIn): ?>
                    <span class="text-light small">
                        Penonton: <strong><?= htmlspecialchars($_SESSION['username'] ?? 'User'); ?></strong>
                    </span>
                    <a href="login/logout.php"
                        class="btn btn-sm btn-outline-danger"
                        onclick="return confirm('Yakin ingin logout?')">
                        Logout
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-f1-red">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="user-wrapper">
    <div class="container page-shell">