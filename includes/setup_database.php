<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once 'config.php';

// إنشاء جداول قاعدة البيانات

// جدول المستخدمين
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100),
    phone_number VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

// جدول المنتجات
$sql_products = "CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) COMMENT 'Path to product image',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

// جدول عناصر السلة
$sql_cart_items = "CREATE TABLE IF NOT EXISTS cart_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

// جدول الطلبات
$sql_orders = "CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    delivery_address TEXT,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

// جدول عناصر الطلبات
$sql_order_items = "CREATE TABLE IF NOT EXISTS order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL COMMENT 'Price at the time of order',
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

// جدول المشرفين
$sql_admins = "CREATE TABLE IF NOT EXISTS admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

// تنفيذ استعلامات إنشاء الجداول
$tables = [
    'users' => $sql_users,
    'products' => $sql_products,
    'cart_items' => $sql_cart_items,
    'orders' => $sql_orders,
    'order_items' => $sql_order_items,
    'admins' => $sql_admins
];

$success = true;
$errors = [];

foreach ($tables as $table_name => $sql) {
    if ($conn->query($sql) === FALSE) {
        $success = false;
        $errors[] = "خطأ في إنشاء جدول $table_name: " . $conn->error;
    }
}

// إنشاء مشرف افتراضي للنظام
if ($success) {
    // التحقق من وجود مشرف افتراضي
    $check_admin = "SELECT * FROM admins WHERE username = 'admin'";
    $result = $conn->query($check_admin);
    
    if ($result->num_rows == 0) {
        // إنشاء مشرف افتراضي إذا لم يكن موجوداً
        $default_password = password_hash('admin123', PASSWORD_DEFAULT);
        $sql_default_admin = "INSERT INTO admins (username, password, name) VALUES ('admin', '$default_password', 'مدير النظام')";
        
        if ($conn->query($sql_default_admin) === FALSE) {
            $errors[] = "خطأ في إنشاء المشرف الافتراضي: " . $conn->error;
        }
    }
}

// عرض النتائج
if ($success && empty($errors)) {
    echo "تم إنشاء جميع الجداول بنجاح!";
} else {
    echo "حدثت أخطاء أثناء إنشاء الجداول:<br>";
    foreach ($errors as $error) {
        echo "- $error<br>";
    }
}

// إغلاق الاتصال
$conn->close();
?>
