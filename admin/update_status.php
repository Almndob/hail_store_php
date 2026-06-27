<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once '../includes/config.php';
session_start();

// التحقق من تسجيل دخول المشرف
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// التحقق من وجود معرف الطلب
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['message'] = "معرف الطلب غير محدد";
    header("Location: orders.php");
    exit();
}

$order_id = intval($_GET['id']);

// استعلام لجلب معلومات الطلب
$order_query = "SELECT * FROM orders WHERE order_id = $order_id";
$order_result = $conn->query($order_query);

if ($order_result->num_rows == 0) {
    $_SESSION['message'] = "الطلب غير موجود";
    header("Location: orders.php");
    exit();
}

$order = $order_result->fetch_assoc();

// معالجة نموذج تحديث الحالة
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $status = sanitize($_POST['status']);
    
    // تحديث حالة الطلب
    $update_query = "UPDATE orders SET status = '$status' WHERE order_id = $order_id";
    
    if ($conn->query($update_query) === TRUE) {
        $_SESSION['message'] = "تم تحديث حالة الطلب بنجاح";
        header("Location: orders.php");
        exit();
    } else {
        $error = "حدث خطأ أثناء تحديث حالة الطلب: " . $conn->error;
    }
}

// استيراد ملف الرأس
$page_title = "تحديث حالة الطلب #" . $order_id . " - متجر آبار حائل";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <!-- إضافة أيقونات Font Awesome -->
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
                    <li><a href="index.php">إدارة المنتجات</a></li>
                    <li><a href="orders.php" class="active">الطلبات</a></li>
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
                    <li><a href="index.php">إدارة المنتجات</a></li>
                    <li><a href="orders.php" class="active">إدارة الطلبات</a></li>
                    <li><a href="users.php">إدارة المستخدمين</a></li>
                    <li><a href="../index.php" target="_blank">عرض المتجر</a></li>
                    <li><a href="logout.php">تسجيل الخروج</a></li>
                </ul>
            </div>
            
            <div class="admin-content">
                <h1 class="page-title">تحديث حالة الطلب #<?php echo $order_id; ?></h1>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <div class="admin-form">
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $order_id; ?>" method="post">
                        <div class="form-group">
                            <label for="status">حالة الطلب</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="Pending" <?php echo ($order['status'] == 'Pending') ? 'selected' : ''; ?>>قيد الانتظار</option>
                                <option value="Processing" <?php echo ($order['status'] == 'Processing') ? 'selected' : ''; ?>>قيد المعالجة</option>
                                <option value="Shipped" <?php echo ($order['status'] == 'Shipped') ? 'selected' : ''; ?>>تم الشحن</option>
                                <option value="Delivered" <?php echo ($order['status'] == 'Delivered') ? 'selected' : ''; ?>>تم التوصيل</option>
                                <option value="Cancelled" <?php echo ($order['status'] == 'Cancelled') ? 'selected' : ''; ?>>ملغي</option>
                            </select>
                        </div>
                        <div class="form-actions">
                            <a href="view_order.php?id=<?php echo $order_id; ?>" class="btn btn-secondary">إلغاء</a>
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
    </style>
</body>
</html>
