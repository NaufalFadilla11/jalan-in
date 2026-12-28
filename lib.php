<?php
require __DIR__.'/config.php';
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
session_start();
$db=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$_SESSION['csrf']??=bin2hex(random_bytes(16));
if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??$_SERVER['HTTP_X_CSRF']??''))){http_response_code(403);exit('Sesi tidak valid. Muat ulang halaman.');}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function csrf(){return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
function q($sql,$p=[]){global $db;$s=$db->prepare($sql);$s->execute($p);return $s;}
function wajib_login(){if(empty($_SESSION['peran'])){header('Location: login.php');exit;}}
function admin(){return ($_SESSION['peran']??'')==='admin';}
function wajib_admin(){if(!admin()){http_response_code(403);exit('Hanya Admin yang boleh mengubah data.');}}
function kriteria(){return q('SELECT * FROM kriteria ORDER BY id_kriteria')->fetchAll();}
function saw(){
  $k=kriteria();$r=[];
  foreach(q('SELECT r.*,p.id_kriteria,p.nilai_rating FROM ruas_jalan r JOIN penilaian p USING(id_jalan) ORDER BY r.id_jalan') as $b){
    $r[$b['id_jalan']]??=$b+['x'=>[],'r'=>[],'t'=>[],'v'=>0];$r[$b['id_jalan']]['x'][$b['id_kriteria']]=(float)$b['nilai_rating'];}
  foreach($k as $c){$i=$c['id_kriteria'];$kol=array_map(fn($a)=>$a['x'][$i],$r);if(!$kol)break;
    foreach($r as &$a){$a['r'][$i]=$c['atribut']==='cost'?min($kol)/$a['x'][$i]:$a['x'][$i]/max($kol);$a['t'][$i]=$a['r'][$i]*$c['bobot'];$a['v']+=$a['t'][$i];}unset($a);}
  usort($r,fn($a,$b)=>$b['v']<=>$a['v']);return $r;
}
function simpan_hasil(){global $db;$db->beginTransaction();q('DELETE FROM hasil_perhitungan');
  foreach(saw() as $n=>$a){q('INSERT INTO hasil_perhitungan(id_jalan,nilai_preferensi,peringkat,tanggal_hitung) VALUES(?,?,?,CURDATE())',[$a['id_jalan'],$a['v'],$n+1]);
    foreach($a['r'] as $i=>$v)q('UPDATE penilaian SET nilai_normalisasi=?,nilai_terbobot=? WHERE id_jalan=? AND id_kriteria=?',[$v,$a['t'][$i],$a['id_jalan'],$i]);}
  $db->commit();}
function tabel($h,$baris){echo '<div class="c"><table><tr>';foreach($h as $x)echo "<th>$x</th>";echo '</tr>';foreach($baris as $b){echo '<tr>';foreach($b as $x)echo "<td>$x</td>";echo '</tr>';}echo '</table></div>';}
function n4($v){return number_format($v,4,',','.');}
function ikon($d){return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="'.$d.'"/></svg>';}
function tingkat($v){return $v>=0.75?0:($v>=0.6?1:2);}
function atas($judul){
  $menu=['index.php'=>['Analisis SAW','M5 5h4v4H5zM15 15h4v4h-4zM15 5h4v4h-4zM5 15h4v4H5zM9 9l6 6M15 9l-6 6'],'jalan.php'=>['Data Jalan & Kerusakan','M7 3 4 21M17 3l3 18M12 4v3m0 4v3m0 4v3'],'kriteria.php'=>['Kriteria & Bobot','M12 4v16M5 7h14M5 7l-3 7h6zM19 7l-3 7h6zM8 20h8'],'hasil.php'=>['Hasil Rekomendasi','M12 3a6 6 0 1 0 0 12 6 6 0 0 0 0-12zM9 14l-2 7 5-3 5 3-2-7'],'laporan.php'=>['Simulasi & Laporan','M6 3h9l4 4v14H6zM9 13h7M9 17h7']];
  $ini=basename($_SERVER['SCRIPT_NAME']);$n=q('SELECT COUNT(*) FROM ruas_jalan')->fetchColumn();
  echo '<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($judul).' - JALAN.IN</title><link rel="stylesheet" href="style.css?v=2"><div class="wrap"><nav><div class="logo"><b>JALAN<span class="in">.IN</span></b><small>Kelurahan Semarang • Banjarnegara<br>Prioritas Cerdas, Jalan Tuntas.</small></div>';
  foreach($menu as $f=>[$t,$d])echo '<a class="'.($ini===$f?'on':'').'" href="'.$f.'">'.ikon($d).'<span>'.e($t).'</span>'.($ini===$f?'<em>ACTIVE</em>':($f==='jalan.php'||$f==='hasil.php'?"<em>$n</em>":'')).'</a>';
  echo '<form class="user" method="post" action="logout.php">'.csrf().'<b>'.e(ucfirst($_SESSION['peran'])).' Kelurahan</b><small>Perencanaan Pembangunan</small><button>Keluar</button></form></nav><main><header><span>Dashboard / '.e($judul).'</span><b>PRIORITAS PERBAIKAN JALAN KELURAHAN SEMARANG — METODE SAW</b><span>'.date('d-m-Y').'</span></header>'.($ini==='index.php'?'':'<h1>'.e($judul).'</h1>');}
function bawah(){echo '</main></div></html>';}
