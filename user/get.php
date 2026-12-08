<?php
include '../koneksi.php';
$id = (int)($_GET['user_id'] ?? 0);
$result = mysqli_query($koneksi, "SELECT id, username, password FROM tb_user WHERE id = $id");
echo json_encode(mysqli_fetch_assoc($result));
?>