<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// التحقق من وجود معرف العنصر
if (isset($_GET['item_id'])) {
    // التحقق من وجود معرف المستخدم في الجلسة
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['message'] = "يرجى تسجيل الدخول أولاً";
        header("Location: " . BASE_URL . "/pages/login.php");
        exit();
    }
    
    $item_id = intval($_GET['item_id']);
    $user_id = $_SESSION['user_id'];
    
    // التحقق من أن العنصر ينتمي للمستخدم الحالي
    $check_item = "SELECT * FROM cart_items WHERE item_id = $item_id AND user_id = $user_id";
    $result = $conn->query($check_item);
    
    if ($result->num_rows > 0) {
        // حذف العنصر من السلة
        $delete_query = "DELETE FROM cart_items WHERE item_id = $item_id AND user_id = $user_id";
        
        if ($conn->query($delete_query) === TRUE) {
            $_SESSION['message'] = "تم حذف المنتج من السلة بنجاح";
        } else {
            $_SESSION['message'] = "حدث خطأ أثناء حذف المنتج من السلة: " . $conn->error;
        }
    } else {
        $_SESSION['message'] = "العنصر غير موجود في سلتك";
    }
} else {
    $_SESSION['message'] = "معرف العنصر غير محدد";
}

// إعادة التوجيه إلى صفحة السلة
header("Location: " . BASE_URL . "/pages/card.php");
exit();
?>
