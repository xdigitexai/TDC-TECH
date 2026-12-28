self.addEventListener('push', function (e) {
  var data = {};
  try { data = e.data.json(); } catch (err) {}
  e.waitUntil(self.registration.showNotification(data.title || 'TDC Tech', {
    body: data.body || '',
    icon: '/app/icon.png',
    badge: '/app/icon.png',
    data: { url: data.url || '/' }
  }));
});

self.addEventListener('notificationclick', function (e) {
  e.notification.close();
  var url = (e.notification.data && e.notification.data.url) || '/';
  e.waitUntil((async function () {
    var cs = await clients.matchAll({ type: 'window', includeUncontrolled: true });
    for (var i = 0; i < cs.length; i++) {
      var c = cs[i];
      if ('focus' in c) {
        await c.focus();
        if ('navigate' in c) { try { await c.navigate(url); } catch (err) {} }
        return;
      }
    }
    await clients.openWindow(url);
  })());
});
