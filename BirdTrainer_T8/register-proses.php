<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: register.php'); exit; }
$nama=trim($_POST['nama']??''); $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??''; $konfirmasi=$_POST['konfirmasi']??''; $gender=$_POST['jenis_kelamin']??'';
if($nama===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<8||!in_array($gender,['Laki-laki','Perempuan'],true)){header('Location: register.php?status=invalid');exit;}
if($password!==$konfirmasi){header('Location: register.php?status=mismatch');exit;}
require_once __DIR__.'/koneksi.php';
try {
 $q=koneksi_db()->prepare('INSERT INTO tb_akun (nama,email,password_hash,jenis_kelamin,tanggal_daftar) VALUES (:nama,:email,:password,:gender,:tanggal)');
 $q->execute(['nama'=>$nama,'email'=>$email,'password'=>password_hash($password,PASSWORD_DEFAULT),'gender'=>$gender,'tanggal'=>date('Y-m-d')]);
} catch(PDOException $e) {
 if($e->getCode()==='23000'){header('Location: register.php?status=exists');exit;}
 header('Location: register.php?status=database');exit;
}
session_regenerate_id(true);$_SESSION['nama_pengguna']=$nama;$_SESSION['email_pengguna']=$email;
header('Location: admin/index.php');exit;
