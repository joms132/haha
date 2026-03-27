<?php
function logAction($conn,$user,$action){
$conn->query("
INSERT INTO audit_logs(user_id,action)
VALUES('$user','$action')
");
}
?>