/* TDC Tech — display currency layer (base EUR). */
(function () {
  "use strict";

  var KEY = "tdc-currency";
  var BASE = "EUR";
  var FALLBACK = [
    { code: "EUR", units_per_eur: 1, symbol: "€", name: "Euro" },
    { code: "USD", units_per_eur: 1.118669, symbol: "$", name: "US Dollar" },
    { code: "KES", units_per_eur: 145.682998, symbol: "KSh", name: "Kenyan Shilling" },
    { code: "UGX", units_per_eur: 4494.858488, symbol: "USh", name: "Ugandan Shilling" },
    { code: "CDF", units_per_eur: 2598.894737, symbol: "FC", name: "Congolese Franc" },
    { code: "XOF", units_per_eur: 655.957, symbol: "FCFA", name: "West African CFA Franc" },
    { code: "XAF", units_per_eur: 655.957, symbol: "FCFA", name: "Central African CFA Franc" },
    { code: "RWF", units_per_eur: 1660.289584, symbol: "RWF", name: "Rwandan Franc" },
    { code: "ZMW", units_per_eur: 22.917146, symbol: "ZMW", name: "Zambian Kwacha" },
    { code: "SLE", units_per_eur: 25.802562, symbol: "SLE", name: "Sierra Leonean Leone" }
  ];

  var currencies = (window.TDC_FX && window.TDC_FX.length) ? window.TDC_FX : FALLBACK;

  function norm(code) { return String(code || BASE).toUpperCase(); }
  function current() { try { return norm(localStorage.getItem(KEY) || BASE); } catch (e) { return BASE; } }
  function meta(code) {
    var c = norm(code);
    for (var i = 0; i < currencies.length; i++) if (currencies[i].code === c) return currencies[i];
    return currencies[0] || FALLBACK[0];
  }
  function symbolOf(code) { var m = meta(code); return (m && m.symbol) ? m.symbol : code; }
  function fmtNumber(amount, min, max) {
    try { return new Intl.NumberFormat("en-GB", { minimumFractionDigits: min, maximumFractionDigits: max }).format(amount); }
    catch (e) { return amount.toFixed(min); }
  }

  window.tdcCurrencies = currencies;
  window.tdcBaseCurrency = BASE;
  window.tdcCurrency = current;
  window.tdcSetCurrency = function (code) { try { localStorage.setItem(KEY, norm(code)); } catch (e) {} };
  window.tdcConvert = function (eur, code) { var m = meta(code || current()); return Number(eur || 0) * (Number(m.units_per_eur) || 1); };
  window.tdcMoney = function (eur, opts) {
    var m = meta(current());
    var amount = Number(eur || 0) * (Number(m.units_per_eur) || 1);
    var min = 2, max = 2;
    if (opts && opts.trimZeros) { min = 0; max = 2; }
    var sym = symbolOf(m.code);
    var body = fmtNumber(amount, min, max);
    if (/^[A-Za-z]/.test(sym)) return sym + " " + body;
    return sym + body;
  };

  function buildSelector() {
    var sel = document.createElement("select");
    sel.id = "currency-switcher";
    sel.title = "Display currency";
    sel.setAttribute("aria-label", "Display currency");
    sel.style.cssText = "background:transparent;border:1px solid var(--border,#2a2a3a);color:inherit;border-radius:8px;padding:6px 8px;font-size:.78rem;font-weight:600;cursor:pointer;max-width:132px";
    for (var i = 0; i < currencies.length; i++) {
      var c = currencies[i], o = document.createElement("option");
      o.value = c.code;
      o.textContent = c.symbol + " " + c.code;
      if (c.code === current()) o.selected = true;
      sel.append(o);
    }
    sel.addEventListener("change", function () { window.tdcSetCurrency(sel.value); location.reload(); });
    return sel;
  }

  function mount() {
    var host = document.querySelector(".hdr-right");
    if (host && !document.getElementById("currency-switcher")) host.prepend(buildSelector());
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", mount);
  else mount();
})();
