<?php
include "db.php";

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM employees");
$row = mysqli_fetch_assoc($result);
$totalEmployees = $row['total'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f2f2f2;
}

.container{
    width:90%;
    margin:50px auto;
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;
}
h2{
    color:#2196F3;
}
button{
    width:100px;
    padding:15px;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
}

.card{
    background:white;
    padding:30px;
    border-radius:5px;
    text-align:center;
    box-shadow:0 0 10px gray;
}
.add{
    background:#28a745;
    color:white;
}

.list{
    background:#007bff;
    color:white;
}

.logout{
    background:#dc3545;
    color:white;
}

button:hover{
    opacity:0.9;
}

.navbar{
    background:#1565C0;
    padding:15px 30px;
    display:flex;
    justify-content:flex-end;
}

.navbar a{
    color:white;
    text-decoration:none;
    margin-left:25px;
    font-size:16px;
    font-weight:bold;
}

.navbar a:hover{
    color:yellow;
}

.container{
    margin-top:20px;
}

</style>

</head>

<body>
    <div class="navbar">
    <a href="index.php">Home</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="index.php">Logout</a>
</div>

<body>

<h1 style="text-align:center;color:#2196F3;">
Employee Record Management System
</h1>

<h3 style="text-align:center;">
Welcome Admin
</h3>

<div class="container">

    <div class="card">
        <h3>Total Employees</h3>
        <h1><?php echo $totalEmployees; ?></h1>
    </div>

    <div class="card">
        <h3>Add Employee</h3>
        <button class="add"
        onclick="window.location.href='addemployee.php'">
        Add
        </button>
    </div>

    <div class="card">
        <h3>Employee List</h3>
        <button class="list"
        onclick="window.location.href='employeelist.php'">
        View
        </button>
    </div>

    <div class="card">
        <h3>Logout</h3>
        <button class="logout"
        onclick="window.location.href='index.php'">
        Logout
        </button>
    </div>

</div>

</body>

<script>

function logout(){
    window.location.href="login.html";
}

</script>

</body>
</html>