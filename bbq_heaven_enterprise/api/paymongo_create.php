<?php
include "../config/env.php";

$amount_cents = isset($_POST['amount']) ? (int)((float)$_POST['amount'] * 100) : 10000;

$payload=[
 "data"=>[
  "attributes"=>[
   "amount"=>$amount_cents,
   "payment_method_types"=>["gcash"],
   "success_url"=>BASE_URL."/api/payment_success.php?provider=PAYMONGO",
   "cancel_url"=>BASE_URL."/customer/menu.php"
  ]
 ]
];

$ch=curl_init("https://api.paymongo.com/v1/checkout_sessions");
curl_setopt_array($ch,[
 CURLOPT_RETURNTRANSFER=>true,
 CURLOPT_POST=>true,
 CURLOPT_HTTPHEADER=>[
  "Content-Type: application/json",
  "Authorization: Basic ".base64_encode(PAYMONGO_SECRET.":")
 ],
 CURLOPT_POSTFIELDS=>json_encode($payload)
]);

$res=json_decode(curl_exec($ch),true);

echo json_encode([
 "checkout_url"=>$res['data']['attributes']['checkout_url']
]);
?>

