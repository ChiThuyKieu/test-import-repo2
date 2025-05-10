<?php
include '../config.php';
global $conn;
$id = $_GET['id'];
$prodDetail = $conn->query('SELECT * FROM products WHERE id = ' . $id);
$result = $prodDetail->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $result['name'] ?></title>
    <link rel="stylesheet" href="../assets/styles/reset.css">
</head>

<body>

</body>

</html>