<?php
include 'partials/main.php';
include 'config\koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

if (($_SESSION['role'] ?? 'user') === 'admin') {
    header("Location: dashboard.php");
    exit;
}

header("Location: katalog.php");
exit;
$query = "SELECT * FROM tiket_f1 ORDER BY kode_tiket ASC";
$result = mysqli_query($koneksi, $query);

$fallbackImg = "data:image/svg+xml;charset=UTF-8," . rawurlencode('
<svg xmlns="http://www.w3.org/2000/svg" width="600" height="360" viewBox="0 0 600 360">
  <rect width="600" height="360" fill="#1e1f2b"/>
  <rect x="0" y="348" width="600" height="12" fill="#e10600"/>
  <text x="50%" y="46%" dominant-baseline="middle" text-anchor="middle" fill="#ffffff" font-family="Arial, sans-serif" font-size="24" font-weight="bold">FORMULA 1 TICKET</text>
  <text x="50%" y="58%" dominant-baseline="middle" text-anchor="middle" fill="#a0a4b8" font-family="Arial, sans-serif" font-size="14">Upload gambar ke folder uploads/</text>
</svg>');
?>

<div class="page-header-box d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h2 class="mb-0 fw-bold">Daftar Tiket Formula 1</h2>
        <small class="text-muted">Pilih tiket Grand Prix untuk melihat detail kursi dan kategori</small>
    </div>
    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <a href="tiket.php" class="btn btn-dark">Kelola Data (CRUD)</a>
    <?php endif; ?>
</div>
<div class="row g-4">
    <?php while ($data = mysqli_fetch_assoc($result)) :
        $filePath = __DIR__ . '/uploads/' . $data['gambar'];
        $imgSrc = (!empty($data['gambar']) && file_exists($filePath))
            ? 'uploads/' . htmlspecialchars($data['gambar'])
            : $fallbackImg;
    ?>
        <div class="col-md-4">
            <div class="card f1-card h-100">
                <img src="<?= $imgSrc ?>"
                    alt="<?= htmlspecialchars($data['nama_penonton']) ?>"
                    class="f1-card-img">

                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge-f1"><?= htmlspecialchars($data['kategori_tiket']) ?></span>
                        <small class="text-muted fw-semibold"><?= htmlspecialchars($data['kode_tiket']) ?></small>
                    </div>

                    <h5 class="card-title fw-bold mb-2"><?= htmlspecialchars($data['nama_penonton']) ?></h5>
                    <p class="card-text text-muted small mb-3"><strong>Sirkuit:</strong> <?= htmlspecialchars($data['sirkuit']) ?></p>

                    <div class="mt-auto">
                        <div class="price-tag mb-3">Rp <?= number_format((int)$data['harga'], 0, ',', '.') ?></div>
                        <a href="detail.php?id=<?= urlencode($data['kode_tiket']) ?>" class="btn btn-f1-red w-100">Detail Tiket</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>