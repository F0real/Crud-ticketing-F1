<?php
include 'login/auth.php';
include 'partials/user_header.php';
include __DIR__ . '/config/koneksi.php';

// Highlight 3 kategori produk tiket
$produkTiket = [
    [
        'kategori'  => 'General Admission',
        'harga'     => 2500000,
        'badge'     => 'Akses Area Terbuka',
        'deskripsi' => 'Akses area bukit/rumput di sekitar sirkuit dengan layar raksasa dan suasana balapan yang meriah.',
        'gambar'    => '',
    ],
    [
        'kategori'  => 'Grandstand',
        'harga'     => 6500000,
        'badge'     => 'Kursi Tribun Bernomor',
        'deskripsi' => 'Posisi duduk nyaman di tribun utama dengan pandangan langsung ke lintasan dan zona aksi balap.',
        'gambar'    => '',
    ],
    [
        'kategori'  => 'Paddock Club',
        'harga'     => 18500000,
        'badge'     => 'VIP',
        'deskripsi' => 'Eksklusif di atas pit lane dengan lounge hospitality, sajian premium, dan akses area VIP.',
        'gambar'    => '',
    ],
];

$daftarSirkuit = [
    'Suzuka Circuit',
    'Circuit de Monaco',
    'Silverstone Circuit',
    'Monza Circuit',
    'Marina Bay Street Circuit',
];

$pesanAlert = '';

// Proses pemesanan tiket saat form di modal dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_penonton  = mysqli_real_escape_string($koneksi, trim($_POST['nama_penonton'] ?? ''));
    $tgl_lahir      = mysqli_real_escape_string($koneksi, $_POST['tgl_lahir'] ?? '');
    $jenis_kelamin  = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin'] ?? '');
    $sirkuit        = mysqli_real_escape_string($koneksi, $_POST['sirkuit'] ?? '');
    $kategori_tiket = mysqli_real_escape_string($koneksi, $_POST['kategori_tiket'] ?? '');

    // Pencocokkan kategori & harga dari daftar resmi
    $harga = 0;
    $gambarDipilih = 'f1_ticket_default.jpg';
    foreach ($produkTiket as $item) {
        if ($item['kategori'] === $kategori_tiket) {
            $harga = (int)$item['harga'];
            $gambarDipilih = $item['gambar'];
            break;
        }
    }

    if ($nama_penonton === '' || $tgl_lahir === '' || $jenis_kelamin === '' || $sirkuit === '' || $harga <= 0) {
        $pesanAlert = "<div class='alert alert-danger'>Lengkapi semua data pemesanan dan pilih kategori tiket yang valid.</div>";
    } else {
        // Kode tiket otomatis
        $kodePrefix = 'F1-' . strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $sirkuit), 0, 3));
        do {
            $kode_tiket = $kodePrefix . '-' . random_int(100, 999);
            $kode_safe  = mysqli_real_escape_string($koneksi, $kode_tiket);
            $cek        = mysqli_query($koneksi, "SELECT kode_tiket FROM tiket_f1 WHERE kode_tiket = '$kode_safe' LIMIT 1");
        } while ($cek && mysqli_num_rows($cek) > 0);

        $catatan_default = "Pemesanan online via katalog user (" . htmlspecialchars($kategori_tiket, ENT_QUOTES) . ")";
        $catatan_safe    = mysqli_real_escape_string($koneksi, $catatan_default);
        $gambar_safe     = mysqli_real_escape_string($koneksi, $gambarDipilih);

        $queryInsert = "INSERT INTO tiket_f1
            (kode_tiket, nama_penonton, jenis_kelamin, tgl_lahir, sirkuit, kategori_tiket, harga, status_tiket, catatan, gambar)
            VALUES
            ('$kode_safe', '$nama_penonton', '$jenis_kelamin', '$tgl_lahir', '$sirkuit', '$kategori_tiket', $harga, 'Pending', '$catatan_safe', '$gambar_safe')";

        if (mysqli_query($koneksi, $queryInsert)) {
            $pesanAlert = "
            <div class='alert alert-success alert-dismissible fade show' role='alert'>
                <strong>Tiket berhasil dipesan!</strong> Kode tiket Anda: <strong>" . htmlspecialchars($kode_tiket) . "</strong>
                (Kategori: <strong>" . htmlspecialchars($kategori_tiket) . "</strong>, Sirkuit: <strong>" . htmlspecialchars($sirkuit) . "</strong>, Status: <strong>Pending</strong>).
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
        } else {
            $pesanAlert = "<div class='alert alert-danger'>Gagal menyimpan pesanan: " . htmlspecialchars(mysqli_error($koneksi)) . "</div>";
        }
    }
}

$fallbackImg = "data:image/svg+xml;charset=UTF-8," . rawurlencode('
<svg xmlns="http://www.w3.org/2000/svg" width="600" height="360" viewBox="0 0 600 360">
  <rect width="600" height="360" fill="#15151e"/>
  <rect x="0" y="346" width="600" height="14" fill="#e10600"/>
  <text x="50%" y="45%" dominant-baseline="middle" text-anchor="middle" fill="#ffffff" font-family="Arial, sans-serif" font-size="24" font-weight="bold">FORMULA 1 PASS</text>
  <text x="50%" y="58%" dominant-baseline="middle" text-anchor="middle" fill="#a0a4b8" font-family="Arial, sans-serif" font-size="14">Official Grand Prix Ticket</text>
</svg>');
?>

<div class="page-header-box d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h2 class="mb-0 fw-bold">Kategori Tiket Formula 1</h2>
        <small class="text-muted">Pilih salah satu kategori tiket di bawah lalu lengkapi data pemesanan Anda</small>
    </div>
    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <a href="tiket.php" class="btn btn-dark">Kelola Data (CRUD)</a>
    <?php endif; ?>
</div>

<?= $pesanAlert; ?>

<div class="row g-4">
    <?php foreach ($produkTiket as $produk) :
        $filePath = __DIR__ . '/uploads/' . $produk['gambar'];
        $imgSrc   = (!empty($produk['gambar']) && file_exists($filePath))
            ? 'uploads/' . htmlspecialchars($produk['gambar'])
            : $fallbackImg;
    ?>
        <div class="col-md-4">
            <div class="card f1-card h-100">
                <img src="<?= $imgSrc; ?>"
                    alt="<?= htmlspecialchars($produk['kategori']); ?>"
                    class="f1-card-img">

                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge-f1"><?= htmlspecialchars($produk['badge']); ?></span>
                    </div>

                    <h4 class="card-title fw-bold mb-2"><?= htmlspecialchars($produk['kategori']); ?></h4>
                    <p class="card-text text-muted small mb-4"><?= htmlspecialchars($produk['deskripsi']); ?></p>

                    <div class="mt-auto">
                        <div class="price-tag mb-3">
                            Rp <?= number_format((int)$produk['harga'], 0, ',', '.'); ?>
                        </div>
                        <button type="button"
                            class="btn btn-f1-red w-100 btnPilihKategori"
                            data-kategori="<?= htmlspecialchars($produk['kategori'], ENT_QUOTES); ?>"
                            data-harga="<?= (int)$produk['harga']; ?>"
                            data-harga-format="Rp <?= number_format((int)$produk['harga'], 0, ',', '.'); ?>">
                            Pilih <?= htmlspecialchars($produk['kategori']); ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="modal fade" id="modalPesanTiket" tabindex="-1" aria-labelledby="modalPesanTiketLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="" method="post">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold" id="modalPesanTiketLabel">Pesan Tiket F1</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="p-3 rounded bg-light border mb-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted">Kategori Terpilih</div>
                            <div class="fw-bold" id="labelKategoriTerpilih">-</div>
                        </div>
                        <div class="text-end">
                            <div class="small text-muted">Harga Tiket</div>
                            <div class="fw-bold text-danger" id="labelHargaTerpilih">Rp 0</div>
                        </div>
                    </div>

                    <input type="hidden" name="kategori_tiket" id="inputKategoriTiket" required>

                    <div class="mb-3">
                        <label for="nama_penonton" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_penonton" id="nama_penonton" class="form-control" placeholder="Masukkan nama sesuai identitas" required>
                    </div>

                    <div class="mb-3">
                        <label for="tgl_lahir" class="form-label fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Jenis Kelamin</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkLaki" value="Laki-laki" required>
                            <label class="form-check-label" for="jkLaki">Laki-laki</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkPerempuan" value="Perempuan" required>
                            <label class="form-check-label" for="jkPerempuan">Perempuan</label>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="sirkuit" class="form-label fw-semibold">Sirkuit yang Diinginkan</label>
                        <select name="sirkuit" id="sirkuit" class="form-select" required>
                            <option value="">-- Pilih Sirkuit --</option>
                            <?php foreach ($daftarSirkuit as $sirkuit) : ?>
                                <option value="<?= htmlspecialchars($sirkuit); ?>"><?= htmlspecialchars($sirkuit); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-f1-red">Konfirmasi Pemesanan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modalEl = document.getElementById('modalPesanTiket');
    const modalInstance = new bootstrap.Modal(modalEl);

    document.querySelectorAll('.btnPilihKategori').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const kategori = this.getAttribute('data-kategori');
            const hargaFmt = this.getAttribute('data-harga-format');

            document.getElementById('inputKategoriTiket').value = kategori;
            document.getElementById('labelKategoriTerpilih').textContent = kategori;
            document.getElementById('labelHargaTerpilih').textContent = hargaFmt;
            document.getElementById('modalPesanTiketLabel').textContent = 'Pesan Tiket - ' + kategori;

            modalInstance.show();
        });
    });
});
</script>

<?php include 'partials/user_footer.php'; ?>