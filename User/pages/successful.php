<?php include_once("../config.php");
    $_SESSION['return_to'] = '../../index.php'; 
    $order_id = isset($_SESSION['order_id']) ? $_SESSION['order_id'] : null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assets/styles/userpage.css">
    <link rel="stylesheet" href="../assets/styles/responsive/verification_reponsive.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap"
        rel="stylesheet">
    <script src="https://kit.fontawesome.com/644818b674.js" crossorigin="anonymous"></script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store</title>

    <link rel="apple-touch-icon" sizes="57x57" href="../../assets/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../favicon../../favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="../../assets/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="../../assets/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="../../assets/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="../../assets/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="../../assets/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="../../assets/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="../../assets/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="../../assets/favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../../assets/favicon/../../favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="../../assets/favicon/../../favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../../assets/favicon/../../favicon-16x16.png">
    <link rel="manifest" href="../../assets/favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="../../../favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
</head>

<body>

    <div class="box_top">
        <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
    </div>


    <div class="container_sucessful">
        <div class="menu">
            <a href="../../index.php">
                <div class="logo">
                    <img src="../assets/IMG_VID/LOGO/CIRCLE LOGO.PNG" alt="">
                    <p>HSH STORE</p>
                </div>
            </a>

            <form method="POST">
                <a href="userpage.php" class="danhmuc" name="profile">PROFILE</a>
                <a href="orderhistory.php" class="danhmuc" name="history">HISTORY ORDER</a>
                <a href="payment(cards).php" class="danhmuc" name="payment">PAYMENT METHOD</a>
                <a href="setting.php" class="danhmuc" name="setting">ACCOUNT SETTING</a>
            </form>
            <form action="logout.php" method="POST" id="logout">
                <button class="danhmuc" id="logout-button">LOG OUT</button>
            </form>

        </div>
    

        <div class="details2">
            <div class="successful_table">
                <div class="circle">
                    <i class="fa-solid fa-check"></i>
                </div>
                <p>SUCCESS</p>
            </div>

            <a href="../../index.php">
                <div class="back_button_successful">BACK TO HOME</div>
            </a>
            <a href="order_detail.php?order_id=<?= htmlspecialchars($order_id) ?>">
                <div class="view_successful">VIEW ORDER DETAILS</div>
            </a>
        </div>
    </div>


    
</body>

</html>
