<?php
include_once('../../db.php');

$id = $_POST['id'];
$teacher = $_POST['assignTea'];
$student = $_POST['assignStu'];

$stmt = $con->prepare("UPDATE courses SET teacher_id=? ,student_id=? WHERE id=?");
$stmt->bind_param("iii",$teacher,$student,$id);
//$stmt->execute();
if($stmt->execute()){
    echo "Course Assigned";
}


?>