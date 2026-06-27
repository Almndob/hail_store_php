<?php
// استيراد ملفات الرأس والاتصال بقاعدة البيانات
require_once '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


echo '<pre>';
print_r($_SESSION);
echo '</pre>';


// التحقق من تسجيل دخول المستخدم
if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "يرجى تسجيل الدخول أولاً لعرض سلة التسوق";
    header("Location: " . BASE_URL . "/pages/login.php");

    exit();
}

$user_id = $_SESSION['user_id'];

// استعلام لجلب عناصر السلة مع معلومات المنتجات
$sql = "SELECT c.*, p.name, p.price, p.image 
        FROM cart_items c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.user_id = $user_id";
$result = $conn->query($sql);

// حساب المجموع الكلي
$total = 0;
$cart_items = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
        $total += $row['price'] * $row['quantity'];
    }
}

// استيراد ملف الرأس
$page_title = "سلة التسوق";
include_once '../includes/header.php';
?>

<h1 class="page-title">سلة التسوق</h1>

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-success">
        <?php 
        echo $_SESSION['message']; 
        unset($_SESSION['message']);
        ?>
    </div>
<?php endif; ?>

<?php if (empty($cart_items)): ?>
    <div class="alert alert-warning">
        سلة التسوق فارغة. <a href="<?php echo BASE_URL; ?>/pages/products.php">تصفح المنتجات</a>
    </div>
<?php else: ?>
    <div class="cart-container">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>الاسم</th>
                    <th>السعر</th>
                    <th>الكمية</th>
                    <th>المجموع</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td>
                            <img src="<?php echo BASE_URL; ?>/<?php echo !empty($item['image']) ? $item['image'] : 'images/default-water.jpg'; ?>" 
                                 alt="<?php echo $item['name']; ?>" 
                                 style="width: 80px; height: 80px; object-fit: cover;">
                        </td>
                        <td><?php echo $item['name']; ?></td>
                        <td><?php echo number_format($item['price'], 2); ?> ريال</td>
                        <td>
                            <form action="<?php echo BASE_URL; ?>/includes/update_cart.php" method="post" style="display: flex; align-items: center;">
                                <input type="hidden" name="item_id" value="<?php echo $item['item_id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                       min="1" class="form-control" style="width: 60px; margin-right: 10px;">
                                <button type="submit" class="btn btn-secondary" style="padding: 5px 10px;">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </form>
                        </td>
                        <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?> ريال</td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>/includes/del_card.php?item_id=<?php echo $item['item_id']; ?>" 
                               class="btn btn-danger" 
                               onclick="return confirm('هل أنت متأكد من حذف هذا المنتج من السلة؟')">
                                <i class="fas fa-trash"></i> حذف
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="cart-total">
            <span class="cart-total-title">المجموع الكلي:</span>
            <span class="cart-total-amount"><?php echo number_format($total, 2); ?> ريال</span>
        </div>
        
        <div class="cart-actions">
            <a href="<?php echo BASE_URL; ?>/pages/products.php" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> متابعة التسوق
            </a>
            <a href="<?php echo BASE_URL; ?>/pages/payment_process.php" class="btn btn-success">
                <i class="fas fa-check"></i> إتمام الطلب
            </a>
        </div>
    </div>
<?php endif; ?>

<?php
// استيراد ملف التذييل
include_once '../includes/footer.php';
?>
