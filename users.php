<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: ../login.php'); exit; }
require_once '../includes/config.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id != $_SESSION['user_id']) { // لا تحذف نفسك
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    }
    header('Location: users.php');
    exit;
}
if (isset($_GET['make_admin'])) {
    $id = intval($_GET['make_admin']);
    $pdo->prepare("UPDATE users SET role = 'admin' WHERE id = ?")->execute([$id]);
    header('Location: users.php');
    exit;
}
$users = $pdo->query("SELECT * FROM users ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html dir="rtl">
<head><title>المستخدمين</title><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"><style>body{font-family:Cairo; background:#fef9e8; padding:20px;} table{width:100%; background:white;} th,td{padding:10px;} .btn{text-decoration:none; padding:4px 8px; border-radius:20px;} .btn-admin{background:#4c8b3c; color:white;} .btn-delete{background:#d9534f; color:white;}</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<body>
<a href="index.php">← رجوع</a>
<h2>المستخدمون</h2>
<table>
    <tr><th>ID</th><th>الاسم</th><th>البريد</th><th>الدور</th><th>تاريخ التسجيل</th><th>إجراءات</th></tr>
    <?php foreach($users as $u): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['fullname']) ?></td>
        <td><?= $u['email'] ?></td>
        <td><?= $u['role'] == 'admin' ? 'مدير' : 'مستخدم' ?></td>
        <td><?= $u['created_at'] ?></td>
        <td>
            <?php if($u['role'] != 'admin'): ?>
                <a href="?make_admin=<?= $u['id'] ?>" class="btn btn-admin" onclick="return confirm('ترقية هذا المستخدم إلى مدير؟')">ترقية</a>
            <?php endif; ?>
            <?php if($u['id'] != $_SESSION['user_id']): ?>
                <a href="?delete=<?= $u['id'] ?>" class="btn btn-delete" onclick="return confirm('حذف المستخدم؟')">حذف</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>