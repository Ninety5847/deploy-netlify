<?php
require __DIR__.'/config.php'; require __DIR__.'/functions.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id<=0){ $id = (int)$pdo->query("SELECT id_account FROM account ORDER BY id_account DESC LIMIT 1")->fetchColumn(); }
$stmt=$pdo->prepare("SELECT id_account, username_account, email_account, tel_account, docid_account, images_account FROM account WHERE id_account=:id");
$stmt->execute([":id"=>$id]); $u=$stmt->fetch(); if(!$u){ die("ไม่พบข้อมูลผู้ใช้"); }
$avatar=$u['images_account']; $avatar_path=($avatar && file_exists(__DIR__.'/'.$avatar)) ? $avatar : null;
include __DIR__.'/layout/header.php'; ?>
<h1> ข้อมูลส่วนตัว</h1>  
<div class="profile-wrap">
  <div class="profile-card">
    <?php if($avatar_path): ?>
      <img class="avatar" src="<?php echo h($avatar_path); ?>" alt="avatar">
    <?php else: ?>
      <div class="avatar"><?php echo strtoupper(mb_substr($u['username_account'],0,1)); ?></div>
    <?php endif; ?>
    <div class="name mt-3"><?php echo h($u['username_account']); ?></div>
    <div class="muted"><?php echo h($u['email_account']); ?></div>
     <div class="mt-3">
      <div class="muted">เบอร์โทรศัพท์</div>
      <div class="fw-semibold"><?php echo h($u['tel_account']); ?></div>
    </div>
    <div class="mt-3">
      <div class="muted">เลขประจำตัวบุคลากร </div>
      <div class="fw-semibold"><?php echo h($u['docid_account']); ?></div>
    </div>
    <div class="mt-4">
      <a href="profile_edit.php?id=<?php echo (int)$u['id_account']; ?>" class="btn pill">
        <i class="bi bi-pencil-square"></i> แก้ไขข้อมูล
      </a>
    </div>
  </div>
</div>
<?php include __DIR__.'/layout/footer.php'; ?>