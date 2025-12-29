<?php
// بيانات الاتصال بقاعدة البيانات
$host = "localhost";
$username = "root";
$password = ""; // في XAMPP يكون فارغاً افتراضياً
$dbname = "ai_filter_db"; // تأكد أن هذا هو نفس الاسم الذي أنشأته في phpMyAdmin

// إنشاء الاتصال
$conn = mysqli_connect($host, $username, $password, $dbname);

// التحقق من الاتصال
if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

// ضبط الترميز ليدعم اللغة العربية بشكل صحيح
mysqli_set_charset($conn, "utf8");
?>