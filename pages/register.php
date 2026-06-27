<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// التحقق من وجود بيانات النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // التحقق من وجود جميع الحقول المطلوبة
    if (empty($_POST['email']) || empty($_POST['password']) || empty($_POST['name'])) {
        $error = "يرجى ملء جميع الحقول المطلوبة";
    } else {
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        $name = sanitize($_POST['name']);
        $phone = sanitize($_POST['phone']);
        $address = sanitize($_POST['address']);
        
        // التحقق من عدم وجود البريد الإلكتروني مسبقاً
        $check_stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "البريد الإلكتروني مسجل مسبقاً، يرجى استخدام بريد إلكتروني آخر";
        } else {
            // تشفير كلمة المرور
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // إدراج المستخدم الجديد
            $insert_stmt = $conn->prepare("INSERT INTO users (email, password, name, phone_number, address) VALUES (?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("sssss", $email, $hashed_password, $name, $phone, $address);
            
            if ($insert_stmt->execute()) {
                $_SESSION['message'] = "تم إنشاء الحساب بنجاح، يمكنك الآن تسجيل الدخول";
                header("Location: " . BASE_URL . "/pages/login.php");
                exit();
            } else {
                $error = "حدث خطأ أثناء إنشاء الحساب: " . $conn->error;
            }
            
            $insert_stmt->close();
        }
        
        $check_stmt->close();
    }
}

// استيراد ملف الرأس
$page_title = "إنشاء حساب جديد";
include_once '../includes/header.php';
?>

<div class="form-container">
    <h1 class="page-title">إنشاء حساب جديد</h1>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <form method="post" action="<?php echo BASE_URL; ?>/pages/register.php" id="register-form">
        <div class="form-group">
            <label for="name">الاسم</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="email">البريد الإلكتروني</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
        </div>
        <div class="form-group password-group">
            <label for="password">كلمة المرور</label>
            <div class="password-input-container">
                <input type="password" class="form-control" id="password" name="password" required minlength="6">
                <span class="toggle-password" data-target="password">
                    <i class="fas fa-eye"></i>
                </span>
            </div>
            <small class="form-text">يجب أن تتكون كلمة المرور من 6 أحرف على الأقل</small>
        </div>
        <div class="form-group">
            <label for="phone">رقم الهاتف</label>
            <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="address">العنوان</label>
            <textarea class="form-control" id="address" name="address" rows="3"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-block">إنشاء حساب</button>
    </form>
    
    <div style="margin-top: 20px; text-align: center;">
        <p>لديك حساب بالفعل؟ <a href="<?php echo BASE_URL; ?>/pages/login.php">تسجيل الدخول</a></p>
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
    
    .form-text {
        color: #666;
        font-size: 12px;
        margin-top: 5px;
    }
</style>

<?php
// استيراد ملف التذييل
include_once '../includes/footer.php';
?>
