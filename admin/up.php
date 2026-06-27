<?php
require_once '../includes/config.php';

$email = 'admin@gmail.com';
$plain_password = '123456';
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

$sql = "UPDATE users SET password = ? WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $hashed_password, $email);
if ($stmt->execute()) {
    //echo "تم تحديث كلمة المرور بنجاح";
    
    echo password_hash("123456", PASSWORD_DEFAULT);

} else {
    echo "حدث خطأ أثناء التحديث";
}
$stmt->close();
