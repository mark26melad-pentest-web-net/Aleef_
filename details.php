<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/includes/config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) { header('Location: adopt.php'); exit; }
$message = '';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $check = $pdo->prepare("SELECT id FROM adoption_requests WHERE user_id=? AND product_id=?");
    $check->execute([$_SESSION['user_id'],$id]);
    if($check->fetch()) $message='قدمت طلباً مسبقاً';
    else {
        $ins = $pdo->prepare("INSERT INTO adoption_requests (user_id,product_id) VALUES (?,?)");
        $ins->execute([$_SESSION['user_id'],$id]) ? $message='تم إرسال طلبك' : $message='حدث خطأ';
    }
}
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']) ?> - Aleef</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="main-container">
    <div class="status-bar"><span>11:11</span><span><i class="fas fa-signal"></i> <i class="fas fa-battery-full"></i></span></div>
    <div class="app-header">
        <a href="adopt.php" class="back-link"><i class="fas fa-arrow-right"></i> العودة</a>
        <div class="logo">تفاصيل</div>
        <div></div>
    </div>
    <div class="detail-container">
        <div class="detail-img"><img src="assets/images/<?= htmlspecialchars($product['image']??'placeholder.jpg') ?>"></div>
        <h2><?= htmlspecialchars($product['name']) ?></h2>
        <p><strong>الفئة:</strong> <?= htmlspecialchars($product['category']) ?></p>
        <p><?= nl2br(htmlspecialchars($product['description']??'')) ?></p>
        <div class="price">$<?= number_format($product['price'],2) ?></div>
        <?php if($message) echo '<div class="message">'.$message.'</div>'; ?>
        <form method="post"><button type="submit" class="btn-large">🐾 تقديم طلب تبني</button></form>
    </div>
    <div class="bottom-nav">
        <a href="index.php" class="nav-item"><i class="fas fa-home"></i><div>Home</div></a>
        <a href="adopt.php" class="nav-item"><i class="fas fa-paw"></i><div>Adopt</div></a>
        <a href="vet.php" class="nav-item"><i class="fas fa-clinic-medical"></i><div>Vet</div></a>
        <a href="profile.php" class="nav-item"><i class="fas fa-user"></i><div>Profile</div></a>
        <a href="settings.php" class="nav-item"><i class="fas fa-cog"></i><div>Setting</div></a>
    </div>
</div>
</body>
</html>