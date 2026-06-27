// JavaScript الرئيسي لمتجر آبار حائل الإلكتروني

// التحقق من وجود عناصر في النموذج
document.addEventListener('DOMContentLoaded', function() {
    // التحقق من صحة نموذج تسجيل الدخول
    const loginForm = document.querySelector('form[action*="login.php"]');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            if (!email || !password) {
                e.preventDefault();
                alert('يرجى ملء جميع الحقول المطلوبة');
            }
        });
    }
    
    // التحقق من صحة نموذج التسجيل
    const registerForm = document.querySelector('form[action*="register.php"]');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const name = document.getElementById('name').value;
            
            if (!email || !password || !name) {
                e.preventDefault();
                alert('يرجى ملء جميع الحقول المطلوبة');
            }
        });
    }
    
    // تحديث الكمية في السلة
    const quantityInputs = document.querySelectorAll('.cart-table input[name="quantity"]');
    if (quantityInputs.length > 0) {
        quantityInputs.forEach(input => {
            input.addEventListener('change', function() {
                if (this.value < 1) {
                    this.value = 1;
                }
                
                // تحديث السعر الإجمالي للمنتج
                const row = this.closest('tr');
                const price = parseFloat(row.querySelector('td:nth-child(3)').textContent);
                const quantity = parseInt(this.value);
                const total = price * quantity;
                
                row.querySelector('td:nth-child(5)').textContent = total.toFixed(2) + ' ريال';
            });
        });
    }
    
    // تأكيد حذف المنتج من السلة
    const deleteButtons = document.querySelectorAll('a[href*="del_card.php"]');
    if (deleteButtons.length > 0) {
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('هل أنت متأكد من حذف هذا المنتج من السلة؟')) {
                    e.preventDefault();
                }
            });
        });
    }
    
    // تأكيد حذف المنتج من لوحة الإدارة
    const adminDeleteButtons = document.querySelectorAll('a[href*="delete.php"]');
    if (adminDeleteButtons.length > 0) {
        adminDeleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('هل أنت متأكد من حذف هذا المنتج؟')) {
                    e.preventDefault();
                }
            });
        });
    }
    
    // معاينة الصورة قبل الرفع
    const imageInput = document.getElementById('image');
    if (imageInput) {
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.createElement('div');
                    preview.className = 'image-preview';
                    preview.innerHTML = `
                        <img src="${e.target.result}" alt="معاينة الصورة" style="max-width: 200px; margin-top: 10px;">
                        <p>معاينة الصورة</p>
                    `;
                    
                    const existingPreview = document.querySelector('.image-preview');
                    if (existingPreview) {
                        existingPreview.remove();
                    }
                    
                    imageInput.parentNode.appendChild(preview);
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // تبديل عرض كلمة المرور
    const passwordToggles = document.querySelectorAll('.toggle-password');
    if (passwordToggles.length > 0) {
        passwordToggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const passwordInput = document.getElementById(this.dataset.target);
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    this.innerHTML = '<i class="fas fa-eye-slash"></i>';
                } else {
                    passwordInput.type = 'password';
                    this.innerHTML = '<i class="fas fa-eye"></i>';
                }
            });
        });
    }
    
    // تنبيه للرسائل المؤقتة
    const alerts = document.querySelectorAll('.alert');
    if (alerts.length > 0) {
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 500);
            }, 5000);
        });
    }
});
