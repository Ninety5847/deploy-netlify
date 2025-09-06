<?php
require __DIR__.'/config.php';
$id = (int)($_GET['id'] ?? 0);
if($id<=0){ die('ไม่พบรหัส'); }
$pdo->prepare("DELETE FROM lbheader WHERE id_lbheader=:id")->execute([':id'=>$id]);
// lebeling จะถูกลบตามด้วย FK ON DELETE CASCADE
header("Location: history.php?deleted=1");
