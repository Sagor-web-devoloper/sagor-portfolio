/* Md Sagor Hossain portfolio — vanilla JS (Alpine handles small toggles inline). */
(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var store = {
    get: function (k, d) { try { return localStorage.getItem(k) || d; } catch (e) { return d; } },
    set: function (k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  };

  /* ---------- Theme ---------- */
  function applyTheme(t) {
    document.documentElement.setAttribute('data-theme', t);
    $$('[data-theme-toggle]').forEach(function (b) { b.textContent = t === 'dark' ? '☀️ Light' : '🌙 Dark'; });
  }
  applyTheme(store.get('sagor-theme', 'light'));
  $$('[data-theme-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      store.set('sagor-theme', next); applyTheme(next);
    });
  });

  /* ---------- Language EN/BN ---------- */
  function applyLang(lang) {
    document.documentElement.setAttribute('lang', lang);
    $$('[data-en]').forEach(function (el) {
      var v = el.getAttribute(lang === 'bn' ? 'data-bn' : 'data-en');
      if (v) el.textContent = v;
    });
    $$('[data-lang-toggle]').forEach(function (b) { b.textContent = lang === 'bn' ? 'EN' : 'বাংলা'; });
  }
  applyLang(store.get('sagor-lang', 'en'));
  $$('[data-lang-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var next = document.documentElement.getAttribute('lang') === 'bn' ? 'en' : 'bn';
      store.set('sagor-lang', next); applyLang(next);
    });
  });

  /* ---------- Currency BDT/USD ---------- */
  function applyCurrency(cur) {
    $$('[data-bdt]').forEach(function (el) {
      var v = el.getAttribute(cur === 'usd' ? 'data-usd' : 'data-bdt');
      if (v) el.textContent = v;
    });
    $$('[data-currency-toggle]').forEach(function (b) { b.textContent = cur === 'usd' ? '৳ BDT' : '$ USD'; });
    document.dispatchEvent(new CustomEvent('currency-changed', { detail: { currency: cur } }));
  }
  applyCurrency(store.get('sagor-currency', 'bdt'));
  $$('[data-currency-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var next = store.get('sagor-currency', 'bdt') === 'usd' ? 'bdt' : 'usd';
      store.set('sagor-currency', next); applyCurrency(next);
    });
  });

  /* ---------- Mobile menu ---------- */
  var menuBtn = $('[data-menu-btn]'), mobileMenu = $('[data-mobile-menu]');
  if (menuBtn && mobileMenu) menuBtn.addEventListener('click', function () { mobileMenu.classList.toggle('open'); });

  /* ---------- Animated hero rotating roles ---------- */
  var roleEl = $('[data-rotating-roles]');
  if (roleEl) {
    var roles = (roleEl.getAttribute('data-rotating-roles') || '').split('|').filter(Boolean);
    var ri = 0;
    if (roles.length > 1) setInterval(function () {
      ri = (ri + 1) % roles.length;
      roleEl.style.opacity = '0';
      setTimeout(function () { roleEl.textContent = roles[ri]; roleEl.style.opacity = '1'; }, 180);
    }, 2200);
    roleEl.style.transition = 'opacity .18s';
  }

  /* ---------- Cursor glow ---------- */
  var glow = document.createElement('div'); glow.className = 'cursor-glow'; document.body.appendChild(glow);
  document.addEventListener('mousemove', function (e) { glow.style.left = e.clientX + 'px'; glow.style.top = e.clientY + 'px'; });

  /* ---------- Scroll reveal ---------- */
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('visible'); io.unobserve(en.target); } });
    }, { threshold: 0.12 });
    $$('.reveal').forEach(function (el) { io.observe(el); });
  } else { $$('.reveal').forEach(function (el) { el.classList.add('visible'); }); }

  /* ---------- Animated counters ---------- */
  function animateCount(el) {
    var target = parseFloat(el.getAttribute('data-counter')) || 0;
    var suffix = el.getAttribute('data-suffix') || '';
    var start = null, dur = 1400;
    function step(ts) {
      if (!start) start = ts;
      var p = Math.min((ts - start) / dur, 1);
      el.textContent = Math.round(target * p) + suffix;
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  if ('IntersectionObserver' in window) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { animateCount(en.target); cio.unobserve(en.target); } });
    }, { threshold: 0.4 });
    $$('[data-counter]').forEach(function (el) { cio.observe(el); });
  } else { $$('[data-counter]').forEach(animateCount); }

  /* ---------- Before/after slider ---------- */
  $$('[data-ba]').forEach(function (wrap) {
    var range = $('input[type=range]', wrap);
    function set(v) { wrap.style.setProperty('--ba', v + '%'); }
    set(50);
    if (range) range.addEventListener('input', function () { set(range.value); });
    wrap.addEventListener('pointermove', function (e) {
      if (e.buttons !== 1 && e.pointerType === 'mouse') return;
      var r = wrap.getBoundingClientRect();
      var v = Math.max(0, Math.min(100, ((e.clientX - r.left) / r.width) * 100));
      set(v); if (range) range.value = v;
    });
  });

  /* ---------- Testimonial slider ---------- */
  $$('[data-slider]').forEach(function (root) {
    var track = $('[data-slider-track]', root);
    var slides = $$('[data-slider-slide]', root);
    if (!track || slides.length < 2) return;
    var idx = 0, timer = null;
    function go(i) { idx = (i + slides.length) % slides.length; track.style.transform = 'translateX(-' + idx * 100 + '%)'; }
    var prev = $('[data-slider-prev]', root), next = $('[data-slider-next]', root);
    if (prev) prev.addEventListener('click', function () { go(idx - 1); restart(); });
    if (next) next.addEventListener('click', function () { go(idx + 1); restart(); });
    function restart() { clearInterval(timer); timer = setInterval(function () { go(idx + 1); }, 5500); }
    restart();
  });

  /* ---------- Work filter pills (server-grid fallback) ---------- */
  $$('[data-filter-group]').forEach(function (group) {
    var pills = $$('[data-filter]', group);
    var targetSel = group.getAttribute('data-filter-target') || '[data-filter-item]';
    pills.forEach(function (pill) {
      pill.addEventListener('click', function () {
        pills.forEach(function (p) { p.classList.remove('active'); });
        pill.classList.add('active');
        var f = (pill.getAttribute('data-filter') || 'all').toLowerCase();
        $$(targetSel).forEach(function (item) {
          var cat = (item.getAttribute('data-category') || '').toLowerCase();
          item.style.display = (f === 'all' || cat.indexOf(f) !== -1) ? '' : 'none';
        });
      });
    });
  });

  /* ---------- FAQ accordion (fallback when Alpine absent) ---------- */
  $$('[data-faq]').forEach(function (item) {
    var q = $('[data-faq-q]', item), a = $('[data-faq-a]', item);
    if (!q || !a || window.Alpine) return;
    a.style.display = 'none';
    q.addEventListener('click', function () { a.style.display = a.style.display === 'none' ? '' : 'none'; });
  });

  /* ---------- Back to top ---------- */
  var backTop = $('[data-back-top]');
  if (backTop) {
    window.addEventListener('scroll', function () { backTop.classList.toggle('show', window.scrollY > 600); }, { passive: true });
    backTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
  }

  /* ---------- Right-click deterrent (only if settings flag on) ---------- */
  if (document.body && document.body.getAttribute('data-right-click-protection') === '1') {
    document.addEventListener('contextmenu', function (e) { e.preventDefault(); });
    document.addEventListener('keydown', function (e) {
      if ((e.ctrlKey || e.metaKey) && ['u', 's'].indexOf(e.key.toLowerCase()) !== -1) e.preventDefault();
    });
  }

  /* ---------- Chatbot widget ---------- */
  var chatBtn = $('[data-chatbot-btn]'), chatPanel = $('[data-chatbot-panel]');
  var chatLog = $('[data-chatbot-log]'), chatForm = $('[data-chatbot-form]'), chatInput = $('[data-chatbot-input]');
  function addMsg(text, who) {
    if (!chatLog) return;
    var div = document.createElement('div');
    div.className = 'chat-msg ' + who; div.textContent = text;
    chatLog.appendChild(div); chatLog.scrollTop = chatLog.scrollHeight;
    return div;
  }
  if (chatBtn && chatPanel) chatBtn.addEventListener('click', function () {
    chatPanel.classList.toggle('open');
    if (chatPanel.classList.contains('open') && chatInput) chatInput.focus();
  });
  var chatClose = $('[data-chatbot-close]');
  if (chatClose && chatPanel) chatClose.addEventListener('click', function () { chatPanel.classList.remove('open'); });
  if (chatForm) chatForm.addEventListener('submit', function (e) {
    e.preventDefault();
    var msg = (chatInput.value || '').trim(); if (!msg) return;
    addMsg(msg, 'me'); chatInput.value = '';
    var typing = addMsg('Typing…', 'bot');
    var tokenMeta = $('meta[name="csrf-token"]');
    fetch('/chatbot', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': tokenMeta ? tokenMeta.getAttribute('content') : '' },
      body: JSON.stringify({ message: msg })
    }).then(function (r) { return r.json().catch(function () { return {}; }); })
      .then(function (data) {
        typing.textContent = data.reply || data.message || data.answer || 'Thanks! Sagor will reply soon. For fast reply, WhatsApp: +8801704907407';
      })
      .catch(function () {
        typing.textContent = 'Sorry, chat is offline right now. Please WhatsApp Sagor: +8801704907407';
      });
  });

  /* ---------- Quote print ---------- */
  $$('[data-print-quote]').forEach(function (b) { b.addEventListener('click', function () { window.print(); }); });

  /* ---------- PWA service worker ---------- */
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () { navigator.serviceWorker.register('/sw.js').catch(function () {}); });
  }
})();
