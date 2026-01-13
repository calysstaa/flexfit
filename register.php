<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlexFit - Sign Up</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="app-container signup-bg fade-in">
        <div class="content top-padding">
            <img src="Logo.png" alt="FlexFit Logo" class="logo-medium">

            <div class="glass-card">
                <form action="proses_register.php" method="POST">
                    <input type="text" name="nama" placeholder="Full Name" required>
                    <input type="email" name="email" placeholder="Email" required>

                    <div class="password-wrapper">
                        <input type="password" name="password" placeholder="Password" required>
                        <i class="far fa-eye"></i>
                    </div>

                    <div class="password-wrapper">
                        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                        <i class="far fa-eye"></i>
                    </div>

                    <div class="separator"><span>or</span></div>

                    <button type="button" class="btn btn-google">
                        <i class="fab fa-google"></i> Sign Up with Google
                    </button>

                    <p class="terms-text">
                        By continuing, you agree to <br> Terms of Use and Privacy Policy.
                    </p>

                    <button type="submit" class="btn btn-orange">Sign Up</button>
                </form>

                <p class="footer-text">
                    Already have an account? <a href="login.php">Login</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
