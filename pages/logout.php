<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// تسجيل خروج المستخدم
$_SESSION = array();
session_destroy();

// إعادة التوجيه إلى صفحة تسجيل الدخول
header("Location: login.php");
exit();
?>
