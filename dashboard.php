<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

include("insert.php");

$page = $_GET['page'] ?? 'home';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    font-family:'Tajawal';
    background:#f4f4f4;
}

/* Sidebar */
.sidebar{
    width:220px;
    height:100vh;
    position:fixed;
    right:0;
    top:0;
    background:#6f42c1;
    padding-top:20px;
}

.sidebar a{
    display:block;
    color:white;
    padding:15px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#5a35a0;
}

/* Content */
.content{
    margin-right:230px;
    padding:20px;
}

/* Card */
.card-custom{
    border-top:5px solid #6f42c1;
    border-radius:15px;
    padding:20px;
    background:white;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
<h5 class="text-center text-white">👨‍💼 الأدمن</h5>

<a href="dashboard.php?page=home">🏠 الرئيسية</a>
<a href="dashboard.php?page=add">➕ إضافة منتج</a>
<a href="stats.php">📊 الإحصائيات</a>
</div>

<!-- CONTENT -->
<div class="content">

<?php

/* ================= HOME ================= */
if ($page == "home") {

    $res = mysqli_query($con,"SELECT * FROM prod");

    echo "<h3>📦 المنتجات</h3><hr>";

    echo "<table class='table table-bordered text-center'>
    <tr>
        <th>الصورة</th>
        <th>الاسم</th>
        <th>السعر</th>
        <th>التحكم</th>
    </tr>";

    while ($row = mysqli_fetch_array($res)) {

        echo "<tr>
        <td><img src='{$row['image']}' width='80'></td>
        <td>{$row['name']}</td>
        <td>{$row['price']} $</td>
        <td>
            <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm'>حذف</a>
            <a href='update.php?id={$row['id']}' class='btn btn-primary btn-sm'>تعديل</a>
        </td>
        </tr>";
    }

    echo "</table>";
}


/* ================= ADD PRODUCT ================= */
elseif ($page == "add") {
?>

<h3 style="color:#6f42c1;font-weight:bold;">➕ إضافة منتج جديد</h3>
<hr>

<div class="card-custom">

<form method="post" enctype="multipart/form-data">

<label>اسم المنتج</label>
<input type="text" name="name" class="form-control mb-3" required>

<label>السعر</label>
<input type="number" name="price" class="form-control mb-3" required>

<label>التصنيف</label>
<select name="category" class="form-control mb-3" required>
    <option value="phones">📱 جوالات</option>
    <option value="chargers">🔌 شواحن</option>
    <option value="flash">💾 فلاشات</option>
</select>

<label>الصورة</label>
<input type="file" name="images" class="form-control mb-3" required>

<button name="upload" class="btn btn-primary w-100" style="background:#6f42c1;border:none;">
➕ إضافة المنتج
</button>

</form>

</div>

<?php
}

/* ================= INSERT PRODUCT ================= */
if (isset($_POST['upload'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $img = $_FILES['images']['name'];
    $tmp = $_FILES['images']['tmp_name'];

    move_uploaded_file($tmp, "images/".$img);

    mysqli_query($con,
    "INSERT INTO prod (name,price,image,category)
     VALUES ('$name','$price','images/$img','$category')");

    echo "<div class='alert alert-success mt-3 text-center'>
    ✅ تم إضافة المنتج بنجاح
    </div>";
}

?>

</div>

</body>
</html>