
<?php
    //Bao Loi
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    include_once ('../config.php');
    $thongbao = "";

    if (isset($_POST['submit'])) {
        $username = mysqli_real_escape_string($conn, strip_tags($_POST['username']));
        $password = mysqli_real_escape_string($conn, strip_tags($_POST['password']));
        $repassword = mysqli_real_escape_string($conn, strip_tags($_POST['repassword']));
        $email = mysqli_real_escape_string($conn, strip_tags($_POST['email']));
    
        $dodai_username = strlen($username);
        $dodai_password = strlen($password);

        $checkusername = $conn->query("SELECT * FROM `customer_account` WHERE  `username` = '$username'");
        $checkemail = $conn->query("SELECT * FROM `customer_account` WHERE `email` = '$email'");
        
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
        } elseif ($checkusername -> num_rows != 0){
            $thongbao = "Username is unavailable!";
        } elseif ($checkemail -> num_rows != 0){
            $thongbao = "Email is unavailable!";
        }
        else {
            // Mã hóa mật khẩu sau khi kiểm tra hợp lệ
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
            // Thêm vào database
            $thongtin = $conn->query("INSERT INTO `customer_account` (`username`, `password`, `email`,`time`) VALUES ('$username', '$hashed_password', '$email','$time')");
    
            if ($thongtin) {
                $_SESSION['username'] = $username;
                $id_recent = $conn->insert_id; // Lấy ID vừa insert vào bảng `customer_account`
                $conn->query("INSERT INTO `customers_info_detail` (`id`) VALUES ('$id_recent')");



                $thongbao = "Registration successful!";
                echo '<script> location.href = "../signin_page/signin.php" </script>';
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
    <link rel="stylesheet" href="signup.css">
    <link rel="stylesheet" href="signup_reponsive.css">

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
    <a href="../../index.php">
        <div class="logo_top">
            <img src="../IMG_VID/LOGO/white logo.PNG" alt="logo_top">
            <p>STORE</p>
        </div>
    </a>

    <form class="signup_table" method="POST">
        <p><span class="title"><b>SIGN UP</b></span></p>

        <!-- Đặt thông báo trong một div riêng biệt -->
        <?php if ($thongbao != "") { ?>
            <div style="z-index: 2 ;position: absolute; margin-top: 7vw; top: 0; color: red;"><?= $thongbao ?></div>
        <?php } ?>
        
        <div>
            <input type="username" class="infor_box in1" placeholder="USERNAME" id="username" name="username" > 
        </div>
        <div>
            <input type="password" class="infor_box in2" placeholder="PASSWORD" id="password" name="password">
        </div>
        <div>
            <input type="password" class="infor_box in3" placeholder="CONFIRM PASSWORD" id="repassword" name="repassword">
        </div>
        <div>
            <input type="email" class="infor_box in4" placeholder="EMAIL" id="email" name="email"> 
        </div>
        <a href="../signin_page/signin.php"><u>Already have an account</u></a>
        <button class="signup_button" type="submit" id="submit" name="submit">SIGN UP</button>
    </form>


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