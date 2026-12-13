<?php
if (!defined('_KHANH')) {
    die("Truy cap that bai");
}

require_once './manager_course/includes/auth_admin.php';

$alertScript = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actionType = $_POST['admin_action'] ?? '';

    if ($actionType === 'approve_booking') {
        $bookingId = $_POST['booking_id'];
        $bk = getOne("SELECT * FROM bookings WHERE id = $bookingId");
        if (!empty($bk)) {
            $roomId = (int)$bk['room_id'];
            $startSql = $bk['start_time'];
            $endSql = $bk['end_time'];

            $conflict = getOne("
                SELECT id FROM bookings
                WHERE room_id = $roomId
                  AND id != $bookingId
                  AND status = 'approved'
                  AND start_time < '$endSql'
                  AND end_time > '$startSql'
                LIMIT 1
            ");

            if (!empty($conflict)) {
                $alertScript = "alert('Khong the duyet vi bi trung lich da duyet!');";
            } else {
                update('bookings', ['status' => 'approved'], "id = $bookingId");
                $alertScript = "alert('Da duyet lich dat!'); window.location.href = '?module=admin&action=dashboard';";
            }
        }
    } elseif ($actionType === 'delete_booking') {
        $bookingId = $_POST['booking_id'];
        delete('bookings', "id = $bookingId");
        $alertScript = "alert('Da xoa lich dat!'); window.location.href = '?module=admin&action=dashboard';";
    } elseif ($actionType === 'change_role') {
        $targetUserId = $_POST['user_id'];
        $roleInput = $_POST['role'];
        if ($roleInput === 'admin') {
            $newRole = 'admin';
        } else {
            $newRole = 'user';
        }
        update('users', ['role' => $newRole], "id = $targetUserId");
        $alertScript = "alert('Da cap nhat quyen tai khoan!'); window.location.href = '?module=admin&action=dashboard';";
        
    } elseif ($actionType === 'delete_user') {
        $targetUserId = $_POST['user_id'];
        delete('users', "id = $targetUserId");
        $alertScript = "alert('Da xoa tai khoan!'); window.location.href = '?module=admin&action=dashboard';";
        
    } elseif ($actionType === 'delete_room') {
        $room_id = $_POST['room_id'];
        delete('rooms', "id = $room_id");
        $alertScript = "alert('Da xoa phong!'); window.location.href = '?module=admin&action=dashboard';";
    }
}

$rooms = getAll("SELECT * FROM rooms ORDER BY id DESC");
$bookings = getAll("
    SELECT b.*, r.name AS room_name, u.username
    FROM bookings b
    LEFT JOIN rooms r ON b.room_id = r.id
    LEFT JOIN users u ON b.user_id = u.id
    ORDER BY b.start_time DESC
");
$users = getAll("SELECT id, username, role FROM users ORDER BY id ASC");

$pendingCount = 0;
foreach ($bookings as $b) {
    if (($b['status'] ?? '') === 'pending') {
        $pendingCount++;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản trị hệ thống phòng họp</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .stats { display: flex; gap: 16px; margin-bottom: 20px; }
        .stat-box { border: 1px solid #ccc; padding: 12px 16px; min-width: 140px; }
        h3 { margin-top: 28px; border-bottom: 1px solid #ddd; padding-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background: #f4f4f4; }
        a.btn, button.btn { display: inline-block; padding: 5px 9px; text-decoration: none; border: 1px solid #888; background: #fff; color: #000; cursor: pointer; font-size: 13px; }
        form.inline { display: inline; }
        select.role-select { padding: 4px; }
    </style>
</head>
<body>
    <?php if ($alertScript !== ''): ?>
        <script><?= $alertScript ?></script>
    <?php endif; ?>

    <div class="top-bar">
        <h2>Trang quản trị tổng (Admin)</h2>
        <div>
            <a style="color: red;" class="btn" href="?module=auth&action=logout">Đăng xuất</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat-box"><strong>Phòng họp:</strong> <?= count($rooms) ?></div>
        <div class="stat-box"><strong>Tổng lịch đặt:</strong> <?= count($bookings) ?></div>
        <div class="stat-box"><strong>Chờ duyệt:</strong> <?= $pendingCount ?></div>
        <div class="stat-box"><strong>Tài khoản:</strong> <?= count($users) ?></div>
    </div>

    <h3>1. Quản lý lịch đặt phòng</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Phòng</th>
                <th>Người đặt</th>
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
                        <td><?= htmlspecialchars($bk['username'] ?? ('User #' . $bk['user_id'])) ?></td>
                        <td><?= htmlspecialchars($bk['title']) ?></td>
                        <td><?= htmlspecialchars($bk['start_time']) ?></td>
                        <td><?= htmlspecialchars($bk['end_time']) ?></td>
                        <td><?= htmlspecialchars($bk['status']) ?></td>
                        <td>
                            <?php if ($bk['status'] === 'pending'): ?>
                                <form class="inline" method="post" action="">
                                    <input type="hidden" name="admin_action" value="approve_booking">
                                    <input type="hidden" name="booking_id" value="<?= $bk['id'] ?>">
                                    <button class="btn" type="submit">Duyệt</button>
                                </form>
                            <?php endif; ?>
                            <a class="btn" href="?module=admin&action=bookings_admin&id=<?= $bk['id'] ?>">Sửa</a>
                            <form class="inline" method="post" action="">
                                <input type="hidden" name="admin_action" value="delete_booking">
                                <input type="hidden" name="booking_id" value="<?= $bk['id'] ?>">
                                <button class="btn" type="submit" onclick="return confirm('Xoa vinh vien lich nay?');">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8">Chưa có lịch đặt nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <h3>2. Quản lý phòng họp</h3><a class="btn" href="?module=admin&action=rooms_admin">+ Thêm phòng</a>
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
                            <a class="btn" href="?module=admin&action=rooms_admin_sua&id=<?= $room['id'] ?>">Sửa</a>
                            <form method="post" action="" class="inline">
                                    <input type="hidden" name="admin_action" value="delete_room">
                                    <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                                    <button class="btn" type="submit" onclick="return confirm('Xoa phong');">Xoá</button>                            
                                </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6">Chưa có phòng nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h3>3. Quản lý tài khoản (Users)</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Đổi quyền</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['id']) ?></td>
                        <td><?= htmlspecialchars($u['username']) ?></td>
                        
                        <td>
                            <form class="inline" method="post" action="">
                                <input type="hidden" name="admin_action" value="change_role">
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <select class="role-select" name="role">
                                    <option value="user" 
                                        <?php
                                            $userRole = $u['role'];
                                            if ($userRole === 'user') {
                                                echo 'selected';
                                            }
                                        ?>>user
                                    </option>
                                    <option value="admin" 
                                            <?php
                                                    $userRole = $u['role'];
                                                if ($userRole === 'admin') {
                                                    echo 'selected';
                                                }
                                                ?>>admin
                                    </option>
                                </select>
                                <button class="btn" type="submit">Lưu quyền</button>
                            </form>

                            
                                <form class="inline" method="post" action="">
                                    <input type="hidden" name="admin_action" value="delete_user">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <button class="btn" type="submit" onclick="return confirm('Xoa tai khoan <?= htmlspecialchars($u['username']) ?>?');">Xoá</button>
                                </form>
                            
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4">Chưa có tài khoản nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body> 
</html>