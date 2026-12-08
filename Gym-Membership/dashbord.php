<?php
include "config.php";

//ADD

if(isset($_POST['add'])){
    $name =$_POST['name'];
    $surname =$_POST['surname'];
    $age = (int) $_POST['age'];
    $type =$_POST['name'];
    $status =$_POST['membership_status'];
    $date = $_POST['registration_date'];

    $stmt = $conn->prepare(
        
    )


}

?>