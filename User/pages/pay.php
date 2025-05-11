<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include_once("../config.php");
global $conn;

$id = isset($_SESSION['id']) ? $_SESSION['id'] : "";
$username = "Guest";
$image_url = "../../user/customer_img/icon/user.png"; // Hình ảnh mặc định

if (!empty($id)) {
    $query = $conn->query("SELECT u.username, c.image_url FROM customer_accounts u JOIN customer_info_details c ON u.id = c.id WHERE u.id = '$id'");
    if ($query && $query->num_rows > 0) {
        $row = $query->fetch_assoc();
        $username = $row['username'] ?? "Guest";
        $image_url = !empty($row['image_url']) ? "../../user/customer_img/" . $row['image_url'] : "../../user/customer_img/icon/user.png";
    }
}

$first_name = $last_name = $address = $city = $phone = $postal_code = "";
$errors = [];

// Lấy danh sách phương thức thanh toán từ cơ sở dữ liệu
$payment_methods = [];
if (!empty($id)) {
    $query = $conn->query("SELECT type_name, number FROM payments WHERE customer_account_id = '$id'");
    if ($query && $query->num_rows > 0) {
        while ($row = $query->fetch_assoc()) {
            $payment_methods[] = $row;
        }
    }
}

// Thêm tùy chọn "CAST" vào đầu danh sách
array_unshift($payment_methods, ['type_name' => 'CAST', 'number' => '']);

if (!empty($id)) {
    $query = $conn->query("SELECT * FROM customer_info_details WHERE id = '$id'");
    if ($query && $query->num_rows > 0) {
        $row = $query->fetch_assoc();
        $first_name = $row['first_name'] ?? "";
        $last_name = $row['last_name'] ?? "";
        $address = $row['address'] ?? "";
        $phone = $row['phone'] ?? "";
        $postal_code = $row['postal_code'] ?? "";

        // Trích xuất city từ address
        $city = "";
        if (!empty($address)) {
            if (preg_match('/(?:Thành phố|Tỉnh)\s+([^,]+)/iu', $address, $matches)) {
                $city = $matches[1]; // Lấy phần sau "Thành phố" hoặc "Tỉnh" đến dấu phẩy
            }
        }

        // In ra giá trị của city để kiểm tra
        echo "<script>console.log('City: " . htmlspecialchars($city) . "');</script>";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name_input = trim($_POST['first_name'] ?? "");
    $last_name_input = trim($_POST['last_name'] ?? "");
    $address_input = trim($_POST['address'] ?? "");
    $city_input = trim($_POST['city'] ?? "");
    $phone_input = trim($_POST['phone'] ?? "");

    // Validate inputs
    if (empty($first_name_input) || !preg_match("/^[\p{L}\s]+$/u", $first_name_input)) {
        $errors['first_name'] = "First name is invalid or empty.";
    }
    if (empty($last_name_input) || !preg_match("/^[\p{L}\s]+$/u", $last_name_input)) {
        $errors['last_name'] = "Last name is invalid or empty.";
    }
    if (empty($phone_input) || !preg_match("/^(03|05|07|08|09)\d{8}$/", $phone_input)) {
        $errors['phone'] = "Phone number is invalid or empty.";
    }
    if (empty($address_input)) {
        $errors['address'] = "Address cannot be empty.";
    }

    // If no errors, process the data
    if (empty($errors)) {
        // Save data to the database or perform other actions
        if (empty($city_input)) {
            if (preg_match('/Thành phố\s+([^,]+)/u', $address_input, $matches)) {
                $city_input = $matches[1];
            }
        }

        $stmt = $conn->prepare("UPDATE customer_info_details SET first_name = ?, last_name = ?, address = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $first_name_input, $last_name_input, $address_input, $phone_input, $id);
        $stmt->execute();
        $stmt->close();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name_input = trim($_POST['other_first_name'] ?? "");
    $last_name_input = trim($_POST['other_last_name'] ?? "");
    $address_input = trim($_POST['other_address'] ?? "");
    $phone_input = trim($_POST['other_phone'] ?? "");

    // Validate inputs
    if (empty($first_name_input) || !preg_match("/^[\p{L}\s]+$/u", $first_name_input)) {
        $errors['first_name'] = "First name is invalid or empty.";
    }
    if (empty($last_name_input) || !preg_match("/^[\p{L}\s]+$/u", $last_name_input)) {
        $errors['last_name'] = "Last name is invalid or empty.";
    }
    if (empty($phone_input) || !preg_match("/^(03|05|07|08|09)\d{8}$/", $phone_input)) {
        $errors['phone'] = "Phone number is invalid or empty.";
    }
    if (empty($address_input)) {
        $errors['address'] = "Address cannot be empty.";
    }

    // If no errors, redirect to verification page
    if (empty($errors)) {
        // header("Location: ../userpage/verification.php");
    }
}

// Lấy danh sách sản phẩm từ session
$checkoutProducts = isset($_SESSION['checkout_products']) ? $_SESSION['checkout_products'] : [];

// Tính tổng tiền
$totalPrice = array_reduce($checkoutProducts, function ($total, $product) {
    return $total + ($product['discount_price'] * $product['cart_quantity']);
}, 0);


// var_dump($firstName, $lastName, $totalPrice, $status, $paymentMethod);
// var_dump($_POST);
// var_dump($_SESSION['checkout_products']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy thông tin từ form
    $infoOption = $_POST['info_option'] ?? 'available'; // Xác định form nào được submit
    $firstName = trim($_POST[$infoOption === 'available' ? 'first_name' : 'other_first_name'] ?? '');
    $lastName = trim($_POST[$infoOption === 'available' ? 'last_name' : 'other_last_name'] ?? '');
    $phone = trim($_POST[$infoOption === 'available' ? 'phone' : 'other_phone'] ?? '');
    $address = trim($_POST[$infoOption === 'available' ? 'address' : 'other_address'] ?? '');
    $infoOption = $_POST['info_option'] ?? 'available';
    $paymentMethod = '';


    if ($infoOption === 'available') {
        $paymentMethod = trim($_POST['payment_method_available'] ?? 'CAST');

    } elseif ($infoOption === 'other') {
        $paymentMethod = trim($_POST['payment_method_other'] ?? 'CAST');
    }
    // Nếu payment_method không được chọn, đặt giá trị mặc định là "CAST"
    if (empty($paymentMethod)) {
        $paymentMethod = 'CAST';
    }

    if (in_array($paymentMethod, ['VISA', 'MASTERCARD', 'NAPAS'])) {
        $paymentMethod = 'CARD (' . $paymentMethod . ')';
    } elseif (in_array($paymentMethod, ['MOMO', 'VNPAY'])) {
        $paymentMethod = 'E-WALLET (' . $paymentMethod . ')';
    } elseif (in_array($paymentMethod, ['BIDV', 'MBBANK'])) {
        $paymentMethod = 'BANK ACCOUNT (' . $paymentMethod . ')';
    } else {
        $paymentMethod = $paymentMethod; //
    }

    $totalAmount = $totalPrice; // Tổng tiền đã tính trước đó
    $orderDate = date('Y-m-d'); // Ngày hiện tại
    $status = "pending"; // Trạng thái mặc định

    // Kiểm tra các trường cần thiết
    if (!empty($firstName) && !empty($lastName) && !empty($phone) && !empty($address) && !empty($paymentMethod)) {
        // Ghép tên
        $name = $firstName . ' ' . $lastName;
        // Chuẩn bị câu lệnh SQL để chèn vào bảng orders
        $stmt = $conn->prepare("INSERT INTO orders (customer_account_id, name, phone, order_date, total_amount, status, shipping_address, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssdsss", $id, $name, $phone, $orderDate, $totalAmount, $status, $address, $paymentMethod);

        if ($stmt->execute()) {
            // Lấy ID của đơn hàng vừa tạo
            $orderId = $stmt->insert_id;

            // Lưu order_id vào session
            $_SESSION['order_id'] = $orderId;

            // Lưu vào bảng order_items
            foreach ($checkoutProducts as $product) {
                $productId = $product['product_id']; // ID sản phẩm
                $quantity = $product['cart_quantity']; // Số lượng khách chọn
                $price = $product['discount_price']; // Giá cuối của sản phẩm
                $size = $product['size'] ?? null; // Size (nếu có)

                $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, size) VALUES (?, ?, ?, ?, ?)");
                $stmtItem->bind_param("iiids", $orderId, $productId, $quantity, $price, $size);
                $stmtItem->execute();
                $stmtItem->close();

                // Cập nhật số lượng sản phẩm trong kho
                $stmtUpdate = $conn->prepare("UPDATE products SET quantity_received = quantity_received - ? WHERE id = ?");
                $stmtUpdate->bind_param("ii", $quantity, $productId);
                $stmtUpdate->execute();
                $stmtUpdate->close();
            }

            $stmtDeleteBag = $conn->prepare("DELETE FROM bags WHERE customer_account_id = ? AND id = ?");
            foreach ($checkoutProducts as $product) {
                $bagId = $product['bag_id']; // Lấy bag_id từ danh sách sản phẩm
                $stmtDeleteBag->bind_param("ii", $id, $bagId);
                $stmtDeleteBag->execute();
            }
            $stmtDeleteBag->close();

            // Xóa list
            unset($_SESSION['checkout_products']);

            $_SESSION['return_to'] = 'successful.php';
            header("Location: verification.php");
            exit;
        } else {
            echo "<script>alert('Failed to create order. Please try again.');</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Please fill in all required fields.');</script>";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>";
    print_r($_POST); // Hiển thị dữ liệu từ form
    echo "</pre>";
    exit; // Dừng thực thi để kiểm tra dữ liệu
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store</title>

    <link rel="apple-touch-icon" sizes="57x57" href="../../assets/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../assets/faviconfavicon/apple-icon-60x60.png">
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
    <link rel="stylesheet" href="../assets/styles/pay.css">
    <link rel="stylesheet" href="../assets/styles/responsive/pay_reponsive.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="../assets/styles/reset.css">
    <link rel="stylesheet" href="../assets/styles/common.css">
    <style>
        .error {
            border: 1px solid red;
        }

        .error-message {
            color: red;
            font-size: 0.8em;
        }
    </style>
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
                if ($id == NULL) {
                    echo '<span class="bag-count">0</span>';
                } else {
                    $count = $conn->query('SELECT COUNT(*) AS total FROM bags WHERE customer_account_id = ' . $id);
                    $count_row = $count->fetch_assoc();
                    echo '<span class="bag-count">' . $count_row['total'] . '</span>';
                }
                ?>
            </a>
        </div>
        <div class="login-out">
            <?php
            if ($id == NULL) {
                echo '
                            <a href="signin.php">
                                <p class="signin_button">Sign in</p>
                                <img class="user-img" src="../assets/IMG_VID/icon/user.png" alt="user_img">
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

<p class="title">PAYMENT</p>
<div class="container">
    <form method="POST">
        <div class="user_infor">
            <div class="option_infor">
                <!-- Radio buttons for toggling -->
                <input type="radio" name="info_option" id="info_available" value="available" checked>
                <label for="info_available" class="option_label">YOUR INFORMATION</label>

                <input type="radio" name="info_option" id="info_other" value="other">
                <label for="info_other" class="option_label">OTHER INFORMATION</label>
            </div>

            <!-- Form for Information Available -->
            <div id="form-available">
                <!-- First Name -->
                <input type="text" name="first_name" class="first_name2 <?= empty($first_name) ? 'error' : '' ?>"
                       placeholder="First Name"
                       value="<?= htmlspecialchars($first_name) ?>"
                    <?= !empty($first_name) ? 'readonly' : '' ?>>

                <!-- Last Name -->
                <input type="text" name="last_name" class="last_name2 <?= empty($last_name) ? 'error' : '' ?>"
                       placeholder="Last Name"
                       value="<?= htmlspecialchars($last_name) ?>"
                    <?= !empty($last_name) ? 'readonly' : '' ?>>

                <!-- Address -->
                <input type="text" id="address" name="address"
                       class="detail_address2 <?= empty($address) ? 'error' : '' ?>"
                       placeholder="Detail Address"
                       value="<?= htmlspecialchars($address) ?>"
                    <?= !empty($address) ? 'readonly' : '' ?>>
                <ul id="suggestions" style="border:1px solid #ccc; max-height:200px; overflow:auto;"></ul>

                <!-- Postal Code -->
                <input type="text" id="postal_code" name="postal_code"
                       class="postal_code2"
                       placeholder="Postal Code"
                       value="<?= htmlspecialchars($postal_code ?? '') ?>"
                       readonly>

                <input type="hidden" name="city" id="city" value="<?= htmlspecialchars($city) ?>">

                <!-- City -->
                <input type="text" name="city" class="city2 <?= empty($city) ? 'error' : '' ?>" placeholder="City"
                       value="<?= htmlspecialchars($city) ?>" <?= empty($city) ? '' : 'readonly' ?>>

                <!-- Phone -->
                <input type="text" name="phone" class="phone_number2 <?= empty($phone) ? 'error' : '' ?>"
                       placeholder="Phone Number"
                       value="<?= htmlspecialchars($phone) ?>"
                    <?= !empty($phone) ? 'readonly' : '' ?>>

                <div class="phone_number_wrapper">
                    <img class="nation_icon" src="../assets/IMG_VID/icon/VN.png" alt="nation">
                </div>
                <p class="payment-method_text">PAYMENT METHOD</p>
                <span class="payment-method_question"><a
                            href="payment(cards).php">do you want to add payment method ?</a></span>

                <div class="payment-method_select">
                    <select id="payment_method_available" name="payment_method_available" required>
                        <?php foreach ($payment_methods as $method): ?>
                            <option value="<?= htmlspecialchars($method['type_name']) ?>" <?= $method['type_name'] === 'CAST' ? 'selected' : '' ?>>
                                <?= htmlspecialchars($method['type_name']) ?><?= !empty($method['number']) ? ' - ' . htmlspecialchars($method['number']) : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" id="complete_available" class="complete_button">COMPLETE</button>
            </div>

            <!-- Placeholder for Other form -->
            <div id="form-other" style="display: none;">
                <!-- First Name -->
                <input type="text" name="other_first_name" class="first_name2"
                       placeholder="First Name" value="">

                <!-- Last Name -->
                <input type="text" name="other_last_name" class="last_name2"
                       placeholder="Last Name" value="">

                <!-- Address -->
                <input type="text" id="other_address" name="other_address"
                       class="detail_address2" placeholder="Detail Address" value="">
                <ul id="other_suggestions" style="border:1px solid #ccc; max-height:200px; overflow:auto;"></ul>

                <!-- City -->
                <input type="text" name="other_city" class="city2" placeholder="City" value="">

                <!-- Postal Code -->
                <input type="text" id="other_postal_code" name="other_postal_code"
                       class="postal_code2"
                       placeholder="Postal Code"
                       value=""
                       readonly>

                <!-- Phone -->
                <input type="text" name="other_phone" class="phone_number2"
                       placeholder="Phone Number" value="">

                <div class="phone_number_wrapper">
                    <img class="nation_icon" src="../assets/IMG_VID/icon/VN.png" alt="nation">
                </div>
                <p class="payment-method_text">PAYMENT METHOD</p>
                <div class="payment-method_select">
                    <select id="payment_method_other" name="payment_method_other" required>
                        <?php foreach ($payment_methods as $method): ?>
                            <option value="<?= htmlspecialchars($method['type_name']) ?>" <?= $method['type_name'] === 'CAST' ? 'selected' : '' ?>>
                                <?= htmlspecialchars($method['type_name']) ?><?= !empty($method['number']) ? ' - ' . htmlspecialchars($method['number']) : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" id="complete_other" class="complete_button">COMPLETE</button>
            </div>
        </div>
    </form>
    <div class="list">
        <h2><?= count($checkoutProducts) ?> PRODUCTS</h2>
        <div class="infor">
            <?php foreach ($checkoutProducts as $product): ?>
                <div class="start">
                    <div class="quantityinList">
                        <p><?= $product['cart_quantity'] ?></p>
                    </div>
                    <div class="product">
                        <p title="<?= htmlspecialchars($product['product_name']) ?>"><?= htmlspecialchars($product['product_name']) ?></p>
                    </div>
                    <div class="price2">
                        <p>$<?= number_format($product['discount_price'] * $product['cart_quantity'], 2) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="start">
                <div class="quantityinList">
                    <p></p>
                </div>
                <div class="product">
                    <p><b>Shipping Fee</b></p>
                </div>
                <div class="price2">
                    <p>$0.00</p>
                </div>
            </div>
        </div>
        <div class="line"></div>
        <div class="total">
            <p>TOTAL</p>
            <p class="price2">$<?= number_format($totalPrice, 2) ?></p>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const addressInput = document.getElementById("address");
        const suggestions = document.getElementById("suggestions");
        const cityInput = document.getElementById("city");
        const postalCodeInput = document.getElementById("postal_code");
        const phoneInput = document.querySelector("input[name='phone']");
        const completeButton = document.querySelector(".complete_button");

        addressInput.addEventListener("input", function () {
            const query = this.value;
            if (query.length < 3) {
                suggestions.style.display = "none"; // Ẩn danh sách nếu không đủ ký tự
                return;
            }

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&addressdetails=1`)
                .then(res => res.json())
                .then(data => {
                    suggestions.innerHTML = "";
                    if (data.length > 0) {
                        suggestions.style.display = "block"; // Hiển thị danh sách nếu có dữ liệu
                        data.forEach(item => {
                            const li = document.createElement("li");
                            li.textContent = item.display_name;
                            li.style.cursor = "pointer";
                            li.onclick = () => {
                                addressInput.value = item.display_name;
                                suggestions.style.display = "none"; // Ẩn danh sách sau khi chọn

                                const addr = item.address;

                                // Gán giá trị cho các trường city
                                cityInput.value = addr.city || addr.state || addr.town || addr.village || ""; // Thành phố

                                // Lấy postal code dựa trên thành phố
                                fetchPostalCode(cityInput.value);

                                // Kiểm tra điều kiện để bật nút COMPLETE
                                validateForm();
                            };

                            suggestions.appendChild(li);
                        });
                    } else {
                        suggestions.style.display = "none"; // Ẩn danh sách nếu không có dữ liệu
                    }
                });
        });

        function fetchPostalCode(city) {
            fetch("postal_code.php?city=" + encodeURIComponent(city))
                .then(res => res.json())
                .then(data => {
                    postalCodeInput.value = data.postal_code || "Unknown";
                })
                .catch(() => {
                    postalCodeInput.value = "Unknown";
                });
        }

        phoneInput.addEventListener("input", function () {
            validateForm(); // Kiểm tra lại điều kiện khi nhập số điện thoại
        });

        // Hàm kiểm tra điều kiện để bật nút COMPLETE
        function validateForm() {
            const isAvailableValid = validateAvailableFields();
            const isOtherValid = validateOtherFields();

            // Bật hoặc tắt nút "Complete" dựa trên trạng thái hợp lệ
            completeButton.disabled = !(isAvailableValid || isOtherValid);
        }

        if (isAddressValid && isFirstNameValid && isLastNameValid && isPhoneValid) {
            completeButton.disabled = false; // Bật nút COMPLETE
        } else {
            completeButton.disabled = true; // Tắt nút COMPLETE
        }
    }

    // Gọi validateForm() khi tải trang để kiểm tra trạng thái ban đầu
    validateForm();

    // Ẩn danh sách khi nhấp ra ngoài
    document.addEventListener("click", function (e) {
        if (!addressInput.contains(e.target) && !suggestions.contains(e.target)) {
            suggestions.style.display = "none";
        }
    });
    })
    ;
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const infoAvailableRadio = document.getElementById("info_available");
        const infoOtherRadio = document.getElementById("info_other");
        const formFields = document.querySelectorAll(".user_infor input[type='text']");

        // Hàm bật/tắt readonly cho các trường nhập liệu
        function toggleReadonly(isReadonly) {
            formFields.forEach(field => {
                if (field.name !== "postal_code") { // Giữ postal_code luôn readonly
                    field.readOnly = isReadonly;
                }
                if (isReadonly) {
                    field.classList.add("readonly");
                } else {
                    field.classList.remove("readonly");
                }
            });
        }

        // Sự kiện khi chọn "Information Available"
        infoAvailableRadio.addEventListener("change", function () {
            if (this.checked) {
                toggleReadonly(true); // Bật readonly
            }
        });

        // Sự kiện khi chọn "Other"
        infoOtherRadio.addEventListener("change", function () {
            if (this.checked) {
                toggleReadonly(false); // Tắt readonly
            }
        });

        // Kiểm tra trạng thái ban đầu
        if (infoAvailableRadio.checked) {
            toggleReadonly(true);
        } else if (infoOtherRadio.checked) {
            toggleReadonly(false);
        }
    });

    document.addEventListener("DOMContentLoaded", function () {
        const otherAddressInput = document.getElementById("other_address");
        const otherSuggestions = document.getElementById("other_suggestions");
        const otherCityInput = document.querySelector("input[name='other_city']");
        const otherPostalCodeInput = document.getElementById("other_postal_code");

        otherAddressInput.addEventListener("input", function () {
            const query = this.value;
            if (query.length < 3) {
                otherSuggestions.style.display = "none"; // Ẩn danh sách nếu không đủ ký tự
                return;
            }

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&addressdetails=1`)
                .then(res => res.json())
                .then(data => {
                    otherSuggestions.innerHTML = "";
                    if (data.length > 0) {
                        otherSuggestions.style.display = "block"; // Hiển thị danh sách nếu có dữ liệu
                        data.forEach(item => {
                            const li = document.createElement("li");
                            li.textContent = item.display_name;
                            li.style.cursor = "pointer";
                            li.onclick = () => {
                                otherAddressInput.value = item.display_name;
                                otherSuggestions.style.display = "none"; // Ẩn danh sách sau khi chọn

                                const addr = item.address;

                                // Gán giá trị cho các trường city
                                otherCityInput.value = addr.city || addr.state || addr.town || addr.village || ""; // Thành phố

                                // Lấy postal code dựa trên thành phố
                                fetchOtherPostalCode(otherCityInput.value);
                            };

                            otherSuggestions.appendChild(li);
                        });
                    } else {
                        otherSuggestions.style.display = "none"; // Ẩn danh sách nếu không có dữ liệu
                    }
                });
        });

        function fetchOtherPostalCode(city) {
            fetch("postal_code.php?city=" + encodeURIComponent(city))
                .then(res => res.json())
                .then(data => {
                    otherPostalCodeInput.value = data.postal_code || "Unknown";
                })
                .catch(() => {
                    otherPostalCodeInput.value = "Unknown";
                });
        }

        // Ẩn danh sách khi nhấp ra ngoài
        document.addEventListener("click", function (e) {
            if (!otherAddressInput.contains(e.target) && !otherSuggestions.contains(e.target)) {
                otherSuggestions.style.display = "none";
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const fields = {
            firstName: document.querySelector("input[name='first_name']"),
            lastName: document.querySelector("input[name='last_name']"),
            phone: document.querySelector("input[name='phone']")
        };
        const infoAvailableRadio = document.getElementById("info_available");
        const infoOtherRadio = document.getElementById("info_other");

        // Hàm kiểm tra và cập nhật trạng thái readonly
        function updateFieldsReadonly() {
            Object.keys(fields).forEach(key => {
                const field = fields[key];
                if (infoAvailableRadio.checked && field.value.trim() !== "") {
                    field.setAttribute("readonly", "readonly");
                } else {
                    field.removeAttribute("readonly");
                }
            });
        }

        // Gọi hàm khi tải trang
        updateFieldsReadonly();

        // Lắng nghe sự kiện thay đổi trên radio buttons
        infoAvailableRadio.addEventListener("change", updateFieldsReadonly);
        infoOtherRadio.addEventListener("change", updateFieldsReadonly);
    });

    document.addEventListener("DOMContentLoaded", function () {
        const addressInput = document.getElementById("address");
        const cityInput = document.getElementById("city");
        const postalCodeInput = document.getElementById("postal_code");

        // Hàm lấy postal code dựa trên thành phố
        function fetchPostalCode(city) {
            if (!city) {
                postalCodeInput.value = "Unknown";
                return;
            }

            fetch("postal_code.php?city=" + encodeURIComponent(city))
                .then(res => res.json())
                .then(data => {
                    postalCodeInput.value = data.postal_code || "Unknown";
                })
                .catch(() => {
                    postalCodeInput.value = "Unknown";
                });
        }

        // Kiểm tra nếu address đã có sẵn khi tải trang
        if (addressInput.value.trim() !== "" && cityInput.value.trim() !== "") {
            fetchPostalCode(cityInput.value.trim());
        }

        // Lắng nghe sự kiện thay đổi giá trị của city
        cityInput.addEventListener("input", function () {
            if (this.value.trim() !== "") {
                fetchPostalCode(this.value.trim());
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const fields = {
            firstName: document.querySelector("input[name='first_name']"),
            lastName: document.querySelector("input[name='last_name']"),
            address: document.getElementById("address"),
            city: document.querySelector("input[name='city']"),
            postalCode: document.getElementById("postal_code"),
            phone: document.querySelector("input[name='phone']")
        };

        // Hàm kiểm tra và xóa lớp 'error' khi trường đã có giá trị
        function removeErrorOnFilledFields() {
            Object.keys(fields).forEach(key => {
                const field = fields[key];
                if (field && field.value.trim() !== "") {
                    field.classList.remove("error");
                }
            });
        }

        // Gọi hàm khi tải trang
        removeErrorOnFilledFields();

        // Lắng nghe sự kiện input để xóa lớp 'error' khi người dùng nhập
        Object.values(fields).forEach(field => {
            field.addEventListener("input", function () {
                if (this.value.trim() !== "") {
                    this.classList.remove("error");
                }
            });
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const addressInput = document.getElementById("address");
        const infoAvailableRadio = document.getElementById("info_available");
        const infoOtherRadio = document.getElementById("info_other");

        // Hàm kiểm tra và cập nhật trạng thái readonly
        function updateAddressReadonly() {
            if (infoAvailableRadio.checked && addressInput.value.trim() === "") {
                addressInput.removeAttribute("readonly"); // Cho phép nhập liệu nếu giá trị rỗng
            } else if (infoAvailableRadio.checked) {
                addressInput.setAttribute("readonly", "readonly"); // Khóa trường nếu đã có giá trị
            } else {
                addressInput.removeAttribute("readonly"); // Cho phép nhập liệu khi chọn "Other Information"
            }
        }

        // Gọi hàm khi tải trang
        updateAddressReadonly();

        // Lắng nghe sự kiện thay đổi trên radio buttons
        infoAvailableRadio.addEventListener("change", updateAddressReadonly);
        infoOtherRadio.addEventListener("change", updateAddressReadonly);
    });

    document.addEventListener("DOMContentLoaded", function () {
        const addressInput = document.getElementById("address");
        const suggestions = document.getElementById("suggestions");
        const cityInput = document.getElementById("city");
        const postalCodeInput = document.getElementById("postal_code");

        addressInput.addEventListener("input", function () {
            const query = this.value;
            if (query.length < 3) {
                suggestions.style.display = "none"; // Ẩn danh sách nếu không đủ ký tự
                return;
            }

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&addressdetails=1`)
                .then(res => res.json())
                .then(data => {
                    suggestions.innerHTML = "";
                    if (data.length > 0) {
                        suggestions.style.display = "block"; // Hiển thị danh sách nếu có dữ liệu
                        data.forEach(item => {
                            const li = document.createElement("li");
                            li.textContent = item.display_name;
                            li.style.cursor = "pointer";
                            li.onclick = () => {
                                addressInput.value = item.display_name;
                                suggestions.style.display = "none"; // Ẩn danh sách sau khi chọn

                                const addr = item.address;

                                // Gán giá trị cho các trường city
                                cityInput.value = addr.city || addr.state || addr.town || addr.village || ""; // Thành phố

                                // Lấy postal code dựa trên thành phố
                                fetchPostalCode(cityInput.value);
                            };

                            suggestions.appendChild(li);
                        });
                    } else {
                        suggestions.style.display = "none"; // Ẩn danh sách nếu không có dữ liệu
                    }
                });
        });

        function fetchPostalCode(city) {
            fetch("postal_code.php?city=" + encodeURIComponent(city))
                .then(res => res.json())
                .then(data => {
                    postalCodeInput.value = data.postal_code || "Unknown";
                })
                .catch(() => {
                    postalCodeInput.value = "Unknown";
                });
        }

        // Ẩn danh sách khi nhấp ra ngoài
        document.addEventListener("click", function (e) {
            if (!addressInput.contains(e.target) && !suggestions.contains(e.target)) {
                suggestions.style.display = "none";
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const addressInput = document.getElementById("address");
        const suggestions = document.getElementById("suggestions");
        const postalCodeInput = document.getElementById("postal_code");

        // Hàm trích xuất city từ address
        function extractCity(address) {
            const lowerAddress = address.toLowerCase();
            let city = "";

            // Tìm "Thành phố" hoặc "Tỉnh" và lấy phần sau đó
            if (lowerAddress.includes("thành phố")) {
                city = lowerAddress.split("thành phố")[1].split(",")[0].trim();
            } else if (lowerAddress.includes("tỉnh")) {
                city = lowerAddress.split("tỉnh")[1].split(",")[0].trim();
            }

            return city.charAt(0).toUpperCase() + city.slice(1); // Viết hoa chữ cái đầu
        }

        // Hàm lấy postal code từ city
        function fetchPostalCode(city) {
            if (!city) {
                postalCodeInput.value = "Unknown";
                return;
            }

            fetch(`postal_code.php?city=${encodeURIComponent(city)}`)
                .then(res => res.json())
                .then(data => {
                    postalCodeInput.value = data.postal_code || "Unknown";
                })
                .catch(() => {
                    postalCodeInput.value = "Unknown";
                });
        }

        // Xử lý khi người dùng nhập địa chỉ
        addressInput.addEventListener("input", function () {
            const query = this.value;
            if (query.length < 3) {
                suggestions.style.display = "none"; // Ẩn danh sách nếu không đủ ký tự
                return;
            }

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&addressdetails=1`)
                .then(res => res.json())
                .then(data => {
                    suggestions.innerHTML = "";
                    if (data.length > 0) {
                        suggestions.style.display = "block"; // Hiển thị danh sách nếu có dữ liệu
                        data.forEach(item => {
                            const li = document.createElement("li");
                            li.textContent = item.display_name;
                            li.style.cursor = "pointer";
                            li.onclick = () => {
                                addressInput.value = item.display_name;
                                suggestions.style.display = "none"; // Ẩn danh sách sau khi chọn

                                // Trích xuất city từ địa chỉ
                                const city = extractCity(item.display_name);

                                // Lấy postal code từ city
                                fetchPostalCode(city);
                            };

                            suggestions.appendChild(li);
                        });
                    } else {
                        suggestions.style.display = "none"; // Ẩn danh sách nếu không có dữ liệu
                    }
                });
        });

        // Kiểm tra nếu address đã có sẵn khi tải trang
        if (addressInput.value.trim() !== "") {
            const cityFromAddress = extractCity(addressInput.value.trim());
            fetchPostalCode(cityFromAddress);
        }
    });

    document.addEventListener("DOMContentLoaded", function () {
        const infoAvailableRadio = document.getElementById("info_available");
        const infoOtherRadio = document.getElementById("info_other");
        const formAvailable = document.getElementById("form-available");
        const formOther = document.getElementById("form-other");

        // Hàm để hiển thị phần form dựa trên radio button được chọn
        function updateFormDisplay() {
            if (infoAvailableRadio.checked) {
                formAvailable.style.display = "flex";
                formAvailable.style.flexWrap = "wrap";
                formOther.style.display = "none";
            } else if (infoOtherRadio.checked) {
                formAvailable.style.display = "none";
                formOther.style.display = "flex";
                formOther.style.flexWrap = "wrap";
            }
        }

        // Kiểm tra trạng thái từ localStorage
        const savedOption = localStorage.getItem("selectedInfoOption");
        if (savedOption === "other") {
            infoOtherRadio.checked = true;
        } else {
            infoAvailableRadio.checked = true; // Mặc định là "Your Information"
        }

        // Cập nhật hiển thị form khi tải trang
        updateFormDisplay();

        // Lắng nghe sự kiện thay đổi radio button và lưu trạng thái vào localStorage
        infoAvailableRadio.addEventListener("change", function () {
            if (this.checked) {
                localStorage.setItem("selectedInfoOption", "available");
                updateFormDisplay();
            }
        });

        infoOtherRadio.addEventListener("change", function () {
            if (this.checked) {
                localStorage.setItem("selectedInfoOption", "other");
                updateFormDisplay();
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const otherAddressInput = document.getElementById("other_address");
        const otherSuggestions = document.getElementById("other_suggestions");

        // Hàm lưu trạng thái hiển thị của danh sách gợi ý vào localStorage
        function saveSuggestionsState(isVisible) {
            localStorage.setItem("otherSuggestionsVisible", isVisible ? "true" : "false");
        }

        // Hàm khôi phục trạng thái hiển thị của danh sách gợi ý
        function restoreSuggestionsState() {
            const isVisible = localStorage.getItem("otherSuggestionsVisible") === "true";
            otherSuggestions.style.display = isVisible ? "block" : "none";
        }

        // Gọi hàm khôi phục trạng thái khi tải trang
        restoreSuggestionsState();

        // Xử lý sự kiện khi người dùng nhập vào ô địa chỉ
        otherAddressInput.addEventListener("input", function () {
            const query = this.value;
            if (query.length < 3) {
                otherSuggestions.style.display = "none"; // Ẩn danh sách nếu không đủ ký tự
                saveSuggestionsState(false);
                return;
            }

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&addressdetails=1`)
                .then(res => res.json())
                .then(data => {
                    otherSuggestions.innerHTML = "";
                    if (data.length > 0) {
                        otherSuggestions.style.display = "block"; // Hiển thị danh sách nếu có dữ liệu
                        saveSuggestionsState(true);
                        data.forEach(item => {
                            const li = document.createElement("li");
                            li.textContent = item.display_name;
                            li.style.cursor = "pointer";
                            li.onclick = () => {
                                otherAddressInput.value = item.display_name;
                                otherSuggestions.style.display = "none"; // Ẩn danh sách sau khi chọn
                                saveSuggestionsState(false);
                            };
                            otherSuggestions.appendChild(li);
                        });
                    } else {
                        otherSuggestions.style.display = "none"; // Ẩn danh sách nếu không có dữ liệu
                        saveSuggestionsState(false);
                    }
                });
        });

        // Ẩn danh sách khi nhấp ra ngoài
        document.addEventListener("click", function (e) {
            if (!otherAddressInput.contains(e.target) && !otherSuggestions.contains(e.target)) {
                otherSuggestions.style.display = "none";
                saveSuggestionsState(false);
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const infoOtherRadio = document.getElementById("info_other");
        const otherFields = document.querySelectorAll("#form-other input[type='text']");

        // Hàm bật/tắt readonly cho các trường trong phần "Other Information"
        function toggleOtherFieldsReadonly(isReadonly) {
            otherFields.forEach(field => {
                field.readOnly = isReadonly;
            });
        }

        // Khi chọn "Other Information", cho phép nhập liệu
        infoOtherRadio.addEventListener("change", function () {
            if (this.checked) {
                toggleOtherFieldsReadonly(false); // Tắt readonly
            }
        });

        // Kiểm tra trạng thái ban đầu
        if (infoOtherRadio.checked) {
            toggleOtherFieldsReadonly(false); // Tắt readonly nếu "Other Information" được chọn
        }
    });

    document.addEventListener("DOMContentLoaded", function () {
        const completeOtherButton = document.getElementById("complete_other");

        // Các trường thông tin trong phần OTHER INFORMATION
        const otherFields = {
            firstName: document.querySelector("input[name='other_first_name']"),
            lastName: document.querySelector("input[name='other_last_name']"),
            address: document.getElementById("other_address"),
            city: document.querySelector("input[name='other_city']"),
            phone: document.querySelector("input[name='other_phone']")
        };

        // Hàm kiểm tra trường có được điền chưa
        function isFilled(field) {
            return field && field.value.trim() !== "";
        }

        // Hàm kiểm tra số điện thoại hợp lệ
        function isValidPhone(phone) {
            return phone && phone.value.trim().match(/^(03|05|07|08|09)\d{8}$/);
        }

        // Hàm kiểm tra tên hợp lệ (chỉ chứa chữ cái và khoảng trắng)
        function isValidName(name) {
            return name && name.value.trim().match(/^[\p{L}\s]+$/u);
        }

        // Hàm kiểm tra và tô đỏ các trường sai
        function validateOtherFields() {
            let isValid = true;

            Object.keys(otherFields).forEach(key => {
                if (key === "ward" || key === "district" || key === "city") {
                    return; // Bỏ qua kiểm tra các trường này
                }

                const field = otherFields[key];
                console.log(`${key}:`, field.value.trim()); // Kiểm tra giá trị của từng trường
                if (!isFilled(field)) {
                    console.log(`${key} is empty or invalid`);
                    field.classList.add("error"); // Tô đỏ trường không hợp lệ
                    isValid = false;
                } else if (key === "phone" && !isValidPhone(field)) {
                    console.log(`${key} is not a valid phone number`);
                    field.classList.add("error"); // Tô đỏ nếu số điện thoại không hợp lệ
                    isValid = false;
                } else if ((key === "firstName" || key === "lastName") && !isValidName(field)) {
                    console.log(`${key} is not a valid name`);
                    field.classList.add("error"); // Tô đỏ nếu tên không hợp lệ
                    isValid = false;
                } else {
                    field.classList.remove("error"); // Xóa tô đỏ nếu hợp lệ
                }
            });

            return isValid; // Trả về true nếu tất cả các trường hợp đều hợp lệ
        }

        // Xử lý sự kiện khi nhấn nút "Complete OTHER INFORMATION"
        completeOtherButton.addEventListener("click", function (e) {
            const isValid = validateOtherFields();
            if (!isValid) {
                e.preventDefault(); // Ngăn chặn gửi form nếu có lỗi
            } else {
                // Nếu hợp lệ, chuyển hướng đến trang verification.php
                console.log("Form is valid. Submitting...");
                $_SESSION['return_to'] = 'successful.php';
                header("Location: verification.php");
            }
        });

        // Thêm sự kiện input để xóa class error khi người dùng sửa
        Object.values(otherFields).forEach(field => {
            field.addEventListener("input", function () {
                if (this.value.trim() !== "") {
                    field.classList.remove("error");
                }
            });
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const addressInput = document.getElementById("address");
        const cityInput = document.getElementById("city");
        const postalCodeInput = document.getElementById("postal_code");

        // Hàm lấy postal code dựa trên thành phố
        function fetchPostalCode(city) {
            if (!city) {
                postalCodeInput.value = "Unknown";
                return;
            }

            fetch("postal_code.php?city=" + encodeURIComponent(city))
                .then(res => res.json())
                .then(data => {
                    postalCodeInput.value = data.postal_code || "Unknown";
                })
                .catch(() => {
                    postalCodeInput.value = "Unknown";
                });
        }

        // Kiểm tra nếu address đã có sẵn khi tải trang
        if (addressInput.value.trim() !== "") {
            const cityFromAddress = cityInput.value.trim(); // Lấy giá trị city từ input
            if (cityFromAddress) {
                fetchPostalCode(cityFromAddress); // Gọi hàm lấy postal code
            }
        }

        // Lắng nghe sự kiện thay đổi giá trị của city
        cityInput.addEventListener("input", function () {
            if (this.value.trim() !== "") {
                fetchPostalCode(this.value.trim());
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const completeAvailableButton = document.getElementById("complete_available");

        // Lưu vị trí cuộn trước khi tải lại trang
        completeAvailableButton.addEventListener("click", function () {
            const scrollPosition = window.scrollY; // Lấy vị trí cuộn hiện tại
            sessionStorage.setItem("scrollPosition", scrollPosition); // Lưu vào sessionStorage
        });

        // Khôi phục vị trí cuộn sau khi trang tải xong
        const savedScrollPosition = sessionStorage.getItem("scrollPosition");
        if (savedScrollPosition) {
            window.scrollTo(0, parseInt(savedScrollPosition, 10)); // Cuộn đến vị trí đã lưu
            sessionStorage.removeItem("scrollPosition"); // Xóa vị trí đã lưu sau khi khôi phục
        }
    });
</script>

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