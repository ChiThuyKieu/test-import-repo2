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
                        <ul class="account-menu--group-redirect">
                            <li><a href="#!">Detail</a></li>
                            <li>
                                <form action="" method="post">
                                    <button name="log-out">log out</button>
                                </form>
                                <?php
                                    if(isset($_POST['log-out'])) {
                                            session_destroy();
                                            echo '<script>window.location.href = "../index.php";</script>';
                                            exit();
                                        }
                                    ?>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="container__content">
            <div class="container-product">
                <div class="toolbar">
                    <h1>Product Manager</h1>
                    <button id="modal-add-product-btn">Add Product</button>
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
                                FROM products p JOIN categories c ON p.category_id = c.id
                                WHERE hidden = 1'
                            );
                        } else {
                            $prod = $conn->query(
                                'SELECT p.*, c.name as category 
                                FROM products p JOIN categories c ON p.category_id = c.id
                                WHERE p.category_id = ' . $categories_id . 'hidden = 1'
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
                                else $img_url = '../../assets/default-image.webp';
                                echo '
                                <div class="item-product">
                                    <a href="sub-page/detail-product.php?id='. $row['id'] .' ">
                                        <article>
                                            <img src="' . $img_url .'" alt="thumb" class="img_item">
                                            <p class="product-id">' . $row['id'] . '</p>
                                            <p class="product-name">' . $row['name'] . '</p>
                                            <p class="product-price">' . $row['price'] . '$</p>
                                        </article>
                                    </a>
                                    <div class="action">
                                        <form method="POST">
                                            <input type="hidden" name="product_id" value="' . $row['id'] . '">
                                            <button type="submit" name="delete_prod" class="modal-delete-product-btn">Delete</button>
                                        </form>
                                    </div>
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

    <!-- modal -->
    <!-- add product modal -->
    <!-- Add Product Modal -->
    <div class="modal modal-add-product">
        <div class="modal-content modal__add-product">
            <h2 class="title">Add Product</h2>
            <span class="close-btn close-btn-add">x</span>
            <form id="addProductForm" action="" method="POST" enctype="multipart/form-data">
                <label for="name_prod">Name</label>
                <input type="text" id="name_prod" name="name_prod" required><br>

                <label for="category_prod">Category</label>
                <select id="category_prod" name="category_prod">
                    <?php
                        include '../includes/connect.php';
                        $categoriesDb = $conn->query("SELECT * FROM categories");
                        if ($categoriesDb->num_rows > 0) {
                            while ($row = $categoriesDb->fetch_assoc()) {
                                echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                            }
                        } else {
                            echo '<option value="not-found-category">Not found category</option>';
                        }
                    ?>
                </select><br>

                <label for="img_prod">Image</label>
                <input type="file" id="img_prod" name="img_prod[]" accept="image/*" multiple><br>

                <label for="price_prod">Price</label>
                <input type="number" id="price_prod" name="price_prod"><br>

                <label for="quantity_prod">Quantity</label>
                <input type="number" id="quantity_prod" name="quantity_prod"><br>

                <label for="brand_prod">Brand</label>
                <input type="text" id="brand_prod" name="brand_prod"><br>

                <label for="color_prod">Color</label>
                <input type="text" id="color_prod" name="color_prod"><br>

                <label for="discount_price_prod">Discount Price</label>
                <input type="number" id="discount_price_prod" name="discount_price_prod"><br>

                <label for="size_prod">Size</label>
                <input type="text" id="size_prod" name="size_prod"><br>

                <label for="sex_prod">Sex:</label>
                <select id="sex_prod" name="sex_prod">
                    <option value="unisex">Unisex</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select><br>

                <label for="sold_prod">Sold</label>
                <input type="number" id="sold_prod" name="sold_prod"><br>

                <button type="submit" name="add_product">Add Product</button>
            </form>

            <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
                    include '../includes/connect.php';
                    // Lấy dữ liệu từ form
                    $nameProd = $_POST['name_prod'];
                    $categoryId = $_POST['category_prod'];
                    $priceProd = $_POST['price_prod'];
                    $quantityProd = $_POST['quantity_prod'];
                    $brandProd = $_POST['brand_prod'];
                    $colorProd = $_POST['color_prod'];
                    $discountPrice = $_POST['discount_price_prod'];
                    $sizeProd = $_POST['size_prod'];
                    $sexProd = $_POST['sex_prod'];
                    $soldProd = $_POST['sold_prod'];

                    // Thêm sản phẩm
                    $stmt = $conn->prepare("INSERT INTO products (name, price, inventory, category_id, brand, color, discount_price, size, sex, sold)
                                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("siiissdssi", $nameProd, $priceProd, $quantityProd, $categoryId, $brandProd, $colorProd, $discountPrice, $sizeProd, $sexProd, $soldProd);
                    $stmt->execute();
                    $productId = $conn->insert_id; // lấy id sản phẩm vừa thêm

                    // Upload ảnh
                    $uploadDir = "../../assets/";
                    $totalFiles = count($_FILES['img_prod']['name']);

                    for ($i = 0; $i < $totalFiles; $i++) {
                        $originalName = basename($_FILES['img_prod']['name'][$i]);
                        $targetFile = $uploadDir . uniqid() . "_" . $originalName;
                        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

                        if (!in_array($imageFileType, $allowedTypes)) {
                            die("File type không hợp lệ: $imageFileType");
                        }

                        if (move_uploaded_file($_FILES['img_prod']['tmp_name'][$i], $targetFile)) {
                            $stmtImg = $conn->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)");
                            $stmtImg->bind_param("is", $productId, $targetFile);
                            $stmtImg->execute();
                            $stmtImg->close();
                        } else {
                            echo "Không thể upload ảnh: " . $originalName;
                        }
                    }
                    echo '<script>
                    alert("thêm thành công");
                    window.location.href = window.location.href;</script>';
                }
                ?>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div class="modal modal-edit-product">
        <div class="modal-content modal__edit-product">
            <h2 class="title">Edit Product</h2>
            <span class="close-btn close-btn-edit">x</span>

            <label for="edit-name">Name:</label>
            <input type="text" id="edit-name" name="name" required><br>

            <label for="edit-price">Price:</label>
            <input type="number" id="edit-price" name="price" required><br>

            <label for="edit-quantity">Quantity:</label>
            <input type="number" id="edit-quantity" name="quantity" required><br>

            <label for="edit-category">Category</label>
            <select id="edit-category" name="category">
                <?php
                    include '../includes/connect.php';
                    $categories_db = $conn->query('select * from categories');
                    if($categories_db->num_rows > 0){
                        while($row = $categories_db->fetch_assoc()){
                            echo '<option value="'. $row['name'] .'">'. $row['name'] .'</option>';
                        }
                    } else {
                        echo '<option value="not-found-category">Not found category</option>';
                    }
                ?>
            </select><br>

            <label for="edit-brand">Brand:</label>
            <input type="text" id="edit-brand" name="brand"><br>

            <label for="edit-color">Color:</label>
            <input type="text" id="edit-color" name="color"><br>

            <label for="edit-discount-price">Discount Price:</label>
            <input type="number" id="edit-discount-price" name="discount_price"><br>

            <label for="edit-size">Size:</label>
            <input type="text" id="edit-size" name="size"><br>

            <label for="edit-sex">Sex:</label>
            <select id="edit-sex" name="sex">
                <option value="unisex">Unisex</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
            </select><br>

            <label for="edit-detail-url">Detail URL (slug):</label>
            <input type="text" id="edit-detail-url" name="detail_url"><br>

            <button type="submit">Save Changes</button>
        </div>
    </div>


    <?php
        if (isset($_POST['delete_prod'])) {
            $productIDdelete = $_POST['product_id'];

            $checkSoldProduct = $conn->query("SELECT sold FROM products WHERE id = $productIDdelete");

            if ($checkSoldProduct && $checkSoldProduct->num_rows > 0) {
                $row = $checkSoldProduct->fetch_assoc();

                if ($row['sold'] > 0) {
                    // Nếu đã bán -> ẩn
                    $conn->query("UPDATE products SET hidden = 1 WHERE id = $productIDdelete");
                    echo "<script>alert('Sản phẩm đã bán, đã được ẩn khỏi trang web.'); window.location.href = window.location.href;</script>";
                } else {
                    // Nếu chưa bán -> hỏi xác nhận
                    echo "<script>
                            if (confirm('Sản phẩm chưa được bán. Bạn có chắc chắn muốn xoá không?')) {
                                const form = document.createElement('form');
                                form.method = 'POST';
                                form.action = '';
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = 'confirm_delete_prod';
                                input.value = '$productIDdelete';
                                form.appendChild(input);
                                document.body.appendChild(form);
                                form.submit();
                            }
                        </script>";
                }
            }
        }

        // Xử lý sau khi xác nhận xoá
        if (isset($_POST['confirm_delete_prod'])) {
            $id = $_POST['confirm_delete_prod'];
            $conn->query("DELETE FROM products WHERE id = $id");
            echo "<script>alert('Đã xoá sản phẩm.'); window.location.href = window.location.href;</script>";
        }
    ?>

    <!-- Delete Product Modal -->
    <!-- <div class="modal modal-delete-product">
        <div class="modal-content modal__delete-product">
            <h2 class="title">Delete Product</h2>
            <span class="close-btn close-btn-delete">x</span>

            <p>Are you sure you want to delete this product?</p>

            <form action="delete-product.php" method="POST">
                <input type="hidden" id="delete-product-id" name="product_id">
                <button type="submit">Yes, Delete</button>
                <button type="button" class="cancel-btn">Cancel</button>
            </form>
        </div>
    </div> -->

    <!-- script -->
    <script src="../assets/script/product.js"></script>
</body>

</html>