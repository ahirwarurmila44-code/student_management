<?php
session_start();
require_once('db.php');
if(!isset($_SESSION['user_id']) ){
    header('location:index.php');
    exit;
}

function check_role($role){
    if($_SESSION['role'] !== $role){
        echo "<script>alert('Invalid user.');
                window.location.href = 'dashboard.php';
            </script>";
        exit;
    }
}
?>

