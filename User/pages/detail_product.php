<?php
// Khởi động session và kết nối CSDL
session_start();

// Thông tin kết nối database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "shoe_store";

// Tạo kết nối và xử lý lỗi
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối CSDL thất bại: " . $conn->connect_error);
}

// Lấy danh sách brand từ database
$brands_result = $conn->query("SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL ORDER BY brand");
$brands = array();
while ($row = $brands_result->fetch_assoc()) {
    $brands[] = $row['brand'];
}

// Lấy ID sản phẩm từ URL, mặc định là 1 nếu không có
$product_id = $_GET['id'] ?? 1;

// Chuẩn bị truy vấn lấy thông tin sản phẩm (thêm điều kiện hidden = 1)
$sql = "SELECT * FROM products WHERE id = ? AND hidden = 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

// Nếu không tìm thấy sản phẩm
if (!$product) {
    die("No products found");
}

// Lấy danh sách hình ảnh từ bảng product_images
$sql_images = "SELECT image_url FROM product_images WHERE product_id = ? ORDER BY id";
$stmt_images = $conn->prepare($sql_images);
$stmt_images->bind_param("i", $product_id);
$stmt_images->execute();
$result_images = $stmt_images->get_result();

$image_urls = array();
while ($row = $result_images->fetch_assoc()) {
    $image_urls[] = "../IMG_VID/" . $row['image_url'];
}

// Tách ảnh cho phần sản phẩm (4 ảnh đầu) và ON FEET (ảnh 5 và 6)
$product_images = array_slice($image_urls, 0, 4);
$onfeet_images = array_slice($image_urls, 4, 2);

// Bổ sung ảnh mặc định nếu thiếu
while (count($product_images) < 4) {
    $product_images[] = "../IMG_VID/default-product.jpg";
}
while (count($onfeet_images) < 2) {
    $onfeet_images[] = "../IMG_VID/default-product.jpg";
}

// Xử lý các action từ form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Xử lý khi nhấn BUY NOW
    if (isset($_POST["buy_now"])) {
        $product_id = $_POST["product_id"];
        $size = $_POST["size"];
        
        if (!isset($_SESSION["cart"])) {
            $_SESSION["cart"] = array();
        }
        
        $cart_item_key = $product_id . "_" . $size;
        if (!isset($_SESSION["cart"][$cart_item_key])) {
            $_SESSION["cart"][$cart_item_key] = array(
                "product_id" => $product_id,
                "size" => $size,
                "quantity" => 1
            );
        } else {
            $_SESSION["cart"][$cart_item_key]["quantity"]++;
        }
        
        header("Location: ../bag_page/bag.php");
        exit();
    }
    // Xử lý khi nhấn ADD TO BAG
    elseif (isset($_POST["add_to_bag"]) && isset($_SESSION['id'])) {
        $product_id = $_POST["product_id"];
        $size = $_POST["size"];
        
        if (!isset($_SESSION["cart"])) {
            $_SESSION["cart"] = array();
        }
        
        $cart_item_key = $product_id . "_" . $size;
        if (!isset($_SESSION["cart"][$cart_item_key])) {
            $_SESSION["cart"][$cart_item_key] = array(
                "product_id" => $product_id,
                "size" => $size,
                "quantity" => 1
            );
        } else {
            $_SESSION["cart"][$cart_item_key]["quantity"]++;
        }
        
        $added_to_bag = true;
    }
    // Xử lý đánh giá sản phẩm
    elseif (isset($_POST["submit_rating"])) {
        $rating = intval($_POST["rating"]);
        $product_id = $_GET['id'];
        
        $stmt = $conn->prepare("INSERT INTO product_ratings (product_id, rating) VALUES (?, ?)");
        $stmt->bind_param("ii", $product_id, $rating);
        $stmt->execute();
        $stmt->close();
    }
}

// Parse the size column
$sizes = !empty($product['size']) ? explode(',', $product['size']) : [];
$sizes = array_map('trim', $sizes);
$sizes = array_filter($sizes);
$sizes = array_map(function($size) { return "US $size"; }, $sizes);
$default_size = !empty($sizes) ? reset($sizes) : "US 7";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store - <?= htmlspecialchars($product['name']) ?></title>
    
    <link rel="stylesheet" href="../assets/styles/eachshoe.css">
    <link rel="stylesheet" href="../assets/styles/responsive/eachshoe_reponsive.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap" rel="stylesheet">
    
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
    <meta name="msapplication-TileImage" content="../../assets/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    
    <script>
        function changeMainImage(thumbnailSrc) {
            document.querySelector('.main_image img').src = thumbnailSrc;
        }

        function updateSelectedSize(size) {
            document.getElementById('selected_size').value = size;
            document.getElementById('selected_size_buy').value = size;
        }
    </script>
</head>

<body>
    <!-- Mobile & Tablet Header -->
    <div class="mobile-header">
        <input type="checkbox" name="" id="menu-checkbox" class="menu-checkbox" hidden>
        <label for="menu-checkbox" class="menu-overlay"></label>
        <div class="menu-drawer">
            <a href="../index.php"><img src="../IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>
            <div class="option">
                <div class="item"><a href="../pages/products_page.php?sales=1">SALE</a></div>
                <div class="item"><a href="../pages/products_page.php?new_product=1">NEW PRODUCT</a></div>
                <div class="item">
                    <ul>
                        BRAND
                        <?php foreach ($brands as $brand): ?>
                            <li><a href="../pages/products_page.php?brand=<?= urlencode($brand) ?>"><?= htmlspecialchars($brand) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="item"><a href="../pages/products_page.php?sex=M">MALE</a></div>
                <div class="item"><a href="../pages/products_page.php?sex=F">FEMALE</a></div>
            </div>
        </div>
    </div>

    <!-- PC Header -->
    <div class="box_top">
        <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
    </div>

    <div>
        <a href="../../../index.php"><img class="logo_position" src="../IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>
        <div class="arrange_textbox">
            <ul class="menu">
                <li><a href="../pages/products_page.php?sales=1">SALES</a></li>
                <li><a href="../pages/products_page.php?new_product=1">NEW PRODUCT</a></li>
                <li>
                    <a href="../pages/products_page.php?">BRAND</a>
                    <ul class="sub-menu">
                        <ul>
                            <?php foreach ($brands as $brand): ?>
                                <li><a href="../pages/products_page.php?brand=<?= urlencode($brand) ?>"><?= htmlspecialchars($brand) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </ul>
                </li>
                <li><a href="../pages/products_page.php?sex=M">MALE</a></li>
                <li><a href="../pages/products_page.php?sex=F">FEMALE</a></li>
            </ul>
        </div>
        <form action="../pages/products_page.php" method="GET">
            <div class="searchbox_wrapper">
                <input type="text" name="search" class="searchbox" placeholder="SEARCH" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit" class="search-icon-button">
                    <img class="search-icon" src="../IMG_VID/icon/search.png" alt="search icon">
                </button>
            </div>
        </form>
        <a href="../pages/bag.php"><img class="bag_position" src="../IMG_VID/icon/gio_hang.png" alt="bag"></a>
        <?php
        if (!isset($_SESSION['id']) || $_SESSION['id'] == NULL) { ?>
            <a href="../pages/signin.php" style="text-decoration: none;">
                <p class="signin_button">SIGN IN</p>
                <img class="user_position" src="../User/IMG_VID/icon/user.png" alt="user_img">
            </a>
        <?php } else { ?>
            <a href="../pages/userpage.php">
                <p class="user_name"><?= htmlspecialchars($_SESSION['username']) ?></p>
                <?php
                if (!isset($_SESSION['image_url']) || $_SESSION['image_url'] == "") {
                    ?><img class="user_position" src="../User/IMG_VID/icon/user2.png" alt="user_img"><?php
                } else {
                    ?><img style="border-radius: 50%; border: 0.17vw solid#6b6b6b;"
                        class="user_position" src="../User/IMG_VID/<?= htmlspecialchars($_SESSION['image_url']) ?>" alt="user_img"><?php
                }
                ?>
            </a>
        <?php } ?>
    </div>

    <div class="box_top2">
        <p><u>25% OFF ON NEW PRODUCTS</u><br><b>BUY NOW!</b></p>
    </div>

    <!-- Phần hiển thị sản phẩm -->
    <div class="eachshoe_table">
        <div class="eachshoe_image">
            <?php foreach ($product_images as $index => $img): ?>
                <input type="radio" name="shoe_image" id="shoe<?= $index + 1 ?>" <?= $index === 0 ? 'checked' : '' ?> style="display: none;">
            <?php endforeach; ?>

            <div class="small_image">
                <?php foreach ($product_images as $index => $img): ?>
                    <label for="shoe<?= $index + 1 ?>">
                        <img src="<?= htmlspecialchars($img) ?>" alt="Ảnh sản phẩm <?= $index + 1 ?>" onclick="changeMainImage('<?= htmlspecialchars($img) ?>')">
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="main_image">
                <img src="<?= htmlspecialchars($product_images[0]) ?>" alt="Ảnh chính sản phẩm">
            </div>
        </div>

        <div class="eachshoe_infor">
            <h1 class="name"><?= htmlspecialchars($product['name']) ?></h1>
            
            <div class="price">
                <?php if ($product['discount_price'] > 0 && $product['discount_price'] < $product['price']): ?>
                    <span class="price"><del>$<?= number_format($product['price'], 2) ?></del></span>
                    <span class="discount_price">$<?= number_format($product['discount_price'], 2) ?></span>
                <?php else: ?>
                    <span class="discount_price">$<?= number_format($product['price'], 2) ?></span>
                <?php endif; ?>
            </div>

            <div class="line1"></div>

            <h2 class="size">SIZE</h2>
            <div class="option_size">
                <?php foreach ($sizes as $index => $size): ?>
                    <?php $checked = ($index === 0) ? 'checked' : ''; ?>
                    <label class="box_size">
                        <input type="radio" name="size" value="<?= htmlspecialchars($size) ?>" hidden <?= $checked ?> onclick="updateSelectedSize('<?= htmlspecialchars($size) ?>')">
                        <span><?= htmlspecialchars($size) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="option_button">
                <form method="POST" class="buy_button">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="size" id="selected_size_buy" value="<?= htmlspecialchars($default_size) ?>">
                    <button type="submit" name="buy_now" class="buy_button">BUY NOW</button>
                </form>

                <form method="POST" class="add_button">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="size" id="selected_size" value="<?= htmlspecialchars($default_size) ?>">
                    
                    <?php if (isset($_SESSION['id'])): ?>
                        <?php if (isset($added_to_bag) && $added_to_bag): ?>
                            <div class="added_button">
                                ADDED! <a href="../bag_page/bag.php">GO TO BAG</a>
                            </div>
                        <?php else: ?>
                            <button type="submit" name="add_to_bag" class="added_button">ADD TO BAG</button>
                        <?php endif; ?>
                    <?php else: ?>
                        <button type="submit" name="add_to_bag" class="added_button" disabled title="Please sign in to add to bag">ADD TO BAG</button>
                    <?php endif; ?>
                </form>
            </div>

            <p><u>Only <?= max(0, $product['quantity_received'] - $product['sold']) ?> products left</u></p>
        </div>
    </div>

    <h2 class="title">ON FEET</h2>
    <div class="infor_other">
        <div class="onfeet">
            <?php foreach ($onfeet_images as $img): ?>
                <img src="<?= htmlspecialchars($img) ?>" alt="Hình ảnh sản phẩm khi sử dụng">
            <?php endforeach; ?>
        </div>

        <div class="description">
            <h3>DESCRIPTION:</h3>
            <p><?= nl2br(htmlspecialchars($product['description'] ?? 'No description available')) ?></p>
        </div>

        <div class="warranty_box">
            <p>5-YEAR WARRANTY</p>
            <div class="line2"></div>
            <div class="warranty_logo">
                <img src="../IMG_VID/LOGO/LOGO.PNG" alt="logo">
            </div>
        </div>
    </div>

    <div class="rate">RATE:</div>
    <div class="fivestar">
        <img src="../IMG_VID/icon/star icon.png" alt="star">
        <img src="../IMG_VID/icon/star icon.png" alt="star">
        <img src="../IMG_VID/icon/star icon.png" alt="star">
        <img src="../IMG_VID/icon/star icon.png" alt="star">
        <img src="../IMG_VID/icon/star icon.png" alt="star">
    </div>

    <div class="option_bottom">
        <div class="text_bottom">
            <div class="text1">
                <span>BRAND</span>
                <?php foreach ($brands as $brand): ?>
                    <a href="../pages/products_page.php?brand=<?= urlencode($brand) ?>"><p><?= htmlspecialchars($brand) ?></p></a>
                <?php endforeach; ?>
            </div>

            <div class="text2">
                <span>ABOUT US</span>
                <a href="../overview_page/overview.php"><p>OVERVIEW</p></a>
                <a href="../history_page/history.php"><p>HISTORY</p></a>
                <a href="../founder_page/founder.php"><p>FOUNDERS</p></a>
                <a href="../objective_page/objective.php"><p>OBJECTIVES</p></a>
            </div>

            <div class="text3">
                <span>HELP</span>
                <a href="../help_page/pay.php"><p>PAY</p></a>
                <a href="../help_page/delivery.php"><p>DELIVERY</p></a>
                <a href="../help_page/return.php"><p>RETURN</p></a>
            </div>

            <div class="text4">
                <span>CONTACT US</span>
                <a href="../contact_page/hotline.php"><p>HOTLINE</p></a>
                <a href="../contact_page/facebook.php"><p>FACEBOOK</p></a>
                <a href="../contact_page/instagram.php"><p>INSTAGRAM</p></a>
            </div>
        </div>
    </div>

    <div class="copyright">
        <p>© 2024 HSH STORE</p>
    </div>
</body>
</html>