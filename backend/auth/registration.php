<?php
require_once('../../db.php');
if(isset($_POST['submit']) && ($_SERVER['REQUEST_METHOD'] === 'POST')){

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT) ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $gender = $_POST['gender'] ?? '';
$error = [];
 if(empty($name)){
            $error['#Errname']= 'Name is required.';
        }

//         if(email==''){
//             $('#Erremail').text('Email is required.').css('color','red');
//         }else if(!emailRegex.test(email)){
//             $('#Erremail').text('Enter valid Email .').css('color','red');
//         }else{
//             $('#Erremail').text('');
//         }

//         if(password==''){
//             $('#Errpassword').text('Password is required.').css('color','red');
//         }else{
//             $('#Errpassword').text('');
//         }

//         if(mobile==''){
//             $('#Errmobile').text('Mobile is required.').css('color','red');
//         }
//         else if(isNaN(mobile) || mobile.length>10){
//             $('#Errmobile').text('Only 10 digits /numbers are allowed.').css('color','red');
//         }else{
//             $('#Errmobile').text('');
//         }

//         if(!gender){
//             $('#Errgender').text('Gender is required.').css('color','red');
//         }else{
//             $('#Errgender').text('');
//         }
if(!empty($name) && !preg_match("/^[a-zA-Z0-9_]*$/", $name) ){
    $error['name'] = "Only Characters , numbers and underscore are allowed.";
}

if(!empty($email) && !filter_var($email , FILTER_VALIDATE_EMAIL) ){
    $error['email'] = "Valid email including @ enter.";
}
if(!empty($mobile) && strlen($mobile)> 10 ){
    $error['mobile'] = "Enter only 10 digit mobile number";
   
}

if(!empty($error)){
    echo json_encode([$error]);
     exit;
}
if(empty($name) || empty($email) || empty($password) || empty($mobile) || empty($gender)){
    exit;
}

if(!empty($name) || !empty($email) || !empty($password) || !empty($mobile) || !empty($gender)){
    $stmt = $con->prepare("SELECT name , email FROM users WHERE name=?  AND email=?");
    $stmt->bind_param("ss",$name , $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0){
        echo "already";
    }else{

        $stmt = $con->prepare("INSERT INTO users (name, email, password, mobile, gender) VALUES(?,?,?,?,?)");
        $stmt->bind_param('sssis', $name,$email,$password,$mobile,$gender);
        $stmt->execute();
        //echo json_encode(["status"=>"insert"]);
            if( $stmt->error){
            echo json_encode(['status'=>'error','errors'=>$stmt->error]);
            exit;
            }
            echo "new";
    }
}
   

//echo json_encode(["status"=>"success"]);

}


    
    
?>