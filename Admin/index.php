<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Form</title>

    <!-- favicon -->
    <link rel="apple-touch-icon" sizes="57x57" href="../favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="../favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="../favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="../favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="../favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="../favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="../favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="../favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="../favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="../favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../favicon/favicon-16x16.png">
    <link rel="manifest" href="../favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="../favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <link rel="preload" href="assets/fonts/stylesheet.css" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/styles/reset.css">
    <link rel="stylesheet" href="assets/styles/login.css">
</head>

<body>
    <div class="split">
        <div class="split__left">
            <img src="assets/images/login_page/login1.png" alt="Image 1" class="shoe shoe1">
            <img src="assets/images/login_page/login2.png" alt="Image 2" class="shoe shoe2">
            <img src="assets/images/login_page/login3.png" alt="Image 3" class="shoe shoe3">
            <img src="assets/images/login_page/login4.png" alt="Image 4" class="shoe shoe4">
            <img src="assets/images/login_page/login5.png" alt="Image 5" class="shoe shoe5">
        </div>

        <div class="split__right">
            <div class="split__center">
                <img class="split__icon" src="assets/images/login_page/login_admin_icon.png" />
                <h1 class="split__title">Hello Admin!</h1>
                <form class="form" method="post" action="includes/login.php">
                    <div class="form__input-box">
                        <input id="username" class="form__input" type="text" required autocomplete="off" name="name" />
                        <span class="form__label">Name</span>
                    </div>
                    <div class="form__input-box">
                        <input id="password" class="form__input" type="password" required name="password" />
                        <span class="form__label">Password</span>
                    </div>
                    <div class="remember-forgot">
                        <div class="remember">
                            <input type="checkbox" name="remember" id="remember">
                            <label for="remember">Remember me</label>
                        </div>
                        <div class="forgot">
                            <a href="#!">Forgot password</a>
                        </div>
                    </div>
                    <div class="form__input-box">
                        <input class="form__button" type="submit" name="login" value="Log in" />
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>