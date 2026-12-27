<?php
// Enregistrement par l'administration. Les listes gardent les envois arrivés pendant la session.
require __DIR__.'/lib.php'; need_admin();
$b=body(); $k=$b['key']??''; if(!in_array($k,KEYS,true)){ http_response_code(400); out(['error'=>'clé inconnue']); }
$v=$b['value']??null; $since=(int)($b['since']??0);
lock();
if(in_array($k,LISTS,true) && is_array($v)){
  $refs=[]; foreach($v as $x){ $refs[($x['ref']??'').'|'.($x['_ts']??'')]=1; }
  foreach(getk($k,[]) as $x){ if(($x['_ts']??0)>$since && empty($refs[($x['ref']??'').'|'.($x['_ts']??'')])) $v[]=$x; }
}
setk($k,$v); unlock(); out(['ok'=>true,'t'=>time()]);
