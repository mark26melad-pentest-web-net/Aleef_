<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: ../login.php'); exit; }
require_once '../includes/config.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = floatval($_POST['price']);
    $description = trim($_POST['description']);
    $is_best_seller = isset($_POST['is_best_seller']) ? 1 : 0;
    
    $image_name = 'placeholder.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $image_name = time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $image_name);
        } else {
            $message = 'نوع الملف غير مسموح (jpg, png, gif)';
        }
    }
    
    if (empty($name) || empty($category) || $price <= 0) {
        $message = 'يرجى ملء جميع الحقول الأساسية';
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (name, category, price, description, image, is_best_seller) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $category, $price, $description, $image_name, $is_best_seller]);
        header('Location: products.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>إضافة منتج</title><link href="https://fonts.googleapis.com/css2?family=Cairo&display=swap" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"><style>body{font-family:'Cairo'; background:#fef9e8; padding:20px;} .form-container{max-width:500px; margin:auto; background:white; padding:25px; border-radius:30px;} input,textarea,select{width:100%; padding:10px; margin:10px 0; border-radius:30px; border:1px solid #ddd;} button{background:#4c8b3c; color:white; padding:12px; border:none; border-radius:30px; width:100%;}</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<body>
<div class="form-container">
    <h2 style="text-align:center;">➕ إضافة منتج</h2>
    <?php if($message): ?><div style="background:#ffe5e5; padding:10px; border-radius:30px; margin-bottom:15px;"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="اسم المنتج" required>
        <select name="category" required>
            <option value="قطط">قطط</option><option value="كلاب">كلاب</option><option value="طيور">طيور</option><option value="أرانب">أرانب</option><option value="أخرى">أخرى</option>
        </select>
        <input type="number" step="0.01" name="price" placeholder="السعر" required>
        <textarea name="description" rows="3" placeholder="وصف المنتج"></textarea>
        <label><input type="checkbox" name="is_best_seller"> أفضل مبيعاً</label>
        <input type="file" name="image" accept="image/*">
        <button type="submit">إضافة</button>
    </form>
    <a href="products.php" style="display:block; text-align:center; margin-top:20px;">← رجوع</a>
</div>
</body>
</html>