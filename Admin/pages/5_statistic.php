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
    <link rel="stylesheet" href="/Admin/assest/styles/style_04_statistic.css">
    <link rel="stylesheet" href="/Admin/assest/responsive/01_mobile_tablet_responsive.css">
    <link rel="stylesheet" href="/Admin/assest/responsive/statistic_responsive.css">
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
                    <button class="button-16" onclick="window.location.href='/Admin/pages/5_order.php'">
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
            <div class="container-statistic">
                <div class="tab">
                    <a href="#!">
                        <div class="MH">PRODUCT</div>
                    </a>
                    <a href="/Admin/pages/sub_pages/statistic_KH.html">
                        <div class="KH">CUSTOMER</div>
                    </a>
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
                    <div>
                        <a href="/Admin/pages/sub_pages/5_statistic_filter.html" class="center-filter-btn">
                            <button class="filter-btn">
                                <i class="fa-solid fa-filter"></i> Filter
                            </button>
                        </a>
                    </div>
                </div>
                <div class="MH-detail">
                    <div class="sales-statistics">
                        <div class="sales-summary">
                            <h3>Sales Summary</h3>
                            <div class="summary-details">
                                <p><strong>Total Revenue:</strong> $13,000.00</p>
                                <p><strong>Best Seller:</strong> Nike Air Max (937 product in this month)</p>
                                <p><strong>Worst Seller:</strong> Puma RS-X (only 5 product in this month)</p>
                            </div>
                        </div>
                        <div class="sale-detail">
                            <h2>Product Sales Statistics</h2>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Product</th>
                                        <th>Sold</th>
                                        <th>Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/nike-air-force-1-low-coral-chalk-laser-orange-dv7762-100.jpg"
                                                alt="Adidas Ultraboost">
                                        </td>
                                        <td>
                                            <label for="modal" class="product-link">Nike Air Max</label>
                                        </td>
                                        <td>50</td>
                                        <td>$6,000.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/yeezy-350-v2-slate-hp7870.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Adidas Superstar</label></td>
                                        <td>30</td>
                                        <td>$3,600.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/nike-by-you-custom-gucci-ct7865-994-1.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Puma RS-X</label></td>
                                        <td>20</td>
                                        <td>$2,000.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/nike-court-vision-low-white-red-gold-dh3158-106-4.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Converse Chuck Taylor</label></td>
                                        <td>40</td>
                                        <td>$2,400.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/vans-acer-ni-sp-classics-bandana-chili-pepper-vn0a4uwy8ck.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Vans Old Skool</label></td>
                                        <td>25</td>
                                        <td>$2,250.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/vans-authentic-black-vn000ee3blk.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Reebok Classic Leather</label></td>
                                        <td>15</td>
                                        <td>$1,500.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/vans-authentic-national-geographic-vn0a2z5i002.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Nike Air Force 1</label></td>
                                        <td>45</td>
                                        <td>$4,500.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/vans-comfycush-era-lx-gold-black-vn0a45jyvwv1-1.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Adidas Ultra Boost</label></td>
                                        <td>35</td>
                                        <td>$4,200.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/yeezy-350-v2-blue-tint-b37571-2.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Puma Clyde</label></td>
                                        <td>30</td>
                                        <td>$3,000.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/vans-comfycush-era-lx-gold-black-vn0a45jyvwv1-1.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">New Balance 574</label></td>
                                        <td>20</td>
                                        <td>$2,200.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/yeezy-350-v2-slate-hp7870.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td>
                                            <label for="modal" class="product-link">Nike Air Max</label>
                                        </td>
                                        <td>50</td>
                                        <td>$6,000.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/yeezy-350-v2-slate-hp7870.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td>
                                            <label for="modal" class="product-link">Adidas Superstar</label>
                                        </td>
                                        <td>30</td>
                                        <td>$3,600.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/nike-air-force-1-low-white-315115-112-2.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Puma RS-X</label></td>
                                        <td>20</td>
                                        <td>$2,000.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/vans-acer-ni-sp-classics-bandana-chili-pepper-vn0a4uwy8ck.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Converse Chuck Taylor</label></td>
                                        <td>40</td>
                                        <td>$2,400.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/nike-court-vision-low-white-red-gold-dh3158-106-4.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Vans Old Skool</label></td>
                                        <td>25</td>
                                        <td>$2,250.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/yeezy-350-v2-slate-hp7870.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Reebok Classic Leather</label></td>
                                        <td>15</td>
                                        <td>$1,500.00</td>
                                    </tr>
                                    <tr>

                                        <td><img src="/Admin/assest/images/Shoes/nike-air-force-1-low-coral-chalk-laser-orange-dv7762-100.jpg"
                                                alt="Adidas Ultraboost">
                                        <td><label for="modal" class="product-link">Nike Air Force 1</label></td>
                                        <td>45</td>
                                        <td>$4,500.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/vans-comfycush-era-lx-gold-black-vn0a45jyvwv1-1.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Adidas Ultra Boost</label></td>
                                        <td>35</td>
                                        <td>$4,200.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/vans-comfycush-era-lx-gold-black-vn0a45jyvwv1-1.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">Puma Clyde</label></td>
                                        <td>30</td>
                                        <td>$3,000.00</td>
                                    </tr>
                                    <tr>
                                        <td><img src="/Admin/assest/images/Shoes/vans-acer-ni-sp-classics-bandana-chili-pepper-vn0a4uwy8ck.jpg"
                                                alt="Adidas Ultraboost"></td>
                                        <td><label for="modal" class="product-link">New Balance 574</label></td>
                                        <td>20</td>
                                        <td>$2,200.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- -----------modal-------------- -->
            <!-- Modal for Nike Air Max -->
            <input type="checkbox" id="modal" class="modal-checkbox" hidden>
            <label for="modal" class="overlay"></label>
            <div class="modal-detail">
                <div class="modal-detail-content">
                    <label for="modal" class="close-btn">X</label>
                    <h3>Nike Air Max - Purchase Details</h3>
                    <h3>Sold: 1575</h3>
                    <div class="purchase-details">
                        <table>
                            <thead>
                                <tr>
                                    <th>Buyer Name</th>
                                    <th>Quantity</th>
                                    <th>Purchase Date</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>John Doe</td>
                                    <td>2</td>
                                    <td>12/01/2024</td>
                                    <td>$240.00</td>
                                </tr>
                                <tr>
                                    <td>Jane Smith</td>
                                    <td>3</td>
                                    <td>12/03/2024</td>
                                    <td>$360.00</td>
                                </tr>
                                <tr>
                                    <td>David Lee</td>
                                    <td>5</td>
                                    <td>12/05/2024</td>
                                    <td>$600.00</td>
                                </tr>
                                <tr>
                                    <td>John Doe</td>
                                    <td>2</td>
                                    <td>12/01/2024</td>
                                    <td>$240.00</td>
                                </tr>
                                <tr>
                                    <td>Jane Smith</td>
                                    <td>3</td>
                                    <td>12/03/2024</td>
                                    <td>$360.00</td>
                                </tr>
                                <tr>
                                    <td>John Doe</td>
                                    <td>2</td>
                                    <td>12/01/2024</td>
                                    <td>$240.00</td>
                                </tr>
                                <tr>
                                    <td>Jane Smith</td>
                                    <td>3</td>
                                    <td>12/03/2024</td>
                                    <td>$360.00</td>
                                </tr>
                                <tr>
                                    <td>John Doe</td>
                                    <td>2</td>
                                    <td>12/01/2024</td>
                                    <td>$240.00</td>
                                </tr>
                                <tr>
                                    <td>Jane Smith</td>
                                    <td>3</td>
                                    <td>12/03/2024</td>
                                    <td>$360.00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <label for="modal" class="close-modal-btn">Close</label>
                </div>
            </div>
        </div>
    </div>
</body>

</html>