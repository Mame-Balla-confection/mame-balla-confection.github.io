<?php
// Connexion / déconnexion de l'administration.
require __DIR__.'/lib.php';
$b=body();
if(($b['action']??'')==='logout'){ $_SESSION=[]; session_destroy(); out(['ok'=>true]); }
$_SESSION['tries']=($_SESSION['tries']??0)+1; if($_SESSION['tries']>8){ sleep(3); }
$ok = hash_equals($CFG['admin_user'], strtolower(trim((string)($b['user']??'')))) && password_verify((string)($b['pass']??''), $CFG['admin_hash']);
if(!$ok){ http_response_code(401); out(['ok'=>false]); }
session_regenerate_id(true); $_SESSION['mbc_admin']=1; $_SESSION['tries']=0; out(['ok'=>true]);
