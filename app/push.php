<?php
declare(strict_types=1);
require_once __DIR__.'/bootstrap.php';

function push_configured(): bool {
  return defined('TDC_ONESIGNAL_APP_ID') && defined('TDC_ONESIGNAL_API_KEY')
    && trim((string)constant('TDC_ONESIGNAL_APP_ID'))!==''
    && trim((string)constant('TDC_ONESIGNAL_API_KEY'))!=='';
}

function push_send_all(string $title, string $body, string $url=''): void {
  if(!push_configured())return;
  $payload=[
    'app_id'=>constant('TDC_ONESIGNAL_APP_ID'),
    'included_segments'=>['Subscribed Users'],
    'headings'=>['en'=>$title],
    'contents'=>['en'=>$body],
  ];
  if($url!=='')$payload['url']=$url;
  $ch=curl_init('https://onesignal.com/api/v1/notifications');
  curl_setopt_array($ch,[
    CURLOPT_RETURNTRANSFER=>true,
    CURLOPT_POST=>true,
    CURLOPT_POSTFIELDS=>json_encode($payload, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE),
    CURLOPT_HTTPHEADER=>['Content-Type: application/json','Authorization: Basic '.constant('TDC_ONESIGNAL_API_KEY')],
    CURLOPT_CONNECTTIMEOUT=>8,
    CURLOPT_TIMEOUT=>20,
  ]);
  $raw=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);curl_close($ch);
  if($raw===false||$status<200||$status>=300)error_log('OneSignal push failed: HTTP '.$status.' '.$raw);
}
