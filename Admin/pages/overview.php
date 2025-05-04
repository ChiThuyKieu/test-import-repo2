<?php
    include "../includes/admin-check.php";
    include "../includes/connect.php";
    global $conn;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store Overview</title>

    <!-- favicon -->
    <link rel="apple-touch-icon" sizes="57x57" href="../../favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../favicon/apple-icon-60x60.png">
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
    <!--reset css-->
    <link rel="stylesheet" href="../assets/styles/reset.css">
    <!-- font jetbrains -->
    <link rel="stylesheet" href="../../assets/fonts/stylesheet.css">
    <!--styles -->
    <link rel="stylesheet" href="../assets/styles/common.css">
    <link rel="stylesheet" href="../assets/styles/overview.css">
</head>

<body>
    <!-- Header Tablet & Mobile -->
    <div class="nav-small">
        <label for="menu-checkbox" class="toggle-menu">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                <!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                <path fill="currentColor"
                    d="M0 96C0 78.3 14.3 64 32 64l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 128C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32L32 448c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z" />
            </svg>
        </label>
        <div class="sidebar__logo">
            <a href="">
                <img src="/admin/assets/images/logo/LOGO WHITE BACKGROUND.PNG" alt="logo">
                <p>HSH Store</p>
            </a>
        </div>
        <div class="sidebar__account">
            <!-- <img src="../assets/images/icon/admin_icon.png" alt="admin_icon">
            <p>Nguyen Van A</p> -->

        </div>
    </div>
    <!-- Menu Tablet & Mobile -->
    <div class="mobile-header">
        <input type="checkbox" name="" id="menu-checkbox" class="menu-checkbox" hidden>
        <label for="menu-checkbox" class="menu-overlay"></label>
        <div class="menu-drawer">
            <div class="sidebar__logo">
                <a href="">
                    <img src="../../assets/logo/circle_white.png" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='overview.php'">
                        <img src="../assets/images/icon/overview_icon.png" alt="overview_icon">
                        <p>Overview</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='customer.php'">
                        <img src="../assets/images/icon/customer_icon.png" alt="customer_icon">
                        <p>Customer</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='product.php'">
                        <img src="../assets/images/icon/product_icon.png" alt="product_icon">
                        <p>Product</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='order.php'">
                        <img src="../assets/images/icon/order_icon.png" alt="order_icon">
                        <p>Order</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='statistic.php'">
                        <img src="../assets/images/icon/statistic_icon.png" alt="statistic_icon">
                        <p>Statistic</p>
                    </button>
                </div>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="../assets/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-sub-menu">
                            <li><a href="sub_pages/profile.html">Profile</a></li>
                            <li><a href="/admin/index.html">Log out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- PC -->
    <div class="Container">
        <nav class="sidebar">
            <div class="sidebar__logo">
                <a href="">
                    <img src="../../assets/logo/circle_white.png" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <a href="overview.php" class="button-option">
                        <img src="../assets/images/icon/overview_icon.png" alt="overview_icon">
                        <span>Overview</span>
                    </a>
                </div>
                <div class="itemTab">
                    <a href="customer.php" class="button-option">
                        <img src="../assets/images/icon/customer_icon.png" alt="customer_icon">
                        <span>Customer</span>
                    </a>
                </div>
                <div class="itemTab">
                    <a href="product.php" class="button-option">
                        <img src="../assets/images/icon/product_icon.png" alt="product_icon">
                        <span>Product</span>
                    </a>
                </div>
                <div class="itemTab">
                    <a href="order.php" class="button-option">
                        <img src="../assets/images/icon/order_icon.png" alt="order_icon">
                        <span>Order</span>
                    </a>
                </div>
                <div class="itemTab">
                    <a href="statistic.php" class="button-option">
                        <img src="../assets/images/icon/statistic_icon.png" alt="statistic_icon">
                        <span>Statistic</span>
                    </a>
                </div>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="../assets/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-menu--group-redirect">
                            <li><a href="sub-page/detail-admin.php">Detail</a></li>
                            <li>
                                <form action="" method="post">
                                    <button name="log-out">log out</button>
                                </form>
                                <?php
                                if(isset($_POST['log-out'])) {
                                    session_destroy();
                                    echo '<script>window.location.href = "../index.php";</script>';
                                    exit();
                                }
                                ?>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="content">
            <div class="item">
                <?php
                    echo '<h2 class="title">Amount Customer </h2>';
                    echo '<p class="amount">';
                    $amountCustomer = $conn->query("SELECT COUNT(*) AS amount FROM customers_account");
                    $amountCustomerRow = $amountCustomer->fetch_assoc();
                    echo $amountCustomerRow['amount'] . '</p>';
                ?>
            </div>
        </div>
    </div>
</body>

</html>