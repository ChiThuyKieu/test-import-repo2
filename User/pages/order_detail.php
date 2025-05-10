<?php
session_start();
$return_to = isset($_SESSION['return_to']) ? $_SESSION['return_to'] : 'orderhistory.php'; // Mặc định quay về orderhistory

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once("../config.php");

// Lấy ID đơn hàng từ URL
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Xử lý hủy đơn hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    // Kiểm tra trạng thái đơn hàng
    $order_query = $conn->prepare("SELECT status FROM orders WHERE id = ?");
    $order_query->bind_param("i", $order_id);
    $order_query->execute();
    $order_result = $order_query->get_result();
    $order = $order_result->fetch_assoc();

    if ($order && in_array(strtolower($order['status']), ['pending', 'processing'])) {
        // Lấy danh sách sản phẩm trong đơn hàng
        $items_query = $conn->prepare("
            SELECT product_id, quantity 
            FROM order_items 
            WHERE order_id = ?
        ");
        $items_query->bind_param("i", $order_id);
        $items_query->execute();
        $items_result = $items_query->get_result();

        // Cộng lại số lượng sản phẩm vào kho
        while ($item = $items_result->fetch_assoc()) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];

            $update_query = $conn->prepare("
                UPDATE products 
                SET quantity_received = quantity_received + ? 
                WHERE id = ?
            ");
            $update_query->bind_param("ii", $quantity, $product_id);
            $update_query->execute();
        }

        // Xóa đơn hàng khỏi bảng orders
        $delete_order_query = $conn->prepare("DELETE FROM orders WHERE id = ?");
        $delete_order_query->bind_param("i", $order_id);
        $delete_order_query->execute();

        // Xóa các sản phẩm liên quan khỏi bảng order_items
        $delete_items_query = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
        $delete_items_query->bind_param("i", $order_id);
        $delete_items_query->execute();

        // Chuyển hướng về trang trước với thông báo
        $_SESSION['cancel_success'] = "Order has been cancelled successfully.";
        header("Location: $return_to");
        exit;
    } else {
        $_SESSION['cancel_error'] = "Order cannot be cancelled.";
        header("Location: order_detail.php?order_id=$order_id");
        exit;
    }
}

// Truy vấn thông tin đơn hàng
$order_query = $conn->prepare("
    SELECT 
        o.id, 
        o.name AS recipient_name, 
        o.phone, 
        o.order_date, 
        o.total_amount, 
        o.status, 
        o.shipping_address, 
        o.payment_method
    FROM orders o
    WHERE o.id = ?
");
$order_query->bind_param("i", $order_id);
$order_query->execute();
$order_result = $order_query->get_result();
$order = $order_result->fetch_assoc();

// Truy vấn danh sách sản phẩm trong đơn hàng
$items_query = $conn->prepare("
    SELECT 
        p.id AS product_id,
        p.name AS product_name, 
        pi.image_url, 
        oi.size, 
        oi.quantity, 
        oi.price
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN product_images pi ON p.id = pi.product_id
    WHERE oi.order_id = ?
    GROUP BY p.id, oi.size
");
$items_query->bind_param("i", $order_id);
$items_query->execute();
$items_result = $items_query->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assets/styles/userpage.css">
    <link rel="stylesheet" href="details_reponsive.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap"
          rel="stylesheet">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>

    <link rel="apple-touch-icon" sizes="57x57" href="../../assets/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../faviconfavicon/apple-icon-60x60.png">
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
    <script>
        function confirmCancel() {
            const confirmation = confirm("Are you sure you want to cancel this order?");
            if (confirmation) {
                document.getElementById("cancelOrderForm").submit();
            }
        }
    </script>
</head>

<body>
    <div class="box_top">
        <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
    </div>

    <a href="../../index.php" class="container_logo">
        <img class="logo_position" src="../assets/IMG_VID/LOGO/white%20logo.PNG" alt="Logo">
    </a>
    <div class="container_detail">
        <div class="title">ORDER DETAIL</div>
        <div class="info_and_products">
            <div class="info_section">
                <div class="order_info">
                    <h2>Order Information</h2>
                    <p><strong>Order ID:</strong> <?= htmlspecialchars($order['id']) ?></p>
                    <p><strong>Order Date:</strong> <?= htmlspecialchars($order['order_date']) ?></p>
                    <p><strong>Delivery
                            Date:</strong> <?= $order['status'] === 'Delivered' ? htmlspecialchars(date('Y-m-d', strtotime($order['order_date'] . ' + 10 days'))) : 'Soon' ?>
                    </p>
                    <p><strong>Status:</strong> <?= htmlspecialchars($order['status']) ?></p>
                    <p><strong>Total:</strong> $<?= htmlspecialchars($order['total_amount']) ?></p>
                    <p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
                </div>

                <div class="recipient_info">
                    <h2>Recipient Information</h2>
                    <p><strong>Name:</strong> <?= htmlspecialchars($order['recipient_name']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                    <p><strong>Address:</strong> <?= htmlspecialchars($order['shipping_address']) ?></p>
                </div>
            </div>

            <!-- Danh sách sản phẩm -->
            <div class="product_list">
                <h2>PRODUCTS</h2>
                <?php while ($item = $items_result->fetch_assoc()): ?>
                    <div class="product_item">
                        <img src="../../assets/shoes-img/<?= htmlspecialchars($item['image_url']) ?>"
                            alt="<?= htmlspecialchars($item['product_name']) ?>">
                        <div class="product_details">
                            <p><u><?= htmlspecialchars($item['product_name']) ?></u></p>
                            <p><strong>Size:</strong> <?= htmlspecialchars($item['size']) ?>,
                                <strong>Quantity:</strong> <?= htmlspecialchars($item['quantity']) ?></p>
                            <p><strong>Price:</strong> $<?= htmlspecialchars($item['price']) ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        </div>
            <?php if (isset($_SESSION['cancel_success'])): ?>
                <div class="success_message"><?= htmlspecialchars($_SESSION['cancel_success']) ?></div>
                <?php unset($_SESSION['cancel_success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['cancel_error'])): ?>
                <div class="error_message"><?= htmlspecialchars($_SESSION['cancel_error']) ?></div>
                <?php unset($_SESSION['cancel_error']); ?>
            <?php endif; ?>

            <?php if (in_array(strtolower($order['status']), ['pending', 'processing'])): ?>
                <form method="POST" id="cancelOrderForm">
                    <input type="hidden" name="cancel_order" value="1">
                    <button type="button" class="cancel_button" onclick="confirmCancel()">CANCEL ORDER</button>
                </form>
            <?php endif; ?>
            <a href="<?= htmlspecialchars($return_to) ?>">
                <div class="back_button">BACK TO MENU</div>
            </a>
        </div>
    </div>
</body>

</html>