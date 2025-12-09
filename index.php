<?php
// Front controller with basic routing

$request = $_SERVER['REQUEST_URI'] ?? '/';

// Define base path for subdirectory
$basePath = '/D_ExcusalSlip';

// Remove base path from request URI if present
if (strpos($request, $basePath) === 0) {
    $request = substr($request, strlen($basePath));
}

// Remove query string for routing
if (strpos($request, '?') !== false) {
    $request = substr($request, 0, strpos($request, '?'));
}

// Normalize trailing slash
$request = rtrim($request, '/');

switch ($request) {
    case '':
    case '/':
    case '/excusal_slip_form':
        require __DIR__ . '/view/excusal_slip_form.php';
        break;
    case '/register':
        require __DIR__ . '/view/register.php';
        break;
    case '/login':
        require __DIR__ . '/view/login/guard_login.php';
        break;
    case '/adviser_login':
        require __DIR__ . '/view/login/adviser_login.php';
        break;
    case '/guard_dashboard':
        require __DIR__ . '/view/guard_dashboard.php';
        break;
    case '/admin_excusal_slips':
        require __DIR__ . '/view/admin_excusal_slips.php';
        break;
    case '/status':
        require __DIR__ . '/view/status.php';
        break;
    default:
        // 404 Not Found
        http_response_code(404);
        echo "<h1>404 Not Found</h1>";
        echo "<p>The requested URL " . htmlspecialchars($request) . " was not found on this server.</p>";
        break;
}
?>
