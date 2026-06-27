<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once '../includes/config.php';
session_start();

// التحقق من تسجيل دخول المشرف
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// استعلام لجلب جميع المستخدمين
$users_query = "SELECT * FROM users ORDER BY user_id DESC";
$users_result = $conn->query($users_query);

// استيراد ملف الرأس
$page_title = "إدارة المستخدمين - متجر آبار حائل";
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
                <img src="../images/logo.png" alt="شعار آبار حائل" onerror="this.src='../images/products/logo.jpg'; this.onerror='';">
                لوحة تحكم متجر آبار حائل
            </a>
            <nav>
                <ul>
                    <li><a href="index.php">إدارة المنتجات</a></li>
                    <li><a href="orders.php">الطلبات</a></li>
                    <li><a href="users.php" class="active">المستخدمين</a></li>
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
                    <li><a href="orders.php">إدارة الطلبات</a></li>
                    <li><a href="users.php" class="active">إدارة المستخدمين</a></li>
                    <li><a href="../index.php" target="_blank">عرض المتجر</a></li>
                    <li><a href="logout.php">تسجيل الخروج</a></li>
                </ul>
            </div>
            
            <div class="admin-content">
                <h1 class="page-title">إدارة المستخدمين</h1>
                
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-success">
                        <?php 
                        echo $_SESSION['message']; 
                        unset($_SESSION['message']);
                        ?>
                    </div>
                <?php endif; ?>
                
                <!-- جدول عرض المستخدمين -->
                <div class="admin-table-container">
                    <?php if ($users_result && $users_result->num_rows > 0): ?>
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>رقم المستخدم</th>
                                    <th>الاسم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>رقم الهاتف</th>
                                    <th>تاريخ التسجيل</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($user = $users_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $user['user_id']; ?></td>
                                        <td><?php echo $user['name'] ?: 'غير محدد'; ?></td>
                                        <td><?php echo $user['email']; ?></td>
                                        <td><?php echo $user['phone_number'] ?: 'غير محدد'; ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <a href="#?id=<?php echo $user['user_id']; ?>" class="btn btn-primary">
                                                <i class="fas fa-eye"></i> عرض
                                            </a>
                                            <a href="#?id=<?php echo $user['user_id']; ?>" 
                                               class="btn btn-danger" 
                                               onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟ سيتم حذف جميع طلباته وبيانات سلة التسوق الخاصة به.')">
                                                <i class="fas fa-trash"></i> حذف
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            لا يوجد مستخدمين مسجلين حالياً.
                        </div>
                    <?php endif; ?>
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
</body>
</html>
