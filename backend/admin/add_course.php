<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("admin");
$id = $_POST['id'] ?? '';
$title = trim($_POST['title']) ?? '';
$description = trim($_POST['description']) ?? '';
$userid = $_SESSION['user_id'];
$error = [];

if(!preg_match("/^[a-zA-Z0-9_ ]*$/", $title)){
    $error['title'] = "Only alphabets, numbers, and underscores are allowed for User Name.";
}

if(!empty($error)){
    echo json_encode(['status'=>'error','errors'=>$error]);
     exit;
}else{
    if(!empty($title) && !empty($description)){
        if($id){
    $stmt = $con->prepare("UPDATE courses SET title=?, description=? WHERE created_by=? AND id=?");
    $stmt->bind_param('ssii', $title,$description,$userid,$id);
    $stmt->execute();
    echo json_encode(['status'=>'success','msg'=>'Course Updated Successfully.']);
    exit();
    
    }else{
        $stmt = $con->prepare("INSERT INTO courses (title, description , created_by) VALUES(?,?,?)");
        $stmt->bind_param('ssi', $title,$description,$userid);
        if($stmt->execute()){ 
            echo json_encode(['status'=>'success','msg'=>'Course Added Successfully.']);
            exit();
        }else{
            echo json_encode(['status'=>'success','msg'=>$stmt->error]);
        }
        
    }
    }
    
}


    
?>