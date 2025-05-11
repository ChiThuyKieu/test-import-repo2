<?php
include_once("../config.php");
global $conn;
$thongbao = "";
$prod_id = $_GET['id_prod'] ?? NULL;

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $checkvar = $conn->query("SELECT * FROM `customer_accounts` WHERE `username` = '" . $conn->real_escape_string($username) . "'")->fetch_array();
    if ($username == "" || $password == "") {
        $thongbao = "Please fill in all fields!";
    } elseif (preg_match('/[^a-zA-Z0-9]/', $username)) {
        $thongbao = "Username must not contain special characters!";
    } elseif (empty($checkvar)) {
        $thongbao = "Username is unavailable!";
    } elseif (!password_verify($password, $checkvar['password'])) {
        $thongbao = "Password is wrong!";
    } else {
        $_SESSION['id'] = $checkvar['id'];
        $_SESSION['username'] = $checkvar['username'];


        if (isset($_GET['id_prod'])) {
            echo '<script> location.href = "detail-product.php?id=' . $prod_id . '" </script>';
        } else {
            echo '<script> location.href = "../../index.php" </script>';
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!--    <link rel="stylesheet" href="../assets/styles/signin.css">-->
    <!--    <link rel="stylesheet" href="../assets/styles/responsive/signin_reponsive.css">-->
    <link rel="stylesheet" href="../assets/styles/signin-signup.css">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap"
          rel="stylesheet">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store</title>

    <link rel="apple-touch-icon" sizes="57x57" href="../../favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../faviconfavicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="../../favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="../../favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="../../favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="../../favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="../../favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="../../favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="../../favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="../../favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../../favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="../../favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../../favicon/favicon-16x16.png">
    <link rel="manifest" href="../../favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="../../favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
</head>
<body>
<div class="auth-background">
    <video class="auth-background__video" autoplay loop muted playsinline>
        <source src="../assets/IMG_VID/VID/Nike%20Air%20Max..%20Nike%20JP.mp4" type="video/mp4">
        <!-- Fallback to image if video doesn't load -->
        <img src="../assets/IMG_VID/IMG/1.jpeg" alt="background">
    </video>
</div>

<a href="../../index.php" class="logo">
    <img src="../assets/IMG_VID/LOGO/white%20logo.PNG" alt="Logo" class="logo__image">
</a>

<form class="auth-form" method="POST">
    <h2 class="auth-form__title">SIGN IN</h2>

    <!-- PHP error message -->
    <?php if ($thongbao != "") { ?>
        <div class="auth-form__error"><?= $thongbao ?></div>
    <?php } ?>

    <div class="auth-form__group">
        <input type="text" class="auth-form__input" placeholder="USERNAME" id="username" name="username">
    </div>

    <div class="auth-form__group">
        <input type="password" class="auth-form__input" placeholder="PASSWORD" id="password" name="password">
    </div>

    <a href="signup.php" class="auth-form__link">SIGN UP</a>

    <button class="auth-form__button btn-blue" type="submit" id="submit" name="submit">SIGN IN</button>
</form>
</body>
</html>