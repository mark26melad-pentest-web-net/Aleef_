<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: ../login.php'); exit; }
require_once '../includes/config.php';

$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) { header('Location: products.php'); exit; }

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = floatval($_POST['price']);
    $description = trim($_POST['description']);
    $is_best_seller = isset($_POST['is_best_seller']) ? 1 : 0;
    $image_name = $product['image'];
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            if ($product['image'] != 'placeholder.jpg' && file_exists('../assets/images/' . $product['image'])) {
                unlink('../assets/images/' . $product['image']);
            }
            $image_name = time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $image_name);
        } else {
            $message = 'نوع الملف غير مسموح';
        }
    }
    
    $stmt = $pdo->prepare("UPDATE products SET name=?, category=?, price=?, description=?, image=?, is_best_seller=? WHERE id=?");
    $stmt->execute([$name, $category, $price, $description, $image_name, $is_best_seller, $id]);
    header('Location: products.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>تعديل منتج</title><link href="https://fonts.googleapis.com/css2?family=Cairo&display=swap" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"><style>body{font-family:'Cairo'; background:#fef9e8; padding:20px;} .form-container{max-width:500px; margin:auto; background:white; padding:25px; border-radius:30px;} input,textarea,select{width:100%; padding:10px; margin:10px 0; border-radius:30px; border:1px solid #ddd;} button{background:#4c8b3c; color:white; padding:12px; border:none; border-radius:30px; width:100%;} .current-img{text-align:center; margin-bottom:10px;}</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<body>
<div class="form-container">
    <h2 style="text-align:center;">✏️ تعديل المنتج</h2>
    <?php if($message): ?><div style="background:#ffe5e5; padding:10px; border-radius:30px; margin-bottom:15px;"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
        <select name="category">
            <option value="قطط" <?= $product['category']=='قطط' ? 'selected' : '' ?>>قطط</option>
            <option value="كلاب" <?= $product['category']=='كلاب' ? 'selected' : '' ?>>كلاب</option>
            <option value="طيور" <?= $product['category']=='طيور' ? 'selected' : '' ?>>طيور</option>
            <option value="أرانب" <?= $product['category']=='أرانب' ? 'selected' : '' ?>>أرانب</option>
        </select>
        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>
        <textarea name="description" rows="3"><?= htmlspecialchars($product['description']) ?></textarea>
        <label><input type="checkbox" name="is_best_seller" <?= $product['is_best_seller'] ? 'checked' : '' ?>> أفضل مبيعاً</label>
        <div class="current-img">
            <img src="../assets/images/<?= htmlspecialchars($product['image'] ?? 'placeholder.jpg') ?>" width="80" style="border-radius:20px;">
        </div>
        <input type="file" name="image" accept="image/*">
        <button type="submit">حفظ التغييرات</button>
    </form>
    <a href="products.php" style="display:block; text-align:center; margin-top:20px;">← رجوع</a>
</div>
</body>
</html>