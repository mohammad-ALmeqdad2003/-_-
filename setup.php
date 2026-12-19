<?php
// سكربت تهيئة الحسابات الافتراضية مرة واحدة ثم حذفه بعد الاستخدام
require 'config.php';

$adminUser = 'manager_pro';
$adminPass = 'Admin@2026';
$adminHash = password_hash($adminPass, PASSWORD_DEFAULT);

$checkAdmin = $dbConn->prepare('SELECT id FROM users WHERE username = ?');
$checkAdmin->execute([$adminUser]);
$existingAdmin = $checkAdmin->fetch();

if ($existingAdmin) {
    $dbConn->prepare('UPDATE users SET password = ?, role = "admin" WHERE id = ?')
           ->execute([$adminHash, $existingAdmin['id']]);
} else {
    $dbConn->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, "admin")')
           ->execute([$adminUser, $adminHash]);
}

$demoUser = 'buyer_demo';
$demoPass = 'User@2026';
$demoHash = password_hash($demoPass, PASSWORD_DEFAULT);

$checkDemo = $dbConn->prepare('SELECT id FROM users WHERE username = ?');
$checkDemo->execute([$demoUser]);
if (!$checkDemo->fetch()) {
    $dbConn->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, "enduser")')
           ->execute([$demoUser, $demoHash]);
}

echo 'تم تهيئة الحسابات: المدير (' . safe_text($adminUser) . ' / ' . safe_text($adminPass) . ') والمستخدم (' . safe_text($demoUser) . ' / ' . safe_text($demoPass) . ') — احذف setup.php الآن.';