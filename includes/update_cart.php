<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// التحقق من وجود بيانات النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // التحقق من وجود معرف المستخدم في الجلسة
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['message'] = "يرجى تسجيل الدخول أولاً";
        header("Location: " . BASE_URL . "/pages/login.php");
        exit();
    }
    
    // الحصول على بيانات العنصر والكمية
    $item_id = isset($_POST['item_id']) ? intval($_POST['item_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    $user_id = $_SESSION['user_id'];
    
    // التحقق من صحة البيانات
    if ($item_id <= 0 || $quantity <= 0) {
        $_SESSION['message'] = "بيانات غير صالحة";
        header("Location: " . BASE_URL . "/pages/card.php");
        exit();
    }
    
    // التحقق من أن العنصر ينتمي للمستخدم الحالي
    $check_item = "SELECT * FROM cart_items WHERE item_id = $item_id AND user_id = $user_id";
    $result = $conn->query($check_item);
    
    if ($result->num_rows > 0) {
        // تحديث الكمية
        $update_query = "UPDATE cart_items SET quantity = $quantity WHERE item_id = $item_id AND user_id = $user_id";
        
        if ($conn->query($update_query) === TRUE) {
            $_SESSION['message'] = "تم تحديث الكمية بنجاح";
        } else {
            $_SESSION['message'] = "حدث خطأ أثناء تحديث الكمية: " . $conn->error;
        }
    } else {
        $_SESSION['message'] = "العنصر غير موجود في سلتك";
    }
} else {
    $_SESSION['message'] = "طريقة طلب غير صالحة";
}

// إعادة التوجيه إلى صفحة السلة
header("Location: " . BASE_URL . "/pages/card.php");
exit();
?>
