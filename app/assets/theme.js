(function () {
  var d = document.documentElement;
  var THEMES = ['standard', 'papier', 'ozean', 'terminal', 'kontrast'];
  var FONTS = ['auto', 'system', 'serif', 'mono', 'rounded', 'humanist'];
  var SIZES = ['s', 'm', 'l', 'xl'];
  function get(key, def, list) {
    var v = null;
    try { v = window.localStorage.getItem(key); } catch (e) {}
    return list.indexOf(v) > -1 ? v : def;
  }
  function apply() {
    var mode = get('hotlinkstuff_mode', 'light', ['light', 'dark']);
    d.setAttribute('data-mode', mode);
    d.setAttribute('data-theme', get('hotlinkstuff_skin', 'standard', THEMES));
    d.setAttribute('data-font', get('hotlinkstuff_font', 'auto', FONTS));
    d.setAttribute('data-size', get('hotlinkstuff_size', 'm', SIZES));
    if (document.body) document.body.setAttribute('data-mode', mode);
    var meta = document.querySelector('meta[name=theme-color]');
    if (meta) {
      var bg = getComputedStyle(d).getPropertyValue('--bg').trim();
      if (bg) meta.setAttribute('content', bg);
    }
  }
  apply();
  document.addEventListener('DOMContentLoaded', apply);
  window.addEventListener('storage', apply);
  window.addEventListener('message', function (e) {
    if (e.data && e.data.type === 'shell-preferences') apply();
  });
  window.hotlinkApplyPrefs = apply;
})();
