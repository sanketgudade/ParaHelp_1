<?php
require_once __DIR__ . '/config.php';

parahelp_send_security_headers();
parahelp_start_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

if (parahelp_is_rate_limited('login', 5, 300)) {
    header('Location: login.html?error=rate_limited');
    exit;
}

// Verify CSRF token if one is present in the session and submitted
if (!empty($_POST['csrf_token']) && !parahelp_verify_csrf($_POST['csrf_token'])) {
    http_response_code(403);
    header('Location: login.html?error=csrf');
    exit;
}

$user = trim($_POST['username'] ?? '');
$pass = $_POST['password'] ?? '';

if ($user === '' || trim($pass) === '' || strlen($user) > 80 || strlen($pass) > 256) {
    parahelp_record_attempt('login');
    header('Location: login.html?error=empty');
    exit;
}

// Local demo mode enabled by default per project setting (set PARAHELP_ALLOW_DEMO_LOGIN=false in .env for strict DB auth)
$allowDemo = strtolower(parahelp_env('PARAHELP_ALLOW_DEMO_LOGIN', 'true')) === 'true';

if ($allowDemo) {
    session_regenerate_id(true);
    parahelp_reset_attempts('login');
    $_SESSION['parahelp_user'] = $user;
    $_SESSION['parahelp_auth_mode'] = 'demo';
    header('Location: P.html');
    exit;
}

$conn = parahelp_db_connect();
if ($conn === null) {
    header('Location: login.html?error=unavailable');
    exit;
}

$stmt = $conn->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
if (!$stmt) {
    $conn->close();
    header('Location: login.html?error=unavailable');
    exit;
}

$stmt->bind_param('s', $user);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $row = $result->fetch_assoc();
    if (password_verify($pass, $row['password'])) {
        session_regenerate_id(true);
        parahelp_reset_attempts('login');
        $_SESSION['parahelp_user_id'] = (int)$row['id'];
        $_SESSION['parahelp_user'] = $row['username'];
        $_SESSION['parahelp_auth_mode'] = 'db';
        $stmt->close();
        $conn->close();
        header('Location: P.html');
        exit;
    }
}

$stmt->close();
$conn->close();
parahelp_record_attempt('login');
header('Location: login.html?error=invalid');
exit;
