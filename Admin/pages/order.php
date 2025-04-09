<?php
// Kết nối đến database
$host= 'localhost';
$db='shoe_store';
$user='root';
$pass='';
$charset='utf8mb4';
$dsn="mysql:host=$host;dbname=$db;charset=$charset";
$options=[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
];
try {
    $pdo=new PDO($dsn,$user,$pass,$options);
} catch (PDOException $e) {
    echo "Connection failed: ".$e->getMessage();
    exit;
}

$sql = "SELECT * FROM orders";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$order_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Xử lý cập nhật trạng thái đơn hàng
if (isset($_POST['update_status'])){
    $order_id = $_POST['order_id'];
    $status =$_POST['status'];
   $sql= "UPDATE orders SET status =? WHERE id =?";
   $stmt =$pdo->prepare($sql);
    if ($stmt->execute([$status, $order_id])){
        echo "<script>alert('Trạng thái đơn hàng đã cập nhật!'); window.location.href='4_order.php';</script>";
    }
    else{
        echo "<script>alert('Lỗi cập nhật đơn hàng!');</script>";
    }
}
// Lọc đơn hàng
$filter_query ="SELECT o.id as order_id, o.customer_id as id_cus, o.order_date, o.status as order_status, o.total_amount, o.shipping_address, c.first_name, c.last_name 
 FROM orders o 
LEFT JOIN customers c ON o.customer_id = c.id WHERE 1=1";
$params =[];
if (!empty($_GET['status']))
{
    $filter_query .=" AND o.status = ?";
    $params[] = $_GET['status'];

}
if (!empty($_GET['from_date']) && !empty($_GET['to_date'])){
    $filter_query .=" AND order_date BETWEEN ? AND ?";
    $params[]= $_GET['from_date'];
    $params[]= $_GET['to_date'];
}
else if (!empty($_GET['from_date'])){
    $filter_query .=" AND order_date = ?";
    $params[]= $_GET['from_date'];
}
if (!empty($_GET['address']))
{
    $filter_query .=" AND shipping_address LIKE ? ";
    $params[]= "%".$_GET['address']."%";
}
$stmt = $pdo->prepare($filter_query);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);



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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="../assets/styles/reset.css">
    <link rel="stylesheet" href="../assets/styles/order.css">
    <link rel="stylesheet" href="../assets/responsive/mobile-tablet-responsive.css">
    <link rel="stylesheet" href="../assets/responsive/order-responsive.css">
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
                    <img src="/admin/assets/images/logo/cirlce_white.PNG" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/overview.php'">
                        <img src="/admin/assets/images/icon/overview_icon.png" alt="overview_icon">
                        <p>Overview</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/customer.php'">
                        <img src="/admin/assets/images/icon/customer_icon.png" alt="customer_icon">
                        <p>Customer</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/product.php'">
                        <img src="/admin/assets/images/icon/product_icon.png" alt="product_icon">
                        <p>Product</p>
                    </button>
                </div>
            </div>
            <div class="itemTab">
                <button class="button-16" onclick="window.location.href='/admin/pages/order.php'">
                    <img src="/admin/assets/images/icon/order_icon.png" alt="order_icon">
                    <p>Order</p>
                </button>
            </div>
            <div class="itemTab">
                <button class="button-16" onclick="window.location.href='/admin/pages/statistic.php'">
                    <img src="/admin/assets/images/icon/statistic_icon.png" alt="statistic_icon">
                    <p>Statistic</p>
                </button>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="/admin/assets/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-sub-menu">
                            <li><a href="sub_pages/1_1_profile.html">Profile</a></li>
                            <li><a href="/admin/index.html">Log out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- PC -->
    <div class="Container">
        <nav class="container__sidebar">
            <div class="sidebar__logo">
                <a href="">
                    <img src="/admin/assets/images/logo/cirlce_white.PNG" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/overview.php'">
                        <img src="/admin/assets/images/icon/overview_icon.png" alt="overview_icon">
                        <p>Overview</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/customer.php'">
                        <img src="/admin/assets/images/icon/customer_icon.png" alt="customer_icon">
                        <p>Customer</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/product.php'">
                        <img src="/admin/assets/images/icon/product_icon.png" alt="product_icon">
                        <p>Product</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/order.php'">
                        <img src="/admin/assets/images/icon/order_icon.png" alt="order_icon">
                        <p>Order</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/statistic.php'">
                        <img src="/admin/assets/images/icon/statistic_icon.png" alt="statistic_icon">
                        <p>Statistic</p>
                    </button>
                </div>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="/admin/assets/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-menu--group-redirect">
                            <li><a href="#!">Detail</a></li>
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
        <!-- Cập nhật trạng thái -->
        <div class="card mb-4" style="margin-left: 12%; padding: 20px; font-size: 24px;">
            <div class="card-header bg-primary text-white">Update order</div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-6" style="height: 50px;">
                        <select class="form-select" name="order_id" required>
                            <option value="">-- Select order --</option>
                            <?php foreach ($orders as $order) { ?>
                            <option value="<?php echo $order['order_id']; ?>">
                                ĐH#<?php echo $order['order_id']; ?> - KH#<?php echo $order['id_cus']; ?>
                                (<?php echo $order['order_status']; ?>)
                            </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="status">
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="delivered">Delivered</option>
                            <option value="shipped">Shipped</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-2" style="margin-top: 5px;">
                        <button type="submit" name="update_status" class="btn btn-success w-100">Update</button>
                    </div>
                </form>
            </div>
            <!-- Bộ lọc -->
            <div class="card mb-4" style="padding: 20px; font-size: 24px;">
                <div class="card-header bg-secondary text-white">Filter orders</div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <select class="form-select" name="status">
                                <option value="">-- Status --</option>
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="delivered">Delivered</option>
                                <option value="shipped">Shipped</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="from_date" class="form-label">From -></label>
                            <input type="date" class="form-control" name="from_date" id="from_date">
                        </div>
                        <div class="col-md-3">
                            <label for="to_date" class="form-label">To</label>
                            <input type="date" class="form-control" name="to_date" id="to_date">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <input type="text" class="form-control" name="address" placeholder="Search by address...">
                        </div>
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- bảng hóa đơn -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">Invoice table</div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light" style="font-weight: bold; text-align: center;">
                            <tr>
                                <th>Invoice id</th>
                                <th>Customer id</th>
                                <th>Customer name</th>
                                <th>Date of booking</th>
                                <th>Status</th>
                                <th>Price</th>
                                <th>Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order) { ?>
                            <tr>
                                <td><?php echo $order['order_id']; ?></td>
                                <td><?php echo $order['id_cus']; ?></td>
                                <td><?php echo $order['last_name']. $order['first_name']; ?></td>
                                <td><?php echo $order['order_date']; ?></td>
                                <td><?php echo $order['order_status']; ?></td>
                                <td>$<?php echo number_format($order['total_amount'], 0, ',', '.') ; ?></td>
                                <td><?php echo $order['shipping_address']; ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</body>

</html>