<?php
    include_once("../config.php");

    session_start();

    // Xử lý khi người dùng nhấn nút "Complete"
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action']) && $_POST['action'] === 'complete') {
        $id = isset($_SESSION['id']) ? $_SESSION['id'] : "";

        if (!empty($id)) {
            $first_name = trim($_POST['first_name'] ?? "");
            $last_name = trim($_POST['last_name'] ?? "");
            $address = trim($_POST['address'] ?? "");
            $ward = trim($_POST['ward'] ?? "");
            $district = trim($_POST['district'] ?? "");
            $city = trim($_POST['city'] ?? "");
            $phone = trim($_POST['phone'] ?? "");

            // Regex patterns
            $nameRegex = "/^[a-zA-ZÀÁÂÃÈÉÊÌÍÒÓÔÕÙÚĂĐĨŨƠàáâãèéêìíòóôõùúăđĩũơƯĂẠẢẤẦẨẪẬẮẰẲẴẶẸẺẼỀỀỂưăạảấầẩẫậắằẳẵặẹẻẽềềểếỄỆỈỊỌỎỐỒỔỖỘỚỜỞỠỢỤỦỨỪễệỉịọỏốồổỗộớờởỡợụủứừỬỮỰỲỴÝỶỸỳỵỷỹ\s]+$/";
            $phoneRegex = "/^(03|05|07|08|09)\d{8}$/";

            // Kiểm tra dữ liệu
            if (!preg_match($nameRegex, $first_name) || !preg_match($nameRegex, $last_name)) {
                $error = "Invalid name format.";
            } elseif (empty($address) || empty($ward) || empty($district) || empty($city)) {
                $error = "Address fields cannot be empty.";
            } elseif (!preg_match($phoneRegex, $phone)) {
                $error = "Invalid phone number format.";
            } else {
                // Lưu dữ liệu vào cơ sở dữ liệu
                $stmt = $conn->prepare("UPDATE customers SET first_name = ?, last_name = ?, address = ?, ward = ?, district = ?, city = ?, phone = ? WHERE id = ?");
                $stmt->bind_param("sssssssi", $first_name, $last_name, $address, $ward, $district, $city, $phone, $id);

                if ($stmt->execute()) {
                    // Chuyển hướng đến trang verification nếu lưu thành công
                    header("Location: ../userpage/verification.php");
                    exit;
                } else {
                    $error = "Database error. Please try again.";
                }

                $stmt->close();
            }
        } else {
            $error = "User not logged in.";
        }
    }

    // Lấy thông tin khách hàng từ DB
    $id = isset($_SESSION['id']) ? $_SESSION['id'] : "";
    $first_name = $last_name = $address = $ward = $district = $city = $phone = $postal_code = "";
    $payment_methods = [];
    $all_fields_filled = true;

    if (!empty($id)) {
        $query = $conn->query("SELECT * FROM customers WHERE id = '$id'");
        if ($query && $query->num_rows > 0) {
            $row = $query->fetch_assoc();
            $first_name = $row['first_name'] ?? "";
            $last_name = $row['last_name'] ?? "";
            $address = $row['address'] ?? "";
            $ward = $row['ward'] ?? "";
            $district = $row['district'] ?? "";
            $city = $row['city'] ?? "";
            $phone = $row['phone'] ?? "";

            include_once("postal_code.php");
            $postal_code = get_postal_code($city);
        }

        $fields = [$first_name, $last_name, $address, $ward, $district, $city, $phone];
        foreach ($fields as $field) {
            if (empty($field)) {
                $all_fields_filled = false;
                break;
            }
        }

        $payment_query = $conn->query("SELECT type_name, number FROM payments WHERE customer_id = '$id'");
        if ($payment_query && $payment_query->num_rows > 0) {
            while ($payment_row = $payment_query->fetch_assoc()) {
                $payment_methods[] = $payment_row;
            }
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
        <a href="/home(user).html"><img class="logo_position" src="../IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>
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
                <img class="search-icon" src="/User/IMG_VID/icon/search.png" alt="search icon">
            </div>
        </form>
        <a href="../bag_page/bag(user).html"><img class="bag_position" src="../IMG_VID/icon/gio_hang.png" alt="bag"></a>
        <a href="../userpage(profile)/profile(NOEDIT).html">
            <p class="user_name">NGUYEN VAN A</p>
            <img class="user_position" src="/User/IMG_VID/icon/user2.png" alt="../_img">
        </a>


        <label for="menu-checkbox"><img class="option-mobile_position" src="../IMG_VID/icon/baque.png"
                alt="option"></label>
    </div>
    <div class="box_top2">
        <p><u>25% OFF ON NEW PRODUCTS</u><br><b>BUY NOW!</b></p>
    </div>


    <p class="title">PAYMENT</p>

    <div class="container">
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

            <!-- Option 1: Existing Information -->
            <?php if (!isset($_GET['option']) || $_GET['option'] !== 'other'): ?>
                <input type="text" name="first_name" class="first_name2 <?php echo empty($first_name) ? 'required-field' : ''; ?>"
                       placeholder="First Name"
                       value="<?php echo htmlspecialchars($first_name); ?>"
                       <?php echo empty($first_name) ? '' : 'readonly'; ?>>
                <input type="text" name="last_name" class="last_name2 <?php echo empty($last_name) ? 'required-field' : ''; ?>"
                       placeholder="Last Name"
                       value="<?php echo htmlspecialchars($last_name); ?>"
                       <?php echo empty($last_name) ? '' : 'readonly'; ?>>
                <input type="text" name="address" class="detail_address2 <?php echo empty($address) ? 'required-field' : ''; ?>"
                       placeholder="Detail Address"
                       value="<?php echo htmlspecialchars($address); ?>"
                       <?php echo empty($address) ? '' : 'readonly'; ?>>
                <input type="text" name="ward" class="ward2 <?php echo empty($ward) ? 'required-field' : ''; ?>"
                       placeholder="Ward"
                       value="<?php echo htmlspecialchars($ward); ?>"
                       <?php echo empty($ward) ? '' : 'readonly'; ?>>
                <input type="text" name="district" class="district2 <?php echo empty($district) ? 'required-field' : ''; ?>"
                       placeholder="District"
                       value="<?php echo htmlspecialchars($district); ?>"
                       <?php echo empty($district) ? '' : 'readonly'; ?>>
                <input type="text" name="city" class="city2 <?php echo empty($city) ? 'required-field' : ''; ?>"
                       placeholder="City"
                       value="<?php echo htmlspecialchars($city); ?>"
                       <?php echo empty($city) ? '' : 'readonly'; ?>>
                <input type="text" class="postal_code2" placeholder="Postal Code" 
                       value="<?php echo htmlspecialchars($postal_code); ?>" readonly>
                <div class="phone_number_wrapper">
                    <input type="text" name="phone" class="phone_number2 <?php echo empty($phone) ? 'required-field' : ''; ?>"
                           placeholder="Phone Number"
                           value="<?php echo htmlspecialchars($phone); ?>"
                           <?php echo empty($phone) ? '' : 'readonly'; ?>>
                    <img class="nation_icon" src="../IMG_VID/icon/VN.png" alt="nation">
                </div>
            <?php endif; ?>

            <!-- Option 2: New Information -->
            <?php if (isset($_GET['option']) && $_GET['option'] === 'other'): ?>
                <form method="POST" action="">
                    <p class="error_message" id="address_error"></p>
                </div>
                <input type="text" id="ward" class="ward2" placeholder="Ward" readonly>
                <input type="text" id="district" class="district2" placeholder="District" readonly>
                <input type="text" id="city" class="city2" placeholder="City" readonly>
                <div class="input_wrapper">
                    <input type="text" id="phone" class="phone_number2" placeholder="Phone Number">
                    <p class="error_message" id="phone_error"></p>
                </div>
            <?php endif; ?>

            <!-- Payment Method -->
            <p class="payment-method_text">PAYMENT METHOD</p>
            <div class="payment-method_select">
                <label for="payment_method"></label>
                <select id="payment_method" name="payment_method">
                    <option value="cast" selected>CAST</option>
                    <?php foreach ($payment_methods as $method): ?>
                        <option value="<?php echo htmlspecialchars($method['type_name']); ?>">
                            <?php echo htmlspecialchars($method['type_name'] . " - " . chunk_split($method['number'], 4, ' ')); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Complete Button -->
            <button class="complete_button">COMPLETE</button>
        </div>

        <!-- Đưa list vào trong container -->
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

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const completeButton = document.querySelector(".complete_button");
        const firstNameInput = document.getElementById("first_name");
        const lastNameInput = document.getElementById("last_name");
        const addressInput = document.getElementById("address");
        const wardInput = document.getElementById("ward");
        const districtInput = document.getElementById("district");
        const cityInput = document.getElementById("city");
        const phoneInput = document.getElementById("phone");
        const suggestions = document.getElementById("suggestions");

        // Regex patterns
        const nameRegex = /^[a-zA-ZÀÁÂÃÈÉÊÌÍÒÓÔÕÙÚĂĐĨŨƠàáâãèéêìíòóôõùúăđĩũơƯĂẠẢẤẦẨẪẬẮẰẲẴẶẸẺẼỀỀỂưăạảấầẩẫậắằẳẵặẹẻẽềềểếỄỆỈỊỌỎỐỒỔỖỘỚỜỞỠỢỤỦỨỪễệỉịọỏốồổỗộớờởỡợụủứừỬỮỰỲỴÝỶỸỳỵỷỹ\s]+$/;
        const phoneRegex = /^(03|05|07|08|09)\d{8}$/;

        // Validate First Name
        if (firstNameInput) {
            firstNameInput.addEventListener("input", function () {
                const error = document.getElementById("first_name_error");
                if (!nameRegex.test(this.value.trim())) {
                    error.textContent = "Invalid First Name.";
                    this.classList.add("error");
                } else {
                    error.textContent = "";
                    this.classList.remove("error");
                }
            });
        }

        // Validate Last Name
        if (lastNameInput) {
            lastNameInput.addEventListener("input", function () {
                const error = document.getElementById("last_name_error");
                if (!nameRegex.test(this.value.trim())) {
                    error.textContent = "Invalid Last Name.";
                    this.classList.add("error");
                } else {
                    error.textContent = "";
                    this.classList.remove("error");
                }
            });
        }

        // Address Suggestions
        if (addressInput) {
            addressInput.addEventListener("input", function () {
                const query = this.value.trim();
                if (query.length < 3) {
                    suggestions.innerHTML = "";
                    return;
                }

                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&addressdetails=1`)
                    .then(response => response.json())
                    .then(data => {
                        suggestions.innerHTML = "";
                        data.forEach(item => {
                            const li = document.createElement("li");
                            li.textContent = item.display_name;
                            li.addEventListener("click", function () {
                                addressInput.value = item.display_name;
                                suggestions.innerHTML = "";

                                // Extract ward, district, city
                                const addr = item.address;
                                wardInput.value = addr.suburb || "";
                                districtInput.value = addr.city_district || addr.county || "";
                                cityInput.value = addr.city || addr.state || "";
                            });
                            suggestions.appendChild(li);
                        });
                    });
            });
        }

        // Validate Phone
        if (phoneInput) {
            phoneInput.addEventListener("input", function () {
                const error = document.getElementById("phone_error");
                if (!phoneRegex.test(this.value.trim())) {
                    error.textContent = "Invalid phone number.";
                    this.classList.add("error");
                } else {
                    error.textContent = "";
                    this.classList.remove("error");
                }
            });
        }

        // Handle Complete Button
        completeButton.addEventListener("click", function () {
            let allValid = true;

            // Check all fields
            [firstNameInput, lastNameInput, addressInput, phoneInput].forEach(input => {
                if (input && (input.value.trim() === "" || input.classList.contains("error"))) {
                    input.classList.add("error");
                    allValid = false;
                }
            });

            if (wardInput && (!wardInput.value || !districtInput.value || !cityInput.value)) {
                addressInput.classList.add("error");
                allValid = false;
            }

            if (allValid) {
                // Redirect to verification page
                window.location.href = "../userpage/verification.php";
            } else {
                alert("Please fill in all required fields correctly.");
            }
        });
    });
    </script>


</body>

</html>