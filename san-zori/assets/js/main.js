(function () {
  var cfg = window.SZ || {};
  var id = parseInt(cfg.metrika, 10);

  function goal(name) {
    if (id && typeof window.ym === 'function') {
      try { window.ym(id, 'reachGoal', name); } catch (e) {}
    }
  }

  // Клик по телефону — цель «phone».
  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a[href^="tel:"]') : null;
    if (a) goal('phone');
    // Мессенджеры — цели «whatsapp» и «max».
    var m = e.target.closest ? e.target.closest('a[data-goal]') : null;
    if (m) goal(m.getAttribute('data-goal'));
  });

  // Заявка отправлена — цель «lead», и убираем ?sent=1 из адреса, чтобы обновление страницы не засчитало её второй раз.
  if (cfg.sent) {
    goal('lead');
    try {
      var url = new URL(window.location.href);
      url.searchParams.delete('sent');
      url.searchParams.delete('f');
      window.history.replaceState(null, '', url.pathname + url.search + url.hash);
    } catch (e) {}
  }

  // Минимальная дата выезда — не раньше заезда.
  document.querySelectorAll('form.sz-form').forEach(function (f) {
    var ci = f.querySelector('input[name="checkin"]');
    var co = f.querySelector('input[name="checkout"]');
    var today = new Date().toISOString().slice(0, 10);
    if (ci) ci.min = today;
    if (co) co.min = today;
    if (ci && co) {
      ci.addEventListener('change', function () {
        co.min = ci.value || today;
        if (co.value && co.value < ci.value) co.value = '';
      });
    }
  });

  // Защита заявок от спама: ключ появляется, только когда человек начал заполнять форму в браузере.
  // Роботы, которые отправляют форму без браузера, его не передают — такие заявки уходят в «Заявки → Спам».
  document.querySelectorAll('form.sz-form').forEach(function (f) {
    var t = f.querySelector('input[name="sz_t"]');
    var k = f.querySelector('input[name="sz_js"]');
    if (!t || !k) return;
    var arm = function () {
      k.value = (t.value.split('.')[1] || '').split('').reverse().join('');
    };
    ['focusin', 'pointerdown', 'keydown', 'touchstart'].forEach(function (ev) {
      f.addEventListener(ev, arm, { once: true, passive: true });
    });
  });

  // Кнопка «Скопировать адрес».
  document.querySelectorAll('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var text = btn.getAttribute('data-copy');
      var done = function () {
        var old = btn.textContent;
        btn.textContent = 'Скопировано';
        setTimeout(function () { btn.textContent = old; }, 1800);
      };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(done, function () { window.prompt('Скопируйте адрес:', text); });
      } else {
        window.prompt('Скопируйте адрес:', text);
      }
    });
  });

  function roomPhotoLoaded(photo) {
    if (photo.decode) return photo.decode();
    return new Promise(function (resolve, reject) {
      if (photo.complete && photo.naturalWidth) resolve();
      else {
        photo.onload = resolve;
        photo.onerror = reject;
      }
    });
  }

  // Новый кадр уже готов. Предыдущий остаётся над ним до конца перехода.
  function showRoomPhoto(container, photo) {
    var previous = container.firstElementChild;
    if (previous === photo) return;
    if (photo.getAnimations) photo.getAnimations().forEach(function (anim) { anim.cancel(); });
    photo.removeAttribute('aria-hidden');
    container.replaceChildren(photo);
    if (!previous || !previous.animate || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    previous.setAttribute('aria-hidden', 'true');
    container.appendChild(previous);
    var fade = previous.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 240, easing: 'ease-in-out', fill: 'forwards' });
    fade.onfinish = function () {
      if (previous.parentNode === container && previous !== container.firstElementChild) previous.remove();
      fade.cancel();
    };
  }

  // Карточки переключают один кадр, зимняя галерея открывает любой снимок из сетки.
  document.querySelectorAll('.room-gallery, .winter-gallery').forEach(function (gallery) {
    var template = gallery.querySelector('template');
    var frame = gallery.querySelector('.room-gallery__frame');
    var tiles = Array.from(gallery.querySelectorAll('.winter-gallery__photo'));
    var photos = frame
      ? [frame.firstElementChild].concat(template ? Array.from(template.content.children) : [])
      : tiles.map(function (tile) { return tile.querySelector('img'); });
    var all = gallery.querySelector('.winter-gallery__all');
    var counter = gallery.querySelector('.room-gallery__count');
    var status = gallery.querySelector('.room-gallery__status');
    var opener = gallery.querySelector('.room-gallery__open');
    var viewer = gallery.querySelector('.room-viewer');
    var stage = viewer.querySelector('.room-viewer__stage');
    var caption = viewer.querySelector('.room-viewer__caption');
    var viewerCount = viewer.querySelector('.room-viewer__count');
    var shownIndex = 0;
    var pendingIndex = 0;
    var returnFocus;
    var swipedOpener = false;
    var ready = [];

    function showInViewer(photo) {
      var preview = photo.cloneNode(false);
      preview.loading = 'eager';
      stage.style.aspectRatio = photo.getAttribute('width') + ' / ' + photo.getAttribute('height');
      showRoomPhoto(stage, preview);
      caption.textContent = photo.alt;
      if (viewerCount) viewerCount.textContent = (shownIndex + 1) + ' / ' + photos.length;
      if (!photo.dataset.full) return;
      var large = new Image();
      large.alt = photo.alt;
      large.src = photo.dataset.full;
      roomPhotoLoaded(large).then(function () {
        if (viewer.open && stage.firstElementChild === preview) preview.replaceWith(large);
      }).catch(function () { /* Если крупный файл недоступен, остаётся фото из карточки. */ });
    }

    function openViewer(trigger, index) {
      returnFocus = trigger;
      shownIndex = pendingIndex = index;
      viewer.showModal();
      showInViewer(frame ? frame.firstElementChild : photos[index]);
      if (tiles.length > 1) preload((index + 1) % photos.length);
    }

    if (typeof viewer.showModal === 'function') {
      if (opener) {
        opener.hidden = false;
        opener.addEventListener('click', function (event) {
          if (swipedOpener && event.detail) {
            swipedOpener = false;
            return;
          }
          openViewer(opener, shownIndex);
        });
      } else {
        tiles.forEach(function (tile, index) {
          tile.setAttribute('aria-haspopup', 'dialog');
          tile.addEventListener('click', function (event) {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            openViewer(tile, index);
          });
        });
        if (all) {
          all.hidden = false;
          all.addEventListener('click', function () { openViewer(all, 0); });
        }
        if (tiles.length >= 5) gallery.classList.add('winter-gallery--mosaic');
      }
      viewer.querySelector('.room-viewer__close').addEventListener('click', function () { viewer.close(); });
      viewer.addEventListener('click', function (event) {
        if (event.target === viewer) viewer.close();
      });
      viewer.addEventListener('close', function () {
        if (viewer.open) return;
        stage.replaceChildren();
        if (returnFocus) returnFocus.focus({ preventScroll: true });
      });
    }

    if (photos.length === 1) return;

    function prepare(index) {
      if (ready[index]) return ready[index];
      // Внутри template изображения не загружаются. Копируем только выбранный кадр.
      var photo = frame && index > 0 ? document.importNode(photos[index], true) : photos[index];
      photo.loading = 'eager';
      ready[index] = roomPhotoLoaded(photo).then(function () { return photo; }).catch(function (error) {
        delete ready[index];
        throw error;
      });
      return ready[index];
    }

    function preload(index) {
      prepare(index).catch(function () { /* При выборе кадра повторим попытку. */ });
    }

    if (frame && 'IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        if (entries[0].isIntersecting) {
          preload(1);
          observer.disconnect();
        }
      }, { rootMargin: '160px' });
      observer.observe(gallery);
    } else if (frame) {
      preload(1);
    }

    function move(step) {
      var target = (pendingIndex + step + photos.length) % photos.length;
      pendingIndex = target;
      prepare(target).then(function (photo) {
        if (target !== pendingIndex) return;
        shownIndex = target;
        if (frame) {
          showRoomPhoto(frame, photo);
          counter.textContent = (target + 1) + ' / ' + photos.length;
          status.textContent = 'Фото ' + (target + 1) + ' из ' + photos.length + '. ' + photo.alt;
        } else if (!viewer.open) {
          return;
        }
        if (viewer.open) showInViewer(photo);
        preload((target + step + photos.length) % photos.length);
      }).catch(function () {
        if (target === pendingIndex && (viewer.open || status)) {
          (viewer.open ? caption : status).textContent = 'Не удалось загрузить фото. Можно листать дальше.';
        }
      });
    }

    gallery.querySelectorAll('.room-gallery__prev').forEach(function (button) {
      button.addEventListener('click', function () { move(-1); });
    });
    gallery.querySelectorAll('.room-gallery__next').forEach(function (button) {
      button.addEventListener('click', function () { move(1); });
    });
    gallery.addEventListener('keydown', function (event) {
      if (!frame && !viewer.open) return;
      if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
      event.preventDefault();
      move(event.key === 'ArrowLeft' ? -1 : 1);
    });

    var surfaces = frame ? [opener.hidden ? frame : opener, stage] : [stage];
    surfaces.forEach(function (surface) {
      var start;
      surface.addEventListener('pointerdown', function () { swipedOpener = false; });
      surface.addEventListener('touchstart', function (event) {
        swipedOpener = false;
        start = event.touches.length === 1 ? event.touches[0] : null;
      }, { passive: true });
      surface.addEventListener('touchcancel', function () { start = null; });
      surface.addEventListener('touchend', function (event) {
        if (!start) return;
        var dx = event.changedTouches[0].clientX - start.clientX;
        var dy = event.changedTouches[0].clientY - start.clientY;
        if (Math.abs(dx) >= 40 && Math.abs(dx) > Math.abs(dy)) {
          swipedOpener = surface === opener;
          move(dx < 0 ? 1 : -1);
        }
        start = null;
      }, { passive: true });
    });
    if (frame) gallery.querySelector('.room-gallery__controls').hidden = false;
  });

  // После подстановки шрифтов высота афиши и текста над галереей может измениться.
  if (location.hash === '#zimnie-vechera' && document.fonts) {
    var winterSection = document.getElementById('zimnie-vechera');
    if (winterSection) {
      window.addEventListener('load', function () {
        document.fonts.ready.then(function () {
          if (location.hash !== '#zimnie-vechera') return;
          var top = winterSection.getBoundingClientRect().top;
          if (top > 0 && top < window.innerHeight / 2) {
            winterSection.scrollIntoView({ block: 'start', behavior: 'instant' });
          }
        });
      }, { once: true });
    }
  }

  // Фильтр коттеджей по числу гостей (страница «Проживание»).
  var cf = document.getElementById('cot-filter');
  if (cf) {
    var cards = document.querySelectorAll('.cot[data-guests]');
    var cnt = document.getElementById('cot-count');
    cf.hidden = false;
    cf.addEventListener('click', function (e) {
      var b = e.target.closest ? e.target.closest('button[data-min]') : null;
      if (!b) return;
      var min = parseInt(b.getAttribute('data-min'), 10);
      var max = parseInt(b.getAttribute('data-max'), 10);
      var shown = 0;
      cf.querySelectorAll('button').forEach(function (x) {
        var on = x === b;
        x.classList.toggle('is-on', on);
        x.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      cards.forEach(function (c) {
        var g = parseInt(c.getAttribute('data-guests'), 10);
        var ok = g >= min && g <= max;
        c.hidden = !ok;
        if (ok) shown++;
      });
      if (cnt) cnt.textContent = (min === 0 && max === 99) ? '' : 'Подходит коттеджей: ' + shown;
    });
  }

  // Каталог процедур («Лечение»): поиск по названию, выбор прайса, навигация по группам.
  var trc = document.getElementById('tr-catalog');
  if (trc) {
    var tools = document.getElementById('tr-tools');
    var q = document.getElementById('tr-q');
    var vw = document.getElementById('tr-view');
    var cntEl = document.getElementById('tr-count');
    var empty = document.getElementById('tr-empty');
    var groups = trc.querySelectorAll('.tr-group');
    var chips = document.querySelectorAll('#tr-nav a[data-group]');
    var norm = function (t) { return (t || '').toLowerCase().replace(/ё/g, 'е').replace(/\s+/g, ' ').trim(); };
    var plural = function (n) {
      var m10 = n % 10, m100 = n % 100;
      if (m10 === 1 && m100 !== 11) return 'позиция';
      if (m10 >= 2 && m10 <= 4 && (m100 < 12 || m100 > 14)) return 'позиции';
      return 'позиций';
    };
    var apply = function () {
      var term = norm(q ? q.value : '');
      var words = term ? term.split(' ') : [];
      var total = 0;
      groups.forEach(function (g) {
        var shown = 0;
        g.querySelectorAll('tbody tr[data-name]').forEach(function (r) {
          var name = r.getAttribute('data-name');
          var ok = words.every(function (w) { return name.indexOf(w) !== -1; });
          r.hidden = !ok;
          if (ok) shown++;
        });
        g.hidden = shown === 0;
        total += shown;
        chips.forEach(function (c) {
          if (c.getAttribute('data-group') === g.getAttribute('data-group')) c.classList.toggle('is-empty', shown === 0);
        });
      });
      if (empty) empty.hidden = total !== 0;
      if (cntEl) cntEl.textContent = term ? (total ? 'Найдено: ' + total + ' ' + plural(total) : '') : '';
    };
    if (tools) tools.hidden = false;
    if (q) {
      q.addEventListener('input', apply);
      q.addEventListener('keydown', function (e) { if (e.key === 'Escape') { q.value = ''; apply(); } });
    }
    var reset = document.getElementById('tr-reset');
    if (reset) reset.addEventListener('click', function () { if (q) { q.value = ''; q.focus(); } apply(); });
    if (vw) {
      vw.addEventListener('click', function (e) {
        var b = e.target.closest ? e.target.closest('button[data-view]') : null;
        if (!b) return;
        trc.setAttribute('data-view', b.getAttribute('data-view'));
        vw.querySelectorAll('button').forEach(function (x) {
          var on = x === b;
          x.classList.toggle('is-on', on);
          x.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
      });
    }
    // Ссылка вида /lechenie/?q=массаж#katalog сразу ищет по слову.
    try {
      var pq = new URL(window.location.href).searchParams.get('q');
      if (pq && q) { q.value = pq; apply(); }
    } catch (e) {}
  }

  // Уведомление о cookie.
  var box = document.getElementById('sz-cookie');
  var ok = document.getElementById('sz-cookie-ok');
  var seen = false;
  try { seen = window.localStorage.getItem('sz-cookie') === '1'; } catch (e) {}
  if (box && !seen) {
    box.hidden = false;
    // Плавающие кнопки мессенджеров поднимаются над плашкой, пока она видна.
    document.body.style.setProperty('--sz-cookie-h', box.offsetHeight + 'px');
    document.body.classList.add('has-cookie');
  }
  if (ok) ok.addEventListener('click', function () {
    box.hidden = true;
    document.body.classList.remove('has-cookie');
    try { window.localStorage.setItem('sz-cookie', '1'); } catch (e) {}
  });
})();
