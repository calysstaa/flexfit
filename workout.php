<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$foto = (!empty($_SESSION['foto']) && file_exists($_SESSION['foto']))
        ? $_SESSION['foto']
        : 'upload/default.png';

$workouts = [
  ["name"=>"Morning Jog","time"=>"20 min","icon"=>"🏃","type"=>"Cardio"],
  ["name"=>"HIIT Cardio","time"=>"15 min","icon"=>"🔥","type"=>"Cardio"],
  ["name"=>"Cycling","time"=>"30 min","icon"=>"🚴","type"=>"Cardio"],

  ["name"=>"Upper Body","time"=>"30 min","icon"=>"💪","type"=>"Strength"],
  ["name"=>"Lower Body","time"=>"25 min","icon"=>"🦵","type"=>"Strength"],
  ["name"=>"Full Body","time"=>"40 min","icon"=>"🏋️","type"=>"Strength"],

  ["name"=>"Abs Workout","time"=>"15 min","icon"=>"🧱","type"=>"Core"],
  ["name"=>"Plank Challenge","time"=>"10 min","icon"=>"⏱️","type"=>"Core"],

  ["name"=>"Yoga Stretch","time"=>"20 min","icon"=>"🧘","type"=>"Flexibility"],
  ["name"=>"Cool Down","time"=>"10 min","icon"=>"❄️","type"=>"Flexibility"],

  ["name"=>"Fat Burn","time"=>"25 min","icon"=>"🔥","type"=>"Special"],
  ["name"=>"Beginner Workout","time"=>"15 min","icon"=>"🌱","type"=>"Special"],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Workout - FlexFit</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
:root{--accent:#ff7a18;--dark:#0f172a}
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI",sans-serif}

body{
  min-height:100vh;
  background:linear-gradient(180deg,var(--dark),#020617);
  display:flex;
  justify-content:center;
}

/* WRAPPER HP */
.app-shell{
  width:100%;
  max-width:420px;
  padding:24px 18px 120px;
}

/* CARD */
.workout-card{
  background:#fff;
  border-radius:26px;
  padding:22px 20px 26px;
  box-shadow:0 20px 50px rgba(0,0,0,.35);
}

/* HEADER */
.header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:14px;
}
.header h1{
  font-size:22px;
  font-weight:800;
  color:#111827;
}
.back-btn{
  font-size:18px;
  color:#111827;
}
.profile-avatar{
  width:44px;
  height:44px;
  border-radius:50%;
  object-fit:cover;
}

/* SEARCH */
.search-box{margin:14px 0}
.search-box input{
  width:100%;
  padding:12px 14px;
  border-radius:14px;
  border:1px solid #e5e7eb;
  font-size:14px;
}

/* FILTER */
.filter-row{
  display:flex;
  gap:8px;
  overflow-x:auto;
  margin-bottom:18px;
}
.filter-btn{
  padding:6px 14px;
  border-radius:999px;
  border:1px solid #e5e7eb;
  font-size:12px;
  background:#fff;
  cursor:pointer;
  white-space:nowrap;
}
.filter-btn.active{
  background:var(--accent);
  color:#fff;
  border-color:var(--accent);
}

/* WORKOUT ITEM */
.workout-item{
  display:flex;
  justify-content:space-between;
  align-items:center;
  background:#f9fafb;
  border-radius:18px;
  padding:14px 16px;
  margin-bottom:12px;
}
.workout-left{
  display:flex;
  gap:12px;
  align-items:center;
}
.workout-icon{font-size:22px}
.workout-left h4{
  font-size:15px;
  font-weight:700;
}
.workout-left p{
  font-size:12px;
  color:#6b7280;
}
.add-btn{
  background:var(--accent);
  color:#fff;
  border:none;
  padding:8px 14px;
  border-radius:14px;
  font-size:12px;
  font-weight:700;
  cursor:pointer;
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
  <div class="workout-card">

    <!-- HEADER -->
    <div class="header">
      <a href="dashboard.php" class="back-btn">
        <i class="fas fa-chevron-left"></i>
      </a>
      <h1>Workout</h1>
      <a href="profile.php">
        <img src="<?= $foto ?>" class="profile-avatar">
      </a>
    </div>

    <!-- SEARCH -->
    <div class="search-box">
      <input type="text" id="searchInput" placeholder="Search workout...">
    </div>

    <!-- FILTER -->
    <div class="filter-row">
      <button class="filter-btn active" onclick="filterWorkout('All', this)">All</button>
      <button class="filter-btn" onclick="filterWorkout('Cardio', this)">Cardio</button>
      <button class="filter-btn" onclick="filterWorkout('Strength', this)">Strength</button>
      <button class="filter-btn" onclick="filterWorkout('Core', this)">Core</button>
      <button class="filter-btn" onclick="filterWorkout('Flexibility', this)">Flexibility</button>
      <button class="filter-btn" onclick="filterWorkout('Special', this)">Special</button>
    </div>

    <?php foreach($workouts as $w): ?>
    <form method="POST" action="workout_add.php" class="workout-form"
          data-name="<?= strtolower($w['name']) ?>"
          data-type="<?= $w['type'] ?>">
      <input type="hidden" name="name" value="<?= $w['name'] ?>">
      <input type="hidden" name="time" value="<?= $w['time'] ?>">

      <div class="workout-item">
        <div class="workout-left">
          <div class="workout-icon"><?= $w['icon'] ?></div>
          <div>
            <h4><?= $w['name'] ?></h4>
            <p><?= $w['time'] ?> • <?= $w['type'] ?></p>
          </div>
        </div>
        <button class="add-btn">Add</button>
      </div>
    </form>
    <?php endforeach; ?>

  </div>
</div>

<!-- BOTTOM NAV -->
<nav class="bottom-nav">
  <a href="dashboard.php"><i class="fas fa-home"></i></a>
  <a href="progress.php"><i class="fas fa-chart-line"></i></a>
  <a href="workout.php" class="active"><i class="fas fa-fire"></i></a>
  <a href="profile.php"><i class="fas fa-user"></i></a>
</nav>

<script>
const searchInput = document.getElementById('searchInput');
const workouts = document.querySelectorAll('.workout-form');

searchInput.addEventListener('keyup', () => {
  const keyword = searchInput.value.toLowerCase();
  workouts.forEach(w => {
    w.style.display = w.dataset.name.includes(keyword) ? 'block' : 'none';
  });
});

function filterWorkout(type, btn){
  document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');

  workouts.forEach(w=>{
    w.style.display = (type === 'All' || w.dataset.type === type) ? 'block' : 'none';
  });
}
</script>

</body>
</html>
