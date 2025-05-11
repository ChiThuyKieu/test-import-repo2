<?php
//session_start();
include_once("../config.php");
global $conn;
error_reporting(E_ALL);
ini_set('display_errors', 1);

$id = $_SESSION['id'] ?? "";
$username = "Guest";
$image_url = "../assets/customer_img/icon/user.png"; // Hình ảnh mặc định

// Khởi tạo danh sách sản phẩm được chọn nếu chưa tồn tại
if (!isset($_SESSION['selected_products'])) {
    $_SESSION['selected_products'] = [];
}

// Xử lý tăng/giảm số lượng sản phẩm và chọn/bỏ chọn sản phẩm
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bag_id = isset($_POST['bag_id']) ? intval($_POST['bag_id']) : 0;
    $action = $_POST['action'] ?? '';

    if (!empty($bag_id) && $action === 'delete') {
        // Xóa sản phẩm khỏi bảng `bags`
        $deleteQuery = $conn->prepare("DELETE FROM bags WHERE id = ?");
        $deleteQuery->bind_param("i", $bag_id);
        $deleteQuery->execute();
    }

    // Xử lý tăng/giảm số lượng sản phẩm
    if (!empty($bag_id) && in_array($action, ['increase', 'decrease'])) {
        // Lấy số lượng hiện tại từ bảng `bags` và số lượng tồn kho từ bảng `products`
        $query = $conn->prepare("
            SELECT b.quantity AS cart_quantity, p.quantity_received AS product_quantity 
            FROM bags b 
            JOIN products p ON b.product_id = p.id 
            WHERE b.id = ?
        ");
        $query->bind_param("i", $bag_id);
        $query->execute();
        $result = $query->get_result();
        $row = $result->fetch_assoc();

        if ($row) {
            $current_quantity = intval($row['cart_quantity']);
            $product_quantity = intval($row['product_quantity']);

            // Tăng hoặc giảm số lượng
            if ($action === 'increase' && $current_quantity < $product_quantity) {
                $new_quantity = $current_quantity + 1;
            } elseif ($action === 'decrease' && $current_quantity > 1) {
                $new_quantity = $current_quantity - 1;
            } else {
                $new_quantity = $current_quantity; // Không thay đổi nếu vượt quá giới hạn
            }

            // Cập nhật số lượng trong bảng `bags`
            $updateQuery = $conn->prepare("UPDATE bags SET quantity = ? WHERE id = ?");
            $updateQuery->bind_param("ii", $new_quantity, $bag_id);
            $updateQuery->execute();
        }
    }

    if (isset($_POST['select_action']) && isset($_POST['bag_id'])) {
        $bag_id = intval($_POST['bag_id']);
        $action = $_POST['select_action'];

        if ($action === 'select') {
            // Thêm sản phẩm vào danh sách được chọn
            if (!in_array($bag_id, $_SESSION['selected_products'])) {
                $_SESSION['selected_products'][] = $bag_id;
            }
        } elseif ($action === 'deselect') {
            // Bỏ sản phẩm khỏi danh sách được chọn
            $_SESSION['selected_products'] = array_filter(
                $_SESSION['selected_products'],
                function ($id) use ($bag_id) {
                    return $id !== $bag_id;
                }
            );
        }
    }

    // Chuyển hướng về chính trang này để tránh gửi lại form khi tải lại trang
    header("Location: bag.php");
    exit;
}

// Lấy thông tin người dùng
if (!empty($id)) {
    $query = $conn->query("SELECT u.username, c.image_url FROM customer_accounts u JOIN customer_info_details c ON u.id = c.customer_account_id WHERE u.id = '$id'");
    if ($query && $query->num_rows > 0) {
        $row = $query->fetch_assoc();
        $username = $row['username'] ?? "Guest";
        $image_url = !empty($row['image_url']) ? "../assets/customer_img/" . $row['image_url'] : "../assets/customer_img/icon/user2.png";
    }

    // Lấy dữ liệu giỏ hàng từ bảng `bags` và `products`, kết hợp với bảng `product_images` để lấy hình ảnh
    $cartQuery = $conn->prepare("
    SELECT 
        b.id AS bag_id, 
        p.id AS product_id, 
        p.name AS product_name, 
        p.price, 
        p.discount_price, 
        b.size, 
        b.quantity AS cart_quantity, 
        p.quantity_received AS product_quantity, 
        pi.image_url 
    FROM 
        bags b 
    JOIN 
        products p ON b.product_id = p.id 
    LEFT JOIN 
        product_images pi ON p.id = pi.product_id 
    WHERE 
        b.customer_account_id = ?
    GROUP BY 
        b.id
    ");
    $cartQuery->bind_param("i", $id);
    $cartQuery->execute();
    $cartResult = $cartQuery->get_result();
    $cartItems = $cartResult->fetch_all(MYSQLI_ASSOC);
} else {
    $cartItems = [];
}

// Lấy danh sách sản phẩm được chọn
$selectedProducts = array_filter($cartItems, function ($item) {
    return in_array($item['bag_id'], $_SESSION['selected_products']);
});

// Lưu danh sách sản phẩm được chọn vào session
$_SESSION['checkout_products'] = $selectedProducts;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store</title>

    <link rel="apple-touch-icon" sizes="57x57" href="../../assets/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../assets/faviconfavicon/apple-icon-60x60.png">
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
    <meta name="msapplication-TileImage" content="../../assets/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">

    <link rel="stylesheet" href="../assets/styles/bag.css">
    <link rel="stylesheet" href="../assets/styles/responsive/bag_reponsive.css">
    <link rel="stylesheet" href="../assets/styles/reset.css">
    <link rel="stylesheet" href="../assets/styles/common.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap"
          rel="stylesheet">
</head>

<body>
<div class="header-toolbar">
    <div class="logo">
        <a href="../../index.php">
            <!--            <img class="logo-img" src="../assets/IMG_VID/LOGO/LOGO.PNG" alt="Logo">-->
            Back
        </a>
    </div>
    <div class="slogan">
        <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
    </div>
    <div class="right">
        <div class="bag">
            <a href="bag.php">
                <img class="bag-img" src="../assets/IMG_VID/icon/gio_hang.png" alt="bag">
                <?php
                if ($id == NULL) {
                    echo '<span class="bag-count">0</span>';
                } else {
                    $count = $conn->query('SELECT COUNT(*) AS total FROM bags WHERE customer_account_id = ' . $id);
                    $count_row = $count->fetch_assoc();
                    echo '<span class="bag-count">' . $count_row['total'] . '</span>';
                }
                ?>
            </a>
        </div>
        <div class="login-out">
            <?php
            if ($id == NULL) {
                echo '
                            <a href="signin.php">
                                <p class="signin_button">Sign in</p>
                                <img class="user-img" src="../assets/IMG_VID/icon/user.png" alt="user_img">
                            </a>';
            } else {
                $customer = $conn->query('SELECT * FROM customer_accounts 
                        JOIN customer_info_details 
                        ON customer_accounts.id = customer_info_details.customer_account_id 
                        WHERE customer_accounts.id =' . $id);
                $result = $customer->fetch_assoc();
                echo '
                            <a href="userpage.php">
                            <p class="user_name">' . $result['last_name'] . ' ' . $result['first_name'] . '</p>';

                if ($result['image_url'] == NULL || $result['image_url'] == "") {
                    echo '<img class="user-img" src="../assets/IMG_VID/icon/user2.png" alt="user_img_NULL">';
                } else {
                    echo '<img class="user-img" src="../../assets/customer_images/' . $result['image_url'] . '" alt="user_img_NOT_NULL">';
                }
            }
            echo '</a>';
            ?>
        </div>
    </div>
</div>


<p class="title">YOUR BAG</p>
<div class="container">
    <?php if (empty($cartItems)): ?>
        <p style="font-size: 1.3vw; color: #CB0000;"><b>YOUR BAG IS EMPTY!</b></p>
    <?php else: ?>
        <div class="order_box">
            <?php foreach ($cartItems as $item): ?>
                <div class="box">
                    <img src="../../assets/shoes-img/<?= htmlspecialchars($item['image_url']) ?>" alt="product">
                    <div class="text">
                        <div class="top">
                            <h2><?= htmlspecialchars($item['product_name']) ?></h2>
                            <p class="price">
                                <?php if (!empty($item['discount_price'])): ?>
                                    <span style="text-decoration: line-through;">$<?= number_format($item['price'], 2) ?></span>
                                    <span>$<?= number_format($item['discount_price'], 2) ?></span>
                                <?php else: ?>
                                    $<?= number_format($item['price'], 2) ?>
                                <?php endif; ?>
                            </p>
                            <p class="size">SIZE: EU <?= htmlspecialchars($item['size']) ?></p>
                        </div>
                        <div class="bottom">
                            <?php if ($item['product_quantity'] > 0): ?>
                                <p class="available"><u>Products available</u></p>
                            <?php else: ?>
                                <p class="available" style="color: red;"><u>Product is out of stock</u></p>
                            <?php endif; ?>
                            <div class="quantity_box">
                                <form method="POST" action="bag.php" style="display: inline;">
                                    <input type="hidden" name="bag_id" value="<?= $item['bag_id'] ?>">
                                    <input type="hidden" name="action" value="decrease">
                                    <button type="submit"
                                            class="arrow-left" <?= $item['cart_quantity'] <= 1 ? 'disabled' : '' ?>>&lt;
                                    </button>
                                </form>
                                <p><?= htmlspecialchars($item['cart_quantity']) ?></p>
                                <form method="POST" action="bag.php" style="display: inline;">
                                    <input type="hidden" name="bag_id" value="<?= $item['bag_id'] ?>">
                                    <input type="hidden" name="action" value="increase">
                                    <button type="submit"
                                            class="arrow-right" <?= $item['cart_quantity'] >= $item['product_quantity'] ? 'disabled' : '' ?>>
                                        &gt;
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="tool">
                        <form method="POST" action="bag.php">
                            <input type="hidden" name="bag_id" value="<?= $item['bag_id'] ?>">
                            <input type="hidden" name="select_action"
                                   value="<?= in_array($item['bag_id'], $_SESSION['selected_products']) ? 'deselect' : 'select' ?>">
                            <button type="submit" class="select_button">
                                <div class="<?= in_array($item['bag_id'], $_SESSION['selected_products']) ? 'selected' : '' ?>"></div>
                            </button>
                        </form>
                        <form method="POST" action="bag.php">
                            <input type="hidden" name="bag_id" value="<?= $item['bag_id'] ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="delete_button">
                                <img src="../assets/IMG_VID/icon/trash.png" alt="trash">
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="list">
        <h2><?= count($selectedProducts) ?> SELECTED PRODUCTS</h2>
        <div class="infor">
            <?php foreach ($selectedProducts as $product): ?>
                <div class="start">
                    <div class="quantityinList">
                        <p><?= $product['cart_quantity'] ?></p>
                    </div>
                    <div class="product">
                        <p title="<?= htmlspecialchars($product['product_name']) ?>"><?= htmlspecialchars($product['product_name']) ?></p>
                    </div>
                    <div class="price2">
                        <p>$<?= number_format($product['discount_price'] * $product['cart_quantity'], 2) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="line"></div>
        <div class="total">
            <p>TOTAL</p>
            <p class="price2">
                $<?= number_format(array_reduce($selectedProducts, function ($total, $product) {
                    return $total + ($product['discount_price'] * $product['cart_quantity']);
                }, 0), 2) ?>
            </p>
        </div>
        <?php if (count($selectedProducts) > 0): ?>
            <a href="pay.php">
                <div class="pay_box">
                    <p>PAY NOW</p>
                    <img src="../assets/IMG_VID/icon/mui_ten.png" alt="pay">
                </div>
            </a>
        <?php else: ?>
            <div class="pay_box" style="background-color: #ccc; cursor: not-allowed;">
                <p>PAY NOW</p>
                <img src="../assets/IMG_VID/icon/mui_ten.png" alt="pay">
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- footer -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-column">
            <h3>Resources</h3>
            <ul>
                <li><a href="#">Find A Store</a></li>
                <li><a href="#">Become A Member</a></li>
                <li><a href="#">Running Shoe Finder</a></li>
                <li><a href="#">Send Us Feedback</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Help</h3>
            <ul>
                <li><a href="#">Get Help</a></li>
                <li><a href="#">Order Status</a></li>
                <li><a href="#">Delivery</a></li>
                <li><a href="#">Returns</a></li>
                <li><a href="#">Payment Options</a></li>
                <li><a href="#">Contact Us</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Company</h3>
            <ul>
                <li><a href="#">About Nike</a></li>
                <li><a href="#">News</a></li>
                <li><a href="#">Careers</a></li>
                <li><a href="#">Investors</a></li>
                <li><a href="#">Sustainability</a></li>
                <li><a href="#">Impact</a></li>
                <li><a href="#">Report a Concern</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-copyright">
            © 2025 Nike, Inc. All rights reserved
        </div>

        <div class="footer-links">
            <a href="#">Guides</a>
            <a href="#">Terms of Sale</a>
            <a href="#">Terms of Use</a>
            <a href="#">Nike Privacy Policy</a>
        </div>

        <div class="language-selector">
            <span class="globe-icon">🌐</span>
            <span>Vietnam</span>
        </div>
    </div>
</footer>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const payNowButton = document.querySelector(".pay_box");
        const selectedProductsCount = <?= count($selectedProducts) ?>;

        if (selectedProductsCount === 0) {
            payNowButton.style.backgroundColor = "#ccc";
            payNowButton.style.cursor = "not-allowed";
            payNowButton.onclick = function (e) {
                e.preventDefault(); // Ngăn chặn hành động chuyển trang
                alert("Please select at least one product to proceed to payment.");
            };
        }
    });
</script>

</body>

</html>