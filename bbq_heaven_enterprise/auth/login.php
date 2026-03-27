<?php
include "../config/db.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['error'] = "Email and password required.";
    header("Location: ../index.php");
    exit;
}

// Query user
$result = $conn->query("SELECT * FROM users WHERE email='$email' LIMIT 1");
if (!$result) {
    $_SESSION['error'] = "Database query failed.";
    header("Location: ../index.php");
    exit;
}

$user = $result->fetch_assoc();
if (!$user) {
    $_SESSION['error'] = "Invalid email.";
    header("Location: ../index.php");
    exit;
}

// Verify password
if (!password_verify($password, $user['password']) && $password !== $user['password']) {
    $_SESSION['error'] = "Wrong password.";
    header("Location: ../index.php");
    exit;
}

// Login success
$_SESSION['user'] = $user;

$role = $user['role'];
if ($role == "ADMIN") {
    header("Location: ../admin/dashboard.php");
} elseif ($role == "KITCHEN") {
    header("Location: ../kitchen/display.php");
} else {
    header("Location: ../customer/menu.php");
}
exit;
?>

