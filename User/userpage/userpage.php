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
        // else {
        //     echo "No records found.";
        // }


    // Phan Crop anh, luu anh
        if (isset($_POST['cropped_image']) && !empty($_POST['cropped_image'])) {
            $data = $_POST['cropped_image'];
        
            // Tách phần header ra khỏi base64
            list($type, $data) = explode(';', $data);
            list(, $data) = explode(',', $data);
        
            // Decode base64
            $data = base64_decode($data);
        
            // Tạo tên file ảnh
            $fileName = "profile_" . time() . ".png";
            $uploadPath = "../IMG_VID/upload/" . $fileName;
        
            // Ghi file ảnh
            file_put_contents($uploadPath, $data);
        
            // Cập nhật database
            $conn->query("UPDATE customers_info_detail SET image_url = '$uploadPath' WHERE id = '$id'");
        
            // Cập nhật session
            $_SESSION['image_url'] = $uploadPath;
        
            // Tải lại trang để ảnh mới hiển thị
            echo "<script>location.href='';</script>";
            exit;
        }

    //Phan Edit
        if (isset($_POST['done'])) {
            $id = $_SESSION['id'];

            // Sử dụng dữ liệu từ SESSION làm mặc định
            $first_name = $_SESSION['first_name'];
            $last_name = $_SESSION['last_name'];
            $date_of_birth = DateTime::createFromFormat('d/m/Y', $_SESSION['date_of_birth']) ?: null;
            $sex = $_SESSION['sex'];
            $email = $_SESSION['email'];
            $phone = $_SESSION['phone'];
            $address = $_SESSION['address'];

            // Ghi đè nếu có dữ liệu mới từ POST
            if (!empty($_POST['first_name'])) $first_name = trim($_POST['first_name']);
            if (!empty($_POST['last_name'])) $last_name = trim($_POST['last_name']);

            if (!empty($_POST['date_of_birth'])) {
                $input_date = DateTime::createFromFormat('Y/m/d', $_POST['date_of_birth']);
                if ($input_date) $date_of_birth = $input_date;
            }

            if (!empty($_POST['sex'])) $sex = $_POST['sex'];
            if (!empty($_POST['email'])) $email = trim($_POST['email']);
            if (!empty($_POST['phone'])) $phone = $_POST['phone'];
            if (!empty($_POST['address'])) $address = $_POST['address'];
            
            // Tách địa chỉ thành ward, district, city nếu có
            $ward = $district = $city = "";

            if (!empty($address)) {
                // Tìm "Phường " hoặc "Xã " hoặc giá trị trước "ward" đến dấu ","
                if (preg_match('/(?:Phường|Xã)\s+([^,]+)/iu', $address, $matches) || preg_match('/([^,]+)\s+ward/iu', $address, $matches)) {
                    $ward = $matches[1];
                }

                // Tìm "Quận " hoặc "Huyện " hoặc giá trị trước "district" đến dấu ","
                if (preg_match('/(?:Quận|Huyện)\s+([^,]+)/iu', $address, $matches) || preg_match('/([^,]+)\s+district/iu', $address, $matches)) {
                    $district = $matches[1];
                }

                // Tìm "Thành phố " hoặc "Tỉnh " hoặc giá trị trước "city" đến dấu ","
                if (preg_match('/(?:Thành phố|Tỉnh)\s+([^,]+)/iu', $address, $matches) || preg_match('/([^,]+)\s+city/iu', $address, $matches)) {
                    $city = $matches[1];
                }
            }


            // Kiểm tra xem những trường tối thiểu có hợp lệ không (tuỳ chọn)
            if (empty($first_name) || empty($last_name) || empty($email) || !$date_of_birth) {
                echo "<script>alert('Please fill in all required fields: First Name, Last Name, Date of Birth, Email');</script>";
            } else {
                // Cập nhật vào database
                $stmt = $conn->prepare("UPDATE customers_info_detail SET first_name=?, last_name=?, date_of_birth=?, sex=?, phone=?, address=?, ward=?, district=?, city=? WHERE id=?");
                $formatted_date = $date_of_birth->format('Y-m-d');
                $stmt->bind_param("sssssssssi", $first_name, $last_name, $formatted_date, $sex, $phone, $address, $ward, $district, $city, $id);

                $stmt->execute();

                $stmt2 = $conn->prepare("UPDATE customer_account SET email=? WHERE id=?");
                $stmt2->bind_param("si", $email, $id);
                $stmt2->execute();

                // Cập nhật SESSION
                $_SESSION['first_name'] = $first_name;
                $_SESSION['last_name'] = $last_name;
                $_SESSION['date_of_birth'] = $date_of_birth->format('d/m/Y');
                $_SESSION['sex'] = $sex;
                $_SESSION['email'] = $email;
                $_SESSION['phone'] = $phone;
                $_SESSION['address'] = $address;

                echo "<script>location.href='';</script>";
                exit;
            }
        }

    // Xử lý cập nhật từng trường riêng lẻ
        if (isset($_POST['save_first_name'])) {
            $first_name = trim($_POST['first_name']);
            $stmt = $conn->prepare("UPDATE customers_info_detail SET first_name=? WHERE id=?");
            $stmt->bind_param("si", $first_name, $id);
            $stmt->execute();
            $_SESSION['first_name'] = $first_name;
            // echo "<script>alert('First name updated successfully!'); location.href='';</script>";
        }

        if (isset($_POST['save_last_name'])) {
            $last_name = trim($_POST['last_name']);
            $stmt = $conn->prepare("UPDATE customers_info_detail SET last_name=? WHERE id=?");
            $stmt->bind_param("si", $last_name, $id);
            $stmt->execute();
            $_SESSION['last_name'] = $last_name;
            // echo "<script>alert('Last name updated successfully!'); location.href='';</script>";
        }

        if (isset($_POST['save_date_of_birth'])) {
            $input_date = DateTime::createFromFormat('Y/m/d', $_POST['date_of_birth']);
            if ($input_date) {
                $formatted_date = $input_date->format('Y-m-d'); // Định dạng lưu vào database
                $stmt = $conn->prepare("UPDATE customers_info_detail SET date_of_birth=? WHERE id=?");
                $stmt->bind_param("si", $formatted_date, $id);
                $stmt->execute();
                $_SESSION['date_of_birth'] = $input_date->format('Y/m/d'); // Lưu vào session với định dạng yyyy/mm/dd
            } else {
                echo "<script>alert('Invalid date format. Please use yyyy/mm/dd.');</script>";
            }
        }

        if (isset($_POST['save_sex'])) {
            $sex = $_POST['sex'];
            $stmt = $conn->prepare("UPDATE customers_info_detail SET sex=? WHERE id=?");
            $stmt->bind_param("si", $sex, $id);
            $stmt->execute();
            $_SESSION['sex'] = $sex;
            // echo "<script>alert('Sex updated successfully!'); location.href='';</script>";
        }

        if (isset($_POST['save_email'])) {
            $email = trim($_POST['email']);
            $stmt = $conn->prepare("UPDATE customers_info_detail SET email=? WHERE id=?");
            $stmt->bind_param("si", $email, $id);
            $stmt->execute();
            $stmt2 = $conn->prepare("UPDATE customer_account SET email=? WHERE id=?");
            $stmt2->bind_param("si", $email, $id);
            $stmt2->execute();
            $_SESSION['email'] = $email;
            // echo "<script>alert('Email updated successfully!'); location.href='';</script>";
        }

        if (isset($_POST['save_phone'])) {
            $phone = trim($_POST['phone']);
            $stmt = $conn->prepare("UPDATE customers_info_detail SET phone=? WHERE id=?");
            $stmt->bind_param("si", $phone, $id);
            $stmt->execute();
            $_SESSION['phone'] = $phone;
            // echo "<script>alert('Phone number updated successfully!'); location.href='';</script>";
        }

        if (isset($_POST['save_address'])) {
            $address = trim($_POST['address']);
            $ward = $district = $city = "";

            if (!empty($address)) {
                // Tách ward, district, city từ address
                if (preg_match('/Phường\s+([^,]+)/u', $address, $matches)) {
                    $ward = $matches[1];
                }
                if (preg_match('/Quận\s+([^,]+)/u', $address, $matches)) {
                    $district = $matches[1];
                }
                if (preg_match('/Thành phố\s+([^,]+)/u', $address, $matches)) {
                    $city = $matches[1];
                }
            }

            $stmt = $conn->prepare("UPDATE customers_info_detail SET address=?, ward=?, district=?, city=? WHERE id=?");
            $stmt->bind_param("ssssi", $address, $ward, $district, $city, $id);
            $stmt->execute();

            $_SESSION['address'] = $address;
            $_SESSION['ward'] = $ward;
            $_SESSION['district'] = $district;
            $_SESSION['city'] = $city;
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


            
            <div class="profile">
                <div class="avatar">
                    
                    <img style="border-radius: 50%; border: 0.347222vw solid #7b7b7b;" src="<?= $_SESSION['image_url'] ?>" alt="user_picture">
                    <p class="name"><?= $_SESSION['username'] ?></p>
                    <input type="checkbox" id="toggle" hidden>
                    <form method="POST" enctype="multipart/form-data" id="cropForm">
                        <div class="file-upload">
                            <label for="file-input" class="change">Change profile picture</label>
                            <input type="file" name="profile_pic" id="file-input" accept="image/*" />
                        </div>

                        <!-- Hiển thị hình ảnh preview để crop -->
                        <div id="image-container">
                            <img id="preview" style="width: 100%; height:25vw; max-width: 600px; display: none;" />
                        </div>
                        <!-- Nút để crop xong và upload -->
                        <button type="button" id="cropButton" style="display: none;">Crop & Upload</button>

                        <!-- Trường ẩn chứa ảnh sau khi crop -->
                        <input type="hidden" name="cropped_image" id="cropped_image">
                    </form>

                    <!-- Crop & Upload anh-->
                    <script> 
                        let cropper;
                        const fileInput = document.getElementById("file-input");
                        const preview = document.getElementById("preview");
                        const cropButton = document.getElementById("cropButton");
                        const imageContainer = document.getElementById("image-container");
                        const croppedImageInput = document.getElementById("cropped_image");

                        fileInput.addEventListener("change", function (e) {
                            const file = e.target.files[0];
                            if (file) {
                                const url = URL.createObjectURL(file);
                                preview.src = url;
                                preview.style.display = "block";

                                // Xóa cropper cũ nếu có
                                if (cropper) {
                                    cropper.destroy();
                                }

                                // Tạo cropper mới
                                cropper = new Cropper(preview, {
                                    aspectRatio: 1, // hình vuông
                                    viewMode: 1,
                                });

                                cropButton.style.display = "inline-block";
                            }
                        });

                        cropButton.addEventListener("click", function () {
                            const canvas = cropper.getCroppedCanvas({
                                width: 300,
                                height: 300,
                            });

                            // Convert ảnh sang base64
                            const croppedDataURL = canvas.toDataURL("image/png");
                            croppedImageInput.value = croppedDataURL;

                            // Submit form
                            document.getElementById("cropForm").submit();
                        });
                    </script>



                </div>
                <?php $date = $_SESSION['date_of_birth']; ?>
                <div class="infor_user">
                    <div class="content_infor">
                        <!-- FIRST NAME -->
                        <div class="info-block">
                            <p class="label">FIRST NAME:</p>
                            <div class="info-display">
                                <span><?= $_SESSION['first_name'] ?></span>
                                <button class="edit-button" type="button"><i class="fas fa-edit"></i></button>
                            </div>
                            <form method="POST" class="set-container edit-form" style="display: none;">
                                <input type="text" class="first_name" name="first_name" value="<?= $_SESSION['first_name'] ?>">
                                <button type="submit" name="save_first_name" class="save-button">Save</button>
                            </form>
                        </div>

                        <!-- LAST NAME -->
                        <div class="info-block">
                            <p class="label">LAST NAME:</p>
                            <div class="info-display">
                                <span><?= $_SESSION['last_name'] ?></span>
                                <button class="edit-button" type="button"><i class="fas fa-edit"></i></button>
                            </div>
                            <form method="POST" class="set-container edit-form" style="display: none;">
                                <input type="text" class="last_name" name="last_name" value="<?= $_SESSION['last_name'] ?>">
                                <button type="submit" name="save_last_name" class="save-button">Save</button>
                            </form>
                        </div>

                        <!-- DATE OF BIRTH -->
                        <div class="info-block">
                            <p class="label">DATE OF BIRTH:</p>
                            <div class="info-display">
                                <span><?= $_SESSION['date_of_birth'] ?></span>
                                <button class="edit-button" type="button"><i class="fas fa-edit"></i></button>
                            </div>
                            <form method="POST" class="set-container edit-form" style="display: none;">
                                <input type="text" class="birth" name="date_of_birth" value="<?= $_SESSION['date_of_birth'] ?>" placeholder="yyyy/mm/dd">
                                <button type="submit" name="save_date_of_birth" class="save-button">Save</button>
                            </form>
                        </div>

                        <!-- SEX -->
                        <div class="info-block">
                            <p class="label">SEX:</p>
                            <div class="info-display">
                                <span><?= $_SESSION['sex'] ?></span>
                                <button class="edit-button" type="button"><i class="fas fa-edit"></i></button>
                            </div>
                            <form method="POST" class="set-container edit-form" style="display: none;">
                                <select name="sex" class="sex">
                                    <option value="Male" <?= $_SESSION['sex'] == 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= $_SESSION['sex'] == 'Female' ? 'selected' : '' ?>>Female</option>
                                    <option value="Other" <?= $_SESSION['sex'] == 'Other' ? 'selected' : '' ?>>Other</option>
                                </select>
                                <button type="submit" name="save_sex" class="save-button">Save</button>
                            </form>
                        </div>

                        <!-- EMAIL -->
                        <div class="info-block">
                            <p class="label">EMAIL:</p>
                            <div class="info-display">
                                <span><?= $_SESSION['email'] ?></span>
                                <button class="edit-button" type="button"><i class="fas fa-edit"></i></button>
                            </div>
                            <form method="POST" class="set-container edit-form" style="display: none;">
                                <input type="text" class="mail" name="email" value="<?= $_SESSION['email'] ?>">
                                <button type="submit" name="save_email" class="save-button">Save</button>
                            </form>
                        </div>

                        <!-- PHONE NUMBER -->
                        <div class="info-block">
                            <p class="label">PHONE NUMBER:</p>
                            <div class="info-display">
                                <span><?= $_SESSION['phone'] ?></span>
                                <button class="edit-button" type="button"><i class="fas fa-edit"></i></button>
                            </div>
                            <form method="POST" class="set-container edit-form" style="display: none;">
                                <input type="text" class="phone" name="phone" value="<?= $_SESSION['phone'] ?>">
                                <button type="submit" name="save_phone" class="save-button">Save</button>
                            </form>
                        </div>

                        <!-- ADDRESS -->
                        <div class="info-block">
                            <p class="label">ADDRESS:</p>
                            <div class="info-display">
                                <span><?= $_SESSION['address'] ?></span>
                                <button class="edit-button" type="button"><i class="fas fa-edit"></i></button>
                            </div>
                            <form method="POST" class="set-container edit-form" style="display: none;">
                                <input type="text" id="address" name="address" placeholder="ENTER ADDRESS..." autocomplete="off">
                                <ul id="suggestions" style="border:1px solid #ccc; max-height:200px; overflow:auto;"></ul>
                                <input type="hidden" name="ward" id="ward">
                                <input type="hidden" name="district" id="district">
                                <input type="hidden" name="city" id="city">

                                <button type="submit" name="save_address" class="save-button">Save</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
            
            

            

        </div>

        <!-- Gợi ý địa chỉ -->
        <script>
        document.querySelectorAll('.edit-button').forEach(button => {
            button.addEventListener('click', () => {
                const block = button.closest('.info-block');
                block.querySelector('.info-display').style.display = 'none';
                block.querySelector('.edit-form').style.display = 'flex';
            });
        });

        document.addEventListener("DOMContentLoaded", function () {
            const input = document.getElementById("address");
            const suggestions = document.getElementById("suggestions");

            input.addEventListener("input", function () {
                const query = this.value;
                if (query.length < 3) {
                    suggestions.innerHTML = "";
                    return;
                }

                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&addressdetails=1`)
                    .then(res => res.json())
                    .then(data => {
                        suggestions.innerHTML = "";
                        data.forEach(item => {
                            const li = document.createElement("li");
                            li.textContent = item.display_name;
                            li.style.cursor = "pointer";
                            li.onclick = () => {
                                input.value = item.display_name;
                                suggestions.innerHTML = "";

                                const addr = item.address;
                            };

                            suggestions.appendChild(li);
                        });
                    });
            });
        });

        //Kiểm tra First & Last name
        document.addEventListener("DOMContentLoaded", function () {
            const forms = document.querySelectorAll(".edit-form");

            forms.forEach(form => {
                form.addEventListener("submit", function (e) {
                    const firstNameInput = form.querySelector(".first_name");
                    const lastNameInput = form.querySelector(".last_name");

                    // Regex cho phép chữ cái, khoảng trắng và dấu tiếng Việt
                    const specialCharRegex = /[^a-zA-ZÀÁÂÃÈÉÊÌÍÒÓÔÕÙÚĂĐĨŨƠàáâãèéêìíòóôõùúăđĩũơƯĂẠẢẤẦẨẪẬẮẰẲẴẶẸẺẼỀỀỂưăạảấầẩẫậắằẳẵặẹẻẽềềểếỄỆỈỊỌỎỐỒỔỖỘỚỜỞỠỢỤỦỨỪễệỉịọỏốồổỗộớờởỡợụủứừỬỮỰỲỴÝỶỸỳỵỷỹ\s]/;

                    if (firstNameInput && specialCharRegex.test(firstNameInput.value)) {
                        alert("First Name cannot contain special characters like @, -, etc.");
                        e.preventDefault();
                    }

                    if (lastNameInput && specialCharRegex.test(lastNameInput.value)) {
                        alert("Last Name cannot contain special characters like @, -, etc.");
                        e.preventDefault();
                    }

                    const dateInput = form.querySelector(".birth");

                    if (dateInput) {
                        const dateRegex = /^\d{4}\/\d{2}\/\d{2}$/; // Định dạng yyyy/mm/dd
                        if (!dateRegex.test(dateInput.value)) {
                            alert("Date of Birth must be in the format yyyy/mm/dd.");
                            e.preventDefault(); // Ngăn form submit
                            return;
                        }

                        const [year, month, day] = dateInput.value.split("/").map(Number);
                        const isValidDate = (y, m, d) => {
                            const date = new Date(y, m - 1, d);
                            return date.getFullYear() === y && date.getMonth() === m - 1 && date.getDate() === d;
                        };

                        if (!isValidDate(year, month, day)) {
                            alert("Invalid Date of Birth. Please enter a valid date.");
                            e.preventDefault(); // Ngăn form submit
                        }
                    }

                    const phoneInput = form.querySelector(".phone");

                    if (phoneInput) {
                        const phoneRegex = /^(03|05|07|08|09)\d{8}$/; // Định dạng: bắt đầu bằng 03, 05, 07, 08, 09 và có 10 chữ số
                        if (!phoneRegex.test(phoneInput.value)) {
                            alert("Invalid phone number.");
                            e.preventDefault(); // Ngăn form submit
                            return;
                        }
                    }
                });
            });
        });

        document.addEventListener("DOMContentLoaded", function () {
            // Ngăn sửa email
            const emailEditButton = document.querySelector('.info-block:nth-child(5) .edit-button'); // Chọn nút "Edit" của phần email
            emailEditButton.addEventListener('click', function (e) {
                alert("Email can only be edited in the ACCOUNT SETTING page.");
                e.preventDefault(); // Ngăn không cho thực hiện hành động mặc định
                const block = emailEditButton.closest('.info-block');
                block.querySelector('.info-display').style.display = 'block'; // Đảm bảo hiển thị trạng thái bình thường
                block.querySelector('.edit-form').style.display = 'none'; // Ẩn form chỉnh sửa
            });
        });

        document.addEventListener("DOMContentLoaded", function () {
            const dateInputs = document.querySelectorAll(".birth");

            dateInputs.forEach(dateInput => {
                dateInput.addEventListener("input", function () {
                    let value = this.value.replace(/[^0-9]/g, ""); // Loại bỏ ký tự không phải số
                    if (value.length > 4 && value[4] !== "/") value = value.slice(0, 4) + "/" + value.slice(4);
                    if (value.length > 7 && value[7] !== "/") value = value.slice(0, 7) + "/" + value.slice(7);
                    this.value = value;
                });
            });
        });
        </script>


    </html>


