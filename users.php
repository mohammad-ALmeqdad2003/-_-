<?php
// إدارة حسابات المستخدمين (إضافة وحذف وعرض) للمدير
require 'config.php';
require_admin();

$errMsg = $okMsg = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verify_csrf_token();
    $opType = $_POST['action'] ?? 'add';

    if ($opType === 'delete') {
        $accId = (int)($_POST['id'] ?? 0);
        if ($accId === (int)$_SESSION['user_id']) {
            $errMsg = 'لا يمكنك حذف حسابك الحالي';
        } else {
            $dbConn->prepare('DELETE FROM users WHERE id = ?')->execute([$accId]);
            $okMsg = 'تم حذف المستخدم';
        }
    } else {
        $newUsername = trim($_POST['username'] ?? '');
        $newPassword = $_POST['password'] ?? '';
        $newRole     = $_POST['role'] ?? '';

        if ($newUsername === '' || $newPassword === '') {
            $errMsg = 'يرجى تعبئة اسم المستخدم وكلمة السر';
        } elseif (!in_array($newRole, ['admin', 'enduser'], true)) {
            $errMsg = 'نوع الحساب غير صحيح';
        } elseif (strlen($newPassword) < 6) {
            $errMsg = 'كلمة السر يجب ألا تقل عن 6 أحرف';
        } else {
            $dupCheck = $dbConn->prepare('SELECT id FROM users WHERE username = ?');
            $dupCheck->execute([$newUsername]);
            if ($dupCheck->fetch()) {
                $errMsg = 'اسم المستخدم موجود مسبقاً';
            } else {
                $hashedPass = password_hash($newPassword, PASSWORD_DEFAULT);
                $dbConn->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)')
                       ->execute([$newUsername, $hashedPass, $newRole]);
                $okMsg = 'تم إنشاء الحساب بنجاح';
            }
        }
    }
}

$accountsList = $dbConn->query('SELECT id, username, role FROM users ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إدارة الحسابات</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:600px">
    <div class="card">
        <h2>إدارة الحسابات</h2>
        <?php if ($errMsg): ?><div class="msg err"><?= safe_text($errMsg) ?></div><?php endif; ?>
        <?php if ($okMsg): ?><div class="msg ok"><?= safe_text($okMsg) ?></div><?php endif; ?>

        <form method="post">
            <?= csrf_input() ?>
            <input type="hidden" name="action" value="add">

            <label>اسم المستخدم</label>
            <input type="text" name="username" required>

            <label>كلمة السر</label>
            <input type="password" name="password" required minlength="6">

            <label>نوع الحساب</label>
            <select name="role">
                <option value="admin">admin</option>
                <option value="enduser" selected>enduser</option>
            </select>

            <button class="btn" type="submit">حفظ</button>
            <a class="btn btn-gray" href="dashboard.php">رجوع</a>
        </form>

        <h2 style="margin-top:30px">قائمة الحسابات</h2>
        <table>
            <thead><tr><th>اسم المستخدم</th><th>نوع الحساب</th><th>إجراء</th></tr></thead>
            <tbody>
            <?php foreach ($accountsList as $acc): ?>
                <tr>
                    <td><?= safe_text($acc['username']) ?></td>
                    <td><?= safe_text($acc['role']) ?></td>
                    <td>
                        <?php if ((int)$acc['id'] !== (int)$_SESSION['user_id']): ?>
                        <form class="inline" method="post" onsubmit="return confirm('حذف هذا المستخدم؟')">
                            <?= csrf_input() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$acc['id'] ?>">
                            <button class="btn btn-danger" type="submit">حذف</button>
                        </form>
                        <?php else: ?>-<?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>