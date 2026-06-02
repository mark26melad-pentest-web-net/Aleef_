<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/includes/config.php';

$category = $_GET['category'] ?? '';
$stmt = $category ? $pdo->prepare("SELECT * FROM products WHERE category = ?") : $pdo->query("SELECT * FROM products");
$category ? $stmt->execute([$category]) : null;
$products = $category ? $stmt->fetchAll() : $stmt->fetchAll();
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>التبني - Aleef</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="main-container">
    <div class="status-bar"><span>11:11</span><span><i class="fas fa-signal"></i> <i class="fas fa-battery-full"></i></span></div>
    <div class="app-header">
        <a href="index.php" class="back-link"><i class="fas fa-arrow-right"></i> رجوع</a>
        <div class="logo">تبنَّ</div>
        <div></div>
    </div>
    <div class="section">
        <div class="section-header"><span>Category</span><a href="adopt.php">view all</a></div>
        <div class="category-icons">
            <a href="adopt.php?category=قطط" class="category-icon">🐱 قطط</a>
            <a href="adopt.php?category=كلاب" class="category-icon">🐶 كلاب</a>
            <a href="adopt.php?category=طيور" class="category-icon">🐦 طيور</a>
            <a href="adopt.php?category=أرانب" class="category-icon">🐰 أرانب</a>
        </div>
    </div>
    <div class="product-grid" style="padding:0 20px;">
        <?php foreach($products as $p): ?>
        <div class="product-card">
            <div class="img-placeholder"><img src="assets/images/<?= htmlspecialchars($p['image']??'placeholder.jpg') ?>"></div>
            <h4><?= htmlspecialchars($p['name']) ?></h4>
            <div class="price">$<?= number_format($p['price'],2) ?></div>
            <a href="details.php?id=<?= $p['id'] ?>" class="btn-sm">تبنى الآن</a>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="bottom-nav">
        <a href="index.php" class="nav-item"><i class="fas fa-home"></i><div>Home</div></a>
        <a href="adopt.php" class="nav-item active"><i class="fas fa-paw"></i><div>Adopt</div></a>
        <a href="vet.php" class="nav-item"><i class="fas fa-clinic-medical"></i><div>Vet</div></a>
        <a href="profile.php" class="nav-item"><i class="fas fa-user"></i><div>Profile</div></a>
        <a href="settings.php" class="nav-item"><i class="fas fa-cog"></i><div>Setting</div></a>
    </div>
</div>
</body>
</html>