<?php require __DIR__.'/config.php';
$drugs = $pdo->query("SELECT id_drug, generic_drug, brand_drug, strength_drug, use_drug, kind_drug, for_drug FROM drug ORDER BY generic_drug, brand_drug")->fetchAll();
$accounts = $pdo->query("SELECT id_account, username_account FROM account ORDER BY username_account")->fetchAll();
?>
<!doctype html><html lang="th"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Meditag</title>
<link rel="stylesheet" href="lebel.css">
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

<body class="blue-bg">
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
<div class="container" >
  <h1>ฟอร์มกรอกฉลากยา</h1>
  <div class="card">
    <form method="post" action="process_save.php" id="rxForm">
      <div class="grid">
        <!-- Patient -->
        <div class="col-12"><span class="pill">ข้อมูลผู้ป่วย</span></div>
        <div class="col-4"><label>รหัสนักศึกษา/บุคลากร</label><input name="code_patient" required></div>
        <div class="col-8"><label>ชื่อผู้ป่วย</label><input name="name_patient" required></div>
        <div class="col-12">
  <label>อาการผู้ป่วย</label>
  <input name="sick_patient" id="sick_patient" placeholder="เช่น ปวดหัว ไข้ ไอ ...">
</div>
        <div class="col-4">
          <label>เพศ</label>
          <select name="gender_patient" required>
            <option value="ชาย">ชาย</option><option value="หญิง">หญิง</option><option value="อื่นๆ">อื่นๆ</option>
          </select>
        </div>
        <div class="col-4"><label>วันเกิด</label><input type="date" name="birth_patient"></div>
        <div class="col-4"><label>น้ำหนัก (kg)</label><input type="number" name="weight_patient" min="0" step="1"></div>

        <!-- Header -->
        <div class="col-12 mt-16"><span class="pill">รายละเอียดการจ่าย</span></div>
        <div class="col-4"><label>วันที่กอรก</label><input type="date" name="date_prescribe_lbheader" value="<?=date('Y-m-d')?>"></div>
        <div class="col-4"><label>วันที่จ่ายยา</label><input type="date" name="date_dispensed_lbheader" value="<?=date('Y-m-d')?>"></div>
        <div class="col-4">
          <label> ผู้จ่าย</label>
          <select name="id_account" required>
            <?php foreach($accounts as $a): ?>
              <option value="<?=$a['id_account']?>"><?=h($a['username_account'])?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Drug & snapshot -->
        <div class="col-12 mt-16"><span class="pill">รายการยา</span></div>
        <div class="col-12">
          <label>ค้นหายา (พิมพ์แล้วเลือก)</label>
          <div class="col-12">
  <div id="suggest_wrap" class="suggest hidden">
    <div class="suggest-title">แนะนำจากอาการ</div>
    <ul id="suggest_list" class="suggest-list"></ul>
  </div>
</div>
          <input id="drug_search" list="druglist" placeholder="พิมพ์ชื่อสามัญ/การค้า">
          <datalist id="druglist">
            <?php foreach($drugs as $d): $v=$d['generic_drug'].' | '.$d['brand_drug'].' | '.$d['strength_drug']; ?>
              <option value="<?=h($v)?>"
                data-id="<?=$d['id_drug']?>"
                data-generic="<?=h($d['generic_drug'])?>"
                data-brand="<?=h($d['brand_drug'])?>"
                data-strength="<?=h($d['strength_drug'])?>"
                data-use="<?=h($d['use_drug'])?>"
                data-kind="<?=h($d['kind_drug'])?>"
                data-for="<?=h($d['for_drug'])?>">
              </option>
            <?php endforeach; ?>
          </datalist>
          <div class="note mt-8">เลือกยาจากรายการ </div>
          <input type="hidden" name="id_drug" id="id_drug">
        </div>

        <div class="col-4"><label>ชื่อสามัญ</label><input name="generic_lebeling" id="generic_lebeling" required></div>
        <div class="col-4"><label>ชื่อทางการค้า</label><input name="brand_lebeling" id="brand_lebeling"></div>
        <div class="col-4"><label>ความแรง</label><input name="strength_lebeling" id="strength_lebeling"></div>
        <div class="col-4">
          <label>วิธีใช้</label>
          <select name="use_lebeling" id="use_lebeling">
            <option value="">--</option><option>ดื่ม</option><option>กลืน</option><option>อม</option><option>ทา</option><option>ฉีด</option>
          </select>
        </div>
        <div class="col-4">
          <label>ชนิดยา</label>
          <select name="kind_lebeling" id="kind_lebeling">
            <option value="">--</option><option>ยาเม็ด</option><option>ยาน้ำ</option><option>ยาฉีด</option><option>ยาอม</option><option>สเปรย์</option>
          </select>
        </div>
        <div class="col-4"><label>สรรพคุณยา</label><input name="for_lebeling" id="for_lebeling"></div>

        <div class="col-4"><label>จำนวนการใช้</label><input name="dose_lebeling" placeholder="เช่น 1 เม็ด / 10 ml"></div>
        <div class="col-4"><label>ความถี่ในการกิน</label><input name="frequency_lebeling" placeholder="เช่น 1-0-1, ทุก 8 ชม."></div>
        <div class="col-4"><label>ระยะเวลาในการกิน</label><input type="number" name="days_lebeling" min="0" step="1"></div>
<div class="col-12">
  <label>ช่วงเวลา</label>
  <div class="checkgroup" id="how_group">
    <label><input type="checkbox" class="how-chk" value="เช้า"> เช้า</label>
    <label><input type="checkbox" class="how-chk" value="กลางวัน"> กลางวัน</label>
    <label><input type="checkbox" class="how-chk" value="เย็น"> เย็น</label>
    <label><input type="checkbox" class="how-chk" value="ก่อนนอน"> ก่อนนอน</label>
  </div>
</div>

<!-- วิธีใช้ (จะถูกเติมจากเช็คบ็อกซ์ แต่ยังแก้มือเพิ่มได้) -->
<div class="col-6">
  <label>วิธีใช้</label>
  <input name="how_lebeling" id="how_lebeling" placeholder="ตัวอย่าง: เช้า/เย็น หลังอาหาร">
</div>

<!-- คำแนะนำเพิ่มเติม -->
<div class="col-12">
  <label>คำแนะนำเพิ่มเติม</label>
  <input name="warning_lebeling" placeholder="เช่น ห้ามเกิน ...">
</div>


     <div class="actions">
  <a class="btn btn-secondary" href="history.php">ประวัติ</a>
  <button class="btn btn-primary" type="submit">พิมพ์ฉลาก</button>
</div>
    </form>
  </div>
</div>

<script>
  
const drugInput = document.getElementById('drug_search');
const dataOptions = Array.from(document.querySelectorAll('#druglist option'));
const fill = (opt) => {
  document.getElementById('id_drug').value = opt.dataset.id || '';
  document.getElementById('generic_lebeling').value = opt.dataset.generic || '';
  document.getElementById('brand_lebeling').value   = opt.dataset.brand || '';
  document.getElementById('strength_lebeling').value= opt.dataset.strength || '';
  document.getElementById('use_lebeling').value     = opt.dataset.use || '';
  document.getElementById('kind_lebeling').value    = opt.dataset.kind || '';
  document.getElementById('for_lebeling').value     = opt.dataset.for || '';
};
drugInput.addEventListener('change', () => {
  const opt = dataOptions.find(o => o.value === drugInput.value);
  if (opt) fill(opt);
});
const howInput  = document.getElementById('how_lebeling');
  const howChecks = document.querySelectorAll('.how-chk');
  const form      = document.getElementById('rxForm');

  // คำที่ถือว่าเป็น "ช่วงเวลา" จากเช็คบ็อกซ์
  const TIME_WORDS = ['เช้า','กลางวัน','เย็น','ก่อนนอน'];

  // ดึงเฉพาะส่วนที่ผู้ใช้พิมพ์เอง (ตัดคำช่วงเวลาออกให้หมด)
  function getManualPart() {
    let t = (howInput.value || '').trim();
    if (!t) return '';
    // ลบคำช่วงเวลาที่คั่นด้วย / • , - หรือช่องว่าง
    TIME_WORDS.forEach(w => {
      const re = new RegExp(`(^|\\s*[•/,|-]?\\s*)${w}(?=\\s*(?:[•/,|-]|$))`, 'g');
      t = t.replace(re, '');
    });
    // เก็บไว้เฉพาะข้อความที่เหลือ
    t = t.replace(/\s*(?:[•/,|-])\s*/g, ' ').replace(/\s+/g,' ').trim();
    return t;
  }

  // รวมค่าจากเช็คบ็อกซ์ + ข้อความที่พิมพ์เอง
  function syncHowFromChecks(){
    const times = Array.from(howChecks).filter(ch => ch.checked).map(ch => ch.value);
    const manual = getManualPart();                 // ส่วนที่ผู้ใช้พิมพ์
    let result = times.join(' / ');
    if (manual) result = result ? `${result} / ${manual}` : manual;
    howInput.value = result;
  }

  // อัปเดตเมื่อมีการติ๊ก/ยกเลิกติ๊ก
  howChecks.forEach(ch => ch.addEventListener('change', syncHowFromChecks));

  // ก่อนส่งฟอร์ม รวมค่าอีกครั้ง (จะไม่ลบทิ้งสิ่งที่พิมพ์ไว้)
  form.addEventListener('submit', syncHowFromChecks);

  // ถ้ากลับมาแก้ไขเดิม: ติ๊กเช็คบ็อกซ์ให้ตรงกับข้อความในช่อง (ไม่แตะส่วนที่พิมพ์เอง)
  (function prefill(){
    const txt = (howInput.value || '');
    howChecks.forEach(ch => { if (txt.includes(ch.value)) ch.checked = true; });
  })();
const sickInput   = document.getElementById('sick_patient');
const sWrap       = document.getElementById('suggest_wrap');
const sList       = document.getElementById('suggest_list');

function norm(s){ return (s||'').toString().trim().toLowerCase(); }

// เตรียมรายการจาก <datalist> เดิม
const drugRows = dataOptions.map(o => ({
  id: o.dataset.id,
  generic: o.dataset.generic || '',
  brand: o.dataset.brand || '',
  strength: o.dataset.strength || '',
  ford: o.dataset.for || '',
  opt: o
}));

function renderSuggest(q){
  const k = norm(q);
  if(!k){ sWrap.classList.add('hidden'); sList.innerHTML=''; return; }

  // ตรงกับ for_drug ก่อน รองลงมาคือ generic/brand
  const matches = drugRows.filter(r =>
    norm(r.ford).includes(k) || norm(r.generic).includes(k) || norm(r.brand).includes(k)
  ).slice(0, 12);

  if(matches.length === 0){ sWrap.classList.add('hidden'); sList.innerHTML=''; return; }

  sList.innerHTML = matches.map(r => `
    <li class="s-item" data-id="${r.id}">
      <span class="g">${r.generic||'-'}</span>
      <span class="b">${r.brand?`(${r.brand})`:''}</span>
      <span class="s">${r.strength?`• ${r.strength}`:''}</span>
      <span class="f">${r.ford?`• ${r.ford}`:''}</span>
    </li>
  `).join('');
  sWrap.classList.remove('hidden');
}

// พิมพ์แล้วแนะนำ
if(sickInput){
  sickInput.addEventListener('input', ()=> renderSuggest(sickInput.value));
}

// คลิกรายการแนะนำ -> เติมฟิลด์ยา
sList.addEventListener('click', (e)=>{
  const li = e.target.closest('.s-item'); if(!li) return;
  const opt = dataOptions.find(o => o.dataset.id === li.dataset.id);
  if(opt){ fill(opt); }
  sWrap.classList.add('hidden');
});

// ถ้ากดเลือกยาจากช่องค้นหาเอง ก็ซ่อนแนะนำ
drugInput.addEventListener('focus', ()=> sWrap.classList.add('hidden'));
document.addEventListener('click', (e)=>{ if(!sWrap.contains(e.target) && e.target!==sickInput){ sWrap.classList.add('hidden'); }});
</script>
</body></html>
