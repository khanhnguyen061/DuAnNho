<?php
  if(!defined('_KHANH')){
    die("Truy cap that bai");
  }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng nhập</title>
  <!-- Gọi file CSS riêng -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <form class="login-form" action="" method="post">
    <h2>Đăng nhập</h2>

    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" placeholder="Nhap ho ten..." required>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Nhap mat khau..." required>
    </div>

    <button type="submit">Dang nhap</button>
    <<p class="form-footer">
      Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
    </p>
  </form>

</body>
</html>