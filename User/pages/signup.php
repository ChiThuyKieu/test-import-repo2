<?php
//Bao Loi
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once('../config.php');
$thongbao = "";
global $conn;
if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, strip_tags($_POST['username']));
    $password = mysqli_real_escape_string($conn, strip_tags($_POST['password']));
    $repassword = mysqli_real_escape_string($conn, strip_tags($_POST['repassword']));
    $email = mysqli_real_escape_string($conn, strip_tags($_POST['email']));

    $dodai_username = strlen($username);
    $dodai_password = strlen($password);

    $checkusername = $conn->query("SELECT * FROM `customer_accounts` WHERE  `username` = '$username'");
    $checkemail = $conn->query("SELECT * FROM `customer_accounts` WHERE `email` = '$email'");

    if (empty($username) || empty($password) || empty($repassword) || empty($email)) {
        $thongbao = "Please fill in all fields!";
    } elseif ($password !== $repassword) {
        $thongbao = "Passwords do not match!";
    } elseif ($dodai_username < 6) {
        $thongbao = "Username must be longer than 5 characters!";
    } elseif ($dodai_password < 6) {
        $thongbao = "Password must be longer than 5 characters!";
    } elseif (preg_match('/[^a-zA-Z0-9]/', $username)) {
        $thongbao = "Username must not contain special characters!";
    } elseif ($checkusername->num_rows != 0) {
        $thongbao = "Username is unavailable!";
    } elseif ($checkemail->num_rows != 0) {
        $thongbao = "Email is unavailable!";
    } else {
        // Mã hóa mật khẩu sau khi kiểm tra hợp lệ
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Thêm vào database
        $thongtin = $conn->query("INSERT INTO `customer_accounts` (`username`, `password`, `email`) VALUES ('$username', '$hashed_password', '$email')");

        if ($thongtin) {
            $_SESSION['username'] = $username;
            $id_recent = $conn->insert_id; // Lấy ID vừa insert vào bảng `customer_accounts`
            $conn->query("INSERT INTO `customer_info_details` (`customer_account_id`) VALUES ('$id_recent')");


            $thongbao = "Registration successful!";
            echo '<script> location.href = "signin.php" </script>';
        } else {
            $thongbao = "Registration failed!";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!--    <link rel="stylesheet" href="../assets/styles/signup.css">-->
    <link rel="stylesheet" href="../assets/styles/responsive/signup_reponsive.css">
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
        <source src="../assets/IMG_VID/VID/Nike%20Air%20Max..%20Nike%20JP%20(2).mp4" type="video/mp4">
        <!-- Fallback to image if video doesn't load -->
        <img src="../assets/IMG_VID/IMG/1.jpeg" alt="background">
    </video>
</div>

<a href="../../index.php" class="logo">
    <img src="../assets/IMG_VID/LOGO/white%20logo.PNG" alt="Logo" class="logo__image">
</a>

<form class="auth-form" method="POST">
    <h2 class="auth-form__title">SIGN UP</h2>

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

    <div class="auth-form__group">
        <input type="password" class="auth-form__input" placeholder="CONFIRM PASSWORD" id="repassword"
               name="repassword">
    </div>

    <div class="auth-form__group">
        <input type="email" class="auth-form__input" placeholder="EMAIL" id="email" name="email">
    </div>

    <a href="signin.php" class="auth-form__link">Already have an account</a>

    <button class="auth-form__button btn-red" type="submit" id="submit" name="submit">SIGN UP</button>
</form>

<div class="footer-logo">
    <img src="../assets/IMG_VID/LOGO/white%20logo.PNG" alt="Footer Logo" class="footer-logo__image">
</div>
</body>
</html>