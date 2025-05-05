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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />


    <!--reset css-->
    <link rel="stylesheet" href="../assets/styles/reset.css">
    <!-- font jetbrains -->
    <link rel="stylesheet" href="../../assets/fonts/stylesheet.css">
    <!--styles -->
    <link rel="stylesheet" href="../assets/styles/common.css">
    <link rel="stylesheet" href="../assets/styles/statistic.css">
</head>

<body>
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
                        <img src="../assets/images/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-menu--group-redirect">
                            <li><a href="sub-page/detail-admin.php">Detail</a></li>
                            <li>
                                <form action="" method="post">
                                    <button name="log-out">log out</button>
                                </form>
                                <?php
                            if (isset($_POST['log-out'])) {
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

        </div>
</body>

</html>