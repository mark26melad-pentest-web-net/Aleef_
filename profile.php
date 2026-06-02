<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/includes/config.php';

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT id, fullname, email, role, created_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$requests = $pdo->prepare("
    SELECT adoption_requests.*, products.name as product_name 
    FROM adoption_requests 
    JOIN products ON adoption_requests.product_id = products.id 
    WHERE adoption_requests.user_id = ? 
    ORDER BY adoption_requests.request_date DESC
");
$requests->execute([$user_id]);
$myRequests = $requests->fetchAll();

$joinedDate = 'تاريخ غير معروف';
if (!empty($user['created_at']) && $user['created_at'] !== null) {
    $joinedDate = date('Y-m-d', strtotime($user['created_at']));
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ملفي الشخصي - Aleef</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .profile-container { max-width: 600px; margin: auto; background: #fff; border-radius: 30px; padding: 20px; margin-top: 20px; }
        .avatar { font-size: 80px; color: #4c8b3c; text-align: center; }
        .info { text-align: center; margin: 15px 0; }
        .request-card { background: #fef9e8; border-radius: 20px; padding: 12px; margin-bottom: 12px; }
        .status-pending { color: #e67e22; }
        .status-approved { color: #2ecc71; }
        .status-rejected { color: #e74c3c; }
        .bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; max-width: 600px; margin: 0 auto; background: white; display: flex; justify-content: space-around; padding: 10px; border-top: 1px solid #eee; }
        .nav-item { text-align: center; color: #888; text-decoration: none; font-size: 0.75rem; }
        .nav-item i { font-size: 1.4rem; display: block; }
        .nav-item.active { color: #4c8b3c; }
    </style>
</head>
<body>
<div class="profile-container">
    <div class="avatar"><i class="fas fa-user-circle"></i></div>
    <div class="info">
        <h2><?= htmlspecialchars($user['fullname']) ?></h2>
        <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($user['email']) ?></p>
        <p><i class="fas fa-calendar-alt"></i> عضو منذ: <?= $joinedDate ?></p>
        <a href="settings.php" class="btn-custom" style="background:#4c8b3c; color:white; padding:8px 20px; border-radius:30px; text-decoration:none;">تعديل الملف</a>
        <a href="logout.php" style="display:block; margin-top:10px; color:#e74c3c;"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</a>
    </div>
    <h3>📋 طلبات التبني</h3>
    <?php if(count($myRequests) == 0): ?>
        <p>لا توجد طلبات بعد</p>
    <?php else: ?>
        <?php foreach($myRequests as $req): ?>
        <div class="request-card">
            <strong><?= htmlspecialchars($req['product_name']) ?></strong><br>
            التاريخ: <?= date('Y-m-d', strtotime($req['request_date'])) ?><br>
            الحالة: <span class="status-<?= $req['status'] ?>">
                <?= $req['status'] == 'pending' ? 'قيد المراجعة' : ($req['status'] == 'approved' ? 'تم الموافقة' : 'مرفوض') ?>
            </span>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<div class="bottom-nav">
    <a href="index.php" class="nav-item"><i class="fas fa-home"></i><div>Home</div></a>
    <a href="adopt.php" class="nav-item"><i class="fas fa-paw"></i><div>Adopt</div></a>
    <a href="vet.php" class="nav-item"><i class="fas fa-clinic-medical"></i><div>Vet</div></a>
    <a href="profile.php" class="nav-item active"><i class="fas fa-user"></i><div>Profile</div></a>
    <a href="settings.php" class="nav-item"><i class="fas fa-cog"></i><div>Setting</div></a>
</div>
</body>
</html>