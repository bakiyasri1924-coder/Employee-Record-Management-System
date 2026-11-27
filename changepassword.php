<?php
session_start();
include "db.php";

if(!isset($_SESSION['emp_id'])){
    header("Location: employeelogin.php");
    exit();
}

$emp_id = $_SESSION['emp_id'];

if(isset($_POST['change'])){

    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $sql = "SELECT * FROM employees WHERE emp_id='$emp_id'";
$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

if(password_verify($current, $row['Password'])){

    if($new == $confirm){

        $newPassword = password_hash($new, PASSWORD_DEFAULT);

        mysqli_query($conn, "UPDATE employees SET password='$newPassword' WHERE emp_id='$emp_id'");

        echo "<script>alert('Password Changed Successfully');</script>";

    }else{

        echo "<script>alert('New Password and Confirm Password do not match');</script>";

    }

}else{

    echo "<script>alert('Current Password is Incorrect');</script>";

}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:url("background.jpg") no-repeat center center fixed;
    background-size:cover;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    width:350px;
    background:rgba(255,255,255,0.9);
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
    color:#2196F3;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    width:100%;
    padding:10px;
    margin-top:10px;
    background:#2196F3;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
</style>

</head>
<body>

<div class="container">

<h2>Change Password</h2>

<form method="POST">

<input type="password" name="current_password" placeholder="Current Password" required>

<input type="password" name="new_password" placeholder="New Password" required>

<input type="password" name="confirm_password" placeholder="Confirm New Password" required>

<button type="submit" name="change">Change Password</button>

<button type="button" onclick="window.location.href='employeeprofile.php?id=<?php echo $emp_id; ?>'">
Back
</button>

</form>

</div>

</body>
</html>