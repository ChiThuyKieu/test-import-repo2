<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="all-shoes.css">
    <link rel="stylesheet" href="all-shoes_reponsive.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap"
        rel="stylesheet">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store</title>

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
</head>

<body>
     <!-- Mobile & Tablet -->
     <div class="mobile-header">
        <input type="checkbox" name="" id="menu-checkbox" class="menu-checkbox" hidden>
        <label for="menu-checkbox" class="menu-overlay"></label>
        <div class="menu-drawer">
            <a href="index.html"><img src="../IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>

            <div class="option">
                <div class="item"><a href="../product-sales/sales(no user).html">SALE</a></div>
                <div class="item"><a href="../product-newproduct/newproduct_1(no user).html">NEW PRODUCT</a></div>
                <div class="item">
                    <ul>
                        BRAND
                        <li><a href="../product-adidas/adidas_1(no user).html">ADIDAS</a></li>
                        <li><a href="../product-nike/nike_1(no user).html">NIKE</a></li>
                        <li><a href="../product-yeezy/yeezy(no user).html">YEEZY</a></li>
                        <li><a href="../product-vans/vans(no user).html">VANS</a></li>
                        <li><a href="../product-balenciaga/balen(no user).html">BALENCIAGA</a></li>
                    </ul>
                </div>
                <div class="item"><a href="../product-male/male_1(no user).html">MALE</a></div>
                <div class="item"><a href="../product-female/female_1(no user).html">FEMALE</a></div>
            </div>
        </div>
    </div>

    <!-- PC -->
    <div class="box_top">
        <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
    </div>

    <div>
        <a href="index.html"><img class="logo_position" src="../IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>
        <div class="arrange_textbox">
            <ul class="menu">
                <li><a href="../product-sales/sales(no user).html">SALES</a></li>
                <li><a href="../product-newproduct/newproduct_1(no user).html">NEW PRODUCT</a></li>
                <li>
                    <a href="#!">BRAND</a>
                    <ul class="sub-menu">
                        <ul>
                            <li><a href="../product-adidas/adidas_1(no user).html">ADIDAS</a></li>
                            <li><a href="../product-nike/nike_1(no user).html">NIKE</a></li>
                            <li><a href="../product-yeezy/yeezy(no user).html">YEEZY</a></li>
                            <li><a href="../product-vans/vans(no user).html">VANS</a></li>
                            <li><a href="../product-balenciaga/balen(no user).html">BALENCIAGA</a></li>
                        </ul>
                    </ul>
                </li>
                <li><a href="../product-male/male_1(no user).html">MALE</a></li>
                <li><a href="../product-female/female_1(no user).html">FEMALE</a></li>
            </ul>
        </div>
        <form action="" method="GET">
            <div class="searchbox_wrapper">
                <input type="text" name="search" class="searchbox" placeholder="SEARCH" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit" class="search-icon-button">
                    <img class="search-icon" src="../IMG_VID/icon/search.png" alt="search icon">
                </button>
            </div>
        </form>
        <a href="../bag_page/bag(no user).html"><img class="bag_position" src="../IMG_VID/icon/gio_hang.png"
                alt="bag"></a>
        <a href="../User/signin_page/signin.html" style="text-decoration: none;">
            <p class="signin_button">SIGN IN</p>
            <img class="user_position" src="../IMG_VID/icon/user.png" alt="user_img">
        </a>

        <label for="menu-checkbox"><img class="option-mobile_position" src="../IMG_VID/icon/baque.png"
                alt="option"></label>
    </div>

    <div class="box_top2"></div>

    <div class="container">
        <p>BALENCIAGA</p>
        <div class="brand-product">
            <div class="brand_list">
                <p><u>BRAND</u></p>
                <div class="brand_list_box">
                    <div class="brand">
                        <a href="../product-adidas/adidas_1(no user).html"><h3>ADIDAS</h3></a>
                        <a href="../product-ultraboost/ub(no user).html"><p>ULTRA BOOST</p></a>
                        <a href="../product-nmd/nmd(no user).html"><p>NMD R1</p></a>
                    </div>
                    <div class="brand">
                        <a href="../product-nike/nike_1(no user).html"><h3>NIKE</h3></a>
                        <a href="../product-jordan1/jordan1_1(no user).html"><p>JORDAN 1</p></a>
                        <a href="../product-airmax97/am97(no user).html"><p>AIR MAX 97</p></a>
                        <a href="../product-af1/af1(no user).html"><p>AIR FORCE 1</p></a>
                    </div>
                    <div class="brand">
                        <a href="../product-yeezy/yeezy(no user).html"><h3>YEEZY</h3></a>
                        <a href="../product-yeezy350/yz350(no user).html"><p>350 V2</p></a>
                        <a href="../product-yeezy700/yz700(no user).html"><p>700 V2</p></a>
                    </div>
                    <div class="brand">
                        <a href="../product-vans/vans(no user).html"><h3>VANS</h3></a>
                        <a href="../product-vault_old_skool/vos(no user).html"><p>VAULT OLD SKOOL</p></a>
                        <a href="../product-authentic/vanAU(no user).html"><p>AUTHENTIC</p></a>
                        <a href="../product-acer_ni_sp/vanAC(no user).html"><p>ACER NI SP</p></a>
                    </div>
                    <div class="brand">
                        <a href="../product-balenciaga/balen(no user).html"><h3>BALENCIAGA</h3></a>
                        <a href="../product-balenciaga/balen(no user).html"><p>TRIPLE S</p></a>
                    </div>
                </div>
            </div>
            <div class="product_list">
                <?php
                // Kết nối database - THAY THẾ THÔNG TIN CỦA BẠN
                $conn = mysqli_connect("localhost", "username", "password", "database_name");
                if (!$conn) {
                    die("Connection failed: " . mysqli_connect_error());
                }

                // Thiết lập phân trang
                $products_per_page = 12;
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $page = max($page, 1); // Đảm bảo page không nhỏ hơn 1
                $offset = ($page - 1) * $products_per_page;

                // Xác định kiểu sắp xếp
                $sort = isset($_GET['sort']) ? $_GET['sort'] : '';
                $order_by = '';

                switch ($sort) {
                    case 'increase':
                        $order_by = 'ORDER BY (CASE WHEN discount_price > 0 THEN discount_price ELSE price END) ASC';
                        break;
                    case 'decrease':
                        $order_by = 'ORDER BY (CASE WHEN discount_price > 0 THEN discount_price ELSE price END) DESC';
                        break;
                    default:
                        $order_by = ''; // Không sắp xếp đặc biệt
                }

                // Xử lý tìm kiếm
                $search_condition = '';
                $current_search = '';
                if (isset($_GET['search']) && !empty($_GET['search'])) {
                    $search_term = mysqli_real_escape_string($conn, $_GET['search']);
                    $search_condition = "WHERE (name LIKE '%$search_term%' OR description LIKE '%$search_term%')";
                    $current_search = $_GET['search'];
                    
                    // Thêm điều kiện chỉ hiển thị sản phẩm BALENCIAGA khi đang ở trang BALENCIAGA
                    $search_condition .= " AND brand = 'BALENCIAGA'";
                } else {
                    // Nếu không có tìm kiếm, chỉ hiển thị sản phẩm BALENCIAGA
                    $search_condition = "WHERE brand = 'BALENCIAGA'";
                }

                // Truy vấn sản phẩm
                $sql = "SELECT * FROM products $search_condition $order_by LIMIT $products_per_page OFFSET $offset";
                $result = mysqli_query($conn, $sql);

                // Truy vấn tổng số sản phẩm (có điều kiện tìm kiếm nếu có)
                $sql_total = "SELECT COUNT(*) AS total_products FROM products $search_condition";
                $result_total = mysqli_query($conn, $sql_total);
                $row = mysqli_fetch_assoc($result_total);
                $total_products = $row['total_products'];
                $total_pages = ceil($total_products / $products_per_page);

                // Hiển thị thông báo nếu không tìm thấy sản phẩm
                $no_results = false;
                if (isset($_GET['search']) || $search_condition != '') {
                    if (mysqli_num_rows($result) == 0) {
                        $no_results = true;
                    }
                }
                ?>

                <div class="sort">
                    <p>Sort &#9660</p>
                    <ul class="sort_menu">
                        <li><a href="?<?php echo isset($_GET['search']) ? 'search='.urlencode($_GET['search']).'&' : ''; ?>sort=increase&page=1" style="text-decoration: none;color: black;">PRICE INCREASE</a></li>
                        <li><a href="?<?php echo isset($_GET['search']) ? 'search='.urlencode($_GET['search']).'&' : ''; ?>sort=decrease&page=1" style="text-decoration: none;color: black;">PRICE DECREASE</a></li>
                    </ul>
                </div>

                <div class="products">
                    <?php if ($no_results): ?>
                        <div class="no-results">
                            <p>No products found for "<?php echo htmlspecialchars($current_search); ?>"</p>
                            <p>Try different keywords or remove search filters</p>
                        </div>
                    <?php else: ?>
                        <?php while ($product = mysqli_fetch_assoc($result)): ?>
                            <div class="product_list_box" data-id="<?php echo $product['ID']; ?>">
                                <div class="image-name">
                                    <img src="<?php echo $product['image_url']; ?>" alt="">
                                    <h4><?php echo $product['name']; ?></h4>
                                </div>

                                <?php if ($product['discount_price'] < $product['price'] && $product['discount_price'] > 0): ?>
                                    <p>
                                        <span style="text-decoration: line-through; color: gray;">
                                            $<?php echo number_format($product['price'], 2); ?>
                                        </span>
                                        <span style="color: red;">
                                            $<?php echo number_format($product['discount_price'], 2); ?>
                                        </span>
                                    </p>
                                <?php else: ?>
                                    <p>$<?php echo number_format($product['price'], 2); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>

                <div class="change_page">
                    <?php if ($page > 1): ?>
                        <a href="?<?php 
                            echo isset($_GET['search']) ? 'search='.urlencode($_GET['search']).'&' : '';
                            echo isset($_GET['sort']) ? 'sort='.$_GET['sort'].'&' : '';
                            ?>page=<?php echo $page - 1; ?>"><p><u>PREVIOUS</u></p></a>
                    <?php else: ?>
                        <p><u>PREVIOUS</u></p>
                    <?php endif; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="?<?php 
                            echo isset($_GET['search']) ? 'search='.urlencode($_GET['search']).'&' : '';
                            echo isset($_GET['sort']) ? 'sort='.$_GET['sort'].'&' : '';
                            ?>page=<?php echo $page + 1; ?>"><div class="next_button">NEXT</div></a>
                    <?php else: ?>
                        <div class="next_button" style="background-color: gray; cursor: not-allowed;">NEXT</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="option_bottom">
        <div class="text_bottom">
            <div class="text1">
                <span>BRAND</span>
                <a href="../product-adidas/adidas_1(no user).html">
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
                <a href="../overview_page/overview(no user).html">
                    <p>OVERVIEW</p>
                </a>
                <a href="../history_page/history(no user).html">
                    <p>HISTORY</p>
                </a>
                <a href="../founder_page/founder(no user).html">
                    <p>FOUNDERS</p>
                </a>
                <a href="../objective_page/objective(no user).html">
                    <p>OBJECTIVES</p>
                </a>
            </div>

            <div class="text3">
                <span>HELP</span>
                <a href="../objective_page/objective(no user).html">
                    <p>PAY</p>
                </a>
                <a href="../objective_page/objective(no user).html">
                    <p>DELIVERY</p>
                </a>
                <a href="../objective_page/objective(no user).html">
                    <p>RETURN</p>
                </a>
            </div>

            <div class="text4">
                <span>CONTACT US</span>
                <a href="../objective_page/objective(no user).html">
                    <p>HOTLINE</p>
                </a>
                <a href="../objective_page/objective(no user).html">
                    <p>FACEBOOK</p>
                </a>
                <a href="../objective_page/objective(no user).html">
                    <p>INSTAGRAM</p>
                </a>
            </div>
        </div>
    </div>

    <div class="copyright">
        <p>© 2024 HSH STORE</p>
    </div>
</body>
</html>