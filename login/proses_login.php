<?php
session_start();
include __DIR__ . '/../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $query = "SELECT * FROM tb_user WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        $isValid = ($password === $user['password']) || password_verify($password, $user['password']);

        if ($isValid) {
            $_SESSION['login']    = true;
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'] ?? 'user';

            if ($_SESSION['role'] === 'admin') {
                header("Location: ../dashboard.php");
            } else {
                header("Location: ../index.php");
            }
            exit;
        }
    }

    echo "<script>alert('Username atau password salah'); window.location.href='../login.php';</script>";
    exit;
}

header("Location: ../login.php");
exit;