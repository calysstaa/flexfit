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
<title>Settings - FlexFit</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
:root {
  --accent: #ff7a18;
  --dark: #0f172a;
  --dark-2: #020617;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Segoe UI", sans-serif;
}

body {
  min-height: 100vh;
  background: linear-gradient(180deg, var(--dark), var(--dark-2));
  display: flex;
  justify-content: center;
}

.app-shell {
  width: 100%;
  max-width: 420px;
  padding: 24px 18px 120px;
}

/* HEADER */
.help-header {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 26px;
}

.help-header a {
  color: var(--accent);
  font-size: 18px;
  text-decoration: none;
}

.help-header h2 {
  color: #fff;
  font-size: 20px;
  font-weight: 800;
}

/* SETTINGS LIST */
.settings-list {
  background: #fff;
  border-radius: 20px;
  padding: 10px 14px;
  box-shadow: 0 18px 45px rgba(0,0,0,.35);
}

.setting-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 14px 6px;
  font-size: 14px;
  font-weight: 600;
  color: #111827;
  border-bottom: 1px solid #e5e7eb;
}

.setting-item:last-child {
  border-bottom: none;
}

/* SWITCH */
.switch {
  position: relative;
  width: 44px;
  height: 24px;
}

.switch input {
  display: none;
}

.slider {
  position: absolute;
  inset: 0;
  background: #d1d5db;
  border-radius: 999px;
  transition: .3s;
}

.slider:before {
  content: "";
  position: absolute;
  width: 18px;
  height: 18px;
  left: 3px;
  bottom: 3px;
  background: #fff;
  border-radius: 50%;
  transition: .3s;
}

.switch input:checked + .slider {
  background: var(--accent);
}

.switch input:checked + .slider:before {
  transform: translateX(20px);
}

/* BUTTON */
.action-box {
  margin-top: 40px;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.btn {
  width: 100%;
  padding: 14px;
  border: none;
  border-radius: 14px;
  font-size: 15px;
  font-weight: 700;
  cursor: pointer;
}

.btn-warning {
  background: var(--accent);
  color: #fff;
}

.btn-danger {
  background: #ef4444;
  color: #fff;
}
</style>
</head>

<body>

<div class="app-shell">

  <div class="help-header">
    <a href="profile.php"><i class="fas fa-chevron-left"></i></a>
    <h2>Settings</h2>
  </div>

  <!-- SETTINGS (BELUM KE DB, TAPI SIAP) -->
  <div class="settings-list">
    <div class="setting-item">
      <span>General Notification</span>
      <label class="switch">
        <input type="checkbox">
        <span class="slider"></span>
      </label>
    </div>

    <div class="setting-item">
      <span>Reminders</span>
      <label class="switch">
        <input type="checkbox">
        <span class="slider"></span>
      </label>
    </div>

    <div class="setting-item">
      <span>Don't Disturb Mode</span>
      <label class="switch">
        <input type="checkbox">
        <span class="slider"></span>
      </label>
    </div>
  </div>

  <!-- ACTION -->
  <div class="action-box">
    <button class="btn btn-warning">Reset Password</button>
    <button class="btn btn-danger">Delete Account</button>
  </div>

</div>

</body>
</html>
