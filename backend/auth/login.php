<?php
include_once('../../db.php');

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$error = [];
if(!filter_var($email , FILTER_VALIDATE_EMAIL) ){
    $error['email'] = "Valid email including @ enter.";
}


if($error){
    echo json_encode(['status'=>'error','errors'=>$error]);
     exit;
}

if($email){

    $stmt = $con->prepare("SELECT * FROM users WHERE email= ?");
    $stmt->bind_param("s",$email);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    print_r($row);
    $_SESSION['role'] = $row['roles'];
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['user'] = $row['name'];
    if(password_verify($password, $row['password'])){

        if($row['status']==='pending'){
          //json_encode(["status"=>"pending","msg"=>"Account not Approved."]);
         echo "pending";
          exit;
        }else{
        //echo json_encode(["status"=>"success"]);
        echo "success";
        exit();

    }

    }
    
}
    
?>