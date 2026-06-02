<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: ../login.php'); exit; }
require_once '../includes/config.php';

$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM clinics WHERE id = ?");
$stmt->execute([$id]);
$clinic = $stmt->fetch();
if (!$clinic) { header('Location: clinics.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $stmt = $pdo->prepare("UPDATE clinics SET name=?, address=?, phone=? WHERE id=?");
    $stmt->execute([$name, $address, $phone, $id]);
    header('Location: clinics.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>تعديل عيادة</title><link href="https://fonts.googleapis.com/css2?family=Cairo&display=swap" rel="stylesheet"><style>body{font-family:'Cairo'; background:#fef9e8; padding:20px;} form{max-width:400px; margin:auto; background:white; padding:20px; border-radius:30px;} input{width:100%; padding:10px; margin:10px 0; border-radius:30px; border:1px solid #ddd;} button{background:#4c8b3c; color:white; padding:10px; border:none; border-radius:30px; width:100%;}</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<form method="post">
    <h2 style="text-align:center;">تعديل العيادة</h2>
    <input type="text" name="name" value="<?= htmlspecialchars($clinic['name']) ?>" required>
    <input type="text" name="address" value="<?= htmlspecialchars($clinic['address']) ?>" required>
    <input type="text" name="phone" value="<?= htmlspecialchars($clinic['phone']) ?>" required>
    <button type="submit">حفظ</button>
    <a href="clinics.php" style="display:block; text-align:center; margin-top:15px;">← رجوع</a>
</form>
</body>
</html>