<?php
if (!defined('_KHANH')) {
    die("Truy cap that bai");
}

$alertScript = '';
$id = (int)($_GET['id'] ?? 0);
$room = getOne("SELECT * FROM rooms WHERE id = $id");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $capacity = $_POST['capacity'];
    $location = trim($_POST['location']);
    $status = $_POST['status'] ?? 'available';

    if ($name === '' || $capacity <= 0) {
        $alertScript = "alert('Vui long nhap ten phong va suc chua hop le!');";
    } else {
        $data = [
            'name' => $name,
            'capacity' => $capacity,
            'location' => $location,
            'status' => $status
        ];

        update('rooms', $data, "id = $id");
        $alertScript = "alert('Cap nhat phong thanh cong!'); window.location.href = '?module=admin&action=dashboard';";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa phòng họp</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .form-group { margin-bottom: 12px; }
        label { display: block; margin-bottom: 4px; }
        input, select { width: 300px; padding: 6px; }
    </style>
</head>
<body>
    <?php if ($alertScript !== ''): ?>
        <script><?= $alertScript ?></script>
    <?php endif; ?>

    <h2>Sửa phòng họp #<?= $id ?></h2>
    <form method="post" action="">
        <div class="form-group">
            <label for="name">Tên phòng</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($room['name']) ?>" required>
        </div>
        <div class="form-group">
            <label for="capacity">Sức chứa (người)</label>
            <input type="number" id="capacity" name="capacity" min="1" value="<?= htmlspecialchars($room['capacity']) ?>" required>
        </div>
        <div class="form-group">
            <label for="location">Vị trí / Tầng</label>
            <input type="text" id="location" name="location" value="<?= htmlspecialchars($room['location']) ?>">
        </div>
        <div class="form-group">
            <label for="status">Trạng thái</label>
            <select id="status" name="status">
                <option value="available"
                        <?= 
                            $check = $room['status'];
                            if ($check==='available'){
                                echo 'selected';
                            }  
                        ?>>Sẵn sàng</option>
                <option value="maintenance" <?= $check = $room['status'];
                            if ($check==='maintenance'){
                                echo 'selected';
                            }   ?>>Bảo trì</option>
            </select>
        </div>
        <button type="submit">Cập nhật</button>
        <a href="?module=admin&action=dashboard">Quay lại</a>
    </form>
</body>
</html>