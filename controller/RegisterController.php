<?php
session_start();

require __DIR__ . '/../vendor/autoload.php';
use \Mailjet\Resources;

require_once __DIR__ . '/../model/UserModel.php';

// Define the admin invitation code (should be stored securely in real apps)
define('ADMIN_INVITATION_CODE', 'SECRET_ADMIN_CODE');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify reCAPTCHA
    $recaptchaSecret = '6Lf4q0grAAAAAN3SC-YWFAPmWYCL7x7fzTUNGdhx'; // Replace with your secret key
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

    if (empty($recaptchaResponse)) {
        header("Location: view/register.php?error=" . urlencode("Please complete the reCAPTCHA."));
        exit;
    }

    // Verify the response with Google
    $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
    $response = file_get_contents($verifyUrl . '?secret=' . urlencode($recaptchaSecret) . '&response=' . urlencode($recaptchaResponse));
    $responseData = json_decode($response);

    if (!$responseData->success) {
        header("Location: view/register.php?error=" . urlencode("reCAPTCHA verification failed. Please try again."));
        exit;
    }

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'] ?? 'student';
    $admin_invitation_code = trim($_POST['admin_invitation_code'] ?? '');

    // Basic validation
    if (empty($fullname) || empty($email) || empty($username) || empty($password) || empty($confirm_password)) {
        header("Location: view/register.php?error=Please fill in all fields.");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: view/register.php?error=Invalid email format.");
        exit;
    }

    if ($password !== $confirm_password) {
        header("Location: view/register.php?error=Passwords do not match.");
        exit;
    }

    // If role is admin, verify invitation code
    // Removed admin invitation code validation as per user feedback
    if ($role !== 'guard' && $role !== 'admin') {
        // Force role to student if not admin or guard
        $role = 'student';
    }

    $userModel = new UserModel();
    $result = $userModel->registerUserWithRole($fullname, $email, $username, $password, $role);

    if ($result['status']) {
        // Send email notification to new user
        try {
            $mj = new \Mailjet\Client('74e787e11ab375aec9e6e3a9d09df3c3', '402a6c2ef440a392daa69360afb8dced', true, ['version' => 'v3.1', 'timeout' => 10]);

            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => "carlreypiedad0225@gmail.com",
                            'Name' => "D_Excusal Slip",
                        ],
                        'To' => [
                            [
                                'Email' => $email,
                                'Name' => $fullname
                            ]
                        ],
                        'Subject' => "Welcome to Digital Excusal Slip",
                        'TextPart' => "Hello " . $fullname . ",\n\nYour account has been successfully created. You can now log in using your credentials.",
                        'HTMLPart' => "<h3>Hello " . htmlspecialchars($fullname) . ",</h3><p>Your account has been successfully created. You can now log in using your credentials.</p>"
                    ]
                ]
            ];

            $response = $mj->post(Resources::$Email, ['body' => $body]);

            if (!$response->success()) {
                // Log or handle email sending failure if needed
                error_log('Mailjet email sending failed: ' . $response->getReasonPhrase());
            }
        } catch (\GuzzleHttp\Exception\ConnectException $e) {
            error_log('Mailjet connection error: ' . $e->getMessage());
            // Optionally, handle the error gracefully, e.g., notify admin or retry later
        } catch (\Exception $e) {
            error_log('Mailjet error: ' . $e->getMessage());
        }

        // Registration successful
        if ($role === 'adviser') {
            header("Location: /D_ExcusalSlip/view/login/adviser_login.php?success=Registration successful. Please login.");
        } elseif ($role === 'guard') {
            header("Location: /D_ExcusalSlip/view/login/guard_login.php?success=Registration successful. Please login.");
        } else {
            header("Location: /D_ExcusalSlip/view/login/guard_login.php?success=Registration successful. Please login.");
        }
        exit;
    } else {
        // Registration failed
        header("Location: view/register.php?error=" . urlencode($result['message']));
        exit;
    }
} else {
    // Not a POST request
    header("Location: view/register.php");
    exit;
}
?>
