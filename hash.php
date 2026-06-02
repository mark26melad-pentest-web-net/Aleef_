<?php
// ملف مؤقت لتشفير كلمة مرور - احذفه بعد الاستخدام
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = $_POST['password'];
    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        echo "<div style='direction:ltr; background:#eef5ea; padding:15px; border-radius:20px; margin-top:20px; word-break:break-all;'>";
        echo "<strong>النص المشفر (انسخه):</strong><br>";
        echo htmlspecialchars($hashed);
        echo "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تشفير كلمة المرور - مؤقت</title>
    <style>
        body { font-family: 'Cairo', sans-serif; background: #fef9e8; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background: white; padding: 30px; border-radius: 30px; width: 90%; max-width: 500px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 15px 0; border-radius: 60px; border: 1px solid #ddd; }
        button { background: #4c8b3c; color: white; padding: 12px 20px; border: none; border-radius: 60px; cursor: pointer; }
        .warning { background: #ffe5e5; color: #c0392b; padding: 10px; border-radius: 20px; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="container">
    <h2>🔐 توليد كلمة مرور مشفرة</h2>
    <div class="warning">⚠️ هذا ملف مؤقت – احذفه فور الانتهاء من استخدامه لأسباب أمنية.</div>
    <form method="post">
        <input type="text" name="password" placeholder="أدخل كلمة المرور المراد تشفيرها" required>
        <button type="submit">تشفير</button>
    </form>
    <p style="margin-top: 20px; font-size: 0.9rem;">بعد التشفير، انسخ النص الطويل والصقه في حقل `password` بجدول `users` في phpMyAdmin.</p>
</div>
</body>
</html>