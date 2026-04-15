<?php
// بدء الجلسة (Session) لتخزين بيانات المستخدم بعد تسجيل الدخول
session_start();

// الاتصال بقاعدة البيانات (السيرفر، المستخدم، كلمة المرور، اسم قاعدة البيانات)
$con = mysqli_connect("localhost","root","","online");

// التحقق إذا فشل الاتصال
if (!$con) {
    die("فشل الاتصال"); // إيقاف البرنامج إذا لم يتم الاتصال
}

// التحقق إذا تم إرسال النموذج (عند الضغط على زر "دخول")
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // أخذ اسم المستخدم من النموذج
    $username = $_POST['username'];

    // أخذ كلمة المرور من النموذج
    $password = $_POST['password'];

    // تنفيذ استعلام لجلب بيانات المستخدم من قاعدة البيانات حسب اسم المستخدم
    $result = mysqli_query($con, "SELECT * FROM users WHERE username='$username'");

    // جلب البيانات في مصفوفة
    $user = mysqli_fetch_array($result);

    // التحقق إذا المستخدم موجود وكلمة المرور صحيحة
    if ($user && $password == $user['password']) {

        // تخزين اسم المستخدم في الجلسة
        $_SESSION['username'] = $user['username'];

        // تخزين نوع المستخدم (admin أو user)
        $_SESSION['role'] = $user['role'];

        // إذا كان المستخدم أدمن
        if ($user['role'] == 'admin') {
            header("Location: dashboard.php"); // تحويله لصفحة الإدارة
        } else {
            header("Location: shop.php"); // تحويله لصفحة المستخدم
        }

        exit(); // إيقاف تنفيذ الكود بعد التحويل

    } else {
        // في حالة البيانات غير صحيحة
        $error = "بيانات غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول</title>

<!-- استدعاء Bootstrap لتنسيق الصفحة -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* تنسيق خلفية الصفحة */
body {
    background: linear-gradient(135deg, #c9b6ff, #6f42c1);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Tajawal', sans-serif;
}

/* صندوق تسجيل الدخول */
.login-box {
    background: white;
    padding: 35px;
    border-radius: 20px;
    width: 350px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* تنسيق أيقونات الإدخال */
.input-group-text {
    background: #6f42c1;
    color: white;
    border: none;
}

/* تنسيق الحقول */
.form-control {
    border-radius: 10px;
}

/* زر تسجيل الدخول */
.btn-custom {
    background: #6f42c1;
    color: white;
    border-radius: 10px;
    transition: 0.3s;
}

/* عند المرور على الزر */
.btn-custom:hover {
    background: #5a35a0;
}

/* زر إنشاء حساب */
a.btn-outline-dark {
    border-color: #6f42c1;
    color: #6f42c1;
}

a.btn-outline-dark:hover {
    background: #6f42c1;
    color: white;
}
</style>
</head>

<body>

<!-- صندوق تسجيل الدخول -->
<div class="login-box text-center">

    <h3>🔐 تسجيل الدخول</h3>

    <!-- نموذج تسجيل الدخول -->
    <form method="post">

        <!-- حقل اسم المستخدم -->
        <div class="input-group mb-3">
            <span class="input-group-text">👤</span>
            <input type="text" name="username" class="form-control" placeholder="اسم المستخدم" required>
        </div>

        <!-- حقل كلمة المرور -->
        <div class="input-group mb-3">
            <span class="input-group-text">🔑</span>

            <!-- إدخال كلمة المرور -->
            <input type="password" id="password" name="password" class="form-control" placeholder="كلمة المرور" required>

            <!-- زر إظهار/إخفاء كلمة المرور -->
            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">👁</button>
        </div>

        <!-- خيار تذكرني -->
        <div class="form-check text-end mb-3">
            <input class="form-check-input" type="checkbox" name="remember">
            <label class="form-check-label">تذكرني</label>
        </div>

        <!-- زر الدخول -->
        <button type="submit" class="btn btn-custom w-100">دخول</button>

    </form>

    <!-- عرض رسالة الخطأ إذا وجدت -->
    <?php if (isset($error)) { ?>
        <div class="alert alert-danger mt-3">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <hr>

    <!-- رابط إنشاء حساب جديد -->
    <p>ليس لديك حساب؟</p>
    <a href="register.php" class="btn btn-outline-dark w-100">إنشاء حساب جديد</a>

</div>

<script>
// دالة لإظهار أو إخفاء كلمة المرور
function togglePassword() {
    var pass = document.getElementById("password");

    // إذا كانت مخفية نحولها لنص، وإذا نص نرجعها مخفية
    pass.type = (pass.type === "password") ? "text" : "password";
}
</script>

</body>
</html>