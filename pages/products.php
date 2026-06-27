<?php


// استيراد ملفات الرأس والاتصال بقاعدة البيانات
require_once '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
  // session_start();
}

// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.php");
//     exit;
// }
// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";

// التحقق من تسجيل دخول المستخدم
//$logged_in = isset($_SESSION['user_id']);

// استعلام لجلب جميع المنتجات
$sql = "SELECT * FROM products ORDER BY product_id DESC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
   // echo "<p>تم العثور على {$result->num_rows} منتج(ات).</p>";
} else {
    echo "<p style='color:red;'>لم يتم العثور على منتجات.</p>";
    echo "خطأ الاستعلام: " . $conn->error;
}

// استيراد ملف الرأس
$page_title = "منتجات مياه آبار حائل";
include_once '../includes/header.php';
?>

<h1 class="page-title">منتجات مياه آبار حائل</h1>


<div class="products-grid">
    <?php 
    // عرض المنتجات إذا كانت موجودة
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
    ?>
  

        <div class="product-card">
            <div class="product-image">
                <img src="<?php echo BASE_URL; ?>/<?php echo !empty($row['image']) ? $row['image'] : 'images/default-water.jpg'; ?>" alt="<?php echo $row['name']; ?>">
            </div>
            <div class="product-info">
                <h3 class="product-title"><?php echo $row['name']; ?></h3>
                <p class="product-price"><?php echo number_format($row['price'], 2); ?> ريال</p>
                <?php if (!empty($row['description'])): ?>
                   
                <?php endif; ?>
                <form action="<?php echo BASE_URL; ?>/includes/insert_card.php" method="post">
                    <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label for="quantity-<?php echo $row['product_id']; ?>">الكمية:</label>
                        <input type="number" id="quantity-<?php echo $row['product_id']; ?>" name="quantity" value="1" min="1" class="form-control" style="width: 80px; display: inline-block;">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-cart-plus"></i> إضافة للسلة
                    </button>
                </form>
            </div>
        </div>
    <?php 
        }
    } else {
    ?>
        <div class="alert alert-warning" style="grid-column: 1 / -1;">
            لا توجد منتجات متاحة حالياً.
        </div>
    <?php } ?>
</div>

<?php
// استيراد ملف التذييل
include_once '../includes/footer.php';
?>
