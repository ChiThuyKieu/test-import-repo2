<!-- check SESSION -->
<?php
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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer">

    <link rel="stylesheet" href="../assets/styles/reset.css">
    <!-- font jetbrains -->
    <link rel="stylesheet" href="../../assets/fonts/stylesheet.css">
    <link rel="stylesheet" href="../assets/styles/customer.css">
    <link rel="stylesheet" href="../assets/responsive/mobile-tablet-responsive.css">
    <link rel="stylesheet" href="../assets/responsive/customer-responsive.css">
</head>

<body>
    <!-- Header Tablet & Mobile -->
    <div class="nav-small">
        <label for="menu-checkbox" class="toggle-menu">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                <!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                <path fill="currentColor"
                    d="M0 96C0 78.3 14.3 64 32 64l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 128C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32L32 448c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z" />
            </svg>
        </label>
        <div class="sidebar__logo">
            <a href="">
                <img src="/admin/assets/images/logo/LOGO WHITE BACKGROUND.PNG" alt="logo">
                <p>HSH Store</p>
            </a>
        </div>
        <div class="sidebar__account">
            <!-- <img src="/admin/assets/images/icon/admin_icon.png" alt="admin_icon">
            <p>Nguyen Van A</p> -->
        </div>
    </div>
    <!-- Menu Tablet & Mobile -->
    <div class="mobile-header">
        <input type="checkbox" name="" id="menu-checkbox" class="menu-checkbox" hidden>
        <label for="menu-checkbox" class="menu-overlay"></label>
        <div class="menu-drawer">
            <div class="sidebar__logo">
                <a href="">
                    <img src="/admin/assets/images/logo/cirlce_white.PNG" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/overview.php'">
                        <img src="/admin/assets/images/icon/overview_icon.png" alt="overview_icon">
                        <p>Overview</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/customer.php'">
                        <img src="/admin/assets/images/icon/customer_icon.png" alt="customer_icon">
                        <p>Customer</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/product.php'">
                        <img src=" ../assets/images/icon/product_icon.png" alt="product_icon">
                        <p>Product</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/order.php'">
                        <img src="/admin/assets/images/icon/order_icon.png" alt="order_icon">
                        <p>Order</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/admin/pages/statistic.php'">
                        <img src="/admin/assets/images/icon/statistic_icon.png" alt="statistic_icon">
                        <p>Statistic</p>
                    </button>
                </div>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="/admin/assets/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-sub-menu">
                            <li><a href="sub_pages/1_1_profile.html">Profile</a></li>
                            <li><a href="/admin/index.html">Log out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>

        </div>
    </div>
    <!-- PC -->
    <div class="Container">
        <div class="container__sidebar">
            <div class="sidebar__logo">
                <a href="">
                    <img src="../assets/images/logo/cirlce_white.PNG" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <button class="button-option" onclick="window.location.href='overview.php'">
                        <img src="../assets/images/icon/overview_icon.png" alt="overview_icon">
                        <p>Overview</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-option" onclick="window.location.href='customer.php'">
                        <img src="../assets/images/icon/customer_icon.png" alt="customer_icon">
                        <p>Customer</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-option" onclick="window.location.href='product.php'">
                        <img src=" ../assets/images/icon/product_icon.png" alt="product_icon">
                        <p>Product</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-option" onclick="window.location.href='order.php'">
                        <img src="../assets/images/icon/order_icon.png" alt="order_icon">
                        <p>Order</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-option" onclick="window.location.href='statistic.php'">
                        <img src="../assets/images/icon/statistic_icon.png" alt="statistic_icon">
                        <p>Statistic</p>
                    </button>
                </div>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="../assets/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <?php
            
                        ?>
                        <ul class="account-menu--group-redirect">
                            <li><a href="sub-page/detail-admin.php">Detail</a></li>
                            <li>
                                <form action="" method="post">
                                    <button name="log-out">log out</button>
                                </form>
                                <?php
                                    if(isset($_POST['log-out'])) {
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
        </div>
        <div class="container__content">
            <div class="toolbar">
                <h1>Customer Manager</h1>
                <button id="modal-add-customer">Add Customer</button>
            </div>
            <div class="list-customer">
                <?php
                        include '../includes/connect.php';
                        $result = $conn->query('SELECT * FROM customers');
                        echo '<table class="table-customer">
                                <tr>
                                    <th>ID</th>
                                    <th>last name</th>
                                    <th>First name</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>';
                        if($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo '<tr>
                                        <td>'.$row['id'].'</td>
                                        <td>'.$row['last_name'].'</td>
                                        <td>'.$row['first_name'].'</td>
                                        <td>'.$row['phone'].'</td>
                                        <td>'.$row['status'].'</td>
                                        <td> 
                                            <button type="submit" name="edit-customer" class="modal-edit-customer"
                                                data-id="' . $row['id'] . '" 
                                                data-lastname="' . $row['last_name'] . '" 
                                                data-firstname="' . $row['first_name'] . '" 
                                                data-phone="' . $row['phone'] . '"
                                                data-status="' . $row['status'] .'">
                                                Edit
                                            </button>
                                        </td>
                                    </tr>';
                            }
                        }   else {
                            echo '<tr><td colspan="5">No customers found</td></tr>';
                        }

                        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit-customer'])) {
                            include '../includes/connect.php';
                        
                            $firstName = $_POST['first_name'];
                            $lastName = $_POST['last_name'];
                            $phone = $_POST['phone'];
                            $customer_id = $_POST['customer_id'];
                            $status = $_POST['status'];
                        
                            $stmt = $conn->prepare('UPDATE customers SET first_name = ?, last_name = ?, phone = ?, status = ? WHERE id = ?');
                            $stmt->bind_param('sssss', $firstName, $lastName, $phone, $status, $customer_id);
                        
                            if ($stmt->execute()) {
                                echo '<script>
                                        window.location.href = window.location.href;
                                      </script>';
                            } else {
                                echo "Error: " . $stmt->error;
                            }
                        }
                        
                    ?>
                </table>
            </div>

            <!-- modal -->
            <!-- Add Customer Modal -->
            <div class="modal-add">
                <div class="modal__add-customer">
                    <h2 class="title-modal">Add Customer</h2>
                    <span class="close-btn-add">x</span>
                    <form action="" method="POST" class="add-customer-form">
                        <label for="first-name">First Name</label>
                        <input type="text" name="first-name" id="first-name" required>

                        <label for="last-name">Last Name</label>
                        <input type="text" name="last-name" id="last-name" required>

                        <label for="phone">Phone</label>
                        <input type="text" name="phone" id="phone" required>
                        <button type="submit" name="add-customer">ADD</button>
                    </form>
                    <?php
                        include '../includes/connect.php';
                        if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add-customer'])){
                            $stmt = $conn->prepare('INSERT INTO customers (first_name, last_name, phone) VALUES (?, ?, ?)');
                            $firstName = $_POST['first-name'];
                            $lastName = $_POST['last-name'];
                            $phone = $_POST['phone'];
                            $stmt->bind_param('sss', $firstName, $lastName, $phone);
                            if ($stmt->execute()) {
                                echo '<script>
                                        // Sử dụng JavaScript để reload trang, vì dùng header sẽ bỏ qua script bên dưới
                                        window.location.href = window.location.href;
                                    </script>';
                            } else {
                                echo "Error: " . $stmt->error;
                            }
                        }
                    ?>
                </div>
            </div>
            <!-- edit customer -->
            <div class="modal-edit">
                <div class="modal__edit-customer">
                    <h2>Edit Customer</h2>
                    <span class="close-btn-edit">x</span>
                    <form action='' method="POST" class="edit-customer-form">
                        <input type="text" name="customer_id" id="edit-id" hidden>
                        <label>First Name:</label>
                        <input type="text" name="first_name" id="edit-firstname" required>
                        <label>Last Name:</label>
                        <input type="text" name="last_name" id="edit-lastname" required>
                        <label>Phone:</label>
                        <input type="tel" name="phone" id="edit-phone" required>
                        <label>Status</label>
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

    <!-- script -->
    <script src="../assets/script/customer.js"></script>
</body>

</html>