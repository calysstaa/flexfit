<?php
session_start();
include "koneksi.php";

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = mysqli_prepare($conn,"SELECT * FROM users WHERE email=?");
mysqli_stmt_bind_param($stmt,"s",$email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password,$user['password'])) {

  $_SESSION['login'] = true;
  $_SESSION['id']    = $user['id'];
  $_SESSION['nama']  = $user['nama'];
  $_SESSION['email'] = $user['email'];
  $_SESSION['foto']  = $user['foto']; // ← INI KUNCI

  header("Location: dashboard.php");
  exit;
}

echo "<script>alert('Login gagal');location='login.php'</script>";
