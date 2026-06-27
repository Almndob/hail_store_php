<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once '../includes/config.php';
session_start();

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

// استعلام لجلب بيانات المنتج
$product_query = "SELECT * FROM products WHERE product_id = $product_id";
$result = $conn->query($product_query);

if ($result->num_rows == 0) {
    $_SESSION['message'] = "المنتج غير موجود";
    header("Location: index.php");
    exit();
}

$product = $result->fetch_assoc();

// معالجة نموذج تعديل المنتج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // الحصول على بيانات المنتج
    $name = sanitize($_POST['name']);
    $price = floatval($_POST['price']);
    $description = sanitize($_POST['description']);
    
    // التحقق من صحة البيانات
    if (empty($name) || $price <= 0) {
        $error = "يرجى إدخال اسم المنتج والسعر بشكل صحيح";
    } else {
        // معالجة الصورة إذا تم تحميلها
        $image_path = $product['image']; // الاحتفاظ بالصورة الحالية إذا لم يتم تحميل صورة جديدة
        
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
                $error = "يسمح فقط بملفات الصور (JPG, JPEG, PNG, GIF)";
            } else {
                // نقل الملف المؤقت إلى المجلد المستهدف
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                    $image_path = "images/products/" . $file_name;
                    
                    // حذف الصورة القديمة إذا كانت موجودة
                    if (!empty($product['image']) && file_exists("../" . $product['image'])) {
                        unlink("../" . $product['image']);
                    }
                } else {
                    $error = "حدث خطأ أثناء تحميل الصورة";
                }
            }
        }
        
        if (!isset($error)) {
            // تحديث المنتج في قاعدة البيانات
            $update_query = "UPDATE products SET name = '$name', price = $price, description = '$description', image = '$image_path' WHERE product_id = $product_id";
            
            if ($conn->query($update_query) === TRUE) {
                $_SESSION['message'] = "تم تحديث المنتج بنجاح";
                header("Location: index.php");
                exit();
            } else {
                $error = "حدث خطأ أثناء تحديث المنتج: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المنتج - متجر آبار حائل</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container header-container">
            <a href="/admin/" class="logo">
                <img src="../images/logo.png" alt="شعار آبار حائل" onerror="this.src='../images/default-logo.png'; this.onerror='';">
                لوحة تحكم متجر آبار حائل
            </a>
            <nav>
                <ul>
                    <li><a href="index.php" class="active">إدارة المنتجات</a></li>
                    <li><a href="orders.php">الطلبات</a></li>
                    <li><a href="users.php">المستخدمين</a></li>
                    <li><a href="logout.php">تسجيل الخروج</a></li>
                </ul>
            </nav>
        </div>
    </header>
    
    <main class="container">
        <div class="admin-dashboard">
            <div class="admin-sidebar">
                <h3>القائمة الرئيسية</h3>
                <ul>
                    <li><a href="index.php" class="active">إدارة المنتجات</a></li>
                    <li><a href="orders.php">إدارة الطلبات</a></li>
                    <li><a href="users.php">إدارة المستخدمين</a></li>
                    <li><a href="../index.php" target="_blank">عرض المتجر</a></li>
                    <li><a href="logout.php">تسجيل الخروج</a></li>
                </ul>
            </div>
            
            <div class="admin-content">
                <h1 class="page-title">تعديل المنتج</h1>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <div class="admin-form">
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $product_id; ?>" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="name">اسم المنتج</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo $product['name']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="price">السعر (ريال)</label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo $product['price']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="description">وصف المنتج</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?php echo $product['description']; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="image">صورة المنتج</label>
                            <?php if (!empty($product['image'])): ?>
                                <div class="current-image">
                                    <img src="<?php echo '../' . $product['image']; ?>" alt="<?php echo $product['name']; ?>" style="max-width: 200px; margin-bottom: 10px;">
                                    <p>الصورة الحالية</p>
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <small class="form-text">اترك هذا الحقل فارغاً للاحتفاظ بالصورة الحالية</small>
                        </div>
                        <div class="form-actions">
                            <a href="index.php" class="btn btn-secondary">إلغاء</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> حفظ التغييرات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    
    <footer>
        <div class="container footer-content">
            <div class="footer-copyright">
                جميع الحقوق محفوظة &copy; <?php echo date('Y'); ?> متجر آبار حائل الإلكتروني
            </div>
        </div>
    </footer>
    
    <style>
        .admin-form {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: var(--border-radius);
            margin-bottom: 30px;
        }
        
        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        
        .current-image {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            display: inline-block;
        }
        
        .current-image p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #666;
        }
    </style>
</body>
</html>
