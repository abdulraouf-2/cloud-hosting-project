<?php
require_once __DIR__ . '/config.php';

$dbError = null;
$records = [];

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    $dbError = 'تعذر الاتصال بقاعدة البيانات: تأكد من تعديل ملف config.php ببيانات InfinityFree الصحيحة.';
} else {
    $conn->set_charset('utf8mb4');

    // إنشاء الجدول تلقائياً إذا لم يكن موجوداً
    $createSql = "CREATE TABLE IF NOT EXISTS hosting_records (
        id INT AUTO_INCREMENT PRIMARY KEY,
        record_text VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    if (!$conn->query($createSql)) {
        $dbError = 'حدث خطأ أثناء تجهيز جدول قاعدة البيانات.';
    } else {
        // معالجة إضافة سجل جديد
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['record_text'])) {
            $text = trim($_POST['record_text']);
            if ($text !== '') {
                $stmt = $conn->prepare('INSERT INTO hosting_records (record_text) VALUES (?)');
                if ($stmt) {
                    $stmt->bind_param('s', $text);
                    $stmt->execute();
                    $stmt->close();
                }
            }
            // إعادة التوجيه لمنع تكرار الإرسال عند تحديث الصفحة (Refresh)
            header('Location: index.php');
            exit;
        }

        // جلب جميع السجلات من قاعدة البيانات
        $result = $conn->query('SELECT record_text, created_at FROM hosting_records ORDER BY id DESC');
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $records[] = $row;
            }
            $result->free();
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مشروع الاستضافة السحابية | InfinityFree MySQL</title>
    <style>
        :root {
            --bg: #0f172a;
            --card: #1e293b;
            --accent: #38bdf8;
            --accent-hover: #0284c7;
            --text: #f8fafc;
            --muted: #94a3b8;
            --success: #22c55e;
            --error: #ef4444;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background-image: radial-gradient(circle at top right, rgba(56, 189, 248, 0.12), transparent 40%),
                              radial-gradient(circle at bottom left, rgba(14, 165, 233, 0.08), transparent 40%);
        }

        .container {
            max-width: 850px;
            width: 100%;
            background: var(--card);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

        .badge {
            display: inline-block;
            background: rgba(56, 189, 248, 0.15);
            color: var(--accent);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 16px;
            border: 1px solid rgba(56, 189, 248, 0.3);
        }

        h1 {
            font-size: 2.2rem;
            margin-bottom: 12px;
            background: linear-gradient(90deg, #ffffff, #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        p.subtitle {
            color: var(--muted);
            font-size: 1.05rem;
            margin-bottom: 30px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 35px;
        }

        .member-card {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 14px;
            transition: transform 0.2s, border-color 0.2s;
        }

        .member-card:hover {
            transform: translateY(-4px);
            border-color: var(--accent);
        }

        .avatar {
            width: 50px;
            height: 50px;
            margin: 0 auto 12px;
            background: rgba(56, 189, 248, 0.15);
            color: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            font-weight: bold;
        }

        .member-name {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .member-role {
            font-size: 0.85rem;
            color: var(--muted);
            margin-top: 4px;
        }

        .test-box {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(56, 189, 248, 0.2);
            border-radius: 16px;
            padding: 25px;
            text-align: right;
        }

        .test-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }

        .test-box h3 {
            color: var(--accent);
            font-size: 1.1rem;
        }

        .status-pill {
            font-size: 0.8rem;
            padding: 4px 12px;
            border-radius: 20px;
        }

        .status-pill.ok {
            background: rgba(34, 197, 94, 0.15);
            color: var(--success);
        }

        .status-pill.err {
            background: rgba(239, 68, 68, 0.15);
            color: var(--error);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 14px;
            font-size: 0.9rem;
        }

        .form-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        input[type="text"] {
            flex: 1;
            min-width: 220px;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background: var(--card);
            color: var(--text);
            font-size: 1rem;
            outline: none;
        }

        input[type="text"]:focus {
            border-color: var(--accent);
        }

        button {
            padding: 12px 24px;
            border-radius: 10px;
            border: none;
            background: var(--accent);
            color: #0f172a;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        button:hover:not(:disabled) {
            background: var(--accent-hover);
            color: #fff;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .records-list {
            margin-top: 18px;
            list-style: none;
        }

        .records-list li {
            background: rgba(255, 255, 255, 0.04);
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            border-right: 3px solid var(--accent);
            font-size: 0.95rem;
        }

        .footer {
            margin-top: 25px;
            color: var(--muted);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="badge">🗄️ تكليف الاستضافة السحابية | InfinityFree + MySQL</div>
        <h1>مشروع استضافة الويب وقواعد البيانات</h1>
        <p class="subtitle">نسخة PHP مرتبطة بقاعدة بيانات MySQL لحفظ البيانات بشكل دائم</p>

        <div class="team-grid">
            <div class="member-card">
                <div class="avatar">ع</div>
                <div class="member-name">عبدالرؤوف قحطان</div>
                <div class="member-role">إعداد وتنفيذ المشروع</div>
            </div>
            <div class="member-card">
                <div class="avatar">ع</div>
                <div class="member-name">عبدالرحمن الجعدي</div>
                <div class="member-role">إعداد وتنفيذ المشروع</div>
            </div>
            <div class="member-card">
                <div class="avatar">خ</div>
                <div class="member-name">خالد الصفري</div>
                <div class="member-role">إعداد وتنفيذ المشروع</div>
            </div>
        </div>

        <div class="test-box">
            <div class="test-header">
                <h3>🧪 سجل اختبار حفظ البيانات (MySQL)</h3>
                <?php if ($dbError): ?>
                    <span class="status-pill err">غير متصل بقاعدة البيانات</span>
                <?php else: ?>
                    <span class="status-pill ok">متصل بـ MySQL ✓</span>
                <?php endif; ?>
            </div>

            <?php if ($dbError): ?>
                <div class="alert-error"><?= htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php" class="form-group">
                <input type="text" name="record_text" placeholder="أدخل قيمة اختبار مميزة (مثال: عبدالرؤوف - كود 2026)" required <?= $dbError ? 'disabled' : '' ?>>
                <button type="submit" <?= $dbError ? 'disabled' : '' ?>>حفظ في MySQL</button>
            </form>

            <ul class="records-list">
                <?php if (empty($records) && !$dbError): ?>
                    <li style="color:#94a3b8;">لا توجد سجلات محفوظة بعد.</li>
                <?php else: ?>
                    <?php foreach ($records as $item): ?>
                        <li>
                            <span><?= htmlspecialchars($item['record_text'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span style="color:#94a3b8;font-size:0.8rem"><?= htmlspecialchars($item['created_at'], ENT_QUOTES, 'UTF-8') ?></span>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>

        <div class="footer">
            جميع الحقوق محفوظة © 2026 | متصل بـ PHP &amp; MySQL
        </div>
    </div>

</body>
</html>

