(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var metrika = window.YSN ? parseInt(window.YSN.metrika, 10) : 0;
  var chat = window.YSN && window.YSN.chat ? String(window.YSN.chat) : '';

  /* Меню на телефоне и подменю «О лагере» */
  var burger = $('.burger'), menu = $('#menu');
  if (burger && menu) {
    var toggle = function (open) {
      menu.classList.toggle('is-open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
    };
    burger.addEventListener('click', function () { toggle(burger.getAttribute('aria-expanded') !== 'true'); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') toggle(false); });
    $$('a', menu).forEach(function (a) { a.addEventListener('click', function () { toggle(false); }); });
  }
  $$('.menu__drop').forEach(function (d) {
    var b = $('.menu__tog', d);
    b.addEventListener('click', function () {
      var open = !d.classList.contains('is-open');
      d.classList.toggle('is-open', open);
      b.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', function (e) {
      if (!d.contains(e.target) && d.classList.contains('is-open') && window.innerWidth > 1099) {
        d.classList.remove('is-open');
        b.setAttribute('aria-expanded', 'false');
      }
    });
  });

  /* Ленты карточек и фото: стрелки рядом с заголовком, если всё не помещается */
  $$('[data-slider]').forEach(function (root) {
    var track = $('[data-track]', root);
    var box = root.closest('section');
    var arrows = box ? $('[data-arrows]', box) : null;
    if (!track || !arrows) return;
    var prev = $('[data-step="-1"]', arrows), next = $('[data-step="1"]', arrows);
    var check = function () {
      var over = track.scrollWidth > track.clientWidth + 4;
      arrows.hidden = !over;
      prev.disabled = track.scrollLeft < 4;
      next.disabled = track.scrollLeft + track.clientWidth > track.scrollWidth - 4;
    };
    var step = function (dir) {
      var item = track.firstElementChild;
      var w = item ? item.getBoundingClientRect().width + 20 : track.clientWidth;
      track.scrollBy({ left: dir * w, behavior: calm ? 'auto' : 'smooth' });
    };
    prev.addEventListener('click', function () { step(-1); });
    next.addEventListener('click', function () { step(1); });
    track.addEventListener('scroll', function () { window.requestAnimationFrame(check); }, { passive: true });
    window.addEventListener('resize', check);
    $$('img', track).forEach(function (im) { im.addEventListener('load', check); });
    check();
  });

  /* Подсказки мальчика появляются, когда до них докрутили */
  var tips = $$('[data-tip]');
  if (tips.length && 'IntersectionObserver' in window && !calm) {
    tips.forEach(function (t) { t.classList.add('is-wait'); });
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        e.target.classList.remove('is-wait');
        e.target.classList.add('is-in');
        io.unobserve(e.target);
      });
    }, { rootMargin: '0px 0px -12% 0px' });
    tips.forEach(function (t) { io.observe(t); });
  }

  /* Просмотр фото крупно: листается кнопками, стрелками и пальцем */
  var viewer = $('[data-viewer]');
  if (viewer && viewer.showModal) {
    var box = $('.viewer__stage', viewer), cap = $('.viewer__bar p', viewer), list = [], at = 0, x0 = null, swiped = false;
    var show = function (i) {
      at = (i + list.length) % list.length;
      var img = new Image();
      img.src = list[at].full;
      img.alt = list[at].alt;
      img.draggable = false;
      box.replaceChildren(img);
      cap.textContent = list[at].alt + (list.length > 1 ? ' · ' + (at + 1) + ' из ' + list.length : '');
      if (list.length > 1) [1, list.length - 1].forEach(function (d) { new Image().src = list[(at + d) % list.length].full; });
    };
    var open = function (l, i) {
      list = l;
      viewer.classList.toggle('is-one', l.length < 2);
      show(i);
      viewer.showModal();
    };
    $$('[data-vstep]', viewer).forEach(function (b) { b.addEventListener('click', function () { show(at + parseInt(b.dataset.vstep, 10)); }); });
    viewer.addEventListener('keydown', function (e) {
      if (list.length > 1 && e.key === 'ArrowRight') show(at + 1);
      if (list.length > 1 && e.key === 'ArrowLeft') show(at - 1);
    });
    box.addEventListener('pointerdown', function (e) { x0 = e.clientX; swiped = false; });
    box.addEventListener('pointerup', function (e) {
      var dx = x0 === null ? 0 : e.clientX - x0;
      x0 = null;
      if (list.length > 1 && Math.abs(dx) > 50) { swiped = true; show(at + (dx < 0 ? 1 : -1)); }
    });
    box.addEventListener('click', function (e) { if (e.target === box && !swiped) viewer.close(); });
    $('[data-close]', viewer).addEventListener('click', function () { viewer.close(); });
    viewer.addEventListener('close', function () { box.replaceChildren(); });
    $$('[data-zoom-group]').forEach(function (g) {
      var links = $$('[data-zoom]', g);
      var l = links.map(function (a) { return { full: a.href, alt: a.dataset.zoom }; });
      links.forEach(function (a, i) {
        a.addEventListener('click', function (e) {
          if (e.ctrlKey || e.metaKey || e.shiftKey) return;
          e.preventDefault();
          open(l, i);
        });
      });
    });
  }

  /* Формы: метка «заполнено в браузере» против роботов */
  $$('[data-lead]').forEach(function (f) {
    var arm = function () { f.elements.ys_js.value = (f.elements.ys_t.value.split('.')[1] || '').split('').reverse().join(''); };
    ['focusin', 'pointerdown', 'keydown'].forEach(function (ev) { f.addEventListener(ev, arm, { once: true, passive: true }); });
  });

  /* Онлайн-чат Venyoo работает у всех сразу; Яндекс Метрика — только после согласия на cookie */
  var goal = function (name) { if (metrika && typeof window.ym === 'function') window.ym(metrika, 'reachGoal', name); };
  var startMetrika = function () {
    if (!metrika || window.ym) return;
    window.ym = function () { (window.ym.a = window.ym.a || []).push(arguments); };
    window.ym.l = 1 * new Date();
    var s = document.createElement('script');
    s.async = true;
    s.src = 'https://mc.yandex.ru/metrika/tag.js';
    document.head.appendChild(s);
    window.ym(metrika, 'init', { clickmap: true, trackLinks: true, accurateTrackBounce: true, webvisor: true });
  };
  if (chat) {
    var cs = document.createElement('script');
    cs.async = true;
    cs.src = chat;
    document.body.appendChild(cs);
  }
  var bar = $('#cookie');
  if (bar) {
    var ask = bar.dataset.mode === 'ask';
    var lift = function () {
      document.body.style.setProperty('--cookie-h', (bar.hidden ? 0 : bar.offsetHeight) + 'px');
      document.body.classList.toggle('has-cookie', !bar.hidden);
    };
    var saved = null;
    try { saved = localStorage.getItem('ysn-cookie'); } catch (e) { /* хранилище закрыто */ }
    if (ask && saved === 'yes') startMetrika();
    if (ask ? (saved !== 'yes' && saved !== 'no') : !saved) bar.hidden = false;
    lift();
    window.addEventListener('resize', lift);
    bar.addEventListener('click', function (e) {
      var b = e.target.closest('[data-cookie]');
      if (!b) return;
      try { localStorage.setItem('ysn-cookie', b.dataset.cookie); } catch (er) { /* выбор действует до перезагрузки */ }
      bar.hidden = true;
      lift();
      if (b.dataset.cookie === 'yes') startMetrika();
      else if (window.ym) window.location.reload();
    });
    var again = $('[data-cookie-open]');
    if (again) again.addEventListener('click', function () { bar.hidden = false; lift(); $('button', bar).focus(); });
  }
  document.addEventListener('click', function (e) {
    if (e.target.closest('a[href^="tel:"]')) goal('phone');
    var m = e.target.closest('[data-goal]');
    if (m) goal(m.dataset.goal);
  });
  if ($('[data-sent]')) {
    goal('lead');
    var u = new URL(window.location.href);
    u.searchParams.delete('sent');
    u.searchParams.delete('f');
    window.history.replaceState(null, '', u.pathname + u.search + u.hash);
  }

  /* Кнопка «Наверх»: появляется, когда страница прокручена больше чем на экран */
  var up = $('[data-up]');
  var toTop = function (e) {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: calm ? 'auto' : 'smooth' });
    var top = $('#top');
    if (top) top.focus({ preventScroll: true });
  };
  if (up) {
    var busy = false;
    var upShow = function () { up.classList.toggle('is-on', window.scrollY > window.innerHeight); };
    window.addEventListener('scroll', function () {
      if (busy) return;
      busy = true;
      window.requestAnimationFrame(function () { busy = false; upShow(); });
    }, { passive: true });
    upShow();
    up.addEventListener('click', toTop);
  }
  $$('[data-up-link]').forEach(function (a) { a.addEventListener('click', toTop); });
})();
