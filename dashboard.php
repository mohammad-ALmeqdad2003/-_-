<?php
// لوحة الإدارة الرئيسية للوصول السريع إلى أقسام النظام
require 'config.php';
require_admin();

$activeUser = $_SESSION['username'] ?? 'مدير';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>لوحة الإدارة</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:520px">
    <div class="card">
        <h1>لوحة الإدارة</h1>
        <p style="text-align:center">أهلاً بك، <?= safe_text($activeUser) ?></p>
        <div class="dash-grid">
            <a class="btn" href="add_product.php">إضافة منتج جديد</a>
            <a class="btn" href="users.php">إدارة الحسابات</a>
            <a class="btn" href="products.php">استعراض المنتجات</a>
            <a class="btn btn-danger" href="logout.php">خروج</a>
        </div>
    </div>
</div>
</body>
</html>