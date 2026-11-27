<?php
include "db.php";

if(isset($_POST['save'])){

    $emp_id = $_POST['emp_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];
    $joining_date = $_POST['joining_date'];
    $salary = $_POST['salary'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check duplicate Employee ID
$check = "SELECT * FROM employees WHERE emp_id='$emp_id'";
$result = mysqli_query($conn, $check);

if(mysqli_num_rows($result) > 0){

    echo "<script>alert('Invalid! Employee ID already exists');</script>";

}
else{

    $sql = "INSERT INTO employees(emp_id, name, email, phone, department, designation, salary, joining_date, username, password)
            VALUES('$emp_id', '$name', '$email', '$phone', '$department', '$designation', '$salary', '$joining_date','$username','$hashedassword')";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Employee Added Successfully');</script>";
    }
    else{
        echo "<script>alert('Error');</script>";
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Employee</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:url("background.jpg") no-repeat center center fixed;
    background-size:cover;
    margin:0;
}
.container{
    width:450px;
    margin:60px auto;
    background:rgba(255,255,255,0.95);
    padding:30px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.3);
}
h2{
    text-align:center;
    color:#1565C0;
    margin-bottom:20px;
}
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:16px;
}

input:focus{
    border:1px solid #1565C0;
    outline:none;
}
button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background:#28a745;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#218838;
}
.navbar{
    background:#1565C0;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    color:white;
    font-size:22px;
    font-weight:bold;
}

.menu a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-size:16px;
    font-weight:bold;
}

.menu a:hover{
    color:yellow;
}

.container{
    margin-top:20px;
}
</style>

</head>
<body>
    <div class="navbar">

    <div class="logo">
        Employee Record Management
    </div>

    <div class="menu">
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="index.php">Logout</a>
    </div>

</div>

<div class="container">

<h2>Add Employee</h2>

<form method="POST"autocomplete="off">

<lable>Employee ID </lable>
<input type="text" name="emp_id" required>

<lable>Employee Name </lable>
<input type="text" name="name" required>

<lable>Email </lable>
<input type="email" name="email"required>

<lable>Phone</lable>
<input type="text" name="phone" required>

<lable>Department </lable>
<input type="text" name="department"required>

<lable>Designation </lable>
<input type="text" name="designation"required>

<lable>Joining Date </lable>
<input type="date" name="joining_date" required>

<lable>Salary</lable>
<input type="number" name="salary" required>

<label>Username</label>
<input type="text" name="username"autocomplete="off" required>

<label>Password</label>
<input type="password" name="password"autocomplete="new-password" required>

<button type="submit" name="save">Save Employee</button>

<button type="reset">Reset</button>

<button type="button" onclick="window.location.href='dashboard.php'">
Back
</button>
<body>


</form>
</div>


</body>
</html>