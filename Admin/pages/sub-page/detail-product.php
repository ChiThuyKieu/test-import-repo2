<?php
include '../../includes/admin-check.php';
include '../../includes/connect.php';
global $conn;
$id = (int)$_GET['id'];
// left join vì nếu chưa có ảnh thì vẫn đảm bảo lấy được thông tin bảng bên trái (products)
$stmt = $conn->prepare('SELECT * FROM products LEFT JOIN product_images ON products.id = product_images.product_id WHERE products.id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$prod = $result->fetch_assoc();
$stmt->close();

// ========= delete product =========
if (isset($_POST['delete-prod']) && $prod['sold'] > 0) {
    mysqli_query($conn, "UPDATE products SET hidden = 0 WHERE id =" . $id);
    echo '<script> alert("Product sold -> product has hidden"); </script>';
    echo '<script>window.location.href = "../product.php";</script>';
} else if (isset($_POST['delete-prod']) && $prod['sold'] == 0) {
    echo $id; // tính năng xóa sản phẩm
    echo '<script> 
            if(confirm("Are you sure you want to delete this product?")){
                const form = document.createElement("form");
                form.setAttribute("method", "post");
                form.setAttribute("action", "");
                const input = document.createElement("input");
                input.setAttribute("type", "hidden");
                input.setAttribute("name", "confirm-delete-prod");
                input.setAttribute("value", "true");
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }  
          </script>';
}
if (isset($_POST['confirm-delete-prod'])) {
    mysqli_query($conn, "DELETE FROM products WHERE id =" . $id);
    echo '<script> alert("Product has deleted"); </script>';
    echo '<script>window.location.href = "../product.php";</script>';
}

// ========= update product =========
if (isset($_POST['update-form'])) {
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity_received = $_POST['quantity_received'];
    $brand = $_POST['brand'];
    $color = $_POST['color'];
    $discount_price = $_POST['discount_price'];
    $size = $_POST['size'];
    $sex = $_POST['sex'];
    $sold = $_POST['sold'];

    $stmt = $conn->query("UPDATE products SET 
                                category_id = '$category',
                                price = '$price',
                                quantity_received = '$quantity_received',
                                brand = '$brand',
                                color = '$color',
                                discount_price = '$discount_price',
                                sold = '$sold',
                                size = '$size',
                                sex = '$sex' 
                                WHERE id = $id");
    if (isset($_FILES['img_prod']) && array_filter($_FILES['img_prod']['name'])) {
        // delete old image
        $stmtDeleteOldImage = $conn->query("DELETE FROM product_images WHERE product_id = $id");
        // new image
        $uploadDir = "../../../assets/shoes-img/";
        $totalFiles = count($_FILES['img_prod']['name']);

        for ($i = $totalFiles - 1; $i >= 0; $i--) {
            $originalName = basename($_FILES['img_prod']['name'][$i]);
            $urlName = uniqid() . "_" . $originalName;
            $imageFileType = strtolower(pathinfo($urlName, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'avif'];

            if (!in_array($imageFileType, $allowedTypes)) {
                die("File type không hợp lệ: $imageFileType");
            }
            $uploadFilePath = $uploadDir . $urlName;
            if (move_uploaded_file($_FILES['img_prod']['tmp_name'][$i], $uploadFilePath)) {
                $stmtImg = $conn->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)");
                $stmtImg->bind_param("is", $id, $urlName);
                $stmtImg->execute();
                $stmtImg->close();
            } else {
                echo "Không thể upload ảnh: " . $originalName;
            }
        }
    }
    header('Location: detail-product.php?id=' . $id);
    exit();
}

if (isset($_POST['update-desc'])) {
    $description = $_POST['description'];
    $stmt = $conn->prepare("UPDATE products SET description = ? WHERE id = $id");
    $stmt->bind_param("s", $description);
    $stmt->execute();
    header('Location: detail-product.php?id=' . $id);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Product</title>
    <link rel="stylesheet" href="../../assets/styles/reset.css">
    <link rel="stylesheet" href="../../assets/styles/sub_styles/detail_product.css">
    <link rel="stylesheet" href="../../assets/styles/common.css">
</head>

<body>
    <div class="header">
        <div class="fixed">
            <div class="back-page">
                <a href="../product.php" class="back-btn">Back</a>
            </div>
            <div class="name-prod">
                <h1 class="heading"><?= $prod['name'] ?></h1>
            </div>
            <div class="delete-action">
                <form action="" method="post" class="delete-form">
                    <button class="delete-btn" name="delete-prod">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <div class="group-image">
        <?php
    // all image
    while ($row = $result->fetch_assoc()) {
        echo '<img src="../../../assets/shoes-img/' . $row['image_url'] . '" alt="shoes" class="image-prod">';
    }
    ?>
    </div>
    <div class="group">
        <div class="left">
            <form action="" method="post">
                <label for="desc">Description</label>
                <textarea id="desc" name="description" rows="52"
                    spellcheck="false"><?= $prod['description'] ?></textarea>
                <button type="submit" name="update-desc" class="update-btn">update description</button>
            </form>
        </div>
        <div class="right">
            <form action="" method="post" class="form-update" enctype="multipart/form-data">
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
                <label for="category_id">Category</label>
                <select name="category" id="category_id" class="category-btn">';
                    <?php
                // lấy option hiện tại trong db và tên
                $stmt = $conn->query('SELECT * FROM categories WHERE id =' . $prod['category_id']);
                $row = $stmt->fetch_assoc();
                echo '<option value="' . $prod['category_id'] . '">' . $row['name'] . '</option>';
                // lấy các option còn lại
                $stmt = $conn->query('SELECT * FROM categories WHERE id !=' . $prod['category_id']);
                while ($row = $stmt->fetch_assoc()) {
                    echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                }
                ?>
                </select>
                <?php
            echo '
            <label for="price">Price</label>
            <input type="number" name="price" value="' . $prod['price'] . '"><br>
    
            <label for="quantity_received">Quantity Received</label>
            <input type="number" name="quantity_received" value="' . $prod['quantity_received'] . '"><br>
    
            <label for="brand">Brand</label>
            <input type="text" name="brand" value="' . $prod['brand'] . '"><br>
    
            <label for="color">Color</label>
            <input type="text" name="color" value="' . $prod['color'] . '"><br>
    
            <label for="discount_price">Discount Price</label>
            <input type="number" name="discount_price" value="' . $prod['discount_price'] . '"><br>
    
            <label for="size">Size</label>
            <input type="text" name="size" value="' . $prod['size'] . '"><br>
    
            <label for="sex">Sex</label>
            <select name="sex" id="sex">
                <option value="' . $prod['sex'] . '">' . $prod['sex'] . '</option>
                <option value="male">male</option>
                <option value="female">female</option>
                <option value="other">other</option>
            </select>
    
            <label for="sold">Sold</label>
            <input type="number" name="sold" value="' . $prod['sold'] . '"><br>

            <button type="submit" name="update-form" class="update-btn">Update</button>
        </form>
    </div>
</div>';
            ?>

                <?php

            ?>
</body>

</html>