<?php
// استيراد ملفات الرأس والاتصال بقاعدة البيانات
require_once '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// التحقق من وجود معرف الطلب في الجلسة
if (!isset($_SESSION['order_id'])) {
    header("Location: " . BASE_URL . "/pages/products.php");
    exit();
}

$order_id = $_SESSION['order_id'];
$user_id = $_SESSION['user_id'];

// استعلام لجلب معلومات الطلب
$order_query = "SELECT * FROM orders WHERE order_id = $order_id AND user_id = $user_id";
$order_result = $conn->query($order_query);

// التحقق من وجود الطلب
if ($order_result->num_rows == 0) {
    header("Location: " . BASE_URL . "/pages/products.php");
    exit();
}

$order = $order_result->fetch_assoc();

// استيراد ملف الرأس
$page_title = "تم إتمام الطلب بنجاح";
include_once '../includes/header.php';
?>

<div class="success-container">
    <div class="success-icon">
        <i class="fas fa-check-circle"></i>
    </div>
    <h1 class="page-title">تم إتمام الطلب بنجاح</h1>
    
    <div class="order-details">
        <p>شكراً لك على طلبك من متجر آبار حائل الإلكتروني.</p>
        <p>رقم الطلب: <strong>#<?php echo $order_id; ?></strong></p>
        <p>تاريخ الطلب: <strong><?php echo date('Y-m-d H:i', strtotime($order['order_date'])); ?></strong></p>
        <p>المبلغ الإجمالي: <strong><?php echo number_format($order['total_amount'], 2); ?> ريال</strong></p>
        <p>حالة الطلب: <strong><?php echo $order['status']; ?></strong></p>
        <p>سيتم توصيل طلبك في أقرب وقت ممكن.</p>
    </div>
    
    <div class="success-actions">
        <a href="<?php echo BASE_URL; ?>/pages/products.php" class="btn btn-primary">
            <i class="fas fa-shopping-cart"></i> متابعة التسوق
        </a>
    </div>
</div>

<style>
    .success-container {
        max-width: 600px;
        margin: 0 auto;
        background-color: #fff;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 40px;
        text-align: center;
    }
    
    .success-icon {
        font-size: 80px;
        color: var(--success-color);
        margin-bottom: 20px;
    }
    
    .order-details {
        margin: 30px 0;
        text-align: right;
        background-color: #f9f9f9;
        padding: 20px;
        border-radius: var(--border-radius);
    }
    
    .order-details p {
        margin-bottom: 10px;
    }
    
    .success-actions {
        margin-top: 30px;
    }
</style>

<?php
// حذف معرف الطلب من الجلسة بعد عرض صفحة النجاح
unset($_SESSION['order_id']);

// استيراد ملف التذييل
include_once '../includes/footer.php';
?>
