<?php
include_once('../../db.php');
$role = $_POST['role'];
$id = $_POST['id'];

$stmt = $con->prepare("UPDATE users SET roles=? WHERE id=?");
$stmt->bind_param("si",$role,$id);
//$stmt->execute();
if($stmt->execute()){
    echo "Role Assigned";
}


?>