(function () {
  'use strict';

  var d = document;
  function $(sel, ctx) { return (ctx || d).querySelector(sel); }
  function $all(sel, ctx) { return Array.prototype.slice.call((ctx || d).querySelectorAll(sel)); }

  /* ---- Search panel ---- */
  var searchBtn = $('[data-search-toggle]');
  var searchPanel = $('#quiet-search-panel');

  function closeSearch() {
    if (searchPanel && !searchPanel.hidden) {
      searchPanel.hidden = true;
      if (searchBtn) { searchBtn.setAttribute('aria-expanded', 'false'); }
    }
  }

  if (searchBtn && searchPanel) {
    searchBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      var willOpen = searchPanel.hidden;
      searchPanel.hidden = !willOpen;
      searchBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
      if (willOpen) {
        var input = $('.search-input', searchPanel);
        if (input) { input.focus(); }
      }
    });
    d.addEventListener('click', function (e) {
      if (!searchPanel.hidden && !searchPanel.contains(e.target) && !searchBtn.contains(e.target)) {
        closeSearch();
      }
    });
  }

  /* ---- Mobile menu ---- */
  var menuBtn = $('[data-menu-toggle]');
  var nav = $('#quiet-site-nav');

  function closeMenu() {
    if (nav && nav.classList.contains('open')) {
      nav.classList.remove('open');
      if (menuBtn) { menuBtn.setAttribute('aria-expanded', 'false'); }
    }
  }

  if (menuBtn && nav) {
    menuBtn.addEventListener('click', function () {
      var willOpen = !nav.classList.contains('open');
      nav.classList.toggle('open', willOpen);
      menuBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });
    window.addEventListener('resize', function () {
      if (window.innerWidth > 760) { closeMenu(); }
    });
  }

  d.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeSearch(); closeMenu(); }
  });

  /* ---- Floating card ---- */
  var floatCard = $('#quiet-float-card');
  if (floatCard) {
    try {
      if (window.sessionStorage.getItem('quietFloatClosed') === '1') { floatCard.hidden = true; }
    } catch (err) { /* storage unavailable */ }
    var floatClose = $('[data-float-close]', floatCard);
    if (floatClose) {
      floatClose.addEventListener('click', function () {
        floatCard.hidden = true;
        try { window.sessionStorage.setItem('quietFloatClosed', '1'); } catch (err) { /* ignore */ }
      });
    }
  }

  /* ---- Copy buttons on code blocks ---- */
  $all('.prose pre').forEach(function (pre) {
    if (pre.parentElement && pre.parentElement.classList.contains('code-block')) { return; }

    var wrap = d.createElement('div');
    wrap.className = 'code-block';
    pre.parentNode.insertBefore(wrap, pre);
    wrap.appendChild(pre);

    var btn = d.createElement('button');
    btn.type = 'button';
    btn.className = 'copy-btn';
    btn.textContent = '复制';
    btn.addEventListener('click', function () {
      var code = $('code', pre) || pre;
      var text = code.innerText;
      function done(ok) {
        btn.textContent = ok ? '已复制' : '复制失败';
        window.setTimeout(function () { btn.textContent = '复制'; }, 1600);
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function () { done(true); }, function () { done(false); });
      } else {
        var ta = d.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        d.body.appendChild(ta);
        ta.select();
        var ok = false;
        try { ok = d.execCommand('copy'); } catch (err) { ok = false; }
        d.body.removeChild(ta);
        done(ok);
      }
    });
    wrap.appendChild(btn);
  });
  /* ---- Theme toggle ---- */
  var themeBtn = $('[data-theme-toggle]');
  function currentTheme() {
    return d.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
  }
  function applyTheme(t, store) {
    d.documentElement.setAttribute('data-theme', t);
    if (themeBtn) {
      themeBtn.setAttribute('aria-pressed', t === 'dark' ? 'true' : 'false');
      themeBtn.setAttribute('aria-label', t === 'dark' ? '切换到浅色模式' : '切换到深色模式');
    }
    if (store) { try { window.localStorage.setItem('quietTheme', t); } catch (err) { /* ignore */ } }
  }
  if (themeBtn) {
    applyTheme(currentTheme(), false);
    themeBtn.addEventListener('click', function () {
      applyTheme(currentTheme() === 'dark' ? 'light' : 'dark', true);
    });
  }
  if (window.matchMedia) {
    var mq = window.matchMedia('(prefers-color-scheme: dark)');
    var onSystem = function (ev) {
      var stored = null;
      try { stored = window.localStorage.getItem('quietTheme'); } catch (err) { /* ignore */ }
      if (!stored) { applyTheme(ev.matches ? 'dark' : 'light', false); }
    };
    if (mq.addEventListener) { mq.addEventListener('change', onSystem); }
  }
})();
