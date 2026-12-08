<?php
include 'config/koneksi.php';

if (isset($_GET['id']) && $_GET['id'] !== '') {
    $kode_tiket = mysqli_real_escape_string($koneksi, $_GET['id']);

    $cek = mysqli_query($koneksi, "SELECT gambar FROM tiket_f1 WHERE kode_tiket = '$kode_tiket'");
    if ($data = mysqli_fetch_assoc($cek)) {
        $file_path = "uploads/" . $data['gambar'];
        if (!empty($data['gambar']) && file_exists($file_path)) {
            @unlink($file_path);
        }
    }

    $query = "DELETE FROM tiket_f1 WHERE kode_tiket = '$kode_tiket'";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data tiket berhasil dihapus'); window.location.href='tiket.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: " . addslashes(mysqli_error($koneksi)) . "'); window.location.href='tiket.php';</script>";
    }
} else {
    echo "<script>alert('Kode tiket tidak valid'); window.location.href='tiket.php';</script>";
}
?>