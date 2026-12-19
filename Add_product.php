<?php
// صفحة إضافة منتج جديد لصلاحية الإدارة
require 'config.php';
require_admin();

$errMsg = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verify_csrf_token();
    $itemTitle  = trim($_POST['name'] ?? '');
    $unitPrice  = $_POST['price'] ?? '';
    $discountVal = $_POST['coupon'] ?? '';

    try {
        if ($itemTitle === '' || !is_numeric($unitPrice) || !is_numeric($discountVal)) {
            throw new Exception('الرجاء إدخال اسم المنتج والسعر وقيمة القسيمة بشكل سليم');
        }
        if ($unitPrice < 0 || $discountVal < 0) {
            throw new Exception('لا يُسمح بالقيم السالبة');
        }
        if ($discountVal > $unitPrice) {
            throw new Exception('قيمة الخصم تتجاوز سعر المنتج');
        }

        // حساب الصافي بعد تطبيق الخصم
        $netTotal = $unitPrice - $discountVal;
        $savedImg = store_uploaded_photo('image');

        $insertCmd = $dbConn->prepare(
            'INSERT INTO products (name, price, coupon, remaining, image) VALUES (?, ?, ?, ?, ?)'
        );
        $insertCmd->execute([$itemTitle, $unitPrice, $discountVal, $netTotal, $savedImg]);

        // الانتقال إلى قائمة المنتجات مع رسالة تأكيد
        header('Location: products.php?msg=added');
        exit;
    } catch (Exception $e) {
        $errMsg = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إضافة صنف جديد</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:520px">
    <div class="card">
        <h2>إضافة صنف جديد</h2>
        <?php if ($errMsg): ?><div class="msg err"><?= safe_text($errMsg) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <?= csrf_input() ?>
            <label>اسم المنتج</label>
            <input type="text" name="name" value="<?= safe_text($_POST['name'] ?? '') ?>" required>

            <label>سعر المنتج</label>
            <input type="number" step="0.01" min="0" name="price" id="price" value="<?= safe_text($_POST['price'] ?? '') ?>" required>

            <label>كوبون الخصم</label>
            <input type="number" step="0.01" min="0" name="coupon" id="coupon" value="<?= safe_text($_POST['coupon'] ?? '0') ?>" required>

            <label>المبلغ المتبقي</label>
            <input type="text" id="remaining" readonly>

            <label>صورة المنتج</label>
            <input type="file" name="image" accept="image/*">

            <button class="btn" type="submit">حفظ</button>
            <a class="btn btn-gray" href="dashboard.php">رجوع</a>
        </form>
    </div>
</div>
<script>
const priceInput  = document.getElementById('price');
const couponInput = document.getElementById('coupon');
const remainInput = document.getElementById('remaining');

function refreshNetAmount() {
    const pVal = parseFloat(priceInput.value) || 0;
    const cVal = parseFloat(couponInput.value) || 0;
    remainInput.value = Math.max(0, pVal - cVal).toFixed(2);
}

priceInput.addEventListener('input', refreshNetAmount);
couponInput.addEventListener('input', refreshNetAmount);
refreshNetAmount();
</script>
</body>
</html>