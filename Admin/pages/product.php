<?php
    include '../includes/admin-check.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store Overview</title>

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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/admin/assets/fonts/stylesheet.css">
    <link rel="stylesheet" href="/admin/assets/styles/reset.css">
    <link rel="stylesheet" href="/admin/assets/styles/product.css">
    <link rel="stylesheet" href="/admin/assets/responsive/mobile-tablet-responsive.css">
    <link rel="stylesheet" href="/admin/assets/responsive/product-responsive.css">
</head>

<body>
    <!-- Header Tablet & Mobile -->
    <div class="nav-small">
        <label for="menu-checkbox" class="toggle-menu">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                <!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                <path fill="currentColor"
                    d="M0 96C0 78.3 14.3 64 32 64l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 128C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32L32 448c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z" />
            </svg>
        </label>
        <div class="sidebar__logo">
            <a href="">
                <img src="/admin/assets/images/logo/LOGO WHITE BACKGROUND.PNG" alt="logo">
                <p>HSH Store</p>
            </a>
        </div>
        <div class="sidebar__account">
            <!-- <img src="../assets/images/icon/admin_icon.png" alt="admin_icon">
            <p>Nguyen Van A</p> -->

        </div>
    </div>
    <!-- Menu Tablet & Mobile -->
    <div class="mobile-header">
        <input type="checkbox" name="" id="menu-checkbox" class="menu-checkbox" hidden>
        <label for="menu-checkbox" class="menu-overlay"></label>
        <div class="menu-drawer">
            <div class="sidebar__logo">
                <a href="">
                    <img src="/admin/assets/images/logo/cirlce_white.PNG" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/overview.php'">
                        <img src="/admin/assets/images/icon/overview_icon.png" alt="overview_icon">
                        <p>Overview</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/customer.php'">
                        <img src="/admin/assets/images/icon/customer_icon.png" alt="customer_icon">
                        <p>Customer</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/product.php'">
                        <img src="/admin/assets/images/icon/product_icon.png" alt="product_icon">
                        <p>Product</p>
                    </button>
                </div>
            </div>
            <div class="itemTab">
                <button class="button-16" onclick="window.location.href='/admin/pages/order.php'">
                    <img src="/admin/assets/images/icon/order_icon.png" alt="order_icon">
                    <p>Order</p>
                </button>
            </div>
            <div class="itemTab">
                <button class="button-16" onclick="window.location.href='/admin/pages/statistic.php'">
                    <img src="/admin/assets/images/icon/statistic_icon.png" alt="statistic_icon">
                    <p>Statistic</p>
                </button>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="/admin/assets/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-sub-menu">
                            <li><a href="sub_pages/1_1_profile.html">Profile</a></li>
                            <li><a href="/admin/index.html">Log out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- PC -->
    <div class="Container">
        <nav class="container__sidebar">
            <div class="sidebar__logo">
                <a href="">
                    <img src="/admin/assets/images/logo/cirlce_white.PNG" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/overview.php'">
                        <img src="/admin/assets/images/icon/overview_icon.png" alt="overview_icon">
                        <p>Overview</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/customer.php'">
                        <img src="/admin/assets/images/icon/customer_icon.png" alt="customer_icon">
                        <p>Customer</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/product.php'">
                        <img src="/admin/assets/images/icon/product_icon.png" alt="product_icon">
                        <p>Product</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/order.php'">
                        <img src="/admin/assets/images/icon/order_icon.png" alt="order_icon">
                        <p>Order</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/statistic.php'">
                        <img src="/admin/assets/images/icon/statistic_icon.png" alt="statistic_icon">
                        <p>Statistic</p>
                    </button>
                </div>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="/admin/assets/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-sub-menu">
                            <li><a href="sub_pages//1_1_profile.html">Profile</a></li>
                            <li><a href="/admin/index.html">Log out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="container__content">
            <div class="container-product">
                <div class="toolbar">
                </div>
                <!-- product list -->
                <div class="product">
                    <!-- lấy phân loại -->
                    <?php
                        // lấy phân loại người dùng đang chọn (mặc định là all = 0)
                        $categories_id;
                        if(isset($_GET['categories'])) $categories_id = (int)$_GET['categories'];
                        else $categories_id = 0;
                        // truy vấn lấy các loại phân loại hiện có trong db
                        include '../includes/connect.php';
                        $categories_db = $conn->query('select * from categories');
                        // lưu sản phẩm theo phân loại vào biến
                        if($categories_id == 0) {
                            $prod = $conn->query(
                                'SELECT p.*, c.name as category 
                                FROM products p JOIN categories c ON p.category_id = c.id'
                            );
                        } else {
                            $prod = $conn->query(
                                'SELECT p.*, c.name as category 
                                FROM products p JOIN categories c ON p.category_id = c.id
                                WHERE p.category_id = ' . $categories_id
                            );
                        }
                    ?>
                    <!-- hiện sản phẩm -->
                    <?php
                        if($prod->num_rows > 0){
                            while ($row = $prod->fetch_assoc()) {
                                // lấy 1 hình làm thumbnail
                                $thumb = $conn->query(
                                    'SELECT pi.image_url
                                    FROM products p JOIN product_images pi ON p.id = pi.product_id
                                    WHERE pi.product_id = ' . $row['id'] . ' 
                                    LIMIT 1'
                                );
                                $thumb_row = $thumb->fetch_assoc();
                                if($thumb->num_rows > 0) $img_url = '../../assets/shoes-img/' . $thumb_row['image_url'];
                                else $img_url = '../../assets/shoes-img/default-image.webp';
                                echo '
                                <div class="item-product">
                                    <a href="#!">
                                        <article>
                                            <img src="' . $img_url .'" alt="thumb" class="img_item">
                                            <p class="product-id">' . $row['id'] . '</p>
                                            <p class="product-name">' . $row['name'] . '</p>
                                            <p class="product-price">' . $row['price'] . '</p>
                                        </article>
                                    </a>
                                    
                                </div>
                                ';
                            }
                        } else {
                            echo 'No product found';
                        }
                     ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>