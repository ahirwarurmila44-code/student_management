<?php
require_once('auth_check.php');
//check_login($_SESSION['user_id']);
//mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$stmt = $con->prepare("SELECT a.*,u.name AS student_name ,q.id AS quiz_id,q.title AS title, a.started_at AS start_time,
 a.submitted_at AS submit_time, a.correct_questions AS correct_ques, a.score AS score FROM attempts AS a 
                            INNER JOIN users AS u ON a.student_id = u.id
                            INNER JOIN quizzes AS q ON a.quiz_id = q.id");
$stmt->execute();
$result = $stmt->get_result();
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
    <div class="row"><a class="btn" href="dashboard.php">Back</a></div>
</div>
<div class="tableDiv">
    <div class="tableHeader"> Attemptted Quizzes Table</div>
    <div class="tableBody">
        <table class="table" id="approveTable">
            <thead>
                <tr>
                <th scope="col">Title</th>
                <th scope="col">Student</th>
                <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
            ?>
                 <tr>
                <td scope="col"><?=$row["title"]?></td>
                <td scope="col"><?=$row["student_name"]?></td>
               <td scope="col">
                <form action="reports.php?quiz_id=<?=$row["quiz_id"]?>" method="post">
                    <input type="hidden" name="student_name" value="<?=$row["student_name"]?>">
                    <input type="hidden" name="title" value="<?=$row["title"]?>">
                    <input type="hidden" name="started_at" value="<?=$row["start_time"]?>">
                    <input type="hidden" name="submitted_at" value="<?=$row["submit_time"]?>">
                    <input type="hidden" name="correct_questions" value="<?=$row["correct_ques"]?>">
                    <input type="hidden" name="score" value="<?=$row["score"]?>">
                    
                    <button type="" name="reportBtn">See Report</button>
                </form>
            </td>
                </tr>
                <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

</script>
</body>
</html>