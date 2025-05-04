<?php
session_start();
include_once("../config.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);

$id = isset($_SESSION['id']) ? $_SESSION['id'] : "";
$username = "Guest";
$image_url = "../IMG_VID/icon/user.png"; // Hình ảnh mặc định

// Khởi tạo danh sách sản phẩm được chọn nếu chưa tồn tại
if (!isset($_SESSION['selected_products'])) {
    $_SESSION['selected_products'] = [];
}

// Xử lý tăng/giảm số lượng sản phẩm và chọn/bỏ chọn sản phẩm
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bag_id = isset($_POST['bag_id']) ? intval($_POST['bag_id']) : 0;
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if (!empty($bag_id) && $action === 'delete') {
        // Xóa sản phẩm khỏi bảng `bag`
        $deleteQuery = $conn->prepare("DELETE FROM bag WHERE id = ?");
        $deleteQuery->bind_param("i", $bag_id);
        $deleteQuery->execute();
    }

    // Xử lý tăng/giảm số lượng sản phẩm
    if (!empty($bag_id) && in_array($action, ['increase', 'decrease'])) {
        // Lấy số lượng hiện tại từ bảng `bag` và số lượng tồn kho từ bảng `products`
        $query = $conn->prepare("
            SELECT b.quantity AS cart_quantity, p.inventory AS product_quantity 
            FROM bag b 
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

            // Cập nhật số lượng trong bảng `bag`
            $updateQuery = $conn->prepare("UPDATE bag SET quantity = ? WHERE id = ?");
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
    $query = $conn->query("SELECT u.username, c.image_url FROM customer_account u JOIN customers_info_detail c ON u.id = c.id WHERE u.id = '$id'");
    if ($query && $query->num_rows > 0) {
        $row = $query->fetch_assoc();
        $username = $row['username'] ?? "Guest";
        $image_url = !empty($row['image_url']) ? "../IMG_VID/" . $row['image_url'] : "../IMG_VID/icon/user.png";
    }

    // Lấy dữ liệu giỏ hàng từ bảng `bag` và `products`, kết hợp với bảng `product_images` để lấy hình ảnh
    $cartQuery = $conn->prepare("
    SELECT 
        b.id AS bag_id, 
        p.id AS product_id, -- Thêm product_id
        p.name AS product_name, 
        p.price, 
        p.discount_price, 
        b.size, 
        b.quantity AS cart_quantity, 
        p.inventory AS product_quantity, 
        pi.image_url 
    FROM 
        bag b 
    JOIN 
        products p ON b.product_id = p.id 
    LEFT JOIN 
        product_images pi ON p.id = pi.product_id 
    WHERE 
        b.user_id = ?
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
    <link rel="stylesheet" href="bag.css">
    <link rel="stylesheet" href="bag_reponsive.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap"
        rel="stylesheet">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store</title>

    <link rel="apple-touch-icon" sizes="57x57" href="../../favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../faviconfavicon/apple-icon-60x60.png">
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
</head>

<body>
    <!-- Mobile & Tablet -->
    <div class="mobile-header">
        <input type="checkbox" name="" id="menu-checkbox" class="menu-checkbox" hidden>
        <label for="menu-checkbox" class="menu-overlay"></label>
        <div class="menu-drawer">
            <a href="/home(user).html"><img src="../IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>

            <div class="option">
                <div class="item"><a href="../product-sales/sales(user).html">SALE</a></div>
                <div class="item"><a href="../product-newproduct/newproduct_1(user).html">NEW PRODUCT</a></div>
                <div class="item">
                    <ul>
                        BRAND
                        <li><a href="../product-adidas/adidas_1(user).html">ADIDAS</a></li>
                        <li><a href="../product-nike/nike_1(user).html">NIKE</a></li>
                        <li><a href="../product-yeezy/yeezy(user).html">YEEZY</a></li>
                        <li><a href="../product-vans/vans(user).html">VANS</a></li>
                        <li><a href="../product-balenciaga/balen(user).html">BALENCIAGA</a></li>
                    </ul>
                </div>
                <div class="item"><a href="../product-male/male_1(user).html">MALE</a></div>
                <div class="item"><a href="../product-female/female_1(user).html">FEMALE</a></div>
            </div>
        </div>
    </div>

    <!-- PC -->
    <div class="box_top">
        <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
    </div>

    <div>
        <a href="/home(user).html"><img class="logo_position" src="../IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>
        <div class="arrange_textbox">
            <!-- <p>SALES</p>
            <p>NEW PRODUCT</p>
            <p>BRAND</p>
            <p>MALE</p>
            <p>FEMALE</p> -->
            <ul class="menu">
                <li><a href="../product-sales/sales(no user).html">SALES</a></li>
                <li><a href="../product-newproduct/newproduct_1(user).html">NEW PRODUCT</a></li>
                <li>
                    <a href="#!">BRAND</a>
                    <ul class="sub-menu">
                        <ul>
                            <li><a href="../product-adidas/adidas_1(user).html">ADIDAS</a></li>
                            <li><a href="../product-nike/nike_1(user).html">NIKE</a></li>
                            <li><a href="../product-yeezy/yeezy(user).html">YEEZY</a></li>
                            <li><a href="../product-vans/vans(user).html">VANS</a></li>
                            <li><a href="../product-balenciaga/balen(user).html">BALENCIAGA</a></li>
                        </ul>
                    </ul>
                </li>
                <li><a href="../product-male/male_1(user).html">MALE</a></li>
                <li><a href="../product-female/female_1(user).html">FEMALE</a></li>
            </ul>
        </div>
        <form action="../product-result_of_searching/result_1(user).html">
            <div class="searchbox_wrapper">
                <input type="text" class="searchbox" placeholder="SEARCH">
                <img class="search-icon" src="../IMG_VID/icon/search.png" alt="search icon">
            </div>
        </form>
        <?php if (!empty($id)): ?>
            <a href="../userpage/userpage.php">
                <p class="user_name"><?= htmlspecialchars($username) ?></p>
                <img class="user_position" style="border-radius: 50%; border: 0.17vw solid#6b6b6b;" src="<?= htmlspecialchars($image_url) ?>" alt="user_img">
            </a>
        <?php else: ?>
            <a href="../signin_page/signin.php" style="text-decoration: none;">
                <p class="signin_button">SIGN IN</p>
                <img class="user_position" src="../IMG_VID/icon/user.png" alt="user_img">
            </a>
        <?php endif; ?>
        <a href="../bag_page/bag(user).html"><img class="bag_position" src="../IMG_VID/icon/gio_hang.png" alt="bag"></a>
        <label for="menu-checkbox"><img class="option-mobile_position" src="../IMG_VID/icon/baque.png"
                alt="option"></label>
    </div>

    <div class="box_top2">
        <p><u>25% OFF ON NEW PRODUCTS</u><br><b>BUY NOW!</b></p>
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
                                        <button type="submit" class="arrow-left" <?= $item['cart_quantity'] <= 1 ? 'disabled' : '' ?>>&lt;</button>
                                    </form>
                                    <p><?= htmlspecialchars($item['cart_quantity']) ?></p>
                                    <form method="POST" action="bag.php" style="display: inline;">
                                        <input type="hidden" name="bag_id" value="<?= $item['bag_id'] ?>">
                                        <input type="hidden" name="action" value="increase">
                                        <button type="submit" class="arrow-right" <?= $item['cart_quantity'] >= $item['product_quantity'] ? 'disabled' : '' ?>>&gt;</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="tool">
                            <form method="POST" action="bag.php">
                                <input type="hidden" name="bag_id" value="<?= $item['bag_id'] ?>">
                                <input type="hidden" name="select_action" value="<?= in_array($item['bag_id'], $_SESSION['selected_products']) ? 'deselect' : 'select' ?>">
                                <button type="submit" class="select_button">
                                    <div class="<?= in_array($item['bag_id'], $_SESSION['selected_products']) ? 'selected' : '' ?>"></div>
                                </button>
                            </form>
                            <form method="POST" action="bag.php">
                                <input type="hidden" name="bag_id" value="<?= $item['bag_id'] ?>">
                                <input type="hidden" name="action" value="delete">
                                <button type="submit" class="delete_button">
                                    <img src="../IMG_VID/icon/trash.png" alt="trash">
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
                <a href="../pay_page/pay.php">
                    <div class="pay_box">
                        <p>PAY NOW</p>
                        <img src="../IMG_VID/icon/mui_ten.png" alt="pay">
                    </div>
                </a>
            <?php else: ?>
                <div class="pay_box" style="background-color: #ccc; cursor: not-allowed;">
                    <p>PAY NOW</p>
                    <img src="../IMG_VID/icon/mui_ten.png" alt="pay">
                </div>
            <?php endif; ?>
        </div>
    </div>


    <div class="option_bottom">
        <div class="text_bottom">
            <div class="text1">
                <span>BRAND</span>
                <a href="../product-adidas/adidas_1(user).html">
                    <p>ADIDAS</p>
                </a>
                <a href="../product-nike/nike_1(no user).html">
                    <p>NIKE</p>
                </a>
                <a href="../product-yeezy/yeezy(no user).html">
                    <p>YEEZY</p>
                </a>
                <a href="../product-vans/vans(no user).html">
                    <p>VANS</p>
                </a>
                <a href="../product-balenciaga/balen(no user).html">
                    <p>BALENCIAGA</p>
                </a>

            </div>

            <div class="text2">
                <span>ABOUT US</span>
                <a href="../overview_page/overview(user).html">
                    <p>OVERVIEW</p>
                </a>
                <a href="../history_page/history(ser).html">
                    <p>HISTORY</p>
                </a>
                <a href="../founder_page/founder(user).html">
                    <p>FOUNDERS</p>
                </a>
                <a href="../objective_page/objective(user).html">
                    <p>OBJECTIVES</p>
                </a>
            </div>

            <div class="text3">
                <span>HELP</span>
                <a href="../objective_page/objective(user).html">
                    <p>PAY</p>
                </a>
                <a href="../objective_page/objective(user).html">
                    <p>DELIVERY</p>
                </a>
                <a href="../objective_page/objective(user).html">
                    <p>RETURN</p>
                </a>
            </div>

            <div class="text4">
                <span>CONTACT US</span>
                <a href="../objective_page/objective(user).html">
                    <p>HOTLINE</p>
                </a>
                <a href="../objective_page/objective(user).html">
                    <p>FACEBOOK</p>
                </a>
                <a href="../objective_page/objective(user).html">
                    <p>INSTAGRAM</p>
                </a>
            </div>
        </div>

    </div>

    <div class="copyright">
        <p>© 2024 HSH STORE</p>
    </div>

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