<?php
require __DIR__.'/config.php'; require __DIR__.'/functions.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt=$pdo->prepare("SELECT * FROM account WHERE id_account=:id"); $stmt->execute([":id"=>$id]); $u=$stmt->fetch();
if(!$u){ die("ไม่พบข้อมูลผู้ใช้"); }
$error=null; $done=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
  $username=trim($_POST['username_account']??''); $email=trim($_POST['email_account']??''); $docid=trim($_POST['docid_account']??''); $tel=trim($_POST['tel_account']??'');
  if($username===''){ $error="กรุณากรอกชื่อ"; }
  elseif($email===''){ $error="กรุณากรอกอีเมล"; }
  else{
    list($ok,$res)=upload_avatar($_FILES['avatar']??null, $u['images_account']);
    if(!$ok){ $error=$res; } else {
      $img=$res;
      $sql="UPDATE account SET username_account=:u,email_account=:e,tel_account=:t,docid_account=:d,images_account=:img WHERE id_account=:id";
      $pdo->prepare($sql)->execute([":u"=>$username,":e"=>$email,":t"=>$tel,":d"=>$docid,":img"=>$img,":id"=>$id]);
      $done=true;
      $stmt=$pdo->prepare("SELECT * FROM account WHERE id_account=:id"); $stmt->execute([":id"=>$id]); $u=$stmt->fetch();
    }
  }
}
include __DIR__.'/layout/header.php'; ?>
<div class="profile-wrap">
  <div class="profile-card" style="padding-top: 100px;">
    <a href="profile.php?id=<?php echo (int)$u['id_account']; ?>" class="btn btn-sm btn-outline-secondary position-absolute" style="left:16px; top:16px;">
      <i class="bi bi-arrow-left"></i> กลับ
    </a>
    <div class="name mb-2">แก้ไขโปรไฟล์</div>
    <?php if($done): ?><div class="alert alert-success">บันทึกเรียบร้อย</div>
    <?php elseif($error): ?><div class="alert alert-danger"><?php echo h($error); ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="text-start mx-auto" style="max-width:520px;">
      <div class="mb-3"><label class="form-label">ชื่อ</label>
        <input type="text" class="form-control" name="username_account" value="<?php echo h($u['username_account']); ?>" required></div>
      <div class="mb-3"><label class="form-label">อีเมล</label>
        <input type="email" class="form-control" name="email_account" value="<?php echo h($u['email_account']); ?>" required></div>
      <div class="mb-3"><label class="form-label">รหัสบุคลากร</label>
        <input type="text" class="form-control" name="docid_account" value="<?php echo h($u['docid_account']); ?>"></div>
        <div class="mb-3"><label class="form-label">เบอร์โทรศัพท์</label>
        <input type="text" class="form-control" name="tel_account" value="<?php echo h($u['tel_account']); ?>" required></div>
      <div class="mb-3"><label class="form-label">รูปโปรไฟล์ </label>
        <input type="file" class="form-control" name="avatar" accept=".jpg,.jpeg,.png,.gif,.webp"></div>
      <div class="d-flex gap-2">
        <button class="btn pill" type="submit"><i class="bi bi-check2"></i> บันทึก</button>
        <a class="btn btn-outline-secondary" href="profile.php?id=<?php echo (int)$u['id_account']; ?>">ยกเลิก</a>
      </div>
    </form>
  </div>
</div>
<?php include __DIR__.'/layout/footer.php'; ?>