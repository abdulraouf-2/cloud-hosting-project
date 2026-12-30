-- جدول حفظ سجلات الاختبار في قاعدة بيانات MySQL
CREATE TABLE IF NOT EXISTS hosting_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    record_text VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

