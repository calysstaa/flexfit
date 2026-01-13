<?php
session_start();
if (!isset($_SESSION['login'], $_SESSION['id'])) {
  header("Location: login.php");
  exit;
}

$foto = (!empty($_SESSION['foto']) && file_exists($_SESSION['foto']))
        ? $_SESSION['foto']
        : 'upload/default.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile - FlexFit</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
:root{--accent:#ff7a18}
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI",sans-serif}
body{
  min-height:100vh;
  background:linear-gradient(rgba(15,23,42,.65),rgba(15,23,42,.65)),
  url("https://images.unsplash.com/photo-1500530855697-b586d89ba3ee");
  background-size:cover;
  display:flex;
  justify-content:center;
}
.app-shell{width:100%;max-width:420px;padding:22px 20px}
.help-header a{color:var(--accent);text-decoration:none;font-weight:600}

.avatar-wrap{text-align:center;margin:25px 0;position:relative}
.avatar-large{
  width:96px;height:96px;border-radius:50%;
  object-fit:cover;border:3px solid #fff
}
.camera-btn{
  position:absolute;bottom:0;right:calc(50% - 48px);
  transform:translateX(48px);
  width:26px;height:26px;
  background:var(--accent);
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  color:#fff;font-size:11px;cursor:pointer
}
.form-group{margin-bottom:16px}
.form-group label{color:#fff;font-size:13px;font-weight:600}
.form-control{
  width:100%;padding:13px;border-radius:14px;
  border:1px solid rgba(255,255,255,.35);
  background:rgba(255,255,255,.12);
  color:#fff
}
button{
  width:100%;padding:14px;border:none;
  border-radius:14px;background:var(--accent);
  color:#fff;font-weight:700;font-size:15px
}
</style>
</head>

<body>
<div class="app-shell">

<div class="help-header">
  <a href="profile.php"><i class="fas fa-chevron-left"></i> Back</a>
</div>

<form action="update_profile.php" method="POST" enctype="multipart/form-data">

  <div class="avatar-wrap">
    <img src="<?= htmlspecialchars($foto) ?>" id="avatarPreview" class="avatar-large">

    <!-- INI PENTING: FILE INPUT HARUS DI DALAM FORM -->
    <input type="file" id="fotoInput" name="foto" accept="image/*" hidden>

    <div class="camera-btn"
         onclick="document.getElementById('fotoInput').click()">
      <i class="fas fa-camera"></i>
    </div>
  </div>

  <div class="form-group">
    <label>Full Name</label>
    <input type="text" name="nama" class="form-control"
           value="<?= htmlspecialchars($_SESSION['nama']) ?>" required>
  </div>

  <div class="form-group">
    <label>Email</label>
    <input type="email" name="email" class="form-control"
           value="<?= htmlspecialchars($_SESSION['email']) ?>" required>
  </div>

  <button type="submit">Save Changes</button>
</form>

</div>

<script>
const fotoInput = document.getElementById('fotoInput');
const avatar = document.getElementById('avatarPreview');

fotoInput.addEventListener('change', () => {
  const file = fotoInput.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => avatar.src = e.target.result;
  reader.readAsDataURL(file);
});
</script>

</body>
</html>
