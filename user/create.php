<?php
include '../koneksi.php';
$username = mysqli_real_escape_string($koneksi, $_POST['username'] ?? '');
$password = mysqli_real_escape_string($koneksi, $_POST['password'] ?? '');

if ($username !== '' && $password !== '') {
    mysqli_query($koneksi, "INSERT INTO tb_user (username, password) VALUES ('$username', '$password')");
}
?>