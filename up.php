<?php
// تأكد من وجود اتصال بقاعدة البيانات ($con) هنا
// مثال:
$con = mysqli_connect("localhost","root","","online");

if (!$con) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

if (isset($_POST['update'])) {
    $ID = $_POST['id'];
    
    
    $NAME = $_POST['name'];
    $PRICE = $_POST['price'];
    $IMAGE = $_FILES['images']['tmp_name'];
    $image_name = $_FILES['images']['name'];
    $image_location = $_FILES['images']['tmp_name'];
    $image_up = "../php/images/".$image_name;
    $id = $_POST['id'];
    
    if (move_uploaded_file($image_location, $image_up)) {
        // تحميل الملف بنجاح
        $update = "UPDATE prod SET name=?, price=?, image=? WHERE id=?";
        $stmt = mysqli_prepare($con, $update);
        mysqli_stmt_bind_param($stmt, "sssi", $NAME, $PRICE, $image_up, $id);
        if (mysqli_stmt_execute($stmt)) {
            if (mysqli_affected_rows($con) > 0) {
                echo "<script>alert('تم تحديث المنتج بنجاح')</script>";
            } else {
                echo "<script>alert('لم يتم تحديث المنتج، ربما لم تتغير البيانات')</script>";
            }
        } else {
            echo "<script>alert('حدث خطأ أثناء حفظ البيانات في قاعدة البيانات: ".mysqli_error($con)."')</script>";
        }
    } else {
        echo "<script>alert('فشل تحميل الصورة، لم يتم رفع المنتج')</script>";
    }
    


}

