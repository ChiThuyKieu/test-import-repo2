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
    <link rel="stylesheet" href="/Admin/assest/styles/style_03_product.css">
    <link rel="stylesheet" href="/Admin/assest/responsive/01_mobile_tablet_responsive.css">
    <link rel="stylesheet" href="/Admin/assest/responsive/product_responsive.css">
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
            <div class="container-product">
                <div class="toolbar">
                    <div class="view-toggle">
                        <button><i class="fa-solid fa-table-cells"></i></button>
                        <button><i class="fa-solid fa-list"></i></button>
                    </div>
                    <input type="text" class="search-bar" placeholder="Search...">
                    <select class="filter-dropdown">
                        <option>Show: All Products</option>
                        <option>Show: Active Products</option>
                        <option>Show: Inactive Products</option>
                    </select>
                    <select class="sort-dropdown">
                        <option>Sort by: Default</option>
                        <option>Sort by: Price (Low to High)</option>
                        <option>Sort by: Price (High to Low)</option>
                        <option>Sort by: Name (A to Z)</option>
                        <option>Sort by: Name (Z to A)</option>
                        <option>Sort by: Newest</option>
                        <option>Sort by: Oldest</option>

                    </select>
                    <label class="add-btn" for="add-show">Add new product</label>
                </div>

                <div class="container-product__items">
                    <table>
                        <thead>
                            <tr>
                                <th>Product Info</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Category</th>
                                <th>Active</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <label for="product-modal" class="product-row">
                                        <div class="product-info">
                                            <img src="/Admin/assest/images/Shoes/nike-air-force-1-low-coral-chalk-laser-orange-dv7762-100.jpg"
                                                alt="Nike Air Max">
                                            <div>
                                                <p>Nike Air Max</p>
                                                <small>ID: 001NIKE</small>
                                            </div>
                                        </div>
                                    </label>
                                </td>
                                <td>$120.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 75%;"></div>
                                    </div>
                                    <small>750/1000</small>
                                </td>
                                <td>Sneaker</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <label for="product-modal" class="product-row">
                                        <div class="product-info">
                                            <img src="/Admin/assest/images/Shoes/nike-air-force-1-low-white-315115-112-2.jpg"
                                                alt="Adidas Ultraboost">
                                            <div>
                                                <p>Adidas Ultraboost</p>
                                                <small>ID: 002ADIDAS</small>
                                            </div>
                                        </div>
                                    </label>
                                </td>
                                <td>$140.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 60%;"></div>
                                    </div>
                                    <small>600/1000</small>
                                </td>
                                <td>boots</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/nike-by-you-custom-gucci-ct7865-994-1.jpg"
                                            alt="Puma RS-X">
                                        <div>
                                            <p>Puma RS-X</p>
                                            <small>ID: 003PUMA</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$110.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 80%;"></div>
                                    </div>
                                    <small>800/1000</small>
                                </td>
                                <td>sandals</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox">
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/nike-court-vision-low-white-red-gold-dh3158-106-4.jpg"
                                            alt="Converse Chuck Taylor">
                                        <div>
                                            <p>Converse Chuck Taylor</p>
                                            <small>ID: 004CONVERSE</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$70.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 95%;"></div>
                                    </div>
                                    <small>950/1000</small>
                                </td>
                                <td>Sneaker</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/nike-air-force-1-low-white-315115-112-2.jpg"
                                            alt="Vans Old Skool">
                                        <div>
                                            <p>Vans Old Skool</p>
                                            <small>ID: 005VANS</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$65.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 50%;"></div>
                                    </div>
                                    <small>500/1000</small>
                                </td>
                                <td>boots</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox">
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/vans-acer-ni-sp-classics-bandana-black-vn0a4uwyd9s-1.jpg"
                                            alt="Reebok Classic">
                                        <div>
                                            <p>Reebok Classic</p>
                                            <small>ID: 006REEBOK</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$80.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 85%;"></div>
                                    </div>
                                    <small>850/1000</small>
                                </td>
                                <td>sandals</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/vans-authentic-national-geographic-vn0a2z5i002.jpg"
                                            alt="New Balance 574">
                                        <div>
                                            <p>New Balance 574</p>
                                            <small>ID: 007NB</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$90.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 65%;"></div>
                                    </div>
                                    <small>650/1000</small>
                                </td>
                                <td>Sneaker</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox">
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/vans-era-x-c2h4-virtual-reality-beta-black-used-vn0a5efn626-used.jpg"
                                            alt="Asics Gel Lyte III">
                                        <div>
                                            <p>Asics Gel Lyte III</p>
                                            <small>ID: 008ASICS</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$130.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 70%;"></div>
                                    </div>
                                    <small>700/1000</small>
                                </td>
                                <td>sandals</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/vans-era-x-c2h4-virtual-reality-beta-black-used-vn0a5efn626-used.jpg"
                                            alt="Under Armour Curry 8">
                                        <div>
                                            <p>Under Armour Curry 8</p>
                                            <small>ID: 009UA</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$150.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 90%;"></div>
                                    </div>
                                    <small>900/1000</small>
                                </td>
                                <td>boots</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/yeezy-350-v2-slate-hp7870.jpg"
                                            alt="Jordan Retro 1">
                                        <div>
                                            <p>Jordan Retro 1</p>
                                            <small>ID: 010JORDAN</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$200.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 95%;"></div>
                                    </div>
                                    <small>950/1000</small>
                                </td>
                                <td>Sneaker</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/nike-by-you-custom-gucci-ct7865-994-1.jpg"
                                            alt="Nike Air Max">
                                        <div>
                                            <p>Nike Air Max</p>
                                            <small>ID: 001NIKE</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$120.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 75%;"></div>
                                    </div>
                                    <small>750/1000</small>
                                </td>
                                <td>sandals</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/yeezy-350-v2-blue-tint-b37571-2.jpg"
                                            alt="Adidas Ultraboost">
                                        <div>
                                            <p>Adidas Ultraboost</p>
                                            <small>ID: 002ADIDAS</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$140.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 60%;"></div>
                                    </div>
                                    <small>600/1000</small>
                                </td>
                                <td>boots</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/vans-era-x-c2h4-virtual-reality-beta-black-used-vn0a5efn626-used.jpg"
                                            alt="Puma RS-X">
                                        <div>
                                            <p>Puma RS-X</p>
                                            <small>ID: 003PUMA</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$110.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 80%;"></div>
                                    </div>
                                    <small>800/1000</small>
                                </td>
                                <td>Sneaker</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox">
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/vans-authentic-national-geographic-vn0a2z5i002.jpg"
                                            alt="Converse Chuck Taylor">
                                        <div>
                                            <p>Converse Chuck Taylor</p>
                                            <small>ID: 004CONVERSE</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$70.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 95%;"></div>
                                    </div>
                                    <small>950/1000</small>
                                </td>
                                <td>sandals</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/vans-authentic-national-geographic-vn0a2z5i002.jpg"
                                            alt="Vans Old Skool">
                                        <div>
                                            <p>Vans Old Skool</p>
                                            <small>ID: 005VANS</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$65.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 50%;"></div>
                                    </div>
                                    <small>500/1000</small>
                                </td>
                                <td>boots</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox">
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/vans-acer-ni-sp-classics-bandana-chili-pepper-vn0a4uwy8ck.jpg"
                                            alt="Reebok Classic">
                                        <div>
                                            <p>Reebok Classic</p>
                                            <small>ID: 006REEBOK</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$80.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 85%;"></div>
                                    </div>
                                    <small>850/1000</small>
                                </td>
                                <td>sandals</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/vans-authentic-black-vn000ee3blk.jpg"
                                            alt="New Balance 574">
                                        <div>
                                            <p>New Balance 574</p>
                                            <small>ID: 007NB</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$90.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 65%;"></div>
                                    </div>
                                    <small>650/1000</small>
                                </td>
                                <td>boots</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox">
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/vans-authentic-national-geographic-vn0a2z5i002.jpg"
                                            alt="Asics Gel Lyte III">
                                        <div>
                                            <p>Asics Gel Lyte III</p>
                                            <small>ID: 008ASICS</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$130.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 70%;"></div>
                                    </div>
                                    <small>700/1000</small>
                                </td>
                                <td>sandals</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/vans-era-x-c2h4-virtual-reality-beta-black-used-vn0a5efn626-used.jpg"
                                            alt="Under Armour Curry 8">
                                        <div>
                                            <p>Under Armour Curry 8</p>
                                            <small>ID: 009UA</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$150.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 90%;"></div>
                                    </div>
                                    <small>900/1000</small>
                                </td>
                                <td>Sneaker</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="/Admin/assest/images/Shoes/yeezy-350-v2-blue-tint-b37571-2.jpg"
                                            alt="Jordan Retro 1">
                                        <div>
                                            <p>Jordan Retro 1</p>
                                            <small>ID: 010JORDAN</small>
                                        </div>
                                    </div>
                                </td>
                                <td>$200.00</td>
                                <td>
                                    <div class="status-bar">
                                        <div class="progress" style="width: 95%;"></div>
                                    </div>
                                    <small>950/1000</small>
                                </td>
                                <td>boots</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- add Product Modal -->
            <div class="show">
                <input type="checkbox" name="" id="add-show" class="add-show" hidden>
                <label for="add-show" class="overlay-addProduct"></label>
                <div class="add-product">
                    <label for="add-show" class="close-btn">X</label>
                    <h2>Add New Product</h2>

                    <!-- Product Image -->
                    <div class="add-product__form-group">
                        <label for="upload-img">Product Image:</label>
                        <input type="file" name="img" id="upload-img" accept="image/*">
                    </div>

                    <!-- Product Name -->
                    <div class="add-product__form-group">
                        <label for="product-name">Product Name:</label>
                        <input type="text" name="name" id="product-name" placeholder="Enter product name" required>
                    </div>

                    <!-- Product Type -->
                    <div class="add-product__form-group">
                        <label for="product-type">Product Type:</label>
                        <select name="type" id="product-type" required>
                            <option value="" disabled selected>Select product type</option>
                            <option value="sneaker">Sneaker</option>
                            <option value="formal">Formal Shoes</option>
                            <option value="sandals">Sandals</option>
                            <option value="boots">Boots</option>
                        </select>
                    </div>

                    <!-- Product Price -->
                    <div class="add-product__form-group">
                        <label for="product-price">Price (USD):</label>
                        <input type="number" min="0" name="price" id="product-price" placeholder="Enter product price"
                            required>
                    </div>

                    <!-- Product Size -->
                    <div class="add-product__form-group">
                        <label for="product-size">Size:</label>
                        <input list="size-options" name="size" id="product-size" placeholder="Enter or select size"
                            required />
                        <datalist id="size-options">
                            <option value="36"></option>
                            <option value="37"></option>
                            <option value="38"></option>
                            <option value="39"></option>
                            <option value="40"></option>
                            <option value="41"></option>
                            <option value="42"></option>
                        </datalist>
                    </div>

                    <div class="add-product__form-group">
                        <label for="product-stock">Stock:</label>
                        <input type="number" min="0" name="stock" id="product-stock" placeholder="Enter stock product"
                            required>
                    </div>

                    <!-- Submit Button -->
                    <div class="add-product__form-group">
                        <label for="add-show" type="submit" class="add-product__submit-btn">Add Product</label>
                    </div>
                </div>

            </div>

            <!-- Edit Product Modal -->
            <input type="checkbox" id="product-modal" class="product-edit-toggle" hidden>
            <div class="product-edit-modal">
                <label for="product-modal" class="overlay"></label>
                <div class="modal-content">
                    <label for="product-modal" class="close-btn">X</label>
                    <h3>Edit Product: Nike Air Max</h3>
                    <form>
                        <!-- Product Image -->
                        <div class="add-product__form-group">
                            <label for="upload-img"><div>
                                <p style="display: inline-block;"> Product Image:</p>
                                <button  class="delete-img-btn">Delete Image</button>
                            </div></label>
                            <input type="file" name="img" id="upload-img" accept="image/*">
                        </div>
                        <label>
                            Product Name:
                            <input type="text" value="Nike Air Max">
                        </label>
                        <label>
                            Price:
                            <input type="number" min="0" value="120000">
                        </label>
                        <label>
                            Category:
                            <select>
                                <option value="sneaker" selected>Sneaker</option>
                                <option value="running">Running</option>
                                <option value="casual">Casual</option>
                                <!-- <option value="casual">New type</option> -->
                            </select>
                        </label>
                        <label>
                            Stock:
                            <input type="number" placeholder="Current stock: 1000" min="0" step="1">
                        </label>
                        <!-- <label class="switch">
                            Active
                            <input type="checkbox">
                            <span class="slider"></span>
                        </label> -->
                        <!-- Buttons -->
                        <div class="modal-actions">
                            <button type="submit" class="save-btn">Save</button>
                            <label for="confirm-delete" class="delete-btn">Delete</label>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Confirmation Modal -->
            <input type="checkbox" id="confirm-delete" class="confirm-delete-toggle" hidden>
            <div class="confirm-delete-modal">
                <label for="confirm-delete" class="overlay"></label>
                <div class="modal-content">
                    <h3>Are you sure you want to delete this product?</h3>
                    <div class="actions">
                        <label for="confirm-delete" class="cancel-btn">Cancel</label>
                        <label for="confirm-delete" class="confirm-btn">Confirm</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>