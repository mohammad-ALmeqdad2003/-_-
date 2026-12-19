<?php
// إنهاء الجلسة الحالية والعودة لصفحة الدخول
require 'config.php';

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;