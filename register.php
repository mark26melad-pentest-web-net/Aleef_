<?php
session_start();
// إذا كان المستخدم مسجلاً بالفعل، اذهب إلى الرئيسية
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'includes/config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($fullname) || empty($email) || empty($password)) {
        $error = 'جميع الحقول مطلوبة';
    } elseif ($password !== $confirm) {
        $error = 'كلمة المرور غير متطابقة';
    } else {
        // التحقق إذا كان البريد موجوداً
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'البريد الإلكتروني مسجل بالفعل';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$fullname, $email, $hashed])) {
                // تسجيل الدخول التلقائي بعد إنشاء الحساب
                $userId = $pdo->lastInsertId();
                $_SESSION['user_id'] = $userId;
                $_SESSION['fullname'] = $fullname;
                $_SESSION['role'] = 'user'; // دور افتراضي
                header('Location: index.php');
                exit;
            } else {
                $error = 'حدث خطأ، حاول مرة أخرى';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب - Aleef</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background: #fef9e8; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 30px; width: 90%; max-width: 400px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border-radius: 60px; border: 1px solid #ddd; }
        button { background: #4c8b3c; color: white; padding: 12px; border: none; border-radius: 60px; width: 100%; }
        .error { color: #e74c3c; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="card">
    <h2>🐾 إنشاء حساب جديد</h2>
    <?php if ($error) echo '<div class="error">' . htmlspecialchars($error) . '</div>'; ?>
    <form method="post">
        <input type="text" name="fullname" placeholder="الاسم الكامل" required>
        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <input type="password" name="confirm_password" placeholder="تأكيد كلمة المرور" required>
        <button type="submit">تسجيل</button>
    </form>
    <p>لديك حساب؟ <a href="login.php">تسجيل الدخول</a></p>
</div>
</body>
</html>