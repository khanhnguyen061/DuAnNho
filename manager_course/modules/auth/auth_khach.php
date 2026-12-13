<?php
if (!defined('_KHANH')) {
    die("Truy cap that bai");
}

$currentUserId = getSession('user_id');

if (empty($currentUserId)) {
    echo "<script>alert('Ban chua dang nhap'); window.location.href = '?module=auth&action=login';</script>";
    exit;
}

