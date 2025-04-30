<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
?>
<?php
    include_once("../config.php");

    $id = isset($_SESSION['id']) ? $_SESSION['id'] : "";
    if (!empty($id)) {
        $query = $conn->query("SELECT * FROM customer_account u JOIN customers_info_detail c ON u.id = c.id WHERE u.id = '$id'");
    
        if ($query && $query->num_rows > 0) {
            $row = $query->fetch_assoc();
    
            $_SESSION['image_url'] = (!empty($row['image_url'])) ? $row['image_url'] : "../IMG_VID/icon/user2.png";
            $_SESSION['last_name']   = $row['last_name'] ?? NULL;
            $_SESSION['first_name']  = $row['first_name'] ?? NULL;
            $_SESSION['date_of_birth'] = $row['date_of_birth'] ?? NULL;
            $_SESSION['sex']         = $row['sex'] ?? NULL;
            $_SESSION['email']       = $row['email'] ?? NULL;
            $_SESSION['phone']       = $row['phone'] ?? NULL;
            $_SESSION['address']     = $row['address'] ?? NULL;
        }
    }
    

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
                    case 'account': // hoặc 'account' tùy theo bạn đặt
                        $account++;
                        break;
                }
            }
        }
    }

// XỬ LÝ THÊM CARD MỚI
    if (isset($_POST['add_account'])) {
        $type_name = trim($_POST['type_name']);
        $number = trim($_POST['number']);
        $balance = floatval($_POST['balance']);
        $customer_id = $_SESSION['id'];

        // Kiểm tra số tài khoản theo ngân hàng
        if ($type_name === 'BIDV' && !preg_match('/^\d{14}$/', $number)) {
            echo json_encode(['status' => 'error', 'message' => 'BIDV account number must be exactly 14 digits.']);
            exit;
        } elseif ($type_name === 'MBBANK' && !preg_match('/^\d{13}$/', $number)) {
            echo json_encode(['status' => 'error', 'message' => 'MBBANK account number must be exactly 13 digits.']);
            exit;
        }

        // Kiểm tra các trường khác
        if (!empty($type_name) && !empty($number) && $balance >= 0) {
            $stmt = $conn->prepare("INSERT INTO payments (customer_id, type, type_name, number, balance) VALUES (?, 'account', ?, ?, ?)");
            $stmt->bind_param("issd", $customer_id, $type_name, $number, $balance);
            $stmt->execute();

            // Lưu đường dẫn hiện tại để quay lại sau khi xác thực
            $_SESSION['return_to'] = $_SERVER['REQUEST_URI'];

            // Trả về phản hồi JSON với URL chuyển hướng
            echo json_encode(['status' => 'success', 'redirect' => 'verification.php']);
            exit;
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Please fill in all account details.']);
            exit;
        }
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
                <button type="submit" name="cards">CARDS</button>
                <button type="submit" name="wallets">E-WALLETS</button>
                <button type="submit" name="accounts" style="background: linear-gradient(to right, #a48d49, #cdb15d, #ddc06e, #d2a938);color: white">BANK ACCOUNTS</button>
                </form>
            </div>

            <?php
            if (isset($_POST['wallets'])) {
                echo "<script>window.location.href = 'payment(wallets).php';</script>";
            } elseif (isset($_POST['cards'])) {
                echo "<script>window.location.href = 'payment(cards).php';</script>";
            } else {
            ?>
                <div class="cards_and_infor">
                    <!-- Danh sách thẻ -->
                    <div class="cards" id="cards-section">
                        <?php if ($dem != 0): ?>
                            <?php foreach ($_SESSION['payment_methods'] as $index => $method): ?>
                                <?php if ($method['type'] === 'account'): ?>
                                    <div class="each_card selectable-card" data-card='<?= json_encode($method) ?>'>
                                        <div class="infor_card">
                                            <p>CURRENT BALANCE</p>
                                            <p>$ <?= number_format($method['balance'], 1) ?></p>
                                            <p><?= $_SESSION['first_name'] . ' ' . $_SESSION['last_name'] ?></p>
                                            <p><?= chunk_split($method['number'], 4, ' ') ?></p>
                                        </div>
                                        <div class="logo_method">
                                            <img src="../IMG_VID/icon/<?= strtolower($method['type_name']) ?>_logo.png" alt="icon">
                                            <!-- <p><?= $method['expiration_date'] ?></p> -->
                                        </div>
                                    </div>
                                    <button style = "border: none" class="delete-card-btn" data-id="<?= $method['id']  ?>"><i class="fas fa-trash"></i></button>

                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if ($account < 3): ?>
                            <div class="each_card add">
                                <i class="fa-solid fa-circle-plus custom-add" style="font-size: 32px; color: #007bff;"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Thông tin chi tiết thẻ -->
                    <div class="infor" id="infoView">
                                        <p>BANK NAME:</p>
                                        <img id="card-logo" src="" alt="">
                                        <p>ACCOUNT NUMBER: </p>
                                        <input type="text" class="text_box" id="card-number" readonly>
                                        <p>NAME: </p>
                                        <input type="text" class="text_box" id="card-name" readonly>
                                        <!-- <p>EXPIRATION DATE: </p>
                                        <input type="text" class="text_box" id="card-exp" readonly>
                                        <p>CVV: </p>
                                        <input type="text" class="text_box" id="card-cvv" readonly> -->
                                    </div>

                    <!-- Form thêm thẻ -->
                    <form method="POST" action="" id="addAccountForm" class="infor" style="display: none; margin-right: 10%;">
                        <div id="messageBox" style="display: none; margin-bottom: 10px;"></div> <!-- Thông báo lỗi -->
                        <p>BANK NAME:</p>
                        <select name="type_name" class="text_box" style="box-shadow:none" required>
                            <option value="">-- Choose Bank --</option>
                            <option value="BIDV">BIDV</option>
                            <option value="MBBANK">MBBANK</option>
                        </select>

                        <p>ACCOUNT NUMBER:</p>
                        <input type="text" name="number" class="text_box" required>

                        <p>BALANCE:</p>
                        <input type="number" name="balance" class="text_box" step="0.01" required>

                        <input type="hidden" name="add_account" value="1">

                        <div class="button-row">
                            <button type="submit" class="add_button">Add Account</button>
                            <button type="button" id="cancelAdd" class="add_button cancel">Cancel</button>
                        </div>
                    </form>

                    <div id="messageBox" style="display: none;"></div>

                </div>

                <script>
                    const cardElements = document.querySelectorAll('.selectable-card');
                    const infoView = document.getElementById('infoView');
                    const addAccountForm = document.getElementById('addAccountForm');
                    const cardLogo = document.getElementById('card-logo');

                    function updateCardInfo(cardDiv) {
                        if (cardDiv) {
                            const data = JSON.parse(cardDiv.dataset.card);
                            cardLogo.src = "../IMG_VID/icon/" + data.type_name.toLowerCase() + "_logo.png";
                            document.getElementById('card-number').value = data.number;
                            document.getElementById('card-name').value = "<?= $_SESSION['first_name'] ?> <?= $_SESSION['last_name'] ?>";
                        } else {
                            // Hiển thị hình ảnh mặc định khi không có tài khoản
                            cardLogo.src = "../IMG_VID/icon/card_no_information.png";
                            document.getElementById('card-number').value = "";
                            document.getElementById('card-name').value = "";
                        }
                    }

                    cardElements.forEach((el, i) => {
                        el.addEventListener('click', () => {
                            updateCardInfo(el);
                            infoView.style.display = 'block';
                            addAccountForm.style.display = 'none';
                        });
                        if (i === 0) {
                            updateCardInfo(el);
                        }
                    });

                    if (cardElements.length === 0) {
                        updateCardInfo(null); // Không có tài khoản nào, hiển thị hình mặc định
                    }

                    const addBtn = document.querySelector('.custom-add');
                    if (addBtn) {
                        addBtn.onclick = function () {
                            infoView.style.display = 'none';
                            addAccountForm.style.display = 'block'; // Sửa từ addCardForm thành addAccountForm
                        };
                    }

                    document.getElementById('cancelAdd').onclick = function () {
                        addAccountForm.style.display = 'none'; // Sửa từ addCardForm thành addAccountForm
                        infoView.style.display = 'block';
                        const firstCard = document.querySelector('.selectable-card');
                        if (firstCard) updateCardInfo(firstCard);
                    };

                    //Xoa
                    document.querySelectorAll('.delete-card-btn').forEach(btn => {
                        btn.addEventListener('click', function () {
                            const cardId = this.dataset.id;
                            if (!confirm("Bạn có chắc muốn xóa thẻ này?")) return;

                            fetch('payment(accounts).php', {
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
                                    alert('Xóa thất bại');
                                }
                            })
                            .catch(err => {
                                console.error('Lỗi khi xóa thẻ:', err);
                                alert('Đã xảy ra lỗi. Vui lòng thử lại.');
                            });
                        });
                    });

                    document.getElementById('addAccountForm').addEventListener('submit', function (e) {
                        e.preventDefault(); // Ngăn form gửi đi theo cách thông thường

                        const formData = new FormData(this);

                        fetch('payment(accounts).php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success' && data.redirect) {
                                // Chuyển hướng ngay lập tức sang trang xác thực
                                window.location.href = data.redirect;
                            } else if (data.status === 'error') {
                                // Hiển thị thông báo lỗi
                                const messageBox = document.getElementById('messageBox');
                                messageBox.textContent = data.message;
                                messageBox.style.color = 'red';
                                messageBox.style.display = 'block';
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                    });
                </script>


                    
                </div>
            <?php } ?>
        </div>

    </body>

</html>


