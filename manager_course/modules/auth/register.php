<?php
  if(!defined('_KHANH')){
    die("Truy cap that bai");
  }
  require_once './manager_course/includes/database.php';
  $alertScript = '';
  if($_SERVER['REQUEST_METHOD']=="POST"){
    $check = true;
    $data = [
    'username' => $_POST['username'],
    'email' => $_POST['email'],
    'password' => $_POST['password'],
    'role' => 'user',
    ];
    $confirmpassword = trim($_POST['confirm_password']);
    $namecheck = trim($_POST['username']);
    $emailcheck = trim($_POST['email']);
    $checkUser = getOne("SELECT id FROM users WHERE username = '$namecheck'");
    $checkEmail = getOne("SELECT id FROM users WHERE email = '$emailcheck'");
    if(!empty($checkUser)){
      $alertScript = "alert('Ten dang nhap da ton tai! Vui long doi ten khac');";
      $check = false;
    }
    if(!empty($checkEmail)){
      $alertScript = "alert('Email nay da ton tai! Vui long dung email khac');";
      $check = false;
    }
    if($_POST['password']!==$confirmpassword){
      $alertScript = "alert('Mat khau nhap lai khong khop!');";
      $check = false;
    }
    if($check) {
      insert('users',$data); 
      $alertScript = "alert('Dang ky thanh cong'); window.location.href = '?module=auth&action=login'";
    }

  }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng ký</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php if ($alertScript !== ''): ?>
    <script><?= $alertScript ?></script>
  <?php endif; ?>
  <form class="login-form" action="" method="post">
    <h2>Đăng ký tài khoản</h2>

    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" placeholder="Nhap ho ten..." required>
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="Nhap email..." required>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Nhap mat khau..." required>
    </div>

    <div class="form-group">
      <label for="confirm_password">Nhập lại Password</label>
      <input type="password" id="confirm_password" name="confirm_password" placeholder="Nhap lai mat khau..." required>
    </div>

    <button type="submit">Dang ky</button>

    <p class="form-footer" style="margin: 20px;">
      Đã có tài khoản? <a href="?module=auth&action=login">Đăng nhập</a>
    </p>
  </form>

</body>
</html>