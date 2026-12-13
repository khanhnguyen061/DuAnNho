<?php
if (!defined('_KHANH')) {
    die("Truy cap that bai");
}

$currentUserId = getSession('user_id');
$currentRole = getSession('role');

if ($currentUserId === false || (int)$currentUserId <= 0 || $currentRole !== 'admin') {
    echo "<script>alert('Ban khong co quyen truy cap khu vuc Admin!'); window.location.href = '?module=rooms&action=list';</script>";
    exit;
}