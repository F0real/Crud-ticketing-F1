<?php
include 'partials/header.php';
include 'config\koneksi.php';

if (!isset($_GET['id']) || $_GET['id'] === '') {
    echo "<script>alert('Kode tiket tidak valid'); window.location.href='index.php';</script>";
    exit;
}

$kode_tiket = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = "SELECT * FROM tiket_f1 WHERE kode_tiket = '$kode_tiket'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) === 0) {
    echo "<script>alert('Data tiket tidak ditemukan'); window.location.href='index.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($result);
$filePath = __DIR__ . '/uploads/' . $data['gambar'];
$imgSrc = (!empty($data['gambar']) && file_exists($filePath))
    ? 'uploads/' . htmlspecialchars($data['gambar'])
    : "https://placehold.co/600x400/1e1f2b/ffffff?text=F1+Ticket";
?>

<div class="page-header-box">
    <h2 class="mb-0 fw-bold">Detail Tiket Formula 1</h2>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="f1-card p-3">
            <img src="<?= $imgSrc ?>"
                alt="<?= htmlspecialchars($data['nama_penonton']) ?>"
                class="img-fluid rounded w-100"
                style="height: 280px; object-fit: cover;">
        </div>
    </div>

    <div class="col-md-7">
        <div class="panel-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0"><?= htmlspecialchars($data['nama_penonton']) ?></h4>
                <span class="badge bg-success"><?= htmlspecialchars($data['status_tiket']) ?></span>
            </div>

            <table class="table table-borderless mb-3">
                <tr>
                    <th width="35%" class="ps-0 text-muted">Kode Tiket</th>
                    <td class="fw-semibold"><?= htmlspecialchars($data['kode_tiket']) ?></td>
                </tr>
                <tr>
                    <th class="ps-0 text-muted">Sirkuit</th>
                    <td><?= htmlspecialchars($data['sirkuit']) ?></td>
                </tr>
                <tr>
                    <th class="ps-0 text-muted">Kategori Tiket</th>
                    <td><span class="badge-f1"><?= htmlspecialchars($data['kategori_tiket']) ?></span></td>
                </tr>
                <tr>
                    <th class="ps-0 text-muted">Harga</th>
                    <td class="price-tag">Rp <?= number_format((int)$data['harga'], 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <th class="ps-0 text-muted">Jenis Kelamin</th>
                    <td><?= htmlspecialchars($data['jenis_kelamin']) ?></td>
                </tr>
                <tr>
                    <th class="ps-0 text-muted">Tanggal Lahir</th>
                    <td><?= htmlspecialchars($data['tgl_lahir']) ?></td>
                </tr>
                <tr>
                    <th class="ps-0 text-muted">Catatan</th>
                    <td><?= htmlspecialchars($data['catatan']) ?></td>
                </tr>
            </table>

            <div class="d-flex gap-2">
    <a href="index.php" class="btn btn-secondary">Kembali</a>
    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
    <?php endif; ?>
</div>
        </div>
    </div>
</div>