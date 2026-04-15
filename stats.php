<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

include("insert.php");

$type = $_GET['type'] ?? '';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الإحصائيات</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg, #6f42c1, #4b2d8a);
    font-family: 'Tajawal', sans-serif;
}


/* صندوق المحتوى */
.box{
    background:white;
    padding:25px;
    border-radius:20px;
    margin-top:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    border-top:5px solid #6f42c1;
}

/* عنوان */
.title{
    color:white;
    text-align:center;
    margin-top:20px;
    font-weight:bold;
}

/* أزرار الفلترة */
.btn-filter{
    background:white;
    color:#6f42c1;
    border-radius:10px;
    font-weight:bold;
    margin:5px;
    transition:0.3s;
}

.btn-filter:hover{
    background:#6f42c1;
    color:white;
}

/* كروت */
.card-item{
    background:#f8f7ff;
    border-left:5px solid #6f42c1;
    padding:15px;
    border-radius:12px;
    margin-bottom:10px;
    transition:0.3s;
}

.card-item:hover{
    transform:translateX(-5px);
}

/* نصوص */
.card-item span{
    color:#6f42c1;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="container">

<h3 class="title">📊 لوحة الإحصائيات</h3>

<!-- الأزرار -->
<div class="text-center mt-3">

<a href="stats.php?type=users" class="btn btn-filter">👤 المستخدمين</a>
<a href="stats.php?type=products" class="btn btn-filter">📦 المنتجات</a>
<a href="stats.php?type=orders" class="btn btn-filter">🧾 الطلبات</a>

</div>

<div class="box">

<?php

// المستخدمين
if ($type == "users") {

    $res = mysqli_query($con, "SELECT * FROM users");

    echo "<h5 class='mb-3'>👤 المستخدمين</h5>";

    while ($row = mysqli_fetch_array($res)) {
        echo "
        <div class='card-item'>
            👤 <span>{$row['username']}</span>
            <br>
            🔑 الدور: {$row['role']}
        </div>";
    }
}

// المنتجات
elseif ($type == "products") {

    $res = mysqli_query($con, "SELECT * FROM prod");

    echo "<h5 class='mb-3'>📦 المنتجات</h5>";

    while ($row = mysqli_fetch_array($res)) {
        echo "
        <div class='card-item'>
            📦 <span>{$row['name']}</span>
            <br>
            💰 السعر: {$row['price']} $
        </div>";
    }
}

// الطلبات
elseif ($type == "orders") {

    $res = mysqli_query($con, "SELECT * FROM orders");

    echo "<h5 class='mb-3'>🧾 الطلبات</h5>";

    while ($row = mysqli_fetch_array($res)) {
        echo "
        <div class='card-item'>
            🧾 طلب رقم <span>{$row['id']}</span>
            <br>
            💰 المجموع: {$row['total']} $
        </div>";
    }
}

// الصفحة الرئيسية
else {
    echo "<h5 class='text-center'>👆 اختر نوع البيانات من الأعلى</h5>";
}
?>

</div>

<br>

<div class="text-center">
<a href="dashboard.php" class="btn btn-dark">⬅ رجوع للداشبورد</a>
</div>

</div>

</body>
</html> 