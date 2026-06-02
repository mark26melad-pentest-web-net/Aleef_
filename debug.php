<?php
// تشغيل عرض جميع الأخطاء
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "مرحبا، نظام عرض الأخطاء يعمل بنجاح!";

// ثم حاول تضمين ملف config.php لاختباره
require_once 'includes/config.php';
echo "<br>تم تضمين config.php بنجاح";
?>