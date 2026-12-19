<?php
// نقطة الدخول وتوجيه المستخدم حسب حالة الجلسة والصلاحية
require 'config.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$nextPage = is_admin() ? 'dashboard.php' : 'products.php';
header('Location: ' . $nextPage);
exit;