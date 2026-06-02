<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: ../login.php'); exit; }
require_once '../includes/config.php';

// تغيير الحالة
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];
    $pdo->prepare("UPDATE adoption_requests SET status = ? WHERE id = ?")->execute([$status, $id]);
    header('Location: requests.php');
    exit;
}

$requests = $pdo->query("
    SELECT adoption_requests.*, users.fullname, users.email, products.name as product_name 
    FROM adoption_requests 
    JOIN users ON adoption_requests.user_id = users.id 
    JOIN products ON adoption_requests.product_id = products.id 
    ORDER BY request_date DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html dir="rtl">
<head><title>طلبات التبني</title><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"><style>body{font-family:Cairo; background:#fef9e8; padding:20px;} table{width:100%; background:white;} th,td{padding:12px;} .status-pending{color:#e67e22;} .status-approved{color:#2ecc71;} .status-rejected{color:#e74c3c;} .btn{display:inline-block; padding:4px 8px; border-radius:20px; text-decoration:none; margin:0 2px;} .btn-approve{background:#2ecc71; color:white;} .btn-reject{background:#e74c3c; color:white;}</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<a href="index.php">← رجوع</a>
<h2>طلبات التبني</h2>
<table>
    <tr><th>#</th><th>المستخدم</th><th>المنتج</th><th>تاريخ الطلب</th><th>الحالة</th><th>إجراء</th></tr>
    <?php foreach($requests as $req): ?>
    <tr>
        <td><?= $req['id'] ?></td>
        <td><?= htmlspecialchars($req['fullname']) ?><br><small><?= $req['email'] ?></small></td>
        <td><?= htmlspecialchars($req['product_name']) ?></td>
        <td><?= date('Y-m-d', strtotime($req['request_date'])) ?></td>
        <td class="status-<?= $req['status'] ?>"><?= $req['status'] == 'pending' ? 'قيد المراجعة' : ($req['status'] == 'approved' ? 'موافقة' : 'مرفوض') ?></td>
        <td>
            <?php if($req['status'] == 'pending'): ?>
                <a href="?status=approved&id=<?= $req['id'] ?>" class="btn btn-approve">موافقة</a>
                <a href="?status=rejected&id=<?= $req['id'] ?>" class="btn btn-reject">رفض</a>
            <?php else: ?>
                —
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>