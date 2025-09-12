<?php
include_once('../../db.php');

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$error = [];
if(!filter_var($email , FILTER_VALIDATE_EMAIL) ){
    $error['email'] = "Valid email including @ enter.";
}

if($email){

    $stmt = $con->prepare("SELECT * FROM users WHERE email= ?");
    $stmt->bind_param("s",$email);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    
    if(password_verify($password, $row['password'])){

        if($row['status']==='pending'){
           alert("Account Not Approved");
          // $('#loginForm')['0'].reset();
          exit;
        }else{
            $_SESSION['role'] = $row['roles'];
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user'] = $row['name'];
         alert("Logged In successfully.");
        //  $('#loginForm')['0'].reset();
         header('../../dashboard.php');
        exit();

    }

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
    <div class="row"><a class="btn" href="../../index.php">Back</a></div>
</div>
<div class="formDiv">
    <div class="formHeader"></div>
    <div class="formBody">
        <form class="loginForm" id="loginForm" enctype="multipart/form-data">
            <div class="inputDiv">
                <input type="email" name="email" class="email" id="email" placeholder="Email Address">
                <span style="color:red"><?=$error['email'] ?? ''?></span>
            </div>
            <div class="inputDiv">
                <input type="password" name="password" class="password" id="password" placeholder="Password">
                <span style="color:red"><?=$error['password'] ?? '' ?></span>
            </div>
            <button type="submit" class="" name="submit" id="submit">Submit</button>
        </form>
    </div>
    <div class="row"><a class="btn" href="frontend/auth/registrationform.php">Registration</a></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('#loginForm').on('submit',function(e){
        e.preventDefault();
        let formdata = new FormData(this);
        var email = $('#email').val();
        var password = $('#password').val();
        
        if(email==''){
            $('#Erremail').text('Email is required.').css('color','red');
        }
        if(password==''){
            $('#Errpassword').text('Password is required.').css('color','red');
        }
     
        $.ajax({
            url:'../../backend/auth/login.php',
            method:'POST',
            data:formdata,
            cache:false,
            contentType:false,
            processData:false,
            DataType:'json',
            success:function(res){
                // console.log(res);
                // if(res.status === 'error'){
                //     $.each(res.errors , function(key , value){
                //         $('#Err'+key).text(value).css('color','red');
                //     })
                // }
                // else if(res === 'pending'){
                //     alert("Account Not Approved");
                //     $('#loginForm')['0'].reset();
                // }
                // else if(res === 'success'){
                //     alert("Logged In successfully.");
                //     $('#loginForm')['0'].reset();
                    window.location.href = '../../dashboard.php';
                
                // }else{
                //     alert("Account Not Found.");
                // }
            }, 
            error:function(xhr , status , errors){
                console.error("Login error", status , errors)
            }     
          })
    })
});
</script>
</body>
</html>