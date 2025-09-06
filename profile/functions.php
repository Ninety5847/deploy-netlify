<?php
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function upload_avatar($file,$oldPath=null){
  if(!$file||!isset($file['error'])) return [true,$oldPath];
  if($file['error']===UPLOAD_ERR_NO_FILE) return [true,$oldPath];
  if($file['error']!==UPLOAD_ERR_OK) return [false,"Upload error: ".$file['error']];
  $allowed=['jpg','jpeg','png','gif','webp']; $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
  if(!in_array($ext,$allowed)) return [false,"Allow only: ".implode(', ',$allowed)];
  if($file['size']>3*1024*1024) return [false,"File too large (>3MB)"];
  $dir=__DIR__."/uploads_account"; if(!is_dir($dir)) mkdir($dir,0777,true);
  $name="avatar_".uniqid().".".$ext; $dest=$dir."/".$name;
  if(!move_uploaded_file($file['tmp_name'],$dest)) return [false,"Move failed"];
  if($oldPath && file_exists(__DIR__."/".$oldPath)) @unlink(__DIR__."/".$oldPath);
  return [true,"uploads_account/".$name];
}
?>