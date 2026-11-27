<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM employees WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['Password'])){

            $_SESSION['emp_id'] = $row['emp_id'];
            $_SESSION['role'] = "employee";

            header("Location: employeeprofile.php?id=".$row['emp_id']."&page=employee");
            exit();

        } else {
            echo "<script>alert('Invalid Password');</script>";
        }

    } else {
        echo "<script>alert('Username not found');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employee Record Management - Login</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}
.show-password{
    display:flex;
    align-items:center;
    gap:8px;
    margin:10px 0;
    font-size:16px;
}

.show-password input[type="checkbox"]{
    width:auto;
    margin:0;
}

body{
    background: url("login3.jpg") no-repeat center center fixed;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;

}

body::before{
    content:"";
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    z-index:-1;
}

.container{
    width:350px;
    background: rgba(255,255,255,0.9);
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 20px rgba(0,0,0,0.4);
    backdrop-filter: blur(5px);
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#333;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:16px;
}

button{
    width:100%;
    padding:12px;
    background:#2196F3;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#1976D2;
}

p{
    text-align:center;
    margin-top:15px;
    color:red;
}
</style>

</head>
<body>

<div class="container">
    <h2>Employee Record Management</h2>
    <h3 style="text-align:center;">
Welcome Employee
</h3>


    <form method="POST"autocomplete="off">
    <input type="text" name="username" placeholder="Username" autocomplete="off"required>
    <input type="password" name="password" id="password" placeholder="Password"autocomplete="new-password" required>

    <label class="show-password">
        <input type="checkbox" onclick="showPassword()">
        Show Password
    </label>
<button type="submit" name="login">
Login
</button>

</form>

</label>

    <p id="message"></p>
</div>

<script>

function showPassword(){

    let pass = document.getElementById("password");

    if(pass.type === "password"){
        pass.type = "text";
    }else{
        pass.type = "password";
    }

}
</script>

</body>
</html>