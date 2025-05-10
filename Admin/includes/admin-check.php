<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('You are not logged in as an admin.');</script>";
    header('Location: ../index.php');
    exit();
}
?>