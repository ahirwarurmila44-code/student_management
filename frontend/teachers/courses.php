<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("teacher");
$id = $_SESSION['user_id'];
$role = $_SESSION['role'];

$stmt = $con->prepare("SELECT * FROM courses WHERE teacher_id =?");
$stmt->bind_param("i",$id);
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
    <div class="tableHeader"> Course Table</div>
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
               <td scope="col"><a href="quizzes.php?course_id=<?=$row["id"]?>"><button>Create Quiz </button></a>
            <a href="course_quiz.php?course_id=<?=$row["id"]?>"><button>Course Quizzes</button> </a>
            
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