<?php
include "../config/db.php";
session_start();

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password_raw = $_POST['password'] ?? '';

if (empty($name) || empty($email) || empty($password_raw)) {
    $_SESSION['error'] = 'Fill all fields';
    header('Location: ../index.php');
    exit;
}

$password = password_hash($password_raw, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'CUSTOMER')");
$stmt->bind_param('sss', $name, $email, $password);

if ($stmt->execute()) {
    $_SESSION['success'] = 'Registered! Logging in...';
    header('Location: ../customer/menu.php');
} else {
    $_SESSION['error'] = 'Email exists or DB error';
    header('Location: ../index.php');
}
exit;
?>

