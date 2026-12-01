<?php
session_start();
$host='localhost'; $db='tourism_guide'; $user='root'; $pass='';
try { $pdo=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
catch(PDOException $e){ die('Database connection failed. Import database.sql in phpMyAdmin and check includes/config.php.'); }
function h($v){ return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); }
function logged_in(){ return isset($_SESSION['user']); }
function require_login(){ if(!logged_in()){ header('Location: login.php'); exit; } }
function is_admin(){ return isset($_SESSION['user']) && $_SESSION['user']['role']==='admin'; }
?>
