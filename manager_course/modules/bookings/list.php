<?php
if (!defined('_KHANH')) {
    die("Truy cap that bai");
}

$bookings = getAll("
    SELECT b.*, r.name AS room_name, r.location
    FROM bookings b
    LEFT JOIN rooms r ON b.room_id = r.id
    ORDER BY b.start_time DESC
");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách đặt phòng</title>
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
        <h2>Tất cả lịch đặt phòng</h2>
        <div>
            <a class="btn" href="?module=bookings&action=create">+ Đặt phòng mới</a>
            <a class="btn" href="?module=bookings&action=my_bookings">Lịch của tôi</a>
            <a class="btn" href="?module=rooms&action=list">Danh sách phòng</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Phòng</th>
                <th>User ID</th>
                <th>Tiêu đề</th>
                <th>Bắt đầu</th>
                <th>Kết thúc</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($bookings)): ?>
                <?php foreach ($bookings as $bk): ?>
                    <tr>
                        <td><?= htmlspecialchars($bk['id']) ?></td>
                        <td><?= htmlspecialchars($bk['room_name'] ?? ('Phòng #' . $bk['room_id'])) ?></td>
                        <td><?= htmlspecialchars($bk['user_id']) ?></td>
                        <td><?= htmlspecialchars($bk['title']) ?></td>
                        <td><?= htmlspecialchars($bk['start_time']) ?></td>
                        <td><?= htmlspecialchars($bk['end_time']) ?></td>
                        <td><?= htmlspecialchars($bk['status']) ?></td>
                        <td>
                            <?php if ($bk['status'] === 'pending'): ?>
                                <a class="btn" href="?module=bookings&action=approve&id=<?= $bk['id'] ?>">Duyệt</a>
                            <?php endif; ?>
                            <?php if ($bk['status'] !== 'cancelled'): ?>
                                <a class="btn" href="?module=bookings&action=edit&id=<?= $bk['id'] ?>">Sửa</a>
                                <a class="btn" href="?module=bookings&action=cancel&id=<?= $bk['id'] ?>" onclick="return confirm('Huy lich dat nay?');">Hủy</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8">Chưa có lịch đặt phòng nào.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>