<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/config/config.php';
$cfg=require dirname(__DIR__).'/config/config.php';
$db=$cfg['database']??[];
try{$pdo=new PDO('mysql:host='.($db['host']??'localhost').';dbname='.($db['name']??'').';charset=utf8mb4',$db['username']??'',$db['password']??'', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);}catch(Throwable $e){http_response_code(500);exit('Database App Center belum siap. Periksa konfigurasi database hosting.');}
if(session_status()!==PHP_SESSION_ACTIVE)session_start();
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function csrf_token(){if(empty($_SESSION['ac_csrf']))$_SESSION['ac_csrf']=bin2hex(random_bytes(32));return $_SESSION['ac_csrf'];}
function csrf_check(){if(!hash_equals($_SESSION['ac_csrf']??'',$_POST['csrf']??'')){http_response_code(419);exit('Sesi tidak valid. Muat ulang halaman.');}}
function admin_only(){if(empty($_SESSION['ac_admin'])){header('Location: login.php');exit;}}
