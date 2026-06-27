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

// التحقق من وجود بيانات النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // الحصول على بيانات المنتج
    $name = sanitize($_POST['name']);
    $price = floatval($_POST['price']);
    $description = sanitize($_POST['description']);
    
    // التحقق من صحة البيانات
    if (empty($name) || $price <= 0) {
        $_SESSION['message'] = "يرجى إدخال اسم المنتج والسعر بشكل صحيح";
        header("Location: index.php");
        exit();
    }
    
    // معالجة الصورة إذا تم تحميلها
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../images/products/";
        
        // إنشاء المجلد إذا لم يكن موجوداً
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        // إنشاء اسم فريد للملف
        $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $file_name = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $file_name;
        
        // التحقق من نوع الملف
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array(strtolower($file_extension), $allowed_types)) {
            $_SESSION['message'] = "يسمح فقط بملفات الصور (JPG, JPEG, PNG, GIF)";
            header("Location: index.php");
            exit();
        }
        
        // نقل الملف المؤقت إلى المجلد المستهدف
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = "images/products/" . $file_name;
        } else {
            $_SESSION['message'] = "حدث خطأ أثناء تحميل الصورة";
            header("Location: index.php");
            exit();
        }
    }
    
    // إدراج المنتج في قاعدة البيانات
    $sql = "INSERT INTO products (name, price, description, image) VALUES ('$name', $price, '$description', '$image_path')";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "تمت إضافة المنتج بنجاح";
    } else {
        $_SESSION['message'] = "حدث خطأ أثناء إضافة المنتج: " . $conn->error;
    }
    
    // إعادة التوجيه إلى صفحة إدارة المنتجات
    header("Location: index.php");
    exit();
} else {
    // إعادة التوجيه إذا تم الوصول إلى الملف مباشرة
    header("Location: index.php");
    exit();
}
?>
