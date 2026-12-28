(function () {
  "use strict";
  var vapid = String(window.TDC_VAPID_PUBLIC || "").trim();
  if (!vapid) return;

  function toU8(base64url) {
    var b64 = base64url.replace(/-/g, "+").replace(/_/g, "/");
    var pad = "=".repeat((4 - (b64.length % 4)) % 4);
    var raw = atob(b64 + pad);
    var u = new Uint8Array(raw.length);
    for (var i = 0; i < raw.length; i++) u[i] = raw.charCodeAt(i);
    return u;
  }

  async function subscribe() {
    if (!("serviceWorker" in navigator) || !("PushManager" in window)) return;
    try {
      var reg = await navigator.serviceWorker.register("/sw.js");
      var sub = await reg.pushManager.getSubscription();
      if (!sub) sub = await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: toU8(vapid) });
      var json = sub.toJSON();
      await fetch("/api/push.php", { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ action: "subscribe", endpoint: json.endpoint, keys: json.keys }) });
    } catch (e) {}
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", subscribe);
  else subscribe();
})();
