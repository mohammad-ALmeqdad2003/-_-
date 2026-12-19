<?php
// عرض قائمة المنتجات وإدارة العمليات للمدير
require 'config.php';
require_login();

$itemsList = $dbConn->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
$statusLabels = [
    'added'   => 'تمت إضافة المنتج بنجاح',
    'updated' => 'تم تحديث المنتج بنجاح',
    'deleted' => 'تم حذف المنتج',
];
$noticeText = $statusLabels[$_GET['msg'] ?? ''] ?? '';
$hasAdminRole = is_admin();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>المنتجات</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <div class="topbar">
            <h2 style="margin:0">قائمة المنتجات</h2>
            <div>
                <?php if ($hasAdminRole): ?>
                    <a class="btn btn-gray" style="margin-top:0" href="dashboard.php">لوحة الإدارة</a>
                <?php endif; ?>
                <a class="btn btn-danger" href="logout.php">خروج</a>
            </div>
        </div>

        <?php if ($noticeText): ?><div class="msg ok"><?= safe_text($noticeText) ?></div><?php endif; ?>

        <table>
            <thead>
            <tr>
                <th>صورة المنتج</th>
                <th>اسم المنتج</th>
                <th>سعر المنتج</th>
                <th>كوبون الخصم</th>
                <th>المبلغ المتبقي</th>
                <?php if ($hasAdminRole): ?><th>الإجراءات</th><?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php if (!$itemsList): ?>
                <tr><td colspan="<?= $hasAdminRole ? 6 : 5 ?>">لا توجد منتجات</td></tr>
            <?php endif; ?>
            <?php foreach ($itemsList as $prod): ?>
                <tr>
                    <td>
                        <?php if ($prod['image']): ?>
                            <img src="uploads/<?= safe_text($prod['image']) ?>" alt="<?= safe_text($prod['name']) ?>">
                        <?php else: ?>-<?php endif; ?>
                    </td>
                    <td><?= safe_text($prod['name']) ?></td>
                    <td><?= safe_text(rtrim(rtrim($prod['price'], '0'), '.')) ?></td>
                    <td><?= safe_text(rtrim(rtrim($prod['coupon'], '0'), '.')) ?></td>
                    <td><?= safe_text(rtrim(rtrim($prod['remaining'], '0'), '.') ?: '0') ?></td>
                    <?php if ($hasAdminRole): ?>
                    <td>
                        <a class="btn btn-edit" href="edit_product.php?id=<?= (int)$prod['id'] ?>">تعديل</a>
                        <form class="inline" method="post" action="delete_product.php"
                              onsubmit="return confirm('هل تريد حذف هذا المنتج؟')">
                            <?= csrf_input() ?>
                            <input type="hidden" name="id" value="<?= (int)$prod['id'] ?>">
                            <button class="btn btn-danger" type="submit">حذف</button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>