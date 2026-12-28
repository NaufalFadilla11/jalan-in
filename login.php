<?php require 'lib.php';
if(!q('SELECT COUNT(*) FROM pengguna')->fetchColumn()){
  foreach([['admin',SANDI_ADMIN],['peninjau',SANDI_PENINJAU]] as [$u,$s])q('INSERT IGNORE INTO pengguna(username,password_hash,peran) VALUES(?,?,?)',[$u,password_hash($s,PASSWORD_DEFAULT),$u]);
  simpan_hasil();
}
$pesan='';
if($_SERVER['REQUEST_METHOD']==='POST'){$u=q('SELECT * FROM pengguna WHERE username=?',[$_POST['u']??''])->fetch();
  if($u&&password_verify((string)($_POST['p']??''),$u['password_hash'])){session_regenerate_id(true);$_SESSION['peran']=$u['peran'];header('Location: index.php');exit;}
  sleep(1);$pesan='Nama pengguna atau kata sandi salah.';}
?><!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Masuk - JALAN.IN</title><link rel="stylesheet" href="style.css?v=2"><form method="post" class="c login"><?=csrf()?><h2>Masuk ke JALAN<span class="in">.IN</span></h2><p><small>Prioritas Cerdas, Jalan Tuntas.</small></p><p><?=e($pesan)?></p><label>Nama pengguna<input name="u" required></label><label>Kata sandi<input type="password" name="p" required></label><button class="p">Masuk</button></form>
