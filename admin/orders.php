<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once '../includes/config.php';
session_start();

// التحقق من تسجيل دخول المشرف
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// استعلام لجلب جميع الطلبات مع معلومات المستخدمين
$orders_query = "SELECT o.*, u.name as user_name, u.email 
                FROM orders o 
                JOIN users u ON o.user_id = u.user_id 
                ORDER BY o.order_date DESC";
$orders_result = $conn->query($orders_query);

// استيراد ملف الرأس
$page_title = "إدارة الطلبات - متجر آبار حائل";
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
                <h1 class="page-title">إدارة الطلبات</h1>
                
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-success">
                        <?php 
                        echo $_SESSION['message']; 
                        unset($_SESSION['message']);
                        ?>
                    </div>
                <?php endif; ?>
                
                <!-- جدول عرض الطلبات -->
                <div class="admin-table-container">
                    <?php if ($orders_result && $orders_result->num_rows > 0): ?>
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>رقم الطلب</th>
                                    <th>اسم العميل</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>تاريخ الطلب</th>
                                    <th>المبلغ الإجمالي</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($order = $orders_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $order['order_id']; ?></td>
                                        <td><?php echo $order['user_name']; ?></td>
                                        <td><?php echo $order['email']; ?></td>
                                        <td><?php echo date('Y-m-d H:i', strtotime($order['order_date'])); ?></td>
                                        <td><?php echo number_format($order['total_amount'], 2); ?> ريال</td>
                                        <td>
                                            <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="#?id=<?php echo $order['order_id']; ?>" class="btn btn-primary">
                                                <i class="fas fa-eye"></i> عرض
                                            </a>
                                            <a href="update_status.php?id=<?php echo $order['order_id']; ?>" class="btn btn-secondary">
                                                <i class="fas fa-edit"></i> تحديث الحالة
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            لا توجد طلبات متاحة حالياً.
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
        .admin-table-container {
            margin-top: 20px;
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
        
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-processing {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-shipped {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-delivered {
            background-color: #c3e6cb;
            color: #155724;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</body>
</html>
