(function () {
  "use strict";
  var KEY = "tdc-lang";
  var DICTS = {
    en: {
      home: "Home", music: "Music", topup: "Top Up", cart: "Cart", chat: "Chat", profile: "Profile",
      services: "Services", dashboard: "Dashboard", wallet: "Wallet", news: "News & Updates", support: "Support", logout: "Log out",
      account_mgmt: "Account Management", admin: "Admin", article_details: "Article details", campaign_brief: "Campaign brief",
      change_email: "Change email", change_password: "Change password", choose_account: "Choose an account",
      claim_artist: "Claim and verify your artist profiles", claim_other: "Claim profile on other platforms",
      configuration: "Configuration", create_account: "Create your account", custom_bots: "Custom Bots",
      distribute_release: "Distribute a new release", edit_profile: "Edit profile",
      likes_views: "Likes, Views & Followers", live_sms: "Live SMS Inbox", music_video: "Music & Video Distribution",
      news_press: "News & Press Releases", number_config: "Number configuration", one_wallet: "One wallet, every service",
      passkeys: "Passkeys & Face ID", profile_details: "Profile details", project_brief: "Project brief",
      proxies: "Proxies", proxy_config: "Proxy configuration", proxy_creds: "Proxy credentials", quantity: "Quantity",
      select_bot: "Select bot type", select_platform: "Select platform", select_platform_service: "Select platform & service",
      select_platforms: "Select platform(s)", select_tier: "Select tier", services_rates: "Services & rates",
      simple_rates: "Simple, transparent rates", social_ads: "Social Media Ads", subject_details: "Subject details",
      template_market: "Template Market", team_tdc: "The team behind TDC Tech", topup_go: "Top up & go",
      topup_wallet: "Top up wallet", upload_ads: "Upload ad assets", verification: "Verification & Blue Ticks",
      virtual_numbers: "Virtual Numbers", web_dev: "Web & App Development", clients_say: "What our clients say",
      your_tdc_app: "Your TDC app", your_music: "Your music catalog",
      completed: "Completed", spent: "Spent", orders: "Orders", bonus: "Bonus", active: "Active",
      search_services: "Search services…", get_started: "Get started", add_funds: "Add funds",
      email: "Email", password: "Password", privacy: "Privacy", terms: "Terms", about: "About", rates: "Rates"
    },
    fr: {
      home: "Accueil", music: "Musique", topup: "Recharger", cart: "Panier", chat: "Chat", profile: "Profil",
      services: "Services", dashboard: "Tableau de bord", wallet: "Portefeuille", news: "Actualités", support: "Assistance", logout: "Se déconnecter",
      account_mgmt: "Gestion de compte", admin: "Administration", article_details: "Détails de l'article", campaign_brief: "Brief de campagne",
      change_email: "Changer l'email", change_password: "Changer le mot de passe", choose_account: "Choisir un compte",
      claim_artist: "Réclamez et vérifiez vos profils d'artiste", claim_other: "Réclamer le profil sur d'autres plateformes",
      configuration: "Configuration", create_account: "Créer votre compte", custom_bots: "Robots personnalisés",
      distribute_release: "Distribuer une nouvelle sortie", edit_profile: "Modifier le profil",
      likes_views: "J'aime, vues et abonnés", live_sms: "SMS en direct", music_video: "Distribution musique et vidéo",
      news_press: "Actualités et communiqués", number_config: "Configuration du numéro", one_wallet: "Un portefeuille, tous les services",
      passkeys: "Clés d'accès et Face ID", profile_details: "Détails du profil", project_brief: "Brief de projet",
      proxies: "Proxies", proxy_config: "Configuration du proxy", proxy_creds: "Identifiants du proxy", quantity: "Quantité",
      select_bot: "Sélectionnez le type de robot", select_platform: "Sélectionnez la plateforme", select_platform_service: "Sélectionnez plateforme et service",
      select_platforms: "Sélectionnez les plateformes", select_tier: "Sélectionnez le niveau", services_rates: "Services et tarifs",
      simple_rates: "Tarifs simples et transparents", social_ads: "Publicités sur les réseaux sociaux", subject_details: "Détails du sujet",
      template_market: "Marché de modèles", team_tdc: "L'équipe derrière TDC Tech", topup_go: "Rechargez et c'est parti",
      topup_wallet: "Recharger le portefeuille", upload_ads: "Téléchargez les éléments de la pub", verification: "Vérification et coches bleues",
      virtual_numbers: "Numéros virtuels", web_dev: "Développement web et applications", clients_say: "Ce que disent nos clients",
      your_tdc_app: "Votre application TDC", your_music: "Votre catalogue musical",
      completed: "Terminé", spent: "Dépensé", orders: "Commandes", bonus: "Bonus", active: "Actif",
      search_services: "Rechercher des services…", get_started: "Commencer", add_funds: "Ajouter des fonds",
      email: "Email", password: "Mot de passe", privacy: "Confidentialité", terms: "Conditions", about: "À propos", rates: "Tarifs"
    },
    sw: {
      home: "Nyumbani", music: "Muziki", topup: "Ongeza", cart: "Kikapu", chat: "Mazungumzo", profile: "Wasifu",
      services: "Huduma", dashboard: "Dashibodi", wallet: "Pochi", news: "Habari", support: "Msaada", logout: "Toka",
      account_mgmt: "Usimamizi wa Akaunti", admin: "Msimamizi", article_details: "Maelezo ya makala", campaign_brief: "Muhtasari wa kampeni",
      change_email: "Badilisha barua pepe", change_password: "Badilisha nenosiri", choose_account: "Chagua akaunti",
      claim_artist: "Dai na uthibitishe wasifu wako wa msanii", claim_other: "Dai wasifu kwenye majukwaa mengine",
      configuration: "Mpangilio", create_account: "Unda akaunti yako", custom_bots: "Boti Maalum",
      distribute_release: "Sambaza toleo jipya", edit_profile: "Hariri wasifu",
      likes_views: "Mapenzi, Mionekano na Wafuasi", live_sms: "SMS Moja kwa Moja", music_video: "Usambazaji wa Muziki na Video",
      news_press: "Habari na Taarifa kwa Vyombo vya Habari", number_config: "Mpangilio wa nambari", one_wallet: "Pochi moja, huduma zote",
      passkeys: "Vifunguo vya ufikiaji na Face ID", profile_details: "Maelezo ya wasifu", project_brief: "Muhtasari wa mradi",
      proxies: "Proksi", proxy_config: "Mpangilio wa proksi", proxy_creds: "Vitambulisho vya proksi", quantity: "Kiasi",
      select_bot: "Chagua aina ya boti", select_platform: "Chagua jukwaa", select_platform_service: "Chagua jukwaa na huduma",
      select_platforms: "Chagua majukwaa", select_tier: "Chagua kiwango", services_rates: "Huduma na bei",
      simple_rates: "Bei rahisi na za uwazi", social_ads: "Matangazo ya Mitandao ya Kijamii", subject_details: "Maelezo ya mada",
      template_market: "Soko la Violezo", team_tdc: "Timu nyuma ya TDC Tech", topup_go: "Ongeza na uende",
      topup_wallet: "Ongeza pochi", upload_ads: "Pakia nyenzo za tangazo", verification: "Uthibitisho na Alama za Bluu",
      virtual_numbers: "Nambari za Mtandaoni", web_dev: "Utengenezaji wa Tovuti na Programu", clients_say: "Wateja wetu wanasema nini",
      your_tdc_app: "Programu yako ya TDC", your_music: "Katalogi yako ya muziki",
      completed: "Imekamilika", spent: "Iliyotumika", orders: "Maagizo", bonus: "Bonasi", active: "Inatumika",
      search_services: "Tafuta huduma…", get_started: "Anza", add_funds: "Ongeza fedha",
      email: "Barua pepe", password: "Nenosiri", privacy: "Faragha", terms: "Masharti", about: "Kuhusu", rates: "Bei"
    }
  };

  var IDMAP = { "fn-home": "home", "fn-music": "music", "fn-topup": "topup", "fn-cart": "cart", "fn-chat": "chat", "fn-profile": "profile" };
  var TEXT2KEY = {};
  Object.keys(DICTS.en).forEach(function (k) { TEXT2KEY[DICTS.en[k]] = k; });

  function current() { try { return localStorage.getItem(KEY) || "en"; } catch (e) { return "en"; } }
  window.tdcLang = current;
  window.tdcSetLang = function (l) { try { localStorage.setItem(KEY, l); } catch (e) {} };
  window.tdcT = function (key) { var c = current(); return (DICTS[c] && DICTS[c][key]) || DICTS.en[key] || key; };

  function setTailText(el, text) {
    Array.prototype.slice.call(el.childNodes).forEach(function (n) { if (n.nodeType === Node.TEXT_NODE) n.remove(); });
    el.append(document.createTextNode(text));
  }

  function tagStatic() {
    var all = document.querySelectorAll("body, body *");
    for (var i = 0; i < all.length; i++) {
      var el = all[i];
      if (el.getAttribute("data-i18n")) continue;
      var text = "", hasElem = false;
      for (var j = 0; j < el.childNodes.length; j++) {
        var n = el.childNodes[j];
        if (n.nodeType === Node.TEXT_NODE) text += n.nodeValue;
        else if (n.nodeType === Node.ELEMENT_NODE) hasElem = true;
      }
      text = text.trim();
      if (!text || hasElem || !TEXT2KEY[text]) continue;
      el.setAttribute("data-i18n", TEXT2KEY[text]);
    }
    document.querySelectorAll("input[placeholder],textarea[placeholder]").forEach(function (el) {
      var p = el.getAttribute("placeholder");
      if (p && TEXT2KEY[p]) el.setAttribute("data-i18n-placeholder", TEXT2KEY[p]);
    });
  }

  function applyLang() {
    var c = current();
    document.documentElement.lang = c;
    document.querySelectorAll("[data-i18n]").forEach(function (el) {
      var t = tdcT(el.getAttribute("data-i18n"));
      if (el.textContent !== t) el.textContent = t;
    });
    document.querySelectorAll("[data-i18n-placeholder]").forEach(function (el) {
      var t = tdcT(el.getAttribute("data-i18n-placeholder"));
      if (el.getAttribute("placeholder") !== t) el.setAttribute("placeholder", t);
    });
    Object.keys(IDMAP).forEach(function (id) { var el = document.getElementById(id); if (el) setTailText(el, tdcT(IDMAP[id])); });
  }

  function buildSelector() {
    var sel = document.createElement("select");
    sel.id = "lang-switcher";
    sel.title = "Language";
    sel.setAttribute("aria-label", "Language");
    sel.style.cssText = "background:transparent;border:1px solid var(--border,#2a2a3a);color:inherit;border-radius:8px;padding:6px 8px;font-size:.78rem;font-weight:600;cursor:pointer;max-width:82px";
    [["en", "EN"], ["fr", "FR"], ["sw", "SW"]].forEach(function (p) {
      var o = document.createElement("option"); o.value = p[0]; o.textContent = p[1]; if (p[0] === current()) o.selected = true; sel.append(o);
    });
    sel.addEventListener("change", function () { tdcSetLang(sel.value); applyLang(); });
    return sel;
  }

  function mount() {
    var host = document.querySelector(".hdr-right");
    if (host && !document.getElementById("lang-switcher")) host.prepend(buildSelector());
    tagStatic();
    applyLang();
  }
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", mount);
  else mount();
})();
