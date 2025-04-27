<?php
global $conn;
include '../includes/connect.php';
include '../includes/admin-check.php'
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store Order</title>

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
    <link rel="stylesheet" href="../assets/styles/order.css">
</head>

<body>
<!-- PC -->
<div class="container">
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
        <div class="toolbar">
            <h1>Order Management</h1>
            <form class="filter">
                <!-- lọc theo tình trạng đơn hàng -->
                <div>
                    <select id="filter-status" class="form-select" name="status">
                        <option selected value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="delivered">Delivered</option>
                        <option value="shipped">Shipped</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <!-- lọc theo khoảng thời gian giao hàng-->
                <div class="fiter-date-range">
                    <input type="date" name="from_date" id="from_date">
                    <input type="date" class="form-control" name="to_date" id="to_date">
                </div>

                <!-- lọc theo địa điểm giao hàng-->
                <div class="filter-location">
                    <input type="text" class="form-control" name="address" placeholder="Search by address...">
                </div>
                <button type="submit">Filter</button>
        </div>
        <div class="list-order">
            <?php
            $result = $conn->query("SELECT * FROM orders");
            echo '
                    <table class="table-order">
                        <tr>
                            <th>Name</th>
                            <th>Date</th>
                            <th>Shipping Address</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                ';
            while ($row = $result->fetch_assoc()) {
                echo <<< HTML
                <tr>
                <td>{$row['customer_id']}</td>
                <td>{$row['order_date']}</td>
                <td>{$row['shipping_address']}</td>
                <td>{$row['total_amount']}</td>
                <td>
                    <select name="" id="">
                        <option selected value="{$row['status']}"> {$row['status']}</option>
HTML;
                //lấy các trạng thái khác của tình trạng đơn hàng hiện tại
                $allStatus = ['pending', 'processing', 'delivered', 'shipped', 'cancelled'];
                $otherStatus = array_filter($allStatus, function ($value) use ($row) {
                    return $value !== $row['status'];
                });
                foreach ($otherStatus as $value) {
                    echo '<option value="' . $value . '"> ' . $value . '</option>';
                };
                echo '
                        </select>
                    </td>
                </tr>
                ';
            }
            echo '</table>';
            ?>
        </div>
    </div>
</div>
</body>

</html>