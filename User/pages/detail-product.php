<?php
include '../config.php';
global $conn;
$id_customer = $_SESSION['id'] ?? NULL;
$id_prod = $_GET['id'];
$stmt = $conn->prepare('SELECT p.*, pi.*, c.name AS name_category, c.id AS id_category FROM products p LEFT JOIN product_images pi ON p.id = pi.product_id JOIN categories c ON p.category_id = c.id WHERE p.id = ?');
$stmt->bind_param('i', $id_prod);
$stmt->execute();
$result = $stmt->get_result();
$prod = $result->fetch_assoc();
$stmt->close();

// add to bags
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_bag'])) {
    $size = $_POST['size'] ?? '';
    $color = $_POST['color'] ?? '';
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Check if a user is logged in
    if (!isset($_SESSION['id']) || $id_customer == NULL) {
        // User is not logged in, redirect to login page
        header('Location: signin.php?id_prod=' . $id_prod);
        exit;
    }

    // Check product availability and stock
    $stmt = $conn->prepare("SELECT quantity_received, sold FROM products WHERE id = ?");
    $stmt->bind_param("i", $id_prod);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        die('Product not found');
    }
    $product = $result->fetch_assoc();
    if ($quantity > ($product['quantity_received'] - $product['sold'])) {
        die('Not enough stock available');
    }


    // check bag already exits (same color, size)
    $stmt = $conn->prepare('SELECT * FROM bags WHERE customer_account_id = ? AND size = ? AND color = ?');
    $stmt->bind_param("iss", $id_customer, $size, $color);
    if($stmt->execute()){
        $result = $stmt->get_result();
        if ($result->num_rows>0){
            $row = $result->fetch_assoc();
            $newQuantity = $row['quantity'] + $quantity;
            $updateQ = $conn->prepare("UPDATE bags SET quantity = ? WHERE customer_account_id = ? AND size = ? AND color = ?");
            $updateQ->bind_param("iiss", $newQuantity, $id_customer, $size, $color);
            $updateQ->execute();
        } else {
            // Add to the bag table
            $stmt = $conn->prepare("INSERT INTO bags (customer_account_id, product_id, size, quantity, color) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iisis", $id_customer, $id_prod, $size, $quantity, $color);
        
            if (!$stmt->execute()) {
                die('Failed to add product to bag: ' . $conn->error);
            }
            $stmt->close();
        }
    }
    header('Location: detail-product.php?id=' . $id_prod);
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $prod['name'] ?></title>
    <link rel="stylesheet" href="../assets/styles/reset.css">
    <link rel="stylesheet" href="../assets/styles/product-detail.css">
    <link rel="stylesheet" href="../assets/styles/common.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="header-toolbar">
        <div class="logo">
            <a href="../../index.php">
                <!--            <img class="logo-img" src="../assets/IMG_VID/LOGO/LOGO.PNG" alt="Logo">-->
                Back
            </a>
        </div>
        <div class="slogan">
            <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
        </div>
        <div class="right">
            <div class="bag">
                <a href="bag.php">
                    <img class="bag-img" src="../assets/IMG_VID/icon/gio_hang.png" alt="bag">
                    <?php
                if ($id_customer == NULL) {
                    echo '<span class="bag-count">0</span>';
                } else {
                    $count = $conn->query('SELECT COUNT(*) AS total FROM bags WHERE customer_account_id = ' . $id_customer);
                    $count_row = $count->fetch_assoc();
                    echo '<span class="bag-count">' . $count_row['total'] . '</span>';
                }
                ?>
                </a>
            </div>
            <div class="login-out">
                <?php
            if ($id_customer == NULL) {
                echo '
                            <a href="signin.php">
                                <p class="signin_button">Sign in</p>
                                <img class="user-img" src="../assets/IMG_VID/icon/user.png" alt="user_img">
                            </a>';
            } else {
                $customer = $conn->query('SELECT * FROM customer_accounts 
                        JOIN customer_info_details 
                        ON customer_accounts.id = customer_info_details.customer_account_id 
                        WHERE customer_accounts.id =' . $id_customer);
                $result = $customer->fetch_assoc();
                echo '
                            <a href="user/pages/userpage.php">
                            <p class="user_name">' . $result['last_name'] . ' ' . $result['first_name'] . '</p>';

                if ($result['image_url'] == NULL || $result['image_url'] == "") {
                    echo '<img class="user-img" src="../assets/IMG_VID/icon/user2.png" alt="user_img_NULL">';
                } else {
                    echo '<img class="user-img" src="../../assets/customer_images/' . $result['image_url'] . '" alt="user_img_NOT_NULL">';
                }
            }
            echo '</a>';
            ?>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Product Detail Section -->
        <div class="product-detail">
            <!-- Product Images Gallery -->
            <div class="product-gallery">
                <div class="main-image">
                    <img src="../../assets/shoes-img/<?= $prod['image_url'] ?>" alt="<?= $prod['name'] ?>"
                        id="mainImage">
                </div>
                <div class="thumbnail-container">
                    <?php
                // Reset result pointer
                $stmt = $conn->prepare('SELECT * FROM product_images WHERE product_id = ?');
                $stmt->bind_param('i', $id_prod);
                $stmt->execute();
                $images = $stmt->get_result();
                $stmt->close();

                while ($img = $images->fetch_assoc()) {
                    echo '<div class="thumbnail" onclick="changeImage(\'../../assets/shoes-img/' . $img['image_url'] . '\')">
                                <img src="../../assets/shoes-img/' . $img['image_url'] . '" alt="' . $prod['name'] . ' thumbnail">
                              </div>';
                }
                ?>
                </div>
            </div>

            <!-- Product Information -->
            <div class="product-info">
                <h1 class="product-title"><?= $prod['name'] ?></h1>

                <div class="product-price">
                    <?php if ($prod['price'] && $prod['discount_price'] < $prod['price']) { ?>
                    <span class="original-price">$<?= number_format($prod['price'], 2) ?></span>
                    <span class="sale-price">$<?= number_format($prod['discount_price'], 2) ?></span>
                    <?php } else { ?>
                    <span class="current-price">$<?= number_format($prod['price'], 2) ?></span>
                    <?php } ?>
                </div>

                <div class="product-rating">
                    <?php
                $rating = $prod['rating'] ?? 4.5; // Default to 4.5 if not available
                $fullStars = floor($rating);
                $halfStar = $rating - $fullStars >= 0.5;

                for ($i = 1; $i <= 5; $i++) {
                    if ($i <= $fullStars) {
                        echo '<i class="fas fa-star"></i>';
                    } elseif ($i == $fullStars + 1 && $halfStar) {
                        echo '<i class="fas fa-star-half-alt"></i>';
                    } else {
                        echo '<i class="far fa-star"></i>';
                    }
                }
                ?>
                    <span class="rating-count">(<?= $prod['review_count'] ?? 0 ?> reviews)</span>
                </div>

                <div class="product-description">
                    <p><?= $prod['description'] ?></p>
                </div>

                <!-- Product Options Form -->
                <form method="POST" action="">
                    <input type="hidden" name="product_id" value="<?= $id_prod ?>">

                    <div class="product-options">
                        <?php if ($prod['size'] ?? false) { ?>
                        <div class="option-group">
                            <label for="size">Size:</label>
                            <div class="size-options">
                                <?php
                                $sizes = explode(',', $prod['size']);
                                foreach ($sizes as $size) {
                                    $size = trim($size);
                                    echo '<label class="size-option">
                                <input type="radio" name="size" value="' . $size . '" required style="opacity:0; position:absolute;" >
                                <span>' . $size . '</span>
                              </label>';
                                }
                                ?>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if ($prod['color'] ?? false) { ?>
                        <div class="option-group">
                            <label for="color">Color:</label>
                            <div class="color-options">
                                <?php
                                $colors = explode(',', $prod['color']);
                                $colorCodes = [
                                    'Black' => '#000000',
                                    'White' => '#eaeaea',
                                    'Red' => '#ff4c4c',
                                    'Green' => '#00c4ff',
                                    'Blue' => '#00c4ff',
                                    'Pink' => '#ff4c4c',
                                ];

                                foreach ($colors as $color) {
                                    $color = trim($color);
                                    $colorStyle = isset($colorCodes[$color]) ?
                                        'background-color: ' . $colorCodes[$color] . ';' :
                                        'background-color: ' . $color . ';';

                                    $border = ($color == 'White') ? 'border: 1px solid #ddd;' : '';

                                    echo '<label class="color-option" style="' . $colorStyle . $border . '">
                                <input type="radio" name="color" value="' . $color . '" required style="opacity:0; position:absolute;">
                                <span class="sr-only">' . $color . '</span>
                              </label>';
                                }
                                ?>
                            </div>
                        </div>
                        <?php } ?>

                        <div class="option-group">
                            <label for="quantity">Quantity:</label>
                            <div class="quantity-selector">
                                <input type="number" id="quantity" name="quantity" value="1" min="1"
                                    max="<?= $prod['quantity_received'] - $prod['sold'] ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Add to Cart Button -->
                    <div class="product-actions">
                        <button type="submit" class="add-to-cart-btn" name="add_to_bag">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                        <button type="button" class="wishlist-btn">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                </form>

                <!-- Product Meta Information -->
                <div class="product-meta">
                    <div class="meta-item">
                        <i class="fas fa-check-circle"></i>
                        <span>In Stock</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-truck"></i>
                        <span>Free Shipping</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-undo"></i>
                        <span>30-Day Returns</span>
                    </div>
                </div>

                <!-- Product Categories and Tags -->
                <div class="product-categories">
                    <span>Category: </span>
                    <a
                        href="../../?category_id=<?= $prod['id_category'] ?>"><?= $prod['name_category'] ?? 'Uncategorized' ?></a>
                </div>

                <!-- Social Sharing -->
                <div class="social-sharing">
                    <span>Share: </span>
                    <a href="https://www.facebook.com/thaiquanghieuu" class="social-icon"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-pinterest-p"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>

        <!-- Product Tabs -->
        <div class="product-tabs">
            <div class="tabs-header">
                <button class="tab-btn active" data-tab="description">Description</button>
                <button class="tab-btn" data-tab="specifications">Specifications</button>
                <button class="tab-btn" data-tab="reviews">Reviews</button>
            </div>
            <div class="tabs-content">
                <div class="tab-panel active" id="description">
                    <h3>Product Description</h3>
                    <p><?= $prod['long_description'] ?? $prod['description'] ?></p>
                </div>
                <div class="tab-panel" id="specifications">
                    <h3>Product Specifications</h3>
                    <table class="specs-table">
                        <tr>
                            <th>Dimensions</th>
                            <td><?= $prod['dimensions'] ?? 'N/A' ?></td>
                        </tr>
                        <tr>
                            <th>Weight</th>
                            <td><?= $prod['weight'] ?? 'N/A' ?> kg</td>
                        </tr>
                        <tr>
                            <th>Materials</th>
                            <td><?= $prod['materials'] ?? 'N/A' ?></td>
                        </tr>
                        <tr>
                            <th>Warranty</th>
                            <td><?= $prod['warranty'] ?? '1 year' ?></td>
                        </tr>
                    </table>
                </div>
                <div class="tab-panel" id="reviews">
                    <h3>Customer Reviews</h3>
                    <div class="reviews-summary">
                        <div class="average-rating">
                            <span class="rating-value"><?= $prod['rating'] ?? '4.5' ?></span>
                            <div class="stars">
                                <?php
                            $rating = $prod['rating'] ?? 4.5;
                            $fullStars = floor($rating);
                            $halfStar = $rating - $fullStars >= 0.5;

                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $fullStars) {
                                    echo '<i class="fas fa-star"></i>';
                                } elseif ($i == $fullStars + 1 && $halfStar) {
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            ?>
                            </div>
                            <span class="review-count"><?= $prod['review_count'] ?? '0' ?> reviews</span>
                        </div>
                    </div>

                    <!-- Sample Reviews - In a real application, you would fetch these from the database -->
                    <div class="reviews-list">
                        <div class="review-item">
                            <div class="reviewer-info">
                                <img src="../../assets/default-image.webp" alt="Reviewer" class="reviewer-avatar">
                                <div class="reviewer-details">
                                    <h4>John Doe</h4>
                                    <div class="review-date">June 15, 2023</div>
                                </div>
                            </div>
                            <div class="review-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="review-content">
                                <p>Great product! Exactly as described and arrived quickly. Would definitely recommend.
                                </p>
                            </div>
                        </div>

                        <div class="review-item">
                            <div class="reviewer-info">
                                <img src="../../assets/default-image.webp" alt="Reviewer" class="reviewer-avatar">
                                <div class="reviewer-details">
                                    <h4>Jane Smith</h4>
                                    <div class="review-date">May 28, 2023</div>
                                </div>
                            </div>
                            <div class="review-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                            </div>
                            <div class="review-content">
                                <p>Good quality for the price. Shipping was a bit slow but the product itself is
                                    excellent.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Write a Review Form -->
                    <div class="write-review">
                        <h3>Write a Review</h3>
                        <form id="review-form" action="" method="post">
                            <input type="hidden" name="product_id" value="<?= $id_prod ?>">

                            <div class="form-group">
                                <label for="rating">Your Rating:</label>
                                <div class="rating-selector">
                                    <i class="far fa-star" data-rating="1"></i>
                                    <i class="far fa-star" data-rating="2"></i>
                                    <i class="far fa-star" data-rating="3"></i>
                                    <i class="far fa-star" data-rating="4"></i>
                                    <i class="far fa-star" data-rating="5"></i>
                                </div>
                                <input type="hidden" name="rating" id="rating-value" value="0">
                            </div>

                            <div class="form-group">
                                <label for="review-title">Review Title:</label>
                                <input type="text" id="review-title" name="title" required>
                            </div>

                            <div class="form-group">
                                <label for="review-content">Your Review:</label>
                                <textarea id="review-content" name="content" rows="5" required></textarea>
                            </div>

                            <button type="submit" class="submit-review-btn">Submit Review</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <div class="related-products">
            <h2>You May Also Like</h2>
            <div class="products-grid">
                <?php
            // Fetch related products
            $stmt = $conn->prepare('
                                    SELECT p.*, pi.image_url 
                                    FROM products p 
                                    LEFT JOIN (
                                        SELECT product_id, MIN(image_url) AS image_url 
                                        FROM product_images 
                                        GROUP BY product_id
                                    ) pi ON p.id = pi.product_id
                                    WHERE p.category_id = ? AND p.id != ? 
                                    LIMIT 4');

            $category_id = $prod['category_id'] ?? 0;
            $stmt->bind_param('ii', $category_id, $id_prod);
            $stmt->execute();
            $related = $stmt->get_result();
            $stmt->close();

            while ($rel_prod = $related->fetch_assoc()) {
                ?>
                <div class="product-card">
                    <a href="detail-product.php?id=<?= $rel_prod['id'] ?>">
                        <div class="product-image">
                            <img src="../../assets/shoes-img/<?= $rel_prod['image_url'] ?>"
                                alt="<?= $rel_prod['name'] ?>">
                        </div>
                        <div class="product-details">
                            <h3 class="product-title"><?= $rel_prod['name'] ?></h3>
                            <div class="product-price">
                                <?php if ($rel_prod['price'] && $rel_prod['price'] < $rel_prod['price']) { ?>
                                <span class="original-price">$<?= number_format($rel_prod['price'], 2) ?></span>
                                <span class="sale-price">$<?= number_format($rel_prod['price'], 2) ?></span>
                                <?php } else { ?>
                                <span class="current-price">$<?= number_format($rel_prod['price'], 2) ?></span>
                                <?php } ?>
                            </div>
                        </div>
                    </a>
                    <!-- <button class="quick-add-btn" onclick="">Quick Add</button> -->
                </div>
                <?php
            }
            ?>
            </div>
        </div>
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
    <script>
    // Image Gallery
    function changeImage(src) {
        document.getElementById('mainImage').src = src;
    }

    // Quantity Selector
    function updateQuantity(change) {
        const quantityInput = document.getElementById('quantity');
        let newValue = parseInt(quantityInput.value) + change;

        // Ensure quantity is within valid range
        const min = parseInt(quantityInput.min);
        const max = parseInt(quantityInput.max);

        if (newValue < min) newValue = min;
        if (newValue > max) newValue = max;

        quantityInput.value = newValue;
    }

    // Size Selection
    const sizeOptions = document.querySelectorAll('.size-option');
    sizeOptions.forEach(option => {
        option.addEventListener('click', function() {
            // Remove active class from all options
            sizeOptions.forEach(opt => opt.classList.remove('active'));

            // Add active class to selected option
            this.classList.add('active');

            // Update hidden input
            document.getElementById('selected-size').value = this.dataset.size;
        });
    });

    // Color Selection
    const colorOptions = document.querySelectorAll('.color-option');
    colorOptions.forEach(option => {
        option.addEventListener('click', function() {
            // Remove active class from all options
            colorOptions.forEach(opt => opt.classList.remove('active'));

            // Add active class to selected option
            this.classList.add('active');

            // Update hidden input
            document.getElementById('selected-color').value = this.dataset.color;
        });
    });

    // Tabs
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons and panels
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabPanels.forEach(panel => panel.classList.remove('active'));

            // Add active class to clicked button
            this.classList.add('active');

            // Show corresponding panel
            const tabId = this.dataset.tab;
            document.getElementById(tabId).classList.add('active');
        });
    });

    // Rating Selector
    const ratingStars = document.querySelectorAll('.rating-selector i');
    ratingStars.forEach(star => {
        star.addEventListener('mouseover', function() {
            const rating = parseInt(this.dataset.rating);

            // Highlight stars on hover
            ratingStars.forEach((s, index) => {
                if (index < rating) {
                    s.className = 'fas fa-star';
                } else {
                    s.className = 'far fa-star';
                }
            });
        });

        star.addEventListener('mouseout', function() {
            const currentRating = parseInt(document.getElementById('rating-value').value);

            // Reset stars to current rating
            ratingStars.forEach((s, index) => {
                if (index < currentRating) {
                    s.className = 'fas fa-star';
                } else {
                    s.className = 'far fa-star';
                }
            });
        });

        star.addEventListener('click', function() {
            const rating = parseInt(this.dataset.rating);
            document.getElementById('rating-value').value = rating;

            // Set stars to selected rating
            ratingStars.forEach((s, index) => {
                if (index < rating) {
                    s.className = 'fas fa-star';
                } else {
                    s.className = 'far fa-star';
                }
            });
        });
    });
    </script>
</body>

</html>