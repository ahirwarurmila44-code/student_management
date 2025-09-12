<?php
require_once('db.php');

function check_login(){
    if(!isset($_SESSION['user'])){
        header('location:index.php');
        exit;
    }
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