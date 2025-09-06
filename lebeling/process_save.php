<?php
require __DIR__.'/config.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: index.php'); exit; }

// 1) Patient upsert (by code_patient)
$code   = trim($_POST['code_patient'] ?? '');
$name   = trim($_POST['name_patient'] ?? '');
$gender = $_POST['gender_patient'] ?? 'ชาย';
$birth  = $_POST['birth_patient'] ?: null;
$weight = ($_POST['weight_patient']!=='') ? (int)$_POST['weight_patient'] : null;


if($code==='' || $name===''){ die('กรอกข้อมูลผู้ป่วยไม่ครบ'); }

$pdo->beginTransaction();
try{
  // หา/อัปเดต/เพิ่มผู้ป่วย
  $stmt = $pdo->prepare("SELECT id_patient FROM patient WHERE code_patient = :c LIMIT 1");
  $stmt->execute([':c'=>$code]);
  $pid = $stmt->fetchColumn();

  if($pid){
    $sql = "UPDATE patient SET name_patient=:n, gender_patient=:g, birth_patient=:b, weight_patient=:w, update_patient=NOW()
            WHERE id_patient=:id";
    $pdo->prepare($sql)->execute([':n'=>$name,':g'=>$gender,':b'=>$birth,':w'=>$weight,':id'=>$pid]);
  }else{
    $sql = "INSERT INTO patient(code_patient,name_patient,gender_patient,birth_patient,weight_patient,created_patient)
            VALUES(:c,:n,:g,:b,:w,NOW())";
    $pdo->prepare($sql)->execute([':c'=>$code,':n'=>$name,':g'=>$gender,':b'=>$birth,':w'=>$weight]);
    $pid = $pdo->lastInsertId();
  }

 
  $id_account = (int)($_POST['id_account'] ?? 0);
  $date_pres  = $_POST['date_prescribe_lbheader'] ?: null;
  $date_disp  = $_POST['date_dispensed_lbheader'] ?: null;

  $pdo->prepare("INSERT INTO lbheader(id_patient,id_account,date_prescribe_lbheader,date_dispensed_lbheader,date_printed_lbheader)
                 VALUES(?,?,?,?,NOW())")
      ->execute([$pid, $id_account, $date_pres, $date_disp]);
  $hid = $pdo->lastInsertId();

  
  $vals = [
    'id_drug' => $_POST['id_drug'] ?? null,
    'generic_lebeling' => $_POST['generic_lebeling'] ?? null,
    'brand_lebeling'   => $_POST['brand_lebeling'] ?? null,
    'strength_lebeling'=> $_POST['strength_lebeling'] ?? null,
    'use_lebeling'     => $_POST['use_lebeling'] ?: null,
    'kind_lebeling'    => $_POST['kind_lebeling'] ?: null,
    'for_lebeling'     => $_POST['for_lebeling'] ?? null,
    'dose_lebeling'    => $_POST['dose_lebeling'] ?? null,
    'frequency_lebeling'=> $_POST['frequency_lebeling'] ?? null,
    'days_lebeling'    => ($_POST['days_lebeling']!=='') ? (int)$_POST['days_lebeling'] : null,
    'how_lebeling'     => $_POST['how_lebeling'] ?? null,
    'warning_lebeling' => $_POST['warning_lebeling'] ?? null,
  ];

  $sql = "INSERT INTO lebeling
          (id_lbheader,id_drug,generic_lebeling,brand_lebeling,strength_lebeling,use_lebeling,kind_lebeling,for_lebeling,
           dose_lebeling,frequency_lebeling,days_lebeling,how_lebeling,warning_lebeling,created_lebeling)
          VALUES(:hid,:id_drug,:gn,:bn,:st,:usee,:kind,:forr,:dose,:freq,:days,:howw,:warn,NOW())";
  $pdo->prepare($sql)->execute([
    ':hid'=>$hid,
    ':id_drug'=>$vals['id_drug']!=='' ? $vals['id_drug'] : null,
    ':gn'=>$vals['generic_lebeling'], ':bn'=>$vals['brand_lebeling'], ':st'=>$vals['strength_lebeling'],
    ':usee'=>$vals['use_lebeling'], ':kind'=>$vals['kind_lebeling'], ':forr'=>$vals['for_lebeling'],
    ':dose'=>$vals['dose_lebeling'], ':freq'=>$vals['frequency_lebeling'], ':days'=>$vals['days_lebeling'],
    ':howw'=>$vals['how_lebeling'], ':warn'=>$vals['warning_lebeling'],
  ]);

  $pdo->commit();

  //  บันทึกเสร็จแล้ว เด้งไปหน้าพิมพ์ทันที
  header("Location: print_label.php?id=".$hid);
  exit;

}catch(Exception $ex){
  $pdo->rollBack();
  echo "บันทึกไม่สำเร็จ: ".h($ex->getMessage());
}
