<?php
// Khởi động session và kết nối CSDL
session_start();

// Thông tin kết nối database
require_once 'db.php'; // Load kết nối database


// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy ID sản phẩm từ URL, mặc định là 1 nếu không có
$product_id = $_GET['id'] ?? 1;

// Chuẩn bị truy vấn lấy thông tin sản phẩm
$sql = "SELECT * FROM products WHERE ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

// Nếu không tìm thấy sản phẩm
if (!$product) {
    die("No products found");
}

// Giải mã JSON ảnh sản phẩm
$image_urls = json_decode($product['image_url'], true);

// Xử lý các action từ form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Xử lý khi nhấn BUY NOW
    if (isset($_POST["buy_now"])) {
        $product_id = $_POST["product_id"];
        $size = $_POST["size"];
        
        // Khởi tạo giỏ hàng nếu chưa có
        if (!isset($_SESSION["cart"])) {
            $_SESSION["cart"] = [];
        }
        
        // Thêm sản phẩm vào giỏ
        $cart_item_key = $product_id . "_" . $size;
        if (!isset($_SESSION["cart"][$cart_item_key])) {
            $_SESSION["cart"][$cart_item_key] = [
                "product_id" => $product_id,
                "size" => $size,
                "quantity" => 1
            ];
        } else {
            $_SESSION["cart"][$cart_item_key]["quantity"]++;
        }
        
        // Chuyển hướng đến trang giỏ hàng
        header("Location: ../bag_page/bag.php");
        exit();
    }
    // Xử lý khi nhấn ADD TO BAG
    elseif (isset($_POST["add_to_bag"])) {
        $product_id = $_POST["product_id"];
        $size = $_POST["size"];
        
        if (!isset($_SESSION["cart"])) {
            $_SESSION["cart"] = [];
        }
        
        $cart_item_key = $product_id . "_" . $size;
        if (!isset($_SESSION["cart"][$cart_item_key])) {
            $_SESSION["cart"][$cart_item_key] = [
                "product_id" => $product_id,
                "size" => $size,
                "quantity" => 1
            ];
        } else {
            $_SESSION["cart"][$cart_item_key]["quantity"]++;
        }
        
        // Đánh dấu đã thêm vào giỏ
        $added_to_bag = true;
    }
    // Xử lý đánh giá sản phẩm
    elseif (isset($_POST["submit_rating"])) {
        $rating = intval($_POST["rating"]);
        $product_id = $_GET['id'];
        
        // Lưu đánh giá vào CSDL
        $stmt = $conn->prepare("INSERT INTO product_ratings (product_id, rating) VALUES (?, ?)");
        $stmt->bind_param("ii", $product_id, $rating);
        $stmt->execute();
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store - <?= htmlspecialchars($product['name']) ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="eachshoe.css">
    <link rel="stylesheet" href="eachshoe_reponsive.css">
    
    <!-- Font chữ -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap" rel="stylesheet">
    
    <!-- Favicon -->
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
    
    <!-- CSS động cho ảnh sản phẩm -->
    <style>
        <?php foreach ($image_urls as $index => $img): ?>
        #shoe<?= $index + 1 ?>:checked ~ .main_image img {
            content: url('<?= htmlspecialchars($img) ?>');
        }
        <?php endforeach; ?>
        
        .rating_box {
            font-size: 30px;
            color: #ccc;
            cursor: pointer;
        }
        .rating_box .star {
            transition: color 0.2s ease;
        }
        .rating_box .star.hover,
        .rating_box .star.selected {
            color: gold;
        }
        .submit_btn {
            margin-top: 10px;
            padding: 6px 12px;
            background: black;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <!-- Header cho mobile/tablet -->
    <div class="mobile-header">
        <input type="checkbox" id="menu-checkbox" class="menu-checkbox" hidden>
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

    <!-- Header cho PC -->
    <div class="box_top">
        <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
    </div>

    <div class="header-content">
        <a href="/home(user).html"><img class="logo_position" src="../IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>
        
        <div class="arrange_textbox">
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
                <img class="search-icon" src="/User/IMG_VID/icon/search.png" alt="search icon">
            </div>
        </form>
        
        <a href="../bag_page/bag(user).html"><img class="bag_position" src="../IMG_VID/icon/gio_hang.png" alt="Giỏ hàng"></a>
        
        <a href="../userpage(profile)/profile(NOEDIT).html">
            <p class="user_name">NGUYEN VAN A</p>
            <img class="user_position" src="/User/IMG_VID/icon/user2.png" alt="User icon">
        </a>
        
        <label for="menu-checkbox"><img class="option-mobile_position" src="../IMG_VID/icon/baque.png" alt="Menu"></label>
    </div>

    <!-- Banner khuyến mãi -->
    <div class="box_top2">
        <p><u>25% OFF ON NEW PRODUCTS</u><br><b>BUY NOW!</b></p>
    </div>

    <!-- Phần hiển thị sản phẩm -->
    <div class="product-container">
        <div class="product-gallery">
            <!-- Radio buttons để chọn ảnh -->
            <?php foreach ($image_urls as $index => $img): ?>
                <input type="radio" name="shoe_image" id="shoe<?= $index + 1 ?>" <?= $index === 0 ? 'checked' : '' ?>>
            <?php endforeach; ?>

            <!-- Ảnh thumbnails -->
            <div class="thumbnail-container">
                <?php foreach ($image_urls as $index => $img): ?>
                    <label for="shoe<?= $index + 1 ?>">
                        <img src="<?= htmlspecialchars($img) ?>" alt="Ảnh sản phẩm <?= $index + 1 ?>">
                    </label>
                <?php endforeach; ?>
            </div>

            <!-- Ảnh chính -->
            <div class="main-product-image">
                <img src="<?= htmlspecialchars($image_urls[0]) ?>" alt="Ảnh chính sản phẩm">
            </div>
        </div>

        <!-- Thông tin sản phẩm -->
        <div class="product-info">
            <h1 class="product-name"><?= htmlspecialchars($product['name']) ?></h1>
            
            <div class="product-price">
                <?php if ($product['discount_price'] < $product['price']): ?>
                    <span class="original-price"><del>$<?= number_format($product['price'], 2) ?></del></span>
                    <span class="discount-price">$<?= number_format($product['discount_price'], 2) ?></span>
                <?php else: ?>
                    <span class="current-price">$<?= number_format($product['price'], 2) ?></span>
                <?php endif; ?>
            </div>

            <div class="divider-line"></div>

            <h2 class="size-title">SIZE</h2>
            <div class="size-options">
                <?php
                $available_sizes = [
                    "EU 39", "EU 40", "EU 40.5", "EU 41", "EU 41.5", "EU 42",
                    "EU 42.5", "EU 43", "EU 43.5", "EU 44", "EU 44.5", "EU 45", "EU 45.5"
                ];

                foreach ($available_sizes as $size):
                    $checked = ($size === "EU " . $product['size']) ? 'checked' : '';
                ?>
                    <label class="size-option">
                        <input type="radio" name="size" hidden <?= $checked ?>>
                        <span class="size-label"><?= $size ?></span>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="action-buttons">
                <!-- Nút BUY NOW -->
                <form method="POST" class="buy-now-form">
                    <input type="hidden" name="product_id" value="<?= $product['ID'] ?>">
                    <input type="hidden" name="size" id="selected_size_buy" value="EU <?= $product['size'] ?>">
                    <button type="submit" name="buy_now" class="buy-now-button">BUY NOW</button>
                </form>

                <!-- Nút ADD TO BAG -->
                <form method="POST" class="add-to-bag-form">
                    <input type="hidden" name="product_id" value="<?= $product['ID'] ?>">
                    <input type="hidden" name="size" id="selected_size" value="EU <?= $product['size'] ?>">
                    
                    <?php if (isset($added_to_bag) && $added_to_bag): ?>
                        <div class="added-to-bag">
                            ADDED! <a href="../bag_page/bag.php">GO TO BAG</a>
                        </div>
                    <?php else: ?>
                        <button type="submit" name="add_to_bag" class="add-to-bag-button">ADD TO BAG</button>
                    <?php endif; ?>
                </form>
                
                <p class="stock-info"><u>Only 9 products left</u></p>
            </div>
        </div>
    </div>

    <!-- Phần hình ảnh "on feet" -->
    <h2 class="section-title">ON FEET</h2>
    <div class="additional-info">
        <div class="on-feet-images">
            <?php foreach ($image_urls as $img): ?>
                <img src="<?= htmlspecialchars($img) ?>" alt="Hình ảnh sản phẩm khi sử dụng">
            <?php endforeach; ?>
        </div>

        <!-- Mô tả sản phẩm -->
        <div class="product-description">
            <h3>DESCRIPTION:</h3>
            <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        </div>

        <!-- Thông tin bảo hành -->
        <div class="warranty-info">
            <p><?= htmlspecialchars($product['warranty_info']) ?></p>
            <div class="warranty-divider"></div>
            <div class="warranty-logo">
                <img src="../IMG_VID/LOGO/LOGO.PNG" alt="Logo bảo hành">
            </div>
        </div>
    </div>

    <!-- Hệ thống đánh giá -->
    <form method="POST" class="rating-form">
        <div class="rating-system">
            <input type="hidden" name="rating" id="rating_value">
            <span class="star" data-value="1">&#9733;</span>
            <span class="star" data-value="2">&#9733;</span>
            <span class="star" data-value="3">&#9733;</span>
            <span class="star" data-value="4">&#9733;</span>
            <span class="star" data-value="5">&#9733;</span>
        </div>
        <button type="submit" name="submit_rating" class="submit-rating-button">GỬI ĐÁNH GIÁ</button>
    </form>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>BRAND</h3>
                <a href="../product-adidas/adidas_1(user).html"><p>ADIDAS</p></a>
                <a href="../product-nike/nike_1(no user).html"><p>NIKE</p></a>
                <a href="../product-yeezy/yeezy(no user).html"><p>YEEZY</p></a>
                <a href="../product-vans/vans(no user).html"><p>VANS</p></a>
                <a href="../product-balenciaga/balen(no user).html"><p>BALENCIAGA</p></a>
            </div>

            <div class="footer-section">
                <h3>ABOUT US</h3>
                <a href="../overview_page/overview(user).html"><p>OVERVIEW</p></a>
                <a href="../history_page/history(ser).html"><p>HISTORY</p></a>
                <a href="../founder_page/founder(user).html"><p>FOUNDERS</p></a>
                <a href="../objective_page/objective(user).html"><p>OBJECTIVES</p></a>
            </div>

            <div class="footer-section">
                <h3>HELP</h3>
                <a href="../objective_page/objective(user).html"><p>PAY</p></a>
                <a href="../objective_page/objective(user).html"><p>DELIVERY</p></a>
                <a href="../objective_page/objective(user).html"><p>RETURN</p></a>
            </div>

            <div class="footer-section">
                <h3>CONTACT US</h3>
                <a href="../objective_page/objective(user).html"><p>HOTLINE</p></a>
                <a href="../objective_page/objective(user).html"><p>FACEBOOK</p></a>
                <a href="../objective_page/objective(user).html"><p>INSTAGRAM</p></a>
            </div>
        </div>
    </footer>

    <div class="copyright-notice">
        <p>© 2024 HSH STORE</p>
    </div>

    <!-- JavaScript -->
    <script>
        // Xử lý chọn size
        document.querySelectorAll('.size-option input[type="radio"]').forEach((radio) => {
            radio.addEventListener('change', function() {
                const selectedSize = this.nextElementSibling.innerText;
                document.getElementById('selected_size_buy').value = selectedSize;
                document.getElementById('selected_size').value = selectedSize;
            });
        });

        // Xử lý hệ thống đánh giá sao
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('rating_value');
        let currentRating = 0;

        stars.forEach((star, index) => {
            // Hiệu ứng khi di chuột qua
            star.addEventListener('mouseover', () => {
                stars.forEach((s, i) => {
                    s.classList.toggle('hover', i <= index);
                });
            });

            // Khi di chuột ra
            star.addEventListener('mouseout', () => {
                stars.forEach((s, i) => {
                    s.classList.remove('hover');
                    s.classList.toggle('selected', i < currentRating);
                });
            });

            // Khi click chọn sao
            star.addEventListener('click', () => {
                currentRating = index + 1;
                ratingInput.value = currentRating;
                stars.forEach((s, i) => {
                    s.classList.toggle('selected', i < currentRating);
                });
            });
        });
    </script>
</body>
</html>