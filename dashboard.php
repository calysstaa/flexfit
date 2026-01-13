<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['nama'];
$foto = !empty($_SESSION['foto'])
        ? $_SESSION['foto']
        : 'upload/default.png';

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - FlexFit</title>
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
  align-items:flex-start;
}

/* WRAPPER HP */
.app-shell{
  width:100%;
  max-width:420px;
  padding:24px 18px 120px;
}

/* CARD UTAMA (SAMA KAYAK PROFILE) */
.dashboard-card{
  background:#fff;
  border-radius:26px;
  padding:22px 20px 26px;
  box-shadow:0 20px 50px rgba(0,0,0,.35);
}

/* HEADER */
.dashboard-header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:22px;
}
.profile-text p{
  font-size:14px;
  color:#6b7280;
}
.profile-text h1{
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

/* MENU */
.menu-grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:14px;
  margin-bottom:26px;
}
.menu-item{
  background:#f9fafb;
  border-radius:18px;
  padding:16px 10px;
  text-align:center;
  box-shadow:0 10px 25px rgba(0,0,0,.15);
}
.menu-item i{
  font-size:20px;
  color:var(--accent);
  margin-bottom:8px;
}
.menu-item span{
  font-size:13px;
  font-weight:700;
  color:#111827;
}

/* SECTION */
.section-title{
  font-size:18px;
  font-weight:800;
  color:#111827;
  margin-bottom:14px;
}

/* ACTIVITY */
.activity-card{
  background:#f3f4f6;
  border-radius:16px;
  padding:14px 16px;
  color:#111827;
  margin-bottom:12px;
  font-size:14px;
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
  <div class="dashboard-card">

    <!-- HEADER -->
    <div class="dashboard-header">
      <div class="profile-text">
        <p>Welcome back 👋</p>
        <h1><?= htmlspecialchars($nama); ?></h1>
      </div>
      <a href="profile.php">
        <img src="<?= $foto ?>" class="profile-avatar">
      </a>
    </div>

    <!-- MENU -->
    <div class="menu-grid">
      <div class="menu-item">
        <i class="fas fa-dumbbell"></i>
        <span>Workout</span>
      </div>
      <div class="menu-item">
        <i class="fas fa-heartbeat"></i>
        <span>Cardio</span>
      </div>
      <div class="menu-item">
        <i class="fas fa-apple-alt"></i>
        <span>Nutrition</span>
      </div>
    </div>

    <div class="section-title">Today's Schedule</div>
    <div style="margin-bottom:20px;">
  <button onclick="requestNotif()"
          style="
            width:100%;
            padding:12px;
            border:none;
            border-radius:14px;
            background:#ff7a18;
            color:#fff;
            font-weight:700;
            margin-bottom:10px;
            cursor:pointer;
          ">
    Aktifkan Notifikasi
  </button>

  <input type="time"
         onchange="setReminder(this.value)"
         style="
           width:100%;
           padding:12px;
           border-radius:14px;
           border:1px solid #e5e7eb;
         ">
</div>


<?php if (!empty($_SESSION['schedule'])): ?>
  <?php foreach ($_SESSION['schedule'] as $i => $s): ?>
    <div class="activity-card" style="display:flex; justify-content:space-between; align-items:center;">
      
      <span>
        🔥 <?= htmlspecialchars($s['name']) ?> - <?= htmlspecialchars($s['time']) ?>
      </span>

      <a href="workout_delete.php?index=<?= $i ?>" 
         style="color:#ef4444; font-size:14px; text-decoration:none;">
         ✖
      </a>

    </div>
  <?php endforeach; ?>
<?php else: ?>
  <div class="activity-card">
    Belum ada workout hari ini 💪
  </div>
<?php endif; ?>


    <!-- ACTIVITY -->
    <div class="section-title">Recent Activity</div>

    <div class="activity-card">
      🏃 Cardio Session - 20 minutes
    </div>
    <div class="activity-card">
      💪 Strength Training - Upper Body
    </div>

  </div>
</div>

<nav class="bottom-nav">
  <a href="dashboard.php" class="active"><i class="fas fa-home"></i></a>
  <a href="progress.php"><i class="fas fa-chart-line"></i></a>
  <a href="workout.php"><i class="fas fa-fire"></i></a>
  <a href="profile.php"><i class="fas fa-user"></i></a>
</nav>
<script>
function requestNotif(){
  if ("Notification" in window) {
    Notification.requestPermission().then(permission => {
      if (permission === "granted") {
        alert("Notifikasi aktif 🔔");
      }
    });
  }
}

function setReminder(jam){
  if (Notification.permission !== "granted") {
    alert("Aktifkan notifikasi dulu!");
    return;
  }

  const now = new Date();
  const target = new Date();
  const [h, m] = jam.split(":");

  target.setHours(h, m, 0);

  if (target <= now) {
    target.setDate(target.getDate() + 1);
  }

  const delay = target - now;

  setTimeout(() => {
    new Notification("🏃 FlexFit Reminder", {
      body: "Waktunya olahraga! Jangan mager 💪"
    });
  }, delay);

  alert("Pengingat disetel jam " + jam);
}
</script>

</body>

</html>
