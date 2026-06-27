<?php
// استيراد ملف الاتصال بقاعدة البيانات
require_once '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// التحقق من وجود بيانات النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    // التحقق من بيانات المستخدم
    $sql = "SELECT admin_id, username, password, name FROM admins WHERE username = '$email'";
    $result = $conn->query($sql);
    
    if ($result->num_rows == 1) {
        $admin = $result->fetch_assoc();
        
        // التحقق من كلمة المرور
        if (password_verify($password, $admin['password'])) {
            // إنشاء جلسة للمشرف
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_username'] = $admin['username'];
            
            // إعادة التوجيه إلى لوحة التحكم
            header("Location: " . BASE_URL . "/admin/index.php");
            exit();
        } else {
            $error = "كلمة المرور غير صحيحة";
        }
    } else {
        $error = "اسم المستخدم غير مسجل";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول المشرف - متجر آبار حائل</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-login-container">
        <div class="admin-login-form">
            <div class="admin-login-logo">
                <img src="<?php echo BASE_URL; ?>../images/products/logo.jpg" alt="شعار آبار حائل" onerror="this.src='<?php echo BASE_URL; ?>/images/default-logo.png'; this.onerror='';">
                <h1>لوحة تحكم متجر آبار حائل</h1>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="post" action="<?php echo BASE_URL; ?>/admin/login.php">
                <div class="form-group">
                    <label for="email">اسم المستخدم</label>
                    <input type="text" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">كلمة المرور</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">تسجيل الدخول</button>
            </form>
            
            <div class="admin-login-footer">
                <a href="<?php echo BASE_URL; ?>/index.php">العودة للمتجر</a>
            </div>
        </div>
    </div>
    
    <style>
        body {
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        
        .admin-login-container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }
        
        .admin-login-form {
            background-color: #fff;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 30px;
        }
        
        .admin-login-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .admin-login-logo img {
            height: 80px;
            margin-bottom: 15px;
        }
        
        .admin-login-logo h1 {
            font-size: 24px;
            color: var(--primary-color);
            margin: 0;
        }
        
        .admin-login-footer {
            margin-top: 20px;
            text-align: center;
        }
        
        .admin-login-footer a {
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .admin-login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</body>
</html>
