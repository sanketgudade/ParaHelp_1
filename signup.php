<?php
require_once __DIR__ . '/config.php';

parahelp_send_security_headers();
parahelp_start_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signup.html');
    exit;
}

if (parahelp_is_rate_limited('signup', 10, 600)) {
    echo "<script>alert('Too many registration attempts. Please try again later.'); window.location.href='signup.html';</script>";
    exit;
}

if (!empty($_POST['csrf_token']) && !parahelp_verify_csrf($_POST['csrf_token'])) {
    http_response_code(403);
    echo "<script>alert('Invalid request token. Please refresh and try again.'); window.location.href='signup.html';</script>";
    exit;
}

$fullname = trim($_POST['fullname'] ?? '');
$user     = trim($_POST['username'] ?? '');
$rawPass  = $_POST['password'] ?? '';

if ($fullname === '' || $user === '' || $rawPass === '') {
    parahelp_record_attempt('signup');
    echo "<script>alert('Please fill in all required fields.'); window.location.href='signup.html';</script>";
    exit;
}

if (strlen($fullname) > 120 || strlen($user) > 80 || strlen($rawPass) < 6 || strlen($rawPass) > 256) {
    parahelp_record_attempt('signup');
    echo "<script>alert('Please enter valid details (password must be at least 6 characters).'); window.location.href='signup.html';</script>";
    exit;
}

$conn = parahelp_db_connect();
if ($conn === null) {
    echo "<script>alert('Service is temporarily unavailable. Please try again later.'); window.location.href='signup.html';</script>";
    exit;
}

$passHash = password_hash($rawPass, PASSWORD_DEFAULT);

// Insert directly using the UNIQUE(username) constraint to prevent duplicate race conditions
$stmt = $conn->prepare('INSERT INTO users (fullname, username, password) VALUES (?, ?, ?)');
if (!$stmt) {
    $conn->close();
    echo "<script>alert('Unable to process registration right now.'); window.location.href='signup.html';</script>";
    exit;
}

$stmt->bind_param('sss', $fullname, $user, $passHash);
if ($stmt->execute()) {
    parahelp_reset_attempts('signup');
    $stmt->close();
    $conn->close();
    echo "<script>alert('Registration successful!'); window.location.href='login.html';</script>";
    exit;
}

// MySQL duplicate key error code = 1062
$errNo = $stmt->errno;
$stmt->close();
$conn->close();
parahelp_record_attempt('signup');

if ($errNo === 1062) {
    echo "<script>alert('Username already exists. Please choose another one.'); window.location.href='signup.html';</script>";
} else {
    echo "<script>alert('Unable to complete registration right now.'); window.location.href='signup.html';</script>";
}
exit;
