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

// Get order ID from URL parameter
$orderId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($orderId <= 0) {
    echo "Invalid order ID";
    exit;
}

// Function to get order details
function getOrderDetails($orderId)
{
    global $pdo;

    $sql = "SELECT 
                o.id,
                o.order_date,
                o.total_amount,
                o.status,
                c.first_name,
                c.last_name,
                c.phone
            FROM 
                orders o
            JOIN 
                customer_info_details c ON o.customer_account_id = c.id
            WHERE 
                o.id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$orderId]);
    return $stmt->fetch();
}

// Function to get order items
function getOrderItems($orderId)
{
    global $pdo;

    $sql = "SELECT 
                oi.product_id,
                oi.quantity,
                oi.price,
                o.payment_method,
                (oi.quantity * oi.price) as subtotal,
                p.name,
                p.brand,
                CONCAT('../../../assets/shoes-img/', pi.image_url) AS image_url
            FROM 
                order_items oi
            JOIN 
                products p ON oi.product_id = p.id
            LEFT JOIN 
                product_images pi ON p.id = pi.product_id
            Join orders o on oi.order_id = o.id
            WHERE 
                oi.order_id = ?
            GROUP BY 
                oi.product_id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$orderId]);
    return $stmt->fetchAll();
}

// Get data
$order = getOrderDetails($orderId);
$orderItems = getOrderItems($orderId);

// Check if order exists
if (!$order) {
    echo "Order not found";
    exit;
}

// Format date for display
$formattedDate = date('d/m/Y', strtotime($order['order_date']));

// Calculate order summary
$totalItems = 0;
$subtotal = 0;
foreach ($orderItems as $item) {
    $totalItems += $item['quantity'];
    $subtotal += $item['subtotal'];
    $paymentMethod = $item['payment_method'];
}

$statusColors = [
    'Pending' => '#FFC107',
    'Processing' => '#3498DB',
    'Shipped' => '#2ECC71',
    'Delivered' => '#27AE60',
    'Cancelled' => '#E74C3C'
];

// Normalize status for comparison (case-insensitive)
$normalizedStatus = ucfirst(strtolower($order['status']));
$statusColor = isset($statusColors[$normalizedStatus]) ? $statusColors[$normalizedStatus] : '#6C757D';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #<?php echo $orderId; ?> Details - HSH Store</title>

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
          crossorigin="anonymous" referrerpolicy="no-referrer"/>

    <link rel="stylesheet" href="../assets/styles/reset.css">
    <!-- font jetbrains -->
    <link rel="stylesheet" href="../../assets/fonts/stylesheet.css">
    <link rel="stylesheet" href="../assets/styles/statistic.css">
    <link rel="stylesheet" href="../assets/responsive/mobile-tablet-responsive.css">
    <link rel="stylesheet" href="../assets/responsive/statistic-responsive.css">

    <style>
        .order-detail-container {
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin: 20px auto;
            max-width: 1200px;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .order-id {
            font-size: 24px;
            font-weight: bold;
        }

        .order-date {
            font-size: 14px;
            color: #666;
        }

        .order-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
            color: white;
            display: inline-block;
        }

        .order-summary {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .customer-info,
        .order-info {
            flex-basis: 48%;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .info-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        .info-row {
            display: flex;
            margin-bottom: 8px;
        }

        .info-label {
            flex-basis: 30%;
            font-weight: 500;
            color: #666;
        }

        .info-value {
            flex-basis: 70%;
        }

        .order-items {
            margin-top: 30px;
        }

        .items-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table th,
        .items-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .items-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            color: #000;
        }

        .items-table tr:last-child td {
            border-bottom: none;
        }

        .product-cell {
            display: flex;
            align-items: center;
        }

        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            margin-right: 15px;
            border-radius: 4px;
        }

        .product-info {
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-weight: 500;
            margin-bottom: 5px;
        }

        .product-brand {
            color: #666;
            font-size: 14px;
        }

        .price-cell,
        .quantity-cell,
        .subtotal-cell {
            font-weight: 500;
        }

        .subtotal-cell {
            color: #e53935;
        }

        .order-totals {
            margin-top: 30px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #ddd;
        }

        .total-row:last-child {
            border-bottom: none;
            padding-top: 15px;
            margin-top: 5px;
            border-top: 2px solid #ddd;
        }

        .total-label {
            font-weight: 500;
        }

        .final-total {
            font-size: 20px;
            font-weight: bold;
            color: #e53935;
        }

        .actions {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn i {
            margin-right: 8px;
        }

        .btn-primary {
            background-color: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .btn-secondary {
            background-color: #f1f1f1;
            color: #333;
        }

        .btn-secondary:hover {
            background-color: #e0e0e0;
        }

        .btn-print {
            background-color: #2ecc71;
            color: white;
        }

        .btn-print:hover {
            background-color: #27ae60;
        }

        .update-status {
            margin-top: 15px;
        }

        .update-status form {
            display: flex;
            gap: 10px;
        }

        .update-status select {
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .update-status button {
            padding: 8px 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .update-status button:hover {
            background-color: #2980b9;
        }

        @media (max-width: 768px) {
            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .customer-info,
            .order-info {
                flex-basis: 100%;
                margin-bottom: 15px;
            }

            .items-table {
                width: 100%;
                border-collapse: collapse;
            }

            .items-table th, .items-table td {
                padding: 12px 15px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }

            .items-table th {
                background-color: #f2f2f2;
                font-weight: bold;
                color: #000;
            }

            .items-table tr:last-child td {
                border-bottom: none;
            }

            .product-cell {
                flex-direction: column;
                align-items: flex-start;
            }

            .product-image {
                margin-bottom: 10px;
            }

            .items-table {
                display: block;
                overflow-x: auto;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }

        @media print {
            .actions, nav, .container__sidebar, .update-status {
                display: none;
            }

            .order-detail-container {
                box-shadow: none;
                margin: 0;
                padding: 0;
            }

            body {
                background-color: white;
            }

            .order-header, .order-summary, .order-items, .order-totals {
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>
<div class="container__content">
    <div class="order-detail-container">
        <div class="order-header">
            <div>
                <div class="order-id">Order #<?php echo $order['id']; ?></div>
                <div class="order-date"><?php echo $formattedDate; ?></div>
            </div>
            <div class="order-status" style="background-color: <?php echo $statusColor; ?>">
                <?php echo $normalizedStatus; ?>
            </div>
        </div>

        <div class="order-summary">
            <div class="customer-info">
                <div class="info-title">Customer Information</div>
                <div class="info-row">
                    <div class="info-label">Name:</div>
                    <div class="info-value">
                        <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></div>
                </div>

                <div class="info-row">
                    <div class="info-label">Phone:</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['phone']); ?></div>
                </div>
            </div>

            <div class="order-info">
                <div class="info-title">Order Information</div>
                <div class="info-row">
                    <div class="info-label">Order ID:</div>
                    <div class="info-value">#<?php echo $order['id']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Date:</div>
                    <div class="info-value"><?php echo $formattedDate; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status:</div>
                    <div class="info-value">
                        <span class="order-status" style="background-color: <?php echo $statusColor; ?>; font-size: 12px; padding: 3px 8px;">
                            <?php echo $normalizedStatus; ?>
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Payment method:</div>
                    <div class="info-value"><?php echo $paymentMethod ; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Total Items:</div>
                    <div class="info-value"><?php echo $totalItems; ?></div>
                </div>
                
                <div class="update-status">
                    <form action="" method="POST">
                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                        <select name="order_status">
                            <?php
                            $statusList = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
                            foreach ($statusList as $statusOption) {
                                $selected = (strtolower($order['status']) == $statusOption) ? 'selected' : '';
                                echo '<option value="' . $statusOption . '" ' . $selected . '>' . ucfirst($statusOption) . '</option>';
                            }
                            ?>
                        </select>
                        <button type="submit">Update Status</button>
                    </form>
                </div>
            </div>
        </div>

        <?php
        // Update order status
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['order_status'])) {
            $updateOrderId = intval($_POST['order_id']);
            $status = $_POST['order_status'];

            try {
                $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
                $stmt->execute([$status, $updateOrderId]);
                
                // Redirect to refresh the page
                echo '<script>window.location.href = window.location.pathname + "?id=' . $updateOrderId . '";</script>';
                exit();
            } catch (PDOException $e) {
                echo '<div class="error-message">Error updating status: ' . $e->getMessage() . '</div>';
            }
        }
        ?>

        <div class="order-items">
            <div class="items-title">Order Items</div>
            <table class="items-table">
                <thead>
                <tr>
                    <th>Product</th>
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($orderItems as $item): ?>
                    <tr>
                        <td>
                            <div class="product-cell">
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>"
                                     alt="<?php echo htmlspecialchars($item['name']); ?>" class="product-image">
                                <div class="product-info">
                                    <div class="product-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                    <div class="product-brand"><?php echo htmlspecialchars($item['brand']); ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="price-cell">$<?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                        <td class="quantity-cell"><?php echo $item['quantity']; ?></td>
                        <td class="subtotal-cell">$<?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="order-totals">
            <div class="total-row">
                <div class="total-label">Subtotal</div>
                <div class="total-value">$<?php echo number_format($subtotal, 0, ',', '.'); ?></div>
            </div>
            <div class="total-row">
                <div class="total-label">Shipping Fee</div>
                <div class="total-value">$0</div>
            </div>
            <div class="total-row">
                <div class="total-label">Discount</div>
                <div class="total-value">$0</div>
            </div>
            <div class="total-row">
                <div class="total-label">Total</div>
                <div class="total-value final-total">
                    $<?php echo number_format($order['total_amount'], 0, ',', '.'); ?>
                </div>
            </div>
        </div>

        <div class="actions">
            <a href="../order.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to orders
            </a>
            <button onclick="printOrder()" class="btn btn-print">
                <i class="fas fa-print"></i> Print Order
            </button>
        </div>
    </div>
</div>

<script>
    // Print function
    function printOrder() {
        window.print();
    }
</script>
</body>

</html>