<?php
session_start();

// Database connection using PDO
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "shoe_store";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // Set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$time = date('H:i:s d-m-Y');
$id = $_SESSION['id'] ?? NULL;

// Lấy danh sách brands, product types và categories từ database
$brandsWithProductTypes = [];
$categories = [];

try {
    // Lấy tất cả brands duy nhất
    $stmt = $conn->query("SELECT DISTINCT brand FROM products ORDER BY brand");
    $brands = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Lấy product types cho mỗi brand
    foreach ($brands as $brand) {
        $stmt = $conn->prepare("SELECT DISTINCT product_type FROM products WHERE brand = :brand AND product_type IS NOT NULL AND product_type != '' ORDER BY product_type");
        $stmt->bindParam(':brand', $brand);
        $stmt->execute();
        $productTypes = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (!empty($productTypes)) {
            $brandsWithProductTypes[$brand] = $productTypes;
        }
    }
    
    // Lấy tất cả categories
    $stmt = $conn->query("SELECT * FROM categories");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    die("Error fetching data: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assets/styles/all-shoes.css">
    <link rel="stylesheet" href="../assets/styles/responsive/all-shoes_reponsive.css">
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="home_reponsive.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap"
        rel="stylesheet">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store</title>

    <link rel="apple-touch-icon" sizes="57x57" href="favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon/favicon-16x16.png">
    <link rel="manifest" href="favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="../favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">

    <style>
        .sort {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }
        .sort .sort-toggle {
            padding: 5px 10px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
        }
        .sort_menu {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 600px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            padding: 10px;
            top: 100%;
            left: 0;
        }
        .sort.active .sort_menu {
            display: block;
        }
        .sort_menu > li {
            list-style: none;
            padding: 5px 0;
        }
        .sort_menu .sort-options {
            margin-bottom: 15px;
        }
        .sort_menu .filter-sections {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }
        .sort_menu .filter-section {
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .sort_menu .filter-section h4 {
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .sort_menu .filter-section label {
            display: block;
            margin: 5px 0;
            font-size: 16px;
        }
        .sort_menu .filter-section button {
            margin-top: 10px;
            padding: 5px 10px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            cursor: pointer;
            font-size: 16px;
        }
        .sort_menu .filter-section button:hover {
            background-color: #e0e0e0;
        }
        .brand_list {
            margin-bottom: 20px;
        }
        .brand_list_box {
            display: flex;
            flex-direction: column;
        }
        .brand_list_box .brand {
            margin-bottom: 10px;
        }
        .brand_list_box .brand h3 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        .brand_list_box .brand p {
            font-size: 14px;
            margin: 2px 0;
        }
    </style>
</head>

<body>
    <!-- Mobile & Tablet Header -->
    <div class="mobile-header">
        <input type="checkbox" name="" id="menu-checkbox" class="menu-checkbox" hidden>
        <label for="menu-checkbox" class="menu-overlay"></label>
        <div class="menu-drawer">
            <a href="../../../index.php"><img src="IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>
            <div class="option">
                <div class="item"><a href="products_page.php?sales=1">SALE</a></div>
                <div class="item"><a href="products_page.php?new_product=1">NEW PRODUCT</a></div>
                <div class="item">
                    <ul>
                        BRAND
                        <?php foreach ($brands as $brand): ?>
                            <li><a href="products_page.php?brand=<?= urlencode($brand) ?>"><?= htmlspecialchars($brand) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="item"><a href="products_page.php?sex=M">MALE</a></div>
                <div class="item"><a href="products_page.php?sex=F">FEMALE</a></div>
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
                <li><a href="products_page.php?sales=1">SALES</a></li>
                <li><a href="products_page.php?new_product=1">NEW PRODUCT</a></li>
                <li>
                    <a href="products_page.php?">BRAND</a>
                    <ul class="sub-menu">
                        <ul>
                            <?php foreach ($brands as $brand): ?>
                                <li><a href="products_page.php?brand=<?= urlencode($brand) ?>"><?= htmlspecialchars($brand) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </ul>
                </li>
                <li><a href="products_page.php?sex=M">MALE</a></li>
                <li><a href="products_page.php?sex=F">FEMALE</a></li>
            </ul>
        </div>
        
        <form action="products_page.php" method="GET">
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
            <a href="..pages/userpage.php">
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

    <div class="container">
        <?php
        // Xác định tiêu đề phù hợp
        $title = "ALL PRODUCTS";
        if (isset($_GET['brand']) && !isset($_GET['product_type'])) {
            $title = strtoupper(htmlspecialchars($_GET['brand']));
        } elseif (isset($_GET['product_type'])) {
            $title = strtoupper(htmlspecialchars($_GET['product_type']));
        } elseif (isset($_GET['category_id'])) {
            $category_name = "";
            foreach ($categories as $category) {
                if ($category['id'] == $_GET['category_id']) {
                    $title = strtoupper(htmlspecialchars($category['name']));
                    break;
                }
            }
        } elseif (isset($_GET['sex'])) {
            $title = ($_GET['sex'] == 'M') ? "MEN'S PRODUCTS" : "WOMEN'S PRODUCTS";
        } elseif (isset($_GET['search'])) {
            $title = "SEARCH RESULTS";
        } elseif (isset($_GET['new_product']) && $_GET['new_product'] == 1) {
            $title = "NEW PRODUCTS";
        } elseif (isset($_GET['sales']) && $_GET['sales'] == 1) {
            $title = "SALES";
        }
        ?>
        <p><?= $title ?></p>
        <div class="brand-product">
            <div class="brand_list">
                <p><u>BRAND</u></p>
                <div class="brand_list_box">
                    <?php foreach ($brandsWithProductTypes as $brand => $productTypes): ?>
                        <div class="brand">
                            <a href="products_page.php?brand=<?= urlencode($brand) ?>"><h3><?= htmlspecialchars($brand) ?></h3></a>
                            <?php foreach ($productTypes as $type): ?>
                                <a href="products_page.php?product_type=<?= urlencode($type) ?>&brand=<?= urlencode($brand) ?>"><p><?= htmlspecialchars($type) ?></p></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="product_list">
                <?php
                try {
                    // Thiết lập phân trang
                    $products_per_page = 12;
                    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                    $page = max($page, 1);
                    $offset = ($page - 1) * $products_per_page;
                    
                    // Xác định kiểu sắp xếp
                    $sort = isset($_GET['sort']) ? $_GET['sort'] : '';
                    $order_by = '';
                    
                    switch ($sort) {
                        case 'increase':
                            $order_by = 'ORDER BY (CASE WHEN discount_price > 0 AND discount_price < price THEN discount_price ELSE price END) ASC';
                            break;
                        case 'decrease':
                            $order_by = 'ORDER BY (CASE WHEN discount_price > 0 AND discount_price < price THEN discount_price ELSE price END) DESC';
                            break;
                        case 'popular':
                            $order_by = 'ORDER BY sold DESC';
                            break;
                        default:
                            $order_by = 'ORDER BY id ASC';
                    }
                    
                    // Xây dựng điều kiện WHERE
                    $where_conditions = ["hidden = 1"];
                    $params = [];
                    
                    // Lọc theo brand (cho phép chọn nhiều brand)
                    if (isset($_GET['brands']) && !empty($_GET['brands'])) {
                        $brands_filter = array_map('strval', $_GET['brands']);
                        $placeholders = [];
                        foreach ($brands_filter as $index => $brand) {
                            $placeholder = ":brand_$index";
                            $placeholders[] = $placeholder;
                            $params[$placeholder] = $brand;
                        }
                        $where_conditions[] = "brand IN (" . implode(',', $placeholders) . ")";
                    } elseif (isset($_GET['brand'])) {
                        $where_conditions[] = "brand = :brand";
                        $params[':brand'] = $_GET['brand'];
                    }
                    
                    // Lọc theo product type
                    if (isset($_GET['product_type'])) {
                        $where_conditions[] = "product_type = :product_type";
                        $params[':product_type'] = $_GET['product_type'];
                    }
                    
                    // Lọc theo categories (cho phép chọn nhiều category)
                    if (isset($_GET['categories']) && !empty($_GET['categories'])) {
                        $categories_filter = array_map('intval', $_GET['categories']);
                        $placeholders = [];
                        foreach ($categories_filter as $index => $category_id) {
                            $placeholder = ":category_$index";
                            $placeholders[] = $placeholder;
                            $params[$placeholder] = $category_id;
                        }
                        $where_conditions[] = "category_id IN (" . implode(',', $placeholders) . ")";
                    } elseif (isset($_GET['category_id'])) {
                        $where_conditions[] = "category_id = :category_id";
                        $params[':category_id'] = $_GET['category_id'];
                    }
                    
                    // Lọc theo giới tính
                    if (isset($_GET['sex'])) {
                        $where_conditions[] = "sex = :sex";
                        $params[':sex'] = $_GET['sex'];
                    }
                    
                    // Tìm kiếm
                    if (isset($_GET['search']) && !empty($_GET['search'])) {
                        $where_conditions[] = "(name LIKE :search OR brand LIKE :search OR color LIKE :search OR product_type LIKE :search)";
                        $params[':search'] = '%' . $_GET['search'] . '%';
                    }
                    
                    // Lọc sản phẩm mới
                    if (isset($_GET['new_product']) && $_GET['new_product'] == 1) {
                        $where_conditions[] = "new_product = :new_product";
                        $params[':new_product'] = 1;
                    }
                    
                    // Lọc theo giá (price range)
                    if (isset($_GET['price_range'])) {
                        $price_range = explode('-', $_GET['price_range']);
                        $price_field = "(CASE WHEN discount_price > 0 AND discount_price < price THEN discount_price ELSE price END)";
                        if (count($price_range) == 2) {
                            if ($price_range[1] === '') { // Ví dụ: "200-"
                                $where_conditions[] = "$price_field >= :price_min";
                                $params[':price_min'] = (float)$price_range[0];
                            } else {
                                $where_conditions[] = "$price_field BETWEEN :price_min AND :price_max";
                                $params[':price_min'] = (float)$price_range[0];
                                $params[':price_max'] = (float)$price_range[1];
                            }
                        }
                    }
                    
                    $where_clause = implode(' AND ', $where_conditions);
                    
                    // Truy vấn sản phẩm
                    $sql = "SELECT * FROM products WHERE $where_clause $order_by LIMIT :limit OFFSET :offset";
                    $stmt = $conn->prepare($sql);
                    
                    // Bind các tham số
                    foreach ($params as $key => $value) {
                        $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
                    }
                    $stmt->bindValue(':limit', $products_per_page, PDO::PARAM_INT);
                    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
                    $stmt->execute();
                    
                    // Truy vấn tổng số sản phẩm
                    $sql_total = "SELECT COUNT(*) AS total_products FROM products WHERE $where_clause";
                    $stmt_total = $conn->prepare($sql_total);
                    foreach ($params as $key => $value) {
                        $stmt_total->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
                    }
                    $stmt_total->execute();
                    $total_products = $stmt_total->fetchColumn();
                    $total_pages = ceil($total_products / $products_per_page);
                    
                    // Hiển thị tùy chọn sắp xếp và bộ lọc trong dropdown Sort
                    echo '<div class="sort">
                            <div class="sort-toggle" onclick="toggleSortMenu()">Sort ▼</div>
                            <ul class="sort_menu">
                                <li class="sort-options">
                                    <a href="products_page.php?' . http_build_query(array_merge($_GET, ['sort' => 'increase', 'page' => 1])) . '" style="text-decoration: none;color: black;"' . ($sort == 'increase' ? ' class="active"' : '') . '>PRICE INCREASE</a> |
                                    <a href="products_page.php?' . http_build_query(array_merge($_GET, ['sort' => 'decrease', 'page' => 1])) . '" style="text-decoration: none;color: black;"' . ($sort == 'decrease' ? ' class="active"' : '') . '>PRICE DECREASE</a> |
                                    <a href="products_page.php?' . http_build_query(array_merge($_GET, ['sort' => 'popular', 'page' => 1])) . '" style="text-decoration: none;color: black;"' . ($sort == 'popular' ? ' class="active"' : '') . '>MOST POPULAR</a>
                                </li>
                                <hr>
                                <li class="filter-sections">
                                    <!-- Bộ lọc Brand -->
                                    <div class="filter-section">
                                        <h4>BRAND</h4>';
                                        foreach ($brandsWithProductTypes as $brand => $productTypes) {
                                            echo '<label>
                                                    <input type="checkbox" name="brands[]" value="' . htmlspecialchars($brand) . '" 
                                                        ' . (isset($_GET['brands']) && in_array($brand, $_GET['brands']) ? 'checked' : '') . '>
                                                    ' . htmlspecialchars($brand) . '
                                                  </label><br>';
                                        }
                    echo '</div>
                                    <!-- Bộ lọc Categories -->
                                    <div class="filter-section">
                                        <h4>CATEGORIES</h4>';
                                        foreach ($categories as $category) {
                                            echo '<label>
                                                    <input type="checkbox" name="categories[]" value="' . htmlspecialchars($category['id']) . '" 
                                                        ' . (isset($_GET['categories']) && in_array($category['id'], $_GET['categories']) ? 'checked' : '') . '>
                                                    ' . htmlspecialchars($category['name']) . '
                                                  </label><br>';
                                        }
                    echo '</div>
                                    <!-- Bộ lọc Price Range -->
                                    <div class="filter-section">
                                        <h4>PRICE RANGE</h4>
                                        <label>
                                            <input type="radio" name="price_range" value="0-50" 
                                                ' . (isset($_GET['price_range']) && $_GET['price_range'] == '0-50' ? 'checked' : '') . '>
                                            $0 - $50
                                        </label><br>
                                        <label>
                                            <input type="radio" name="price_range" value="50-100" 
                                                ' . (isset($_GET['price_range']) && $_GET['price_range'] == '50-100' ? 'checked' : '') . '>
                                            $50 - $100
                                        </label><br>
                                        <label>
                                            <input type="radio" name="price_range" value="100-200" 
                                                ' . (isset($_GET['price_range']) && $_GET['price_range'] == '100-200' ? 'checked' : '') . '>
                                            $100 - $200
                                        </label><br>
                                        <label>
                                            <input type="radio" name="price_range" value="200-" 
                                                ' . (isset($_GET['price_range']) && $_GET['price_range'] == '200-' ? 'checked' : '') . '>
                                            $200+
                                        </label><br>
                                        <button onclick="resetPriceFilter()">Reset Price Filter</button>
                                        <button onclick="applyFilters()">OK</button>
                                    </div>
                                </li>
                            </ul>
                          </div>';
                    
                    // Hiển thị sản phẩm với liên kết đến trang chi tiết
                    echo '<div class="products">';

                    if ($stmt->rowCount() == 0) {
                        echo '<div class="no-results">
                                <p>No suitable product found</p>
                                <p>Please try a different keyword or remove the filter</p>
                              </div>';
                    } else {
                        while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo '<div class="product_list_box" data-id="' . $product['id'] . '">
                                    <a href="detail_product.php?id=' . htmlspecialchars($product['id']) . '" style="text-decoration: none; color: inherit;">
                                        <div class="image-name">
                                            <img src="' . htmlspecialchars($product['image_url'] ?? '../IMG_VID/default-product.jpg') . '" alt="' . htmlspecialchars($product['name']) . '">
                                            <h4>' . htmlspecialchars($product['name']) . '</h4>
                                        </div>';

                            // Hiển thị giá - ưu tiên giá khuyến mãi nếu có
                            if ($product['discount_price'] > 0 && $product['discount_price'] < $product['price']) {
                                echo '<p>
                                        <span style="text-decoration: line-through; color: gray;">
                                            $' . number_format($product['price'], 2) . '
                                        </span>
                                        <span style="color: red;">
                                            $' . number_format($product['discount_price'], 2) . '
                                        </span>
                                      </p>';
                            } else {
                                echo '<p>$' . number_format($product['price'], 2) . '</p>';
                            }

                            // Hiển thị số lượng đã bán nếu có
                            if ($product['sold'] > 0) {
                                echo '<p class="sold">Sold: ' . $product['sold'] . '</p>';
                            }

                            echo '</a>
                                  </div>';
                        }
                    }

                    echo '</div>';
                    
                    // Hiển thị phân trang
                    echo '<div class="change_page">';
                    if ($page > 1) {
                        echo '<a href="products_page.php?' . http_build_query(array_merge($_GET, ['page' => $page - 1])) . '"><p><u>PREVIOUS</u></p></a>';
                    } else {
                        echo '<p><u>PREVIOUS</u></p>';
                    }
                    
                    if ($page < $total_pages) {
                        echo '<a href="products_page.php?' . http_build_query(array_merge($_GET, ['page' => $page + 1])) . '"><div class="next_button">NEXT</div></a>';
                    } else {
                        echo '<div class="next_button" style="background-color: gray; cursor: not-allowed;">NEXT</div>';
                    }
                    echo '</div>';
                    
                } catch(PDOException $e) {
                    echo '<div class="no-results">
                            <p>Database connection error</p>
                            <p>' . htmlspecialchars($e->getMessage()) . '</p>
                          </div>';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Footer section -->
    <div class="option_bottom">
        <div class="text_bottom">
            <div class="text1">
                <span>BRAND</span>
                <?php foreach ($brands as $brand): ?>
                    <a href="products_page.php?brand=<?= urlencode($brand) ?>"><p><?= htmlspecialchars($brand) ?></p></a>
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

    <!-- JavaScript để xử lý lọc và toggle dropdown -->
    <script>
        let selectedBrands = [];
        let selectedCategories = [];
        let selectedPriceRange = '';

        function toggleSortMenu() {
            const sortElement = document.querySelector('.sort');
            sortElement.classList.toggle('active');
            // Khởi tạo lại trạng thái từ URL khi mở dropdown
            selectedBrands = (new URLSearchParams(window.location.search).getAll('brands[]') || []);
            selectedCategories = (new URLSearchParams(window.location.search).getAll('categories[]') || []);
            selectedPriceRange = new URLSearchParams(window.location.search).get('price_range') || '';
            updateCheckboxStates();
        }

        function updateCheckboxStates() {
            document.querySelectorAll('input[name="brands[]"]').forEach(checkbox => {
                checkbox.checked = selectedBrands.includes(checkbox.value);
            });
            document.querySelectorAll('input[name="categories[]"]').forEach(checkbox => {
                checkbox.checked = selectedCategories.includes(checkbox.value);
            });
            document.querySelectorAll('input[name="price_range"]').forEach(radio => {
                radio.checked = radio.value === selectedPriceRange;
            });
        }

        function applyFilters() {
            selectedBrands = Array.from(document.querySelectorAll('input[name="brands[]"]:checked')).map(input => input.value);
            selectedCategories = Array.from(document.querySelectorAll('input[name="categories[]"]:checked')).map(input => input.value);
            selectedPriceRange = document.querySelector('input[name="price_range"]:checked')?.value || '';

            const params = new URLSearchParams(window.location.search);
            params.delete('brands[]');
            params.delete('categories[]');
            params.delete('price_range');
            params.set('page', 1);

            selectedBrands.forEach(brand => params.append('brands[]', brand));
            selectedCategories.forEach(category => params.append('categories[]', category));
            if (selectedPriceRange) params.set('price_range', selectedPriceRange);

            window.location.href = 'products_page.php?' + params.toString();
        }

        function resetPriceFilter() {
            selectedPriceRange = '';
            document.querySelectorAll('input[name="price_range"]').forEach(radio => {
                radio.checked = false;
            });
        }

        // Đóng dropdown khi click ra ngoài
        document.addEventListener('click', function(event) {
            const sortElement = document.querySelector('.sort');
            if (!sortElement.contains(event.target)) {
                sortElement.classList.remove('active');
            }
        });
    </script>
</body>
</html>