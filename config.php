<?php
// إعدادات الاتصال بقاعدة البيانات والدوال المساعدة للجلسات والحماية
const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'shop_db';
const DB_USER = 'root';
const DB_PASS = '';

session_start();

try {
    $dsnStr = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $dbConn = new PDO($dsnStr, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $connErr) {
    // رسالة خطأ الاتصال بقاعدة البيانات
    die('تعذر الاتصال بقاعدة البيانات: ' . htmlspecialchars($connErr->getMessage()));
}

function safe_text($raw) {
    return htmlspecialchars((string)$raw, ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return is_logged_in() && ($_SESSION['role'] ?? '') === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin() {
    require_login();
    if (!is_admin()) {
        header('Location: products.php');
        exit;
    }
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_input() {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function verify_csrf_token() {
    $sentToken = $_POST['csrf'] ?? '';
    $savedToken = $_SESSION['csrf'] ?? '';
    if (!hash_equals($savedToken, $sentToken)) {
        http_response_code(403);
        die('طلب غير صالح');
    }
}

// حفظ ملف الصورة المرفوع وإرجاع اسمه أو null عند عدم اختيار ملف
function store_uploaded_photo($inputField = 'image') {
    if (empty($_FILES[$inputField]['name'])) {
        return null;
    }
    if ($_FILES[$inputField]['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('فشل رفع الصورة');
    }
    if ($_FILES[$inputField]['size'] > 2 * 1024 * 1024) {
        throw new Exception('حجم الصورة يجب ألا يتجاوز 2MB');
    }

    $detectedMime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES[$inputField]['tmp_name']);
    $extMap = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    if (!isset($extMap[$detectedMime])) {
        throw new Exception('نوع الصورة غير مدعوم (jpg, png, gif, webp)');
    }

    $targetName = bin2hex(random_bytes(8)) . '.' . $extMap[$detectedMime];
    $destPath = __DIR__ . '/uploads/' . $targetName;
    if (!move_uploaded_file($_FILES[$inputField]['tmp_name'], $destPath)) {
        throw new Exception('تعذر حفظ الصورة');
    }
    return $targetName;
}

function remove_photo_file($fileName) {
    if ($fileName && preg_match('/^[a-f0-9]+\.(jpg|png|gif|webp)$/', $fileName)) {
        @unlink(__DIR__ . '/uploads/' . $fileName);
    }
}