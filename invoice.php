<?php

// استدعاء الاتصال بقاعدة البيانات
include("insert.php");

// أخذ رقم الطلب من الرابط (GET) وتحويله لرقم صحيح للحماية
$id = intval($_GET['id']);

// جلب بيانات الطلب من جدول orders
$order = mysqli_fetch_array(
    mysqli_query($con, "SELECT * FROM orders WHERE id=$id")
);

// جلب جميع المنتجات الخاصة بهذا الطلب من جدول order_items
$items = mysqli_query(
    $con, "SELECT * FROM order_items WHERE order_id=$id"
);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<!-- ترميز لدعم العربية -->
<meta charset="UTF-8">

<!-- عنوان الصفحة -->
<title>فاتورة</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* خلفية الصفحة */
body{
    background: linear-gradient(135deg, #c9b6ff, #6f42c1);
    font-family: 'Tajawal', sans-serif;
}

/* صندوق الفاتورة */
.invoice-box{
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* عنوان الفاتورة */
.title{
    color:#6f42c1;
    font-weight:bold;
}

/* رأس الجدول */
.table th{
    background:#6f42c1;
    color:white;
}

/* المجموع */
.total{
    font-size:20px;
    font-weight:bold;
    color:#8e44ad;
}

/* زر الطباعة */
.btn-print{
    background:#6f42c1;
    color:white;
    border-radius:10px;
}

/* تأثير hover */
.btn-print:hover{
    background:#5a35a0;
}
</style>

</head>

<body>

<div class="container mt-5">

<!-- صندوق الفاتورة -->
<div class="invoice-box">

<!-- عنوان الفاتورة + التاريخ -->
<div class="d-flex justify-content-between mb-4">

    <!-- عرض رقم الطلب -->
    <h3 class="title">🧾 فاتورة رقم #<?php echo $id; ?></h3>

    <!-- عرض تاريخ اليوم -->
    <span><?php echo date("Y-m-d"); ?></span>
</div>

<!-- جدول المنتجات -->
<table class="table table-bordered text-center">

<thead>
<tr>
<th>المنتج</th>
<th>السعر</th>
<th>الكمية</th>
<th>الإجمالي</th>
</tr>
</thead>

<tbody>

<!-- حلقة لعرض كل منتج في الطلب -->
<?php while($row = mysqli_fetch_array($items)){ ?>
<tr>

<!-- اسم المنتج -->
<td><?php echo $row['name']; ?></td>

<!-- السعر -->
<td><?php echo $row['price']; ?> ريال</td>

<!-- الكمية -->
<td><?php echo $row['quantity']; ?></td>

<!-- الإجمالي (السعر × الكمية) -->
<td><?php echo $row['price'] * $row['quantity']; ?> ريال</td>

</tr>
<?php } ?>

</tbody>

</table>

<!-- عرض المجموع الكلي -->
<div class="text-end total">
💰 المجموع الكلي: <?php echo $order['total']; ?> ريال
</div>

<hr>

<!-- أزرار التحكم -->
<div class="d-flex justify-content-between mt-3">

<!-- زر طباعة الفاتورة -->
<button onclick="window.print()" class="btn btn-print">
🖨️ طباعة
</button>

<!-- الرجوع للمتجر -->
<a href="shop.php" class="btn btn-print">
🔙 الرجوع للمتجر
</a>

</div>

</div>

</div>

</body>
</html>