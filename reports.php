<?php
require_once('auth_check.php');
//check_login($_SESSION['user_id']);


mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
  $data = [];
  $Sdate = [];
  $Subdate = [];
  $row = [];

if(isset($_POST['reportBtn']) && $_SERVER['REQUEST_METHOD'] === 'POST'){
    $Sdate = explode(" ",$_POST['started_at']);
     $Subdate = explode(" ",$_POST['submitted_at']);
     $data = $_POST;

    $stmt = $con->prepare("SELECT count(quiz_id), sum(marks) FROM questions WHERE quiz_id = ?");
    $stmt->bind_param("i",$_GET['quiz_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row  = $result->fetch_assoc();   
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>LMS</title>
    <style>
        table,tr{
            width:100%;
        }
        th,td{
            border:1px solid black;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row"><a class="btn" href="attemptted_quizzes.php">Back</a></div>
</div>
<div class="tableDiv">
        <h1>Quiz Report</h1>
        <div class="card">
            <?php  if($data) :   ?>
            <h3>Student Name : <?=htmlspecialchars($_POST['student_name']) ?? '' ?></h3>
            <h4>Quiz Name: <?=htmlspecialchars($_POST['title']) ?? '' ?></h4>
            <p>Date :<?=htmlspecialchars($Sdate[0]) ?? '' ?></p>
            <p>Start Time :<?=htmlspecialchars($Sdate[1]) ?? '' ?></p>
            <p>Submit Time :<?=htmlspecialchars($Subdate[1]) ?? '' ?></p>
            <p>Correct Answers :<?=htmlspecialchars($_POST['correct_questions']) ?? '' ?> out of <?=$row['count(quiz_id)'] ?></p>
            <p>Score :<?=htmlspecialchars($_POST['score']) ?? '' ?>  out of <?=$row['sum(marks)'] ?></p>
        <?php else: ?>
            <p>No Report</p>
            <?php endif; ?>
        </div> 
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

</script>
</body>
</html>