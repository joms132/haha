<?php
$conn = new mysqli("localhost","root","","bbq_heaven_enterprise");
if($conn->connect_error) {
    error_log("DB Error: " . $conn->connect_error);
    http_response_code(500);
    echo "Database connection failed. Check logs.";
    exit;
}
?>
