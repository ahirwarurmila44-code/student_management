<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("admin");

if(!empty($_GET['id'])){
$id = $_GET['id'];
$stmt = $con->prepare("SELECT * FROM  courses WHERE created_by=? AND id=?");
$stmt->bind_param("ii",$_SESSION['user_id'],$id);
if($stmt->execute()){
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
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
   
    <div class="row"><a class="btn" href="../../index.php">Back</a></div>
</div>
<div class="formDiv">
    <div class="formHeader"></div>
    <div class="formBody"> <div class="row">ADD Course </div>
        <form class="courseForm" id="courseForm" enctype="multipart/form-data">
            <div class="inputDiv">
                <input type="hidden" name="id" value="<?=$row['id']??'' ?>" id="id">
            </div>
            <div class="inputDiv">
                <label>Course Title</label>
                <input type="text" name="title" value="<?=$row['title']?? '' ?>" class="title" id="title" placeholder="title">
                <span class="Errtitle" id="Errtitle"></span>
            </div>
            <div class="inputDiv">
                 <label>Course Description</label>
                <textarea name="description" class="description" id="description" placeholder="Enter description Number"><?=$row['description'] ?? '' ?></textarea>
                <span class="Errdescription" id="Errdescription"></span>
            </div>
            <button type="submit" class="" name="submit"  id="submit"  >Submit</button>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $("#courseForm").on('submit',function(e){
        e.preventDefault();
        let formdata = new FormData(this);
        var title = $('#title').val();
        var description = $('#description').val();
        var user_id = $('#user_id').val();
        //console.log(formdata);
        if(title==''){
            $('#Errtitle').text('title is required.').css('color','red');
        }
        if(description==''){
            $('#Errdescription').text('description is required.').css('color','red');
        }
       
        $.ajax({
            url:'../../backend/admin/add_course.php',
            method:'POST',
            data:formdata,
            cache:false,
            contentType:false,
            processData:false,
            dataType:'json',
            success:function(d){
                if(d.status === 'error'){
                    $("#Errtitle").text(d.errors.title).css('color:red');
                    $("#Errdescription").text(d.errors.title).css('color:red');
                }else{
                    alert(d.msg);
                    $('#courseForm')[0].reset();
                    window.location.href = 'courses.php';
                }
            },
            error:function(status, xhr , error) {
                console.error(xhr.responseText);
            }     
          })
    })
    //// edit
    
});
</script>
</body>
</html>