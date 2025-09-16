<?php
require_once('../../auth_check.php');
//check_login($_SESSION['user_id']);
check_role("admin");
$userId = $_GET['id'];

$stmt = $con->prepare("SELECT * FROM users WHERE id =?");
$stmt->bind_param("i",$userId);
$stmt->execute();
$result = $stmt->get_result();
$row =    $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>User Details</title>
</head>
<body>

<h1>User Details</h1>
 <div class="card">
  <h3>Name : <?=$row['name']?></h3>
  <h4>Email : <?=$row['email']?></h4>
  <p>Gender :<?=$row['gender']?></p>
  <p>Mobile :<?=$row['mobile']?></p>
  <p>Status :<?=$row['status']?></p>
  <p>Role :<?=$row['roles']?></p>
</div> 
<div class="row"><a class="btn" href="../../dashboard.php">Back</a></div>
</body>
</html> 