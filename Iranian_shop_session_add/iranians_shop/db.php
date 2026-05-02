<?php
$conn = mysqli_connect("localhost", "root", "", "iranians_shop");

if (!$conn) {
    die("خطا در اتصال: " . mysqli_connect_error());
}
?>