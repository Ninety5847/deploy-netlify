<?php
// expects: $values (array), $mode ('create' or 'edit') [optional]
require_once __DIR__ . "/functions.php";
$use_opts  = get_use_options();
$kind_opts = get_kind_options();
?>
<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">ชื่อสามัญ  <span class="text-danger">*</span></label>
    <input type="text" name="generic_drug" class="form-control" maxlength="40" required value="<?php echo h($values['generic_drug'] ?? ''); ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">ชื่อการค้า</label>
    <input type="text" name="brand_drug" class="form-control" maxlength="40" value="<?php echo h($values['brand_drug'] ?? ''); ?>">
  </div>
  <div class="col-12">
    <label class="form-label">ความแรงยา/รูปแบบ </label>
    <input type="text" name="strength_drug" class="form-control" maxlength="250" value="<?php echo h($values['strength_drug'] ?? ''); ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">วิธีใช้ </label>
    <select name="use_drug" class="form-select">
      <option value="">— เลือก —</option>
      <?php foreach ($use_opts as $o): ?>
        <option value="<?php echo h($o); ?>" <?php echo (($values['use_drug'] ?? '') === $o) ? 'selected' : ''; ?>>
          <?php echo h($o); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">ชนิดยา </label>
    <select name="kind_drug" class="form-select">
      <option value="">— เลือก —</option>
      <?php foreach ($kind_opts as $o): ?>
        <option value="<?php echo h($o); ?>" <?php echo (($values['kind_drug'] ?? '') === $o) ? 'selected' : ''; ?>>
          <?php echo h($o); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-12">
    <label class="form-label">สรรพคุณ </label>
    <input type="text" name="for_drug" class="form-control" maxlength="250" value="<?php echo h($values['for_drug'] ?? ''); ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">การเก็บรักษา </label>
    <input type="text" name="storage_drug" class="form-control" maxlength="250" value="<?php echo h($values['storage_drug'] ?? ''); ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">คำเตือน/ข้อควรระวัง</label>
    <input type="text" name="warnings_drug" class="form-control" maxlength="250" value="<?php echo h($values['warnings_drug'] ?? ''); ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">รูปภาพยา  <?php if (!empty($values['image_drug'])) echo '<span class="text-muted">(อัปโหลดใหม่เพื่อแทนที่)</span>'; ?></label>
    <input type="file" name="image_drug" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp">
    <?php if (!empty($values['image_drug']) && file_exists(__DIR__ . "/" . $values['image_drug'])): ?>
      <div class="mt-2">
        <img src="<?php echo h($values['image_drug']); ?>" class="thumb" alt="">
      </div>
    <?php endif; ?>
  </div>
</div>
