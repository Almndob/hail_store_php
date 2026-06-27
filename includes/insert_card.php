<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// التحقق من وجود بيانات النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // التحقق من وجود معرف المستخدم في الجلسة بشكل صارم
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        $_SESSION['message'] = "يرجى تسجيل الدخول أولاً";
        // حفظ مسار العودة في الجلسة
        $_SESSION['redirect_after_login'] = BASE_URL . "/pages/products.php";
        header("Location: " . BASE_URL . "/pages/login.php");
        exit();
    }
    
    // الحصول على بيانات المنتج والكمية
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    $user_id = $_SESSION['user_id'];
    
    // التحقق من صحة البيانات
    if ($product_id <= 0 || $quantity <= 0) {
        $_SESSION['message'] = "بيانات غير صالحة";
        header("Location: " . BASE_URL . "/pages/products.php");
        exit();
    }
    
    // التحقق من وجود المنتج في قاعدة البيانات
    $check_product = "SELECT * FROM products WHERE product_id = $product_id";
    $result = $conn->query($check_product);
    
    if ($result->num_rows == 0) {
        $_SESSION['message'] = "المنتج غير موجود";
        header("Location: " . BASE_URL . "/pages/products.php");
        exit();
    }
    
    // التحقق مما إذا كان المنتج موجوداً بالفعل في سلة المستخدم
    $check_cart = "SELECT * FROM cart_items WHERE user_id = $user_id AND product_id = $product_id";
    $cart_result = $conn->query($check_cart);
    
    if ($cart_result->num_rows > 0) {
        // تحديث الكمية إذا كان المنتج موجوداً بالفعل
        $cart_item = $cart_result->fetch_assoc();
        $new_quantity = $cart_item['quantity'] + $quantity;
        
        $update_cart = "UPDATE cart_items SET quantity = $new_quantity WHERE item_id = {$cart_item['item_id']}";
        
        if ($conn->query($update_cart) === TRUE) {
            $_SESSION['message'] = "تم تحديث الكمية في السلة بنجاح";
        } else {
            $_SESSION['message'] = "حدث خطأ أثناء تحديث السلة: " . $conn->error;
        }
    } else {
        // إضافة المنتج إلى السلة إذا لم يكن موجوداً
        $insert_cart = "INSERT INTO cart_items (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
        
        if ($conn->query($insert_cart) === TRUE) {
            $_SESSION['message'] = "تمت إضافة المنتج إلى السلة بنجاح";
        } else {
            $_SESSION['message'] = "حدث خطأ أثناء إضافة المنتج إلى السلة: " . $conn->error;
        }
    }
    
    // إعادة التوجيه إلى صفحة المنتجات
    header("Location: " . BASE_URL . "/pages/products.php");
    exit();
} else {
    // إعادة التوجيه إذا تم الوصول إلى الملف مباشرة
    header("Location: " . BASE_URL . "/pages/products.php");
    exit();
}
?>
