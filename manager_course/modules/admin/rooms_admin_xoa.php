<?php
if (!defined('_KHANH')) {
    die("Truy cap that bai");
}

$id = (int)($_GET['id'] ?? 0);
delete('rooms', "id = $id");
echo "<script>alert('Xoa phong thanh cong!'); window.location.href = '?module=admin&action=dashboard';</script>";
exit;