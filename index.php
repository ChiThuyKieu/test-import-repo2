<?php
    include_once('User/config.php');


//     echo '<pre>';
// print_r($_SESSION);
// echo '</pre>';
    $id = isset($_SESSION['id']) ? $_SESSION['id'] : "";
    // echo $_SESSION['image_url'];
    // if (!empty($id)) {
    //     $query = $conn->query("SELECT * FROM users u JOIN customers c ON u.id = c.id WHERE u.id = '$id'");
        
    //     if ($query && $query->num_rows > 0) {
    //         $row = $query->fetch_assoc();
            
    //         $_SESSION['image_url'] = (!empty($row['image_url'])) ? $row['image_url'] : "/User/IMG_VID/icon/user.png";
            
    //     }
        
    // }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="home_reponsive.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HSH Store</title>

    <link rel="apple-touch-icon" sizes="57x57" href="favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon/favicon-16x16.png">
    <link rel="manifest" href="favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="../favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">


</head>

<body>
    <!-- Mobile & Tablet -->
    <div class="mobile-header">
        <input type="checkbox" name="" id="menu-checkbox" class="menu-checkbox" hidden>
        <label for="menu-checkbox" class="menu-overlay"></label>
        <div class="menu-drawer">
            <a href="index.html"><img src="User/IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>

            <div class="option">
                <div class="item"><a href="User/product-sales/sales(no user).html">SALE</a></div>
                <div class="item"><a href="User/product-newproduct/newproduct_1(no user).html">NEW PRODUCT</a></div>
                <div class="item">
                    <ul>
                        BRAND
                        <li><a href="User/product-adidas/adidas_1(no user).html">ADIDAS</a></li>
                        <li><a href="User/product-nike/nike_1(no user).html">NIKE</a></li>
                        <li><a href="User/product-yeezy/yeezy(no user).html">YEEZY</a></li>
                        <li><a href="User/product-vans/vans(no user).html">VANS</a></li>
                        <li><a href="User/product-balenciaga/balen(no user).html">BALENCIAGA</a></li>
                    </ul>
                </div>
                <div class="item"><a href="User/product-male/male_1(no user).html">MALE</a></div>
                <div class="item"><a href="User/product-female/female_1(no user).html">FEMALE</a></div>
            </div>
        </div>
    </div>

    <!-- PC -->
    <div class="box_top">
        <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
    </div>

    <div>
        <a href="index.html"><img class="logo_position" src="User/IMG_VID/LOGO/LOGO.PNG" alt="Logo"></a>
        <div class="arrange_textbox">
            <!-- <p>SALES</p>
            <p>NEW PRODUCT</p>
            <p>BRAND</p>
            <p>MALE</p>
            <p>FEMALE</p> -->
            <ul class="menu">
                <li><a href="User/product-sales/sales(no user).html">SALES</a></li>
                <li><a href="User/product-newproduct/newproduct_1(no user).html">NEW PRODUCT</a></li>
                <li>
                    <a href="#!">BRAND</a>
                    <ul class="sub-menu">
                        <ul>
                            <li><a href="User/product-adidas/adidas_1(no user).html">ADIDAS</a></li>
                            <li><a href="User/product-nike/nike_1(no user).html">NIKE</a></li>
                            <li><a href="User/product-yeezy/yeezy(no user).html">YEEZY</a></li>
                            <li><a href="User/product-vans/vans(no user).html">VANS</a></li>
                            <li><a href="User/product-balenciaga/balen(no user).html">BALENCIAGA</a></li>
                        </ul>
                    </ul>
                </li>
                <li><a href="User/product-male/male_1(no user).html">MALE</a></li>
                <li><a href="User/product-female/female_1(no user).html">FEMALE</a></li>
            </ul>
        </div>
        <form action="User/product-result_of_searching/result_1(no user).html">
            <div class="searchbox_wrapper">
                <input type="text" class="searchbox" placeholder="SEARCH">
                <img class="search-icon" src="User/IMG_VID/icon/search.png" alt="search icon">
            </div>
        </form>
        <a href="User/bag_page/bag(no user).html"><img class="bag_position" src="User/IMG_VID/icon/gio_hang.png" alt="bag"></a>
        
        <?php
            if($id == NULL){?>
                <a href="User/signin_page/signin.php" style="text-decoration: none;">
                <p class="signin_button">SIGN IN</p>
                <img class="user_position" src="User/IMG_VID/icon/user.png" alt="user_img">
            </a> <?php
            } else { ?>
                    <a href="User/userpage/userpage.php">
                        <p class="user_name"><?= $_SESSION['username'] ?></p>
                        <?php
                            if($_SESSION['image_url'] == NULL || $_SESSION['image_url'] == ""){
                                ?><img class="user_position" src="User/IMG_VID/icon/user2.png" alt="user_img"><?php
                            }
                            else{
                                ?><img style="border-radius: 50%; border: 0.17vw solid#6b6b6b;"
                                    class="user_position" src="User/IMG_VID/<?= $_SESSION['image_url'] ?>" alt="user_img"><?php
                            }
                        ?>
                    </a>
             <?php }
        ?>

        <label for="menu-checkbox"><img class="option-mobile_position" src="User/IMG_VID/icon/baque.png"
                alt="option"></label>
    </div>

    <div class="box_top2">
        <p><u>25% OFF ON NEW PRODUCTS</u><br><b>BUY NOW!</b></p>
    </div>

    <video class="video" src="User/IMG_VID/VID/advertise.mov" autoplay loop muted></video>

    <p class="cms_text">COMMING SOON</p>

    <div>
        <img class="cms_img1" src="User/IMG_VID/IMG/1.jpeg" alt="comming soon img">
        <img class="cms_img2" src="User/IMG_VID/IMG/2.jpeg" alt="comming soon img">
        <div class="cms_box">
            <p><b>NMD HU CHINA EXCLUSIVE PACK</b></p>
        </div>
    </div>

    <p class="newproduct_text">NEW PRODUCT</p> <br>
    <div class="newproduct_box"></div>

    <div class="each_box">
        <a href="/User/eachshoes_page/eachshoe(no user).html">
            <figure tabindex="0">
                <img src="User/IMG_VID/SHOES/YEEZY/350 V2/BONE/yeezy-350-v2-bone-hq6316.jpg" alt="shoes_img">
                <figcaption>YEEZY BOOST 350 - BONE</figcaption>
            </figure>
        </a>
        <a href="/User/eachshoes_page/eachshoe(no user).html">
            <figure tabindex="0">
                <img src="User/IMG_VID/SHOES/YEEZY/350 V2/BLUE TINT/yeezy-350-v2-blue-tint-b37571-2.jpg"
                    alt="shoes_img">
                <figcaption>YEEZY BOOST 350 - BLUE TINT</figcaption>
            </figure>
        </a>
        <a href="/User/eachshoes_page/eachshoe(no user).html">
            <figure tabindex="0">
                <img src="User/IMG_VID/SHOES/YEEZY/350 V2/SLATE/yeezy-350-v2-slate-hp7870.jpg" alt="shoes_img">
                <figcaption>YEEZY BOOST 350 - SLATE</figcaption>
            </figure>
        </a>
        <a href="/User/eachshoes_page/eachshoe(no user).html">
            <figure tabindex="0">
                <img src="User/IMG_VID/SHOES/YEEZY/350 V2/ONYX/yeezy-350-v2-onyx-hq4540.jpg" alt="shoes_img">
                <figcaption>YEEZY BOOST 350 - ONYX</figcaption>
            </figure>
        </a>
        <a href="/User/eachshoes_page/eachshoe(no user).html">
            <figure tabindex="0">
                <img src="User/IMG_VID/SHOES/YEEZY/700/STATIC/yeezy-700-static-ef2829.jpg" alt="shoes_img">
                <figcaption>YEEZY BOOST 700 - STATIC</figcaption>
            </figure>
        </a>
        <a href="/User/eachshoes_page/eachshoe(no user).html">
            <figure tabindex="0">
                <img src="User/IMG_VID/SHOES/YEEZY/700/OG WAVE RUNNER/8204fc024834c74466a6ed55eedfa8a5.jpeg"
                    alt="shoes_img">
                <figcaption>YEEZY BOOST 700 - OG WAVE RUNNER</figcaption>
            </figure>
        </a>
        <a href="/User/eachshoes_page/eachshoe(no user).html">
            <figure tabindex="0">
                <img src="User/IMG_VID/SHOES/YEEZY/700/ENFLAME AMBER/yeezy-700-enflame-amber-gw0297-3.jpg"
                    alt="shoes_img">
                <figcaption>YEEZY BOOST 700 - ENFLAME AMBER</figcaption>
            </figure>
        </a>
        <a href="/User/eachshoes_page/eachshoe(no user).html">
            <figure tabindex="0">
                <img src="User/IMG_VID/SHOES/YEEZY/700/WASH ORGANE/yeezy-700-wash-orange-gw0296.jpg" alt="shoes_img">
                <figcaption>YEEZY BOOST 700 - WASH ORGANE</figcaption>
            </figure>
        </a>
        <a href="/User/eachshoes_page/eachshoe(no user).html">
            <figure tabindex="0">
                <img src="User/IMG_VID/SHOES/ADIDAS/Ultra Boost/21 - CORE BLACK/adidas-ultra-boost-21-core-black-fy0378-fy0402.jpg"
                    alt="shoes_img">
                <figcaption>Ultra Boost 21 - CORE BLACK</figcaption>
            </figure>
        </a>
        <a href="/User/eachshoes_page/eachshoe(no user).html">
            <figure tabindex="0">
                <img src="User/IMG_VID/SHOES/ADIDAS/Ultra Boost/5.0 DNA - CORE BLACK/adidas-ultra-boost-5-0-dna-core-black-gv8746.jpg"
                    alt="shoes_img">
                <figcaption>Ultra Boost 5.0 DNA - CORE BLACK</figcaption>
            </figure>
        </a>
        <a href="/User/eachshoes_page/eachshoe(no user).html">
            <figure tabindex="0">
                <img src="User/IMG_VID/SHOES/ADIDAS/Ultra Boost/MTL - BLACK GOLD/adidas-ultra-boost-mtl-black-gold-eg8102.jpg"
                    alt="shoes_img">
                <figcaption>Ultra Boost MTL - BLACK GOLD</figcaption>
            </figure>
        </a>
        <a href="/User/eachshoes_page/eachshoe(no user).html">
            <figure tabindex="0">
                <img src="User/IMG_VID/SHOES/ADIDAS/Ultra Boost/21 COLD.RDY - ALL BLACK/adidas-ultra-boost-21-all-black-fz2762.jpg"
                    alt="shoes_img">
                <figcaption>Ultra Boost 21 COLD.RDY - ALL BLACK</figcaption>
            </figure>
        </a>
        <a href="User/product-newproduct/newproduct_1(no user).html">
            <div class="seemore_button"><u>SEE MORE</u></div>
        </a>
    </div>

    <div class="signup_table">
        <p><span class="title"><b>SIGN UP NOW</b></span><br>TO RECEIVE MORE OFFERS!</p>
        <form action="/User/signup_page/signup.html" method="get">
            <input type="text" class="infor_box in1" placeholder="NAME" required>
            <input type="email" class="infor_box in2" placeholder="EMAIL" required>
            <input type="password" class="infor_box in3" placeholder="PASSWORD" required>
            <button type="submit" style="border: none;" class="signup_button">SIGN UP</button>
        </form>
        <!-- Liên kết đến trang đăng nhập -->
        <a href="/User/signin_page/signin.html"><u>Already have an account</u></a>
    </div>

    </div>
    <div>
        <img class="option_img"
            src="User/IMG_VID/IMG/adidas-human-race-ac7361-chinh-hang-tphcm-king-shoes-sneaker-real-shop-tan-binh-8.jpg"
            alt="img">
        <a href="User/all-shoes_page/page1(no user).html">
            <div class="option_button box1">ALL PRODUCT</div>
        </a>
        <a href="User/product-sales/sales(no user).html">
            <div class="option_button box2">ON SALE</div>
        </a>
        <a href="User/product-limited/limited(no user).html">
            <div class="option_button box3">LIMITED</div>
        </a>
        <a href="User/product-male/male_1(no user).html">
            <div class="option_button box4">MALE</div>
        </a>
        <a href="User/product-female/female_1(no user).html">
            <div class="option_button box5">FEMALE</div>
        </a>

    </div>

    <div class="option_bottom">
        <div class="text_bottom">
            <div class="text1">
                <span>BRAND</span>
                <a href="User/product-adidas/adidas_1(no user).html">
                    <p>ADIDAS</p>
                </a>
                <a href="User/product-nike/nike_1(no user).html">
                    <p>NIKE</p>
                </a>
                <a href="User/product-yeezy/yeezy(no user).html">
                    <p>YEEZY</p>
                </a>
                <a href="User/product-vans/vans(no user).html">
                    <p>VANS</p>
                </a>
                <a href="User/product-balenciaga/balen(no user).html">
                    <p>BALENCIAGA</p>
                </a>

            </div>

            <div class="text2">
                <span>ABOUT US</span>
                <a href="User/overview_page/overview(no user).html">
                    <p>OVERVIEW</p>
                </a>
                <a href="User/history_page/history(no user).html">
                    <p>HISTORY</p>
                </a>
                <a href="User/founder_page/founder(no user).html">
                    <p>FOUNDERS</p>
                </a>
                <a href="User/objective_page/objective(no user).html">
                    <p>OBJECTIVES</p>
                </a>
            </div>

            <div class="text3">
                <span>HELP</span>
                <a href="User/objective_page/objective(no user).html">
                    <p>PAY</p>
                </a>
                <a href="User/objective_page/objective(no user).html">
                    <p>DELIVERY</p>
                </a>
                <a href="User/objective_page/objective(no user).html">
                    <p>RETURN</p>
                </a>
            </div>

            <div class="text4">
                <span>CONTACT US</span>
                <a href="User/objective_page/objective(no user).html">
                    <p>HOTLINE</p>
                </a>
                <a href="User/objective_page/objective(no user).html">
                    <p>FACEBOOK</p>
                </a>
                <a href="User/objective_page/objective(no user).html">
                    <p>INSTAGRAM</p>
                </a>
            </div>
        </div>

    </div>

    <div class="copyright">
        <p>© 2024 HSH STORE</p>
    </div>



</body>

</html>