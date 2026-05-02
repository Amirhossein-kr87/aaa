<?php
include 'header.php';
include 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (
        isset($first_name) && !empty($first_name) &&
        isset($last_name) && !empty($last_name) &&
        isset($username) && !empty($username) &&
        isset($email) && !empty($email) &&
        isset($password) && !empty($password) &&
        isset($confirm_password) && !empty($confirm_password)
    ) {

        if ($password != $confirm_password) {
            $message = "!رمز عبور و تکرار آن مطابقت ندارند";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "!ایمیل معتبر نیست";
        } else {

            $password = md5($password);

            $sql = "INSERT INTO Users (first_name,last_name,username,email,password)
                    VALUES ('$first_name','$last_name','$username','$email','$password')";

            if (mysqli_query($conn, $sql)) {
                $message = "!ثبت نام با موفقیت انجام شد";
            } else {
                $message = "خطا: " . mysqli_error($conn);
            }
        }

    } else {
        $message = "!لطفاً همه فیلدها را پر کنید";
    }
}
?>

<div class="form-box">
    <h2>ثبت نام</h2>
    <?php if($message) echo "<p class='message'>$message</p>"; ?>
    <form method="post" action="">
        <input type="text" name="first_name" placeholder="نام">
        <input type="text" name="last_name" placeholder="نام خانوادگی">
        <input type="text" name="username" placeholder="نام کاربری">
        <input type="email" name="email" placeholder="ایمیل">
        <input type="password" name="password" placeholder="رمز عبور">
        <input type="password" name="confirm_password" placeholder="تکرار رمز عبور" >
        <input type="submit" value="ثبت نام">
    </form>
</div>

<?php include 'footer.php'; ?>