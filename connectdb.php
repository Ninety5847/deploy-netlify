<?php

if($open_connect != 1){
    die(header('Location: form-login.php'));
}

$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'meditag_doc';
$port = NULL;
$socket = NULL;
$connect = mysqli_connect($hostname, $username, $password, $database);
if(!$connect){
    die("การเชื่อมต่อฐานข้อมูลล้มเหลว : " . mysqli_connect_error($connect));
}else{
    mysqli_set_charset($connect, 'utf8');
}
if (!function_exists('h')) {
  function h($v){ return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
}
?>