<?php
global $conn;
include '../includes/connect.php';
include '../includes/admin-check.php';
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
            <form class="filter" method="GET">
                <!-- lọc theo tình trạng đơn hàng -->
                <div>
                    <label for="filter-status"></label>
                    <select id="filter-status" class="form-select" name="status">
                        <option selected value="All">All</option>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="delivered">Delivered</option>
                        <option value="shipped">Shipped</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <!-- lọc theo khoảng thời gian giao hàng-->
                <div class="filter-date-range">
                    <label for="from_date"></label>
                    <input type="date" name="from_date" id="from_date">
                    <label for="to_date"></label>
                    <input type="date" class="form-control" name="to_date" id="to_date">
                </div>
                <!-- lọc theo địa điểm giao hàng-->
                <div class="filter-location">
                    <label for="filter-location"></label>
                    <input type="text" id="filter-location" class="form-control" name="address"
                           placeholder="Search by address...">
                </div>
                <button type="submit">Filter</button>
            </form>
        </div>
        <div class="list-order">
            <?php
            // Nhận dữ liệu lọc từ URL
            $status = $_GET['status'] ?? 'All';
            $from_date = $_GET['from_date'] ?? '';
            $to_date = $_GET['to_date'] ?? '';
            $address = $_GET['address'] ?? '';
            $sql = "SELECT *, o.id as orderid, o.status as order_status,d.subtotal as total , c.phone as phonee 
        FROM orders o 
        JOIN customers_info_detail c ON o.customer_id = c.id
        Join order_items d ON o.id = d.order_id
        WHERE 1";

$params = [];
$types = "";
$name = [];
$phonee=[];


if ($status !== 'All') {
    $sql .= " AND o.status = ?";
    $params[] = $status;
    $types .= "s";
}
if (!empty($from_date) && !empty($to_date)) {
    $sql .= " AND o.order_date BETWEEN ? AND ?";
    $params[] = $from_date;
    $params[] = $to_date;
    $types .= "ss";
}
if (!empty($address)) {
    $sql .= " AND o.shipping_address LIKE ?";
    $params[] = "%$address%";
    $types .= "s";
}

// Chuẩn bị và bind
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Lỗi prepare: " . $conn->error);
}

if (!empty($params)) {
    // bind_param chỉ chấp nhận biến rời, không phải mảng → dùng unpack (...)
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

            // In bảng
            echo '
                <table class="table-order">
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Order Date</th>
                        <th>Shipping Address</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>';
            while ($row = $result->fetch_assoc()) {
                if (empty($row['name'])) {
                    $name = $row['first_name'] . ' ' . $row['last_name'];
                    $phonee = $row['phone'];
                }
                else{
                    $name =$row['name'];
                    $phonee = $row['phonee'];
                }
           
                echo '
                    <tr>
                    <td>' .$name. '</td>
                    <td>' . $phonee . '</td>
                    <td>' . $row['order_date'] . '</td>
                    <td>' . $row['shipping_address'] . '</td>
                    <td>$ ' . $row['total'] . '</td>
                    <td>
                        <form action="order.php" method="POST">
                            <input type="hidden" name="id" value="' . $row['orderid'] . '">
                            <select name="status" onchange="this.form.submit()">
                                <option selected value="' . $row['order_status'] . '">' . $row['order_status'] . '</option>';
                // in ra các option còn lại
                $allStatus = ['pending', 'processing', 'delivered', 'shipped', 'cancelled'];
                $otherStatus = array_filter($allStatus, function ($value) use ($row) {
                    return $value !== $row['order_status'];
                });
                foreach ($otherStatus as $value) {
                    echo '<option value="' . $value . '">' . $value . '</option>';
                }
                echo '
                            </select>
                        </form>
                    </td>
                </tr>
                ';
            }
            echo '</table>';
            // Đóng kết nối
            
            // cập nhật trạng thái order
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['status'])) {
                $orderId = intval($_POST['id']);
                $status = $_POST['status'];
            
                // Cập nhật đơn hàng
                $conn = new mysqli("localhost", "root", "", "shoe_store"); // đảm bảo bạn có kết nối lại nếu đã đóng
                $conn->query("UPDATE orders SET status = '$status' WHERE id = $orderId");
                $conn->close();
                // Reload lại trang và giữ nguyên các filter
                $query = $_SERVER['QUERY_STRING'];
                echo '<script>window.location.href = window.location.pathname + "?" + "' . $query . '";</script>';
                exit();
            }
            
                exit();
               
            ?>
        </div>
    </div>
</div>
</body>

</html>