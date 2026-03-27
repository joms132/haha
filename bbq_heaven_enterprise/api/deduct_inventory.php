<?php
include "../config/db.php";

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
if($order_id == 0) {
    echo json_encode(["error" => "Invalid order"]);
    exit;
}

$items=$conn->query("
SELECT product_id,quantity
FROM order_detail
WHERE order_id='$order_id'
");

while($i=$items->fetch_assoc()){

$ings=$conn->query("
SELECT * FROM product_ingredients
WHERE product_id = " . (int)$i['product_id']
);

while($ing=$ings->fetch_assoc()){

$conn->query("
UPDATE inventory
SET stock = stock - ".($ing['quantity_used']*$i['quantity'])."
WHERE inventory_id=".$ing['inventory_id']
);
}
}
?>