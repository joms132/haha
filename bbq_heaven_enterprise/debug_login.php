<?php
include "config/db.php";
echo "DB Connection OK<br>";
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows > 0) {
    echo "Users table exists<br>";
} else {
    echo "Users table MISSING - import setup.sql first!<br>";
}
$result = $conn->query("SELECT COUNT(*) as c FROM users");
$count = $result->fetch_assoc()['c'];
echo "Users count: $count<br>";

$email = 'admin@bbq.com';
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
echo "<h3>User for admin@bbq.com:</h3><pre>";
print_r($user);
echo "</pre>";

echo "<h3>Test:</h3>";
echo "password_verify('password', standard hash): " . (password_verify('password', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi') ? '<span style=\"color:green\">TRUE</span>' : '<span style=\"color:red\">FALSE</span>') . "<br>";

echo "<hr>";
echo "1. Import setup.sql in phpMyAdmin<br>";
echo "2. Password: <b>password</b><br>";
echo "3. If table empty, register first.";
?>

