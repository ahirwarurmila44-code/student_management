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
</div>
<div class="tableDiv">
    <div class="tableHeader">User Approval Table</div>
    <div class="tableBody">
        <table class="table" id="approveTable">
            <thead>
                <tr>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">gender</th>
                <th scope="col">Mobile</th>
                <th scope="col">Status</th>
                <th scope="col">Role</th>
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
        url:'../../backend/admin/approval.php',
        method:'GET',
        cache:false,
        processData:false,
        success:function(data){
            $('#approveTable tbody').html(data);
        },
        error:function(xhr , status , error){
            console.error("Errors", status , error);
            console.error("Errors", xhr.responseText);
        }
    }); 
}
$(document).ready(function(){
    loadApproveTable();
    $("#approveTable").on('change', '.approveselect', function(){
        let approveStatus = $(this).val();
        let id = $(this).data('id');
        
        $.ajax({
            url:'../../backend/admin/usersApprove.php',
            method:'POST',
            data:{id:id,approveStatus:approveStatus},
            success:function(data){
                alert(data);
            }
        })
    });
    $("#approveTable").on('change', '.rolesselect', function(){
        let role = $(this).val();
        let id = $(this).data('id');
        $.ajax({
            url:'../../backend/admin/assignRole.php',
            method:'POST',
            data:{id:id,role:role},
            success:function(data){
                alert(data);
            }
        })
    });
});
</script>
</body>
</html>