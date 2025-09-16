<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("teacher");

if(!empty($_GET['quiz_id'])){


$id = $_GET['quiz_id'];
$stmt = $con->prepare("SELECT * FROM quizzes WHERE id=?");
$stmt->bind_param("i",$id);
if($stmt->execute()){
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
}
}

   $error = [];
   $title = $description = $question_no = $total_marks = $status = '';

 if(isset($_POST['quizForm']) && $_SERVER['REQUEST_METHOD'] === "POST"){
  
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $question_no = trim($_POST['question_no']);
    $total_marks = trim($_POST['total_marks']);
    $status = trim($_POST['status'])?? '0';
    $creator =  $_SESSION['user_id'] ;
    $course_id =  $_GET['course_id'] ?? '' ;
    $quiz_id =  $_GET['quiz_id'] ?? '' ;

    if( empty($title)){
        $error['title'] = "Enter title ";
    }
    if( empty($description)){
        $error['description'] = "Enter description ";
    }
    if( empty($question_no)){
        $error['question_no'] = "Enter question no ";
    }
    if( empty($total_marks)){
        $error['total_marks'] = "Enter total marks ";
    }
    if( empty($status)){
        $error['status'] = "Select status ";
    }
    if(!empty($question_no) && !is_numeric($question_no)){
        $error['question_no'] = "Enter only number";
    }

    if(!empty($question_no) && $question_no > 10){
        $error['question_no'] = "Enter upto 10 question number";
    }
    
    if(!empty($total_marks) && !is_numeric($total_marks)){
        $error['total_marks'] = "Enter only number";
    }

    if(!empty($_GET['quiz_id'])){
        $stmt = $con->prepare("UPDATE quizzes SET title=?, description=?, question_no=?, total_marks=?,created_by=?, status=? WHERE id=?");
        $stmt->bind_param('ssiiiii', $title,$description,$question_no,$total_marks,$creator,$status,$_GET['quiz_id']);
        
        if($stmt->execute()){
            echo "<script>alert('Quiz Updated Successfully.');
                            window.location.href = 'courses.php';
                        </script>";
                    exit();
        }
    }else{
        $stmt = $con->prepare("INSERT INTO quizzes (title, description, question_no, total_marks,course_id,created_by, status) VALUES(?,?,?,?,?,?,?)");
        $stmt->bind_param('ssiiiii', $title,$description,$question_no,$total_marks,$course_id,$creator,$status);
        
        if($stmt->execute()){
            echo "<script>alert('Quiz Created Successfully.');
                            window.location.href = 'courses.php';
                        </script>";
                    exit();
        }}
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>LMS</title>
    <style>
        .inputDiv input{
            padding:10px;
            margin:3px;
        }
    </style>
</head>
<body>
<div class="container">
   
    <div class="row"><a class="btn" href="../../dashboard.php">Back</a></div>
</div>
<div class="formDiv">
    <div class="formHeader"></div>
    <div class="formBody"> <div class="row">ADD Quiz </div>
        <form class="quizForm" action="" name="quizForm" id="quizForm" method="post" enctype="multipart/form-data">
            <div class="inputDiv">
                <input type="hidden" name="id" value="<?=$row['id']??'' ?>" class="id" >
            </div>
            <div class="inputDiv">
                <label>Quiz Title</label>
                <input type="text" name="title" value="<?=$row['title']??'' ?>" class="title" id="title" placeholder="title">
                <span style="color:red"><?= $error['title']??'' ?></span>
            </div>
            <div class="inputDiv">
                <label>Quiz Description</label>
                <textarea name="description" class="description" id="description" placeholder="Enter description" ><?=$row['description']??'' ?></textarea>
               <span style="color:red"><?= $error['description']??'' ?></span>
            </div>
            <div class="inputDiv">
                <label>How many questions</label>
                <input type="text" name="question_no" value="<?=$row['question_no']??'' ?>" class="question_no" id="question_no" placeholder="How many question?">
                 <span style="color:red"><?= $error['question_no']??'' ?></span>
            </div>
            <div class="inputDiv">
                <label>Total marks of quiz</label>
                <input type="text" name="total_marks" value="<?=$row['total_marks']??'' ?>" class="total_marks" id="total_marks" placeholder="How much total marks?">
               <span style="color:red"><?= $error['total_marks']??'' ?></span>
            </div>
            <div class="inputDiv">
                <select name="status" class="status" id="status" >
                    <option value="">Select Status</option>
                    <option value="1" <?= (isset($row['status']) && $row['status']== '1') ? 'selected':'' ?>>Active</option>
                    <option value="0" <?= (isset($row['status']) && $row['status']== '0') ? 'selected':'' ?>>Inactive</option>
                </select>
                <span style="color:red"><?= $error['status']??'' ?></span>
            </div>
            <button type="submit" name="quizForm"  id="quizForm"  >Submit</button>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

</script>
</body>
</html>

<?php


?>