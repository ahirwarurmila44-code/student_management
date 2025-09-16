<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("admin");

$id = $_POST['id'];
$stmt = $con->prepare("DELETE FROM courses WHERE created_by=? AND id=?");
$stmt->bind_param("ii",$_SESSION['user_id'],$id);
if($stmt->execute()){
    echo "success";
}
?>