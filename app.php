<?php require __DIR__.'/lib.php';require __DIR__.'/pengaturan.php';wajib_login();
$roads=[];foreach(saw() as $a)$roads[]=[$a['kode_alternatif'],$a['nama_ruas'],(string)$a['lokasi_rw'],$a['x'][1],$a['x'][2],$a['x'][3]];
usort($roads,fn($a,$b)=>strnatcmp($a[0],$b[0]));$k=kriteria();
$data=['role'=>admin()?'Admin':'Peninjau','page'=>$halaman??0,'csrf'=>$_SESSION['csrf'],'state'=>['roads'=>$roads,'cr'=>array_map(fn($c)=>[$c['nama_kriteria'],ucfirst($c['atribut'])],$k),'w'=>array_map(fn($c)=>$c['bobot']*100,$k),'pagu'=>pagu()]];
header('Content-Type: text/html; charset=utf-8');header('Cache-Control: no-store');
echo strtr(file_get_contents(__DIR__.'/tampilan.html'),['__CSRF__'=>$_SESSION['csrf'],'__DATA__'=>json_encode($data,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_THROW_ON_ERROR)]);
