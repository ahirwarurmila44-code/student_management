<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("admin");
?>

<!DOCTYPE html>
<html>
<head>
    <title>LMS</title>
    <style>
        table,tr{
            width:100%;
        }
        th,td{
            border:1px solid black;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row"><a class="btn" href="../../dashboard.php">Back</a></div>
    <div class="row"><a class="btn" href="add_course.php">Add Course</a></div>
</div>
<div class="tableDiv">
    <div class="tableHeader">Courses Table</div>
    <div class="tableBody">
        <table class="table" id="courseTable">
            <thead>
                <tr>
                <th scope="col">Title</th>
                <th scope="col">Description</th>
                <th scope="col">Created By</th>
                <th scope="col">Assign Teacher</th>
                <th scope="col">Assign Student</th>
                <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadApproveTable(){
    $.ajax({
        url:'../../backend/admin/course.php',
        method:'GET',
        success:function(data){
           
            $('#courseTable tbody').html(data);
        },
        error:function(xhr , status , error){
            console.error("Errors", status , error);
            console.error("Errors", xhr.responseText);
        }
    });
}
$(document).ready(function(){
    loadApproveTable();
    $("#courseTable").on('click', '.assignBtn', function(){
        let id = $(this).data('id');
        let assignTea = $(this).closest('tr').find(".assignTeacher").val();
        let assignStu = [];
       $(this).closest('tr').find(".assignStudentCheckbox").each(function(){
         assignStu.push($(this).val());
        });
        $.ajax({
        url:'../../backend/admin/assignCourse.php',
        method:'POST',
        data:{id:id,assignTea:assignTea,assignStu:assignStu},
        success:function(data){
           alert(data);
        },
        error:function(xhr , status , error){
            console.error("Errors", status , error);
            console.error("Errors", xhr.responseText);
        }
    });
    });
    /// edit 
    $("#courseTable").on('click', '.deletebtn', function(){
        let id = $(this).data('id');
        $.ajax({
        url:'../../backend/admin/delete_course.php',
        method:'POST',
        data:{id:id},
        success:function(data){
           alert("Course deleted successfully.");
           loadApproveTable();
        },
        error:function(xhr , status , error){
            console.error("Errors", status , error);
            console.error("Errors", xhr.responseText);
        }
    });
    });
});
</script>
</body>
</html>