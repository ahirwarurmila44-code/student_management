<?php
session_start();
require_once('db.php');
if(isset($_SESSION['user_id']) ){
    header('location:dashboard.php');
    exit;
}

$error = [];



if(isset($_POST['submit'])){
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if(empty($email)){
        $error['email'] = "Enter email";
    }

    if(empty($password)){
        $error['password'] = "Enter password";
    }

    if($email && !filter_var($email , FILTER_VALIDATE_EMAIL) ){
        $error['email'] = "Valid email including @ enter.";
    }

    if(empty($error)){

        $stmt = $con->prepare("SELECT * FROM users WHERE email= ?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if(!empty($row)){
            
            if(password_verify($password, $row['password'])){

                if($row['status']==='pending'){
                    echo "<script>alert('Account is pending.');</script>";
                exit;
                }else{
                    $_SESSION['role'] = $row['roles'];
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['user'] = $row['name'];
                    echo "<script>alert('Logged In successfully.');
                            window.location.href = 'dashboard.php';
                         </script>";
                    exit;
                }
            }
        }        
    }else{
        echo "<script>alert('Account not Found.');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>LMS</title>
</head>
<body>
<div class="container">
    <div class="row">Login form</div>
</div>
<div class="formDiv">
    <div class="formHeader"></div>
    <div class="formBody">
        <form class="loginForm" id="loginForm" method="post" enctype="multipart/form-data">
            <div class="inputDiv">
                <input type="email" name="email" class="email" id="email" placeholder="Email Address">
                <span style="color:red"><?=$error['email'] ?? ''?></span>
            </div>
            <div class="inputDiv">
                <input type="password" name="password" class="password" id="password" placeholder="Password">
                <span style="color:red"><?=$error['password'] ?? '' ?></span>
            </div>
            <button type="submit" name="submit">Submit</button>
        </form>
    </div>
    <div class="row"><a class="btn" href="frontend/auth/registrationform.php">Registration</a></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

</script>
</body>
</html>