<?php
include '../includes/connect.php';
include '../includes/admin-check.php';
global $conn;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store Overview</title>

    <!-- favicon -->
    <link rel="apple-touch-icon" sizes="57x57" href="../../assets/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../assets/favicon/apple-icon-60x60.png">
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
    <meta name="msapplication-TileImage" content="../../favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <!--reset css-->
    <link rel="stylesheet" href="../assets/styles/reset.css">
    <!-- font jetbrains -->
    <link rel="stylesheet" href="../../assets/fonts/stylesheet.css">
    <!--styles -->
    <link rel="stylesheet" href="../assets/styles/common.css">
    <link rel="stylesheet" href="../assets/styles/customer.css">
    <script>
        (function () {
            const theme = localStorage.getItem('theme');
            if (theme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
    </script>

</head>

<body>
<div class="container">
    <nav class="sidebar">
        <div class="sidebar__logo">
            <a href="#">
                <img src="../../assets/logo/circle_white.png" alt="logo">
                <p>HSH Store</p>
            </a>
        </div>
        <div class="sidebar__option">
            <div class="itemTab">
                <a href="overview.php" class="button-option">
                    <img src="../assets/images/icon/overview_icon.png" alt="overview_icon">
                    <span>Overview</span>
                </a>
            </div>
            <div class="itemTab">
                <a href="customer.php" class="button-option">
                    <img src="../assets/images/icon/customer_icon.png" alt="customer_icon">
                    <span>Customer</span>
                </a>
            </div>
            <div class="itemTab">
                <a href="product.php" class="button-option">
                    <img src="../assets/images/icon/product_icon.png" alt="product_icon">
                    <span>Product</span>
                </a>
            </div>
            <div class="itemTab">
                <a href="order.php" class="button-option">
                    <img src="../assets/images/icon/order_icon.png" alt="order_icon">
                    <span>Order</span>
                </a>
            </div>
            <div class="itemTab">
                <a href="statistic.php" class="button-option">
                    <img src="../assets/images/icon/statistic_icon.png" alt="statistic_icon">
                    <span>Statistic</span>
                </a>
            </div>
        </div>
        <div class="sidebar__account">
            <?php
            $userId = (int)$_SESSION['admin_id'];
            $stmt = $conn->query("SELECT username FROM admin_accounts WHERE id = $userId");
            $row = $stmt->fetch_assoc();
            $stmt->close();


            echo '<p class="account-name">' . $row['username'] . '</p>';
            echo '
                <form class="account-action" action="" method="post">
                    <button name="log-out">log out</button>
                </form>';

            if (isset($_POST['log-out'])) {
                session_destroy();
                echo '<script>window.location.href = "../index.php";</script>';
                exit();
            }
            ?>
        </div>
    </nav>
    <div class="content">
        <div class="toolbar">
            <h1>Customer Management</h1>
            <button id="modal-add-customer">Add Customer</button>
        </div>
        <div class="list-customer">
            <?php
            //            function generatePasswordHash($x)
            //            {
            //                return password_hash($x, PASSWORD_DEFAULT);
            //            }
            //
            //            $hash = generatePasswordHash('123456');
            //            echo $hash;
            //            if (password_verify('123456', $hash)) {
            //                echo 'Đúng mật khẩu';
            //            } else {
            //                echo 'Sai mật khẩu';
            //            }
            $result = $conn->query('SELECT cd.id AS cd_id, 
                                            c.id AS c_id, 
                                            cd.first_name,
                                            cd.last_name,
                                            cd.phone, 
                                            cd.status AS cd_status, 
                                            cd.date_of_birth, 
                                            cd.sex, 
                                            cd.image_url, 
                                            cd.address, 
                                            c.email, 
                                            c.password, 
                                            cd.status 
                                    FROM customer_info_details cd JOIN customer_accounts c ON cd.customer_account_id = c.id');
            echo '<table class="table-customer">
                                    <tr>
                                        <th>ID</th>
                                        <th>name</th>
                                        <th>Phone</th>
                                        <th>email</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>';
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '
                        <tr>
                            <td>' . $row['c_id'] . '</td>
                            <td>' . $row['last_name'] . ' ' . $row['first_name'] . '</td>
                            <td>' . $row['phone'] . '</td>
                            <td>' . $row['email'] . '</td>
                            <td>' . $row['status'] . '</td>
                            <td> 
                                <button type="submit" name="edit-customer" class="modal-edit-customer"
                                    data-id="' . $row['c_id'] . '"
                                    data-firstName="' . $row['first_name'] . '"
                                    data-lastName="' . $row['last_name'] . '"
                                    data-phone="' . $row['phone'] . '"
                                    data-status="' . $row['status'] . '"
                                    data-email="' . $row['email'] . '"
                                    data-birth="' . $row['date_of_birth'] . '"
                                    data-address="' . $row['address'] . '"
                                    data-sex="' . $row['sex'] . '">
                                    Edit
                                </button>
                            </td>
                        </tr>';
                }
            } else {
                echo '<tr><td colspan="5">No customers found</td></tr>';
            }
            echo '</table>';
            ?>
        </div>

        <!-- modal -->
        <!-- add customer modal -->
        <div class="modal-add">
            <div class="modal__add-customer">
                <h2 class="title-modal">Add Customer</h2>
                <span class="close-btn-add">x</span>
                <form action="" method="POST" class="add-customer-form" enctype="multipart/form-data">
                    <label for="username">username*</label>
                    <input type="text" name="username" id="username" pattern="^[a-zA-Z0-9._]{5,20}$"
                           title="Username must be 5–20 characters long and contain only letters, numbers, dots, or underscores."
                           required>

                    <label for="password">password*</label>
                    <input type="password" name="password" id="password" required>

                    <label for="avt">Avatar</label>
                    <input type="file" name="avt" id="avt" accept="image/*">
                    <div id="preview"></div>

                    <script>
                        // Lắng nghe khi người dùng chọn file
                        document.getElementById('avt').addEventListener('change', function (e) {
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

                    <label for="email">email</label>
                    <input type="email" name="email" id="email">

                    <label for="first-name">first Name*</label>
                    <input type="text" name="first-name" id="first-name" required>

                    <label for="last-name">last Name</label>
                    <input type="text" name="last-name" id="last-name">

                    <label for="phone">phone*</label>
                    <input type="text" name="phone" id="phone" pattern="^0[0-9]{9}$"
                           title="Enter a valid 10-digit phone number starting with 0" required>

                    <label for="date-birth">birth</label>
                    <input type="date" name="date" id="date-birth">

                    <label for="address">address</label>
                    <input type="text" name="address" id="address">

                    <label for="sex">sex</label>
                    <select name="sex" id="sex">
                        <option selected value="other">Other</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>

                    <label for="status">status</label>
                    <select name="status" id="status">
                        <option selected value="active">active</option>
                        <option value="block">block</option>
                    </select>

                    <button type="submit" name="add-customer">ADD</button>
                </form>

            </div>
        </div>
        <!-- edit customer modal -->
        <div class="modal-edit">
            <div class="modal__edit-customer">
                <h2>Edit Customer</h2>
                <span class="close-btn-edit">x</span>
                <form action="" method="POST" class="edit-customer-form" enctype="multipart/form-data">
                    <label for="edit-id"></label>
                    <input type="text" name="customer_id" id="edit-id" hidden>

                    <label for="edit-password">Password:</label>
                    <input type="password" name="password" id="edit-password">

                    <label for="avt">Avatar</label>
                    <input type="file" name="avt" id="avt" accept="image/*">
                    <div id="preview"></div>

                    <script>
                        // Lắng nghe khi người dùng chọn file
                        document.getElementById('avt').addEventListener('change', function (e) {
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

                    <label for="edit-firstName">First Name:</label>
                    <input type="text" name="first_name" id="edit-firstName">

                    <label for="edit-lastName">Last Name:</label>
                    <input type="text" name="last_name" id="edit-lastName">

                    <label for="edit-phone">Phone:</label>
                    <input type="tel" name="phone" id="edit-phone" pattern="^0[0-9]{9}$"
                           title="Enter a valid 10-digit phone number starting with 0">

                    <label for="edit-email">Email:</label>
                    <input type="email" name="email" id="edit-email">

                    <label for="edit-date-birth">Birth Date:</label>
                    <input type="date" name="date" id="edit-date-birth">

                    <label for="edit-address">address</label>
                    <input type="text" name="address" id="edit-address">

                    <label for="edit-sex">Sex:</label>
                    <select name="sex" id="edit-sex">
                        <option value="male">male</option>
                        <option value="female">female</option>
                        <option value="other">other</option>
                    </select>

                    <label for="edit-status">Status:</label>
                    <select name="status" id="edit-status">
                        <option value="active">active</option>
                        <option value="block">block</option>
                    </select>

                    <button type="submit" name="edit-customer">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// add feature
if (isset($_POST['add-customer']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    // kiểm tra username, email, phone có tồn tại trong db không
    $stmt = $conn->prepare('SELECT username, email, phone FROM customer_accounts JOIN customer_info_details ON customer_accounts.id = customer_info_details.customer_account_id WHERE username = ? OR email = ? OR phone = ?');
    $stmt->bind_param('sss', $_POST['username'], $_POST['email'], $_POST['phone']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo '<script> alert("username, email, phone has exist, if you have not use (email, phone) before may be username has use ") </script>';
    } else {
        // tạo account
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO customer_accounts (username, password, email) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $_POST['username'], $password, $_POST['email']);
        if ($stmt->execute()) {
            $recentID = $conn->insert_id;
        }
        // tạo detail và bổ xung thông tin (nếu có)
        $firstName = $_POST['first-name'] ?? NULL;
        $lastName = $_POST['last-name'] ?? NULL;
        $phone = $_POST['phone'] ?? NULL;
        $dateOfBirth = $_POST['date'] ?? NULL;
        $address = $_POST['address'] ?? NULL;
        $sex = $_POST['sex'] ?? "other";
        $status = $_POST['status'] ?? "active";
        $image = NULL;
        if (isset($_FILES['avt'])) {
            $orgName = basename($_FILES['avt']['name']);
            $image = uniqid() . $orgName;
        }

        $stmt = $conn->prepare('INSERT INTO customer_info_details 
                                        (customer_account_id, first_name, last_name, phone, date_of_birth, address, status, sex, image_url) 
                                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('issssssss',
            $recentID,
            $firstName,
            $lastName,
            $phone,
            $dateOfBirth,
            $address,
            $status,
            $sex,
            $image);
        if ($stmt->execute()) {
            if (isset($_FILES['avt'])) {
                move_uploaded_file($_FILES['avt']['tmp_name'], '../../assets/customer_images/' . $image);
            }
        } else echo '<script> alert("data error ' . $stmt->error . '") </script>';
    }
    echo '<script>window.location.href = window.location.href;</script>';
}

// edit feature
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit-customer'])) {
    $customers_account_ID = (int)$_POST['customer_id'];
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $phone = $_POST['phone'];
    $dateOfBirth = $_POST['date'];
    $address = $_POST['address'];
    $sex = $_POST['sex'];
    $status = $_POST['status'];
    $image = NULL;
    if (isset($_FILES['avt'])) {
        $orgName = basename($_FILES['avt']['name']);
        $image = uniqid() . $orgName;
    }


    // cập nhật bảng customer_info_detail
    $stmt = $conn->prepare('UPDATE customer_info_details SET first_name = ?, last_name = ?, phone = ?, status = ?, date_of_birth = ?, address = ?, sex = ?, image_url = ? WHERE customer_account_id = ?');
    $stmt->bind_param('ssssssssi', $firstName, $lastName, $phone, $status, $dateOfBirth, $address, $sex, $image, $customers_account_ID);
    if ($stmt->execute()) {
        if (isset($_FILES['avt'])) {
            move_uploaded_file($_FILES['avt']['tmp_name'], '../../assets/customer_images/' . $image);
        }
    }

    // Cập nhật bảng customers_account
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt2 = $conn->prepare('UPDATE customer_accounts SET email = ?, password = ? WHERE id = ?');
    $stmt2->bind_param('ssi', $email, $password, $customers_account_ID);
    $stmt2->execute();

    echo '<script>window.location.href = window.location.href;</script>';
}
?>
<!-- script -->
<script src="../assets/script/customer.js"></script>
<script src="../assets/script/darkmode.js"></script>
</body>

</html>