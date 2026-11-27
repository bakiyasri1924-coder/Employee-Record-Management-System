<?php
session_start();
include "db.php";

if (!isset($_GET['id'])) {
    die("Invalid Employee ID");
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM employees WHERE emp_id='$id'");

if (mysqli_num_rows($result) == 0) {
    die("Employee Not Found");
}

$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
<title>Employee Profile</title>

<style>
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
body{
    font-family: Arial, sans-serif;
    background: url("employee.jpg") no-repeat center center fixed;
    background-size: cover;
    margin: 0;
}
body::before{
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    z-index: -1;
}
.container{
width:400px;
margin:40px auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px gray;
}

h2{
text-align:center;
color:#2196F3;
}

p{
font-size:18px;
margin:10px 0;
}

button{
width:100%;
padding:12px;
background:#2196F3;
color:white;
border:none;
border-radius:10px;
cursor:pointer
}

</style>

</head>

<body>
<body>



<div class="container">

<h2>Employee Profile</h2>

<p><b>Employee ID :</b> <?php echo $row['emp_id']; ?></p>

<p><b>Name :</b> <?php echo $row['name']; ?></p>

<p><b>Email :</b> <?php echo $row['email']; ?></p>

<p><b>Phone :</b> <?php echo $row['phone']; ?></p>

<p><b>Department :</b> <?php echo $row['department']; ?></p>

<p><b>Designation :</b> <?php echo $row['designation']; ?></p>

<p><b>Joining Date :</b> <?php echo $row['joining_date']; ?></p>

<p><b>Salary :</b> ₹<?php echo $row['salary']; ?></p>


<?php
if(isset($_GET['page']) && $_GET['page']=="admin"){
?>
    <button onclick="window.location.href='employeelist.php'">
        Back
    </button>
<?php
}else{
?>
    <button onclick="window.location.href='employeelogin.php'">
        Back
    </button> <br><br>
    <button onclick="window.location.href='changepassword.php'">
        changepassword
    </button>
<?php
}
?>

</div>

<script>

</script>

</body>
</html>