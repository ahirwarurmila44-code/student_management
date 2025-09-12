<?php
require_once("auth_check.php");
if(!isset($_SESSION['user_id']) || !isset($_SESSION['role'])){
    header('location:index.php');
    exit();
}

?>
<!DOCTYPE html>
<html>
    <head>
        <title>Daashboard</title>
</head>
<body>
    <div>LMS Dashboard</div>
    <div class="row"><a class="btn" href="backend/auth/logout.php">Logout</a></div>
    <div><?php
        if($_SESSION['role']==="admin"){
            ?>
            <div><a href="frontend/admin/approval.php">Manage Users</a></div>
            <div><a href="frontend/admin/courses.php">Manage Courses</a></div>
            <div><a href="attemptted_quizzes.php">Mnage Report</a></div>
       <?php }else if($_SESSION['role']==="teacher"){?>
            <div><a href="frontend/teachers/courses.php">My Course</a></div>
            <div><a href="attemptted_quizzes.php">Report</a></div>
        <?php }else{ ?>
            <div><a href="frontend/students/courses.php">My Course</a></div>
            <div><a href="attemptted_quizzes.php">My Report</a></div>
      <?php } ?>
        
    </div>
</body>
</html>