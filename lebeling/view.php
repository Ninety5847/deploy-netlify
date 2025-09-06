<?php
require __DIR__.'/config.php';
$id = (int)($_GET['id'] ?? 0); if($id<=0) die('ไม่พบรหัส');
$h = $pdo->prepare("SELECT h.*, p.code_patient, p.name_patient, p.gender_patient, p.birth_patient, p.weight_patient, a.username_account
                    FROM lbheader h
                    JOIN patient p ON p.id_patient = h.id_patient
                    JOIN account a ON a.id_account = h.id_account
                    WHERE h.id_lbheader = :id");
$h->execute([':id'=>$id]); $header=$h->fetch(); if(!$header) die('ไม่พบข้อมูล');
$items = $pdo->prepare("
  SELECT i.*, d.image_drug
  FROM lebeling i
  LEFT JOIN drug d ON d.id_drug = i.id_drug
  WHERE i.id_lbheader = :id
");
$items->execute([':id'=>$id]);
$items = $items->fetchAll();


// สร้างลิงก์พิมพ์แบบ absolute กันพาธหลง
$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'];
$dir      = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); // โฟลเดอร์ของ view.php
$printUrl = $scheme.'://'.$host.$dir.'/print_label.php?id='.(int)$id;

?>
<!doctype html><html lang="th"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Meditag</title>
<link rel="stylesheet" href="../css/view.css">
</head><body>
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
  <h1>รายละเอียดฉลาก</h1>
  <div class="card">
    <div class="grid">
      <div class="col-6">
        <div class="pill">ผู้ป่วย</div>
        <div class="mt-8"><b><?=h($header['name_patient'])?></b></div>
        <div class="muted">รหัส: <?=h($header['code_patient'])?> • เพศ: <?=h($header['gender_patient'])?> • น้ำหนัก: <?=h($header['weight_patient'])?></div>
      </div>
      <div class="col-6">
        <div class="pill">การจ่าย</div>
        <div class="mt-8">วันที่สั่ง: <?=h($header['date_prescribe_lbheader'])?></div>
        <div class="mt-8">วันที่จ่าย: <?=h($header['date_dispensed_lbheader'])?></div>
        <div class="mt-8">ผู้จ่าย: <?=h($header['username_account'])?></div>
      </div>
    </div>
    <div class="mt-16">
      <table class="table">
  <thead>
    <tr>
      <th>รูป</th>
      <th>ยา</th>
      <th>วิธีใช้</th>
      <th>คำแนะนำ</th>
      <th>เตือน</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($items as $i): ?>
<tr>
  <td class="imgcol">
    <?php
      // ดึงชื่อไฟล์จาก DB (รองรับทั้ง "para.jpg" หรือ "uploads/para.jpg")
      $fileName = basename(trim((string)($i['image_drug'] ?? '')));

      // ตำแหน่งไฟล์จริงในเครื่อง (ไว้เช็คว่ามีจริงไหม)
      $imgFs  = __DIR__ . '/../test/uploads/' . $fileName;

      // URL ที่ browser จะเปิดได้ (อ้างจากตำแหน่ง view.php)
      $imgUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') .
                '/../test/uploads/' . rawurlencode($fileName);

      if ($fileName !== '' && is_file($imgFs)): ?>
        <a href="<?= h($imgUrl) ?>" target="_blank" rel="noopener">
          <img class="drug-img" src="<?= h($imgUrl) ?>" alt="รูปยา: <?= h($i['generic_lebeling']) ?>">
        </a>
      <?php else: ?>
        <div class="drug-img placeholder">ไม่มีรูป</div>
      <?php endif; ?>
  </td>
      </td>
      <td>
        <b><?=h($i['generic_lebeling'])?></b>
        <?php if($i['brand_lebeling']) echo ' ('.h($i['brand_lebeling']).')'; ?>
        <div class="muted">
          <?=h($i['strength_lebeling'])?> • <?=h($i['kind_lebeling'])?> • <?=h($i['for_lebeling'])?>
        </div>
      </td>
      <td><?=h($i['dose_lebeling'])?>, <?=h($i['frequency_lebeling'])?>, <?=h($i['days_lebeling'])?> วัน, <?=h($i['use_lebeling'])?></td>
      <td><?=h($i['how_lebeling'])?></td>
      <td><?=h($i['warning_lebeling'])?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
    </div>
    <div class="actions"><a class="btn btn-secondary" href="history.php">กลับ</a></div>
     <a class="btn btn-primary" target="_blank" href="print_label.php?id=<?= (int)$id ?>">
    พิมพ์ฉลาก 
  </a>
  <a class="btn btn-primary" target="_blank" href="pa_view.php?id=<?= (int)$id ?>">
    test
  </a>
  </div>
</div>
</body></html>
