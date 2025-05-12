<?php
include "../includes/admin-check.php";
include "../includes/connect.php";
global $conn;

// Truy vấn doanh thu theo ngày, chỉ tính các đơn hàng có trạng thái "delivered"
$revenueQuery = $conn->query("SELECT DATE(order_date) AS order_date, SUM(total_amount) AS revenue 
                              FROM orders 
                              WHERE status = 'delivered' 
                              GROUP BY DATE(order_date)");
$revenueData = [];
while ($row = $revenueQuery->fetch_assoc()) {
    $revenueData[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store Overview</title>

    <!-- favicon -->
    <link rel="apple-touch-icon" sizes="57x57" href="../../assets/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../assets/favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="../../assets/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="../../assets/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="../../assets/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="../../assets/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="../../assets/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="../../assets/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="../../assets/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="../../assets/favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../../assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="../../assets/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../../assets/favicon/favicon-16x16.png">
    <link rel="manifest" href="../../assets/favicon/manifest.json">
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
    <script>
        (function () {
            const theme = localStorage.getItem('theme');
            if (theme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
    </script>

</head>

<body>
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
            <?php
            $userId = (int)$_SESSION['admin_id']; // Ép kiểu để an toàn
            $stmt = $conn->query("SELECT username FROM admin_accounts WHERE id = $userId");
            $row = $stmt->fetch_assoc();
            $stmt->close();


            echo '<p class="account-name">' . $row['username'] . '</p>';
            echo '
                <form class="account-action" action="" method="post">
                    <button name="log-out">log out</button>
                </form>';

            if (isset($_POST['log-out'])) {
                session_destroy();
                echo '<script>window.location.href = "../index.php";</script>';
                exit();
            }
            ?>
        </div>
    </nav>
    <div class="content">
        <div class="toolbar">
            <h1 class="heading1">Overview</h1>
        </div>
        <div class="content__overview">
            <div class="item">
                <?php
                echo '<h2 class="title">Amount Customer </h2>';
                echo '<p class="amount">';
                $amountCustomer = $conn->query("SELECT COUNT(*) AS amount FROM customer_accounts");
                $amountCustomerRow = $amountCustomer->fetch_assoc();
                echo $amountCustomerRow['amount'] . '</p>';
                ?>
            </div>
            <div class="item">
                <?php
                // Số lượng đơn hàng
                echo '<h2 class="title">Amount Orders</h2>';
                echo '<p class="amount">';
                $amountOrders = $conn->query("SELECT COUNT(*) AS amount FROM orders");
                $amountOrdersRow = $amountOrders->fetch_assoc();
                echo $amountOrdersRow['amount'] . '</p>';
                ?>
            </div>
            <div class="item">
                <?php
                // Số lượng sản phẩm
                echo '<h2 class="title">Amount Products</h2>';
                echo '<p class="amount">';
                $amountProducts = $conn->query("SELECT COUNT(*) AS amount FROM products");
                $amountProductsRow = $amountProducts->fetch_assoc();
                echo $amountProductsRow['amount'] . '</p>';
                ?>
            </div>
        </div>
        <div class="content__overview">
            <canvas id="revenueChart" width="400" height="200"></canvas>
        </div>
    </div>
</div>
<script src="../assets/script/darkmode.js"></script>
</body>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const revenueData = <?php echo json_encode($revenueData); ?>;

    const labels = revenueData.map(item => item.order_date); // Ngày
    const data = revenueData.map(item => item.revenue); // Doanh thu

    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line', // Loại biểu đồ (line, bar, etc.)
        data: {
            labels: labels,
            datasets: [{
                label: 'Revenue',
                data: data,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Revenue Over Time'
                }
            }
        }
    });
</script>
</html>