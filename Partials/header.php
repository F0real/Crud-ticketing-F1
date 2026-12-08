<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentAdminPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>F1 Ticketing Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="assets/f1-style.css">
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark topbar-f1 sticky-top py-3">
        <div class="container-fluid px-4">
            <a class="navbar-brand me-4" href="dashboard.php">
                <span class="f1-logo">F1</span> <span>ADMIN</span>
            </a>

            <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="adminNavbar">
                <div class="d-flex flex-wrap gap-2 me-auto my-2 my-lg-0">
                    <a class="nav-btn <?= $currentAdminPage === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
                        Dashboard
                    </a>
                    <a class="nav-btn <?= in_array($currentAdminPage, ['tiket.php', 'tambah_tiket.php', 'edit_tiket.php']) ? 'active' : '' ?>" href="tiket.php">
                        Data Tiket
                    </a>
                </div>

                <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                    <span class="badge bg-warning">ADMIN</span>
                    <a href="login/logout.php"
                        class="btn btn-sm btn-danger fw-semibold"
                        onclick="return confirm('Yakin ingin logout dari panel admin?')">
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>

<div class="admin-wrapper">