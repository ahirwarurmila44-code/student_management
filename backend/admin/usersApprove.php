<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("admin");

$approveVal = $_POST['approveStatus'];
$id = $_POST['id'];

$stmt = $con->prepare("UPDATE users SET status=? WHERE id=?");
$stmt->bind_param("si",$approveVal,$id);
//$stmt->execute();
if($stmt->execute()){
    echo "Status Approved";
}
?>