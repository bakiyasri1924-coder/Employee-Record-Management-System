<?php
include "db.php";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM employees WHERE emp_id='$id'");

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
}
else{
    die("Employee Not Found");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Employee Profile</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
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
padding:10px;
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

<h2>Employee Profile</h2>

<p><b>Employee ID :</b> <?php echo $row['emp_id']; ?></p>

<p><b>Name :</b> <?php echo $row['name']; ?></p>

<p><b>Email :</b> <?php echo $row['email']; ?></p>

<p><b>Phone :</b> <?php echo $row['phone']; ?></p>

<p><b>Department :</b> <?php echo $row['department']; ?></p>

<p><b>Designation :</b> <?php echo $row['designation']; ?></p>

<p><b>Joining Date :</b> <?php echo $row['joining_date']; ?></p>

<p><b>Salary :</b> ₹<?php echo $row['salary']; ?></p>


<button onclick="window.location.href='employeelist.php'">
Back
</button>

</div>

<script>


</script>

</body>
</html>