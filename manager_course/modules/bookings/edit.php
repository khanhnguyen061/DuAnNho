<?php
if (!defined('_KHANH')) {
    die("Truy cap that bai");
}

$alertScript = '';
$id = (int)($_GET['id'] ?? 0);
$booking = getOne("SELECT * FROM bookings WHERE id = $id");

if (empty($booking)) {
    echo "<script>alert('Khong tim thay lich dat!'); window.location.href = '?module=bookings&action=my_bookings';</script>";
    exit;
}

$rooms = getAll("SELECT * FROM rooms WHERE status = 'available' OR id = " . (int)$booking['room_id'] . " ORDER BY name ASC");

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
        $startSql = date('Y-m-d H:i:s', $startTs);
        $endSql = date('Y-m-d H:i:s', $endTs);

        $conflict = getOne("
            SELECT id FROM bookings
            WHERE room_id = $roomId
              AND id != $id
              AND status != 'cancelled'
              AND start_time < '$endSql'
              AND end_time > '$startSql'
            LIMIT 1
        ");

        if (!empty($conflict)) {
            $alertScript = "alert('Khung gio nay bi trung lich, vui long chon gio hoac phong khac!');";
        } else {
            update('bookings', [
                'room_id' => $roomId,
                'title' => $title,
                'start_time' => $startSql,
                'end_time' => $endSql,
            ], "id = $id");

            $alertScript = "alert('Cap nhat lich dat thanh cong!'); window.location.href = '?module=bookings&action=my_bookings';";
        }
    }
}

$startInputVal = date('Y-m-d\TH:i', strtotime($booking['start_time']));
$endInputVal = date('Y-m-d\TH:i', strtotime($booking['end_time']));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa lịch đặt phòng</title>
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

    <h2>Sửa lịch đặt phòng #<?= $id ?></h2>
    <form method="post" action="">
        <div class="form-group">
            <label for="room_id">Chọn phòng</label>
            <select id="room_id" name="room_id" required>
                <?php foreach ($rooms as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= (int)$booking['room_id'] === (int)$r['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['name']) ?> (<?= htmlspecialchars($r['capacity']) ?> người)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="title">Mục đích / Tiêu đề cuộc họp</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($booking['title']) ?>" required>
        </div>
        <div class="form-group">
            <label for="start_time">Thời gian bắt đầu</label>
            <input type="datetime-local" id="start_time" name="start_time" value="<?= $startInputVal ?>" required>
        </div>
        <div class="form-group">
            <label for="end_time">Thời gian kết thúc</label>
            <input type="datetime-local" id="end_time" name="end_time" value="<?= $endInputVal ?>" required>
        </div>
        <button type="submit">Lưu thay đổi</button>
        <a href="?module=bookings&action=my_bookings">Quay lại</a>
    </form>
</body>
</html>