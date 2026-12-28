<?php
require dirname(__DIR__).'/app/bootstrap.php';
if(PHP_SAPI!=='cli')exit;
$pdo=db();
$q=$pdo->query("SELECT * FROM push_queue WHERE status='pending' ORDER BY id LIMIT 1")->fetch();
if(!$q)exit;
$subs=$pdo->query('SELECT endpoint,p256dh,auth FROM push_subscriptions')->fetchAll();
if(!$subs){$pdo->prepare("UPDATE push_queue SET status='failed' WHERE id=?")->execute([$q['id']]);exit;}
$pub=defined('TDC_VAPID_PUBLIC_KEY')?constant('TDC_VAPID_PUBLIC_KEY'):'';
$priv=defined('TDC_VAPID_PRIVATE_KEY')?constant('TDC_VAPID_PRIVATE_KEY'):'';
$subject=defined('TDC_VAPID_SUBJECT')?constant('TDC_VAPID_SUBJECT'):'mailto:contact@tdctech.org';
if($pub===''||$priv===''){error_log('VAPID not configured');exit;}
$payload=['notification'=>['title'=>$q['title'],'body'=>$q['body'],'url'=>$q['url']?$q['url']:'https://tdctech.org/news'],'subscriptions'=>$subs];
$json=json_encode($payload, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
$env='VAPID_PUBLIC='.escapeshellarg($pub).' VAPID_PRIVATE='.escapeshellarg($priv).' VAPID_SUBJECT='.escapeshellarg($subject);
$cmd=$env.' node '.escapeshellarg(dirname(__DIR__).'/bin/send-push.js').' '.escapeshellarg($json).' 2>>'.escapeshellarg(dirname(__DIR__).'/storage/push-worker.log');
$out=[];$code=0;exec($cmd,$out,$code);
$pdo->prepare("UPDATE push_queue SET status=?,sent_at=UTC_TIMESTAMP() WHERE id=?")->execute([$code===0?'sent':'failed',$q['id']]);
echo "push queue #{$q['id']} -> ".($code===0?'sent':'failed')."\n";
