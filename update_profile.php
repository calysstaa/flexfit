<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'], $_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$id    = $_SESSION['id'];
$nama  = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');

/* VALIDASI */
if ($nama === '' || $email === '') {
    header("Location: profile_settings.php?error=empty");
    exit;
}

/* UPDATE NAMA & EMAIL */
$stmt = mysqli_prepare($conn, "UPDATE users SET nama=?, email=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "ssi", $nama, $email, $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

$_SESSION['nama']  = $nama;
$_SESSION['email'] = $email;

/* UPLOAD FOTO */
if (!empty($_FILES['foto']['name'])) {

    $allowed = ['image/jpeg', 'image/png', 'image/jpg'];
    if (!in_array($_FILES['foto']['type'], $allowed)) {
        header("Location: profile_settings.php?error=type");
        exit;
    }

    if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        header("Location: profile_settings.php?error=size");
        exit;
    }

    $folder = "upload/";
    if (!is_dir($folder)) mkdir($folder, 0755, true);
<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'], $_SESSION['id'])) {
  header("Location: login.php");
  exit;
}

$id    = $_SESSION['id'];
$nama  = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($nama === '' || $email === '') {
  header("Location: profile_settings.php?error=empty");
  exit;
}

/* UPDATE NAMA & EMAIL */
$stmt = mysqli_prepare($conn, "UPDATE users SET nama=?, email=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "ssi", $nama, $email, $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

$_SESSION['nama']  = $nama;
$_SESSION['email'] = $email;

/* UPLOAD FOTO */
if (!empty($_FILES['foto']['name'])) {

  $allowed = ['image/jpeg','image/png','image/jpg'];
  if (!in_array($_FILES['foto']['type'], $allowed)) {
    header("Location: profile_settings.php?error=type");
    exit;
  }

  if ($_FILES['foto']['size'] > 2*1024*1024) {
    header("Location: profile_settings.php?error=size");
    exit;
  }

  if (!is_dir("upload")) mkdir("upload",0755,true);

  $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
  $path = "upload/user_{$id}_" . time() . ".$ext";

  if (move_uploaded_file($_FILES['foto']['tmp_name'], $path)) {
    mysqli_query($conn, "UPDATE users SET foto='$path' WHERE id='$id'");
    $_SESSION['foto'] = $path;
  }
}

header("Location: profile.php");
exit;

    $ext  = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $path = $folder . "user_" . $id . "_" . time() . "." . $ext;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $path)) {

        $stmt = mysqli_prepare($conn, "UPDATE users SET foto=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $path, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $_SESSION['foto'] = $path; // 🔴 penting
    }
}

header("Location: profile.php");
exit;
