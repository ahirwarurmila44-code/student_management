<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("teacher");

$id = $_GET['quiz_id'];
$stmt = $con->prepare("DELETE FROM quizzes WHERE created_by=? AND id=?");
$stmt->bind_param("ii",$_SESSION['user_id'],$id);
if($stmt->execute()){
    echo "<script>alert('Quiz Deleted Successfully.');
            </script>";
    exit();
}
?>