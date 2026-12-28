(function () {
  "use strict";
  var KEY = "tdc-theme";
  function resolve(t) { if (t === "system") return (window.matchMedia && window.matchMedia("(prefers-color-scheme: light)").matches) ? "light" : "dark"; return t === "light" ? "light" : "dark"; }
  function get() { try { return localStorage.getItem(KEY) || "dark"; } catch (e) { return "dark"; } }
  function set(t) { try { localStorage.setItem(KEY, t); } catch (e) {} }
  function cycle() { var cur = get(); set(cur === "dark" ? "light" : (cur === "light" ? "system" : "dark")); apply(); }
  function updateIcon() { var el = document.getElementById("theme-toggle"); if (!el) return; var cur = get(); el.textContent = cur === "dark" ? "\u2600" : (cur === "light" ? "\u263E" : "\u25A4"); el.title = "Theme: " + cur + " (click to change)"; }
  function apply() { document.body.dataset.theme = resolve(get()); updateIcon(); }
  function buildButton() {
    var b = document.createElement("button");
    b.type = "button"; b.id = "theme-toggle"; b.className = "icon-btn";
    b.setAttribute("aria-label", "Change theme");
    b.style.cssText = "background:transparent;border:1px solid var(--border,#2a2a3a);color:inherit;border-radius:8px;padding:6px 10px;font-size:.9rem;cursor:pointer";
    b.onclick = cycle;
    return b;
  }
  function mount() {
    var host = document.querySelector(".hdr-right");
    if (host && !document.getElementById("theme-toggle")) host.prepend(buildButton());
    apply();
  }
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", mount);
  else mount();
})();
