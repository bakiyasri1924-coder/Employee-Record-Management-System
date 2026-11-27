<?php
include "db.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM employees WHERE emp_id='$id'";

    if(mysqli_query($conn,$sql)){
        header("Location: employeelist.php");
        exit();
    }
    else{
        echo "Delete Failed";
    }
}
?>