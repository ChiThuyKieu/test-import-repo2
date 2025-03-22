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
    <link rel="stylesheet" href="/Admin/assest/styles/style_02_customer.css">
    <link rel="stylesheet" href="/Admin/assest/responsive/01_mobile_tablet_responsive.css">
    <link rel="stylesheet" href="/Admin/assest/responsive/customer_responsive.css">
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
            <!-- <img src="/Admin/assest/images/icon/admin_icon.png" alt="admin_icon">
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
                        <img src=" ../assest/images/icon/product_icon.png" alt="product_icon">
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
                        <img src=" ../assest/images/icon/product_icon.png" alt="product_icon">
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
            <div class="detail">
                <div class="detail__items">
                    <img class="grid-item-1" src="/Admin/assest/images/customer_page/customer.png" alt="Total Revenue">
                    <p class="grid-item-2">Total Customer</p>
                    <p class="grid-item-3">10,995,456</p>
                </div>
                <div class="detail__items">
                    <img class="grid-item-1" src="/Admin/assest/images/customer_page/new-account.png"
                        alt="Total Customer">
                    <p class="grid-item-2">New Customer</p>
                    <p class="grid-item-3">1,582,624</p>
                </div>
                <div class="detail__items">
                    <img class="grid-item-1" src="/Admin/assest/images/customer_page/customer-review.png"
                        alt="Total Transaction">
                    <p class="grid-item-2">Verified Customer</p>
                    <p class="grid-item-3">1,789,109</p>
                </div>
                <div class="detail__items">
                    <img class="grid-item-1" src="/Admin/assest/images/customer_page/contact.png" alt="">
                    <p class="grid-item-2">Unverified Customer</p>
                    <p class="grid-item-3">195,456</p>
                </div>
            </div>
            <div class="toolbar">
                <div class="view-toggle">
                    <button><i class="fa-solid fa-table-cells"></i></button>
                    <button><i class="fa-solid fa-list"></i></button>
                </div>
                <input type="text" class="search-bar" placeholder="Search...">
                <select class="filter-dropdown">
                    <option value="all">Show: All Customers</option>
                    <option value="active">Show: Active Customers</option>
                    <option value="inactive">Show: Inactive Customers</option>
                    <option value="vip">Show: VIP Customers</option>
                    <option value="new">Show: New Customers</option>
                </select>
                
                <select class="sort-dropdown">
                    <option value="default">Sort by: Default</option>
                    <option value="name-asc">Sort by: Name (A-Z)</option>
                    <option value="name-desc">Sort by: Name (Z-A)</option>
                    <option value="recent-orders">Sort by: Recent Orders</option>
                    <option value="total-orders">Sort by: Total Orders</option>
                </select>

                <label class="add-btn" for="add-customer-show">New Customer</label>
            </div>

            <div class="list-customer">
                <div class="header-detail">
                    <input type="checkbox" class="header-item"></input>
                    <div class="header-item">Customer</div>
                    <div class="header-item">Email</div>
                    <div class="header-item">Phone Number</div>
                    <div class="header-item">Location</div>
                    <div class="header-item">Status</div>
                </div>
                <ul>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/naruto.webp" alt="Naruto Uzumaki">
                                <p class="child">Naruto Uzumaki</p>
                                <p class="child">naruto@konoha.com</p>
                                <p class="child">(+81) 123-456-7890</p>
                                <p class="child">Hokage, Japan</p>
                                <p class="child online-status">Online</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/conan.webp" alt="Sasuke Uchiha">
                                <p class="child">Sasuke Uchiha</p>
                                <p class="child">sasuke@uchiha.com</p>
                                <p class="child">(+81) 987-654-3210</p>
                                <p class="child">Mangekyou, Sharingan </p>
                                <p class="child online-status">Online</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/de_orochimaru.webp" alt="Orochimaru">
                                <p class="child">Orochimaru</p>
                                <p class="child">orochimaru@sound.com</p>
                                <p class="child">(+81) 444-555-6666</p>
                                <p class="child">Otogakure, NewYork</p>
                                <p class="child blocked-status">Blocked</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/hinata.webp" alt="Hinata Hyuga">
                                <p class="child">Hinata Hyuga</p>
                                <p class="child">hinata@hyuga.com</p>
                                <p class="child">(+10) 222-333-4444</p>
                                <p class="child">Naruto, la nhat</p>
                                <p class="child online-status">Online</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/yahiko.webp" alt="Sakura Haruno">
                                <p class="child">Sakura Haruno</p>
                                <p class="child">sakura@konoha.com</p>
                                <p class="child">(+22) 555-666-7777</p>
                                <p class="child">Simp, SaSuKe </p>
                                <p class="child offline-status">Offline</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/hinata_neji.webp" alt="Neji Hyuga">
                                <p class="child">Neji Hyuga</p>
                                <p class="child">neji@hyuga.com</p>
                                <p class="child">(+1) 666-777-8888</p>
                                <p class="child">damGioBenCon, Campuchia</p>
                                <p class="child offline-status">Offline</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/jiraija.webp" alt="Jiraiya">
                                <p class="child">Jiraiya</p>
                                <p class="child">jiraiya@konoha.com</p>
                                <p class="child">(+83) 111-222-3333</p>
                                <p class="child">chillGuy, Mianma</p>
                                <p class="child offline-status">Offline</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/junade.webp" alt="Tsunade">
                                <p class="child">Tsunade</p>
                                <p class="child">tsunade@konoha.com</p>
                                <p class="child">(+81) 777-888-9999</p>
                                <p class="child">labubu, Turkey</p>
                                <p class="child online-status">Online</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/kakashi.webp" alt="Kakashi Hatake">
                                <p class="child">Kakashi Hatake</p>
                                <p class="child">kakashi@konoha.com</p>
                                <p class="child">(+13) 999-888-7777</p>
                                <p class="child">BangKoc, ThaiLand</p>
                                <p class="child online-status">Online</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/kushina.webp" alt="Kushina Uzumaki">
                                <p class="child">Kushina Uzumaki</p>
                                <p class="child">kushina@uzumaki.com</p>
                                <p class="child">(+51) 888-999-0000</p>
                                <p class="child">Uzushiogakure, Japan</p>
                                <p class="child offline-status">Offline</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/naruto.webp" alt="Naruto Uzumaki">
                                <p class="child">Naruto Uzumaki</p>
                                <p class="child">naruto@konoha.com</p>
                                <p class="child">(+81) 123-456-7890</p>
                                <p class="child">Hokage, Japan</p>
                                <p class="child online-status">Online</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/conan.webp" alt="Sasuke Uchiha">
                                <p class="child">Sasuke Uchiha</p>
                                <p class="child">sasuke@uchiha.com</p>
                                <p class="child">(+81) 987-654-3210</p>
                                <p class="child">Mangekyou, Sharingan </p>
                                <p class="child online-status">Online</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/de_orochimaru.webp" alt="Orochimaru">
                                <p class="child">Orochimaru</p>
                                <p class="child">orochimaru@sound.com</p>
                                <p class="child">(+81) 444-555-6666</p>
                                <p class="child">Otogakure, NewYork</p>
                                <p class="child blocked-status">Blocked</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/hinata.webp" alt="Hinata Hyuga">
                                <p class="child">Hinata Hyuga</p>
                                <p class="child">hinata@hyuga.com</p>
                                <p class="child">(+10) 222-333-4444</p>
                                <p class="child">Naruto, la nhat</p>
                                <p class="child online-status">Online</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/yahiko.webp" alt="Sakura Haruno">
                                <p class="child">Sakura Haruno</p>
                                <p class="child">sakura@konoha.com</p>
                                <p class="child">(+22) 555-666-7777</p>
                                <p class="child">Simp, SaSuKe </p>
                                <p class="child offline-status">Offline</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/hinata_neji.webp" alt="Neji Hyuga">
                                <p class="child">Neji Hyuga</p>
                                <p class="child">neji@hyuga.com</p>
                                <p class="child">(+1) 666-777-8888</p>
                                <p class="child">damGioBenCon, Campuchia</p>
                                <p class="child offline-status">Offline</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/jiraija.webp" alt="Jiraiya">
                                <p class="child">Jiraiya</p>
                                <p class="child">jiraiya@konoha.com</p>
                                <p class="child">(+83) 111-222-3333</p>
                                <p class="child">chillGuy, Mianma</p>
                                <p class="child offline-status">Offline</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/junade.webp" alt="Tsunade">
                                <p class="child">Tsunade</p>
                                <p class="child">tsunade@konoha.com</p>
                                <p class="child">(+81) 777-888-9999</p>
                                <p class="child">labubu, Turkey</p>
                                <p class="child online-status">Online</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/kakashi.webp" alt="Kakashi Hatake">
                                <p class="child">Kakashi Hatake</p>
                                <p class="child">kakashi@konoha.com</p>
                                <p class="child">(+13) 999-888-7777</p>
                                <p class="child">BangKoc, ThaiLand</p>
                                <p class="child online-status">Online</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/kushina.webp" alt="Kushina Uzumaki">
                                <p class="child">Kushina Uzumaki</p>
                                <p class="child">kushina@uzumaki.com</p>
                                <p class="child">(+51) 888-999-0000</p>
                                <p class="child">Uzushiogakure, Japan</p>
                                <p class="child offline-status">Offline</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/hinata_neji.webp" alt="Neji Hyuga">
                                <p class="child">Neji Hyuga</p>
                                <p class="child">neji@hyuga.com</p>
                                <p class="child">(+1) 666-777-8888</p>
                                <p class="child">damGioBenCon, Campuchia</p>
                                <p class="child offline-status">Offline</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/jiraija.webp" alt="Jiraiya">
                                <p class="child">Jiraiya</p>
                                <p class="child">jiraiya@konoha.com</p>
                                <p class="child">(+83) 111-222-3333</p>
                                <p class="child">chillGuy, Mianma</p>
                                <p class="child offline-status">Offline</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/junade.webp" alt="Tsunade">
                                <p class="child">Tsunade</p>
                                <p class="child">tsunade@konoha.com</p>
                                <p class="child">(+81) 777-888-9999</p>
                                <p class="child">labubu, Turkey</p>
                                <p class="child online-status">Online</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/hinata_neji.webp" alt="Neji Hyuga">
                                <p class="child">Neji Hyuga</p>
                                <p class="child">neji@hyuga.com</p>
                                <p class="child">(+1) 666-777-8888</p>
                                <p class="child">damGioBenCon, Campuchia</p>
                                <p class="child offline-status">Offline</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/jiraija.webp" alt="Jiraiya">
                                <p class="child">Jiraiya</p>
                                <p class="child">jiraiya@konoha.com</p>
                                <p class="child">(+83) 111-222-3333</p>
                                <p class="child">chillGuy, Mianma</p>
                                <p class="child offline-status">Offline</p>
                            </div>
                        </label>
                    </li>
                    <li class="items">
                        <label for="select-items">
                            <div class="items__detail">
                                <input type="checkbox" name="check" id="check_each">
                                <img src="/Admin/assest/images/naruto_avt/junade.webp" alt="Tsunade">
                                <p class="child">Tsunade</p>
                                <p class="child">tsunade@konoha.com</p>
                                <p class="child">(+81) 777-888-9999</p>
                                <p class="child">labubu, Turkey</p>
                                <p class="child online-status">Online</p>
                            </div>
                        </label>
                    </li>
                </ul>
            </div>
            <!-- pagination -->
            <!-- <div class="center-pagination">
                <div class="pagination">
                    <a href="2_customer.html">&lt;</a>
                    <a href="2_customer.html" class="active-page">1</a>
                    <a href="sub_pages/page2_cus.html">2</a>
                    <a href="sub_pages/page3_cus.html">3</a>
                    <a href="sub_pages/page4_cus.html">4</a>
                    <a href="sub_pages/page5_cus.html">5</a>
                    <a href="sub_pages/page2_cus.html">></a>
                </div>
            </div> -->
<!--------------------------------------------MODAL----------------------------------------------------------------->
            <!-- add customer modal -->
            <div class="show">
                <input type="checkbox" name="" id="add-customer-show" class="add-customer-show" hidden>
                <label for="add-customer-show" class="overlay-addCustomer"></label>
                <div class="add-customer">
                    <label for="add-customer-show" class="close-btn-modal">X</label>
                    <h2>Add New Customer</h2>
                    <!-- Customer Avt -->
                    <div class="add-customer__form-group">
                        <label for="upload-img">Customer avatar:</label>
                        <input type="file" name="img" id="upload-img" accept="image/*">
                    </div>

                    <!-- Customer Name -->
                    <div class="add-customer__form-group">
                        <label for="customer-name">Customer Name:</label>
                        <input type="text" name="customer-name" id="customer-name" placeholder="Enter customer name"
                               required>
                    </div>

                    <!-- Customer Email -->
                    <div class="add-customer__form-group">
                        <label for="customer-email">Email:</label>
                        <input type="email" name="customer-email" id="customer-email"
                               placeholder="Enter email address" required>
                    </div>

                    <!-- Customer Phone -->
                    <div class="add-customer__form-group">
                        <label for="customer-phone">Phone Number:</label>
                        <input type="tel" name="customer-phone" id="customer-phone" placeholder="Enter phone number"
                               required>
                    </div>

                    <!-- Customer Address -->
                    <div class="add-customer__form-group">
                        <label for="customer-address">Address:</label>
                        <textarea name="customer-address" id="customer-address" placeholder="Enter address" rows="3"
                                  required></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="add-customer__form-group">
                        <label for="add-customer-show" type="submit" class="add-customer__submit-btn">Add
                            Customer</label>
                    </div>
                </div>
            </div>
            <!-- show infor -->
            <div class="show">
                <input class="select-items" type="checkbox" name="" id="select-items" hidden>
                <label for="select-items" class="overlay-customer"></label>
                <div class="detail-customer">
                    <label for="select-items" class="close-btn-modal">X</label>
                    <h2>Customer Details</h2>
                    <div class="customer-info">
                        <p><strong>Name:</strong> Naruto Uzumaki</p>
                        <p><strong>Email:</strong> naruto@konoha.com</p>
                        <p><strong>Phone:</strong> (+81) 123-456-7890</p>
                        <p><strong>Location:</strong> Hokage, Japan</p>
                        <p><strong>Status:</strong> <span class="online-status">Online</span></p>
                    </div>

                    <div class="customer-actions">
                        <label for="edit-modal" class="action-button edit-button">Edit</label>
                        <label for="warning-block-modal" class="action-button block-button">Block</label>
                        <!-- <button class="action-button delete-button">Delete</button> -->
                        <label for="message-notify" class="action-button notify-button">Notify</label>
                    </div>
                </div>
            </div>

            <!-- Edit Modal -->
            <input class="edit-modal-toggle" type="checkbox" id="edit-modal" hidden>
            <div class="edit-modal">
                <label for="edit-modal" class="overlay-edit"></label>
                <div class="modal-content">
                    <h2>Edit Customer</h2>
                    <div class="modal-actions">
                        <label for="edit-modal" class="action-button reset-password-btn">Reset Password</label>
                    </div>
                </div>
            </div>

            <!-- Warning Block Modal -->
            <input class="warning-block-toggle" type="checkbox" id="warning-block-modal" hidden>
            <div class="warning-block-modal">
                <label for="warning-block-modal" class="overlay-warning"></label>
                <div class="modal-content">
                    <h2>Block Customer</h2>
                    <p>Are you sure you want to block this customer?</p>
                    <div class="modal-actions">
                        <label for="warning-block-modal" class="action-button cancel-btn">Cancel</label>
                        <label for="warning-block-modal" class="action-button confirm-block-btn">Confirm</label>
                    </div>
                </div>
            </div>

            <!-- Notify Customer Modal -->
            <input class="message-notify-toggle" type="checkbox" id="message-notify" hidden>
            <div class="message-notify-modal">
                <label for="message-notify" class="overlay-notify"></label>
                <div class="modal-content">
                    <h2>Send Notification</h2>
                    <p>Write your message to notify the customer:</p>
                    <form>
                        <textarea name="notification-message" placeholder="Enter your message here..." rows="5"
                            required></textarea>
                        <div class="modal-actions">
                            <label for="message-notify" class="action-button cancel-btn">Cancel</label>
                            <button type="submit" class="action-button send-btn">Send</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</body>

</html>