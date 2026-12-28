<?php
require_once dirname(__DIR__,2).'/app/bootstrap.php';$pdo=db();
function news_distance(float $lat1,float $lng1,float $lat2,float $lng2):float{$R=6371;$dLat=deg2rad($lat2-$lat1);$dLng=deg2rad($lng2-$lng1);$a=sin($dLat/2)**2+cos(deg2rad($lat1))*cos(deg2rad($lat2))*sin($dLng/2)**2;return $R*2*atan2(sqrt($a),sqrt(1-$a));}
if($_SERVER['REQUEST_METHOD']==='GET'){
  $admin=isset($_GET['admin']);if($admin)require_admin();
  $lat=isset($_GET['lat'])?(float)$_GET['lat']:null;$lng=isset($_GET['lng'])?(float)$_GET['lng']:null;
  $q=$pdo->query('SELECT * FROM news_posts'.($admin?'':" WHERE status='published'").' ORDER BY id DESC LIMIT 200');
  $posts=$q->fetchAll();
  if(!$admin&&$lat!==null&&$lng!==null&&$lat>=-90&&$lat<=90&&$lng>=-180&&$lng<=180){
    foreach($posts as &$p){if($p['latitude']!==null&&$p['longitude']!==null){$p['distance_km']=round(news_distance($lat,$lng,(float)$p['latitude'],(float)$p['longitude']),1);}else{$p['distance_km']=null;}}unset($p);
    usort($posts,function($a,$b){if($a['distance_km']===null&&$b['distance_km']===null)return $b['id']<=>$a['id'];if($a['distance_km']===null)return 1;if($b['distance_km']===null)return -1;return $a['distance_km']<=>$b['distance_km'];});
  }
  json_out(['posts'=>$posts,'csrf'=>$admin?csrf_token():null]);
}
$u=require_admin();require_method('POST');require_csrf();$d=json_body();$id=(int)($d['id']??0);$title=trim((string)($d['title']??''));$rawBody=trim((string)($d['body']??''));require_once dirname(__DIR__,2).'/app/rich_text.php';$html=tdc_rich_text($rawBody);$body=trim(strip_tags($html));$category=text_cut(trim((string)($d['category']??'')),0,80);$cover=trim((string)($d['cover_url']??''));$status=(string)($d['status']??'draft');
$location_name=text_cut(trim((string)($d['location_name']??'')),0,120);
$latitude=($d['latitude']??'')===''?null:(float)$d['latitude'];$longitude=($d['longitude']??'')===''?null:(float)$d['longitude'];
if($latitude!==null&&($latitude<-90||$latitude>90))json_out(['error'=>'Latitude is out of range.'],422);
if($longitude!==null&&($longitude<-180||$longitude>180))json_out(['error'=>'Longitude is out of range.'],422);
if(!$title||text_len($title)>200||!$body||text_len($body)>40000||!in_array($status,['draft','published'],true)||($cover&&!preg_match('#^(https://|/)[^\s<>"\']+$#',$cover)))json_out(['error'=>'Check title, body, cover image and status.'],422);
if($id)$pdo->prepare('UPDATE news_posts SET title=?,category=?,body=?,cover_url=?,status=?,body_html=?,location_name=?,latitude=?,longitude=? WHERE id=?')->execute([$title,$category,$body,$cover,$status,$html,$location_name,$latitude,$longitude,$id]);else{$pdo->prepare('INSERT INTO news_posts(title,category,body,cover_url,status,body_html,location_name,latitude,longitude) VALUES(?,?,?,?,?,?,?,?,?)')->execute([$title,$category,$body,$cover,$status,$html,$location_name,$latitude,$longitude]);$id=(int)$pdo->lastInsertId();}
audit('news.saved',(int)$u['id'],['id'=>$id,'status'=>$status]);
if($status==='published'){$pdo->prepare("INSERT INTO push_queue(title,body,url,status,created_at) VALUES(?,?,?,?,UTC_TIMESTAMP())")->execute([$title,$body,'https://tdctech.org/news']);}
json_out(['ok'=>true,'id'=>$id]);
