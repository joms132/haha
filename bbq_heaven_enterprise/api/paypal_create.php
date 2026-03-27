<?php
include "../config/env.php";

$amount = isset($_POST['amount']) ? $_POST['amount'] : '100.00';

/* GET ACCESS TOKEN */
$ch=curl_init(PAYPAL_BASE."/v1/oauth2/token");
curl_setopt_array($ch,[
 CURLOPT_RETURNTRANSFER=>true,
 CURLOPT_USERPWD=>PAYPAL_CLIENT_ID.":".PAYPAL_SECRET,
 CURLOPT_POSTFIELDS=>"grant_type=client_credentials"
]);
$res=json_decode(curl_exec($ch),true);
$token=$res['access_token'];

/* CREATE PAYMENT ORDER */
$data=[
 "intent"=>"CAPTURE",
 "purchase_units"=>[
   ["amount"=>["currency_code"=>"PHP","value"=>$amount]]
 ],
 "application_context"=>[
   "return_url"=>BASE_URL."/api/paypal_capture.php",
   "cancel_url"=>BASE_URL."/customer/menu.php"
 ]
];

$ch=curl_init(PAYPAL_BASE."/v2/checkout/orders");
curl_setopt_array($ch,[
 CURLOPT_HTTPHEADER=>[
  "Content-Type: application/json",
  "Authorization: Bearer $token"
 ],
 CURLOPT_POSTFIELDS=>json_encode($data),
 CURLOPT_RETURNTRANSFER=>true
]);
$response=json_decode(curl_exec($ch),true);

foreach($response['links'] as $l){
 if($l['rel']=="approve"){
  echo json_encode(["approval_url"=>$l['href']]);
  exit;
 }
}
echo json_encode(["error"=>"No approval link"]);
?>

