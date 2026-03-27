<?php
include "../config/env.php";
include "../config/db.php";

// Get token
$ch = curl_init(PAYPAL_BASE."/v1/oauth2/token");
curl_setopt_array($ch, [
  CURLOPT_RETURNTRANSFER=>true,
  CURLOPT_USERPWD=>PAYPAL_CLIENT_ID.":".PAYPAL_SECRET,
  CURLOPT_POSTFIELDS=>"grant_type=client_credentials"
]);
$res = json_decode(curl_exec($ch),true);
$token = $res['access_token'];

// Capture payment (from GET token=)
$order_id = $_GET['token'];

$ch = curl_init(PAYPAL_BASE."/v2/checkout/orders/$order_id/capture");
curl_setopt_array($ch, [
  CURLOPT_HTTPHEADER=>[
    "Content-Type: application/json",
    "Authorization: Bearer $token"
  ],
  CURLOPT_POST=>true,
  CURLOPT_RETURNTRANSFER=>true
]);
$response = json_decode(curl_exec($ch),true);

// Create order
$conn->query("INSERT INTO orders (total_amount, status) VALUES ('{$response['purchase_units'][0]['payments']['captures'][0]['amount']['value']}', 'PAID')");
$order_id_db = $conn->insert_id;

// Log payment
$conn->query("INSERT INTO payments (provider, order_id, status) VALUES ('PAYPAL', $order_id_db, 'PAID')");

// Deduct inventory
$_POST['order_id'] = $order_id_db;
include "deduct_inventory.php";

header("Location: ../customer/menu.php?success=1");
?>
