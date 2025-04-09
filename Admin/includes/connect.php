<?php 
$host = "localhost";
$user = "root";
$password = "";
$db = "users";

$conn = new mysqli($host, $user, $password, $db);
if ($conn -> connect_error)
    die("error connect database" . $conn -> connect_error);

    
?>