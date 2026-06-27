<?php
// استيراد ملفات الرأس والاتصال بقاعدة البيانات
require_once '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// التحقق من تسجيل دخول المستخدم
if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "يرجى تسجيل الدخول أولاً لإتمام عملية الشراء";
    header("Location: " . BASE_URL . "/pages/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// استعلام لجلب معلومات المستخدم
$user_query = "SELECT * FROM users WHERE user_id = $user_id";
$user_result = $conn->query($user_query);
$user = $user_result->fetch_assoc();

// استعلام لجلب عناصر السلة مع معلومات المنتجات
$cart_query = "SELECT c.*, p.name, p.price, p.image 
               FROM cart_items c 
               JOIN products p ON c.product_id = p.product_id 
               WHERE c.user_id = $user_id";
$cart_result = $conn->query($cart_query);

// التحقق من وجود عناصر في السلة
if ($cart_result->num_rows == 0) {
    $_SESSION['message'] = "سلة التسوق فارغة. يرجى إضافة منتجات قبل إتمام الطلب.";
    header("Location: " . BASE_URL . "/pages/products.php");
    exit();
}

// حساب المجموع الكلي
$total = 0;
$cart_items = [];

while($row = $cart_result->fetch_assoc()) {
    $cart_items[] = $row;
    $total += $row['price'] * $row['quantity'];
}

// معالجة نموذج إتمام الطلب
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // الحصول على عنوان التسليم
    $delivery_address = sanitize($_POST['delivery_address']);
    
    // إنشاء طلب جديد
    $order_sql = "INSERT INTO orders (user_id, total_amount, delivery_address) 
                  VALUES ($user_id, $total, '$delivery_address')";
    
    if ($conn->query($order_sql) === TRUE) {
        $order_id = $conn->insert_id;
        
        // إضافة عناصر الطلب
        foreach ($cart_items as $item) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $price = $item['price'];
            
            $order_item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                              VALUES ($order_id, $product_id, $quantity, $price)";
            $conn->query($order_item_sql);
        }
        
        // حذف عناصر السلة بعد إتمام الطلب
        $clear_cart_sql = "DELETE FROM cart_items WHERE user_id = $user_id";
        $conn->query($clear_cart_sql);
        
        // إعادة التوجيه إلى صفحة تأكيد الطلب
        $_SESSION['order_id'] = $order_id;
        header("Location: " . BASE_URL . "/pages/complete.php");
        exit();
    } else {
        $error = "حدث خطأ أثناء معالجة الطلب. يرجى المحاولة مرة أخرى.";
    }
}

// استيراد ملف الرأس
$page_title = "إتمام الطلب";
include_once '../includes/header.php';
?>

<h1 class="page-title">إتمام الطلب</h1>

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<div class="payment-container">
    <div class="order-summary">
        <h2>ملخص الطلب</h2>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>السعر</th>
                    <th>الكمية</th>
                    <th>المجموع</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <img src="<?php echo BASE_URL; ?>/<?php echo !empty($item['image']) ? $item['image'] : 'images/default-water.jpg'; ?>" 
                                     alt="<?php echo $item['name']; ?>" 
                                     style="width: 50px; height: 50px; object-fit: cover; margin-left: 10px;">
                                <span><?php echo $item['name']; ?></span>
                            </div>
                        </td>
                        <td><?php echo number_format($item['price'], 2); ?> ريال</td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?> ريال</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: left; font-weight: bold;">المجموع الكلي:</td>
                    <td style="font-weight: bold;"><?php echo number_format($total, 2); ?> ريال</td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="payment-form">
        <h2>معلومات التوصيل</h2>
        <form method="post" action="<?php echo BASE_URL; ?>/pages/payment_process.php">
            <div class="form-group">
                <label for="name">الاسم</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo $user['name']; ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">رقم الهاتف</label>
                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo $user['phone_number']; ?>" required>
            </div>
            <div class="form-group">
                <label for="delivery_address">عنوان التوصيل</label>
                <textarea class="form-control" id="delivery_address" name="delivery_address" rows="3" required><?php echo $user['address']; ?></textarea>
            </div>
            <div class="form-group">
                <label>طريقة الدفع</label>
                <div class="payment-methods">
                    <div class="payment-method">
                        <input type="radio" id="cash" name="payment_method" value="cash" checked>
                        <label for="cash">الدفع عند الاستلام</label>
                    </div>
                </div>
            </div>
            <div class="cart-actions" style="margin-top: 30px;">
                <a href="<?php echo BASE_URL; ?>/pages/card.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> العودة للسلة
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check"></i> تأكيد الطلب
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .payment-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }
    
    .order-summary, .payment-form {
        background-color: #fff;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 20px;
    }
    
    .payment-methods {
        margin-top: 10px;
    }
    
    .payment-method {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: var(--border-radius);
        margin-bottom: 10px;
    }
    
    @media (max-width: 768px) {
        .payment-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<?php
// استيراد ملف التذييل
include_once '../includes/footer.php';
?>
