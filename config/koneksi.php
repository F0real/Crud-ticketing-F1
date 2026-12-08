<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "f1_ticketing";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>