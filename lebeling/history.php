<?php require __DIR__.'/config.php';
$q = trim($_GET['q'] ?? '');
$where = ''; $params = [];
if($q!==''){ $where = "WHERE p.name_patient LIKE :q OR p.code_patient LIKE :q"; $params[':q']="%{$q}%"; }

$sql = "SELECT h.id_lbheader, h.date_dispensed_lbheader, p.code_patient, p.name_patient,
               a.username_account,
               i.generic_lebeling, i.brand_lebeling, i.dose_lebeling, i.frequency_lebeling, i.days_lebeling
        FROM lbheader h
        JOIN patient p ON p.id_patient = h.id_patient
        JOIN account a ON a.id_account = h.id_account
        LEFT JOIN lebeling i ON i.id_lbheader = h.id_lbheader
        $where
        ORDER BY h.id_lbheader DESC
        LIMIT 200";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $rows=$stmt->fetchAll();
?>
<!doctype html><html lang="th"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Meditag</title>
<link rel="stylesheet" href="../css/his.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">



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
nav a:active{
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
 <li><a href="index.php">กรอกฉลากยา</a></li>
    <li><a href="../test/index.php">ข้อมูลยา</a></li>
    <li><a href="history.php">ประวัติการสั่งยา</a></li>
    <li> <a href="../profile/profile.php">โปรไฟล์</a></li>
  </ul>
 </nav>
<div class="container">
  <div class="card">
    <form class="searchbar" method="get">
      <input name="q" placeholder="ค้นหาด้วยชื่อ หรือ รหัสนักศึกษา/บุคลากร" value="<?=h($q)?>">
       <button class="btn btn-outline-secondary" type="submit">ค้นหา</button>
    </form>
    <div class="mt-12">
      <table class="table">
        <thead><tr><th>รหัส/ชื่อผู้ป่วย</th><th>วันจ่าย</th><th>ผู้จ่าย</th><th>ยา</th><th>การจัดการ</th></tr></thead>
        <tbody>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><div><?=h($r['code_patient'])?></div><div class="muted"><?=h($r['name_patient'])?></div></td>
            <td><?=h($r['date_dispensed_lbheader'])?></td>
            <td><?=h($r['username_account'])?></td>
            <td>
              <?=h($r['generic_lebeling'])?>
              <?php if($r['brand_lebeling']) echo ' ('.h($r['brand_lebeling']).')'; ?>
              <div class="muted"><?=h($r['dose_lebeling'])?> • <?=h($r['frequency_lebeling'])?> • <?=h($r['days_lebeling'])?> วัน</div>
            </td>
            <td>
              <a class="btn btn-secondary" href="view.php?id=<?=$r['id_lbheader']?>"></a>
              <a class="btn btn-secondary" href="delete.php?id=<?=$r['id_lbheader']?>" onclick="return confirm('ลบข้อมูลชุดนี้?');"></a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body></html>
