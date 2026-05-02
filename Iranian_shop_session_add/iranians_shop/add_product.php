<?php
session_start();

// چک کردن لاگین بودن کاربر
if(!isset($_SESSION['state_login']) || $_SESSION['state_login'] !== true) {
    header("Location: login.php");
    exit;
}

include 'header.php';
include 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (
        isset($name) && !empty($name) &&
        isset($price) && !empty($price)
    ) {

        $sql = "INSERT INTO Products (name,price,description)
                VALUES ('$name','$price','$description')";

        if (mysqli_query($conn, $sql)) {
            $message = "!محصول با موفقیت ثبت شد";
        } else {
            $message = "خطا: " . mysqli_error($conn);
        }

    } else {
        $message = "!نام و قیمت را وارد کنید";
    }
}
?>

<div class="form-box">
    <h2>افزودن محصول</h2>
    <?php if($message) echo "<p class='message'>$message</p>"; ?>

    <form method="post">
        <input type="text" name="name" placeholder="نام محصول">
        <input type="text" name="price" placeholder="قیمت">
        <textarea name="description" placeholder="توضیحات"></textarea>
        <input type="submit" value="ثبت">
    </form>
</div>

<?php include 'footer.php'; ?>