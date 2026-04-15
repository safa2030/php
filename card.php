<?php

// استدعاء ملف الاتصال بقاعدة البيانات
include('insert.php');

// التحقق إذا تم إرسال المنتجات من النموذج
if(isset($_POST['products'])){

    // مصفوفة تحتوي على IDs المنتجات المختارة
    $products = $_POST['products'];

    // مصفوفة تحتوي على الكميات لكل منتج
    $qty = $_POST['qty'];

    // المرور على كل منتج تم اختياره
    foreach($products as $id){

        // جلب بيانات المنتج من جدول المنتجات (prod) حسب الـ ID
        $result = mysqli_query($con, "SELECT * FROM prod WHERE id=$id");

        // تحويل النتيجة إلى مصفوفة
        $row = mysqli_fetch_array($result);

        // استخراج اسم المنتج
        $name = $row['name'];

        // استخراج السعر
        $price = $row['price'];

        // جلب الكمية الخاصة بهذا المنتج من الفورم
        $quantity = $qty[$id];

        // إدخال المنتج إلى جدول السلة (addcard)
        mysqli_query($con, "INSERT INTO addcard (name, price, quantity)
        VALUES ('$name', '$price', '$quantity')");
    }

    // بعد الإضافة يتم تحويل المستخدم لصفحة أخرى
    header("location:dell.php");

    // إيقاف تنفيذ الكود
    exit();
}
?>