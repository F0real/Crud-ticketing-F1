<?php
include 'login/auth.php';
include 'partials/header.php';
include __DIR__ . '/config/koneksi.php';

if (!isset($_GET['id']) || $_GET['id'] === '') {
    echo "<script>alert('Kode tiket tidak valid'); window.location.href='tiket.php';</script>";
    exit;
}

$id_awal = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = "SELECT * FROM tiket_f1 WHERE kode_tiket = '$id_awal' LIMIT 1";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<script>alert('Data tiket tidak ditemukan'); window.location.href='tiket.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_tiket   = mysqli_real_escape_string($koneksi, $_POST['kode_tiket'] ?? $row['kode_tiket']);
    $status_tiket = mysqli_real_escape_string($koneksi, $_POST['status_tiket'] ?? '');

    $allowedStatus = ['Confirmed', 'Pending', 'Cancelled'];
    if (!in_array($status_tiket, $allowedStatus, true)) {
        echo "<script>alert('Status tiket tidak valid!'); history.back();</script>";
        exit;
    }

    $queryUpdate = "UPDATE tiket_f1
                    SET status_tiket = '$status_tiket'
                    WHERE kode_tiket = '$kode_tiket'";

    if (mysqli_query($koneksi, $queryUpdate)) {
        echo "<script>alert('Status tiket berhasil diperbarui'); window.location.href='tiket.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error: " . addslashes(mysqli_error($koneksi)) . "');</script>";
    }
}

$daftarStatus = ['Confirmed', 'Pending', 'Cancelled'];
?>

<div class="main-content">
    <div class="container-fluid mt-5 page-shell">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <header class="page-header-box py-2">
                    <h1 class="mb-0 fw-bold">Ubah Status Tiket F1</h1>
                </header>

                <div class="panel-card">
                    <div class="mb-4 p-3 rounded bg-light border">
                        <div class="row g-2 small">
                            <div class="col-sm-6"><strong>Kode Tiket:</strong> <?= htmlspecialchars($row['kode_tiket']); ?></div>
                            <div class="col-sm-6"><strong>Penonton:</strong> <?= htmlspecialchars($row['nama_penonton']); ?></div>
                            <div class="col-sm-6"><strong>Sirkuit:</strong> <?= htmlspecialchars($row['sirkuit']); ?></div>
                            <div class="col-sm-6"><strong>Kategori:</strong> <?= htmlspecialchars($row['kategori_tiket']); ?></div>
                            <div class="col-sm-12"><strong>Harga:</strong> Rp <?= number_format((int)$row['harga'], 0, ',', '.'); ?></div>
                        </div>
                    </div>

                    <form action="" method="post" id="myform">
                        <input type="hidden" name="kode_tiket" value="<?= htmlspecialchars($row['kode_tiket']); ?>">

                        <div class="form-group mb-4">
                            <label for="status_tiket" class="form-label fw-semibold">Status Tiket</label>
                            <select name="status_tiket" id="status_tiket" class="form-select" required>
                                <?php foreach ($daftarStatus as $status) : ?>
                                    <option value="<?= $status; ?>" <?= ($row['status_tiket'] === $status) ? 'selected' : ''; ?>>
                                        <?= $status; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Status</button>
                            <a href="tiket.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>