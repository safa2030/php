<?php

// استدعاء ملف الاتصال بقاعدة البيانات
include("insert.php");

// التحقق إذا تم الضغط على زر التسجيل
if(isset($_POST['register'])){

    // أخذ اسم المستخدم من الفورم
    $username = $_POST['username'];

    // أخذ كلمة المرور
    $password = $_POST['password'];

    // إدخال المستخدم الجديد في جدول users
    // role = user (مستخدم عادي)
    mysqli_query($con, "INSERT INTO users (username, password, role)
    VALUES ('$username', '$password', 'user')");

    // تحويل المستخدم إلى صفحة تسجيل الدخول
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<!-- تعريف الصفحة -->

<html lang="ar" dir="rtl">
<!-- لغة عربية واتجاه يمين -->

<head>

<!-- ترميز -->
<meta charset="UTF-8">

<!-- عنوان الصفحة -->
<title>تسجيل جديد</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* خلفية الصفحة */
body {
    background: linear-gradient(135deg, #8b4513, #d9a066);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* صندوق التسجيل */
.box {
    background: white;
    padding: 30px;
    border-radius: 20px;
    width: 350px;
}
</style>
</head>

<body>

<!-- صندوق التسجيل -->
<div class="box text-center">

    <!-- عنوان -->
    <h3>📝 تسجيل جديد</h3>

    <!-- نموذج التسجيل -->
    <form method="post">

        <!-- إدخال اسم المستخدم -->
        <input type="text" 
               name="username" 
               class="form-control mt-3" 
               placeholder="اسم المستخدم" 
               required>

        <!-- إدخال كلمة المرور -->
        <input type="password" 
               name="password" 
               class="form-control mt-3" 
               placeholder="كلمة المرور" 
               required>

        <!-- زر التسجيل -->
        <button name="register" class="btn btn-dark w-100 mt-3">
            تسجيل
        </button>

    </form>

    <!-- زر الرجوع -->
    <a href="login.php" class="btn btn-outline-secondary w-100 mt-2">
        رجوع
    </a>

</div>

</body>
</html>