<?php
require __DIR__ . "/config.php";
require __DIR__ . "/functions.php";
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header("Location: index.php"); exit; }

// Get image path first to remove file
$stmt = $pdo->prepare("SELECT image_drug FROM drug WHERE id_drug = :id");
$stmt->execute([':id'=>$id]);
$row = $stmt->fetch();

$stmt = $pdo->prepare("DELETE FROM drug WHERE id_drug = :id");
$stmt->execute([':id'=>$id]);

if ($row && !empty($row['image_drug']) && file_exists(__DIR__ . "/" . $row['image_drug'])) {
    @unlink(__DIR__ . "/" . $row['image_drug']);
}

session_start();
$_SESSION['flash'] = "ลบข้อมูลสำเร็จ";
header("Location: index.php");
exit;
