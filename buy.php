<?php

// استدعاء ملف الاتصال بقاعدة البيانات (وأي كود إضافي)
include("insert.php");

// جلب جميع المنتجات الموجودة في جدول السلة (addcard)
$res = mysqli_query($con, "SELECT * FROM addcard");

// متغير لحساب المجموع الكلي للطلب
$total = 0;

// مصفوفة لتخزين المنتجات مؤقتًا
$items = [];

// حلقة تمر على كل منتج في السلة
while($row = mysqli_fetch_array($res)){

    // تحويل السعر إلى رقم (float)
    $price = (float)$row['price'];

    // الكمية (حالياً ثابتة = 1 لأنك لم تضفها في قاعدة البيانات)
    $quantity = 1;

    // حساب سعر هذا المنتج (السعر × الكمية)
    $item_total = $price * $quantity;

    // إضافة سعر المنتج إلى المجموع الكلي
    $total += $item_total;

    // تخزين بيانات المنتج داخل المصفوفة
    $items[] = [
        'name' => $row['name'],      // اسم المنتج
        'price' => $price,           // السعر
        'quantity' => $quantity      // الكمية
    ];
}

// إدخال طلب جديد في جدول orders مع المجموع الكلي
mysqli_query($con, "INSERT INTO orders (total) VALUES ($total)");

// جلب رقم الطلب الذي تم إدخاله (Auto Increment ID)
$order_id = mysqli_insert_id($con);

// حلقة لإضافة تفاصيل كل منتج داخل جدول order_items
foreach($items as $item){

    mysqli_query($con, "INSERT INTO order_items (order_id, name, price, quantity)
    VALUES ($order_id, '{$item['name']}', '{$item['price']}', '{$item['quantity']}')");
}

// حذف جميع المنتجات من السلة بعد إتمام الطلب
mysqli_query($con, "DELETE FROM addcard");

// تحويل المستخدم إلى صفحة الفاتورة مع تمرير رقم الطلب في الرابط
header("Location: invoice.php?id=$order_id");

// إيقاف تنفيذ الكود
exit();

?>