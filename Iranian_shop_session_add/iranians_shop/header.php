<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>فروشگاه ایرانیان</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="container">
        <h1 class="logo">فروشگاه ایرانیان</h1>
        <nav>
            <ul>
                <li><a href="index.php">صفحه اصلی</a></li>
                <?php if(isset($_SESSION['state_login']) && $_SESSION['state_login'] === true): ?>
                    <!-- کاربر وارد شده -->
                    <li style="color: green;">خوش آمدی <?php echo $_SESSION['username']; ?></li>
                    <li><a href="logout.php">خروج از سایت</a></li>
                <?php else: ?>
                    <!-- کاربر وارد نشده -->
                    <li><a href="register.php">عضویت در سایت</a></li>
                    <li><a href="login.php">ورود به سایت</a></li>
                <?php endif; ?>
                <li><a href="add_product.php">افزودن محصول</a></li>
            </ul>
        </nav>
    </div>
</header>
<main>