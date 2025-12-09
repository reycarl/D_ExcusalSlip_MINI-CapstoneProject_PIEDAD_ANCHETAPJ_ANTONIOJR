<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login | Saint Joseph's College of Baggao</title>
    <link rel="stylesheet" type="text/css" href="/D_ExcusalSlip/View/login_style.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
    <div class="container">
        <div class="left-panel">
        </div>

        <div class="right-panel">
            <img src="/D_ExcusalSlip/view/sjcb_logo.png" alt="SJC Baggao Logo" class="logo">
            <div class="form-container">
                <h2>Sign In to Your Student Account</h2>
                <?php
                if (isset($_GET['error'])) {
                    echo '<p style="color:red;">' . htmlspecialchars($_GET['error']) . '</p>';
                }
                if (isset($_GET['success'])) {
                    echo '<p style="color:green;">' . htmlspecialchars($_GET['success']) . '</p>';
                }
                ?>
                
                <form action="/D_ExcusalSlip/controller/LoginController.php" method="POST">
                    <input type="text" name="username_or_email" placeholder="Username or Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <input type="hidden" name="role" value="student">
                    <div class="g-recaptcha" data-sitekey="6Lf4q0grAAAAAACa96BIq-Dl1DevJZFBWVGExgeN"></div>
                    <button type="submit">Login</button>
                </form>
                <div class="forgot-password">
                    <p>Don't have an account? <a href="/D_ExcusalSlip/register">Register now</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
