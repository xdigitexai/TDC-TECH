<?php
require dirname(__DIR__,2).'/app/bootstrap.php';
$u=current_user();if(!$u){header('Location: '.(!empty($_COOKIE['tdc_device'])?'/app/unlock.php':'/login'));exit;}if($u['role']==='admin'){header('Location: /admin/');exit;}
$slug=basename($_SERVER['SCRIPT_NAME'],'.php');
$allowed=['social-ads','music','verification','web-dev','account-mgmt','press','smm','numbers','bots','proxies'];
if(!in_array($slug,$allowed,true)){http_response_code(404);exit('Service page not found.');}$q=db()->prepare('SELECT active FROM service_pages WHERE slug=?');$q->execute([$slug]);if(!$q->fetchColumn()){http_response_code(404);exit('This service is currently unavailable.');}
$tpl=file_get_contents(dirname(__DIR__,2).'/app/templates/customer-dashboard.html');
$tpl=str_replace('<body>','<body data-page="service" data-service="'.htmlspecialchars($slug,ENT_QUOTES).'">',$tpl);
require_once dirname(__DIR__,2).'/app/fx.php';
$tpl=str_replace('</head>','<script>window.TDC_FX='.json_encode(tdc_currency_list(), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES).';window.TDC_BASE_CURRENCY="EUR";window.TDC_VAPID_PUBLIC='.json_encode(defined('TDC_VAPID_PUBLIC_KEY')?constant('TDC_VAPID_PUBLIC_KEY'):'').';</script></head>',$tpl);
header('Content-Type: text/html; charset=utf-8'); header('Cache-Control: no-store, private');
echo $tpl;
