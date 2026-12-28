const webpush = require('/var/www/news.xdigitex.com/node_modules/web-push');
const data = JSON.parse(process.argv[2] || '{}');
webpush.setVapidDetails(process.env.VAPID_SUBJECT, process.env.VAPID_PUBLIC, process.env.VAPID_PRIVATE);
const subs = data.subscriptions || [];
const payload = JSON.stringify(data.notification || {});
if (!subs.length) process.exit(0);
Promise.allSettled(subs.map(s => webpush.sendNotification({ endpoint: s.endpoint, keys: { p256dh: s.p256dh, auth: s.auth } }, payload)))
  .then(r => {
    const ok = r.filter(x => x.status === 'fulfilled').length;
    const fail = r.length - ok;
    console.log(JSON.stringify({ ok, fail }));
    process.exit(fail === r.length ? 1 : 0);
  })
  .catch(() => process.exit(1));
