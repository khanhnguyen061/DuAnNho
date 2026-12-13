<?php
if (!defined('_KHANH')) {
    die("Truy cap that bai");
}

$currentUserId = getSession('user_id');
$currentRole = getSession('role');

if (empty($currentUserId)) {
    echo "<script>alert('Ban chua dang nhap'); window.location.href = '?module=auth&action=login';</script>";
}
if ($currentRole !== 'admin') {
    echo "<script>alert('Ban khong co quyen truy cap khu vuc Admin!'); window.location.href = '?module=auth&action=login';</script>";
    exit;
}

