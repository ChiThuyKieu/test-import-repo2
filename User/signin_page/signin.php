<?php
    include_once("../config.php");
    $thongbao = "";

    if(isset($_POST['submit'])){
        $username = $_POST['username'];
        $password = $_POST['password'];
        $checkvar = $conn->query("SELECT * FROM `customer_account` WHERE `username` = '".$conn->real_escape_string($username)."'")->fetch_array();
        if($username == "" || $password == ""){
            $thongbao = "Please fill in all fields!";
        } elseif (preg_match('/[^a-zA-Z0-9]/', $username)) {
            $thongbao = "Username must not contain special characters!";
        } elseif (empty($checkvar)){
            $thongbao = "Username is unavailable!";
        } elseif (!password_verify($password, $checkvar['password'])){
            $thongbao = "Password is wrong!";
        } else {
            $_SESSION['id'] = $checkvar['id'];
            $_SESSION['username'] = $checkvar['username'];

            echo '<script> location.href = "../../index.php" </script>';
        }
    }
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="signin.css">
    <link rel="stylesheet" href="signin_reponsive.css">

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

    <div class="box_top">
        <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
    </div>

    <div class="background">
        <img src="../IMG_VID/IMG/1.jpeg" alt="background">
    </div>
    <a href="../../index.html">
        <div class="logo_top">
            <img src="../IMG_VID/LOGO/white logo.PNG" alt="logo_top">
            <p>STORE</p>
        </div>
    </a>


    <form class="signin_table" method="POST">
        <p><span class="title"><b>SIGN IN</b></span></p>

        <!-- Đặt thông báo trong một div riêng biệt -->
        <?php if ($thongbao != "") { ?>
            <div style="z-index: 2 ;position: absolute; margin-top: 7vw; top: 0; color: red;"><?= $thongbao ?></div>
        <?php } ?>

        <input type="username" class="infor_box in1" placeholder="USERNAME" id="username" name="username">
        <input type="password" class="infor_box in2" placeholder="PASSWORD" id="password" name="password">
        <a href="../signup_page/signup.php" style="text-decoration: none;">
            <div><u>SIGN UP</u></div>
        </a>
        <button class="signin_button" type="submit" id="submit" name="submit">SIGN IN</button>
    </div>

    <div class="icon_tag">
        <img src="../IMG_VID/LOGO/white logo.PNG" alt="icon_tag">
    </div>




    <div class="option_bottom">
        <div class="text_bottom">
            <div class="text1">
                <span>BRAND</span>
                <p>ADIDAS</p>
                <p>NIKE</p>
                <p>YEEZY</p>
                <p>VANS</p>
                <p>BALENCIAGA</p>
            </div>

            <div class="text2">
                <span>ABOUT US</span>
                <p>OVERVIEW</p>
                <p>HISTORY</p>
                <p>FOUNDERS</p>
                <p>OBJECTIVES</p>
            </div>

            <div class="text3">
                <span>HELP</span>
                <p>PAY</p>
                <p>DELIVERY</p>
                <p>RETURN</p>
                <p>OTHER</p>
            </div>

            <div class="text4">
                <span>CONTACT US</span>
                <p>HOTLINE</p>
                <p>FACEBOOK</p>
                <p>INSTAGRAM</p>
            </div>
        </div>

    </div>

    <div class="copyright">
        <p>© 2024 HSH STORE</p>
    </div>



</body>

</html>