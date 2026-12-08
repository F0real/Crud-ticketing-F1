<?php
include 'login/auth.php';
include 'partials/header.php';
include __DIR__ . '/config/koneksi.php';

$hargaKategori = [
    'General Admission' => 2500000,
    'Grandstand'        => 6500000,
    'Paddock Club'      => 18500000,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_tiket     = mysqli_real_escape_string($koneksi, trim($_POST['kode_tiket'] ?? ''));
    $nama_penonton  = mysqli_real_escape_string($koneksi, trim($_POST['nama_penonton'] ?? ''));
    $jenis_kelamin  = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin'] ?? '');
    $tgl_lahir      = mysqli_real_escape_string($koneksi, $_POST['tgl_lahir'] ?? '');
    $sirkuit        = mysqli_real_escape_string($koneksi, $_POST['sirkuit'] ?? '');
    $kategori_tiket = mysqli_real_escape_string($koneksi, $_POST['kategori_tiket'] ?? '');
    $status_tiket   = mysqli_real_escape_string($koneksi, $_POST['status_tiket'] ?? 'Confirmed');
    $catatan        = mysqli_real_escape_string($koneksi, trim($_POST['catatan'] ?? ''));

    $harga = (int)($hargaKategori[$kategori_tiket] ?? 0);

    if ($harga <= 0) {
        echo "<script>alert('Kategori tiket tidak valid!'); history.back();</script>";
        exit;
    }

    $cekKode = mysqli_query($koneksi, "SELECT kode_tiket FROM tiket_f1 WHERE kode_tiket = '$kode_tiket' LIMIT 1");
    if ($cekKode && mysqli_num_rows($cekKode) > 0) {
        echo "<script>alert('Kode tiket $kode_tiket sudah digunakan! Gunakan kode tiket lain.'); history.back();</script>";
        exit;
    }

    $foto   = $_FILES['gambar']['name'] ?? '';
    $tmp    = $_FILES['gambar']['tmp_name'] ?? '';
    $folder = __DIR__ . "/uploads/";

    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $fotoname = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($foto));

    if (move_uploaded_file($tmp, $folder . $fotoname)) {
        $fotoname_safe = mysqli_real_escape_string($koneksi, $fotoname);
        $query = "INSERT INTO tiket_f1
            (kode_tiket, nama_penonton, jenis_kelamin, tgl_lahir, sirkuit, kategori_tiket, harga, status_tiket, catatan, gambar)
            VALUES
            ('$kode_tiket', '$nama_penonton', '$jenis_kelamin', '$tgl_lahir', '$sirkuit', '$kategori_tiket', $harga, '$status_tiket', '$catatan', '$fotoname_safe')";

        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Data tiket berhasil disimpan'); window.location.href='tiket.php';</script>";
            exit;
        } else {
            echo "<script>alert('Error: " . addslashes(mysqli_error($koneksi)) . "');</script>";
        }
    } else {
        echo "<script>alert('Gagal mengunggah gambar');</script>";
    }
}
?>

<div class="main-content">
    <div class="container-fluid mt-5 page-shell">
        <div class="row">
            <div class="col-lg-12">
                <header class="page-header-box py-2">
                    <h1 class="mb-0 fw-bold">Tambah Tiket F1</h1>
                </header>

                <div class="panel-card">
                    <form action="" method="post" id="myform" enctype="multipart/form-data">
                        <div class="row py-2">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="kode_tiket">Kode Tiket</label>
                                    <input type="text" name="kode_tiket" id="kode_tiket" class="form-control" placeholder="Contoh: F1-SUZ-003" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="nama_penonton">Nama Penonton</label>
                                    <input type="text" name="nama_penonton" id="nama_penonton" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="d-block">Jenis Kelamin</label>
                                    <input type="radio" name="jenis_kelamin" id="jk_l" value="Laki-laki" required>
                                    <label for="jk_l">Laki-laki</label>
                                    &nbsp;&nbsp;
                                    <input type="radio" name="jenis_kelamin" id="jk_p" value="Perempuan" required>
                                    <label for="jk_p">Perempuan</label>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="tgl_lahir">Tanggal Lahir</label>
                                    <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="kategori_tiket">Kategori Tiket</label>
                                    <select name="kategori_tiket" id="kategori_tiket" class="form-control" required>
                                        <option value="" data-harga="0">Pilih Kategori</option>
                                        <?php foreach ($hargaKategori as $namaKategori => $nominal) : ?>
                                            <option value="<?= htmlspecialchars($namaKategori) ?>" data-harga="<?= $nominal ?>">
                                                <?= htmlspecialchars($namaKategori) ?> (Rp <?= number_format($nominal, 0, ',', '.') ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="harga_tampil">Harga Tiket</label>
                                    <input type="text" id="harga_tampil" class="form-control bg-light" value="Rp 0" readonly>
                                    <input type="hidden" name="harga" id="harga" value="0">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="sirkuit">Sirkuit / Grand Prix</label>
                                    <select name="sirkuit" id="sirkuit" class="form-control" required>
                                        <option value="">Pilih Sirkuit</option>
                                        <option value="Suzuka Circuit">Suzuka Circuit</option>
                                        <option value="Circuit de Monaco">Circuit de Monaco</option>
                                        <option value="Silverstone Circuit">Silverstone Circuit</option>
                                        <option value="Monza Circuit">Monza Circuit</option>
                                        <option value="Marina Bay Street Circuit">Marina Bay Street Circuit</option>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="status_tiket">Status Tiket</label>
                                    <select name="status_tiket" id="status_tiket" class="form-control" required>
                                        <option value="Confirmed">Confirmed</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Cancelled">Cancelled</option>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="catatan">Catatan Kursi / Tribun</label>
                                    <textarea name="catatan" id="catatan" class="form-control" rows="4" required></textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="gambar">Gambar / Poster Tiket</label>
                                    <input type="file" name="gambar" id="gambar" accept="image/*" class="form-control" required>
                                    <br>
                                    <img src="#" id="previewImg" alt="Preview" style="display: none; width: 140px; height: 90px; object-fit: cover;">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <footer class="py-3">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="tiket.php" class="btn btn-secondary">Kembali</a>
                                </footer>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const selectKategori = document.getElementById('kategori_tiket');
const hargaTampil    = document.getElementById('harga_tampil');
const hargaHidden    = document.getElementById('harga');

function updateHargaOtomatis() {
    const selectedOption = selectKategori.options[selectKategori.selectedIndex];
    const nominal = parseInt(selectedOption.getAttribute('data-harga') || '0', 10);

    hargaHidden.value = nominal;
    hargaTampil.value = 'Rp ' + nominal.toLocaleString('id-ID');
}

selectKategori.addEventListener('change', updateHargaOtomatis);
updateHargaOtomatis();

document.getElementById('gambar').addEventListener('change', function(event) {
    const [file] = event.target.files;
    if (file) {
        const previewImg = document.getElementById('previewImg');
        previewImg.src = URL.createObjectURL(file);
        previewImg.style.display = 'block';
    }
});
</script>

<?php include 'partials/footer.php'; ?>