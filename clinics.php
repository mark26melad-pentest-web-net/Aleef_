<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: ../login.php'); exit; }
require_once '../includes/config.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM clinics WHERE id = ?")->execute([$id]);
    header('Location: clinics.php');
    exit;
}

$clinics = $pdo->query("SELECT * FROM clinics ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>إدارة العيادات</title><link href="https://fonts.googleapis.com/css2?family=Cairo&display=swap" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"><style>body{font-family:'Cairo'; background:#fef9e8; padding:20px;} .container{max-width:1000px; margin:auto; background:white; border-radius:30px; padding:20px;} table{width:100%;} th,td{padding:12px; border-bottom:1px solid #eee; text-align:center;} .btn{padding:5px 12px; border-radius:30px; text-decoration:none;} .btn-edit{background:#f0ad4e; color:white;} .btn-delete{background:#d9534f; color:white;} .btn-add{background:#4c8b3c; color:white; padding:10px 20px; display:inline-block; margin-bottom:20px; border-radius:30px;}</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<div class="container">
    <a href="index.php">← رجوع</a>
    <h2>العيادات البيطرية</h2>
    <a href="clinic_add.php" class="btn-add"><i class="fas fa-plus"></i> إضافة عيادة</a>
    <table>
        <thead><tr><th>ID</th><th>الاسم</th><th>العنوان</th><th>الهاتف</th><th>إجراءات</th></tr></thead>
        <tbody>
            <?php foreach($clinics as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['name']) ?></td>
                <td><?= htmlspecialchars($c['address']) ?></td>
                <td><?= htmlspecialchars($c['phone']) ?></td>
                <td>
                    <a href="clinic_edit.php?id=<?= $c['id'] ?>" class="btn btn-edit">تعديل</a>
                    <a href="?delete=<?= $c['id'] ?>" onclick="return confirm('حذف العيادة؟')" class="btn btn-delete">حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>