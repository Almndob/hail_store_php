-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS hail_store DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hail_store;

-- جدول المستخدمين
CREATE TABLE IF NOT EXISTS users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  phone_number VARCHAR(20),
  address TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول المنتجات
CREATE TABLE IF NOT EXISTS products (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  description TEXT,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول عناصر السلة
CREATE TABLE IF NOT EXISTS cart_items (
  item_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- جدول الطلبات
CREATE TABLE IF NOT EXISTS orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total_amount DECIMAL(10, 2) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Pending',
  delivery_address TEXT NOT NULL,
  order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- جدول عناصر الطلبات
CREATE TABLE IF NOT EXISTS order_items (
  item_id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10, 2) NOT NULL COMMENT 'Price at the time of order',
  FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- جدول المشرفين
CREATE TABLE IF NOT EXISTS admins (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- إدخال بيانات اختبار للمستخدمين
INSERT INTO users (name, email, password, phone_number, address) VALUES
('مستخدم تجريبي', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0501234567', 'حائل، المملكة العربية السعودية');

-- إدخال بيانات اختبار للمشرفين
INSERT INTO admins (username, password, name) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'مشرف النظام'),
(3, 'admin@gmail.com', '$2y$10$OwVs6YCLfQFTaT0meVBw5.FsJK4RuNa4lx040wmnalPGEAyNfvMlq', 'مشرف النظام', '2025-06-08 17:01:24');

-- إدخال بيانات اختبار للمنتجات
INSERT INTO products (name, price, description, image) VALUES
('مياه آبار حائل - عبوة 12 شرنك', 2.50, 'مياه طبيعية نقية من آبار حائل، معبأة في 12 عبوة سعة 1.5 لتر', 'images/products/12container.jpg'),
('مياه آبار حائل - كرتون 40 عبوة', 5.00, 'كرتون يحتوي على 40 عبوة من آبار حائل، معبأة في عبوة سعة 5 لتر', 'images/products/40container.jpg'),
('مياه آبار حائل - عبوة 10 لتر', 8.00, 'مياه طبيعية نقية من آبار حائل، معبأة في عبوة سعة 10 لتر', 'images/products/200ml.jpg'),
('مياه آبار حائل - كرتون 12 كوب', 25.00, 'كرتون يحتوي على 48 كوب من مياه آبار حائل النقية سعة 1.5 لتر', 'images/products/48cop.jpg');

-- ملاحظة: كلمة المرور لجميع الحسابات هي "123456"
