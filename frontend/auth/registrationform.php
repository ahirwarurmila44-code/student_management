<?php
require_once('../../db.php');
//check_login($_SESSION['user_id']);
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
            $stmt = $con->prepare("SELECT name , email FROM users WHERE email=? LIMIT  1");
            $stmt->bind_param("s",  $email);
            $stmt->execute();
            $result = $stmt->get_result();
            if($result->num_rows > 0){
                echo "<script>alert('Already Registered ');
                              
                        </script>";
                exit;
            }else{
                $stmt = $con->prepare("INSERT INTO users (name, email, password, mobile, gender) VALUES(?,?,?,?,?)");
                $stmt->bind_param('sssis', $name,$email,$password,$mobile,$gender);
               if($stmt->execute()){
                        echo "<script>alert('Registered Successfuly');
                              window.location.href = '../../index.php';
                        </script>";
                    
                    }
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
    <div class="row">Registration form</div>
    <div class="row"><a class="btn" href="../../index.php">Back</a></div>
</div>
<div class="formDiv">
    <div class="formHeader"></div>
    <div class="formBody">
        <form class="userForm" method="post" id="userForm" enctype="multipart/form-data" novalidate>
            <div class="inputDiv">
                <label>Name</label>
                <input type="text" name="name" class="name" id="name" value="<?= htmlspecialchars($name ?? '') ?>" placeholder="Name">
                <span style="color:red" id="Errname"><?= $error['#Errname'] ?? '' ?></span>
            </div>
            <div class="inputDiv">
                <label>Email</label>
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($email ?? '') ?>" placeholder="Email Address">
                <span style="color:red" id="Erremail"><?= $error['#Erremail'] ?? '' ?></span>
            </div>
            <div class="inputDiv">
                <label>Password</label>
                <input type="password" name="password" class="password" id="password"  placeholder="Password">
                <span style="color:red" id="Errpassword"><?= $error['#Errpassword'] ?? '' ?></span>
            </div>
            
            <div class="inputDiv">
                <label>Mobile</label>
                <input type="text" name="mobile" class="mobile" id="mobile" value="<?= htmlspecialchars($mobile ?? '') ?>" placeholder="Enter Mobile Number">
                <span style="color:red" id="Errmobile"><?= $error['#Errmobile'] ?? '' ?></span>
            </div>
            <div class="inputDiv">
                <label>Choose Gender</label><br/>
                <input type="radio" name="gender" value="male" class="gender" id="gender_male" > Male
                <input type="radio" name="gender" value="female" class="gender" id="gender_female" >Female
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