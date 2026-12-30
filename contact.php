<?php
require_once __DIR__ . '/config.php';

parahelp_send_security_headers();
parahelp_start_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Contact.html');
    exit;
}

if (!empty($_POST['csrf_token']) && !parahelp_verify_csrf($_POST['csrf_token'])) {
    http_response_code(403);
    echo "<script>alert('Invalid request token. Please refresh and try again.'); window.location.href='Contact.html';</script>";
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Please provide a valid name, email address, and message.'); window.location.href='Contact.html';</script>";
    exit;
}

if (strlen($name) > 120 || strlen($email) > 160 || strlen($phone) > 30 || strlen($message) > 4000) {
    echo "<script>alert('Input exceeds allowed length.'); window.location.href='Contact.html';</script>";
    exit;
}

$contactDb = parahelp_env('PARAHELP_CONTACT_DB', 'contact');
$conn = parahelp_db_connect($contactDb);
if ($conn === null) {
    echo "<script>alert('Unable to submit your message right now. Please try again later.'); window.location.href='Contact.html';</script>";
    exit;
}

$stmt = $conn->prepare('INSERT INTO contact_info (name, email, phone, message) VALUES (?, ?, ?, ?)');
if (!$stmt) {
    $conn->close();
    echo "<script>alert('Unable to process your request right now.'); window.location.href='Contact.html';</script>";
    exit;
}

$stmt->bind_param('ssss', $name, $email, $phone, $message);
if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    echo "<script>alert('Your queries have reached us. We will try to contact you as soon as possible.'); window.location.href='Contact.html';</script>";
    exit;
}

$stmt->close();
$conn->close();
echo "<script>alert('Unable to save your message right now. Please try again later.'); window.location.href='Contact.html';</script>";
exit;
