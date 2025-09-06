<?php
require __DIR__ . "/config.php";
require __DIR__ . "/functions.php";
include __DIR__ . "/layout/header.php";

// Search + pagination
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$where = "";
$params = [];
if ($q !== "") {
    $where = "WHERE generic_drug LIKE :kw OR brand_drug LIKE :kw OR strength_drug LIKE :kw OR use_drug LIKE :kw OR kind_drug LIKE :kw";
    $params[':kw'] = "%" . $q . "%";
}

// Count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM drug $where");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

// Data
$stmt = $pdo->prepare("SELECT * FROM drug $where ORDER BY id_drug DESC LIMIT :limit OFFSET :offset");
foreach ($params as $k => $v) { $stmt->bindValue($k, $v, PDO::PARAM_STR); }
$stmt->bindValue(":limit", $perPage, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
?>

<div class="card card-soft p-3 mb-4">
  <form class="d-flex align-items-center gap-2" method="get" action="">
    <div class="input-group">
      <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
      <input type="text" name="q" class="form-control" placeholder="ค้นหายา (ชื่อสามัญ/ชื่อการค้า)" value="<?php echo h($q); ?>">
    </div>
    <button class="btn btn-outline-secondary" type="submit">ค้นหา</button>
    <a href="create.php" class="btn btn-primary ms-auto"><i class="bi bi-plus-lg"></i> </a>
  </form>
</div>

<div class="card card-soft">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th style="width: 80px;">รูปภาพ</th>
          <th>ชื่อสามัญ </th>
          <th>ชื่อการค้า </th>
          <th>ชนิดยา</th>
          <th class="text-end">การจัดการ</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="7" class="text-center py-4 text-muted">ไม่พบข้อมูล</td></tr>
        <?php else: foreach ($rows as $r): ?>
          <tr>
            <td>
              <?php if (!empty($r['image_drug']) && file_exists(__DIR__ . "/" . $r['image_drug'])): ?>
                <img src="<?php echo h($r['image_drug']); ?>" class="thumb" alt="">
              <?php else: ?>
                <span class="text-muted">—</span>
              <?php endif; ?>
            </td>
            <td><?php echo h($r['generic_drug']); ?></td>
            <td><?php echo h($r['brand_drug']); ?></td>
            <td><?php echo h($r['kind_drug']); ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-secondary" href="view.php?id=<?php echo (int)$r['id_drug']; ?>" title="รายละเอียด"><i class="bi bi-eye"></i></a>
              <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?php echo (int)$r['id_drug']; ?>" title="แก้ไข"><i class="bi bi-pencil-square"></i></a>
              <a class="btn btn-sm btn-outline-danger" href="delete.php?id=<?php echo (int)$r['id_drug']; ?>" title="ลบ" onclick="return confirm('ยืนยันการลบรายการนี้?')"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <nav class="p-3">
      <ul class="pagination justify-content-center mb-0">
        <?php for ($i=1; $i<=$totalPages; $i++): 
            $qs = http_build_query(['q'=>$q, 'page'=>$i]);
            $active = ($i === $page) ? 'active' : '';
        ?>
          <li class="page-item <?php echo $active; ?>"><a class="page-link" href="?<?php echo $qs; ?>"><?php echo $i; ?></a></li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php endif; ?>
</div>

<?php include __DIR__ . "/layout/footer.php"; ?>
