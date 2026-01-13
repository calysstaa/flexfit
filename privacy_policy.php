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
<title>Privacy Policy - FlexFit</title>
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

/* APP SHELL */
.app-shell {
  width: 100%;
  max-width: 420px;
  padding: 24px 18px 120px;
}

/* HEADER */
.page-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 22px;
}

.page-header a {
  color: var(--accent);
  font-size: 18px;
  text-decoration: none;
}

.page-header h2 {
  color: #fff;
  font-size: 20px;
  font-weight: 800;
}

/* CONTENT CARD */
.policy-card {
  background: #ffffff;
  border-radius: 22px;
  padding: 20px 18px;
  box-shadow: 0 18px 45px rgba(0,0,0,.35);
}

/* SECTION */
.policy-section {
  margin-bottom: 18px;
}

.policy-section h4 {
  font-size: 15px;
  font-weight: 800;
  color: #111827;
  margin-bottom: 6px;
}

.policy-section p {
  font-size: 13px;
  color: #374151;
  line-height: 1.6;
}
</style>
</head>

<body>

<div class="app-shell">

  <div class="page-header">
    <a href="profile.php"><i class="fas fa-chevron-left"></i></a>
    <h2>Privacy Policy</h2>
  </div>

  <div class="policy-card">

    <div class="policy-section">
      <h4>Introduction</h4>
      <p>
        FlexFit respects your privacy and is committed to protecting your
        personal data. This policy explains how we collect, use, and safeguard
        your information.
      </p>
    </div>

    <div class="policy-section">
      <h4>Information We Collect</h4>
      <p>
        We may collect personal information such as name, email address,
        profile photo, and fitness activity data to improve your experience
        using the FlexFit app.
      </p>
    </div>

    <div class="policy-section">
      <h4>How We Use Your Information</h4>
      <p>
        Your information is used to personalize workouts, track progress,
        provide notifications, and enhance application features.
      </p>
    </div>

    <div class="policy-section">
      <h4>Data Security</h4>
      <p>
        We implement appropriate security measures to protect your personal
        information from unauthorized access or disclosure.
      </p>
    </div>

    <div class="policy-section">
      <h4>Changes to This Policy</h4>
      <p>
        FlexFit may update this Privacy Policy from time to time. Any changes
        will be reflected on this page.
      </p>
    </div>

  </div>

</div>

</body>
</html>
