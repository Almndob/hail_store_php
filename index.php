<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once 'includes/config.php';
//session_start();

// استعلام لجلب أحدث المنتجات
$latest_products_query = "SELECT * FROM products ORDER BY product_id DESC LIMIT 6";
$latest_products_result = $conn->query($latest_products_query);

// استيراد ملف الرأس
$page_title = "متجر آبار حائل الإلكتروني";
include_once 'includes/header.php';
?>

<div class="hero-section">
    <div class="hero-content">
        <h1>مياه آبار حائل النقية</h1>
        <p>مياه طبيعية نقية من آبار حائل، معبأة بأعلى معايير الجودة لتصل إليك بكل صفاء ونقاء</p>
        <a href="<?php echo BASE_URL; ?>/pages/products.php" class="btn btn-primary">تسوق الآن</a>
    </div>
</div>

<section class="features-section">
    <div class="container">
        <h2 class="section-title">لماذا تختار مياه آبار حائل؟</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-tint"></i>
                </div>
                <h3>مياه نقية 100%</h3>
                <p>مياه طبيعية من آبار حائل العميقة، خالية من الشوائب والملوثات</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <h3>جودة عالية</h3>
                <p>معبأة وفق أعلى معايير الجودة العالمية وتحت إشراف متخصصين</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h3>توصيل سريع</h3>
                <p>نوصل طلبك إلى باب منزلك في أسرع وقت ممكن</p>
            </div>
        </div>
    </div>
</section>

<section class="products-section">
    <div class="container">
        <h2 class="section-title">أحدث المنتجات</h2>
        <div class="products-grid">
            <?php 
            // عرض المنتجات إذا كانت موجودة
            if ($latest_products_result && $latest_products_result->num_rows > 0) {
                while($row = $latest_products_result->fetch_assoc()) {
            ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo BASE_URL; ?>/<?php echo !empty($row['image']) ? $row['image'] : 'images/default-water.jpg'; ?>" alt="<?php echo $row['name']; ?>">
                    </div>
                    <div class="product-info">
                        <h3 class="product-title"><?php echo $row['name']; ?></h3>
                        <p class="product-price"><?php echo number_format($row['price'], 2); ?> ريال</p>
                        <a href="<?php echo BASE_URL; ?>/pages/products.php" class="btn btn-primary">عرض المنتج</a>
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
        <div class="view-all">
            <a href="<?php echo BASE_URL; ?>/pages/products.php" class="btn btn-secondary">عرض جميع المنتجات</a>
        </div>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <div class="about-content">
            <div class="about-text">
                <h2>عن متجر آبار حائل</h2>
                <p>تتمتع آبار حائل للمياه بجودة عالمية لنوعية مياه الشرب منذ عام 2008, خلال هذه الأعوام, تمكنت شركة آبار حائل للمياه أن تصبح من الشركات الرائدة في مجال تعبئة مياه الشرب.</p>
                <p>يشكل مصدر المياه الدور الأساسي لتحديد نقاء وطعم المياه, تستخرج شركة آبار مياه الشرب من المنطقة الواقعة ما بين سلسلة جبال آجا وسلمى في منطقة حائل, من أنقى الواحات المتوفرة في المملكة وأكثرها أماناََ.</p>
                <p>أصبحت شركة آبار شركة المياه المفضلة عند المستهلك وذلك لأمتلاكها طعما مميزا ونوعية فريدة لا مثيل لهما,  تمتلك آبار عدة فروع وشبكة موزعين ضخمة لتغطية كافة أنحاء المملكة.</p>
                <a href="<?php echo BASE_URL; ?>#" class="btn btn-primary">اقرأ المزيد</a>
            </div>
            <div class="about-image">
                <img src="<?php echo BASE_URL; ?>/images/products/images (2).jpeg" alt="مياه آبار حائل" onerror="this.src='<?php echo BASE_URL; ?>/images/default-water.jpg'; this.onerror='';">
            </div>
        </div>
    </div>
</section>

<style>
    body{
       
        color: #883e9f;
    }
    .hero-section {
        background-size: cover;
        background-position: center;
       
        padding: 100px 0;
        text-align: center;
        margin-top: 50px;
    }
    
    .hero-content {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .hero-content h1 {
        font-size: 48px;
        margin-bottom: 20px;
    }
    
    .hero-content p {
        font-size: 20px;
        margin-bottom: 30px;
    }
    
    .section-title {
        text-align: center;
        margin-bottom: 40px;
        font-size: 32px;
        color: var(--dark-color);
    }
    
    .features-section {
        padding: 60px 0;
        background-color: #f9f9f9;
    }
    
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
    }
    
    .feature-card {
        background-color: #fff;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 30px;
        text-align: center;
        transition: var(--transition);
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
    }
    
    .feature-icon {
        font-size: 40px;
        color: var(--primary-color);
        margin-bottom: 20px;
    }
    
    .feature-card h3 {
        margin-bottom: 15px;
        font-size: 22px;
    }
    
    .products-section {
        padding: 60px 0;
    }
    
    .view-all {
        text-align: center;
        margin-top: 40px;
    }
    
    .about-section {
        padding: 60px 0;
        background-color: #f9f9f9;
    }
    
    .about-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        align-items: center;
    }
    
    .about-text h2 {
        margin-bottom: 20px;
        font-size: 32px;
    }
    
    .about-text p {
        margin-bottom: 20px;
        line-height: 1.8;
    }
    
    .about-image img {
        width: 100%;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }
    
    @media (max-width: 768px) {
        .hero-content h1 {
            font-size: 36px;
        }
        
        .about-content {
            grid-template-columns: 1fr;
        }
        
        .about-image {
            order: -1;
        }
    }
</style>

<?php
// استيراد ملف التذييل
include_once 'includes/footer.php';
?>
