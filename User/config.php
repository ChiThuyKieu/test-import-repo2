<?php
    session_start();
    $severname = "localhost";
    $username = "root";
    $password = "";
    $dbname = "accounts";
    $conn = @mysqli_connect($severname, $username, $password, $dbname);  
    if (!$conn) {
        die("Kết nối thất bại: " . mysqli_connect_error());
    }

    $time = date('H:i:s d-m-Y');

?>