<?php
include '../koneksi.php';
$id       = (int)($_POST['user_id'] ?? 0);
$username = mysqli_real_escape_string($koneksi, $_POST['username'] ?? '');
$password = mysqli_real_escape_string($koneksi, $_POST['password'] ?? '');

if ($id > 0 && $username !== '' && $password !== '') {
    mysqli_query($koneksi, "UPDATE tb_user SET username = '$username', password = '$password' WHERE id = $id");
}