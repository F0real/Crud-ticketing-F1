<?php
include '../koneksi.php';
$id = (int)($_POST['user_id'] ?? 0);
if ($id > 0) {
    mysqli_query($koneksi, "DELETE FROM tb_user WHERE id = $id");
}