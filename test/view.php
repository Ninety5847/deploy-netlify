<?php
require __DIR__ . "/config.php";
require __DIR__ . "/functions.php";
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM drug WHERE id_drug = :id");
$stmt->execute([':id'=>$id]);
$r = $stmt->fetch();
if (!$r) { http_response_code(404); die("ไม่พบข้อมูล"); }
include __DIR__ . "/layout/header.php";
?>
<div class="card card-soft p-4">
  <div class="row g-4">
    <div class="col-md-4">
      <?php if (!empty($r['image_drug']) && file_exists(__DIR__ . "/" . $r['image_drug'])): ?>
        <img src="<?php echo h($r['image_drug']); ?>" class="img-fluid rounded" alt="">
      <?php else: ?>
        <div class="bg-light border rounded d-flex align-items-center justify-content-center" style="height:240px;">ไม่มีรูป</div>
      <?php endif; ?>
    </div>
    <div class="col-md-8">
      <h5 class="mb-3"><?php echo h($r['generic_drug']); ?> <span class="text-muted">/ <?php echo h($r['brand_drug']); ?></span></h5>
      <dl class="row mb-0">
        <dt class="col-sm-3">ความแรงยา</dt><dd class="col-sm-9"><?php echo h($r['strength_drug']); ?></dd>
        <dt class="col-sm-3">วิธีใช้</dt><dd class="col-sm-9"><?php echo h($r['use_drug']); ?></dd>
        <dt class="col-sm-3">ชนิดยา</dt><dd class="col-sm-9"><?php echo h($r['kind_drug']); ?></dd>
        <dt class="col-sm-3">สรรพคุณ</dt><dd class="col-sm-9"><?php echo h($r['for_drug']); ?></dd>
        <dt class="col-sm-3">การเก็บรักษา</dt><dd class="col-sm-9"><?php echo h($r['storage_drug']); ?></dd>
        <dt class="col-sm-3">คำเตือน</dt><dd class="col-sm-9"><?php echo h($r['warnings_drug']); ?></dd>
      </dl>
      <div class="mt-4 d-flex gap-2">
        <a class="btn btn-outline-primary" href="edit.php?id=<?php echo (int)$r['id_drug']; ?>"><i class="bi bi-pencil-square"></i> แก้ไข</a>
        <a class="btn btn-outline-danger" href="delete.php?id=<?php echo (int)$r['id_drug']; ?>" onclick="return confirm('ยืนยันการลบ?')"><i class="bi bi-trash"></i> ลบ</a>
        <a class="btn btn-secondary ms-auto" href="index.php">กลับ</a>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . "/layout/footer.php"; ?>
