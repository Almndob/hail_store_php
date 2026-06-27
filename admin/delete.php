<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// التحقق من تسجيل دخول المشرف
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// التحقق من وجود معرف المنتج
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['message'] = "معرف المنتج غير محدد";
    header("Location: index.php");
    exit();
}

$product_id = intval($_GET['id']);

// التحقق من وجود المنتج
$check_product = "SELECT * FROM products WHERE product_id = $product_id";
$result = $conn->query($check_product);

if ($result->num_rows == 0) {
    $_SESSION['message'] = "المنتج غير موجود";
    header("Location: index.php");
    exit();
}

// حذف المنتج من قاعدة البيانات
$delete_query = "DELETE FROM products WHERE product_id = $product_id";

if ($conn->query($delete_query) === TRUE) {
    $_SESSION['message'] = "تم حذف المنتج بنجاح";
} else {
    $_SESSION['message'] = "حدث خطأ أثناء حذف المنتج: " . $conn->error;
}

// إعادة التوجيه إلى صفحة إدارة المنتجات
header("Location: index.php");
exit();
?>
