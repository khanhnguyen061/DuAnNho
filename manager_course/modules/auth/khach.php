<?php
if (!defined('_KHANH')) {
    die("Truy cap that bai");
}
require_once './manager_course/modules/auth/auth_khach.php';

$rooms = getAll("SELECT * FROM rooms ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách phòng họp</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background: #f4f4f4; }
        a.btn { display: inline-block; padding: 6px 10px; text-decoration: none; border: 1px solid #888; margin-right: 4px; color: #000; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
    <div class="top-bar">
        <h2>Danh sách phòng họp</h2>
        <div>
            
            <a class="btn" href="?module=bookings&action=my_bookings">Lịch đặt phòng</a>
            <a style="color: red"; class="btn" href="?module=auth&action=logout">Đăng xuất</a>

        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên phòng</th>
                <th>Sức chứa</th>
                <th>Vị trí</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rooms)): ?>
                <?php foreach ($rooms as $room): ?>
                    <tr>
                        <td><?= htmlspecialchars($room['id']) ?></td>
                        <td><?= htmlspecialchars($room['name']) ?></td>
                        <td><?= htmlspecialchars($room['capacity']) ?> người</td>
                        <td><?= htmlspecialchars($room['location']) ?></td>
                        <td><?= $room['status'] === 'available' ? 'Sẵn sàng' : 'Bảo trì' ?></td>
                        <td>
                            <?php if ($room['status'] === 'available'): ?>
                                <a class="btn" href="?module=bookings&action=create&room_id=<?= $room['id'] ?>">Đặt phòng</a>
                            <?php endif; ?>
                            <a class="btn" href="?module=rooms&action=edit&id=<?= $room['id'] ?>">Sửa</a>
                            <a class="btn" href="?module=rooms&action=delete&id=<?= $room['id'] ?>" onclick="return confirm('Xoa phong nay?');">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Chưa có phòng họp nào.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
</body>
</html>