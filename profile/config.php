<?php
$DB_HOST="localhost"; $DB_NAME="meditag_doc"; $DB_USER="root"; $DB_PASS="";
$dsn="mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";
$opt=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::MYSQL_ATTR_INIT_COMMAND=>"SET NAMES utf8mb4"];
try{ $pdo=new PDO($dsn,$DB_USER,$DB_PASS,$opt);}catch(PDOException $e){ die("DB error: ".$e->getMessage());}
?>