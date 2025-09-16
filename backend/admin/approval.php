<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("admin");

$stmt = $con->prepare("SELECT * FROM users");
$stmt->execute();
$result = $stmt->get_result();
$data = '';

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $pending = ($row['status']==='pending')? 'selected' : '';
        $approved = ($row['status']==='approved')? 'selected' : '';
        $admin = ($row['roles']==='admin')? 'selected' : '';
        $teacher = ($row['roles']==='teacher')? 'selected' : '';
        $student = ($row['roles']==='student')? 'selected' : '';
        $data .= '<tr>
                    <td>'.$row['name'].'</td>
                    <td>'.$row['email'].'</td>
                    <td>'.$row['gender'].'</td>
                    <td>'.$row['mobile'].'</td>
                    <td>
                        <select class="approveselect" name="approve" data-id="'.$row['id'].'">
                        <option value="">Approve Uset</option>
                        <option value="pending"'.$pending.'>Pending</option>
                        <option value="approved" '.$approved.'>Approved</option>
                        
                        </select>
                    </td>
                    <td>
                    <select class="rolesselect" name="roles" data-id="'.$row['id'].'">
                        <option value="">Assign Role</option>
                        <option value="admin" '.$admin.'>Admin</option>
                        <option value="student" '.$student.'>Student</option>
                        <option value="teacher" '.$teacher.'>Teacher</option>
                    </select>
                    </td>
                    <td><a class="btn btn-primary" href="update_user.php?id='.$row["id"].'" id="Updatebtn">Edit</a>
                     <a class="btn btn-danger deletebtn" href="delete_user.php?id='.$row["id"].'" data-id="'.$row["id"].'">Delete</a>
                    </td>
                 </tr><br/>';
        
    }
}
echo $data;
?>