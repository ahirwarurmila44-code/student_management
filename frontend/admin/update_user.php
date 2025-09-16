<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("admin");

///////Edit query
if(!empty($_GET['id']))
 $id = $_GET['id'] ?? '' ;
 $stmt = $con->prepare("SELECT * FROM users WHERE id=? ");
            $stmt->bind_param("i",  $id);
            $stmt->execute();
            $result = $stmt->get_result();
            if($result->num_rows > 0){
               $row = $result->fetch_assoc();
            }
//////update query
$error = [];
$name = $email = $password = $mobile = $gender = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

   
    $name = $_POST['name'] ?? '' ;
    $email = $_POST['email']?? '';
    $password = $_POST['password'];
    $mobile = $_POST['mobile'] ?? '';
    $gender = $_POST['gender'] ?? '';

    if(empty($name)){
         $error['#Errname']= 'Name is required.';
    }else if(!empty($name) && !preg_match("/^[a-zA-Z0-9_]*$/", $name) ){
        $error['#Errname'] = "Only Characters , numbers and underscore are allowed.";
    }

    if(empty($email)){
        $error['#Erremail']= 'Email is required.';
    }else{
        $email = $_POST['email'];
        if( isset($_POST['email']) && !filter_var($email, FILTER_VALIDATE_EMAIL) ){
        $error['#Erremail'] = "Enter Valid email including @ enter.";
    }else{
        $email = $_POST['email'];
    }
    }
     
    if(empty($password)){
        $error['#Errpassword']='Password is required.';
    }else{
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    }

    if(empty($mobile)){
        $error['#Errmobile']='Mobile is required.';
    }
    else if(!is_numeric($mobile) ){
        $error['#Errmobile']='Only 10 digits /numbers are allowed.';
    }else if(!empty($mobile) && strlen($mobile)> 10 ){
        $error['mobile'] = "Enter only 10 digit mobile number";
    
    }

    if(empty($gender)){
        $error['#Errgender']='Gender is required.';
    }

        if(!empty($name) && !empty($email) && !empty($password) && !empty($mobile) && !empty($gender)){
           
            $stmt = $con->prepare("UPDATE users SET name=?, email=?, password=?, mobile=?, gender=? WHERE id=?");
            $stmt->bind_param('sssisi', $name,$email,$password,$mobile,$gender,$id);
            if($stmt->execute()){
                echo "<script>alert('Account Updated Successfuly');
                        window.location.href = 'approval.php';
                        </script>";
            }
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
    <div class="row">Update User</div>
    <div class="row"><a class="btn" href="approval.php">Back</a></div>
</div>
<div class="formDiv">
    <div class="formHeader"></div>
    <div class="formBody">
        <form class="userForm" method="post" id="userForm" enctype="multipart/form-data" novalidate>
             <input type="hidden" name="id" class="id" id="id" value="<?= htmlspecialchars($row['id']) ?>" >
            <div class="inputDiv">
                <label>Name</label>
                <input type="text" name="name" class="name" id="name" value="<?= htmlspecialchars($row['name'] ?? '')  ?>" >
                <span style="color:red" id="Errname"><?= $error['#Errname'] ?? '' ?></span>
            </div>
            <div class="inputDiv">
                 <label>Email</label>
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($row['email'] ?? '') ?>">
                <span style="color:red" id="Erremail"><?= $error['#Erremail'] ?? '' ?></span>
            </div>
            <div class="inputDiv">
                 <label>Password</label>
                <input type="password" name="password" class="password" id="password" value="" >
                <span style="color:red" id="Errpassword"><?= $error['#Errpassword'] ?? '' ?></span>
            </div>
            
            <div class="inputDiv">
                 <label>Mobile</label>
                <input type="text" name="mobile" class="mobile" id="mobile" value="<?= htmlspecialchars($row['mobile'] ?? '') ?>" >
                <span style="color:red" id="Errmobile"><?= $error['#Errmobile'] ?? '' ?></span>
            </div>
            <div class="inputDiv">
                 <label>Choose Gender</label><br/>
                <input type="radio" name="gender" value="male" <?= htmlspecialchars($row['gender']=='male' ? 'checked' : '') ?> class="gender" id="gender_male" > Male
                <input type="radio" name="gender" value="female" <?= htmlspecialchars($row['gender']=='female' ? 'checked' : '') ?> class="gender" id="gender_female" >Female
                <span style="color:red" id="Errgender"><?= $error['#Errgender'] ?? '' ?></span>
            </div>
            
            <button type="submit" class="" name="submit"  id="submit"  >Submit</button>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

</script>
</body>
</html>