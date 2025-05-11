<?php
global $conn;
include '../includes/connect.php';
include '../includes/admin-check.php'
?>
<?php
$host = 'localhost';
$db = 'shoe_store';
$user = 'root';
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

function getTopCustomers($startDate = null, $endDate = null)
{
    global $pdo;

    // Base SQL query without date filters
    $sql = "SELECT
            c.id,
            c.first_name,
            c.last_name,
            c.phone,
            SUM(o.total_amount) as total_purchase
            FROM customer_info_details c
            JOIN orders o ON c.id = o.customer_account_id	
            WHERE o.status = 'Delivered'";
    
    // Add date filter if provided
    if ($startDate && $endDate) {
        $sql .= " AND o.order_date BETWEEN ? AND ?";
        $params = [$startDate, $endDate];
    } else {
        $params = [];
    }
    
    // Complete the SQL query
    $sql .= " GROUP BY c.id, c.first_name, c.last_name, c.phone
              ORDER BY total_purchase DESC
              LIMIT 5";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to get orders of a customer (only Delivered orders)
function getCustomerOrders($customerId, $startDate = null, $endDate = null)
{
    global $pdo;

    // Base SQL query
    $sql = "SELECT 
                o.id,
                o.order_date,
                o.total_amount as total_amount,
                o.status
            FROM 
                orders o
                JOIN order_items oi ON o.id = oi.order_id
            WHERE 
                o.customer_account_id = ? AND o.status = 'Delivered'
                GROUP BY o.id, o.order_date, o.total_amount, o.status";
    
    // Add date filter if provided
    if ($startDate && $endDate) {
        $sql .= " AND o.order_date BETWEEN ? AND ?";
        $params = [$customerId, $startDate, $endDate];
    } else {
        $params = [$customerId];
    }
    
    // Complete the SQL
    $sql .= " ORDER BY o.order_date DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Handle filter when user clicks "Filter" button
$startDate = $endDate = $errorMsg = "";
$showResults = true; // Changed to true by default to show results on page load
$topCustomers = [];

// Initialize with default values (all time data)
$topCustomers = getTopCustomers();
foreach ($topCustomers as $key => $customer) {
    $topCustomers[$key]['orders'] = getCustomerOrders($customer['id']);
}

// When form is submitted, apply date filters
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['filter'])) {
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];

    if (empty($startDate)) {
        $errorMsg = "Please select a start date.";
    } elseif (empty($endDate)) {
        $errorMsg = "Please select an end date.";
    } elseif (strtotime($startDate) > strtotime($endDate)) {
        $errorMsg = "Start date cannot be greater than end date.";
    } else {
        $topCustomers = getTopCustomers($startDate, $endDate);
        foreach ($topCustomers as $key => $customer) {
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
            <h1>Statistics</h1>
            </div>
            <div class="container-statistic" >
                <div class="tab" >
                    <div class="title"  >
                        <h5>5 customers with the highest delivered purchase volume</h5>
                    </div>
                    <form class="form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                        <div class="date-group">
                            <label for="startDate">From:</label>
                            <input type="date" id="startDate" name="startDate" value="<?php echo $startDate; ?>">
                                <span><i class="fa-solid fa-arrow-right"></i></span>
                            <label for="endDate">To:</label>
                            <input type="date" id="endDate" name="endDate" value="<?php echo $endDate; ?>">

                            <button class="filter-btn center-filter-btn" type="submit" name="filter">
                                <i class="fa-solid fa-filter"></i> Filter
                            </button>
                        </div>
                    </form>
                    <?php if (!empty($errorMsg)): ?>
                    <div class="error"><?php echo $errorMsg; ?></div>
                    <?php endif; ?>

                    <?php if ($showResults): ?>
                    <?php if (!empty($startDate) && !empty($endDate)): ?>
                    <h2 class="heading-date">Statistics from <?php echo date('d/m/Y', strtotime($startDate)); ?> to
                        <?php echo date('d/m/Y', strtotime($endDate)); ?></h2>
                    <?php else: ?>
                    <h2 class="heading-date">Statistics for all time</h2>
                    <?php endif; ?>

                    <?php if (empty($topCustomers)): ?>
                    <p>No delivered orders found.</p>
                    <?php else: ?>
                </div>
                <div class="table-statis">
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
                                    <strong>First Name:</strong>
                                    <?php echo htmlspecialchars($customer['first_name']); ?><br>
                                    <strong>Last Name:</strong>
                                    <?php echo htmlspecialchars($customer['last_name']); ?><br>
                                    <strong>Phone:</strong> <?php echo htmlspecialchars($customer['phone']); ?>
                                </td>
                                <td colspan="5"><strong>Order List </strong></td>
                            </tr>

                            <?php foreach ($customer['orders'] as $order): ?>
                            <tr class="order-detail">
                                <td><?php echo htmlspecialchars($order['id']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($order['order_date'])); ?></td>
                                <td>$<?php echo number_format($order['total_amount'], 0, ',', '.'); ?> </td>
                                <td><?php echo htmlspecialchars($order['status']); ?></td>
                                <td><a href="sub-page/order-detail.php?id=<?php echo $order['id']; ?>"
                                        target="_blank">View
                                        details</a></td>
                            </tr>
                            <?php endforeach; ?>

                            <tr class="total-row">
                                <td colspan="4">Total</td>
                                <td>$<?php echo number_format($customer['total_purchase'], 0, ',', '.'); ?></td>
                                <td colspan="2"></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>