<?php 
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("teacher");

   $error = [];
   $question = $option_a = $option_b = $option_c =$option_d = $answer = $marks = $status = '';
     $quiz_id =  $_GET['quiz_id'] ;
 if($_SERVER['REQUEST_METHOD'] === "POST"){
  
    $question = trim($_POST['question']);
    $option_a = trim($_POST['option_a']);
    $option_b = trim($_POST['option_b']);
    $option_c = trim($_POST['option_c']);
    $option_d = trim($_POST['option_d']);
    $answer = trim($_POST['answer']);
    $marks = trim($_POST['marks']);
    $status = trim($_POST['status'])?? '0';
    $quiz_id =  $quiz_id ;

    if(empty($question)){
        $error['question'] = "Enter question ";
        $error['status'] = "Select status ";
    }

     if(empty($option_a)){
        $error['option_a'] = "Enter option_a ";
    }
    if(empty($option_b)){
        $error['option_b'] = "Enter option_b ";
    }

    if(empty($option_c)){
        $error['option_c'] = "Enter option_c ";
    }
     if(empty($option_d)){
        $error['option_d'] = "Enter option_d ";
    }
    if(empty($answer)){
         $error['answer'] = "Enter answer ";
    }
    if(empty($marks)){
         $error['marks'] = "Enter answer ";
    }
    if(!is_numeric($marks)){
        $error['marks'] = "Enter only number";
    }

    if($marks > 30){
        $error['marks'] = "Enter upto 30 question number";
    }

    if(empty($status)){
         $error['status'] = "choose status ";
    }

    if(empty($question) || empty($option_a) || empty($option_b) || empty($option_c) || empty($option_d) || empty($answer) || empty($marks) || empty($status)){
        $error['global'] = "All fields are required!";
    }else{
        $stmt = $con->prepare("INSERT INTO questions (ques, option_a, option_b,option_c, option_d, answer, marks,quiz_id) VALUES(?,?,?,?,?,?,?,?)");
    $stmt->bind_param('ssssssii',$question, $option_a, $option_b, $option_c, $option_d, $answer, $marks,$quiz_id);
    
    if($stmt->execute()){?>
        <script> alert("Question created");</script>

  <?php  }
    }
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
    <div class="row" ><h3 style="color:blue">Logged  In User : <?= $_SESSION['user'] ?></h3><h4>User Role : <?= $_SESSION['role'] ?></h4></div>
    <div class="row"><a href="../../dashboard.php">Back</a></div>
</div>
<div class="formDiv">
    <div class="formHeader"></div>
    <div class="formBody"> <div class="row">Add Quiz Question </div>
    <span style="color:red"><?=$error['global']??'';?></span>
        <form class="questionForm" action="" method="post" enctype="multipart/form-data">
            <div class="inputDiv">
                <input type="hidden" name="user_id" class="user_id" id="user_id">
            </div>
            <div class="inputDiv">
                <label>Enter Question</label>
                <input type="text" name="question" class="question" id="question" placeholder="question">
                <span style="color:red"><?=$error['question']??'';?></span>
            </div>
            <div class="inputDiv">
                <label>Enter Option A</label>
                <input type="text" name="option_a" class="option_a" id="option_a" placeholder="option_a">
                <span style="color:red"><?=$error['option_a']??'';?></span>
            </div>
            <div class="inputDiv">
                <label>Enter Option B</label>
                <input type="text" name="option_b" class="option_b" id="option_b" placeholder="option_b">
                <span style="color:red"><?=$error['option_b']??'';?></span>
            </div>
            <div class="inputDiv">
                <label>Enter Option C</label>
                <input type="text" name="option_c" class="option_c" id="option_c" placeholder="option_c">
                <span style="color:red"><?=$error['option_c']??'';?></span>
            </div>
            <div class="inputDiv">
                <label>Enter Option D</label>
                <input type="text" name="option_d" class="option_d" id="option_d" placeholder="option_d">
                <span style="color:red"><?=$error['option_d']??'';?></span>
            </div>
            <div class="inputDiv">
                <label>Marks of question</label>
                <input type="text" name="marks" class="marks" id="marks" placeholder="marks">
                <span style="color:red"><?=$error['marks']??'';?></span>
            </div>
            <div class="inputDiv">
                <select name="answer" class="answer" id="answer" >
                    <option value="">Choose Option</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
                <span style="color:red"><?=$error['answer']??'';?></span>
            </div>
            <div class="inputDiv">
                <select name="status" class="status" id="status" placeholder="Enter status ">
                    <option value="">Select Status</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
                <span style="color:red"><?= $error['status']??'' ?></span>
            </div>
            <button type="submit" name="submit"  id="submit"  >Submit</button>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

</script>
</body>
</html>