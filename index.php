<!DOCTYPE html>
<html>
<head>
<title>Employee Record Management</title>

<style>
body{ 
    font-family: Arial, sans-serif;
    background: url("login.jpg") no-repeat center center fixed;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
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
    width: 380px;
    background: rgba(255,255,255,0.9);
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}

h2{
    color: #1565C0;
    margin-bottom: 25px;
}

button{
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    color: white;
    cursor: pointer;
}

.admin{
    background: #1565C0;
}

.admin:hover{
    background: #0D47A1;
}

.employee{
    background: #2E7D32;
}

.employee:hover{
    background: #1B5E20;
}
</style>

</head>
<body>

<div class="container"> 

<h2>Employee Record Management</h2>

<button class="admin"
onclick="window.location.href='login.php'">
Admin Login
</button>

<button class="employee"
onclick="window.location.href='employeelogin.php'">
Employee Login

</button>

</div>

</body>
</html>