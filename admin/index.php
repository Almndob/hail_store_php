<?php
// استيراد ملفات الاتصال بقاعدة البيانات
require_once '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// التحقق من تسجيل دخول المشرف
if (!isset($_SESSION['admin_id'])) {
    header("Location: " . BASE_URL . "/admin/login.php");
    exit();
}

// استعلام لجلب جميع المنتجات
$products_query = "SELECT * FROM products ORDER BY product_id DESC";
$products_result = $conn->query($products_query);

// استيراد ملف الرأس
$page_title = "لوحة تحكم الإدارة - متجر آبار حائل";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
    <!-- إضافة أيقونات Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container header-container">
            <a href="<?php echo BASE_URL; ?>/admin/" class="logo">
                <img src="<?php echo BASE_URL; ?>/images/products/logo.jpg" alt="شعار آبار حائل" onerror="this.src='<?php echo BASE_URL; ?>/images/default-logo.png'; this.onerror='';">
                لوحة تحكم متجر آبار حائل
            </a>
            <nav>
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>/admin/index.php" class="active">إدارة المنتجات</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/orders.php">الطلبات</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/users.php">المستخدمين</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/logout.php">تسجيل الخروج</a></li>
                </ul>
            </nav>
        </div>
    </header>
    
    <main class="container">
        <div class="admin-dashboard">
            <div class="admin-sidebar">
                <h3>القائمة الرئيسية</h3>
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>/admin/index.php" class="active">إدارة المنتجات</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/orders.php">إدارة الطلبات</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/users.php">إدارة المستخدمين</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/index.php" target="_blank">عرض المتجر</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/logout.php">تسجيل الخروج</a></li>
                </ul>
            </div>
            
            <div class="admin-content">
                <h1 class="page-title">إدارة المنتجات</h1>
                
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-success">
                        <?php 
                        echo $_SESSION['message']; 
                        unset($_SESSION['message']);
                        ?>
                    </div>
                <?php endif; ?>
                
                <!-- نموذج إضافة منتج جديد -->
                <div class="admin-form">
                    <h2>إضافة منتج جديد</h2>
                    <form action="<?php echo BASE_URL; ?>/admin/insert.php" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="name">اسم المنتج</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="price">السعر (ريال)</label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                        </div>
                        <div class="form-group">
                            <label for="description">وصف المنتج</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="image">صورة المنتج</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> إضافة منتج
                        </button>
                    </form>
                </div>
                
                <!-- جدول عرض المنتجات -->
                <div class="admin-table-container">
                    <h2>قائمة المنتجات</h2>
                    <?php if ($products_result && $products_result->num_rows > 0): ?>
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>الصورة</th>
                                    <th>الاسم</th>
                                    <th>السعر</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($product = $products_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <img src="<?php echo BASE_URL; ?>/<?php echo !empty($product['image']) ? $product['image'] : 'images/default-water.jpg'; ?>" 
                                                 alt="<?php echo $product['name']; ?>" 
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        </td>
                                        <td><?php echo $product['name']; ?></td>
                                        <td><?php echo number_format($product['price'], 2); ?> ريال</td>
                                        <td>
                                            <a href="<?php echo BASE_URL; ?>/admin/edit.php?id=<?php echo $product['product_id']; ?>" class="btn btn-secondary">
                                                <i class="fas fa-edit"></i> تعديل
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>/admin/delete.php?id=<?php echo $product['product_id']; ?>" 
                                               class="btn btn-danger" 
                                               onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">
                                                <i class="fas fa-trash"></i> حذف
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            لا توجد منتجات متاحة حالياً.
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
    
    <style>
        .admin-form {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: var(--border-radius);
            margin-bottom: 30px;
        }
        
        .admin-table-container {
            margin-top: 40px;
        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .admin-table th,
        .admin-table td {
            padding: 12px;
            text-align: right;
            border-bottom: 1px solid #ddd;
        }
        
        .admin-table th {
            background-color: var(--light-color);
            font-weight: 500;
        }
        
        .admin-table tr:hover {
            background-color: #f5f5f5;
        }
        
        .admin-table td .btn {
            margin-right: 5px;
            padding: 5px 10px;
            font-size: 14px;
        }
    </style>
    
    <script src="<?php echo BASE_URL; ?>/js/main.js"></script>
</body>
</html>
