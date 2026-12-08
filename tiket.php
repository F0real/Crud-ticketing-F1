<?php
include 'login/auth.php';
include 'partials/header.php';
?>
<div class="main-content">
    <div class="container-fluid mt-4 page-shell">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box py-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h1 class="mb-0 fw-bold">Data Tiket F1</h1>
                    <div class="text-end d-flex flex-wrap gap-2">
                        <a href="tambah_tiket.php" class="btn btn-primary">Tambah Tiket</a>
                        <a href="cetak_pdf.php" class="btn btn-danger" target="_blank">Cetak PDF</a>
                    </div>
                </div>

                <div class="panel-card">
                    <table class="table table-bordered table-striped w-100" id="tabel_tiket">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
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
                            <?php
                            include __DIR__ . '/config/koneksi.php';

                            $query = "SELECT * FROM tiket_f1 ORDER BY kode_tiket ASC";
                            $result = mysqli_query($koneksi, $query);
                            $no = 1;

                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td><img src='uploads/" . htmlspecialchars($row['gambar']) . "' width='100' style='height:65px; object-fit:cover;' class='thumb-table'></td>";
                                echo "<td>" . htmlspecialchars($row['kode_tiket']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['nama_penonton']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['sirkuit']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['kategori_tiket']) . "</td>";
                                echo "<td>Rp " . number_format((int)$row['harga'], 0, ',', '.') . "</td>";
                                echo "<td>" . htmlspecialchars($row['status_tiket']) . "</td>";
                                echo "<td>";
                                echo "<a href='detail.php?id=" . urlencode($row['kode_tiket']) . "' class='btn btn-sm btn-info text-white'>Detail</a> ";
                                echo "<a href='edit_tiket.php?id=" . urlencode($row['kode_tiket']) . "' class='btn btn-sm btn-warning'>Edit</a> ";
                                echo "<a href='hapus_tiket.php?id=" . urlencode($row['kode_tiket']) . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Apakah Anda yakin ingin menghapus tiket ini?\")'>Hapus</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#tabel_tiket').DataTable();
});
</script>

<?php include 'partials/footer.php'; ?>