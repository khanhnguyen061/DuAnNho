<?php
if (!defined('_KHANH')) {
    die("Truy cap that bai");
}

$alertScript = '';
$selectedRoomId = (int)($_GET['room_id'] ?? 0);
$rooms = getAll("SELECT * FROM rooms WHERE status = 'available' ORDER BY name ASC");
$sessionUserId = getSession('user_id');
if ($sessionUserId === false || (int)$sessionUserId <= 0) {
    echo "<script>alert('Vui long dang nhap de dat phong!'); window.location.href = '?module=auth&action=login';</script>";
    exit;
}
$currentUserId = (int)$sessionUserId;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomId = (int)($_POST['room_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $startRaw = trim($_POST['start_time'] ?? '');
    $endRaw = trim($_POST['end_time'] ?? '');

    $startTs = strtotime($startRaw);
    $endTs = strtotime($endRaw);

    if ($roomId <= 0 || $title === '' || !$startTs || !$endTs) {
        $alertScript = "alert('Vui long nhap day du thong tin va thoi gian hop le!');";
    } elseif ($endTs <= $startTs) {
        $alertScript = "alert('Thoi gian ket thuc phai lon hon thoi gian bat dau!');";
    } else {
        $room = getOne("SELECT id, status FROM rooms WHERE id = $roomId");
        if (empty($room) || $room['status'] !== 'available') {
            $alertScript = "alert('Phong khong ton tai hoac dang bao tri!');";
        } else {
            $startSql = date('Y-m-d H:i:s', $startTs);
            $endSql = date('Y-m-d H:i:s', $endTs);

            $conflict = getOne("
                SELECT id FROM bookings
                WHERE room_id = $roomId
                  AND status != 'cancelled'
                  AND start_time < '$endSql'
                  AND end_time > '$startSql'
                LIMIT 1
            ");

            if (!empty($conflict)) {
                $alertScript = "alert('Khung gio nay da bi trung lich, vui long chon gio hoac phong khac!');";
            } else {
                insert('bookings', [
                    'room_id' => $roomId,
                    'user_id' => $currentUserId,
                    'title' => $title,
                    'start_time' => $startSql,
                    'end_time' => $endSql,
                    'status' => 'pending',
                ]);
                $alertScript = "alert('Dat phong thanh cong!'); window.location.href = '?module=bookings&action=my_bookings';";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt phòng họp</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .form-group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; }
        input, select { width: 320px; padding: 6px; }
    </style>
</head>
<body>
    <?php if ($alertScript !== ''): ?>
        <script><?= $alertScript ?></script>
    <?php endif; ?>

    <h2>Đặt phòng họp</h2>
    <form method="post" action="">
        <div class="form-group">
            <label for="room_id">Chọn phòng</label>
            <select id="room_id" name="room_id" required>
                <option value="">-- Chọn phòng --</option>
                <?php foreach ($rooms as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= $selectedRoomId === (int)$r['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['name']) ?> (<?= htmlspecialchars($r['capacity']) ?> người)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="title">Mục đích / Tiêu đề cuộc họp</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="start_time">Thời gian bắt đầu</label>
            <input type="datetime-local" id="start_time" name="start_time" required>
        </div>
        <div class="form-group">
            <label for="end_time">Thời gian kết thúc</label>
            <input type="datetime-local" id="end_time" name="end_time" required>
        </div>
        <button type="submit">Xác nhận đặt phòng</button>
        <a href="?module=bookings&action=my_bookings">Lịch của tôi</a>
    </form>
</body>
</html>