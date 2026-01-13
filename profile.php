<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile - FlexFit</title>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
/* RESET */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Plus Jakarta Sans', sans-serif;
}

/* FORCE MOBILE MODE */
body {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  background: #0f172a;
}

/* APP SHELL */
.app-shell {
  width: 100%;
  max-width: 420px;
  min-height: 100vh;
  background: #f5f6fa;
  padding: 24px 20px 100px;
  box-shadow: 0 0 40px rgba(0,0,0,0.35);
  border-radius: 22px;
}

/* PROFILE CARD */
.glass-card {
  background: #ffffff;
  border-radius: 24px;
  padding: 28px 20px;
  text-align: center;
  box-shadow: 0 20px 50px rgba(0,0,0,0.2);
}

/* AVATAR */
.avatar-large {
  width: 96px;
  height: 96px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 14px;
  border: 4px solid #e5e7eb;
}

/* NAME & EMAIL */
.glass-card h2 {
  font-size: 20px;
  font-weight: 800;
  color: #111827;
  margin-bottom: 4px;
}

.glass-card p {
  font-size: 14px;
  color: #6b7280;
  margin-bottom: 22px;
}

/* MENU LIST */
.menu-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

/* MENU ITEM */
.menu-link {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 14px 16px;
  border-radius: 14px;
  background: #f9fafb;
  text-decoration: none;
  color: #111827;
  font-size: 14px;
  font-weight: 600;
  box-shadow: 0 5px 15px rgba(0,0,0,0.08);
  transition: all 0.2s ease;
}

.menu-link:hover {
  background: #f3f4f6;
  transform: translateY(-2px);
}

/* ICON CIRCLE */
.icon-circle {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: #1f2937;
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
}

/* LOGOUT */
.menu-link.logout {
  background: #fee2e2;
  color: #991b1b;
}

.menu-link.logout .icon-circle {
  background: #991b1b;
}

/* BOTTOM NAV */
.bottom-nav {
  position: fixed;
  bottom: 12px;
  left: 50%;
  transform: translateX(-50%);
  width: 100%;
  max-width: 420px;
  height: 70px;
  background: #ffffff;
  border-radius: 20px;
  display: flex;
  justify-content: space-around;
  align-items: center;
  box-shadow: 0 -5px 25px rgba(0,0,0,0.15);
}

.nav-item {
  color: #9ca3af;
  font-size: 20px;
}

.nav-item.active {
  color: #111827;
}
</style>
</head>

<body>

<div class="app-shell">
  <div class="glass-card">
    <img 
  src="<?php echo $_SESSION['foto'] ?? 'upload/default.png'; ?>" 
  class="avatar-large"
>

    <h2><?php echo $_SESSION['nama']; ?></h2>
    <p><?php echo $_SESSION['email'] ?? '-'; ?></p>


    <div class="menu-list">
      <a href="profile_settings.php" class="menu-link">
        <i class="fas fa-user icon-circle"></i>
        <span>Profile</span>
        <i class="fas fa-chevron-right"></i>
      </a>

      <a href="privacy_policy.php" class="menu-link">
        <i class="fas fa-shield-alt icon-circle"></i>
        <span>Privacy Policy</span>
        <i class="fas fa-chevron-right"></i>
      </a>

      <a href="settings.php" class="menu-link">
        <i class="fas fa-cog icon-circle"></i>
        <span>Settings</span>
        <i class="fas fa-chevron-right"></i>
      </a>

      <a href="help.php" class="menu-link">
        <i class="fas fa-headset icon-circle"></i>
        <span>Help</span>
        <i class="fas fa-chevron-right"></i>
      </a>

      <a href="logout.php" class="menu-link logout">
        <i class="fas fa-sign-out-alt icon-circle"></i>
        <span>Logout</span>
        <i class="fas fa-chevron-right"></i>
      </a>
    </div>
  </div>
</div>

<nav class="bottom-nav">
  <a href="dashboard.php" class="nav-item"><i class="fas fa-home"></i></a>
  <a href="progress.php" class="nav-item"><i class="fas fa-chart-line"></i></a>
  <a href="workout.php" class="nav-item"><i class="fas fa-fire"></i></a>
  <a href="profile.php" class="nav-item active"><i class="fas fa-user"></i></a>
</nav>

</body>
</html>
