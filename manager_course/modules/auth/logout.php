<?php
if (!defined('_KHANH')) {
    die("Truy cap that bai");
}

if (session_status() === PHP_SESSION_ACTIVE) {
    session_unset();
}
removeSession();

echo "<script>alert('Da dang xuat!'); window.location.href = '?module=auth&action=login';</script>";
exit;