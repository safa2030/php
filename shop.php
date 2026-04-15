<?php
session_start();
include('insert.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// 🔥 فلترة التصنيفات
$cat = $_GET['cat'] ?? '';

if ($cat != '') {
    $result = mysqli_query($con, "SELECT * FROM prod WHERE category='$cat'");
} else {
    $result = mysqli_query($con, "SELECT * FROM prod");
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>المتجر</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f5f5f5;
    font-family:tahoma;
}

.navbar{
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.product-card{
    border:none;
    border-radius:15px;
    overflow:hidden;
    transition:0.3s;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    background:white;
}

.product-card:hover{
    transform:translateY(-5px);
}

.product-card img{
    height:200px;
    object-fit:cover;
}

.price{
    color:#6f42c1;
    font-weight:bold;
}

.select-box{
    transform:scale(1.2);
    margin-left:8px;
}

.btn-buy{
    background:#6f42c1;
    color:white;
    border-radius:10px;
    padding:10px 30px;
}

.btn-buy:hover{
    background:#5a35a0;
}

/* أزرار الفلترة */
.filters a{
    margin:5px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">🛍️ المتجر</span>
    <a href="dell.php" class="btn btn-warning">🛒 السلة</a>
</nav>

<div class="container mt-4">

<h3 class="text-center mb-3">✨ جميع المنتجات</h3>

<!-- 🔥 الفلاتر -->
<div class="text-center filters mb-4">
    <a href="shop.php" class="btn btn-dark">الكل</a>
    <a href="shop.php?cat=phones" class="btn btn-primary">📱 جوالات</a>
    <a href="shop.php?cat=chargers" class="btn btn-success">🔌 شواحن</a>
    <a href="shop.php?cat=flash" class="btn btn-warning">💾 فلاشات</a>
</div>

<!-- 🛒 فورم السلة -->
<form action="card.php" method="post">

<div class="row">

<?php while ($row = mysqli_fetch_array($result)) { ?>

<div class="col-md-3 col-sm-6 mb-4">

<div class="card product-card">

<img src="<?php echo $row['image']; ?>" class="card-img-top">

<div class="card-body text-center">

<h5><?php echo $row['name']; ?></h5>

<p class="price"><?php echo $row['price']; ?> $</p>

<!-- اختيار المنتج -->
<div class="mb-2">
    <input type="checkbox" class="select-box"
           name="products[]"
           value="<?php echo $row['id']; ?>">
    اختيار
</div>

<!-- الكمية -->
<input type="number"
       name="qty[<?php echo $row['id']; ?>]"
       value="1"
       min="1"
       class="form-control text-center">

</div>

</div>

</div>

<?php } ?>

</div>

<!-- زر الإضافة للسلة -->
<div class="text-center mt-4">
    <button class="btn btn-buy btn-lg">
        🛒 إضافة المنتجات المحددة
    </button>
</div>

</form>

</div>

</body>
</html>