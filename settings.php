<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/includes/config.php';
$user_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if (!empty($new_pass)) {
        if ($new_pass === $confirm_pass) {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET fullname=?, email=?, password=? WHERE id=?");
            $stmt->execute([$fullname, $email, $hashed, $user_id]);
            $_SESSION['fullname'] = $fullname;
            $message = "تم تحديث البيانات وكلمة المرور بنجاح.";
        } else {
            $message = "كلمتا المرور غير متطابقتين.";
        }
    } else {
        $stmt = $pdo->prepare("UPDATE users SET fullname=?, email=? WHERE id=?");
        $stmt->execute([$fullname, $email, $user_id]);
        $_SESSION['fullname'] = $fullname;
        $message = "تم تحديث البيانات بنجاح.";
    }
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إعدادات الحساب - Aleef</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .form-card { max-width: 500px; margin: 2rem auto; background: white; padding: 2rem; border-radius: 30px; }
        .form-group input { width: 100%; padding: 12px; margin: 8px 0; border-radius: 60px; border: 1px solid #ddd; }
        .btn-primary { background: #4c8b3c; color: white; padding: 12px; border: none; border-radius: 60px; width: 100%; }
        .bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; max-width: 600px; margin: 0 auto; background: white; display: flex; justify-content: space-around; padding: 10px; border-top: 1px solid #eee; }
        .nav-item { text-align: center; color: #888; text-decoration: none; font-size: 0.75rem; }
        .nav-item i { font-size: 1.4rem; display: block; }
        .nav-item.active { color: #4c8b3c; }
    </style>
</head>
<body>
<div class="form-card">
    <h2 style="text-align:center;">⚙️ إعدادات الحساب</h2>
    <?php if($message): ?><div style="background:#d4edda; padding:12px; border-radius:30px; margin-bottom:15px;"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <form method="post">
        <div class="form-group"><input type="text" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required placeholder="الاسم الكامل"></div>
        <div class="form-group"><input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required placeholder="البريد الإلكتروني"></div>
        <div class="form-group"><input type="password" name="new_password" placeholder="كلمة مرور جديدة (اختياري)"></div>
        <div class="form-group"><input type="password" name="confirm_password" placeholder="تأكيد كلمة المرور الجديدة"></div>
        <button type="submit" class="btn-primary">حفظ التغييرات</button>
    </form>
    <div style="text-align:center; margin-top:20px;"><a href="profile.php" style="color:#4c8b3c;">← رجوع للملف الشخصي</a></div>
    <div style="text-align:center; margin-top:10px;"><a href="logout.php" style="color:#e74c3c;">تسجيل الخروج</a></div>
</div>
<div class="bottom-nav">
    <a href="index.php" class="nav-item"><i class="fas fa-home"></i><div>Home</div></a>
    <a href="adopt.php" class="nav-item"><i class="fas fa-paw"></i><div>Adopt</div></a>
    <a href="vet.php" class="nav-item"><i class="fas fa-clinic-medical"></i><div>Vet</div></a>
    <a href="profile.php" class="nav-item"><i class="fas fa-user"></i><div>Profile</div></a>
    <a href="settings.php" class="nav-item active"><i class="fas fa-cog"></i><div>Setting</div></a>
</div>
</body>
</html>