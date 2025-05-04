<?php
include '../includes/connect.php';
global $conn;
include '../includes/admin-check.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store Overview</title>

    <!-- favicon -->
    <link rel="apple-touch-icon" sizes="57x57" href="../../favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../favicon/apple-icon-60x60.png">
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
    <!--reset css-->
    <link rel="stylesheet" href="../assets/styles/reset.css">
    <!-- font jetbrains -->
    <link rel="stylesheet" href="../../assets/fonts/stylesheet.css">
    <!--styles -->
    <link rel="stylesheet" href="../assets/styles/common.css">
    <link rel="stylesheet" href="../assets/styles/customer.css">
</head>

<body>
    <div class="container">
        <nav class="sidebar">
            <div class="sidebar__logo">
                <a href="#!">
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
                <ul class="account-menu">
                    <li>
                        <img src="../assets/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-menu--group-redirect">
                            <li><a href="sub-page/detail-admin.php">Detail</a></li>
                            <li>
                                <form action="" method="post">
                                    <button name="log-out">log out</button>
                                </form>
                                <?php
                            if (isset($_POST['log-out'])) {
                                session_destroy();
                                echo '<script>window.location.href = "../index.php";</script>';
                                exit();
                            }
                            ?>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="content">
            <div class="toolbar">
                <h1>Customer Management</h1>
                <button id="modal-add-customer">Add Customer</button>
            </div>
            <div class="list-customer">
                <?php
                $result = $conn->query('SELECT * FROM customers_info_detail cd JOIN customers_account c ON cd.customers_account_ID = c.customers_account_ID');
                echo '<table class="table-customer">
                                    <tr>
                                        <th>ID</th>
                                        <th>last name</th>
                                        <th>First name</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>';
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '
                        <tr>
                            <td>' . $row['customers_account_ID'] . '</td>
                            <td>' . $row['last_name'] . '</td>
                            <td>' . $row['first_name'] . '</td>
                            <td>' . $row['phone'] . '</td>
                            <td>' . $row['status'] . '</td>
                            <td> 
                                <button type="submit" name="edit-customer" class="modal-edit-customer"
                                    data-id="' . $row['customers_account_ID'] . '"
                                    data-firstName="' . $row['first_name'] . '"
                                    data-lastName="' . $row['last_name'] . '"
                                    data-phone="' . $row['phone'] . '"
                                    data-status="' . $row['status'] . '"
                                    data-email="' . $row['email'] . '"
                                    data-birth="' . $row['date_of_birth'] . '"
                                    data-country="' . $row['country'] . '"
                                    data-ward="' . $row['ward'] . '"
                                    data-district="' . $row['district'] . '"
                                    data-city="' . $row['city'] . '"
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
                    <form action="" method="POST" class="add-customer-form">
                        <label for="username">username*</label>
                        <input type="text" name="username" id="username" required>

                        <label for="password">password*</label>
                        <input type="password" name="password" id="password" required>

                        <label for="email">email</label>
                        <input type="email" name="email" id="email">

                        <label for="first-name">first Name*</label>
                        <input type="text" name="first-name" id="first-name" required>

                        <label for="last-name">last Name</label>
                        <input type="text" name="last-name" id="last-name">

                        <label for="phone">phone</label>
                        <input type="text" name="phone" id="phone">

                        <label for="date-birth">birth</label>
                        <input type="date" name="date" id="date-birth">

                        <label for="country">Country</label>
                        <input type="text" name="country" id="country">

                        <label for="ward">Ward</label>
                        <input type="text" name="ward" id="ward">

                        <label for="district">District</label>
                        <input type="text" name="district" id="district">

                        <label for="city">City</label>
                        <input type="text" name="city" id="city">


                        <label for="sex">sex</label>
                        <select name="sex" id="sex">
                            <option selected value="none set">None</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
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
                    <form action="" method="POST" class="edit-customer-form">
                        <label for="edit-id"></label>
                        <input type="text" name="customer_id" id="edit-id" hidden>

                        <label for="edit-password">Password:</label>
                        <input type="password" name="password" id="edit-password">

                        <label for="edit-firstName">First Name:</label>
                        <input type="text" name="first_name" id="edit-firstName">

                        <label for="edit-lastName">Last Name:</label>
                        <input type="text" name="last_name" id="edit-lastName">

                        <label for="edit-phone">Phone:</label>
                        <input type="tel" name="phone" id="edit-phone">

                        <label for="edit-email">Email:</label>
                        <input type="email" name="email" id="edit-email">

                        <label for="edit-date-birth">Birth Date:</label>
                        <input type="date" name="date" id="edit-date-birth">

                        <label for="edit-country">Country:</label>
                        <input type="text" name="country" id="edit-country">

                        <label for="edit-ward">Ward:</label>
                        <input type="text" name="ward" id="edit-ward">

                        <label for="edit-district">District:</label>
                        <input type="text" name="district" id="edit-district">

                        <label for="edit-city">City:</label>
                        <input type="text" name="city" id="edit-city">

                        <label for="edit-sex">Sex:</label>
                        <select name="sex" id="edit-sex">
                            <option value="None">None</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>

                        <label for="edit-status">Status:</label>
                        <select name="status" id="edit-status">
                            <option value="active">Active</option>
                            <option value="block">Block</option>
                        </select>

                        <button type="submit" name="edit-customer">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php
        // add feature
        if(isset($_POST['add-customer']) && $_SERVER['REQUEST_METHOD'] == 'POST'){
            // kiểm tra username, email, phone có tồn tại trong db không
            $stmt = $conn->prepare('SELECT username FROM customers_account WHERE username = ?');
            $stmt->bind_param('s', $_POST['username']);
            $stmt->execute();
            $result = $stmt->get_result();
            if($result->num_rows > 0){
                echo '<script> alert("username, email, phone has exist") </script>';
            } else {
                // tạo account
                $stmt = $conn->prepare('INSERT INTO customers_account (username, password, email) VALUES (?, ?, ?)');
                $stmt->bind_param('sss', $_POST['username'], $_POST['password'], $_POST['email']);
                if ($stmt->execute()) {
                    $recentID = $conn->insert_id;
                }
                // tạo detail và bổ xung thông tin (nếu có)
                $firstName = $_POST['first-name'] ?? NULL;
                $lastName = $_POST['last-name'] ?? NULL;
                $phone = $_POST['phone'] ?? NULL;
                $dateOfBirth = $_POST['date'] ?? NULL;
                $country = $_POST['country'] ?? NULL;
                $ward = $_POST['ward'] ?? NULL;
                $district = $_POST['district'] ?? NULL;
                $city = $_POST['city'] ?? NULL;

                $stmt = $conn->prepare('INSERT INTO customers_info_detail 
                                        (customers_account_ID, first_name, last_name, phone, date_of_birth, country, ward, district, city) 
                                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('issssssss', 
                                $recentID, 
                                $firstName, 
                                $lastName, 
                                $phone, 
                                $dateOfBirth, 
                                $country, 
                                $ward, 
                                $district, 
                                $city);
                if(!$stmt->execute()) echo '<script> alert("data error!!!!!!!!!!!!") </script>';
            }
            echo '<script>window.location.href = window.location.href;</script>';
        }

        // edit feature
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit-customer'])) {
            $customers_account_ID = (int) $_POST['customer_id'];
            $firstName = $_POST['first_name'];
            $lastName = $_POST['last_name'];
            $phone = $_POST['phone'];
            $dateOfBirth = $_POST['date'];
            $country = $_POST['country'];
            $ward = $_POST['ward'];
            $district = $_POST['district'];
            $city = $_POST['city'];
            $sex = $_POST['sex'];
            $status = $_POST['status'];
            
            // cập nhật bảng customer_info_detail
            $stmt = $conn->prepare('UPDATE customers_info_detail SET first_name = ?, last_name = ?, phone = ?, status = ?, date_of_birth = ?, country = ?, ward = ?, district = ?, city = ?, sex = ? WHERE customers_account_ID = ?');
            $stmt->bind_param('ssssssssssi', $firstName, $lastName, $phone, $status, $dateOfBirth, $country, $ward, $district, $city, $sex, $customers_account_ID);
            $stmt->execute();

            // Cập nhật bảng customers_account
            $email = $_POST['email'];
            $password = $_POST['password'];
            $stmt2 = $conn->prepare('UPDATE customers_account SET email = ?, password = ? WHERE customers_account_ID = ?');
            $stmt2->bind_param('ssi', $email, $password, $customers_account_ID);
            $stmt2->execute();

            echo '<script>window.location.href = window.location.href;</script>';
        }
    ?>
    <!-- script -->
    <script src="../assets/script/customer.js"></script>
</body>

</html>