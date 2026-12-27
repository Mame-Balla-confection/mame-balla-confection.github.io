<?php
// Envoi public : une commande, une demande de devis ou un avis.
require __DIR__.'/lib.php';
$b=body(); $map=['order'=>'mbc_orders','devis'=>'mbc_devis','avis'=>'mbc_avis'];
$k=$map[$b['kind']??'']??null; if(!$k||!is_array($b['item']??null)){ http_response_code(400); out(['error'=>'envoi invalide']); }
$it=clean($b['item']); $it['_ts']=time();
if($k==='mbc_avis') $it['statut']='En attente';
if($k==='mbc_orders') $it['statut']='Nouvelle';
lock(); $l=getk($k,[]); if(count($l)>5000) array_shift($l); $l[]=$it; setk($k,$l); unlock();
out(['ok'=>true]);
