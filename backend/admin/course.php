<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("admin");

$teachers = [];
$students = [];
$creators = [];
$stmt = $con->prepare("SELECT * FROM users WHERE status='approved'");
$stmt->execute();
$users = $stmt->get_result();
while($userRow = $users->fetch_assoc()){
    $creators[$userRow['id']] = $userRow;
    if($userRow['roles']==='teacher'){
        $teachers[] = $userRow;
       
    }
    if($userRow['roles']==='student'){
        $students[] = $userRow;
    }
}
print_r($_SESSION['user_id']);
$stmt = $con->prepare("SELECT * FROM courses WHERE created_by =?");
$stmt->bind_param("i",$_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$data = '';
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $creater = $creators[$row['created_by']] ?? '' ;
                        $creatorName = $creater['name'] ?? '';
        $data .= '<tr>
                    <td>'.$row['title'].'</td>
                    <td>'.$row['description'].'</td>
                    <td>'.$creatorName.'</td>';
                   $data .=' <td>
                        <select class="assignTeacher" name="assignTeacher" data-id="'.$row['id'].'">
                        <option value="">Assign Teacher</option>';
                    foreach($teachers as $teacher){
                        $selecttea = ($teacher['id']===$row['teacher_id'])?'selected':'';
                        $data .='<option value="'.$teacher['id'].'" '.$selecttea.'>'.$teacher["name"] .'</option>';
                    }
                        '</select>
                    </td>';
                   $data .= '<td>';
                            
                             $studentArray = !empty($row['student_id']) ? explode(',', $row['student_id']) :[];
                     foreach($students as $student){
                          $ischeckedstu = in_array($student['id'],$studentArray) ? 'checked':'';
                         $data .='<label><input type="checkbox" class="assignStudentCheckbox" name="assignStudent"
                         value="'.$student['id'].'" data-id="'.$row['id'].'" '.$ischeckedstu.'>'.$student['name'].'</label>';
                     }
                 
                    '</td>';
                     
                   $data .='<td><button type="button" class="btn btn-primary assignBtn"  data-id="'.$row["id"].'">Assign</button>
                            <a class="btn btn-success editbtn" href="../../frontend/admin/add_course.php?id='.$row["id"].'" data-id="'.$row["id"].'">Edit</a>
                            <button class="btn btn-danger deletebtn"  data-id="'.$row["id"].'">Delete</button>
                         </td>
                        </tr><br/>';
        
    }
}
echo $data;
?>