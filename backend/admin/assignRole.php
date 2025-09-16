<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("admin");

$role = $_POST['role'];
$id = $_POST['id'];

$stmt = $con->prepare("UPDATE users SET roles=? WHERE id=?");
$stmt->bind_param("si",$role,$id);
//$stmt->execute();
if($stmt->execute()){
    echo "Role Assigned";
}


?>