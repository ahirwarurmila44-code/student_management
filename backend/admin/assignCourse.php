<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("admin");

$id = $_POST['id'];
$teacher = $_POST['assignTea'];
$student = implode(',',$_POST['assignStu']);
$stmt = $con->prepare("UPDATE courses SET teacher_id=? ,student_id=? WHERE id=?");

$stmt->bind_param("isi",$teacher,$student,$id);
// if(!$stmt->bind_param("isi",$teacher,$student,$id)){
//     die("Error".$con->error);
// }
//echo $stmt->error;
if($stmt->execute()){
    echo "Course Assigned";
}


?>