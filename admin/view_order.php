<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once '../includes/config.php';
session_start();

// التحقق من وجود معرف الطلب
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['message'] = "معرف الطلب غير محدد";
    header("Location: orders.php");
    exit();
}

$order_id = intval($_GET['id']);

// استعلام لجلب معلومات الطلب
$order_query = "SELECT o.*, u.name as user_name, u.email, u.phone_number 
                FROM orders o 
                JOIN users u ON o.user_id = u.user_id 
                WHERE o.order_id = $order_id";
$order_result = $conn->query($order_query);

if ($order_result->num_rows == 0) {
    $_SESSION['message'] = "الطلب غير موجود";
    header("Location: orders.php");
    exit();
}

$order = $order_result->fetch_assoc();

// استعلام لجلب عناصر الطلب
$items_query = "SELECT oi.*, p.name, p.image 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.product_id 
                WHERE oi.order_id = $order_id";
$items_result = $conn->query($items_query);

// استيراد ملف الرأس
$page_title = "تفاصيل الطلب #" . $order_id . " - متجر آبار حائل";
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
                <div class="order-header">
                    <h1 class="page-title">تفاصيل الطلب #<?php echo $order_id; ?></h1>
                    <div class="order-actions">
                        <a href="orders.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> العودة للطلبات
                        </a>
                        <a href="update_status.php?id=<?php echo $order_id; ?>" class="btn btn-primary">
                            <i class="fas fa-edit"></i> تحديث الحالة
                        </a>
                    </div>
                </div>
                
                <div class="order-details-container">
                    <div class="order-info">
                        <h2>معلومات الطلب</h2>
                        <div class="info-group">
                            <div class="info-item">
                                <span class="info-label">رقم الطلب:</span>
                                <span class="info-value">#<?php echo $order_id; ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">تاريخ الطلب:</span>
                                <span class="info-value"><?php echo date('Y-m-d H:i', strtotime($order['order_date'])); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">حالة الطلب:</span>
                                <span class="info-value status-badge status-<?php echo strtolower($order['status']); ?>">
                                    <?php echo $order['status']; ?>
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">المبلغ الإجمالي:</span>
                                <span class="info-value"><?php echo number_format($order['total_amount'], 2); ?> ريال</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="customer-info">
                        <h2>معلومات العميل</h2>
                        <div class="info-group">
                            <div class="info-item">
                                <span class="info-label">الاسم:</span>
                                <span class="info-value"><?php echo $order['user_name']; ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">البريد الإلكتروني:</span>
                                <span class="info-value"><?php echo $order['email']; ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">رقم الهاتف:</span>
                                <span class="info-value"><?php echo $order['phone_number'] ?: 'غير محدد'; ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">عنوان التوصيل:</span>
                                <span class="info-value"><?php echo $order['delivery_address']; ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="order-items">
                        <h2>منتجات الطلب</h2>
                        <?php if ($items_result && $items_result->num_rows > 0): ?>
                            <table class="items-table">
                                <thead>
                                    <tr>
                                        <th>المنتج</th>
                                        <th>السعر</th>
                                        <th>الكمية</th>
                                        <th>المجموع</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($item = $items_result->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <div class="product-info">
                                                    <img src="<?php echo !empty($item['image']) ? '../' . $item['image'] : '../images/default-water.jpg'; ?>" 
                                                         alt="<?php echo $item['name']; ?>">
                                                    <span><?php echo $item['name']; ?></span>
                                                </div>
                                            </td>
                                            <td><?php echo number_format($item['price'], 2); ?> ريال</td>
                                            <td><?php echo $item['quantity']; ?></td>
                                            <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?> ريال</td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="total-label">المجموع الكلي:</td>
                                        <td class="total-value"><?php echo number_format($order['total_amount'], 2); ?> ريال</td>
                                    </tr>
                                </tfoot>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                لا توجد منتجات في هذا الطلب.
                            </div>
                        <?php endif; ?>
                    </div>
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
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .order-actions {
            display: flex;
            gap: 10px;
        }
        
        .order-details-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .order-items {
            grid-column: 1 / -1;
            margin-top: 20px;
        }
        
        .order-info, .customer-info {
            background-color: #fff;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 20px;
        }
        
        .info-group {
            margin-top: 15px;
        }
        
        .info-item {
            margin-bottom: 10px;
            display: flex;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        
        .info-label {
            font-weight: 500;
            width: 150px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .items-table th,
        .items-table td {
            padding: 12px;
            text-align: right;
            border-bottom: 1px solid #ddd;
        }
        
        .items-table th {
            background-color: var(--light-color);
            font-weight: 500;
        }
        
        .product-info {
            display: flex;
            align-items: center;
        }
        
        .product-info img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            margin-left: 10px;
            border-radius: 5px;
        }
        
        .total-label {
            text-align: left;
            font-weight: bold;
        }
        
        .total-value {
            font-weight: bold;
            font-size: 18px;
            color: var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .order-details-container {
                grid-template-columns: 1fr;
            }
            
            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</body>
</html>
