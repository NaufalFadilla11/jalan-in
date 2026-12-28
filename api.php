<?php require __DIR__.'/lib.php';require __DIR__.'/pengaturan.php';wajib_login();wajib_admin();
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
function tolak(){http_response_code(400);exit('Data tidak valid.');}
$d=json_decode(file_get_contents('php://input'),true);
if(!isset($d['roads'],$d['cr'],$d['w'],$d['pagu'])||count($d['w'])!==3||count($d['cr'])!==3||min($d['w'])<0||abs(array_sum($d['w'])-100)>0.01||$d['pagu']<0)tolak();
$kode=[];foreach($d['roads'] as $r){if(count($r)!==6||trim($r[0])===''||strlen($r[0])>10||trim($r[1])===''||strlen($r[1])>150||strlen($r[2])>20||$r[3]<1||$r[3]>5||$r[4]<1||$r[4]>5||$r[5]<=0)tolak();$kode[]=strtoupper(trim($r[0]));}
if(count($kode)!==count(array_unique($kode)))tolak();
pagu();$db->beginTransaction();
foreach(q('SELECT id_jalan,kode_alternatif FROM ruas_jalan')->fetchAll() as $b)if(!in_array(strtoupper($b['kode_alternatif']),$kode,true))q('DELETE FROM ruas_jalan WHERE id_jalan=?',[$b['id_jalan']]);
foreach($d['roads'] as $r){
  q('INSERT INTO ruas_jalan(id_kelurahan,kode_alternatif,nama_ruas,lokasi_rw) VALUES(1,?,?,?) ON DUPLICATE KEY UPDATE nama_ruas=VALUES(nama_ruas),lokasi_rw=VALUES(lokasi_rw)',[trim($r[0]),trim($r[1]),trim($r[2])]);
  $id=q('SELECT id_jalan FROM ruas_jalan WHERE kode_alternatif=?',[trim($r[0])])->fetchColumn();
  foreach([1=>$r[3],2=>$r[4],3=>$r[5]] as $i=>$v)q('INSERT INTO penilaian(id_jalan,id_kriteria,nilai_rating) VALUES(?,?,?) ON DUPLICATE KEY UPDATE nilai_rating=VALUES(nilai_rating)',[$id,$i,$v]);}
for($i=0;$i<3;$i++)q('UPDATE kriteria SET nama_kriteria=?,bobot=? WHERE id_kriteria=?',[substr(trim($d['cr'][$i][0]),0,100),$d['w'][$i]/100,$i+1]);
q("REPLACE INTO pengaturan VALUES('pagu',?)",[$d['pagu']]);
$db->commit();simpan_hasil();echo 'ok';
