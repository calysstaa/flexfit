<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Help & FAQ - FlexFit</title>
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
  font-family: 'Segoe UI', sans-serif;
}

body {
  min-height: 100vh;
  background: linear-gradient(180deg, var(--dark), var(--dark-2));
  display: flex;
  justify-content: center;
}

/* APP SHELL (HP MODE) */
.app-shell {
  width: 100%;
  max-width: 420px;
  padding: 24px 18px 120px;
}

/* HEADER */
.help-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 18px;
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

/* BADGE */
.faq-badge {
  display: inline-block;
  background: #fff;
  color: #111827;
  font-size: 12px;
  font-weight: 700;
  padding: 6px 14px;
  border-radius: 999px;
  margin-bottom: 18px;
}

/* FAQ */
.faq-container {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.faq-item {
  background: rgba(255,255,255,.12);
  border-radius: 16px;
  padding: 14px 16px;
  color: #fff;
  box-shadow: 0 8px 25px rgba(0,0,0,.25);
}

.faq-item summary {
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
  list-style: none;
}

.faq-item summary::-webkit-details-marker {
  display: none;
}

.faq-content {
  font-size: 13px;
  margin-top: 10px;
  color: rgba(255,255,255,.85);
  line-height: 1.5;
}

/* CONTACT */
.contact-card {
  margin-top: 28px;
  background: #fff;
  border-radius: 20px;
  padding: 20px;
  box-shadow: 0 15px 40px rgba(0,0,0,.35);
}

.contact-card h4 {
  font-size: 16px;
  font-weight: 800;
  color: #111827;
  margin-bottom: 14px;
  text-align: center;
}

.contact-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
}

.contact-item {
  background: #f3f4f6;
  border-radius: 14px;
  padding: 12px;
  text-align: center;
  font-size: 13px;
  font-weight: 600;
  color: #111827;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

/* BOTTOM NAV */
.bottom-nav {
  position: fixed;
  bottom: 12px;
  left: 50%;
  transform: translateX(-50%);
  width: 100%;
  max-width: 420px;
  height: 68px;
  background: #fff;
  border-radius: 22px;
  display: flex;
  justify-content: space-around;
  align-items: center;
  box-shadow: 0 -8px 30px rgba(0,0,0,.25);
}

.bottom-nav .nav-item {
  font-size: 20px;
  color: #9ca3af;
}

.bottom-nav .nav-item.active {
  color: #111827;
}
</style>
</head>

<body>

<div class="app-shell">

  <div class="help-header">
    <a href="profile.php"><i class="fas fa-chevron-left"></i></a>
    <h2>Help</h2>
  </div>

  <center><span class="faq-badge">FAQ</span></center>

  <div class="faq-container">

    <details class="faq-item" open>
      <summary>Why do I need to use this app?</summary>
      <div class="faq-content">
        FlexFit helps you achieve your fitness goals, track progress,
        and stay consistent with healthy habits.
      </div>
    </details>

    <details class="faq-item">
      <summary>How can I track my progress?</summary>
      <div class="faq-content">
        You can track your progress from the dashboard statistics section.
      </div>
    </details>

    <details class="faq-item">
      <summary>How can I contact support?</summary>
      <div class="faq-content">
        Use the contact options below to reach our support team.
      </div>
    </details>

  </div>

  <div class="contact-card">
    <h4>Contact Us</h4>
    <div class="contact-grid">
      <div class="contact-item"><i class="fas fa-globe"></i> Website</div>
      <div class="contact-item"><i class="fab fa-whatsapp"></i> Whatsapp</div>
      <div class="contact-item"><i class="fab fa-instagram"></i> Instagram</div>
      <div class="contact-item"><i class="fab fa-facebook"></i> Facebook</div>
    </div>
  </div>

</div>

<nav class="bottom-nav">
  <a href="dashboard.php" class="nav-item"><i class="fas fa-home"></i></a>
  <a href="#" class="nav-item"><i class="fas fa-chart-line"></i></a>
  <a href="#" class="nav-item"><i class="fas fa-fire"></i></a>
  <a href="profile.php" class="nav-item active"><i class="fas fa-user"></i></a>
</nav>

</body>
</html>
