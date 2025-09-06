<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/regis.css">
    <title>Meditag</title>
</head>
<body>
    <div class="re_bg"></div>
    <form action="process-register.php" method="POST">
        <h1>สมัครสมาชิก</h1>
        <div>
            <input  name="username_account" type="text" placeholder="ชื่อ-นามสกุล" required>
        </div>
        <div>
            <input  name="email_account" type="email" placeholder="Email" required>
        </div>
        <div>
            <input  name="tel_account" type="text" placeholder="เบอร์โทรศัพท์" required>
        </div>
        <div>
            <input  name="password_account1" type="password" placeholder="password" required>
        </div>
        <div>
            <input  name="password_account2" type="password" placeholder="Confirm password" required>
        </div>
        <div>
            <input  name="docid_account" type="text" placeholder="รหัสเภสัช" required>
        </div>
        <button type="submit">สมัครสมาชิก</button>
        <a href="index.php">เข้าสู่ระบบ</a>
    </form>
    </div>
</body>
</html>