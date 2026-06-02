<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/includes/config.php';
$clinics = $pdo->query("SELECT * FROM clinics ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>العيادات البيطرية - Aleef</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .clinic-list { padding: 20px; }
        .clinic-item { background: white; border-radius: 24px; margin-bottom: 16px; padding: 16px; display: flex; gap: 15px; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .clinic-icon { font-size: 48px; }
        .bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; max-width: 600px; margin: 0 auto; background: white; display: flex; justify-content: space-around; padding: 10px; border-top: 1px solid #eee; }
        .nav-item { text-align: center; color: #888; text-decoration: none; font-size: 0.75rem; }
        .nav-item i { font-size: 1.4rem; display: block; }
        .nav-item.active { color: #4c8b3c; }
    </style>
</head>
<body>
<div class="container" style="max-width: 600px; margin: auto;">
    <div class="main-header">
        <a href="index.php" style="color:#4c8b3c;"><i class="fas fa-arrow-right"></i> رجوع</a>
        <div class="logo">عيادات بيطرية</div>
        <div></div>
    </div>
    <div class="clinic-list">
        <?php foreach($clinics as $clinic): ?>
        <div class="clinic-item">
            <div class="clinic-icon"><i class="fas fa-hospital-user"></i></div>
            <div class="clinic-info">
                <h3><?= htmlspecialchars($clinic['name']) ?></h3>
                <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($clinic['address']) ?></p>
                <p><i class="fas fa-phone"></i> <?= htmlspecialchars($clinic['phone']) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="bottom-nav">
        <a href="index.php" class="nav-item"><i class="fas fa-home"></i><div>Home</div></a>
        <a href="adopt.php" class="nav-item"><i class="fas fa-paw"></i><div>Adopt</div></a>
        <a href="vet.php" class="nav-item active"><i class="fas fa-clinic-medical"></i><div>Vet</div></a>
        <a href="profile.php" class="nav-item"><i class="fas fa-user"></i><div>Profile</div></a>
        <a href="settings.php" class="nav-item"><i class="fas fa-cog"></i><div>Setting</div></a>
    </div>
</div>
</body>
</html>