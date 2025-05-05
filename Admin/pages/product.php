<?php
    include '../includes/admin-check.php';
    include '../includes/connect.php';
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
    <!--reset css-->
    <link rel="stylesheet" href="../assets/styles/reset.css">
    <!-- font jetbrains -->
    <link rel="stylesheet" href="../../assets/fonts/stylesheet.css">
    <!--styles -->
    <link rel="stylesheet" href="../assets/styles/common.css">
    <link rel="stylesheet" href="../assets/styles/product.css">
</head>

<body>
    <div class="Container">
        <nav class="sidebar">
            <div class="sidebar__logo">
                <a href="">
                    <img src="../../assets/logo/circle_white.png" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <a href="overview.php" class="button-option">
                        <img src="../assets/images/icon/overview_icon.png" alt="overview_icon">
                        <span>Overview</span>
                    </a>
                </div>
                <div class="itemTab">
                    <a href="customer.php" class="button-option">
                        <img src="../assets/images/icon/customer_icon.png" alt="customer_icon">
                        <span>Customer</span>
                    </a>
                </div>
                <div class="itemTab">
                    <a href="product.php" class="button-option">
                        <img src="../assets/images/icon/product_icon.png" alt="product_icon">
                        <span>Product</span>
                    </a>
                </div>
                <div class="itemTab">
                    <a href="order.php" class="button-option">
                        <img src="../assets/images/icon/order_icon.png" alt="order_icon">
                        <span>Order</span>
                    </a>
                </div>
                <div class="itemTab">
                    <a href="statistic.php" class="button-option">
                        <img src="../assets/images/icon/statistic_icon.png" alt="statistic_icon">
                        <span>Statistic</span>
                    </a>
                </div>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="../assets/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-menu--group-redirect">
                            <li><a href="sub-page/detail-admin.php">Detail</a></li>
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
        <div class="content">
            <div class="container-product">
                <div class="toolbar">
                    <h1>Product Management</h1>
                    <button id="modal-add-product-btn">Add Product</button>
                </div>
                <!-- product list -->
                <div class="product">
                    <!-- lấy phân loại -->
                    <?php
                        // lấy phân loại người dùng đang chọn (mặc định là all = 0)
                        // $categories_id;
                        if(isset($_GET['categories'])) $categories_id = (int)$_GET['categories'];
                        else $categories_id = 0;
                        // truy vấn lấy các loại phân loại hiện có trong db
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
                                    FROM products p JOIN products_image pi ON p.id = pi.product_id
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
                                            <div class="row1">
                                            <span class="product-name">' . $row['name'] . '</span>
                                            </div>
                                            <div class="row2">
                                                <span class="product-brand">' . $row['brand'] . '</span>
                                            </div>
                                            
                                            <div class="row3">
                                                <span class="product-price">' . $row['price'] . '$</span>
                                                <span class="product-sold">Sold ' . $row['sold'] . '</span>
                                            </div>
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
                <input type="file" id="img_prod" name="img_prod[]" accept="image/*" multiple>
                <div id="preview"></div>

                <script>
                // Lắng nghe khi người dùng chọn file
                document.getElementById('img_prod').addEventListener('change', function(e) {
                    const preview = document.getElementById('preview');
                    preview.innerHTML = ''; // Xóa ảnh cũ nếu có
                    const files = e.target.files;

                    // Lặp qua từng file được chọn
                    for (let i = 0; i < files.length; i++) {
                        const file = files[i];

                        // Chỉ xử lý file ảnh
                        if (file.type.startsWith('image/')) {
                            const img = document.createElement('img');
                            img.src = URL.createObjectURL(file); // Tạo URL tạm để hiển thị
                            img.style.width = '200px';
                            img.style.margin = '10px';
                            preview.appendChild(img);
                        }
                    }
                });
                </script>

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
                    $uploadDir = "../../assets/shoes-img/";
                    $totalFiles = count($_FILES['img_prod']['name']);

                    for ($i = 0; $i < $totalFiles; $i++) {
                        $originalName = basename($_FILES['img_prod']['name'][$i]);
                        $targetFile = $uploadDir . uniqid() . "_" . $originalName;
                        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'avif'];

                        if (!in_array($imageFileType, $allowedTypes)) {
                            die("File type không hợp lệ: $imageFileType");
                        }

                        if (move_uploaded_file($_FILES['img_prod']['tmp_name'][$i], $targetFile)) {
                            $stmtImg = $conn->prepare("INSERT INTO products_image (product_id, image_url) VALUES (?, ?)");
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
    <!-- script -->
    <script src="../assets/script/product.js"></script>
</body>

</html>