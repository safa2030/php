<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

include("insert.php");

// إضافة المنتج
if (isset($_POST['upload'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $image_name = $_FILES['images']['name'];
    $image_tmp = $_FILES['images']['tmp_name'];

    $path = "images/" . $image_name;

    move_uploaded_file($image_tmp, $path);

    $insert = "INSERT INTO prod (name, price, image, category)
               VALUES ('$name', '$price', '$path', '$category')";

    mysqli_query($con, $insert);

    header("Location: product.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إضافة منتج</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #c9b6ff, #6f42c1);
    font-family: 'Tajawal';
}

.box {
    width: 420px;
    background: white;
    padding: 30px;
    border-radius: 20px;
    margin: 80px auto;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

h3 {
    text-align: center;
    margin-bottom: 20px;
}

.btn-add {
    background: #6f42c1;
    color: white;
    border-radius: 10px;
}

.btn-add:hover {
    background: #5a35a0;
}

.preview {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 10px;
    display: none;
}
</style>
</head>

<body>

<div class="box">

<h3>➕ إضافة منتج جديد</h3>

<form method="post" enctype="multipart/form-data">

    <input type="text" name="name" class="form-control mb-3" placeholder="اسم المنتج" required>

    <input type="number" name="price" class="form-control mb-3" placeholder="السعر" required>

    <!-- التصنيف ✔️ -->
    <select name="category" class="form-control mb-3" required>
        <option value="">اختر التصنيف</option>
        <option value="phones">📱 جوالات</option>
        <option value="chargers">🔌 شواحن</option>
        <option value="flash">💾 فلاشات</option>
    </select>

    <!-- معاينة الصورة -->
    <img id="preview" class="preview">

    <input type="file" name="images" class="form-control mb-3" onchange="previewImage(event)" required>

    <button name="upload" class="btn btn-add w-100">رفع المنتج</button>

</form>

<br>

<a href="product.php" class="btn btn-outline-dark w-100">⬅ رجوع للوحة الأدمن</a>

</div>

<script>
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var img = document.getElementById('preview');
        img.src = reader.result;
        img.style.display = "block";
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>