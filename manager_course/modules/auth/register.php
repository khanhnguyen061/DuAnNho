<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng ký</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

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
      Đã có tài khoản? <a href="login.php">Đăng nhập</a>
    </p>
  </form>

</body>
</html>