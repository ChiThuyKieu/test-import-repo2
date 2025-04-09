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
    <link rel="stylesheet" href="/sgu-coursework-web/Admin/assest/styles/style_01_overview.css">
    <link rel="stylesheet" href="/sgu-coursework-web/Admin/assest/responsive/01_mobile_tablet_responsive.css">
    <link rel="stylesheet" href="/sgu-coursework-web/Admin/assest/responsive/overview_responsive.css">
    <!-- <link rel="stylesheet" href="/Admin/assest/styles/snow.css"> -->
</head>

<body>
    <!-- <div id="snow-container"></div>

    <script>
        const snowContainer = document.getElementById("snow-container");
        const snowflakeCount = 50; // Số lượng bông tuyết

        for (let i = 0; i < snowflakeCount; i++) {
            const snowflake = document.createElement("div");
            snowflake.className = "snowflake";
            snowflake.textContent = "🖕"; // Biểu tượng tuyết
            snowflake.style.left = Math.random() * 100 + "vw"; // Vị trí ngang ngẫu nhiên
            snowflake.style.animationDuration = Math.random() * 5 + 3 + "s"; // Thời gian rơi
            snowflake.style.animationDelay = Math.random() * 5 + "s"; // Độ trễ
            snowflake.style.fontSize = Math.random() * 20 + 10 + "px"; // Kích thước
            snowContainer.appendChild(snowflake);
        }
    </script> -->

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
                <img src="/sgu-coursework-web/Admin/assest/images/logo/LOGO WHITE BACKGROUND.PNG" alt="logo">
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
                            <li><a href="sub_pages/1_1_profile.php">Profile</a></li>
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
                            <li><a href="sub_pages//1_1_profile.php">Profile</a></li>
                            <li><a href="/sgu-coursework-web/Admin/index.php">Log out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="container__content">
            <div class="detail">
                <div class="detail__items">
                    <img class="grid-item-1" src="/sgu-coursework-web/Admin/assest/images/overview_page/revenue.png" alt="Total Revenue">
                    <p class="grid-item-2">Total Revenue</p>
                    <p class="grid-item-3">$10,995,456</p>
                    <img class="grid-item-4" src="/sgu-coursework-web/Admin/assest/images/overview_page/increase.png" alt="up">
                    <p class="grid-item-5">16%</p>
                    <p class="grid-item-6">last 7 days</p>
                </div>
                <div class="detail__items">
                    <img class="grid-item-1" src="/sgu-coursework-web/Admin/assest/images/overview_page/customer-review.png"
                        alt="Total Customer">
                    <p class="grid-item-2">Total Customer</p>
                    <p class="grid-item-3">122,582,624</p>
                    <img class="grid-item-4" src="/sgu-coursework-web/Admin/assest/images/overview_page/increase.png" alt="up">
                    <p class="grid-item-5">30%</p>
                    <p class="grid-item-6">last 7 days</p>
                </div>
                <div class="detail__items">
                    <img class="grid-item-1" src="/sgu-coursework-web/Admin/assest/images/overview_page/transaction.png"
                        alt="Total Transaction">
                    <p class="grid-item-2">Total Transaction</p>
                    <p class="grid-item-3">956,789,109</p>
                    <img class="grid-item-4" src="/sgu-coursework-web/Admin/assest/images/overview_page/increase.png" alt="up">
                    <p class="grid-item-5">26%</p>
                    <p class="grid-item-6">last 7 days</p>
                </div>
                <div class="detail__items">
                    <img class="grid-item-1" src="/sgu-coursework-web/Admin/assest/images/overview_page/products.png" alt="">
                    <p class="grid-item-2">Total Product</p>
                    <p class="grid-item-3">$92,895,456</p>
                    <img class="grid-item-4" src="/sgu-coursework-web/Admin/assest/images/overview_page/increase.png" alt="up">
                    <p class="grid-item-5">16%</p>
                    <p class="grid-item-6">last 7 days</p>
                </div>
            </div>
            <div class="chart">
                <div class="chart__items-1">
                    <iframe title="Revenue Growth (USD)" aria-label="Grouped Columns" id="datawrapper-chart-85HsH"
                        src="https://datawrapper.dwcdn.net/85HsH/6/" scrolling="no" frameborder="0"
                        style="width: 0; min-width: 100%; border: none;" height="400" data-external="1"></iframe>
                    <script type="text/javascript">!function () { "use strict"; window.addEventListener("message", (function (a) { if (void 0 !== a.data["datawrapper-height"]) { var e = document.querySelectorAll("iframe"); for (var t in a.data["datawrapper-height"]) for (var r = 0; r < e.length; r++)if (e[r].contentWindow === a.source) { var i = a.data["datawrapper-height"][t] + "px"; e[r].style.height = i } } })) }();
                    </script>
                </div>
                <div class="chart__items-3">
                    <iframe title="Top Transaction" aria-label="Table" id="datawrapper-chart-nFISj"
                        src="https://datawrapper.dwcdn.net/nFISj/2/" scrolling="no" frameborder="0"
                        style="width: 0; min-width: 100%; border: none;" height="442" data-external="1"></iframe>
                    <script type="text/javascript">!function () { "use strict"; window.addEventListener("message", (function (a) { if (void 0 !== a.data["datawrapper-height"]) { var e = document.querySelectorAll("iframe"); for (var t in a.data["datawrapper-height"]) for (var r = 0; r < e.length; r++)if (e[r].contentWindow === a.source) { var i = a.data["datawrapper-height"][t] + "px"; e[r].style.height = i } } })) }();
                    </script>
                </div>
                <div class="chart__items-2">
                    <iframe title="Customer Growth" aria-label="Map" id="datawrapper-chart-vDFBP"
                        src="https://datawrapper.dwcdn.net/vDFBP/2/" scrolling="no" frameborder="0"
                        style="width: 0; min-width: 100% !important; border: none;" height="553"
                        data-external="1"></iframe>
                    <script type="text/javascript">!function () { "use strict"; window.addEventListener("message", (function (a) { if (void 0 !== a.data["datawrapper-height"]) { var e = document.querySelectorAll("iframe"); for (var t in a.data["datawrapper-height"]) for (var r = 0; r < e.length; r++)if (e[r].contentWindow === a.source) { var i = a.data["datawrapper-height"][t] + "px"; e[r].style.height = i } } })) }();
                    </script>
                </div>
                <div class="chart__items-4">
                    <p>Top Product</p>
                    <p>Top 3 of the week based on total sold</p>
                    <figure class="product rank1">
                        <img class="rankicon" src="/sgu-coursework-web/Admin/assest/images/overview_page/badge_1.png" alt="top1">
                        <img src="/sgu-coursework-web/Admin/assest/images/overview_page/shoes1-removebg-preview.png" alt="shoes1">
                        <figcaption>JORDAN 1 MID POLLEN
                            BLACK</figcaption>
                    </figure>
                    <figure class="product rank2">
                        <img class="rankicon" src="/sgu-coursework-web/Admin/assest/images/overview_page/winner.png" alt="top1">
                        <img src="/sgu-coursework-web/Admin/assest/images/overview_page/shoes2-removebg-preview.png" alt="shoes2">
                        <figcaption>AIR MAX 97 SEAN
                            WOTHERSPOON</figcaption>
                    </figure>
                    <figure class="product rank3">
                        <img class="rankicon" src="/sgu-coursework-web/Admin/assest/images/overview_page/medal.png" alt="top1">
                        <img src="/sgu-coursework-web/Admin/assest/images/overview_page/shoes3-removebg-preview.png" alt="shoes3">
                        <figcaption>Ultra Boost 5 DNA CORE
                            BLACK</figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </div>
</body>

</html>