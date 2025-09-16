<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("admin");
$userId = $_GET['id'];

if($role ==='admin'){

$stmt = $con->prepare("DELETE FROM users WHERE id =?");
$stmt->bind_param("i",$userId);

if($stmt->execute()){
    $stmt = $con->prepare("DELETE FROM courses WHERE created_by =?");
    $stmt->bind_param("i",$userId);
    if($stmt->execute()){
        echo "<script>alert('User Account is deleted successfully.');
                  window.location.href = 'approval.php';
            </script>";
        exit();
    }  
}
}else{
    echo "<script>alert('Invaild User .');</script>";
}

?>