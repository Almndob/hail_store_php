<?php
// التحقق من وجود جلسة نشطة قبل بدء جلسة جديدة
if (session_status() == PHP_SESSION_NONE) {
   // session_start();
}
require_once dirname(__FILE__) . '/config.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'متجر آبار حائل الإلكتروني'; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
    <!-- إضافة أيقونات Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    header{
        background-color: #883e9f;
    }
    </style>
</head>
<body>
    <header>
        <div class="container header-container">
            <a href="<?php echo BASE_URL; ?>/" class="logo">
                <img src="<?php echo BASE_URL; ?>/images/products/logo.jpg" alt="شعار آبار حائل" onerror="this.src='<?php echo BASE_URL; ?>/images/default-logo.png'; this.onerror='';">
                متجر آبار حائل
            </a>
            <nav>
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>/index.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">الرئيسية</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/pages/products.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'products.php') ? 'active' : ''; ?>">المنتجات</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/pages/card.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'card.php') ? 'active' : ''; ?>">
                        <i class="fas fa-shopping-cart"></i> السلة
                        <?php
                        // عرض عدد العناصر في السلة إذا كان المستخدم مسجل الدخول
                        if (isset($_SESSION['user_id'])) {
                            $user_id = $_SESSION['user_id'];
                            $cart_query = "SELECT SUM(quantity) as total_items FROM cart_items WHERE user_id = $user_id";
                            $result = $conn->query($cart_query);
                            if ($result && $row = $result->fetch_assoc()) {
                                $total_items = $row['total_items'] ?: 0;
                                if ($total_items > 0) {
                                    echo "<span class='cart-count'>$total_items</span>";
                                }
                            }
                        }
                        ?>
                    </a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="<?php echo BASE_URL; ?>/pages/logout.php">تسجيل الخروج</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo BASE_URL; ?>/pages/login.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'login.php') ? 'active' : ''; ?>">تسجيل الدخول</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
