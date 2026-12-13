<?php
  if(!defined('_KHANH')){
    die("Truy cap that bai");
  }
  require_once './manager_course/includes/database.php';
  $alertScript = '';
  if($_SERVER['REQUEST_METHOD'] === "POST"){
    $check = true;
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $checkUser = getOne("SELECT id FROM users WHERE username = '$username'");  
    $checkPass = getPass($username);
    if(empty($checkUser)){
      $alertScript = "alert('Khong ton tai username! Vui long dang ky');";
      $check = false;
    } else {
      if($password != $checkPass){
      $alertScript = "alert('Sai mat khau! Vui long nhap lai');";
      $check = false;
      }
    }
    if($check){
      $alertScript = "alert('Dang nhap thanh cong'); window.location.href = '?module=auth&action=register'";
    }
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
  <?php if ($alertScript !== ''): ?>
    <script><?= $alertScript ?></script>
  <?php endif; ?>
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
    <p class="form-footer" style="margin: 20px;">
      Chưa có tài khoản? <a href="?module=auth&action=register">Đăng ký ngay</a>
    </p>
  </form>

</body>
</html>