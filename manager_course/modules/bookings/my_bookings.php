<?php
if (!defined('_KHANH')) {
    die("Truy cap that bai");
}

$sessionUserId = getSession('user_id');
if ($sessionUserId === false || (int)$sessionUserId <= 0) {
    echo "<script>alert('Vui long dang nhap de xem lich dat phong!'); window.location.href = '?module=auth&action=login';</script>";
    exit;
}
$currentUserId = (int)$sessionUserId;
$alertScript = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actionType = $_POST['booking_action'] ?? '';
    if ($actionType === 'delete_booking') {
        $bookingId = (int)($_POST['booking_id'] ?? 0);
        if ($bookingId > 0) {
            delete('bookings', "id = $bookingId AND user_id = $currentUserId");
            $alertScript = "alert('Da xoa lich dat!'); window.location.href = '?module=bookings&action=my_bookings';";
        }
    }
}

$bookings = getAll("
    SELECT b.*, r.name AS room_name, r.location
    FROM bookings b
    LEFT JOIN rooms r ON b.room_id = r.id
    WHERE b.user_id = $currentUserId
    ORDER BY b.start_time DESC
");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch đặt phòng của tôi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background: #f4f4f4; }
        a.btn, button.btn { display: inline-block; padding: 6px 10px; text-decoration: none; border: 1px solid #888; margin-right: 4px; color: #000; background: #fff; cursor: pointer; font-size: 13px; }
        form.inline { display: inline; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
    <?php if ($alertScript !== ''): ?>
        <script><?= $alertScript ?></script>
    <?php endif; ?>

    <div class="top-bar">
        <h2>Lịch đặt phòng của tôi</h2>
        <div>
            <a class="btn" href="?module=bookings&action=create">+ Đặt phòng mới</a>
            <a class="btn" href="?module=rooms&action=list">Danh sách phòng</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Phòng</th>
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
                        <td><?= htmlspecialchars($bk['title']) ?></td>
                        <td><?= htmlspecialchars($bk['start_time']) ?></td>
                        <td><?= htmlspecialchars($bk['end_time']) ?></td>
                        <td><?= htmlspecialchars($bk['status']) ?></td>
                        <td>
                            <a class="btn" href="?module=bookings&action=edit&id=<?= $bk['id'] ?>">Sửa</a>
                            <form class="inline" method="post" action="">
                                <input type="hidden" name="booking_action" value="delete_booking">
                                <input type="hidden" name="booking_id" value="<?= $bk['id'] ?>">
                                <button class="btn" type="submit" onclick="return confirm('Xoa lich dat nay?');">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Bạn chưa có lịch đặt phòng nào.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>