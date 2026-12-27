<?php
// Données au chargement : publiques pour tous, complètes pour l'administration connectée.
require __DIR__.'/lib.php';
$adm = getk('mbc_admin', null);
$avis = array_values(array_filter(getk('mbc_avis',[]), fn($a)=>($a['statut']??'')==='Publié'));
if(!is_admin()) out(['admin'=>false,'t'=>time(),'data'=>['mbc_admin'=>$adm,'mbc_avis_pub'=>$avis]]);
$d=[]; foreach(KEYS as $k) $d[$k]=getk($k, $k==='mbc_admin'?null:[]);
out(['admin'=>true,'t'=>time(),'data'=>$d]);
