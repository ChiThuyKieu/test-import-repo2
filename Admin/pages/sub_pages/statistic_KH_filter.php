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
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/sgu-coursework-web/Admin/assest/fonts/stylesheet.css">
    <link rel="stylesheet" href="/sgu-coursework-web/Admin/assest/styles/reset.css">
    <link rel="stylesheet" href="/sgu-coursework-web/Admin/assest/styles/style_04_statistic.css">
    <link rel="stylesheet" href="/sgu-coursework-web/Admin/assest/responsive/statistic_responsive.css">
    <link rel="stylesheet" href="/sgu-coursework-web/Admin/assest/responsive/01_mobile_tablet_responsive.css">
    <link rel="stylesheet" href="/sgu-coursework-web/Admin//assest/styles/sub_styles/statistic_KH.css">
</head>

<body>
    <!-- Header Tablet & Mobile -->
    <div class="nav-small">
        <label for="menu-checkbox" class="toggle-menu">
            <svg xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                <path fill="currentColor"
                    d="M0 96C0 78.3 14.3 64 32 64l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 128C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32L32 448c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z" />
            </svg>
        </label>
        <div class="sidebar__logo">
            <a href="">
                <img src="/Admin/assest/images/logo/LOGO WHITE BACKGROUND.PNG" alt="logo">
                <p>HSH Store</p>
            </a>
        </div>
        <div class="sidebar__account">
            <!-- <img src="../assest/images/icon/admin_icon.png" alt="admin_icon">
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
                    <img src="/sgu-coursework-web/Admin/assest/images/logo/cirlce_white.PNG" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/1_overview.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/overview_icon.png" alt="overview_icon">
                        <p>Overview</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/2_customer.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/customer_icon.png" alt="customer_icon">
                        <p>Customer</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/3_product.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/product_icon.png" alt="product_icon">
                        <p>Product</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/4_order.php'">
                        <img src="/sgu-coursework-webAdmin/assest/images/icon/order_icon.png" alt="order_icon">
                        <p>Order</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/5_statistic.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/statistic_icon.png" alt="statistic_icon">
                        <p>Statistic</p>
                    </button>
                </div>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-sub-menu">
                            <li><a href="/sgu-coursework-web/Admin/pages/sub_pages/1_1_profile.php">Profile</a></li>
                            <li><a href="/sgu-coursework-web/Admin/index.php">Log out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- PC -->
    <div class="Container">
        <nav class="container__sidebar">
            <div class="sidebar__logo">
                <a href="">
                    <img src="/sgu-coursework-web/Admin/assest/images/logo/cirlce_white.PNG" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/1_overview.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/overview_icon.png" alt="overview_icon">
                        <p>Overview</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/2_customer.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/customer_icon.png" alt="customer_icon">
                        <p>Customer</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/3_product.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/product_icon.png" alt="product_icon">
                        <p>Product</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/4_order.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/order_icon.png" alt="order_icon">
                        <p>Order</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/sgu-coursework-web/Admin/pages/5_statistic.php'">
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/statistic_icon.png" alt="statistic_icon">
                        <p>Statistic</p>
                    </button>
                </div>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="/sgu-coursework-web/Admin/assest/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-sub-menu">
                            <li><a href="/sgu-coursework-web/Admin/pages/sub_pages/1_1_profile.php">Profile</a></li>
                            <li><a href="/sgu-coursework-web/Admin/index.php">Log out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="container__content">
            <div class="container-statistic">
                <div class="tab">
                    <a href="/sgu-coursework-web/Admin/pages/5_statistic.php">
                        <div class="MH">PRODUCT</div>
                    </a>
                    <a href="#!">
                        <div class="KH">CUSTOMER</div>
                    </a>
                    <div class="date-filter">
                        <label for="start-date">From:</label>
                        <input type="date" id="start-date" value="2024-01-01">
                        <label for="end-date">To:</label>
                        <input type="date" id="end-date" value="2024-12-31">
                    </div>
                    <div>
                        <a href="/sgu-coursework-web/Admin/pages/sub_pages/5_statistic_filter.php" class="center-filter-btn">
                            <button class="filter-btn">
                                <i class="fa-solid fa-filter"></i> Filter
                            </button>
                        </a>
                    </div>
                </div>
                <div class="KH-detail">
                    <h2>Top 5 Customers by Revenue</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Customer</th>
                                <th>Total Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td><label for="modal">John Doe</label></td>
                                <td>$22222222,500.00</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td><label for="modal">Jane Smith</label></td>
                                <td>$2,200.00000000</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><label for="modal">Chris Johnson</label></td>
                                <td>$2,000.00000000000</td>
                                </td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td><label for="modal">Emily Davis</label></td>
                                <td>$1,800.5415354</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td><label for="modal">Michael Brown</label></td>
                                <td>$1,500.00651465461</td>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- modal detail -->
                <input type="checkbox" name="" id="modal" class="modal" hidden>
                <label for="modal" class="overlay"></label>
                <div class="modal-detail">
                    <div class="modal-detail-content">
                        <!-- close btn -->
                        <label for="modal" class="close-btn">X</label>

                        <div class="customer-profile">
                            <div class="profile-header">
                                <img src="/sgu-coursework-web/Admin/assest/images/icon/chill_guy.jpg" alt="Customer Avatar"
                                    class="profile-avatar">
                                <div class="profile-info">
                                    <h2>Chill Guy</h2>
                                    <p class="profile-vip">VIP</p>
                                    <p class="profile-email">chillguy@gmail.com</p>
                                </div>
                            </div>
                            <div class="profile-stats">
                                <p>Total Purchased: <strong>$2,500.00</strong></p>
                                <p>Total Order: <strong>6</strong></p>
                            </div>
                        </div>
                        <div class="purchase-history-container">
                            <h3>Purchase History</h3>
                            <div class="purchase-history">
                                <ul>
                                    <li>
                                        <div class="item">
                                            <p><strong>Order ID: #12345</strong></p>
                                            <p>Quantity: 2</p>
                                            <p>Purchase Date: 11/02/2024</p>
                                            <p>Price: $6.000</p>
                                            <p>Address: 123 Main Street, Quận 1, Hồ Chí Minh</p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="item">
                                            <p><strong>Order ID: #12345</strong></p>
                                            <p>Quantity: 2</p>
                                            <p>Purchase Date: 11/02/2024</p>
                                            <p>Price: $6.000</p>
                                            <p>Address: 123 Main Street, Quận 3, Hồ Chí Minh</p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="item">
                                            <p><strong>Order ID: #12345</strong></p>
                                            <p>Quantity: 2</p>
                                            <p>Purchase Date: 11/02/2024</p>
                                            <p>Price: $6.000</p>
                                            <p>Address: 123 Main Street, Quận 9, Hồ Chí Minh</p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="item">
                                            <p><strong>Order ID: #12345</strong></p>
                                            <p>Quantity: 2</p>
                                            <p>Purchase Date: 11/02/2024</p>
                                            <p>Price: $6.000</p>
                                            <p>Address: 123 Main Street, Quận 2, Hồ Chí Minh</p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="item">
                                            <p><strong>Order ID: #12345</strong></p>
                                            <p>Quantity: 2</p>
                                            <p>Purchase Date: 11/02/2024</p>
                                            <p>Price: $6.000</p>
                                            <p>Address: 123 Main Street, Quận 5, Hồ Chí Minh</p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="item">
                                            <p><strong>Order ID: #12345</strong></p>
                                            <p>Quantity: 2</p>
                                            <p>Purchase Date: 11/02/2024</p>
                                            <p>Price: $6.000</p>
                                            <p>Address: 123 Main Street, Quận 4, Hồ Chí Minh</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <button class="close-modal-btn"><label for="modal">Close</label></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>