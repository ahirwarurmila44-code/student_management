<?php
include_once('../../auth_check.php');
$role = $_SESSION['role'];
check_role($_SESSION['role']);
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