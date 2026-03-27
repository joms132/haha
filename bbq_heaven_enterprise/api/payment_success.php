<?php
include "../config/db.php";
include "../config/audit.php";

// Simple success - assume order created via POST from frontend if needed
$conn->query("INSERT INTO payments (provider, status) VALUES('".($_GET['provider'] ?? 'UNKNOWN')."','PAID')");

$order_id = $conn->insert_id; // Dummy

// Deduct (if order_id from GET/POST)
if(isset($_POST['order_id'])) {
  $_POST['order_id'] = $_POST['order_id'];
} else {
  $_POST['order_id'] = $order_id;
}
include "deduct_inventory.php";

echo "<h1>✅ Payment Success!</h1>
<p>Check kitchen display or admin dashboard.</p>
<a href='../customer/menu.php' class='btn btn-success'>Back to Menu</a>";
?>

