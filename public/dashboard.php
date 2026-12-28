<?php
require dirname(__DIR__).'/app/bootstrap.php';
$user=current_user();if(!$user){header('Location: '.(!empty($_COOKIE['tdc_device'])?'/app/unlock.php':'/login'));exit;}if($user['role']==='admin'){header('Location: /admin/');exit;}
$tpl=file_get_contents(dirname(__DIR__).'/app/templates/customer-dashboard.html');
$tpl=str_replace('<body>','<body data-page="dashboard" data-service="home">',$tpl);
require_once dirname(__DIR__).'/app/fx.php';
$tpl=str_replace('</head>','<script>window.TDC_FX='.json_encode(tdc_currency_list(), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES).';window.TDC_BASE_CURRENCY="EUR";window.TDC_VAPID_PUBLIC='.json_encode(defined('TDC_VAPID_PUBLIC_KEY')?constant('TDC_VAPID_PUBLIC_KEY'):'').';</script></head>',$tpl);
header('Content-Type: text/html; charset=utf-8'); header('Cache-Control: no-store, private');
echo $tpl;
