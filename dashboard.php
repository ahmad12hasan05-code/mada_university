<?php
declare(strict_types=1);

require __DIR__ . '/api/bootstrap.php';
start_student_session();

if (!isset($_SESSION['student_id']) || !is_string($_SESSION['student_id'])) {
    header('Location: index.html#login');
    exit;
}

$student = null;
$databaseError = false;
try {
    $statement = student_database()->prepare(
        'SELECT student_id, name, deducted_hours, gpa FROM student WHERE student_id = :student_id LIMIT 1'
    );
    $statement->execute(['student_id' => $_SESSION['student_id']]);
    $student = $statement->fetch();
} catch (PDOException | RuntimeException $error) {
    error_log('Student dashboard database error: ' . $error->getMessage());
    $databaseError = true;
}

if (!$databaseError && !$student) {
    $_SESSION = [];
    session_destroy();
    header('Location: index.html#login');
    exit;
}

function escape_html($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الطالب | جامعة المدى</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="dashboard-page">
    <nav class="dashboard-nav">
        <div class="label1"><label> AL MADA UNIVERSITY </label></div>
        <ul>
            <li>
                <form action="api/logout.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= escape_html($_SESSION['csrf_token'] ?? '') ?>">
                    <button class="dashboard-logout" type="submit">تسجيل الخروج</button>
                </form>
            </li>
        </ul>
    </nav>

    <main class="dashboard-main">
        <?php if ($databaseError): ?>
            <h1>تعذر تحميل بيانات الطالب</h1>
            <p class="dashboard-notice">تحقق من إعدادات الاتصال وبنية جدول student، ثم حاول مجددًا.</p>
        <?php else: ?>
            <header class="dashboard-heading">
                <h1>لوحة الطالب</h1>
                <p class="dashboard-subtitle">أهلًا، <?= escape_html($student['name'] ?? 'الطالب') ?></p>
            </header>

            <section class="dashboard-grid" aria-label="بيانات الطالب الأكاديمية">
                <article class="dashboard-card">
                    <span class="dashboard-label">اسم الطالب</span>
                    <h2 class="dashboard-value"><?= escape_html($student['name'] ?? '—') ?></h2>
                    <p class="dashboard-detail">الرقم الجامعي: <?= escape_html($student['student_id'] ?? '—') ?></p>
                </article>
                <article class="dashboard-card">
                    <span class="dashboard-label">الساعات المقتطعة</span>
                    <h2 class="dashboard-value"><?= escape_html($student['deducted_hours'] ?? '—') ?> <span>ساعة</span></h2>
                    <p class="dashboard-detail">إجمالي الساعات المحتسبة</p>
                </article>
                <article class="dashboard-card">
                    <span class="dashboard-label">المعدل التراكمي</span>
                    <h2 class="dashboard-value"><?= escape_html($student['gpa'] ?? '—') ?></h2>
                    <p class="dashboard-detail">المعدل المسجل في قاعدة البيانات</p>
                </article>
            </section>
        <?php endif; ?>
    </main>

    <footer>
        <a href="">instagram</a>
        <a href="">facebook</a>
        <a href="">gmail</a>
        <p>Made With Love by ahmad hasan © 2027</p>
    </footer>
</body>
</html>
