<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlexFit - Sign In</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="app-container signin-bg fade-in">
        <div class="content top-padding">
            <img src="Logo.png" alt="FlexFit Logo" class="logo-medium">
            <div class="glass-card">
                <button class="btn btn-google" disabled>
  <i class="fab fa-google"></i> Log In with Google (Soon)
</button>

                
                <div class="separator"><span>or</span></div>
                
                <form action="proses_login.php" method="POST">
    <input type="email" name="email" placeholder="Email" required>

    <div class="password-wrapper">
        <input type="password" name="password" placeholder="Password" required>
        <i class="far fa-eye"></i>
    </div>

    <a href="forgot_password.php" class="forgot-text">Forgot password?</a>


    <button type="submit" class="btn btn-orange">
        Log In with Email
    </button>
</form>

                
                <p class="footer-text">Don't have an account? <a href="register.php">Register</a></p>
            </div>
        </div>
    </div>
</body>
<script>
const eye = document.querySelector('.fa-eye');
const password = document.querySelector('input[name="password"]');

eye.addEventListener('click', () => {
  if (password.type === 'password') {
    password.type = 'text';
    eye.classList.add('fa-eye-slash');
  } else {
    password.type = 'password';
    eye.classList.remove('fa-eye-slash');
  }
});
</script>

</html>