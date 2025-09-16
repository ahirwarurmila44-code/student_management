<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("student");
$course_id = $_GET['id'];

$stmt = $con->prepare("SELECT * FROM quizzes WHERE course_id =?");
$stmt->bind_param("i",$course_id);
$stmt->execute();
$result = $stmt->get_result();

/////////// quiz start 

if(isset($_POST['start_Quiz'])){
    ?>

    <script>alert("start Quiz") </script> ?>
   <?php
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
    <div class="tableHeader"> Course Quiz Table</div>
    <div class="tableBody">
        <table class="table" id="approveTable">
            <thead>
                <tr>
                <th scope="col">Title</th>
                <th scope="col">Description</th>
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
                <td scope="col"><?=$row["description"]?></td>
               <td scope="col">
                <!-- <a href="attempt_quiz.php?id=<?=$row["id"]?>"> Attempt Quiz</a> -->
                <form action="attempt_quiz.php?id=<?=$row["id"]?>" method="post">
                    <input type="hidden" name="quiz_id" value="<?=$row["id"]?>"><button type="" name="start_quiz">Start Quiz</button>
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