<?php
include 'login/auth.php';
include 'partials/header.php';
include __DIR__ . '/config/koneksi.php';

$totalTiket   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tiket_f1"))['total'] ?? 0;
$confirmed    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tiket_f1 WHERE status_tiket = 'Confirmed'"))['total'] ?? 0;
$totalOmzet   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(harga), 0) AS total FROM tiket_f1 WHERE status_tiket != 'Cancelled'"))['total'] ?? 0;
$terbaruQuery = mysqli_query($koneksi, "SELECT * FROM tiket_f1 ORDER BY kode_tiket DESC LIMIT 5");
?>

<div class="container-fluid px-4 page-shell">
    <div class="page-header-box d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h1 class="h3 mb-1 fw-bold">Dashboard F1 Ticketing</h1>
            <p class="text-muted mb-0">Selamat datang, <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></strong></p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total Tiket</div>
                <div class="stat-value"><?= (int)$totalTiket; ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Tiket Confirmed</div>
                <div class="stat-value text-success"><?= (int)$confirmed; ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total Harga Terjual</div>
                <div class="stat-value fs-4">Rp <?= number_format((int)$totalOmzet, 0, ',', '.'); ?></div>
            </div>
        </div>
    </div>

    <div class="panel-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold">Tiket Terbaru</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Nama Penonton</th>
                        <th>Sirkuit</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($terbaruQuery)) : ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($row['kode_tiket']); ?></td>
                            <td><?= htmlspecialchars($row['nama_penonton']); ?></td>
                            <td><?= htmlspecialchars($row['sirkuit']); ?></td>
                            <td><span class="badge-f1"><?= htmlspecialchars($row['kategori_tiket']); ?></span></td>
                            <td>Rp <?= number_format((int)$row['harga'], 0, ',', '.'); ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($row['status_tiket']); ?></span></td>
                            <td>
                                <a href="detail.php?id=<?= urlencode($row['kode_tiket']); ?>" class="btn btn-sm btn-info text-white">Detail</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>