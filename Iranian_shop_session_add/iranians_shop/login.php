<?php
session_start();
include 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {

        $password = md5($password);
        $sql = "SELECT * FROM Users WHERE username='$username' AND password='$password'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {

            $user = mysqli_fetch_array($result);

            // ========== بخش Session ==========
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['state_login'] = true;  // این خط خیلی مهمه
            // =================================

            header("Location: index.php");
            exit;

        } else {
            $message = "!نام کاربری یا رمز عبور اشتباه است";
        }

    } else {
        $message = "!لطفاً همه فیلدها را پر کنید";
    }
}
?>

<?php include 'header.php'; ?>

<div class="form-box">
    <h2>ورود به سایت</h2>
    <?php if($message) echo "<p class='message'>$message</p>"; ?>

    <form method="post" action="">
        <input type="text" name="username" placeholder="نام کاربری" required>
        <input type="password" name="password" placeholder="رمز عبور" required>
        <input type="submit" value="ورود">
    </form>
</div>

<?php include 'footer.php'; ?>