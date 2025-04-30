<?php
session_start();
include_once("../config.php");

$id = isset($_SESSION['id']) ? $_SESSION['id'] : "";
$username = "Guest";
$image_url = "../../User/IMG_VID/icon/user.png"; // Hình ảnh mặc định

if (!empty($id)) {
    $query = $conn->query("SELECT u.username, c.image_url FROM customer_account u JOIN customers_info_detail c ON u.id = c.id WHERE u.id = '$id'");
    if ($query && $query->num_rows > 0) {
        $row = $query->fetch_assoc();
        $username = $row['username'] ?? "Guest";
        $image_url = !empty($row['image_url']) ? "../../User/IMG_VID/" . $row['image_url'] : "../../User/IMG_VID/icon/user.png";
    }
}

$first_name = $last_name = $address = $ward = $district = $city = $phone = $postal_code = "";
$errors = [];

// Lấy danh sách phương thức thanh toán từ cơ sở dữ liệu
$payment_methods = [];
if (!empty($id)) {
    $query = $conn->query("SELECT type_name, number FROM payments WHERE customer_id = '$id'");
    if ($query && $query->num_rows > 0) {
        while ($row = $query->fetch_assoc()) {
            $payment_methods[] = $row;
        }
    }
}

// Thêm tùy chọn "CAST" vào đầu danh sách
array_unshift($payment_methods, ['type_name' => 'CAST', 'number' => '']);

if (!empty($id)) {
    $query = $conn->query("SELECT * FROM customers_info_detail WHERE id = '$id'");
    if ($query && $query->num_rows > 0) {
        $row = $query->fetch_assoc();
        $first_name = $row['first_name'] ?? "";
        $last_name = $row['last_name'] ?? "";
        $address = $row['address'] ?? "";
        $ward = $row['ward'] ?? "";
        $district = $row['district'] ?? "";
        $city = $row['city'] ?? "";
        $phone = $row['phone'] ?? "";
        $postal_code = $row['postal_code'] ?? "";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name_input = trim($_POST['first_name'] ?? "");
    $last_name_input = trim($_POST['last_name'] ?? "");
    $address_input = trim($_POST['address'] ?? "");
    $ward_input = trim($_POST['ward'] ?? "");
    $district_input = trim($_POST['district'] ?? "");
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

    // If no errors, update the database and redirect
    if (empty($errors)) {
        // Lưu ward, district, city từ address nếu chưa có
        if (empty($ward_input) || empty($district_input) || empty($city_input)) {
            if (preg_match('/Phường\s+([^,]+)/u', $address_input, $matches)) {
                $ward_input = $matches[1];
            }
            if (preg_match('/Quận\s+([^,]+)/u', $address_input, $matches)) {
                $district_input = $matches[1];
            }
            if (preg_match('/Thành phố\s+([^,]+)/u', $address_input, $matches)) {
                $city_input = $matches[1];
            }
        }

        $stmt = $conn->prepare("UPDATE customers SET first_name = ?, last_name = ?, address = ?, ward = ?, district = ?, city = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("sssssssi", $first_name_input, $last_name_input, $address_input, $ward_input, $district_input, $city_input, $phone_input, $id);
        $stmt->execute();
        $stmt->close();

        // Redirect to verification page
        header("Location: ../userpage/verification.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="pay.css">
    <link rel="stylesheet" href="pay_reponsive.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap"
        rel="stylesheet">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store</title>

    <link rel="apple-touch-icon" sizes="57x57" href="../../favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../faviconfavicon/apple-icon-60x60.png">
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
    <!-- Mobile & Tablet -->
    <div class="mobile-header">
        <input type="checkbox" name="" id="menu-checkbox" class="menu-checkbox" hidden>
        <label for="menu-checkbox" class="menu-overlay"></label>
        <div class="menu-drawer">
            <a href="index.html"><img src="../IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>

            <div class="option">
                <div class="item"><a href="../product-sales/sales(user).html">SALE</a></div>
                <div class="item"><a href="../product-newproduct/newproduct_1(user).html">NEW PRODUCT</a></div>
                <div class="item">
                    <ul>
                        BRAND
                        <li><a href="../product-adidas/adidas_1(user).html">ADIDAS</a></li>
                        <li><a href="../product-nike/nike_1(user).html">NIKE</a></li>
                        <li><a href="../product-yeezy/yeezy(user).html">YEEZY</a></li>
                        <li><a href="../product-vans/vans(user).html">VANS</a></li>
                        <li><a href="../product-balenciaga/balen(user).html">BALENCIAGA</a></li>
                    </ul>
                </div>
                <div class="item"><a href="../product-male/male_1(user).html">MALE</a></div>
                <div class="item"><a href="../product-female/female_1(user).html">FEMALE</a></div>
            </div>
        </div>
    </div>

    <!-- PC -->
    <div class="box_top">
        <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
    </div>

    <div>
        <a href="../../index.php"><img class="logo_position" src="../IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>
        <div class="arrange_textbox">
            <!-- <p>SALES</p>
        <p>NEW PRODUCT</p>
        <p>BRAND</p>
        <p>MALE</p>
        <p>FEMALE</p> -->
            <ul class="menu">
                <li><a href="../product-sales/sales(no user).html">SALES</a></li>
                <li><a href="../product-newproduct/newproduct_1(user).html">NEW PRODUCT</a></li>
                <li>
                    <a href="#!">BRAND</a>
                    <ul class="sub-menu">
                        <ul>
                            <li><a href="../product-adidas/adidas_1(user).html">ADIDAS</a></li>
                            <li><a href="../product-nike/nike_1(user).html">NIKE</a></li>
                            <li><a href="../product-yeezy/yeezy(user).html">YEEZY</a></li>
                            <li><a href="../product-vans/vans(user).html">VANS</a></li>
                            <li><a href="../product-balenciaga/balen(user).html">BALENCIAGA</a></li>
                        </ul>
                    </ul>
                </li>
                <li><a href="../product-male/male_1(user).html">MALE</a></li>
                <li><a href="../product-female/female_1(user).html">FEMALE</a></li>
            </ul>
        </div>
        <form action="../product-result_of_searching/result_1(user).html">
            <div class="searchbox_wrapper">
                <input type="text" class="searchbox" placeholder="SEARCH">
                <img class="search-icon" src="../IMG_VID/icon/search.png" alt="search icon">
            </div>
        </form>
        <a href="../bag_page/bag(user).html"><img class="bag_position" src="../IMG_VID/icon/gio_hang.png" alt="bag"></a>
        <?php if (!empty($id)): ?>
            <a href="../../User/userpage/userpage.php">
                <p class="user_name"><?= htmlspecialchars($username) ?></p>
                <img class="user_position" src="<?= htmlspecialchars($image_url) ?>" alt="user_img">
            </a>
        <?php else: ?>
            <a href="../../User/signin_page/signin.php" style="text-decoration: none;">
                <p class="signin_button">SIGN IN</p>
                <img class="user_position" src="../../User/IMG_VID/icon/user.png" alt="user_img">
            </a>
        <?php endif; ?>
        <label for="menu-checkbox"><img class="option-mobile_position" src="../IMG_VID/icon/baque.png" alt="option"></label>
    </div>
    <div class="box_top2">
        <p><u>25% OFF ON NEW PRODUCTS</u><br><b>BUY NOW!</b></p>
    </div>


    <p class="title">PAYMENT</p>

    <div class="container">
        <form method="POST">
            <div class="user_infor">
                <h3>INFORMATION</h3>
                <div class="option_infor">
                    <div class="old_infor">
                        <div class="select_button">
                            <div class="selected_button"></div>
                        </div>
                        <p>Information Available</p>
                    </div>
                    <div class="new_infor">
                        <div class="select_button"></div>
                        <a href="/User/pay_page/pay(other_infor).html"><p>OTHER</p></a>
                    </div>
                </div>

                <!-- First Name -->
                <input type="text" name="first_name" class="first_name2 <?= empty($first_name) ? 'error' : '' ?>" placeholder="First Name" value="<?= htmlspecialchars($first_name) ?>" <?= empty($first_name) ? '' : 'readonly' ?>>

                <!-- Last Name -->
                <input type="text" name="last_name" class="last_name2 <?= empty($last_name) ? 'error' : '' ?>" placeholder="Last Name" value="<?= htmlspecialchars($last_name) ?>" <?= empty($last_name) ? '' : 'readonly' ?>>

                <!-- Address -->
                <input type="text" id="address" name="address" class="detail_address2 <?= empty($address) ? 'error' : '' ?>" placeholder="Detail Address" value="<?= htmlspecialchars($address) ?>" <?= empty($address) ? '' : 'readonly' ?>>
                <ul id="suggestions" style="border:1px solid #ccc; max-height:200px; overflow:auto;"></ul>

                <!-- Postal Code -->
                <input type="text" id="postal_code" name="postal_code" 
                       class="postal_code2 <?= (empty($city) || !isset($postal_codes[$city])) ? 'error' : '' ?>" 
                       placeholder="Postal Code" 
                       value="<?= htmlspecialchars($postal_code ?? '') ?>" 
                       readonly>

                <!-- Hidden fields for ward, district, city -->
                <input type="hidden" name="ward" id="ward" value="<?= htmlspecialchars($ward) ?>">
                <input type="hidden" name="district" id="district" value="<?= htmlspecialchars($district) ?>">
                <input type="hidden" name="city" id="city" value="<?= htmlspecialchars($city) ?>">

                <!-- Ward -->
                <input type="text" name="ward" class="ward2 <?= empty($ward) ? 'error' : '' ?>" placeholder="Ward" value="<?= htmlspecialchars($ward) ?>" <?= empty($ward) ? '' : 'readonly' ?>>

                <!-- District -->
                <input type="text" name="district" class="district2 <?= empty($district) ? 'error' : '' ?>" placeholder="District" value="<?= htmlspecialchars($district) ?>" <?= empty($district) ? '' : 'readonly' ?>>

                <!-- City -->
                <input type="text" name="city" class="city2 <?= empty($city) ? 'error' : '' ?>" placeholder="City" value="<?= htmlspecialchars($city) ?>" <?= empty($city) ? '' : 'readonly' ?>>

                <!-- Phone -->
                <input type="text" name="phone" class="phone_number2 <?= empty($phone) ? 'error' : '' ?>" placeholder="Phone Number" value="<?= htmlspecialchars($phone) ?>" <?= empty($phone) ? '' : 'readonly' ?>>

                <div class="phone_number_wrapper">
                    <img class="nation_icon" src="../IMG_VID/icon/VN.png" alt="nation">
                </div>

                <p class="payment-method_text">PAYMENT METHOD</p>
                <div class="payment-method_select">
                    <!-- <label for="payment_method">Payment Method:</label> -->
                    <select id="payment_method" name="payment_method">
                        <?php foreach ($payment_methods as $method): ?>
                            <option value="<?= htmlspecialchars($method['number']) ?>" <?= $method['type_name'] === 'CAST' ? 'selected' : '' ?>>
                                <?= htmlspecialchars($method['type_name']) ?><?= !empty($method['number']) ? ' - ' . htmlspecialchars($method['number']) : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="complete_button">COMPLETE</button>
            </div>
        </form>
        <div class="list">
            <h2>5 PRODUCTS</h2>
            <div class="infor">
                <div class="start">
                    <div class="quantityinList">
                        <p>1</p>
                        <p>1</p>
                        <p>1</p>
                        <p>1</p>
                        <p>1</p>
                    </div>
                    <div class="product">
                        <p>Ultra Boost 21 - ALL BLACK</p>
                        <p>NMD R1 - FRACTAL CAMO</p>
                        <p>JORDAN 1 LOW - JADE SMOKE</p>
                        <p>YEEZY 350 V2 - ONYX</p>
                        <p>YEEZY 350 V2 - SLATE</p>
                        <p><b>Shipping Fee</b></p>
                    </div>
                </div>
                <div class="end">
                    <div class="price2">
                        <p>$ 999.99</p>
                        <p>$ 999.99</p>
                        <p>$ 999.99</p>
                        <p>$ 999.99</p>
                        <p>$ 999.99</p>
                        <p>$ 0.00</p>
                    </div>
                </div>

            </div>
            <div class="line"></div>
            <div class="total">
                <p>TOTAL</p>
                <p class="price2">$ 4999.95</p>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const addressInput = document.getElementById("address");
        const suggestions = document.getElementById("suggestions");
        const wardInput = document.getElementById("ward");
        const districtInput = document.getElementById("district");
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

                                // Gán giá trị cho các trường ward, district, city
                                wardInput.value = addr.suburb || addr.neighbourhood || ""; // Phường
                                districtInput.value = addr.city_district || addr.county || ""; // Quận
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
            const isAddressValid = addressInput.value.trim() !== "";
            const isFirstNameValid = document.querySelector("input[name='first_name']").value.trim() !== "";
            const isLastNameValid = document.querySelector("input[name='last_name']").value.trim() !== "";
            const isPhoneValid = phoneInput.value.trim().match(/^(03|05|07|08|09)\d{8}$/); // Kiểm tra số điện thoại hợp lệ

            // Kiểm tra tất cả các điều kiện hiển thị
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
    });
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const addressInput = document.getElementById("address");
        const cityInput = document.getElementById("city");
        const postalCodeInput = document.getElementById("postal_code");

        // Hàm lấy postal code dựa trên thành phố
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

        // Kiểm tra nếu address đã có sẵn khi tải trang
        if (addressInput.value.trim() !== "" && cityInput.value.trim() !== "") {
            fetchPostalCode(cityInput.value.trim());
        }
    });
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const cityInput = document.getElementById("city");
        const postalCodeInput = document.getElementById("postal_code");

        // Hàm kiểm tra và cập nhật lớp 'error' cho postal_code
        function validatePostalCode() {
            if (cityInput.value.trim() === "" || postalCodeInput.value === "Unknown") {
                postalCodeInput.classList.add("error");
            } else {
                postalCodeInput.classList.remove("error");
            }
        }

        // Kiểm tra khi tải trang
        validatePostalCode();

        // Kiểm tra khi giá trị city thay đổi
        cityInput.addEventListener("input", function () {
            validatePostalCode();
        });
    });
    </script>

    <div class="option_bottom">
        <div class="text_bottom">
            <div class="text1">
                <span>BRAND</span>
                <p>ADIDAS</p>
                <p>NIKE</p>
                <p>YEEZY</p>
                <p>VANS</p>
                <p>BALENCIAGA</p>
            </div>

            <div class="text2">
                <span>ABOUT US</span>
                <p>OVERVIEW</p>
                <p>HISTORY</p>
                <p>FOUNDERS</p>
                <p>OBJECTIVES</p>
            </div>

            <div class="text3">
                <span>HELP</span>
                <p>PAY</p>
                <p>DELIVERY</p>
                <p>RETURN</p>
                <p>OTHER</p>
            </div>

            <div class="text4">
                <span>CONTACT US</span>
                <p>HOTLINE</p>
                <p>FACEBOOK</p>
                <p>INSTAGRAM</p>
            </div>
        </div>

    </div>

    <div class="copyright">
        <p>© 2024 HSH STORE</p>
    </div>


</body>

</html>