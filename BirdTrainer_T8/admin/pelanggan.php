<?php
require_once __DIR__.'/bootstrap.php';
function pelanggan_h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
if(empty($_SESSION['csrf_pelanggan']))$_SESSION['csrf_pelanggan']=bin2hex(random_bytes(32));$csrf=$_SESSION['csrf_pelanggan'];$error='';
$flash=$_SESSION['flash_pelanggan']??'';unset($_SESSION['flash_pelanggan']);
try{
 $db=koneksi_db();
 if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!hash_equals($csrf,(string)($_POST['csrf']??'')))throw new RuntimeException('Formulir kedaluwarsa. Muat ulang halaman.');
  $aksi=$_POST['aksi']??'';
  if($aksi==='hapus'){
   $id=filter_input(INPUT_POST,'id_akun',FILTER_VALIDATE_INT);
   if(!$id)throw new RuntimeException('Data akun tidak valid.');
   $q=$db->prepare('SELECT email FROM tb_akun WHERE id_akun=?');$q->execute([$id]);$target=$q->fetch();
   if($target && strtolower($target['email'])===strtolower($_SESSION['email_pengguna']??''))throw new RuntimeException('Akun yang sedang dipakai tidak dapat dihapus.');
   $q=$db->prepare('DELETE FROM tb_akun WHERE id_akun=?');$q->execute([$id]);$_SESSION['flash_pelanggan']='Akun pelanggan berhasil dihapus.';
  }elseif($aksi==='simpan'){
   $id=filter_input(INPUT_POST,'id_akun',FILTER_VALIDATE_INT)?:null;$nama=trim($_POST['nama']??'');$email=strtolower(trim($_POST['email']??''));$gender=$_POST['jenis_kelamin']??'';$pass=$_POST['password']??'';
   if($nama===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||!in_array($gender,['Laki-laki','Perempuan'],true))throw new RuntimeException('Isi nama, email valid, dan jenis kelamin.');
   if($id){$q=$db->prepare('UPDATE tb_akun SET nama=?,email=?,jenis_kelamin=? WHERE id_akun=?');$q->execute([$nama,$email,$gender,$id]);if(strtolower($_SESSION['email_pengguna']??'')===strtolower($_POST['email_lama']??'')){$_SESSION['nama_pengguna']=$nama;$_SESSION['email_pengguna']=$email;}$_SESSION['flash_pelanggan']='Data pelanggan berhasil diperbarui.';}
   else{if(strlen($pass)<8)throw new RuntimeException('Password akun baru minimal 8 karakter.');$q=$db->prepare('INSERT INTO tb_akun(nama,email,password_hash,jenis_kelamin,tanggal_daftar) VALUES(?,?,?,?,?)');$q->execute([$nama,$email,password_hash($pass,PASSWORD_DEFAULT),$gender,date('Y-m-d')]);$_SESSION['flash_pelanggan']='Akun pelanggan berhasil ditambahkan.';}
  }
  header('Location: pelanggan.php');exit;
 }
 $edit=null;$eid=filter_input(INPUT_GET,'edit',FILTER_VALIDATE_INT);if($eid){$q=$db->prepare('SELECT id_akun,nama,email,jenis_kelamin,tanggal_daftar FROM tb_akun WHERE id_akun=?');$q->execute([$eid]);$edit=$q->fetch()?:null;}
 $rows=$db->query('SELECT id_akun,nama,email,jenis_kelamin,tanggal_daftar FROM tb_akun ORDER BY tanggal_daftar DESC,id_akun DESC')->fetchAll();
}catch(Throwable $e){$error=$e instanceof PDOException&&$e->getCode()==='23000'?'Email tersebut sudah digunakan.':($e instanceof PDOException?'Database belum siap. Periksa koneksi dan tabel tb_akun.':$e->getMessage());$rows=$rows??[];$edit=$edit??null;}
$activePage='pelanggan';$pageTitle='Pelanggan';require __DIR__.'/partials/header.php';?>
<section class="page-intro"><p class="eyebrow">CRUD DATA AKUN</p><h2>Kelola pelanggan</h2><p>Tambah, lihat, ubah, atau hapus akun yang tersimpan pada database.</p></section>
<?php if($flash):?><div class="crud-alert"><?=pelanggan_h($flash)?></div><?php endif;if($error):?><div class="crud-alert error"><?=pelanggan_h($error)?></div><?php endif;?>
<section class="content-panel"><div class="panel-heading"><div><p class="eyebrow">FORM PELANGGAN</p><h2><?=$edit?'Ubah data pelanggan':'Tambah pelanggan'?></h2></div><?php if($edit):?><a class="text-link" href="pelanggan.php">Batal</a><?php endif;?></div>
<form class="customer-form" method="post"><input type="hidden" name="csrf" value="<?=pelanggan_h($csrf)?>"><input type="hidden" name="aksi" value="simpan"><input type="hidden" name="id_akun" value="<?=pelanggan_h($edit['id_akun']??'')?>"><input type="hidden" name="email_lama" value="<?=pelanggan_h($edit['email']??'')?>"><label>Nama<input name="nama" required maxlength="100" value="<?=pelanggan_h($edit['nama']??'')?>"></label><label>Email<input type="email" name="email" required maxlength="100" value="<?=pelanggan_h($edit['email']??'')?>"></label><label>Jenis kelamin<select name="jenis_kelamin" required><option value="Laki-laki" <?=($edit['jenis_kelamin']??'')==='Laki-laki'?'selected':''?>>Laki-laki</option><option value="Perempuan" <?=($edit['jenis_kelamin']??'')==='Perempuan'?'selected':''?>>Perempuan</option></select></label><?php if(!$edit):?><label>Password awal<input type="password" name="password" minlength="8" required></label><?php endif;?><div class="customer-submit"><button class="admin-primary-button"><?=$edit?'Simpan perubahan':'Tambah pelanggan'?></button></div></form></section>
<section class="content-panel"><div class="panel-heading"><div><p class="eyebrow">DATABASE TB_AKUN</p><h2>Daftar pelanggan (<?=count($rows)?>)</h2></div></div><?php if(!$rows):?><div class="empty-state"><h3>Belum ada akun</h3><p>Akun yang mendaftar melalui halaman register tampil di sini.</p></div><?php else:?><div class="table-scroll"><table class="admin-table"><thead><tr><th>Nama</th><th>Email</th><th>Jenis kelamin</th><th>Tanggal daftar</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $a):?><tr><td><?=pelanggan_h($a['nama'])?></td><td><?=pelanggan_h($a['email'])?></td><td><?=pelanggan_h($a['jenis_kelamin'])?></td><td><?=pelanggan_h($a['tanggal_daftar'])?></td><td class="customer-actions"><a class="text-link" href="?edit=<?=(int)$a['id_akun']?>">Ubah</a><?php if(strtolower($a['email'])!==strtolower($_SESSION['email_pengguna']??'')):?><form method="post" onsubmit="return confirm('Hapus akun ini?')"><input type="hidden" name="csrf" value="<?=pelanggan_h($csrf)?>"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id_akun" value="<?=(int)$a['id_akun']?>"><button class="customer-delete">Hapus</button></form><?php else:?><small>Akun aktif</small><?php endif;?></td></tr><?php endforeach;?></tbody></table></div><?php endif;?></section><?php require __DIR__.'/partials/footer.php';?>
