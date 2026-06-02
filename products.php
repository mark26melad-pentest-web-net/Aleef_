<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: ../login.php'); exit; }
require_once '../includes/config.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    header('Location: products.php');
    exit;
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المنتجات</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { font-family: 'Cairo', sans-serif; }
        body { background: #fef9e8; padding: 20px; direction: rtl; }
        .container { max-width: 1200px; margin: auto; background: white; border-radius: 30px; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: center; }
        .btn { padding: 5px 12px; border-radius: 30px; text-decoration: none; display: inline-block; margin: 0 3px; }
        .btn-edit { background: #f0ad4e; color: white; }
        .btn-delete { background: #d9534f; color: white; }
        .btn-add { background: #4c8b3c; color: white; padding: 10px 20px; display: inline-block; margin-bottom: 20px; border-radius: 30px; }
        h2 { margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="container">
    <a href="index.php" style="display: inline-block; margin-bottom: 15px;">← رجوع</a>
    <h2>المنتجات (حيوانات للتبني)</h2>
    <a href="product_add.php" class="btn-add"><i class="fas fa-plus"></i> إضافة منتج جديد</a>
    <table>
        <thead>
            <tr><th>ID</th><th>الاسم</th><th>الفئة</th><th>السعر</th><th>أفضل مبيعاً</th><th>الصورة</th><th>إجراءات</th></tr>
        </thead>
        <tbody>
            <?php foreach($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['category']) ?></td>
                <td>$<?= number_format($p['price'],2) ?></td>
                <td><?= $p['is_best_seller'] ? 'نعم' : 'لا' ?></td>
                <td><img src="../assets/images/<?= htmlspecialchars($p['image'] ?? 'placeholder.jpg') ?>" width="40" style="border-radius: 20px;"></td>
                <td>
                    <a href="product_edit.php?id=<?= $p['id'] ?>" class="btn btn-edit">تعديل</a>
                    <a href="?delete=<?= $p['id'] ?>" onclick="return confirm('حذف المنتج؟')" class="btn btn-delete">حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>