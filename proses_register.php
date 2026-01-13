<?php
include "koneksi.php";

if (!isset($_POST['email'], $_POST['password'])) {
    header("Location: register.php");
    exit;
}

$nama     = $_POST['nama'];
$email    = $_POST['email'];
$password = $_POST['password'];
$confirm  = $_POST['confirm_password'];

if ($password !== $confirm) {
    echo "<script>alert('Password tidak sama!');window.location='register.php';</script>";
    exit;
}

$cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Email sudah terdaftar!');window.location='register.php';</script>";
    exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn,
    "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $password_hash);
mysqli_stmt_execute($stmt);

echo "<script>alert('Registrasi berhasil, silakan login!');window.location='login.php';</script>";
?>
