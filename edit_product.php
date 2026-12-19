<?php
// صفحة تعديل بيانات منتج موجود
require 'config.php';
require_admin();

$prodId = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$selectProd = $dbConn->prepare('SELECT * FROM products WHERE id = ?');
$selectProd->execute([$prodId]);
$currentItem = $selectProd->fetch();

if (!$currentItem) {
    header('Location: products.php');
    exit;
}

$errMsg = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verify_csrf_token();
    $itemTitle   = trim($_POST['name'] ?? '');
    $unitPrice   = $_POST['price'] ?? '';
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

        $netTotal = $unitPrice - $discountVal;
        $uploadedPhoto = store_uploaded_photo('image');

        // تحديث السجل مع استبدال الصورة القديمة إن وُجدت صورة جديدة
        if ($uploadedPhoto) {
            $updateCmd = $dbConn->prepare(
                'UPDATE products SET name=?, price=?, coupon=?, remaining=?, image=? WHERE id=?'
            );
            $updateCmd->execute([$itemTitle, $unitPrice, $discountVal, $netTotal, $uploadedPhoto, $prodId]);
            remove_photo_file($currentItem['image']);
        } else {
            $updateCmd = $dbConn->prepare(
                'UPDATE products SET name=?, price=?, coupon=?, remaining=? WHERE id=?'
            );
            $updateCmd->execute([$itemTitle, $unitPrice, $discountVal, $netTotal, $prodId]);
        }

        header('Location: products.php?msg=updated');
        exit;
    } catch (Exception $e) {
        $errMsg = $e->getMessage();
        $currentItem['name']   = $itemTitle;
        $currentItem['price']  = $unitPrice;
        $currentItem['coupon'] = $discountVal;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تعديل بيانات المنتج</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:520px">
    <div class="card">
        <h2>تعديل بيانات المنتج</h2>
        <?php if ($errMsg): ?><div class="msg err"><?= safe_text($errMsg) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <?= csrf_input() ?>
            <input type="hidden" name="id" value="<?= $prodId ?>">

            <label>اسم المنتج</label>
            <input type="text" name="name" value="<?= safe_text($currentItem['name']) ?>" required>

            <label>سعر المنتج</label>
            <input type="number" step="0.01" min="0" name="price" id="price" value="<?= safe_text($currentItem['price']) ?>" required>

            <label>كوبون الخصم</label>
            <input type="number" step="0.01" min="0" name="coupon" id="coupon" value="<?= safe_text($currentItem['coupon']) ?>" required>

            <label>المبلغ المتبقي</label>
            <input type="text" id="remaining" readonly>

            <label>صورة المنتج</label>
            <?php if ($currentItem['image']): ?>
                <img src="uploads/<?= safe_text($currentItem['image']) ?>" alt="" style="width:90px;border-radius:8px;display:block;margin-bottom:8px">
            <?php endif; ?>
            <input type="file" name="image" accept="image/*">
            <small>اتركه فارغاً للإبقاء على الصورة الحالية</small><br>

            <button class="btn" type="submit">تحديث</button>
            <a class="btn btn-gray" href="products.php">رجوع</a>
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