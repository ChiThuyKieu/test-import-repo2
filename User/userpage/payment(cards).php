<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
    <?php
        include_once("../config.php");

        $id = isset($_SESSION['id']) ? $_SESSION['id'] : "";

        

    // Phan Payments
        $customer_id = $id;
        $dem = 0;
        $card = 0;
        $wallet = 0;
        $account = 0;
        if (!empty($customer_id)) {
        $query = $conn->query("SELECT * FROM customers_info_detail c JOIN payments p ON c.id = p.customer_id WHERE c.id = $customer_id");

            if ($query && $query->num_rows > 0) {
                $_SESSION['payment_methods'] = []; // reset session trước

                while ($row = $query->fetch_assoc()) {
                    $_SESSION['payment_methods'][] = $row;
                    $dem++;

                    switch (strtolower($row['type'])) {
                        case 'card':
                            $card++;
                            break;
                        case 'wallet':
                            $wallet++;
                            break;
                        case 'bank': // hoặc 'account' tùy theo bạn đặt
                            $account++;
                            break;
                    }
                }
            }
        }

    // XỬ LÝ THÊM CARD MỚI
        if (isset($_POST['add_card'])) {
            $type_name = trim($_POST['type_name']);
            $number = trim($_POST['number']);
            $expiration_date = trim($_POST['expiration_date']);
            $cvv = trim($_POST['cvv']);
            $balance = floatval($_POST['balance']);
            $customer_id = $_SESSION['id'];

            // Kiểm tra thẻ đã tồn tại
            $stmt = $conn->prepare("SELECT * FROM payments WHERE customer_id = ? AND type_name = ? AND number = ?");
            $stmt->bind_param("iss", $customer_id, $type_name, $number);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                echo json_encode(['status' => 'error', 'message' => 'The card already exists.']);
                exit;
            }

            // Kiểm tra định dạng ngày/tháng
            if (preg_match('/^(0[1-9]|1[0-2])\/(\d{2})$/', $expiration_date)) {
                list($month, $year) = explode('/', $expiration_date);

                // Chuyển đổi năm thành định dạng đầy đủ (20YY)
                $currentYear = intval(date('y')); // Lấy 2 chữ số cuối của năm hiện tại
                $currentMonth = intval(date('m')); // Lấy tháng hiện tại
                $year = intval($year);

                if ($year < $currentYear || ($year === $currentYear && intval($month) < $currentMonth)) {
                    echo json_encode(['status' => 'error', 'message' => 'Expiration date must be in the future.']);
                    exit;
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Invalid date format. Please use MM/YY.']);
                exit;
            }

            // Kiểm tra CVV
            if (!preg_match('/^\d{3}$/', $cvv)) {
                echo json_encode(['status' => 'error', 'message' => 'CVV must be exactly 3 digits.']);
                exit;
            }

            // Thêm thẻ vào cơ sở dữ liệu
            if (!empty($type_name) && !empty($number) && !empty($expiration_date) && !empty($cvv) && $balance >= 0) {
                if (preg_match('/^\d{16}$/', $number)) {
                    $stmt = $conn->prepare("INSERT INTO payments (customer_id, type, type_name, number, expiration_date, cvv, balance) VALUES (?, 'card', ?, ?, ?, ?, ?)");
                    $stmt->bind_param("issssd", $customer_id, $type_name, $number, $expiration_date, $cvv, $balance);
                    $stmt->execute();

                    // Lưu đường dẫn hiện tại vào session
                    $_SESSION['return_to'] = $_SERVER['HTTP_REFERER'] ?? $_SERVER['REQUEST_URI'];

                    // Chuyển hướng sang trang xác thực
                    echo json_encode(['status' => 'success', 'redirect' => 'verification.php']);
                    exit;
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'The card number must be exactly 16 digits.']);
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Please fill in all card details.']);
            }
            exit;
        } 
    // XOÁ THẺ
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
        $cardId = intval($_POST['id']);
        $customer_id = $_SESSION['id'];

        // Xác thực ID chủ thẻ để tránh xóa bậy
        $query = "DELETE FROM payments WHERE id = $cardId AND customer_id = $customer_id";
        if ($conn->query($query)) {
            echo 'success';
        } else {
            echo 'error';
        }
        exit; // Đảm bảo không có nội dung nào khác được gửi sau phản hồi
    }   

    ?>




    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="userpage.css">
        <link rel="stylesheet" href="userpage_reponsive.css">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap" rel="stylesheet">
        
        <!-- HO TRO CHINH ANH -->
        <!-- Cropper.js CSS -->
        <link  href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet"/>
        <!-- Cropper.js JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>


        <script src="https://kit.fontawesome.com/644818b674.js" crossorigin="anonymous"></script>

        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>HSH Store</title>

        <link rel="apple-touch-icon" sizes="57x57" href="../../favicon/apple-icon-57x57.png">
        <link rel="apple-touch-icon" sizes="60x60" href="../../favicon../../favicon/apple-icon-60x60.png">
        <link rel="apple-touch-icon" sizes="72x72" href="../../favicon/apple-icon-72x72.png">
        <link rel="apple-touch-icon" sizes="76x76" href="../../favicon/apple-icon-76x76.png">
        <link rel="apple-touch-icon" sizes="114x114" href="../../favicon/apple-icon-114x114.png">
        <link rel="apple-touch-icon" sizes="120x120" href="../../favicon/apple-icon-120x120.png">
        <link rel="apple-touch-icon" sizes="144x144" href="../../favicon/apple-icon-144x144.png">
        <link rel="apple-touch-icon" sizes="152x152" href="../../favicon/apple-icon-152x152.png">
        <link rel="apple-touch-icon" sizes="180x180" href="../../favicon/apple-icon-180x180.png">
        <link rel="icon" type="image/png" sizes="192x192" href="../../favicon/android-icon-192x192.png">
        <link rel="icon" type="image/png" sizes="32x32" href="../../favicon/../../favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="96x96" href="../../favicon/../../favicon-96x96.png">
        <link rel="icon" type="image/png" sizes="16x16" href="../../favicon/../../favicon-16x16.png">
        <link rel="manifest" href="../../favicon/manifest.json">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="../../../favicon/ms-icon-144x144.png">
        <meta name="theme-color" content="#ffffff">
    </head>

    <body>

        <div class="box_top">
            <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
        </div>


        <div class="container">
            <div class="menu">
                <a href="../../index.php">
                    <div class="logo">
                        <img src="../IMG_VID/LOGO/CIRCLE LOGO.PNG" alt="">
                        <p>HSH STORE</p>
                    </div>
                </a>

                <form method="POST">
                    <a href="userpage.php" class="danhmuc" name="profile">PROFILE</a>
                    <a href="historyorder.php" class="danhmuc" name="history">HISTORY ORDER</a>
                    <a href="payment(cards).php" class="danhmuc" name="payment">PAYMENT METHOD</a>
                    <a href="setting.php" class="danhmuc" name="setting">ACCOUNT SETTING</a>
                </form>
                <form action="logout.php" method="POST" id="logout">
                        <button class="danhmuc" id="logout-button">LOG OUT</button>
                </form>

            </div>


    <div class="payment">
        <div class="methods_container">
            <form class="methods_table" method="POST">
            <button type="submit" name="cards" style="background: linear-gradient(to right, #a48d49, #cdb15d, #ddc06e, #d2a938);color: white">CARDS</button>
            <button type="submit" name="wallets">E-WALLETS</button>
            <button type="submit" name="accounts">BANK ACCOUNTS</button>
            </form>
        </div>

        <?php
        if (isset($_POST['wallets'])) {
            echo "<script>window.location.href = 'payment(wallets).php';</script>";
        } elseif (isset($_POST['accounts'])) {
            // Hiển thị Bank Accounts
            echo "<script>window.location.href = 'payment(accounts).php';</script>";
        } else {
            // Hiển thị Cards (mặc định)
        ?>
            <div class="cards_and_infor">
                <!-- Danh sách thẻ -->
                <div class="cards" id="cards-section">
                    <?php if ($dem != 0): ?>
                        <?php foreach ($_SESSION['payment_methods'] as $index => $method): ?>
                            <?php if ($method['type'] === 'card'): ?>
                                <div class="each_card selectable-card" data-card='<?= json_encode($method) ?>'>
                                    <div class="infor_card">
                                        <p>CURRENT BALANCE</p>
                                        <p>$ <?= number_format($method['balance'], 1) ?></p>
                                        <p><?= $_SESSION['first_name'] . ' ' . $_SESSION['last_name'] ?></p>
                                        <p><?= chunk_split($method['number'], 4, ' ') ?></p>
                                    </div>
                                    <div class="logo_method">
                                        <img src="../IMG_VID/icon/<?= strtolower($method['type_name']) ?>_logo.png" alt="">
                                        <p><?= $method['expiration_date'] ?></p>
                                    </div>
                                </div>
                                <button style = "border: none" class="delete-card-btn" data-id="<?= $method['id']  ?>"><i class="fas fa-trash"></i></button>

                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if ($card < 3): ?>
                        <div class="each_card add">
                            <i class="fa-solid fa-circle-plus custom-add" style="font-size: 32px; color: #007bff;"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Thông tin chi tiết thẻ -->
                <div class="infor" id="infoView">
                                    <p>USING CARD:</p>
                                    <img id="card-logo" src="" alt="">
                                    <p>CARD NUMBER: </p>
                                    <input type="text" class="text_box" id="card-number" readonly>
                                    <p>NAME: </p>
                                    <input type="text" class="text_box" id="card-name" readonly>
                                    <p>EXPIRATION DATE: </p>
                                    <input type="text" class="text_box" id="card-exp" readonly>
                                    <p>CVV: </p>
                                    <input type="text" class="text_box" id="card-cvv" readonly>
                                </div>

                <!-- Form thêm thẻ -->
                <form method="POST" action="" id="addCardForm" class="infor" style="display: none; margin-right: 10%;">
                    <div id="messageBox" style="display: none; margin-bottom: 10px;"></div> <!-- Thông báo lỗi -->
                    <p>TYPE NAME:</p>
                    <select name="type_name" class="text_box" style="box-shadow:none" required>
                        <option value="">-- Choose Card Type --</option>
                        <option value="VISA">VISA</option>
                        <option value="MASTERCARD">MASTERCARD</option>
                        <option value="NAPAS">NAPAS</option>
                    </select>

                    <p>CARD NUMBER:</p>
                    <input type="text" name="number" class="text_box" required>

                    <p>EXPIRATION DATE:</p>
                    <input type="text" name="expiration_date" class="text_box" required placeholder="MM/YY" maxlength="5">

                    <p>CVV:</p>
                    <input type="text" name="cvv" class="text_box" required>

                    <p>BALANCE:</p>
                    <input type="number" name="balance" class="text_box" step="0.01" required>

                    <input type="hidden" name="add_card" value="1">

                    <div class="button-row">
                        <button type="submit" class="add_button">Add Card</button>
                        <button type="button" id="cancelAdd" class="add_button cancel">Cancel</button>
                    </div>
                </form>
                <div id="messageBox" style="display: none;"></div>
            </div>

            <script>
                
                const cardElements = document.querySelectorAll('.selectable-card');
                const infoView = document.getElementById('infoView');
                const addCardForm = document.getElementById('addCardForm');
                const cardLogo = document.getElementById('card-logo');

                function updateCardInfo(cardDiv) {
                    if (cardDiv) {
                        const data = JSON.parse(cardDiv.dataset.card);
                        cardLogo.src = "../IMG_VID/icon/" + data.type_name.toLowerCase() + "_logo.png";
                        document.getElementById('card-number').value = data.number;
                        document.getElementById('card-name').value = "<?= $_SESSION['first_name'] ?> <?= $_SESSION['last_name'] ?>";
                        document.getElementById('card-exp').value = data.expiration_date;
                        document.getElementById('card-cvv').value = data.cvv;
                    } else {
                        // Hiển thị hình ảnh mặc định khi không có thẻ
                        cardLogo.src = "../IMG_VID/icon/card_no_information.png";
                        document.getElementById('card-number').value = "";
                        document.getElementById('card-name').value = "";
                        document.getElementById('card-exp').value = "";
                        document.getElementById('card-cvv').value = "";
                    }
                }

                cardElements.forEach((el, i) => {
                    el.addEventListener('click', () => {
                        updateCardInfo(el);
                        infoView.style.display = 'block';
                        addCardForm.style.display = 'none';
                    });
                    if (i === 0) {
                        updateCardInfo(el);
                    }
                });

                if (cardElements.length === 0) {
                    updateCardInfo(null); // Không có thẻ nào, hiển thị hình mặc định
                }

                const addBtn = document.querySelector('.custom-add');
                if (addBtn) {
                    addBtn.onclick = function () {
                        infoView.style.display = 'none';
                        addCardForm.style.display = 'block';
                    };
                }

                document.getElementById('cancelAdd').onclick = function () {
                    addCardForm.style.display = 'none';
                    infoView.style.display = 'block';
                    const firstCard = document.querySelector('.selectable-card');
                    if (firstCard) updateCardInfo(firstCard);
                };

                //Xoa
                document.querySelectorAll('.delete-card-btn').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const cardId = this.dataset.id;
                        if (!confirm("Are you sure you want to delete this card?")) return;

                        fetch('payment(cards).php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: 'id=' + encodeURIComponent(cardId)
                        })
                        .then(res => res.text())
                        .then(res => {
                            if (res.trim() === 'success') {
                                // Xóa thẻ khỏi giao diện
                                const cardElement = this.closest('.selectable-card');
                                if (cardElement) {
                                    cardElement.remove();
                                }

                                // Cập nhật biến card nếu cần
                                if (typeof window.card !== 'undefined') {
                                    window.card--;
                                }

                                // alert('Thẻ đã được xóa thành công!');
                                location.reload(); // Reload lại trang sau khi thông báo
                            } else {
                                alert('Failed to delete the card.');
                            }
                        })
                        .catch(err => {
                            console.error('Error while deleting the card:', err);
                            alert('An error occurred. Please try again.');
                        });
                    });
                });

                document.getElementById('addCardForm').addEventListener('submit', function (e) {
                    e.preventDefault(); // Ngăn form gửi đi theo cách thông thường

                    const formData = new FormData(this);

                    fetch('payment(cards).php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        const messageBox = document.getElementById('messageBox');
                        if (data.status === 'error') {
                            // Hiển thị thông báo lỗi
                            messageBox.textContent = data.message;
                            messageBox.style.color = 'red';
                            messageBox.style.display = 'block';
                        } else if (data.status === 'success') {
                            // Chuyển hướng sang trang xác thực
                            window.location.href = data.redirect;
                        }
                    })
                    .catch(error => {
                        console.error('Lỗi:', error);
                    });
                });

                // Hàm kiểm tra ngày hợp lệ
                function checkDate(day, month, year) {
                    const date = new Date(year, month - 1, day);
                    return date.getMonth() + 1 === month && date.getDate() === day;
                }

                document.querySelector('input[name="expiration_date"]').addEventListener('input', function (e) {
                    const value = this.value.replace(/\D/g, ''); // Loại bỏ ký tự không phải số
                    if (value.length >= 2) {
                        this.value = value.slice(0, 2) + '/' + value.slice(2, 4);
                    } else {
                        this.value = value;
                    }
                });

                document.addEventListener("DOMContentLoaded", function () {
                    const expirationInput = document.querySelector('input[name="expiration_date"]');

                    if (expirationInput) {
                        expirationInput.addEventListener("input", function () {
                            let value = this.value.replace(/\D/g, ""); // Loại bỏ ký tự không phải số
                            if (value.length >= 2) {
                                this.value = value.slice(0, 2) + '/' + value.slice(2, 4);
                            } else {
                                this.value = value;
                            }
                        });
                    }
                });
            </script>


                
            </div>
        <?php } ?>
    </div>










        <!-- <div class="option_bottom">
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
        </div> -->



    </body>

    </html>


