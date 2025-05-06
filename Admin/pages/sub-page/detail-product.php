<?php
include '../../includes/admin-check.php';
include '../../includes/connect.php';
global $conn;
$id = (int)$_GET['id'];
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
<?php
$db = $conn->query('SELECT * FROM products WHERE id = ' . $id);
$prod = $db->fetch_assoc();

// name heading
echo '
            <div class="header">
                    <div class="fixed">
                        <div class="back-page">
                            <a href="../product.php" class="back-btn">Back</a>
                        </div>
                        <div class="name-prod">
                            <h1 class="heading">' . $prod['name'] . '</h1>
                        </div>
                        <div class="delete-action">
                            <button class="delete-btb" name="delete-prod" data-id = " ' . $prod['id'] . ' ">Delete</button>
                        </div>  
                    </div>
            </div>';

if (isset($_POST['delete-prod'])) {
    $id = (int)$_POST['delete-prod'];
}

// image
$db = $conn->query('SELECT * FROM product_images WHERE product_id = ' . $id);
echo '<div class="group-image">';
while ($row = $db->fetch_assoc()) {
    echo '<img src="../../../assets/shoes-img/' . $row['image_url'] . '" alt="shoes" class="image-prod">';
}
echo '</div>';

echo '
            <div class="group">
                <div class="left">
                    <label for="desc">Description</label>
                    <textarea id="desc" rows="52" spellcheck="false" >' . $prod['description'] . '</textarea>
                </div>';


echo '
            <div class="right">
                <form action="">
                    <label for="price">Price</label>
                    <input type="number" value="' . $prod['price'] . '"><br>

                    <label for="quantity_received">Quantity Received</label>
                    <input type="number" value="' . $prod['quantity_received'] . '"><br>

                    <!-- <label for="category_id">Category ID</label>
                    <input type="number" value="' . $prod['category_id'] . '"><br> -->

                    <label for="brand">Brand</label>
                    <input type="text" value="' . $prod['brand'] . '"><br>

                    <label for="color">Color</label>
                    <input type="text" value="' . $prod['color'] . '"><br>

                    <label for="discount_price">Discount Price</label>
                    <input type="number" value="' . $prod['discount_price'] . '"><br>

                    <label for="size">Size</label>
                    <input type="text" value="' . $prod['size'] . '"><br>

                    <label for="sex">Sex</label>
                    <input type="text" value="' . $prod['sex'] . '"><br>

                    <label for="sold">Sold</label>
                    <input type="number" value="' . $prod['sold'] . '"><br>

                    <label for="hidden">Hidden</label>
                    <input type="number" value="' . $prod['hidden'] . '"><br>
                    
                    <button type="submit">Change</button>
                </form>
            </div>
        </div>'
?>

</body>

</html>