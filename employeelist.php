<?php
include "db.php";

$result = mysqli_query($conn, "SELECT * FROM employees"); 
$count = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html>
<head>
<title>Employee List</title>

<style>
body{

    font-family:Arial,sans-serif;
    background:#f2f2f2;

}

.container{
    width:90%;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}
.action{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:5px;
}

th:last-child,
td:last-child{
    white-space:nowrap;
    width:1%;
}

h2{
    text-align:center;
    color:#2196F3;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}

th{
    background:#2196F3;
    color:white;
}

button{
    background:rgb(85, 85, 202);
    color:white;
    border:none;
    padding:6px 12px;
    margin:0;
    cursor:pointer;
    border-radius:5px;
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

    <div style="display:flex; justify-content:flex-end; margin-bottom:10px;">
    <span id="currentDate" style="font-weight:bold;"></span>
</div>

<h2>Employee List</h2>

<p style="font-weight:bold;color:rgb(138,29,29);">
    Total Employees : <?php echo $count; ?>
</p>

<input type="text" id="search" placeholder="Search Employee by Name" onkeyup="searchEmployee()">

<table>
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Department</th>
<th>Designation</th>
<th>Salary</th>
<th>Joining Date</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
    <td><?php echo $row['emp_id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['department']; ?></td>
    <td><?php echo $row['designation']; ?></td>
    <td><?php echo $row['salary']; ?></td>
    <td><?php echo $row['joining_date']; ?></td>

   <td>

<a href="employeeprofile.php?id=<?php echo $row['emp_id']; ?>&page=admin">
    <button style="background:green;">Profile</button>
</a>

<a href="editemployee.php?id=<?php echo $row['emp_id']; ?>">
    <button style="background:orange;">Edit</button>
</a>

<a href="deleteemployee.php?id=<?php echo $row['emp_id']; ?>"
onclick="return confirm('Are you sure you want to delete this employee?')">
    <button style="background:red;">Delete</button>
</a>

</td>
</tr>

<?php
}
?>

</tbody>

</table>

</div>

<script>

let today = new Date();

document.getElementById("currentDate").innerHTML =
"Date : " + today.toLocaleDateString("en-GB");

function searchEmployee() {

    let input = document.getElementById("search").value.toLowerCase();
    let rows = document.querySelectorAll("tbody tr");

    rows.forEach(function(row){

        let name = row.cells[1].textContent.toLowerCase();

        if(name.includes(input)){
            row.style.display="";
        }else{
            row.style.display="none";
        }

    });

}
</script>

</body>
</html>