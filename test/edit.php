<?php
require __DIR__ . "/config.php";
require __DIR__ . "/functions.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM drug WHERE id_drug = :id");
$stmt->execute([':id'=>$id]);
$row = $stmt->fetch();
if (!$row) {
    http_response_code(404);
    die("ไม่พบข้อมูล");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $generic_drug  = trim($_POST['generic_drug'] ?? '');
    $brand_drug    = trim($_POST['brand_drug'] ?? '');
    $strength_drug = trim($_POST['strength_drug'] ?? '');
    $use_drug      = trim($_POST['use_drug'] ?? '');
    $for_drug      = trim($_POST['for_drug'] ?? '');
    $storage_drug  = trim($_POST['storage_drug'] ?? '');
    $warnings_drug = trim($_POST['warnings_drug'] ?? '');
    $kind_drug     = trim($_POST['kind_drug'] ?? '');

    if ($generic_drug === '') {
        $error = "กรุณากรอกชื่อสามัญ (generic_drug)";
    } else {
        list($ok, $imgOrErr) = upload_image($_FILES['image_drug'] ?? null, $row['image_drug']);
        if (!$ok) {
            $error = $imgOrErr;
        } else {
            $image_drug = $imgOrErr;
            $stmt = $pdo->prepare("UPDATE drug SET generic_drug=:generic_drug, brand_drug=:brand_drug, strength_drug=:strength_drug, use_drug=:use_drug, for_drug=:for_drug, storage_drug=:storage_drug, warnings_drug=:warnings_drug, image_drug=:image_drug, kind_drug=:kind_drug WHERE id_drug=:id");
            $stmt->execute([
                ':generic_drug' => $generic_drug,
                ':brand_drug' => $brand_drug,
                ':strength_drug' => $strength_drug,
                ':use_drug' => $use_drug,
                ':for_drug' => $for_drug,
                ':storage_drug' => $storage_drug,
                ':warnings_drug' => $warnings_drug,
                ':image_drug' => $image_drug,
                ':kind_drug' => $kind_drug,
                ':id' => $id,
            ]);
            session_start();
            $_SESSION['flash'] = "แก้ไขข้อมูลยาเรียบร้อยแล้ว";
            header("Location: index.php");
            exit;
        }
    }
}

include __DIR__ . "/layout/header.php";
?>
<div class="card card-soft p-4">
  <h5 class="mb-3">แก้ไขข้อมูลยา</h5>
  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo h($error); ?></div>
  <?php endif; ?>
  <form method="post" enctype="multipart/form-data" accept-charset="utf-8">
    <?php $values = array_merge($row, $_POST ?? []); include __DIR__ . "/form_partial.php"; ?>
    <div class="mt-4 d-flex gap-2">
      <button class="btn btn-primary" type="submit"><i class="bi bi-check2"></i> บันทึก</button>
      <a class="btn btn-outline-secondary" href="index.php">ยกเลิก</a>
    </div>
  </form>
</div>
<?php include __DIR__ . "/layout/footer.php"; ?>
