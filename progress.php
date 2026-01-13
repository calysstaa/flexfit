<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['nama'];
$foto = (!empty($_SESSION['foto']) && file_exists($_SESSION['foto']))
        ? $_SESSION['foto']
        : 'upload/default.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Progress - FlexFit</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
:root{
  --accent:#ff7a18;
  --dark:#0f172a;
  --dark-2:#020617;
}
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI",sans-serif}
body{
  min-height:100vh;
  background:linear-gradient(180deg,var(--dark),var(--dark-2));
  display:flex;
  justify-content:center;
}

/* HP WRAPPER */
.app-shell{
  width:100%;
  max-width:420px;
  padding:24px 18px 120px;
}

/* CARD */
.progress-card{
  background:#fff;
  border-radius:26px;
  padding:22px 20px 26px;
  box-shadow:0 20px 50px rgba(0,0,0,.35);
}

/* HEADER */
.progress-header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:22px;
}
.progress-header h1{
  font-size:22px;
  font-weight:800;
  color:#111827;
}
.profile-avatar{
  width:46px;
  height:46px;
  border-radius:50%;
  object-fit:cover;
  border:2px solid #e5e7eb;
}

/* SECTION */
.section-title{
  font-size:17px;
  font-weight:800;
  color:#111827;
  margin-bottom:14px;
}

/* STAT GRID */
.stat-grid{
  display:grid;
  grid-template-columns:repeat(2,1fr);
  gap:14px;
  margin-bottom:26px;
}
.stat-box{
  background:#f9fafb;
  border-radius:18px;
  padding:16px;
  text-align:center;
  box-shadow:0 10px 25px rgba(0,0,0,.15);
}
.stat-box h3{
  font-size:22px;
  font-weight:800;
  color:var(--accent);
}
.stat-box p{
  font-size:13px;
  font-weight:600;
  color:#6b7280;
}

/* PROGRESS BAR */
.progress-item{
  margin-bottom:16px;
}
.progress-item span{
  font-size:13px;
  font-weight:600;
  color:#111827;
}
.progress-bar{
  height:10px;
  background:#e5e7eb;
  border-radius:10px;
  margin-top:6px;
  overflow:hidden;
}
.progress-fill{
  height:100%;
  background:linear-gradient(90deg,var(--accent),#ff9f43);
  border-radius:10px;
}

/* ACTIVITY */
.activity-card{
  background:#f3f4f6;
  border-radius:16px;
  padding:14px 16px;
  font-size:14px;
  margin-bottom:12px;
  color:#111827;
}

/* BOTTOM NAV */
.bottom-nav{
  position:fixed;
  bottom:12px;
  left:50%;
  transform:translateX(-50%);
  width:100%;
  max-width:420px;
  height:68px;
  background:#fff;
  border-radius:22px;
  display:flex;
  justify-content:space-around;
  align-items:center;
  box-shadow:0 -8px 30px rgba(0,0,0,.25);
}
.bottom-nav a{
  font-size:20px;
  color:#9ca3af;
}
.bottom-nav a.active{color:#111827}
</style>
</head>

<body>

<div class="app-shell">
  <div class="progress-card">

    <!-- HEADER -->
    <div class="progress-header">
      <h1>Progress</h1>
      <a href="profile.php">
        <img src="<?= $foto ?>" class="profile-avatar">
      </a>
    </div>

    <!-- STATS -->
    <div class="section-title">Your Stats</div>
    <div class="stat-grid">
      <div class="stat-box">
        <h3>12</h3>
        <p>Workouts</p>
      </div>
      <div class="stat-box">
        <h3>5.4h</h3>
        <p>Total Time</p>
      </div>
      <div class="stat-box">
        <h3>820</h3>
        <p>Calories</p>
      </div>
      <div class="stat-box">
        <h3>7</h3>
        <p>Days Active</p>
      </div>
    </div>

    <!-- GOAL PROGRESS -->
    <div class="section-title">Weekly Goal</div>

    <div class="progress-item">
      <span>Workout Completion (70%)</span>
      <div class="progress-bar">
        <div class="progress-fill" style="width:70%"></div>
      </div>
    </div>

    <div class="progress-item">
      <span>Calories Burned (55%)</span>
      <div class="progress-bar">
        <div class="progress-fill" style="width:55%"></div>
      </div>
    </div>

    <!-- RECENT -->
    <div class="section-title" style="margin-top:22px;">Recent Activity</div>

    <div class="activity-card">🏃 Cardio - 20 minutes</div>
    <div class="activity-card">💪 Strength - Upper Body</div>

  </div>
</div>

<nav class="bottom-nav">
  <a href="dashboard.php"><i class="fas fa-home"></i></a>
  <a href="progress.php" class="active"><i class="fas fa-chart-line"></i></a>
  <a href="workout.php"><i class="fas fa-fire"></i></a>
  <a href="profile.php"><i class="fas fa-user"></i></a>
</nav>

</body>
</html>
