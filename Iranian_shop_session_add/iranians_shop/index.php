<?php
include 'header.php';
include 'db.php';

$sql = "SELECT * FROM Products";
$result = mysqli_query($conn, $sql);
?>

<div class="form-box">
<h2>محصولات</h2>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_array($result)) {
        echo "<hr>";
        echo "نام: " . $row['name'] . "<br>";
        echo "قیمت: " . $row['price'] . "<br>";
        echo "توضیحات: " . $row['description'] . "<br>";
    }
} else {
    echo "محصولی ثبت نشده است";
}
?>

</div>

<?php include 'footer.php'; ?>