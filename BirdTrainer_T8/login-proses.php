<?php
session_start();
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: login.php');exit;}
$email=strtolower(trim($_POST['email']??''));$password=$_POST['password']??'';
if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$password===''){header('Location: login.php?status=invalid');exit;}
require_once __DIR__.'/koneksi.php';
try{$q=koneksi_db()->prepare('SELECT nama,email,password_hash FROM tb_akun WHERE email=? LIMIT 1');$q->execute([$email]);$akun=$q->fetch();}
catch(Throwable $e){header('Location: login.php?status=database');exit;}
if(!$akun||!password_verify($password,$akun['password_hash'])){header('Location: login.php?status=invalid');exit;}
session_regenerate_id(true);$_SESSION['nama_pengguna']=$akun['nama'];$_SESSION['email_pengguna']=$akun['email'];
header('Location: admin/index.php');exit;
