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
                $_SESSION['country']  = $row['country'] ?? NULL;
                $_SESSION['password']  = $row['password'] ?? NULL;
                $_SESSION['pin_code']  = $row['pin_code'] ?? NULL;
                
            }
        }
        

        //SỬA/THÊM THÔNG TIN
        if (isset($_POST['save_changes'])) {
            $country = $_POST['country'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $pin_code = $_POST['pin_code'];
            $id = $_SESSION['id'];
            
            // Mã hóa mật khẩu nếu người dùng đã thay đổi (không phải là dấu chấm)
            if ($password != "••••••••") {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            } else {
                // Nếu không thay đổi, giữ nguyên mật khẩu cũ
                $hashed_password = $_SESSION['password'];
            }
            

            // Kiểm tra email đã tồn tại chưa (ngoại trừ chính user hiện tại)
            $stmt_check_email = $conn->prepare("SELECT COUNT(*) FROM customer_account WHERE email = ? AND id != ?");
            $stmt_check_email->bind_param("si", $email, $id);
            $stmt_check_email->execute();
            $stmt_check_email->bind_result($email_count);
            $stmt_check_email->fetch();
            $stmt_check_email->close();

            if ($email_count > 0) {
                echo "<script>alert('This email already exists. Please choose another email.'); window.history.back();</script>";
                exit;
            }

            // Cập nhật bảng customers_info_detail
            $stmt1 = $conn->prepare("UPDATE customers_info_detail SET country = ? WHERE id = ?");
            $stmt1->bind_param("si", $country, $id);
            $result1 = $stmt1->execute();
            
            // Cập nhật bảng customer_account với email, mật khẩu đã mã hóa và pin_code
            $stmt2 = $conn->prepare("UPDATE customer_account SET email = ?, password = ?, pin_code = ? WHERE id = ?");
            $stmt2->bind_param("sssi", $email, $hashed_password, $pin_code, $id);
            $result2 = $stmt2->execute();
        
            if ($result1 && $result2) {
                $_SESSION['country'] = $country;
                $_SESSION['email'] = $email;
                // Không lưu mật khẩu thực tế vào session vì lý do bảo mật
                $_SESSION['password'] = $hashed_password; // Hoặc bạn có thể không lưu mật khẩu vào session
                $_SESSION['pin_code'] = $pin_code;
                
                echo "<script>alert('Update successful!'); location.href='setting.php';</script>";
                exit;
            } else {
                echo "<script>alert('An error occurred while updating: " . $conn->error . "');</script>";
            }
        }
        

        //XOÁ TÀI KHOẢN
        if (isset($_POST['delete_account'])) {
            $id = $_SESSION['id'];
        
            // Xóa payments trước (nếu có liên kết)
            $stmt0 = $conn->prepare("DELETE FROM payments WHERE customer_id = ?");
            $stmt0->bind_param("i", $id);
            $stmt0->execute();
        
            // Xóa customers_info_detail
            $stmt1 = $conn->prepare("DELETE FROM customers_info_detail WHERE id = ?");
            $stmt1->bind_param("i", $id);
            $stmt1->execute();
        
            // Xóa customer_account
            $stmt2 = $conn->prepare("DELETE FROM customer_account WHERE id = ?");
            $stmt2->bind_param("i", $id);
            $stmt2->execute();
        
            // Xóa session và chuyển hướng
            session_destroy();
            echo "<script>alert('Your account has been deleted.'); window.location.href='../../index.php';</script>";
            exit;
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


            <div class="details">
                <h2>ACCOUNT SETTING</h2>
                <form method="POST" action="setting.php" id="editProfileForm">
                    <div class="content_and_edit">
                        <div class="content">
                        <div class="country">
                            <p>COUNTRY:</p>
                            <select name="country" <?= (!isset($isEditing) || !$isEditing) ? 'disabled' : '' ?>>
                                <option value="" <?= (empty($_SESSION['country'])) ? 'selected' : '' ?>>--Select--</option>
                                <option value="Vietnam" <?= ($_SESSION['country'] == 'Vietnam') ? 'selected' : '' ?>>Vietnam</option>
                                <option value="USA" <?= ($_SESSION['country'] == 'USA') ? 'selected' : '' ?>>USA</option>
                                <option value="Japan" <?= ($_SESSION['country'] == 'Japan') ? 'selected' : '' ?>>Japan</option>
                                <option value="Korea" <?= ($_SESSION['country'] == 'Korea') ? 'selected' : '' ?>>South Korea</option>
                                <option value="China" <?= ($_SESSION['country'] == 'China') ? 'selected' : '' ?>>China</option>
                                <option value="Thailand" <?= ($_SESSION['country'] == 'Thailand') ? 'selected' : '' ?>>Thailand</option>
                                <option value="Singapore" <?= ($_SESSION['country'] == 'Singapore') ? 'selected' : '' ?>>Singapore</option>
                                <option value="UK" <?= ($_SESSION['country'] == 'UK') ? 'selected' : '' ?>>United Kingdom</option>
                                <option value="France" <?= ($_SESSION['country'] == 'France') ? 'selected' : '' ?>>France</option>
                                <option value="Australia" <?= ($_SESSION['country'] == 'Australia') ? 'selected' : '' ?>>Australia</option>
                            </select>

                        </div>
                            <div class="email">
                                <p>EMAIL:</p>
                                <input type="text" name="email" value="<?= $_SESSION['email']?>" readonly>
                            </div>
                            <div class="password">
                                <p>PASSWORD:</p>
                                <input type="password" name="password" value="••••••••" readonly>
                            </div>
                            <div class="pincode">
                                <p>PIN CODE:</p>
                                <input type="text" name="pin_code" value="<?= $_SESSION['pin_code']?>" readonly>
                            </div>
                            <div class="device">
                                <p>ACCESS DEVICE:</p>
                                <input type="text" name="access_device" value="Macbook Pro M1" readonly>
                            </div>

                            <button type="submit" name="save_changes" class="save-button" style="display:none;">Save Changes</button>

                            <form method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa tài khoản không?');">
                                <button type="submit" name="delete_account" class="deletd_account">DELETE ACCOUNT</button>
                            </form>

                        </div>

                        <div class="edit_container">
                            <i class="fa-regular fa-pen-to-square custom-edit"></i>
                        </div>
                    </div>
                </form>

            </div>
        </div>

        <!-- BẬT/TẮT CHỈNH SỬA -->
        <script>
            document.querySelector('.custom-edit').addEventListener('click', function () {
            // Bỏ thuộc tính disabled cho các input
            document.querySelectorAll('.content input').forEach(input => {
                input.removeAttribute('readonly');
                input.style.border = "1px solid #ccc";
                input.style.backgroundColor = "#fff";
            });
            
            // Bỏ thuộc tính disabled cho select
            document.querySelector('.content select').removeAttribute('disabled');
            document.querySelector('.content select').style.border = "1px solid #ccc";
            document.querySelector('.content select').style.backgroundColor = "#fff";

            // Hiện nút "Lưu"
            document.querySelector('.save-button').style.display = 'block';

            // Ẩn icon edit
            this.style.display = 'none';
        });

        document.addEventListener("DOMContentLoaded", function () {
            const form = document.getElementById("editProfileForm");

            form.addEventListener("submit", function (e) {
                let hasError = false;

                // Xóa các thông báo lỗi cũ
                document.querySelectorAll(".error-message").forEach(el => el.remove());

                // Kiểm tra Email
                const emailInput = form.querySelector("input[name='email']");
                if (emailInput) {
                    const emailValue = emailInput.value.trim();
                    if (!emailValue) {
                        showError(emailInput, "Email cannot be empty.");
                        hasError = true;
                    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
                        showError(emailInput, "Invalid email format.");
                        hasError = true;
                    }
                }

                // Kiểm tra Password
                const passwordInput = form.querySelector("input[name='password']");
                if (passwordInput) {
                    const passwordValue = passwordInput.value.trim();
                    if (!passwordValue) {
                        showError(passwordInput, "Password cannot be empty.");
                        hasError = true;
                    } else if (passwordValue.length <= 5) {
                        showError(passwordInput, "More than 5 characters.");
                        hasError = true;
                    }
                }

                // Kiểm tra PIN Code
                const pinCodeInput = form.querySelector("input[name='pin_code']");
                if (pinCodeInput) {
                    const pinCodeValue = pinCodeInput.value.trim();
                    if (!/^\d{6}$/.test(pinCodeValue)) {
                        showError(pinCodeInput, "Only 6 digits.");
                        hasError = true;
                    }
                }

                // Ngăn submit nếu có lỗi
                if (hasError) {
                    e.preventDefault();
                }
            });

            // Không cho sửa ACCESS DEVICE
            const accessDeviceInput = form.querySelector("input[name='access_device']");
            if (accessDeviceInput) {
                accessDeviceInput.setAttribute("readonly", "true");
            }

            // Hàm hiển thị lỗi
            function showError(input, message) {
                const error = document.createElement("p");
                error.className = "error-message";
                error.style.color = "red";
                error.style.margin = "5px 0";
                error.textContent = message;
                input.insertAdjacentElement("afterend", error);
            }
        });
        </script>


    </body>

    </html>


