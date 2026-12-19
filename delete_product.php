<?php
// معالجة حذف المنتج وملف الصورة المرتبط به
require 'config.php';
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verify_csrf_token();
    $targetId = (int)($_POST['id'] ?? 0);

    $findStmt = $dbConn->prepare('SELECT image FROM products WHERE id = ?');
    $findStmt->execute([$targetId]);
    $rowData = $findStmt->fetch();

    if ($rowData) {
        $dbConn->prepare('DELETE FROM products WHERE id = ?')->execute([$targetId]);
        remove_photo_file($rowData['image']);
    }
}

header('Location: products.php?msg=deleted');
exit;