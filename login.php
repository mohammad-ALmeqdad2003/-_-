<?php
// صفحة تسجيل الدخول والتحقق من بيانات الحساب
require 'config.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$errMsg = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verify_csrf_token();
    $loginName = trim($_POST['username'] ?? '');
    $loginPass = $_POST['password'] ?? '';

    $findUser = $dbConn->prepare('SELECT * FROM users WHERE username = ?');
    $findUser->execute([$loginName]);
    $account = $findUser->fetch();

    if ($account && password_verify($loginPass, $account['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $account['id'];
        $_SESSION['username'] = $account['username'];
        $_SESSION['role']     = $account['role'];

        // توجيه المدير إلى لوحة الإدارة والمستخدم العادي إلى قائمة المنتجات
        $targetRoute = ($account['role'] === 'admin') ? 'dashboard.php' : 'products.php';
        header('Location: ' . $targetRoute);
        exit;
    }
    $errMsg = 'اسم المستخدم أو كلمة السر غير صحيحة';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>دخول النظام</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:420px">
    <div class="card">
        <h2>دخول النظام</h2>
        <?php if ($errMsg): ?><div class="msg err"><?= safe_text($errMsg) ?></div><?php endif; ?>
        <form method="post">
            <?= csrf_input() ?>
            <label>اسم المستخدم</label>
            <input type="text" name="username" required autofocus>
            <label>كلمة السر</label>
            <input type="password" name="password" required>
            <button class="btn" type="submit">دخول</button>
        </form>
    </div>
</div>
</body>
</html>