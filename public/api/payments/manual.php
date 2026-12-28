<?php
require_once dirname(__DIR__,3).'/app/bootstrap.php';
$u=require_user();$pdo=db();
if($_SERVER['REQUEST_METHOD']==='GET'){
  $methods=$pdo->query("SELECT id,label,details FROM manual_payment_methods WHERE active=1 ORDER BY sort_order,id")->fetchAll();
  $q=$pdo->prepare("SELECT id,amount_eur,reference,note,status,admin_note,created_at,reviewed_at FROM manual_payment_submissions WHERE user_id=? ORDER BY id DESC LIMIT 50");
  $q->execute([$u['id']]);
  json_out(['methods'=>$methods,'submissions'=>$q->fetchAll(),'csrf'=>csrf_token()]);
}
require_method('POST');require_csrf();$d=json_body();$action=$d['action']??'submit';
if($action!=='submit')json_out(['error'=>'Unknown action.'],400);
$amount=round((float)($d['amount']??0),2);
if($amount<5||$amount>10000)json_out(['error'=>'Top-up amount must be between €5 and €10,000.'],422);
$reference=text_cut(trim((string)($d['reference']??'')),0,120);
$note=text_cut(trim((string)($d['note']??'')),0,1000);
$proof=trim((string)($d['proof_media_id']??''));
if(!preg_match('/^[a-f0-9]{32}$/',$proof))json_out(['error'=>'Upload a receipt or payment proof first.'],422);
$q=$pdo->prepare('SELECT id FROM customer_media WHERE id=? AND user_id=?');$q->execute([$proof,$u['id']]);
if(!$q->fetchColumn())json_out(['error'=>'That receipt could not be found in your uploads.'],422);
$pdo->prepare("INSERT INTO manual_payment_submissions(user_id,amount_eur,reference,note,proof_media_id,status,created_at,updated_at) VALUES(?,?,?,?,?,'pending',UTC_TIMESTAMP(),UTC_TIMESTAMP())")->execute([$u['id'],$amount,$reference,$note,$proof]);
$id=(int)$pdo->lastInsertId();
audit('wallet.manual_submitted',(int)$u['id'],['id'=>$id,'amount'=>$amount]);
try{
  require_once dirname(__DIR__,3).'/app/notifications.php';
  $admin=tdc_admin_email();
  if($admin!=='')queue_email($admin,'[Admin] Manual payment proof #'.$id,'A client submitted a manual payment proof for EUR '.number_format($amount,2).".\n\nReview it in the admin console: https://tdctech.org/admin/\n");
}catch(Throwable $e){error_log('manual submit email failed');}
json_out(['ok'=>true,'id'=>$id]);
