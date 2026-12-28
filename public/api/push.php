<?php
require_once dirname(__DIR__,2).'/app/bootstrap.php';
$u=current_user();$pdo=db();
if($_SERVER['REQUEST_METHOD']==='GET'){json_out(['csrf'=>csrf_token()]);}
require_method('POST');$d=json_body();$action=$d['action']??'';
$endpoint=trim((string)($d['endpoint']??''));
if($endpoint===''||strlen($endpoint)>2048||!preg_match('#^https://#',$endpoint))json_out(['error'=>'Invalid subscription.'],422);
if($action==='subscribe'){
  $keys=$d['keys']??[];$p256dh=trim((string)($keys['p256dh']??''));$auth=trim((string)($keys['auth']??''));
  if($p256dh===''||$auth===''||strlen($p256dh)>300||strlen($auth)>300)json_out(['error'=>'Invalid subscription keys.'],422);
  $pdo->prepare('INSERT INTO push_subscriptions(user_id,endpoint,p256dh,auth) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE user_id=VALUES(user_id),p256dh=VALUES(p256dh),auth=VALUES(auth)')->execute([$u?$u['id']:null,$endpoint,$p256dh,$auth]);
  json_out(['ok'=>true]);
}
if($action==='unsubscribe'){$pdo->prepare('DELETE FROM push_subscriptions WHERE endpoint=?')->execute([$endpoint]);json_out(['ok'=>true]);}
json_out(['error'=>'Unknown action.'],400);
