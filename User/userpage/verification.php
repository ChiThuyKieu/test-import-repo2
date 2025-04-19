<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
    include_once("../config.php");

    $id = isset($_SESSION['id']) ? $_SESSION['id'] : "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $code = $_POST['verification_code'];

        if ($code === "123456") { // Mã PIN đúng
            // Xóa thông tin thẻ tạm thời sau khi xác thực thành công
            unset($_SESSION['pending_card_id']);

            // Chuyển hướng về trang trước đó
            $redirect = $_SESSION['return_to'] ?? 'payment(cards).php';
            unset($_SESSION['return_to']); // Xóa session sau khi dùng
            header("Location: " . $redirect);
            exit;
        } else {
            $error = "Incorrect verification code!";
        }
    }
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="userpage.css">
    <link rel="stylesheet" href="userpage_reponsive.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap" rel="stylesheet">
    


    <script src="https://kit.fontawesome.com/644818b674.js" crossorigin="anonymous"></script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store</title>

    <link rel="apple-touch-icon" sizes="57x57" href="../../favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../favicon../../favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="../../favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="../../favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="../../favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="../../favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="../../favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="../../favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="../../favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="../../favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../../favicon/../../favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="../../favicon/../../favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../../favicon/../../favicon-16x16.png">
    <link rel="manifest" href="../../favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="../../../favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
</head>

<body>

    <div class="box_top">
        <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
    </div>


    <div class="container">
        <div class="menu">
            <a href="../../index.php">
                <div class="logo">
                    <img src="../IMG_VID/LOGO/CIRCLE LOGO.PNG" alt="">
                    <p>HSH STORE</p>
                </div>
            </a>

            <form method="POST">
                <a href="userpage.php" class="danhmuc" name="profile">PROFILE</a>
                <a href="historyorder.php" class="danhmuc" name="history">HISTORY ORDER</a>
                <a href="payment(cards).php" class="danhmuc" name="payment">PAYMENT METHOD</a>
                <a href="setting.php" class="danhmuc" name="setting">ACCOUNT SETTING</a>
            </form>
            <form action="logout.php" method="POST" id="logout">
                    <button class="danhmuc" id="logout-button">LOG OUT</button>
            </form>

        </div>


        
        <div class="verification_container">
            <div class="verification_table">
                <p>VERIFICATION</p>
                <p>WE HAVE SENT A VERIFICATION CODE TO YOUR PHONE NUMBER.</p>

                <form method="POST" class="type_enter" action="">
                    <div class="enter_code">
                        ENTER CODE:
                        <input type="text" name="verification_code" placeholder="OTP" required maxlength="6">
                    </div>

                    <button type="submit" class="complete_button">COMPLETE</button>
                </form>

                <?php if (isset($error)): ?>
                    <p style="color:red;"><?php echo $error; ?></p>
                <?php endif; ?>
            </div>
        </div>

    </div>
        
        

        

    </div>
</html>


