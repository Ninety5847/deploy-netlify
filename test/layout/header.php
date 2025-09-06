<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Meditag</title>
  <link href=" rel="stylesheet">
  <link href="../css/drug.css" rel="stylesheet">
<!-- HEAD -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- ก่อนปิด </body> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

 <style>
   html,body{margin:0 !important; padding:0 !important;}
  html,body,.blue-bg{
    border:0 !important; outline:0 !important; box-shadow:none !important;
  }
  /* กันเผื่อมีคนใส่ shadow ให้ element ใหญ่สุด */
  #app, .container, .page-wrap{ box-shadow:none !important; border:0 !important; }
  nav{
  height: 72px;                               /* เท่ากับโปรไฟล์ */
  background: linear-gradient(180deg,#2b306e 0%, #232857 100%);
  box-shadow: 0 4px 10px rgba(0,0,0,.25);
  display:flex; align-items:center;
  position: sticky; top:0; z-index:1000;      /* ติดบนสวย ๆ (เอาออกได้ถ้าไม่ต้องการ) */
}

nav .logo{
  height: 40px; width:auto; display:block;
  margin-left: 12px;
}

nav ul{
  list-style:none; margin:0; padding:0 16px;
  display:flex; align-items:center; gap:6px;
  height:100%; width:100%;
  justify-content:flex-end;                   /* เมนูชิดขวาเหมือนโปรไฟล์ */
}

nav li{
  height:100%; display:flex; align-items:center;
}

nav a{
  height:100%; display:flex; align-items:center;
  padding:0 24px;
  color:#fff;
  font-size:18px;                             /* ขนาดตัวอักษรเท่าหน้าโปรไฟล์ */
  font-weight:500;
  text-decoration:none;
  transition:color .15s ease;
}

/* แก้ selector hover ให้ถูกต้อง */
nav a:hover,
nav a.active{
  color:#9fe1ff;
}

</style>
</head>
<body>
 <nav>
  <div class="logo">
      <img src="" alt="โลโก้" class="logo" >
    </div>
  <ul>
    <li><a href="../lebeling/index.php">กรอกฉลากยา</a></li>
    <li><a href="index.php">ข้อมูลยา</a></li>
    <li><a href="../lebeling/history.php">ประวัติการสั่งยา</a></li>
    <li> <a href="../profile/profile.php">โปรไฟล์</a></li>
  </ul>
 </nav>
<main class="container py-4">
<?php if (!empty($_SESSION['flash'])): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo h($_SESSION['flash']); unset($_SESSION['flash']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>
