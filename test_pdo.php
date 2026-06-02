<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';

if (isset($pdo)) {
    echo '$pdo موجود بنجاح!';
} else {
    echo '$pdo غير موجود. config.php لم يعرّف $pdo.';
}