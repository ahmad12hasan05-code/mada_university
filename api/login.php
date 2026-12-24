<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
start_student_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    send_json_response(405, ['message' => 'طريقة الطلب غير مسموحة.']);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    send_json_response(400, ['message' => 'بيانات تسجيل الدخول غير صالحة.']);
}

$studentId = $input['student_id'] ?? null;
$password = $input['password'] ?? null;
if (
    !is_string($studentId)
    || trim($studentId) === ''
    || !is_string($password)
    || $password === ''
) {
    send_json_response(400, ['message' => 'أدخل الرقم الجامعي والرمز.']);
}

try {
    $statement = student_database()->prepare(
        'SELECT student_id, password_hash FROM student WHERE student_id = :student_id LIMIT 1'
    );
    $statement->execute(['student_id' => trim($studentId)]);
    $student = $statement->fetch();

    if (
        !$student
        || !is_string($student['password_hash'] ?? null)
        || !password_verify($password, $student['password_hash'])
    ) {
        send_json_response(401, ['message' => 'الرقم الجامعي أو الرمز غير صحيح.']);
    }

    session_regenerate_id(true);
    $_SESSION['student_id'] = (string) $student['student_id'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    send_json_response(200, ['ok' => true]);
} catch (PDOException | RuntimeException $error) {
    error_log('Student login database error: ' . $error->getMessage());
    send_json_response(500, [
        'message' => 'تعذر الاتصال بقاعدة البيانات. تحقق من الإعدادات وتشغيل MySQL.',
    ]);
}
