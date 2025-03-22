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
    <link rel="stylesheet" href="/Admin/assest/fonts/stylesheet.css">
    <link rel="stylesheet" href="/Admin/assest/styles/reset.css">
    <link rel="stylesheet" href="/Admin/assest/styles/style_05_order.css">
    <link rel="stylesheet" href="/Admin/assest/responsive/01_mobile_tablet_responsive.css">
    <link rel="stylesheet" href="/Admin/assest/responsive/order_responsive.css">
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
                    <img src="/Admin/assest/images/logo/cirlce_white.PNG" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/Admin/pages/1_overview.php'">
                        <img src="/Admin/assest/images/icon/overview_icon.png" alt="overview_icon">
                        <p>Overview</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/Admin/pages/2_customer.php'">
                        <img src="/Admin/assest/images/icon/customer_icon.png" alt="customer_icon">
                        <p>Customer</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/Admin/pages/3_product.php'">
                        <img src="/Admin/assest/images/icon/product_icon.png" alt="product_icon">
                        <p>Product</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/Admin/pages/4_order.php'">
                        <img src="/Admin/assest/images/icon/order_icon.png" alt="order_icon">
                        <p>Order</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/Admin/pages/4_statistic.php'">
                        <img src="/Admin/assest/images/icon/statistic_icon.png" alt="statistic_icon">
                        <p>Statistic</p>
                    </button>
                </div>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="/Admin/assest/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-sub-menu">
                            <li><a href="sub_pages/1_1_profile.html">Profile</a></li>
                            <li><a href="/Admin/index.html">Log out</a></li>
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
                    <img src="/Admin/assest/images/logo/cirlce_white.PNG" alt="logo">
                    <p>HSH Store</p>
                </a>
            </div>
            <div class="sidebar__option">
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/Admin/pages/1_overview.php'">
                        <img src="/Admin/assest/images/icon/overview_icon.png" alt="overview_icon">
                        <p>Overview</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/Admin/pages/2_customer.php'">
                        <img src="/Admin/assest/images/icon/customer_icon.png" alt="customer_icon">
                        <p>Customer</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/Admin/pages/3_product.php'">
                        <img src="/Admin/assest/images/icon/product_icon.png" alt="product_icon">
                        <p>Product</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/Admin/pages/4_order.php'">
                        <img src="/Admin/assest/images/icon/order_icon.png" alt="order_icon">
                        <p>Order</p>
                    </button>
                </div>
                <div class="itemTab">
                    <button class="button-16" onclick="window.location.href='/Admin/pages/5_statistic.php'">
                        <img src="/Admin/assest/images/icon/statistic_icon.png" alt="statistic_icon">
                        <p>Statistic</p>
                    </button>
                </div>
            </div>
            <div class="sidebar__account">
                <ul class="account-menu">
                    <li>
                        <img src="/Admin/assest/images/icon/chill_guy.jpg" alt="admin_icon">
                        <p>Nguyen Van A</p>
                        <ul class="account-sub-menu">
                            <li><a href="sub_pages//1_1_profile.html">Profile</a></li>
                            <li><a href="/Admin/index.html">Log out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="container__content">
            <div class="container-order">
                <div class="toolbar">
                    <!-- Tìm kiếm đơn hàng -->
                    <input type="text" class="search-bar" placeholder="Search orders...">

                    <!-- Lọc đơn hàng theo tình trạng -->
                    <select class="filter-status">
                        <option value="all">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>

                    <!-- Sắp xếp đơn hàng theo địa chỉ (quận) -->
                    <select class="sort-address">
                        <option value="default">Sort by: Default</option>
                        <option value="asc">Sort by: District (0-9, A-Z)</option>
                        <option value="desc">Sort by: District (Z-A, 9-0)</option>
                    </select>

                    <!-- Lọc đơn hàng theo khoảng thời gian -->
                    <div class="date-filter">
                        <div class="date-group">
                            <label for="start-date">From:</label>
                            <input type="date" id="start-date" value="2024-01-01">
                        </div>
                        <div class="date-group">
                            <label for="end-date">To:</label>
                            <input type="date" id="end-date" value="2024-12-31">
                        </div>
                    </div>

                    <!-- Nút lọc -->
                    <a href="/Admin/pages/sub_pages/filter_date_order.html" class="center-filter-btn">
                        <button class="filter-btn">
                            <i class="fa-solid fa-filter"></i> Filter
                        </button>
                    </a>
                </div>
                <div class="container-order__items">
                    <table>
                        <thead>
                            <tr>
                                <th>Info</th>
                                <th>Price</th>
                                <th>Date</th>
                                <th>Address</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <label for="detail-modal">
                                        <div class="order-info">
                                            <p><strong>Order #001</strong></p>
                                            <small>Customer: John Doe</small>
                                        </div>
                                    </label>
                                </td>
                                <td>$65.00</td>
                                <td>2024-12-01</td>
                                <td>123 Đường Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh</td>
                                <td>
                                    <select class="status-dropdown">
                                        <option value="pending" selected>Pending</option>
                                        <option value="approved">Confirmed</option>
                                        <option value="rejected">Delivered</option>
                                        <option value="rejected">Cancelled</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-info">
                                        <p><strong>Order #002</strong></p>
                                        <small>Customer: Jane Smith</small>
                                    </div>
                                </td>
                                <td>$120.00</td>
                                <td>2024-12-02</td>
                                <td>45 Đường Lê Lợi, Quận 3, TP. Hồ Chí Minh</td>
                                <td>
                                    <select class="status-dropdown">
                                        <option value="pending" selected>Pending</option>
                                        <option value="approved">Confirmed</option>
                                        <option value="rejected">Delivered</option>
                                        <option value="rejected">Cancelled</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-info">
                                        <p><strong>Order #003</strong></p>
                                        <small>Customer: Michael Brown</small>
                                    </div>
                                </td>
                                <td>$90.00</td>
                                <td>2024-12-03</td>
                                <td>78 Đường Phạm Văn Đồng, Quận Gò Vấp, TP. Hồ Chí Minh</td>
                                <td><span class="status delivered">Delivered</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-info">
                                        <p><strong>Order #004</strong></p>
                                        <small>Customer: Sarah Lee</small>
                                    </div>
                                </td>
                                <td>$75.00</td>
                                <td>2024-12-04</td>
                                <td>22 Đường Trần Hưng Đạo, Quận 5, TP. Hồ Chí Minh</td>
                                <td><span class="status cancelled">Cancelled</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-info">
                                        <p><strong>Order #002</strong></p>
                                        <small>Customer: Jane Smith</small>
                                    </div>
                                </td>
                                <td>$120.00</td>
                                <td>2024-12-02</td>
                                <td>45 Đường Lê Lợi, Quận 3, TP. Hồ Chí Minh</td>
                                <td><span class="status confirmed">Confirmed</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-info">
                                        <p><strong>Order #003</strong></p>
                                        <small>Customer: Michael Brown</small>
                                    </div>
                                </td>
                                <td>$90.00</td>
                                <td>2024-12-03</td>
                                <td>78 Đường Phạm Văn Đồng, Quận Gò Vấp, TP. Hồ Chí Minh</td>
                                <td><span class="status delivered">Delivered</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-info">
                                        <p><strong>Order #004</strong></p>
                                        <small>Customer: Sarah Lee</small>
                                    </div>
                                </td>
                                <td>$75.00</td>
                                <td>2024-12-04</td>
                                <td>22 Đường Trần Hưng Đạo, Quận 5, TP. Hồ Chí Minh</td>
                                <td><span class="status cancelled">Cancelled</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-info">
                                        <p><strong>Order #002</strong></p>
                                        <small>Customer: Jane Smith</small>
                                    </div>
                                </td>
                                <td>$120.00</td>
                                <td>2024-12-02</td>
                                <td>45 Đường Lê Lợi, Quận 3, TP. Hồ Chí Minh</td>
                                <td><span class="status confirmed">Confirmed</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-info">
                                        <p><strong>Order #003</strong></p>
                                        <small>Customer: Michael Brown</small>
                                    </div>
                                </td>
                                <td>$90.00</td>
                                <td>2024-12-03</td>
                                <td>78 Đường Phạm Văn Đồng, Quận Gò Vấp, TP. Hồ Chí Minh</td>
                                <td><span class="status delivered">Delivered</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-info">
                                        <p><strong>Order #004</strong></p>
                                        <small>Customer: Sarah Lee</small>
                                    </div>
                                </td>
                                <td>$75.00</td>
                                <td>2024-12-04</td>
                                <td>22 Đường Trần Hưng Đạo, Quận 5, TP. Hồ Chí Minh</td>
                                <td><span class="status cancelled">Cancelled</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-info">
                                        <p><strong>Order #002</strong></p>
                                        <small>Customer: Jane Smith</small>
                                    </div>
                                </td>
                                <td>$120.00</td>
                                <td>2024-12-02</td>
                                <td>45 Đường Lê Lợi, Quận 3, TP. Hồ Chí Minh</td>
                                <td><span class="status confirmed">Confirmed</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-info">
                                        <p><strong>Order #003</strong></p>
                                        <small>Customer: Michael Brown</small>
                                    </div>
                                </td>
                                <td>$90.00</td>
                                <td>2024-12-03</td>
                                <td>78 Đường Phạm Văn Đồng, Quận Gò Vấp, TP. Hồ Chí Minh</td>
                                <td><span class="status delivered">Delivered</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="order-info">
                                        <p><strong>Order #004</strong></p>
                                        <small>Customer: Sarah Lee</small>
                                    </div>
                                </td>
                                <td>$75.00</td>
                                <td>2024-12-04</td>
                                <td>22 Đường Trần Hưng Đạo, Quận 5, TP. Hồ Chí Minh</td>
                                <td><span class="status cancelled">Cancelled</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- datail order modal -->
            <input type="checkbox" id="detail-modal" hidden>
            <div class="detail-order">
                <!-- Overlay để đóng modal -->
                <label for="detail-modal" class="overlay"></label>
                <!-- Nội dung chi tiết đơn -->
                <div class="modal-content">
                    <label for="detail-modal" class="close-btn">X</label>
                    <h2>Order Details</h2>
                    <p><strong>Order ID:</strong> 001</p>
                    <p><strong>Customer:</strong> John Doe</p>
                    <p><strong>Address:</strong> 123 Main Street, New York</p>
                    <p><strong>Order Date:</strong> 2024-12-03</p>
                    <p><strong>Status:</strong> <span class="status-pending">Pending</span></p>
                    <p><strong>Quantity: </strong>5</p>
                    <p><strong>Total:</strong> $265.00</p>
                    <div class="product-list">
                        <div class="product-item">
                            <p><strong>Product 1:</strong> Nike Shoes</p>
                            <p><strong>Price:</strong> $120.00</p>
                            <p><strong>Quantity:</strong> 2</p>
                        </div>
                        <div class="product-item">
                            <p><strong>Product 2:</strong> Nike Shoes</p>
                            <p><strong>Price:</strong> $25.00</p>
                            <p><strong>Quantity:</strong> 3</p>
                        </div>
                        <div class="product-item">
                            <p><strong>Product 3:</strong> Nike Shoes</p>
                            <p><strong>Price:</strong> $25.00</p>
                            <p><strong>Quantity:</strong> 3</p>
                        </div>
                        <div class="product-item">
                            <p><strong>Product 4:</strong> Nike Shoes</p>
                            <p><strong>Price:</strong> $25.00</p>
                            <p><strong>Quantity:</strong> 3</p>
                        </div>
                        <div class="product-item">
                            <p><strong>Product 5:</strong> Running Shoes</p>
                            <p><strong>Price:</strong> $100.00</p>
                            <p><strong>Quantity:</strong> 1</p>
                        </div>
                        <!-- Thêm nhiều sản phẩm khác tại đây -->
                    </div>

                    <div class="center-btn"><label for="detail-modal" class="close-btn-modal">Close</label></div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>