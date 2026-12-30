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

    $createSql = "CREATE TABLE IF NOT EXISTS hosting_records (
        id INT AUTO_INCREMENT PRIMARY KEY,
        record_text VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    if (!$conn->query($createSql)) {
        $dbError = 'حدث خطأ أثناء تجهيز جدول قاعدة البيانات.';
    } else {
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
            header('Location: index.php');
            exit;
        }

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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #070b14;
            --card: rgba(15, 23, 42, 0.72);
            --card-border: rgba(56, 189, 248, 0.16);
            --accent: #38bdf8;
            --accent-2: #818cf8;
            --text: #f8fafc;
            --muted: #94a3b8;
            --success: #22c55e;
            --error: #ef4444;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            line-height: 1.7;
        }

        .bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(56, 189, 248, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.04) 1px, transparent 1px);
            background-size: 48px 48px;
            z-index: -2;
            mask-image: radial-gradient(circle at center, black 40%, transparent 90%);
        }

        #particlesCanvas {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
        }

        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            z-index: -2;
            opacity: 0.45;
            animation: floatOrb 12s ease-in-out infinite alternate;
        }

        .orb-1 {
            width: 340px;
            height: 340px;
            background: rgba(34, 197, 94, 0.22);
            top: -80px;
            right: -60px;
        }

        .orb-2 {
            width: 380px;
            height: 380px;
            background: rgba(56, 189, 248, 0.22);
            bottom: -100px;
            left: -80px;
            animation-delay: -5s;
        }

        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(30px, 40px) scale(1.12); }
        }

        .navbar {
            position: sticky;
            top: 16px;
            z-index: 50;
            max-width: 1050px;
            margin: 16px auto 0;
            padding: 12px 22px;
            background: rgba(15, 23, 42, 0.78);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 1.05rem;
            color: var(--text);
            text-decoration: none;
        }

        .pulse-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--success);
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        .nav-links {
            display: flex;
            gap: 18px;
            list-style: none;
        }

        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 600;
            transition: color 0.25s;
        }

        .nav-links a:hover { color: var(--accent); }

        .wrapper {
            max-width: 1050px;
            margin: 0 auto;
            padding: 36px 20px 60px;
        }

        .hero {
            text-align: center;
            padding: 48px 24px 40px;
            background: var(--card);
            backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 26px;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.6);
            position: relative;
            overflow: hidden;
            margin-bottom: 34px;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: -50%;
            width: 200%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--success), var(--accent), transparent);
            animation: scanline 4s linear infinite;
        }

        @keyframes scanline {
            0% { transform: translateX(-30%); }
            100% { transform: translateX(30%); }
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(34, 197, 94, 0.14);
            color: #4ade80;
            padding: 7px 18px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 700;
            margin-bottom: 18px;
            border: 1px solid rgba(34, 197, 94, 0.35);
        }

        h1 {
            font-size: clamp(1.9rem, 4vw, 2.8rem);
            font-weight: 800;
            margin-bottom: 14px;
            background: linear-gradient(120deg, #ffffff 20%, #4ade80 60%, #38bdf8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            color: var(--muted);
            font-size: 1.06rem;
            max-width: 680px;
            margin: 0 auto 12px;
        }

        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 36px 0 18px;
        }

        .section-title h2 { font-size: 1.45rem; font-weight: 800; }

        .section-title span.tag {
            font-size: 0.8rem;
            color: var(--accent);
            background: rgba(56, 189, 248, 0.1);
            padding: 4px 12px;
            border-radius: 20px;
            border: 1px solid rgba(56, 189, 248, 0.2);
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 18px;
        }

        .member-card {
            background: var(--card);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.07);
            padding: 26px 20px;
            border-radius: 20px;
            text-align: center;
            transition: transform 0.3s, border-color 0.3s, box-shadow 0.3s;
        }

        .member-card:hover {
            transform: translateY(-6px);
            border-color: var(--success);
            box-shadow: 0 14px 30px -10px rgba(34, 197, 94, 0.25);
        }

        .avatar {
            width: 64px;
            height: 64px;
            margin: 0 auto 14px;
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.25), rgba(56, 189, 248, 0.25));
            color: #fff;
            border: 2px solid rgba(74, 222, 128, 0.5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .member-name { font-size: 1.15rem; font-weight: 700; }
        .member-role { font-size: 0.88rem; color: var(--muted); margin-top: 4px; }

        .test-box {
            background: var(--card);
            backdrop-filter: blur(14px);
            border: 1px solid var(--card-border);
            border-radius: 22px;
            padding: 28px;
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
        }

        .test-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
        }

        .test-header h3 { color: var(--accent); font-size: 1.15rem; font-weight: 700; }

        .status-pill {
            font-size: 0.82rem;
            padding: 5px 14px;
            border-radius: 20px;
            font-weight: 600;
        }

        .status-pill.ok { background: rgba(34, 197, 94, 0.15); color: var(--success); }
        .status-pill.err { background: rgba(239, 68, 68, 0.15); color: var(--error); }

        .alert-error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 14px;
            font-size: 0.92rem;
        }

        .form-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        input[type="text"] {
            flex: 1;
            min-width: 220px;
            padding: 13px 18px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(7, 11, 20, 0.75);
            color: var(--text);
            font-size: 1rem;
            outline: none;
            transition: border-color 0.25s, box-shadow 0.25s;
        }

        input[type="text"]:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18);
        }

        .btn-primary {
            padding: 13px 26px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, #4ade80, #38bdf8);
            color: #070b14;
            font-weight: 800;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(74, 222, 128, 0.3);
        }

        .btn-primary:disabled { opacity: 0.55; cursor: not-allowed; }

        .records-list {
            margin-top: 20px;
            list-style: none;
        }

        .records-list li {
            background: rgba(255, 255, 255, 0.04);
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border-right: 4px solid #4ade80;
            font-size: 0.96rem;
            animation: slideIn 0.35s ease forwards;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .footer {
            margin-top: 48px;
            text-align: center;
            color: var(--muted);
            font-size: 0.88rem;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
        }

        @media (max-width: 640px) {
            .nav-links { display: none; }
            .hero { padding: 36px 16px; }
        }
    </style>
</head>
<body>

    <div class="bg-grid"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <canvas id="particlesCanvas"></canvas>

    <nav class="navbar">
        <a href="#top" class="brand">
            <span class="pulse-dot"></span>
            <span>مشروع الاستضافة السحابية</span>
        </a>
        <ul class="nav-links">
            <li><a href="#team">الفريق</a></li>
            <li><a href="#test-log">قاعدة البيانات</a></li>
        </ul>
    </nav>

    <main class="wrapper" id="top">
        <section class="hero">
            <div class="badge">🗄️ تكليف الاستضافة السحابية • InfinityFree + MySQL</div>
            <h1>مشروع استضافة الويب وقواعد البيانات</h1>
            <p class="subtitle">
                نسخة PHP مرتبطة مباشرة بقاعدة بيانات <strong>MySQL</strong> لحفظ السجلات واسترجاعها بشكل دائم عند تحديث الصفحة.
            </p>
        </section>

        <div class="section-title" id="team">
            <h2>👥 فريق إعداد وتنفيذ المشروع</h2>
            <span class="tag">فريق العمل</span>
        </div>

        <section class="team-grid">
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
        </section>

        <div class="section-title" id="test-log">
            <h2>🧪 سجل اختبار حفظ البيانات (MySQL)</h2>
            <span class="tag">قاعدة بيانات MySQL</span>
        </div>

        <section class="test-box">
            <div class="test-header">
                <h3>أدخل قيمة اختبار مميزة وتأكد من بقائها بعد تحديث الصفحة</h3>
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
                <button type="submit" class="btn-primary" <?= $dbError ? 'disabled' : '' ?>>حفظ في MySQL</button>
            </form>

            <ul class="records-list">
                <?php if (empty($records) && !$dbError): ?>
                    <li style="color:#94a3b8;">لا توجد سجلات محفوظة بعد.</li>
                <?php else: ?>
                    <?php foreach ($records as $item): ?>
                        <li>
                            <span><?= htmlspecialchars($item['record_text'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span style="color:#94a3b8;font-size:0.82rem"><?= htmlspecialchars($item['created_at'], ENT_QUOTES, 'UTF-8') ?></span>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </section>

        <footer class="footer">
            جميع الحقوق محفوظة © 2026 | متصل بـ PHP &amp; MySQL
        </footer>
    </main>

    <script>
        const canvas = document.getElementById('particlesCanvas');
        const ctx = canvas.getContext('2d');
        let particles = [];
        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();
        const count = Math.min(40, Math.floor(window.innerWidth / 30));
        for (let i = 0; i < count; i++) {
            particles.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                vx: (Math.random() - 0.5) * 0.45,
                vy: (Math.random() - 0.5) * 0.45,
                r: Math.random() * 1.8 + 0.8
            });
        }
        function animateParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            for (let i = 0; i < particles.length; i++) {
                const p = particles[i];
                p.x += p.vx;
                p.y += p.vy;
                if (p.x < 0 || p.x > canvas.width) p.vx *= -1;
                if (p.y < 0 || p.y > canvas.height) p.vy *= -1;
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(74, 222, 128, 0.4)';
                ctx.fill();
                for (let j = i + 1; j < particles.length; j++) {
                    const p2 = particles[j];
                    const dist = Math.hypot(p.x - p2.x, p.y - p2.y);
                    if (dist < 130) {
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(p2.x, p2.y);
                        ctx.strokeStyle = `rgba(56, 189, 248, ${0.1 * (1 - dist / 130)})`;
                        ctx.lineWidth = 0.8;
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(animateParticles);
        }
        animateParticles();
    </script>
</body>
</html>
