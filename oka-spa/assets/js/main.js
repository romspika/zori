(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var metrika = window.OKA ? parseInt(window.OKA.metrika, 10) : 0;
  var chat = window.OKA && window.OKA.chat ? String(window.OKA.chat) : '';

  /* Меню на телефоне */
  var burger = $('.burger'), menu = $('#menu');
  if (burger && menu) {
    var toggle = function (open) {
      menu.classList.toggle('is-open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    burger.addEventListener('click', function () { toggle(burger.getAttribute('aria-expanded') !== 'true'); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') toggle(false); });
  }

  /* Даты: подписи вместо пустых полей браузера, выезд позже заезда */
  var human = function (v) {
    var d = new Date(v + 'T12:00:00');
    return isNaN(d) ? '' : d.toLocaleDateString('ru-RU', { day: 'numeric', month: 'long' });
  };
  var plusDay = function (v) {
    var d = new Date(v + 'T12:00:00');
    d.setDate(d.getDate() + 1);
    return d.toISOString().slice(0, 10);
  };
  var linkDates = function (from, to) {
    if (!from || !to) return;
    from.addEventListener('change', function () {
      if (!from.value) return;
      to.min = plusDay(from.value);
      if (to.value && to.value <= from.value) {
        to.value = to.min;
        to.dispatchEvent(new Event('change'));
      }
    });
  };
  $$('[data-datebar]').forEach(function (f) {
    $$('.datebar__f', f).forEach(function (box) {
      var ctl = $('input,select', box), label = $('.datebar__l', box), empty = label.textContent;
      var show = function () {
        var t = ctl.tagName === 'SELECT' ? (ctl.value ? ctl.options[ctl.selectedIndex].text : '') : human(ctl.value);
        label.textContent = t || empty;
        box.classList.toggle('is-set', !!t);
      };
      ctl.addEventListener('change', show);
      if (ctl.type === 'date' && ctl.showPicker) {
        ctl.addEventListener('click', function () { try { ctl.showPicker(); } catch (e) { /* календарь откроется сам */ } });
      }
      show();
    });
    linkDates(f.elements.dfrom, f.elements.dto);
  });

  /* Слайдер номеров: все номера корпуса, фото подгружаются по соседству с открытым */
  $$('[data-carousel]').forEach(function (root) {
    var track = $('[data-track]', root), slides = $$('.slide', track), tabs = $$('[data-go]', root), count = $('[data-now]', root);
    var now = 0, near = false;
    // Пока номер смотрят, заранее грузим следующий, предыдущий и ещё один вперёд. Остальные ждут своей очереди.
    var load = function (i) {
      var img = $('img', slides[(i + slides.length) % slides.length]);
      if (img && img.loading === 'lazy') img.loading = 'eager';
    };
    var loadAround = function () { if (near) [now, now + 1, now - 1, now + 2].forEach(load); };
    var mark = function (i) {
      now = i;
      tabs.forEach(function (t, k) { if (k === i) t.setAttribute('aria-current', 'true'); else t.removeAttribute('aria-current'); });
      slides.forEach(function (s, k) { s.tabIndex = k === i ? 0 : -1; });
      count.textContent = i + 1;
      loadAround();
    };
    var left = function (i) { return slides[i].offsetLeft - slides[0].offsetLeft; };
    var go = function (i) {
      i = (i + slides.length) % slides.length;
      var far = Math.abs(i - now) > 2;       // далёкий номер открываем сразу, без пролёта через весь ряд
      near = true;
      mark(i);
      track.scrollTo({ left: left(i), behavior: far || calm ? 'auto' : 'smooth' });
      if (far && !calm && track.animate) track.animate([{ opacity: 0.15 }, { opacity: 1 }], { duration: 280, easing: 'ease-out' });
    };
    tabs.forEach(function (t) {
      var i = parseInt(t.dataset.go, 10);
      t.addEventListener('click', function () { go(i); });
      t.addEventListener('pointerenter', function () { load(i); });
      t.addEventListener('focus', function () { load(i); });
    });
    $$('[data-step]', root).forEach(function (b) { b.addEventListener('click', function () { go(now + parseInt(b.dataset.step, 10)); }); });
    var wait;
    track.addEventListener('scroll', function () {
      clearTimeout(wait);
      wait = setTimeout(function () {
        var best = 0;
        slides.forEach(function (s, i) { if (Math.abs(left(i) - track.scrollLeft) < Math.abs(left(best) - track.scrollLeft)) best = i; });
        if (best !== now) mark(best);
      }, 90);
    }, { passive: true });
    mark(0);
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (e, o) {
        if (e[0].isIntersecting) { near = true; loadAround(); o.disconnect(); }
      }, { rootMargin: '400px' }).observe(root);
    } else { near = true; loadAround(); }
  });

  /* Территория: фото меняется вместе со строкой списка */
  $$('[data-places]').forEach(function (root) {
    var pics = $$('[data-place]', root);
    $$('[data-for]', root).forEach(function (a) {
      var on = function () {
        var hit = pics.filter(function (p) { return p.dataset.place === a.dataset.for; })[0];
        if (hit) pics.forEach(function (p) { p.classList.toggle('is-on', p === hit); });
      };
      a.addEventListener('pointerenter', on);
      a.addEventListener('focus', on);
    });
  });

  /* Отбор номеров */
  var chips = $('[data-filter]');
  if (chips) {
    chips.hidden = false;
    var status = $('[data-filter-status]');
    chips.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b) return;
      $$('button', chips).forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      var n = 0;
      $$('[data-floor]').forEach(function (fl) {
        var any = false;
        $$('.room', fl).forEach(function (r) {
          var ok = b.dataset.f === 'all' || r.dataset.tags.split(' ').indexOf(b.dataset.f) > -1;
          r.hidden = !ok;
          if (ok) { any = true; n += 1; }
        });
        fl.hidden = !any;
      });
      status.textContent = 'Показано номеров: ' + n;
    });
  }

  /* Просмотр крупно: фото любого блока листаются кнопками, стрелками и пальцем */
  var viewer = $('[data-viewer]'), openPhotos = null;
  if (viewer && viewer.showModal) {
    var box = $('.viewer__stage', viewer), cap = $('.viewer__bar p', viewer), list = [], at = 0, onStep = null, x0 = null, swiped = false;
    var show = function (i) {
      at = (i + list.length) % list.length;
      var img = new Image();
      img.src = list[at].full;
      img.alt = list[at].alt;
      img.draggable = false;
      box.replaceChildren(img);
      cap.textContent = list[at].alt + (list.length > 1 ? ' · ' + (at + 1) + ' из ' + list.length : '');
      [1, list.length - 1].forEach(function (d) { new Image().src = list[(at + d) % list.length].full; });
      if (onStep) onStep(at);
    };
    openPhotos = function (l, i, step) {
      list = l;
      onStep = step || null;
      viewer.classList.remove('is-video');
      viewer.classList.toggle('is-one', l.length < 2);
      show(i);
      viewer.showModal();
    };
    var isPhoto = function () { return !viewer.classList.contains('is-video') && list.length > 1; };
    $$('[data-vstep]', viewer).forEach(function (b) { b.addEventListener('click', function () { show(at + parseInt(b.dataset.vstep, 10)); }); });
    viewer.addEventListener('keydown', function (e) {
      if (isPhoto() && e.key === 'ArrowRight') show(at + 1);
      if (isPhoto() && e.key === 'ArrowLeft') show(at - 1);
    });
    box.addEventListener('pointerdown', function (e) { x0 = e.clientX; swiped = false; });
    box.addEventListener('pointerup', function (e) {
      var dx = x0 === null ? 0 : e.clientX - x0;
      x0 = null;
      if (isPhoto() && Math.abs(dx) > 50) { swiped = true; show(at + (dx < 0 ? 1 : -1)); }
    });
    box.addEventListener('click', function (e) { if (e.target === box && !swiped) viewer.close(); });   // мимо фото — закрыть
    $('[data-close]', viewer).addEventListener('click', function () { viewer.close(); });
    viewer.addEventListener('close', function () { box.replaceChildren(); });
    $$('[data-zoom-group]').forEach(function (g) {
      var links = $$('[data-zoom]', g);
      var l = links.map(function (a) { return { full: a.href, alt: a.dataset.zoom }; });
      links.forEach(function (a, i) {
        a.addEventListener('click', function (e) {
          if (e.ctrlKey || e.metaKey || e.shiftKey) return;
          e.preventDefault();
          openPhotos(l, i);
        });
      });
    });
    $$('[data-video]').forEach(function (b) {
      b.addEventListener('click', function () {
        var v = document.createElement('video');
        v.src = b.dataset.video;
        v.controls = true;
        v.playsInline = true;
        v.autoplay = true;
        box.replaceChildren(v);
        viewer.classList.add('is-video');
        viewer.showModal();
      });
    });
  }

  /* Галерея номера */
  var gal = $('[data-gallery]');
  if (gal && $('.gal__main', gal)) {
    var main = $('.gal__main', gal), thumbs = $$('[data-show]', gal), shown = 0;
    var photos = thumbs.map(function (t) { return { full: t.dataset.full || t.dataset.src, alt: t.getAttribute('aria-label') }; });
    if (!photos.length) { var im = $('img', main); photos = [{ full: im.src, alt: im.alt }]; }
    var pick = function (i) {
      if (i === shown) return;
      shown = i;
      var img = $('img', main);
      img.removeAttribute('srcset');
      img.onload = function () { img.classList.toggle('is-tall', img.naturalHeight > img.naturalWidth); };
      img.src = photos[i].full;
      img.alt = photos[i].alt;
      thumbs.forEach(function (t, k) { if (k === i) t.setAttribute('aria-current', 'true'); else t.removeAttribute('aria-current'); });
    };
    thumbs.forEach(function (t, i) { t.addEventListener('click', function () { pick(i); }); });
    main.addEventListener('click', function () { if (openPhotos) openPhotos(photos, shown, pick); });
  }

  /* Карта по нажатию */
  $$('[data-map]').forEach(function (m) {
    $('button', m).addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = m.dataset.map;
      f.title = 'Санаторий «Касимовские Зори» на карте';
      m.replaceChildren(f);
    });
  });

  /* Формы: выезд позже заезда и метка «заполнено в браузере» против роботов */
  /* Откуда пришёл посетитель: UTM-метки и сайт перехода. Помним до закрытия вкладки, прикладываем к заявке */
  var marks = null;
  try { marks = JSON.parse(sessionStorage.getItem('oka-src')); } catch (e) { /* хранилище закрыто */ }
  (function () {
    var fresh = {}, has = false, ref = '';
    location.search.slice(1).split('&').forEach(function (p) {
      var i = p.indexOf('='), k = p.slice(0, i);
      if (!/^utm_(source|medium|campaign|content|term)$/.test(k)) return;
      try { fresh[k] = decodeURIComponent(p.slice(i + 1).replace(/\+/g, ' ')).slice(0, 200); has = true; } catch (e) { /* битая метка */ }
    });
    if (marks && !has) return;
    var a = document.createElement('a');
    a.href = document.referrer || location.href;
    if (a.hostname && a.hostname !== location.hostname) ref = a.hostname;
    fresh.ok_ref = ref;
    marks = fresh;
    try { sessionStorage.setItem('oka-src', JSON.stringify(marks)); } catch (e) { /* метки только на этой странице */ }
  })();
  $$('[data-mark]').forEach(function (i) { i.value = marks[i.dataset.mark] || ''; });

  $$('[data-lead]').forEach(function (f) {
    linkDates(f.elements.checkin, f.elements.checkout);
    var arm = function () { f.elements.ok_js.value = (f.elements.ok_t.value.split('.')[1] || '').split('').reverse().join(''); };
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
  var chatOn = false;
  var startChat = function () {
    if (!chat || chatOn) return;
    chatOn = true;
    var s = document.createElement('script');
    s.async = true;
    s.src = chat;
    document.body.appendChild(s);
  };
  startChat();
  var bar = $('#cookie');
  if (bar) {
    // «ask» — спрашиваем про Метрику, «info» — только сообщаем про чат, выбирать нечего.
    var ask = bar.dataset.mode === 'ask';
    // Плашка занимает место внизу экрана: на телефоне плавающие кнопки поднимаются над ней.
    var lift = function () {
      document.body.style.setProperty('--cookie-h', (bar.hidden ? 0 : bar.offsetHeight) + 'px');
      document.body.classList.toggle('has-cookie', !bar.hidden);
    };
    var saved = null;
    try { saved = localStorage.getItem('oka-cookie'); } catch (e) { /* хранилище закрыто */ }
    if (ask && saved === 'yes') startMetrika();
    // Согласие на Метрику спрашиваем, пока нет ответа «да» или «нет» (отметка «Понятно» от прежней плашки ответом не считается).
    if (ask ? (saved !== 'yes' && saved !== 'no') : !saved) bar.hidden = false;
    lift();
    window.addEventListener('resize', lift);
    bar.addEventListener('click', function (e) {
      var b = e.target.closest('[data-cookie]');
      if (!b) return;
      try { localStorage.setItem('oka-cookie', b.dataset.cookie); } catch (er) { /* выбор действует до перезагрузки */ }
      bar.hidden = true;
      lift();
      if (b.dataset.cookie === 'yes') startMetrika();
      else if (window.ym) window.location.reload();   // уже запущенную Метрику можно убрать только перезагрузкой
    });
    var again = $('[data-cookie-open]');
    if (again) again.addEventListener('click', function () { bar.hidden = false; lift(); $('button', bar).focus(); });
  }
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href^="tel:"]');
    if (a) goal('phone');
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
  if (up) {
    var upBusy = false;
    var upShow = function () { up.classList.toggle('is-on', window.scrollY > window.innerHeight); };
    window.addEventListener('scroll', function () {
      if (upBusy) return;
      upBusy = true;
      window.requestAnimationFrame(function () { upBusy = false; upShow(); });
    }, { passive: true });
    upShow();
    up.addEventListener('click', function (e) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: calm ? 'auto' : 'smooth' });
      var top = $('#top');
      if (top) top.focus({ preventScroll: true });   // клавиатура продолжает с начала страницы
    });
  }
})();
