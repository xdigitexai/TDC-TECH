<?php
require_once dirname(__DIR__,2).'/app/bootstrap.php';
$u=require_admin();$pdo=db();
if($_SERVER['REQUEST_METHOD']==='GET'){
  $methods=$pdo->query("SELECT * FROM manual_payment_methods ORDER BY sort_order,id")->fetchAll();
  $subs=$pdo->query("SELECT s.*,u.name customer,u.email FROM manual_payment_submissions s LEFT JOIN users u ON u.id=s.user_id ORDER BY (s.status='pending') DESC, s.id DESC LIMIT 200")->fetchAll();
  json_out(['methods'=>$methods,'submissions'=>$subs,'csrf'=>csrf_token()]);
}
require_method('POST');require_csrf();$d=json_body();$action=$d['action']??'';
if($action==='method_save'){
  $id=(int)($d['id']??0);$label=text_cut(trim((string)($d['label']??'')),0,120);$details=text_cut(trim((string)($d['details']??'')),0,2000);$active=!empty($d['active'])?1:0;$sort=(int)($d['sort_order']??0);
  if($label===''||$details==='')json_out(['error'=>'Enter a label and the payment details to show clients.'],422);
  if($id)$pdo->prepare('UPDATE manual_payment_methods SET label=?,details=?,active=?,sort_order=? WHERE id=?')->execute([$label,$details,$active,$sort,$id]);
  else $pdo->prepare('INSERT INTO manual_payment_methods(label,details,active,sort_order) VALUES(?,?,?,?)')->execute([$label,$details,$active,$sort]);
  audit('manual.method_saved',(int)$u['id'],['id'=>$id]);json_out(['ok'=>true]);
}
if($action==='method_delete'){
  $id=(int)($d['id']??0);$pdo->prepare('DELETE FROM manual_payment_methods WHERE id=?')->execute([$id]);
  audit('manual.method_deleted',(int)$u['id'],['id'=>$id]);json_out(['ok'=>true]);
}
if($action==='review'){
  $id=(int)($d['id']??0);$status=(string)($d['status']??'');$note=text_cut(trim((string)($d['admin_note']??'')),0,500);
  if(!in_array($status,['approved','rejected'],true))json_out(['error'=>'Choose approve or reject.'],422);
  $pdo->beginTransaction();
  try{
    $q=$pdo->prepare('SELECT * FROM manual_payment_submissions WHERE id=? FOR UPDATE');$q->execute([$id]);$s=$q->fetch();
    if(!$s){$pdo->rollBack();json_out(['error'=>'Submission not found.'],404);}
    if($s['status']!=='pending'){$pdo->rollBack();json_out(['error'=>'This submission has already been reviewed.'],409);}
    $ledger=null;
    if($status==='approved'){
      $pdo->prepare("INSERT INTO wallet_ledger(user_id,amount,kind,status,reference,note,created_at) VALUES(?,?,'credit','posted',?,?,UTC_TIMESTAMP())")->execute([$s['user_id'],$s['amount_eur'],'manual:'.$id,'Manual payment approved #'.$id]);
      $ledger=(int)$pdo->lastInsertId();
    }
    $pdo->prepare('UPDATE manual_payment_submissions SET status=?,admin_note=?,ledger_id=?,reviewed_by=?,reviewed_at=UTC_TIMESTAMP() WHERE id=?')->execute([$status,$note,$ledger,(int)$u['id'],$id]);
    $pdo->commit();
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
  audit('manual.reviewed',(int)$u['id'],['id'=>$id,'status'=>$status]);
  try{
    require_once dirname(__DIR__,2).'/app/notifications.php';
    $q=$pdo->prepare('SELECT u.email,u.name,s.amount_eur FROM manual_payment_submissions s JOIN users u ON u.id=s.user_id WHERE s.id=?');
    $q->execute([$id]);$r=$q->fetch();
    if($r){
      $msg=$status==='approved'
        ?'Your manual payment of EUR '.number_format((float)$r['amount_eur'],2).' was approved and credited to your TDC Tech wallet.'
        :'Your manual payment of EUR '.number_format((float)$r['amount_eur'],2).' was not approved.'.($note!==''?' Reason: '.$note:'');
      queue_email($r['email'],'Manual payment '.$status.' · TDC Tech',$msg,(int)$s['user_id']);
    }
  }catch(Throwable $e){error_log('manual review email failed');}
  json_out(['ok'=>true]);
}
json_out(['error'=>'Unknown action.'],400);
