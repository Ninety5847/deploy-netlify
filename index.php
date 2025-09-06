<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meditag</title>
    <link rel="stylesheet" href="./css/style.css">

</head>
<body class="login-bg">
    <div class="login-card">
         <img src="img/logo.png" alt="">
         <div class="title">ระบบจัดการข้อมูลยา</div>
   <div class="title">เข้าสู่ระบบ</div>
    <form action="process-login.php" method="POST" class="input-group">
        <div>
            <span class="icon user"></span>
            <input name="email_account" type="email" placeholder="Email" required>
        </div>
        <div>
            <span class="icon lock"></span>
            <input name="password_account" type="password" placeholder="Password" required class="input-group">
        </div>
        <button type="submit"  class="btn-login">เข้าสู่ระบบ</button>
        <a href="form-register.php">Register</a>
    </form>
    </div>
</body>
</html>