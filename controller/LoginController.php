<?php
session_start();

require_once __DIR__ . '/../model/UserModel.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify reCAPTCHA
    $recaptchaSecret = '6Lf4q0grAAAAAN3SC-YWFAPmWYCL7x7fzTUNGdhx'; // Replace with your secret key
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

    $role = $_POST['role'] ?? 'student'; // default to student if not set

    if (empty($recaptchaResponse)) {
        if ($role === 'admin') {
            header("Location: ../view/login/admin_login.php?error=" . urlencode("Please complete the reCAPTCHA."));
        } elseif ($role === 'guard') {
            header("Location: ../view/login/guard_login.php?error=" . urlencode("Please complete the reCAPTCHA."));
        } else {
            header("Location: ../view/login/student_login.php?error=" . urlencode("Please complete the reCAPTCHA."));
        }
        exit;
    }

    // Verify the response with Google
    $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
    $response = file_get_contents($verifyUrl . '?secret=' . urlencode($recaptchaSecret) . '&response=' . urlencode($recaptchaResponse));
    $responseData = json_decode($response);

    if (!$responseData->success) {
        if ($role === 'admin') {
            header("Location: ../view/login/admin_login.php?error=" . urlencode("reCAPTCHA verification failed. Please try again."));
        } elseif ($role === 'guard') {
            header("Location: ../view/login/guard_login.php?error=" . urlencode("reCAPTCHA verification failed. Please try again."));
        } else {
            header("Location: ../view/login/student_login.php?error=" . urlencode("reCAPTCHA verification failed. Please try again."));
        }
        exit;
    }

    $usernameOrEmail = trim($_POST['username_or_email']);
    $password = $_POST['password'];

    if (empty($usernameOrEmail) || empty($password)) {
        if ($role === 'admin') {
            header("Location: ../view/login/admin_login.php?error=Please fill in all fields.");
        } elseif ($role === 'guard') {
            header("Location: ../view/login/guard_login.php?error=Please fill in all fields.");
        } else {
            header("Location: ../view/login/student_login.php?error=Please fill in all fields.");
        }
        exit;
    }

    $userModel = new UserModel();
    // Allow guard role in addition to admin and student
    if ($role !== 'admin' && $role !== 'guard') {
        $role = 'student';
    }
    $user = $userModel->getUserByUsernameOrEmailAndRole($usernameOrEmail, $role);

    if ($user && password_verify($password, $user['password'])) {
        // Successful login
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['role'] = $role;

        // Redirect based on role
        if ($role === 'admin') {
            header("Location: ../view/admin_excusal_slips.php");
        } elseif ($role === 'guard') {
            header("Location: ../view/guard_dashboard.php");
        } else {
            header("Location: ../view/excusal_slip_form.php");
        }
        exit;
    } else {
        // Invalid credentials or role mismatch
        if ($role === 'admin') {
            header("Location: ../view/login/admin_login.php?error=Invalid username/email, password, or role.");
        } elseif ($role === 'guard') {
            header("Location: ../view/login/guard_login.php?error=Invalid username/email, password, or role.");
        } else {
            header("Location: ../view/login/student_login.php?error=Invalid username/email, password, or role.");
        }
        exit;
    }
} else {
    // Not POST request
    if (isset($_GET['role']) && $_GET['role'] === 'admin') {
        header("Location: ../view/login/admin_login.php");
    } elseif (isset($_GET['role']) && $_GET['role'] === 'guard') {
        header("Location: ../view/login/guard_login.php");
    } else {
        header("Location: ../view/login/student_login.php");
    }
    exit;
}
?>
