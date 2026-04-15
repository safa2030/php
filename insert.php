<?php
$con = mysqli_connect("localhost","root","","online");

if (!$con) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

if (isset($_POST['upload'])) {
    $NAME = $_POST['name'];
$PRICE = $_POST['price'];
$CATEGORY = $_POST['category'];

    $image_name = $_FILES['images']['name'];
    $image_location = $_FILES['images']['tmp_name'];

    // مكان حفظ الصورة
    $image_up = "images/".$image_name;

    move_uploaded_file($image_location, $image_up);

    // تخزين المسار الصحيح
   $insert = "INSERT INTO prod (name, price, image, category)
VALUES ('$NAME', '$PRICE', '$image_name', '$CATEGORY')";
    mysqli_query($con, $insert);
}
?>