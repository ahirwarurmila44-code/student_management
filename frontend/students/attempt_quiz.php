<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("student");

$quiz_id = $_GET['id'];
$userId = $_SESSION['user_id'];

/////// start Quiz 
if(isset($_POST['start_quiz'])){
    if(!empty($quiz_id) ){
    $started_at = date('Y-m-d H:i:s');
    $stmt = $con->prepare("INSERT INTO attempts (student_id, quiz_id , started_at) VALUES(?,?,?)");
    $stmt->bind_param('iis',$userId, $quiz_id, $started_at);
    
    if($stmt->execute()){?>
       <script> alert('Quiz started ');</script>
     <?php   }else{
        echo "Query Error".$stmt->error;
     }
    }
}

///////fetch questions
$stmt = $con->prepare("SELECT * FROM questions WHERE quiz_id =?");
$stmt->bind_param("i",$quiz_id);
$stmt->execute();
$result = $stmt->get_result();

/////////submitted quiz query 
if(isset($_POST['submit_quiz'])){
    $submitted_at = date('Y-m-d H:i:s');
    $stmt = $con->prepare("UPDATE attempts SET submitted_at=? WHERE quiz_id=? and student_id=?");
    $stmt->bind_param('sii', $submitted_at,$quiz_id,$userId);
    if($stmt->execute()){?>
       <script> alert('Sumitted Quiz');</script>
     <?php   }else{
        echo "Query Error".$stmt->error;
     }
     if(!empty($_POST['answer'])){
        $correctCout = 0;
         $i = 0;
         $correct_ques = [];
        foreach($_POST['answer'] as $ques_id => $user_answer){
            $stmt = $con->prepare("SELECT answer, marks FROM questions WHERE id=?");
            $stmt->bind_param("i",$ques_id);
            $stmt->execute();
            $res = $stmt->get_result();
           
            if($res->num_rows > 0){
                $rows = $res->fetch_assoc();
                $correct_answer = $rows['answer'];

                if($user_answer === $correct_answer ){
                    $i++;
                echo "<span>Q{$i}:correct answer</span><br/>";
                    $correct_ques = $i;
                    $correctCout++;  
                }      
            }
        }
        $score = $correctCout*$rows['marks'];
        echo "Correct Answers : ".$correctCout."<br/>";
        echo "Total Marks : ".$score;

        $stmt = $con->prepare("UPDATE attempts SET correct_questions=?, score=? WHERE quiz_id=? and student_id=?");
        $stmt->bind_param('iiii', $correctCout, $score, $quiz_id, $userId);
         $stmt->execute();
     }
   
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
    <div class="row"><a class="btn" href="../../dashboard.php">Back</a></div>
</div>
<div class="tableDiv">
    <div class="tableHeader"> Quiz Questions </div>
    <div class="tableBody">
        <table class="table" id="approveTable">
            <thead>
                <tr>
                <th scope="col">Question</th>
                <th scope="col">Option A</th>
                <th scope="col">Option B</th>
                <th scope="col">Option C</th>
                <th scope="col">Option D</th>
                <th scope="col"> Answer</th>
                </tr>
            </thead>
            <tbody>
                <form method="post">
            <?php 
                $i = 0;
                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        $i++;
            ?>
                 <tr>
                <td scope="col"><?= $i.": ".$row["ques"]?></td>
                <td scope="col"><?=$row["option_a"]?></td>
                <td scope="col"><?=$row["option_b"]?></td>
                <td scope="col"><?=$row["option_c"]?></td>
                <td scope="col"><?=$row["option_d"]?></td>
                <td scope="col">
                    <select name="answer[<?=$row["id"]?>]" class="answer" id="answer" >
                    <option value="">Choose Option</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
                </td>
               <!-- <td scope="col"><a href="attempt_quiz.php?id=<?=$row["id"]?>"><button type="submit" name="start_Quiz"> Attempt Quiz</button></a></form></td> -->
                </tr>
                <?php

                    }
                   
                }
                ?>
                <button type="submit" name="submit_quiz">Submit Quiz</button>
                </form>
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

</script>
</body>
</html>