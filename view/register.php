<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Saint Joseph's College of Baggao</title>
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
                <h2>Create Your Account</h2>
                <?php
                if (isset($_GET['error'])) {
                    echo '<p style="color:red;">' . htmlspecialchars($_GET['error']) . '</p>';
                }
                if (isset($_GET['success'])) {
                    echo '<p style="color:green;">' . htmlspecialchars($_GET['success']) . '</p>';
                }
                ?>
<form action="/D_ExcusalSlip/controller/Registercontroller.php" method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    <div>
        <label><input type="radio" name="role" value="adviser" checked> Register as Adviser</label>
        <label><input type="radio" name="role" value="guard"> Register as Guard</label>
    </div>
    <div id="invitationCodeDiv" style="display:none;">
        <input type="text" name="admin_invitation_code" placeholder="Admin Invitation Code">
    </div>
    <div class="g-recaptcha" data-sitekey="6Lf4q0grAAAAAACa96BIq-Dl1DevJZFBWVGExgeN"></div>
    <button type="submit">Register</button>
</form>

<script>
document.querySelectorAll('input[name="role"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const invitationDiv = document.getElementById('invitationCodeDiv');
        if (this.value === 'admin') {
            invitationDiv.style.display = 'block';
        } else {
            invitationDiv.style.display = 'none';
        }
    });
});
</script>
                <div class="forgot-password">
                    <p>Already have an account? <a href="/D_ExcusalSlip/adviser_login">Sign in</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
