<?php
include_once('user/config.php');
global $conn;

//     echo '<pre>';
// print_r($_SESSION);
// echo '</pre>';
$id = $_SESSION['id'] ?? NULL;
// if (!empty($id)) {
//     $query = $conn->query("SELECT * FROM users u JOIN customers c ON u.id = c.id WHERE u.id = '$id'");

//     if ($query && $query->num_rows > 0) {
//         $row = $query->fetch_assoc();

//         $_SESSION['image_url'] = (!empty($row['image_url'])) ? $row['image_url'] : "/user/customer_img/icon/user.png";

//     }

// }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store</title>
    <!--favicon-->
    <link rel="apple-touch-icon" sizes="57x57" href="assets/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="assets/favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="assets/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="assets/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="assets/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="assets/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="assets/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="assets/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="assets/favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="assets/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png">
    <link rel="manifest" href="assets/favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="../favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <!--reset css-->
    <link rel="stylesheet" href="user/assets/styles/reset.css">
    <!--common-->
    <link rel="stylesheet" href="user/assets/styles/common.css">
    <!--styles-->
    <link rel="stylesheet" href="user/assets/styles/home.css">
    <link rel="stylesheet" href="user/assets/styles/responsive/home_reponsive.css">
    <!--font-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
          rel="stylesheet">
</head>

<body>
<!-- Mobile & Tablet -->
<div class="mobile-header">
    <input type="checkbox" name="" id="menu-checkbox" class="menu-checkbox" hidden>
    <label for="menu-checkbox" class="menu-overlay"></label>
    <div class="menu-drawer">
        <a href="index.php"><img src="user/assets/IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>

        <div class="option">
            <div class="item"><a href="user/product-sales/sales(no user).html">SALE</a></div>
            <div class="item"><a href="user/product-newproduct/newproduct_1(no user).html">NEW PRODUCT</a></div>
            <div class="item">
                <ul>
                    <li><a href="user/product-adidas/adidas_1(no user).html">ADIDAS</a></li>
                    <li><a href="user/product-nike/nike_1(no user).html">NIKE</a></li>
                    <li><a href="user/product-yeezy/yeezy(no user).html">YEEZY</a></li>
                    <li><a href="user/product-vans/vans(no user).html">VANS</a></li>
                    <li><a href="user/product-balenciaga/balen(no user).html">BALENCIAGA</a></li>
                </ul>
            </div>
            <div class="item"><a href="user/product-male/male_1(no user).html">MALE</a></div>
            <div class="item"><a href="user/product-female/female_1(no user).html">FEMALE</a></div>
        </div>
    </div>
</div>
<!--PC-->
<div class="header-toolbar">
    <div class="logo">
        <a href="index.php">
            <img class="logo-img" src="user/assets/IMG_VID/LOGO/LOGO.PNG" alt="Logo">
        </a>
    </div>
    <div class="slogan">
        <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
    </div>
    <div class="right">
        <div class="bag">
            <a href="user/pages/bag.php">
                <img class="bag-img" src="user/assets/IMG_VID/icon/gio_hang.png" alt="bag">
            </a>
        </div>
        <div class="login-out">
            <?php
            if ($id == NULL) {
                echo '
                            <a href="user/pages/signin.php">
                                <p class="signin_button">Sign in</p>
                                <img class="user-img" src="user/assets/IMG_VID/icon/user.png" alt="user_img">
                            </a>';
            } else {
                $customer = $conn->query('SELECT * FROM customer_accounts 
                        JOIN customer_info_details 
                        ON customer_accounts.id = customer_info_details.customer_account_id 
                        WHERE customer_accounts.id =' . $id);
                $result = $customer->fetch_assoc();
                echo '
                            <a href="user/pages/userpage.php">
                            <p class="user_name">' . $result['last_name'] . ' ' . $result['first_name'] . '</p>';

                if ($result['image_url'] == NULL || $result['image_url'] == "") {
                    echo '<img class="user-img" src="user/assets/IMG_VID/icon/user2.png" alt="user_img">';
                } else {
                    echo '<img class="user-img" src="assets/customer_images/' . $result['image_url'] . '" alt="user_img">';
                }
            }
            echo '</a>';
            ?>
        </div>
    </div>
</div>

<!--product list-->
<div class="product-list">
    <div class="product-toolbar">
        <?php
        // Kiểm tra xem có category_id không, nếu có
        if (isset($_GET['category_id']) && is_numeric($_GET['category_id'])) {
            $category_id = (int)$_GET['category_id'];
            $category = $conn->query('SELECT * FROM categories WHERE id = ' . $category_id);
            if ($category && $category->num_rows > 0) {
                $row = $category->fetch_assoc();
                echo '<span class="name-type-product">' . $row['name'] . '</span>';
            }
        } else {
            echo '<span class="name-type-product">All Product</span>';
        }
        ?>
        <ul class="list-category-toolbar">
            <?php
            $category = $conn->query('SELECT * FROM categories');
            while ($row = $category->fetch_assoc()) {
                echo '<li class="item-category-toolbar">
                    <a href="?category_id=' . $row['id'] . '">' . $row['name'] . '</a>
                  </li>';
            }
            ?>
        </ul>
    </div>

    <div class="search">
        <form action="" method="get">
            <label for="search"></label>
            <input name="name-search" id="search" type="text" class="searchbox form-control" placeholder="Name search">

            <label for="category-search"></label>
            <select name="category_id" id="category-search" class="form-select">
                <?php
                $category = $conn->query('SELECT * FROM categories');
                echo '<option value="" disabled selected>Choose Category</option>';
                while ($row = $category->fetch_assoc()) {
                    echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                }
                ?>
            </select>

            <label for="brand-search"></label>
            <select name="brand" id="brand-search" class="form-select">
                <?php
                $brands = $conn->query('SELECT DISTINCT brand FROM products');
                echo '<option value="" disabled selected>Choose Brand</option>';
                while ($row = $brands->fetch_assoc()) {
                    echo '<option value="' . $row['brand'] . '">' . $row['brand'] . '</option>';
                }
                ?>
            </select>

            <label for="sex-search"></label>
            <select name="sex" id="sex-search" class="form-select">
                <option value="" disabled selected>Choose Sex</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="unisex">Unisex</option>
            </select>


            <label for="max-price-search"></label>
            <input type="number" name="max-price-search" id="max-price-search" class="form-control"
                   placeholder="Max price search" min="0">

            <button type="submit" name="search-submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <div class="list-group">
        <?php
        $category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
        $conditions = []; // mảng chứa các điều kiện

        if (!empty($_GET['name-search'])) {
            $name = $conn->real_escape_string($_GET['name-search']);
            $conditions[] = "products.name LIKE '%$name%'";
        }

        if (!empty($_GET['category_id'])) {
            $category_id = (int)$_GET['category_id'];
            $conditions[] = "products.category_id = $category_id";
        }

        if (!empty($_GET['brand'])) {
            $brand = $conn->real_escape_string($_GET['brand']);
            $conditions[] = "products.brand = '$brand'";
        }

        if (!empty($_GET['sex'])) {
            $sex = $conn->real_escape_string($_GET['sex']);
            $conditions[] = "products.sex = '$sex'";
        }

        if (!empty($_GET['max-price-search'])) {
            $maxPrice = (int)$_GET['max-price-search'];
            $conditions[] = "price <= $maxPrice";
        }

        // Gộp các điều kiện, nếu không có điều kiện thì WHERE 1 (luôn đúng)
        $where = count($conditions) > 0 ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $query = 'SELECT products.*, categories.name AS category_name 
          FROM products 
          JOIN categories ON products.category_id = categories.id ' . $where;

        $limitPerPage = 15;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $limitPerPage;
        $prod = $conn->query($query . ' LIMIT ' . $offset . ', ' . $limitPerPage);

        if ($prod->num_rows > 0) {
            while ($row = $prod->fetch_assoc()) {
                // Lấy ảnh đầu tiên của sản phẩm
                $thumb = $conn->query(
                    'SELECT image_url FROM product_images WHERE product_id = ' . $row['id'] . ' LIMIT 1'
                );
                $thumb_row = $thumb->fetch_assoc();
                if ($thumb->num_rows > 0) {
                    $img_url = 'assets/shoes-img/' . $thumb_row['image_url'];
                } else {
                    $img_url = 'assets/default-image.webp';
                }

                echo '
        <div class="item-product">
            <a href="user/pages/detail-product.php?id=' . $row['id'] . '">
                <article>
                    <img src="' . $img_url . '" alt="Ảnh sản phẩm" class="img_item">
                    <div class="product-info">
                        <span class="product-name">' . $row['name'] . '</span><br>
                        <span class="product-brand">' . $row['brand'] . '</span><br>
                        <span class="product-category">' . $row['category_name'] . '</span><br>
                        <span class="product-price">$' . number_format($row['price'], 2) . '</span>
                    </div>
                </article>
            </a>
        </div>
        ';
            }
        } else {
            echo '<p>No Product Found</p>';
        }
        ?>
    </div>
    <?php
    $count_query = "SELECT COUNT(*) AS total FROM products 
                    JOIN categories ON products.category_id = categories.id 
                    $where";
    $count_result = $conn->query($count_query);
    $total_rows = $count_result->fetch_assoc()['total'];
    $total_pages = ceil($total_rows / $limitPerPage);

    echo '<div class="pagination">';
    for ($i = 1; $i <= $total_pages; $i++) {
        // giữ lại các tham số GET khác
        $url = $_SERVER['PHP_SELF'] . '?' . http_build_query(array_merge($_GET, ['page' => $i]));
        echo '<a href="' . $url . '" class="page-link">' . $i . '</a> ';
    }
    echo '</div>';
    ?>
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
</body>

</html>