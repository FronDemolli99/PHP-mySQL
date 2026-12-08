<?php

$conn = newmysqli("localhost", "root","","gym_db");

if ($conn->connect_error){
    die("conection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4")

?>