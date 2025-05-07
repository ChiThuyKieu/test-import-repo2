<?php include_once('../config.php');?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="orderhistory.css">
    <link rel="stylesheet" href="orderhistory_reponsive.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap"
          rel="stylesheet">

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
<!-- Mobile & Tablet -->
<div class="mobile-header">
    <input type="checkbox" name="" id="menu-checkbox" class="menu-checkbox" hidden>
    <label for="menu-checkbox" class="menu-overlay"></label>
    <div class="menu-drawer">
        <img src="../assets/IMG_VID/LOGO/LOGO.PNG" alt="Logo">

        <div class="option">
            <div class="item"><a href="#!">SALE</a></div>
            <div class="item"><a href="#!">NEW</a></div>
            <div class="item"><a href="#!">PRODUCT</a></div>
            <div class="item">
                <ul>
                    BRAND
                    <li><a href="#!">ADIDAS</a></li>
                    <li><a href="#!">NIKE</a></li>
                    <li><a href="#!">YEEZY</a></li>
                    <li><a href="#!">VANS</a></li>
                    <li><a href="#!">BALENCIAGA</a></li>
                </ul>
            </div>
            <div class="item"><a href="#!">MALE</a></div>
            <div class="item"><a href="#!">FEMALE</a></div>
        </div>
    </div>
</div>

<!-- PC -->
<div class="box_top">
    <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
</div>

<div>
    <img class="logo_position" src="../assets/IMG_VID/LOGO/LOGO.PNG" alt="Logo">
    <div class="arrange_textbox">
        <!-- <p>SALES</p>
    <p>NEW PRODUCT</p>
    <p>BRAND</p>
    <p>MALE</p>
    <p>FEMALE</p> -->
        <ul class="menu">
            <li><a href="#!">SALES</a></li>
            <li><a href="#!">NEW PRODUCT</a></li>
            <li>
                <a href="#!">BRAND</a>
                <ul class="sub-menu">
                    <ul>
                        <li><a href="#!">ADIDAS</a></li>
                        <li><a href="#!">NIKE</a></li>
                        <li><a href="#!">YEEZY</a></li>
                        <li><a href="#!">VANS</a></li>
                        <li><a href="#!">BALENCIAGA</a></li>
                    </ul>
                </ul>
            </li>
            <li><a href="#!">MALE</a></li>
            <li><a href="#!">FEMALE</a></li>
        </ul>
    </div>
    <form action="user/product-result_of_searching/result_1(no user).html">
        <div class="searchbox_wrapper">
            <input type="text" class="searchbox" placeholder="SEARCH">
            <img class="search-icon" src="../assets/IMG_VID/icon/search.png" alt="search icon">
        </div>
    </form>
    <a href="../pages/bag.php"><img class="bag_position" src="../assets/IMG_VID/icon/gio_hang.png" alt="bag"></a>

    <?php
    if ($id == NULL) {
        ?>
        <a href="../pages/signin.php" style="text-decoration: none;">
            <p class="signin_button">SIGN IN</p>
            <img class="user_position" src="../assets/IMG_VID/icon/user.png" alt="user_img">
        </a> <?php
    } else { ?>
        <a href="../userpage/userpage.php">
            <p class="user_name"><?= $_SESSION['username'] ?></p>
            <?php
            if ($_SESSION['image_url'] == NULL || $_SESSION['image_url'] == "") {
                ?><img class="user_position" src="../assets/IMG_VID/icon/user2.png" alt="user_img"><?php
            } else {
                ?><img style="border-radius: 50%; border: 0.17vw solid#6b6b6b;"
                       class="user_position" src="<?= $_SESSION['image_url'] ?>" alt="user_img"><?php
            }
            ?>
        </a>
    <?php }
    ?>

    <label for="menu-checkbox"><img class="option-mobile_position" src="user/assets/IMG_VID/icon/baque.png"
                                    alt="option"></label>
</div>

<div class="box_top2"></div>

<div class="title">ORDER HISTORY</div>
<div class="orderhistory_table">
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>ORDER DATE</th>
            <th>DELIVERY DATE</th>
            <th>QUANTITY</th>
            <th>ADDRESS</th>
            <th>TOTAL</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>0501112401</td>
            <td>01/11/2024</td>
            <td>07/11/2024</td>
            <td>05</td>
            <td>101 NGUYEN VAN CU, WARD 3, DISTRICT 5, HCM CITY</td>
            <td>$10000</td>
        </tr>
        <tr>
            <td>0130102403</td>
            <td>30/10/2024</td>
            <td>03/11/2024</td>
            <td>01</td>
            <td>101 NGUYEN VAN CU, WARD 3, DISTRICT 5, HCM CITY</td>
            <td>$1200</td>
        </tr>
        <tr>
            <td>0329102411</td>
            <td>29/10/2024</td>
            <td>02/11/2024</td>
            <td>03</td>
            <td>101 NGUYEN VAN CU, WARD 3, DISTRICT 5, HCM CITY</td>
            <td>$5000</td>
        </tr>
        <tr>
            <td>0420102405</td>
            <td>20/10/2024</td>
            <td>25/10/2024</td>
            <td>04</td>
            <td>101 NGUYEN VAN CU, WARD 3, DISTRICT 5, HCM CITY</td>
            <td>$6000</td>
        </tr>
        <tr>
            <td>0319102412</td>
            <td>19/10/2024</td>
            <td>22/10/2024</td>
            <td>03</td>
            <td>101 NGUYEN VAN CU, WARD 3, DISTRICT 5, HCM CITY</td>
            <td>$5500</td>
        </tr>
        </tbody>
    </table>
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