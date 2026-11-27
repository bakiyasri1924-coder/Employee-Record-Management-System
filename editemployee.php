<?php
include "db.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $result = mysqli_query($conn,"SELECT * FROM employees WHERE emp_id='$id'");
    $row = mysqli_fetch_assoc($result);
}

if(isset($_POST['update'])){

    $emp_id = $_POST['emp_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];
    $joining_date = $_POST['joining_date'];
    $salary = $_POST['salary'];

    $sql = "UPDATE employees SET
            name='$name',
            email='$email',
            phone='$phone',
            department='$department',
            designation='$designation',
            joining_date='$joining_date',
            salary='$salary'
            WHERE emp_id='$emp_id'";

    if(mysqli_query($conn,$sql)){
        echo "<script>
        alert('Employee Updated Successfully');
        window.location='employeelist.php';
        </script>";
    }else{
        echo "<script>alert('Update Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Employee</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:#f2f2f2;
}
.container{
    width:450px;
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
input{
    width:100%;
    padding:10px;
    margin:8px 0;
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


<h2>Edit Employee</h2>

<form method="POST">

<label>Employee ID</label>
<input type="text" name="emp_id" value="<?php echo $row['emp_id']; ?>" readonly>

<label>Name</label>
<input type="text" name="name" value="<?php echo $row['name']; ?>">

<label>Email</label>
<input type="email" name="email" value="<?php echo $row['email']; ?>">

<label>Phone</label>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>">

<label>Department</label>
<input type="text" name="department" value="<?php echo $row['department']; ?>">

<label>Designation</label>
<input type="text" name="designation" value="<?php echo $row['designation']; ?>">

<label>Joining Date</label>
<input type="date" name="joining_date" value="<?php echo $row['joining_date']; ?>">

<label>Salary</label>
<input type="number" name="salary" value="<?php echo $row['salary']; ?>">

<button type="submit" name="update">Update Employee</button>

</form>

</div>

</body>
</html>