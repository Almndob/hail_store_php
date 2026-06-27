<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// التحقق من وجود بيانات النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // التحقق من وجود جميع الحقول المطلوبة
    if (empty($_POST['email']) || empty($_POST['password'])) {
        $error = "يرجى ملء جميع الحقول المطلوبة";
    } else {
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        
        // التحقق من بيانات المستخدم
        $sql = "SELECT user_id, email, password, name FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // التحقق من كلمة المرور
            if (password_verify($password, $user['password'])) {
                // إنشاء جلسة للمستخدم
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                
                // تسجيل وقت تسجيل الدخول
                $_SESSION['login_time'] = time();
                
                // إعادة التوجيه إلى الصفحة السابقة إذا كانت موجودة
                if (isset($_SESSION['redirect_after_login']) && !empty($_SESSION['redirect_after_login'])) {
                    $redirect = $_SESSION['redirect_after_login'];
                    unset($_SESSION['redirect_after_login']); // إزالة المسار من الجلسة بعد استخدامه
                    header("Location: " . $redirect);
                    exit();
                } else {
                    // إعادة التوجيه إلى صفحة المنتجات
                    header("Location: " . BASE_URL . "/pages/products.php");
                    exit();
                }
            } else {
                $error = "كلمة المرور غير صحيحة";
            }
        } else {
            $error = "البريد الإلكتروني غير مسجل";
        }
        
        $stmt->close();
    }
}

// استيراد ملف الرأس
$page_title = "تسجيل الدخول";
include_once '../includes/header.php';
?>

<div class="form-container">
    <h1 class="page-title">تسجيل الدخول</h1>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <form method="post" action="<?php echo BASE_URL; ?>/pages/login.php" id="login-form">
        <div class="form-group">
            <label for="email">البريد الإلكتروني</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="form-group password-group">
            <label for="password">كلمة المرور</label>
            <div class="password-input-container">
                <input type="password" class="form-control" id="password" name="password" required>
                <span class="toggle-password" data-target="password">
                    <i class="fas fa-eye"></i>
                </span>
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block">تسجيل الدخول</button>
    </form>
    
    <div style="margin-top: 20px; text-align: center;">
        <p>ليس لديك حساب؟ <a href="<?php echo BASE_URL; ?>/pages/register.php">إنشاء حساب جديد</a></p>
    </div>
</div>

<style>
    .password-group {
        position: relative;
    }
    
    .password-input-container {
        position: relative;
    }
    
    .toggle-password {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #666;
    }
    
    .toggle-password:hover {
        color: var(--primary-color);
    }
</style>

<?php
// استيراد ملف التذييل
include_once '../includes/footer.php';
?>
