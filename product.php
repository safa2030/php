<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

include('insert.php');

// جلب المنتجات
$result = mysqli_query($con,"SELECT * FROM prod");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة الأدمن</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f5f5f5;
    font-family:'Tajawal';
}
.card{
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
.btn-add{
    background:#6f42c1;
    color:white;
}
.btn-add:hover{
    background:#5a35a0;
}
</style>
</head>

<body>

<div class="container mt-4">

<h3 class="text-center mb-4">👨‍💼 لوحة تحكم الأدمن</h3>

<!-- زر إضافة -->
<div class="text-center mb-3">
    <a href="safa.php" class="btn btn-add">➕ إضافة منتج</a>
</div>

<!-- زر الإحصائيات -->
<div class="text-center mb-4">
    <a href="stats.php" class="btn btn-dark">📊 عرض الإحصائيات</a>
</div>

<div class="row">

<?php while ($row = mysqli_fetch_array($result)) { ?>

<div class="col-md-3 mb-4">

<div class="card">

<img src="<?php echo $row['image']; ?>" height="200">

<div class="card-body text-center">

<h5><?php echo $row['name']; ?></h5>
<p><?php echo $row['price']; ?> $</p>

<a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">🗑 حذف</a>

<a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">✏ تعديل</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>