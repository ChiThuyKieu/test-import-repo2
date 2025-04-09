<?php
$host = 'localhost';
$db ='shoe_store';
$user ='root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}
 
function getTopCustomers($startDate, $endDate)
{
    global $pdo;

    $sql = "SELECT
            c.id ,
            c.first_name,
            c.last_name,
            c.phone,
            SUM(o.total_amount) as total_purchase
            FROM customers c
            JOIN orders o ON c.id = o.customer_id
            WHERE o.order_date BETWEEN ? AND ?
            GROUP BY c.id, c.first_name, c.last_name, c.phone
            ORDER BY total_purchase DESC
            LIMIT 5";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$startDate, $endDate]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to get orders of a customer within a time period
function getCustomerOrders($customerId, $startDate, $endDate){
    global $pdo;

    $sql = "SELECT 
                 id,
                order_date,
                total_amount,
                status
            FROM 
                orders
            WHERE 
                customer_id = ? AND
                order_date BETWEEN ? AND ?
            ORDER BY 
                order_date DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$customerId, $startDate, $endDate]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Handle filter when user clicks "Filter" button
$startDate = $endDate = $errorMsg = "";
$showResults = false;
$topCustomers = [];

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];

    if(empty($startDate)){
        $errorMsg = "Please select a start date.";
    } elseif (empty($endDate)) {
        $errorMsg = "Please select an end date.";
    } 
    elseif (strtotime($startDate) > strtotime($endDate)) {
        $errorMsg = "Start date cannot be greater than end date.";
    } else {
        $topCustomers = getTopCustomers($startDate, $endDate);
        $showResults = true;
        foreach ($topCustomers as $key => $customer){
            $topCustomers[$key]['orders'] = getCustomerOrders($customer['id'], $startDate, $endDate);
        }
    }
}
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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/sgu-coursework-web/Admin/assest/fonts/stylesheet.css">
    <link rel="stylesheet" href="/sgu-coursework-web/Admin/assest/styles/reset.css">
    <link rel="stylesheet" href="/sgu-coursework-web/Admin/assest/styles/style_04_statistic.css">
    <link rel="stylesheet" href="/sgu-coursework-web/Admin/assest/responsive/01_mobile_tablet_responsive.css">
    <link rel="stylesheet" href="/sgu-coursework-web/Admin/assest/responsive/statistic_responsive.css">
</head>

<body>
    <!-- Header Tablet & Mobile -->
    <div class="nav-small">
        <label for="menu-checkbox" class="toggle-menu">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                <path fill="currentColor"
                    d="M0 96C0 78.3 14.3 64 32 64l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 128C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32L32 448c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z" />
            </svg>
        </label>
        <div class="sidebar__logo">
            <a href="">
                <img src="/sgu-coursework-web/Admin/assest/images/logo/LOGO WHITE BACKGROUND.PNG" alt="logo">
                <p>HSH Store</p>
            </a>
        </div>
        <div class="sidebar__account">
            <!-- Account info here -->
        </div>
    </div>
    
    <!-- Menu Tablet & Mobile -->
    <div class="mobile-header">
        <input type="checkbox" name="" id="menu-checkbox" class="menu-checkbox" hidden>
        <label for="menu-checkbox" class="menu-overlay"></label>
        <div class="menu-drawer">
            <div class="sidebar__logo">
                <a href="">
                    <img src="/sgu-coursework-web/Admin/assest/images/logo/cirlce_white.PNG" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/1_overview.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/overview_icon.png" alt="overview_icon">
                        <p>Overview</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/2_customer.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/customer_icon.png" alt="customer_icon">
                        <p>Customer</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/3_product.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/product_icon.png" alt="product_icon">
                        <p>Product</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/4_order.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/order_icon.png" alt="order_icon">
                        <p>Order</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/5_statistic.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/statistic_icon.png" alt="statistic_icon">
                        <p>Statistic</p>
                    </button>
                </div>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-sub-menu">
                            <li><a href="sub_pages/1_1_profile.html">Profile</a></li>
                            <li><a href="/sgu-coursework-web/Admin/index.php">Log out</a></li>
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
                    <img src="/sgu-coursework-web/Admin/assest/images/logo/cirlce_white.PNG" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/1_overview.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/overview_icon.png" alt="overview_icon">
                        <p>Overview</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/2_customer.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/customer_icon.png" alt="customer_icon">
                        <p>Customer</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/3_product.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/product_icon.png" alt="product_icon">
                        <p>Product</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/4_order.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/order_icon.png" alt="order_icon">
                        <p>Order</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/5_statistic.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/statistic_icon.png" alt="statistic_icon">
                        <p>Statistic</p>
                    </button>
                </div>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-sub-menu">
                            <li><a href="sub_pages/1_1_profile.html">Profile</a></li>
                            <li><a href="/sgu-coursework-web/Admin/index.php">Log out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="container__content">
            <div class="container-statistic">
                <div class="tab" style="display:inline-block;">
                    <div class="title" style="text-align: center; margin-bottom: 20px;">
                        <h1>Statistics of 5 customers with the highest purchase volume in the selected period</h1><br>
                    </div>
                    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                        <div class="date-group">
                            <label for="startDate">From:</label>
                            <input type="date" id="startDate" name="startDate" value="<?php echo $startDate; ?>" required>
                        </div>
                        <div class="date-group">
                            <label for="endDate">To:</label>
                            <input type="date" id="endDate" name="endDate" value="<?php echo $endDate; ?>" required>
                        </div>
                        <button class="filter-btn center-filter-btn" type="submit" name="filter">
                            <i class="fa-solid fa-filter"></i> Filter
                        </button>
                    </form>

                    <?php if (!empty($errorMsg)): ?>
                        <div class="error"><?php echo $errorMsg; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($showResults): ?>
                        <h2>Statistics from <?php echo date('d/m/Y', strtotime($startDate)); ?> to <?php echo date('d/m/Y', strtotime($endDate)); ?></h2>
                        
                        <?php if (empty($topCustomers)): ?>
                            <p>No statistics data in this time period.</p>
                        <?php else: ?>
                            <table>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Customer Information</th>
                                        <th>Order ID</th>
                                        <th>Order Date</th>
                                        <th>Total Amount</th>
                                        <th>Status</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $counter = 1;
                                    foreach ($topCustomers as $customer): 
                                        $rowspan = count($customer['orders']) + 1; // +1 for total row
                                    ?>
                                        <tr class="customer-header">
                                            <td rowspan="<?php echo $rowspan; ?>"><?php echo $counter++; ?></td>
                                            <td rowspan="<?php echo $rowspan; ?>">
                                                <strong>First Name:</strong> <?php echo htmlspecialchars($customer['first_name']); ?><br>
                                                <strong>Last Name:</strong> <?php echo htmlspecialchars($customer['last_name']); ?><br>
                                                <strong>Phone:</strong> <?php echo htmlspecialchars($customer['phone']); ?>
                                            </td>
                                            <td colspan="5"><strong>Order List</strong></td>
                                        </tr>
                                        
                                        <?php foreach ($customer['orders'] as $order): ?>
                                            <tr class="order-detail">
                                                <td><?php echo htmlspecialchars($order['id']); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($order['order_date'])); ?></td>
                                                <td><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</td>
                                                <td><?php echo htmlspecialchars($order['status']); ?></td>
                                                <td><a href="order-detail.php?id=<?php echo $order['id']; ?>" target="_blank">View details</a></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        
                                        <tr class="total-row">
                                            <td colspan="3">Total</td>
                                            <td><?php echo number_format($customer['total_purchase'], 0, ',', '.'); ?> đ</td>
                                            <td colspan="2"></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                
                <!-- Rest of the content structure remains the same -->
                <div class="MH-detail">
                    <!-- Sales statistics content -->
                </div>
            </div>

            <!-- Modal section remains the same -->
        </div>
    </div>
</body>
</html>