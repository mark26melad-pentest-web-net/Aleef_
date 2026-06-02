<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: ../login.php'); exit; }
require_once '../includes/config.php';

$productCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$pendingRequests = $pdo->query("SELECT COUNT(*) FROM adoption_requests WHERE status='pending'")->fetchColumn();
$clinicCount = $pdo->query("SELECT COUNT(*) FROM clinics")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم المدير - Aleef</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-wrapper">
    <div class="admin-header">
        <div class="logo">🐾 Aleef Admin</div>
        <div>
            <span style="background:#eef5ea; padding:8px 20px; border-radius:40px;">
                <i class="fas fa-user-shield"></i> <?= htmlspecialchars($_SESSION['fullname']) ?>
            </span>
            <a href="../logout.php" style="margin-right:15px; color:#d9534f;"><i class="fas fa-sign-out-alt"></i> خروج</a>
        </div>
    </div>

    <div class="admin-stats">
        <div class="stat-card"><i class="fas fa-box"></i><h3><?= $productCount ?></h3><p>منتج</p></div>
        <div class="stat-card"><i class="fas fa-users"></i><h3><?= $userCount ?></h3><p>مستخدم</p></div>
        <div class="stat-card"><i class="fas fa-clock"></i><h3><?= $pendingRequests ?></h3><p>طلبات معلقة</p></div>
        <div class="stat-card"><i class="fas fa-hospital"></i><h3><?= $clinicCount ?></h3><p>عيادة</p></div>
    </div>

    <div class="admin-menu">
        <a href="products.php" class="admin-card"><i class="fas fa-paw"></i><h3>إدارة المنتجات</h3><p>إضافة، تعديل، حذف</p></a>
        <a href="clinics.php" class="admin-card"><i class="fas fa-clinic-medical"></i><h3>إدارة العيادات</h3><p>إضافة، تعديل، حذف</p></a>
        <a href="requests.php" class="admin-card"><i class="fas fa-file-signature"></i><h3>طلبات التبني</h3><p>مراجعة وقبول/رفض</p></a>
        <a href="users.php" class="admin-card"><i class="fas fa-user-cog"></i><h3>المستخدمين</h3><p>عرض، ترقية، حذف</p></a>
    </div>
</div>
</body>
</html>