<?php
include('insert.php');

$total = 0;
$items = [];

if(isset($_POST['products'])){
    $products = $_POST['products'];
    $qty = $_POST['qty'];

    foreach($products as $id){
        $result = mysqli_query($con, "SELECT * FROM addcard WHERE id=$id");
        $row = mysqli_fetch_array($result);

        $price = (float)$row['price'];
        $quantity = (int)$qty[$id];
        $item_total = $price * $quantity;

        $total += $item_total;

        $items[] = [
            'name' => $row['name'],
            'price' => $price,
            'quantity' => $quantity,
            'total' => $item_total
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>الدفع</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg, #c9b6ff, #6f42c1);
    font-family: 'Tajawal', sans-serif;
}

.card-box{
    background: #ffffff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.title{
    font-weight:bold;
    margin-bottom:20px;
    color:#6f42c1;
}

.item{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
}

.total-box{
    font-size:20px;
    font-weight:bold;
    margin-top:15px;
    color:#8e44ad;
}

.btn-pay{
    background:#6f42c1;
    color:white;
    border-radius:10px;
    transition:0.3s;
}

.btn-pay:hover{
    background:#5a35a0;
}

input{
    border-radius:10px !important;
    border:1px solid #ddd;
}
</style>
</head>

<body>

<div class="container mt-5">

<div class="row">

<!-- 🧾 ملخص الطلب -->
<div class="col-md-5">
<div class="card-box">

<h4 class="title">🧾 ملخص الطلب</h4>

<?php foreach($items as $item){ ?>
    <div class="item">
        <span><?php echo $item['name']; ?> × <?php echo $item['quantity']; ?></span>
        <span><?php echo $item['total']; ?> $</span>
    </div>
<?php } ?>

<hr>

<div class="total-box">
💰 الإجمالي: <?php echo $total; ?> $
</div>

</div>
</div>

<!-- 💳 الدفع -->
<div class="col-md-7">
<div class="card-box">

<h4 class="title">💳 بيانات الدفع</h4>

<form action="buy.php" method="post">

<div class="mb-3">
<label>👤 الاسم الكامل</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>💳 رقم البطاقة</label>
<input type="text" name="card" class="form-control" maxlength="16" required>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>📅 تاريخ الانتهاء</label>
<input type="text" class="form-control" placeholder="MM/YY" required>
</div>

<div class="col-md-6 mb-3">
<label>🔒 CVV</label>
<input type="text" class="form-control" maxlength="3" required>
</div>
</div>

<div class="mb-3">
<label>📍 العنوان</label>
<input type="text" name="address" class="form-control" required>
</div>

<button class="btn btn-pay w-100">
🚀 تأكيد الدفع
</button>

</form>

</div>
</div>

</div>

</div>

</body>
</html>