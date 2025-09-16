<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("teacher");
$id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$course_id = $_GET['course_id'];

$stmt = $con->prepare("SELECT * FROM quizzes WHERE course_id =?");
$stmt->bind_param("i",$course_id);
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
                    <a href="quiz_question.php?quiz_id=<?=$row["id"]?>"><button>Create Quiz Question</button></a>
                    <a href="quizzes.php?quiz_id=<?=$row["id"]?>"><button>Edit Quiz</button></a>
                    <a href="delete_quiz.php?quiz_id=<?=$row["id"]?>"><button>Delete</button></a>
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