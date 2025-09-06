<?php
require __DIR__.'/config.php';
if (!function_exists('h')) { function h($v){ return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); } }

// -------- input ----------
$id = (int)($_GET['id'] ?? 0);
if ($id<=0) die('ไม่พบรหัสหัวฉลาก');

// -------- header ----------
$sqlH = "SELECT h.*, p.code_patient, p.name_patient, p.gender_patient, p.birth_patient, p.weight_patient,
                a.username_account
         FROM lbheader h
         JOIN patient p ON p.id_patient = h.id_patient
         JOIN account a ON a.id_account = h.id_account
         WHERE h.id_lbheader = :id";
$st = $pdo->prepare($sqlH);
$st->execute([':id'=>$id]);
$header = $st->fetch(PDO::FETCH_ASSOC);
if(!$header) die('ไม่พบหัวฉลากนี้');

// -------- items ----------
$its = $pdo->prepare("SELECT * FROM lebeling WHERE id_lbheader=:id ORDER BY id_lebeling");
$its->execute([':id'=>$id]);
$items = $its->fetchAll(PDO::FETCH_ASSOC);

// -------- QR url (ไปหน้า view.php?id=...) ----------
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off') ? 'https' : 'http';
$base   = $scheme.'://'.$_SERVER['HTTP_HOST'];
$dir    = rtrim(dirname($_SERVER['REQUEST_URI']), '/\\');
$qrUrl  = $base.$dir.'/view.php?id='.$id;

// -------- helper: แยกช่วงเวลาจาก how_lebeling ----------
function parse_times($how){
  $order = ['เช้า','กลางวัน','เย็น','ก่อนนอน'];     // ลำดับที่ต้องการ
  $found = [];
  foreach ($order as $k){
    if ($how && mb_stripos($how,$k)!==false) $found[] = $k;
  }
  return $found;
}
function parse_food($how){
  foreach (['ก่อนอาหาร','หลังอาหาร'] as $k){
    if ($how && mb_stripos($how,$k)!==false) return $k;
  }
  return null;
}
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<title>พิมพ์ฉลาก #<?=h($id)?></title>
<link rel="stylesheet" href="../css/print.css">
</head>
<body>

<?php foreach($items as $it): ?>
  <?php
    $how  = trim($it['how_lebeling'] ?? '');
    $times = parse_times($how);          // ได้รายการช่วงเวลาตามที่ติ๊ก
    $food  = parse_food($how);           // ก่อนอาหาร/หลังอาหาร (ถ้ามี)
    $freq  = trim($it['frequency_lebeling'] ?? '');
    $dose  = trim($it['dose_lebeling'] ?? '');
    $days  = trim((string)($it['days_lebeling'] ?? ''));
  ?>
  <div class="label">

    <!-- ซ้าย: รายละเอียดจากที่กรอก -->
    <div class="left">
      <div class="row"><div class="lbl">ชื่อคนไข้</div><div class="val"><?=h($header['name_patient'])?></div></div>

      <div class="row">
        <div class="lbl">ชื่อยา</div>
        <div class="val-wrap">
          <b><?=h($it['generic_lebeling'])?></b>
          <?php if($it['brand_lebeling']){ ?> (<?=h($it['brand_lebeling'])?>)<?php } ?>
        </div>
      </div>

      <div class="row"><div class="lbl">ขนาดยา</div><div class="val"><?=h($it['strength_lebeling'] ?: '-')?></div></div>
      <div class="row"><div class="lbl">วิธีใช้</div><div class="val"><?=h($it['use_lebeling'] ?: '-')?></div></div>
      <div class="row"><div class="lbl">ชนิดยา</div><div class="val"><?=h($it['kind_lebeling'] ?: '-')?></div></div>

      <div class="row"><div class="lbl">จำนวน/ครั้ง</div><div class="val"><?=h($dose ?: '-')?></div></div>
      <div class="row">
        <div class="lbl">ความถี่</div>
        <div class="val">
          <?php
            $t = $freq;
            if($days!==''){ $t .= ($t? ' • ':'').'นาน '.(int)$days.' วัน'; }
            echo $t!=='' ? h($t) : '-';
          ?>
        </div>
      </div>

      <div class="row">
        <div class="lbl">ช่วงเวลา</div>
        <div class="val-wrap">
          <?php
            $txt = $times ? implode(' • ', $times) : '-';
            if ($food){ $txt .= ($txt!=='-'? ' • ':'').$food; }
            echo h($txt);
          ?>
        </div>
      </div>

      <div class="row"><div class="lbl">สรรพคุณ</div><div class="val-wrap"><?=h($it['for_lebeling'] ?: '-')?></div></div>
      <div class="row"><div class="lbl">คำเตือน</div><div class="val-wrap"><?=h($it['warning_lebeling'] ?: '-')?></div></div>
    </div>

    <!-- ขวา: ผู้จ่าย/วันที่ + QR + สรุป -->
    <div class="right">
      <div class="meta">
        <div class="title">ผู้จ่าย</div>
        <div class="val"><?=h($header['username_account'])?></div>
        <div class="sub">วันที่จ่าย</div>
        <div class="val"><?=date('d/m/Y', strtotime($header['date_dispensed_lbheader']))?></div>
      </div>

      <!-- แสดงช่วงเวลาที่ติ๊กเป็นบับเบิลให้เห็นครบชัด ๆ -->
      <div class="grid2 times">
        <?php if($times): foreach($times as $t): ?>
          <div class="bubble small"><div class="txt"><?=h($t)?></div></div>
        <?php endforeach; else: ?>
          <div class="bubble small"><div class="txt">-</div></div>
          <div class="bubble small"><div class="txt">&nbsp;</div></div>
        <?php endif; ?>
      </div>

      <!-- อาหาร -->
      <div class="grid2">
        <div class="bubble small" style="grid-column:1 / span 2;">
          <div class="txt"><?= $food ? h($food) : 'ก่อนอาหาร/หลังอาหาร' ?></div>
        </div>
      </div>

      <!-- QR สำหรับเปิดหน้า view.php -->
      <div class="qrBox"><div id="qr-<?=$id?>"></div></div>

      <div class="grid2 bottom">
        <div class="bubble small"><div class="txt">ความถี่: <?=h($freq ?: '-')?></div></div>
        <div class="bubble small"><div class="txt">จำนวน/ครั้ง: <?=h($dose ?: '-')?></div></div>
      </div>
    </div>
  </div>

  <?php if ($it !== end($items)): ?><div class="page-break"></div><?php endif; ?>
<?php endforeach; ?>

<!-- QRCode lib -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
  new QRCode(document.getElementById('qr-<?=$id?>'), {
    text: <?= json_encode($qrUrl) ?>,
    width: 150, height: 150, correctLevel: QRCode.CorrectLevel.M
  });
  // เปิดหน้าพิมพ์อัตโนมัติ
  window.addEventListener('load', () => { window.print(); });
</script>
</body>
</html>
