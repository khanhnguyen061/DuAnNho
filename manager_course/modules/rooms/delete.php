<?php
if (!defined('_KHANH')) {
    die("Truy cap that bai");
}

$id = (int)($_GET['id'] ?? 0);
$room = getOne("SELECT id FROM rooms WHERE id = $id");

if (empty($room)) {
    echo "<script>alert('Phong khong ton tai!'); window.location.href = '?module=rooms&action=list';</script>";
    exit;
}

delete('rooms', "id = $id");
echo "<script>alert('Xoa phong thanh cong!'); window.location.href = '?module=rooms&action=list';</script>";
exit;