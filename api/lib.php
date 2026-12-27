<?php
// Fonctions communes de l'API MBC.
declare(strict_types=1);
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$CFG = require __DIR__.'/config.php';
const LISTS = ['mbc_orders','mbc_devis','mbc_avis'];
const KEYS  = ['mbc_orders','mbc_devis','mbc_avis','mbc_stock','mbc_admin'];
function db(): PDO { static $p; global $CFG;
  if(!$p){
    if(($CFG['db_driver']??'mysql')==='sqlite'){ $p=new PDO('sqlite:'.$CFG['db_file'],null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]); $p->exec('CREATE TABLE IF NOT EXISTS kv(k TEXT PRIMARY KEY, v TEXT NOT NULL, updated_at TEXT)'); }
    else $p=new PDO("mysql:host={$CFG['db_host']};dbname={$CFG['db_name']};charset=utf8mb4",$CFG['db_user'],$CFG['db_pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]); }
  return $p; }
function getk(string $k, $def){ $s=db()->prepare('SELECT v FROM kv WHERE k=?');$s->execute([$k]);$v=$s->fetchColumn();return $v===false?$def:json_decode($v,true); }
function setk(string $k,$v): void { global $CFG; $sql=(($CFG['db_driver']??'mysql')==='sqlite')?'INSERT OR REPLACE INTO kv(k,v) VALUES(?,?)':'INSERT INTO kv(k,v) VALUES(?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)'; $s=db()->prepare($sql);$s->execute([$k,json_encode($v,JSON_UNESCAPED_UNICODE)]); }
function lock(): void { global $CFG; if(($CFG['db_driver']??'mysql')==='sqlite') db()->exec('BEGIN IMMEDIATE'); else db()->query("SELECT GET_LOCK('mbc_kv',10)"); }
function unlock(): void { global $CFG; if(($CFG['db_driver']??'mysql')==='sqlite') db()->exec('COMMIT'); else db()->query("SELECT RELEASE_LOCK('mbc_kv')"); }
function is_admin(): bool { return !empty($_SESSION['mbc_admin']); }
function need_admin(): void { if(!is_admin()){ http_response_code(401); echo '{"error":"non connecté"}'; exit; } }
function body(): array { $b=json_decode(file_get_contents('php://input')?:'null',true); return is_array($b)?$b:[]; }
function out($x): void { echo json_encode($x,JSON_UNESCAPED_UNICODE); exit; }
function clean($v,int $depth=0){ // limite la taille des envois publics
  if($depth>4) return null;
  if(is_string($v)) return mb_substr($v,0,2000);
  if(is_array($v)){ $r=[];$i=0; foreach($v as $k=>$x){ if(++$i>60)break; $r[is_int($k)?$k:mb_substr((string)$k,0,40)]=clean($x,$depth+1);} return $r; }
  return is_scalar($v)||$v===null?$v:null; }
