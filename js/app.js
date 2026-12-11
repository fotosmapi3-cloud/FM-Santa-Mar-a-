(function () {
  'use strict';

  /* ---------- Config (editar acá) ---------- */
  var CONFIG = {
    newsApi: 'https://udplay.com.ar/wp-json/wp/v2/posts?per_page=12&_embed=wp:featuredmedia,wp:term&_fields=id,date,link,title,excerpt,_links,_embedded',
    newsFallback: 'data/news.json',
    // WhatsApp en formato internacional, sin "+" ni espacios (54 9 + característica + número).
    whatsapp: {
      ads: '5492324592702',    // Dirección: propuestas, invitados, publicidad, consultas técnicas
      radio: '5492324463939'   // Radio: saludos, consultas (solo en horario de programación)
    },
    whatsappText: 'Hola! Los contacto desde la web de UDPlay 88.1.',
    // Canal de YouTube.
    youtube: 'https://www.youtube.com/@santamariafm'
  };

  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var DAYS = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
  var SHORT = ['DOM', 'LUN', 'MAR', 'MIÉ', 'JUE', 'VIE', 'SÁB'];

  /* ---------- Hora de Argentina ---------- */
  function arNow() {
    var parts = new Intl.DateTimeFormat('en-US', {
      timeZone: 'America/Argentina/Buenos_Aires', weekday: 'short', hour: 'numeric', minute: 'numeric', hour12: false
    }).formatToParts(new Date());
    var o = {};
    parts.forEach(function (p) { o[p.type] = p.value; });
    var day = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].indexOf(o.weekday);
    var h = parseInt(o.hour, 10) % 24;
    return { day: day, t: h + parseInt(o.minute, 10) / 60 };
  }
  function fmt(h) {
    var hh = Math.floor(h), mm = Math.round((h - hh) * 60);
    return hh + (mm ? ':' + String(mm).padStart(2, '0') : '') + ' hs';
  }
  function slotsFor(day) {
    return (window.UDP_SCHEDULE || [])
      .filter(function (s) { return s.days.indexOf(day) > -1; })
      .sort(function (a, b) { return a.start - b.start; });
  }

  /* ---------- Reproductor de audio ---------- */
  var audio = $('#audio');
  var player = $('#player');
  var heroBtn = $('#hero-play');
  var pBtn = $('#p-btn');
  var STREAM = audio.getAttribute('src');

  function setPlaying(on) {
    document.body.classList.toggle('is-playing', on);
    [heroBtn, pBtn].forEach(function (b) { if (b) b.classList.toggle('is-playing', on); });
    player.classList.toggle('is-playing', on);
    pBtn.setAttribute('aria-label', on ? 'Pausar' : 'Reproducir');
    if (heroBtn) $('.btn-text', heroBtn).textContent = on ? 'Pausar' : 'Escuchar en vivo';
  }
  function play() {
    // En vivo: siempre reconectar para no reproducir audio viejo en buffer.
    if (!audio.src || audio.paused) { audio.src = STREAM; audio.load(); }
    stopVideo();
    var p = audio.play();
    if (p && p.catch) p.catch(function () { setPlaying(false); alert('No se pudo iniciar la transmisión. Probá de nuevo en unos segundos.'); });
  }
  function pause() { audio.pause(); }
  function toggle() { (audio.paused ? play : pause)(); }

  audio.addEventListener('playing', function () { setPlaying(true); });
  audio.addEventListener('pause', function () { setPlaying(false); });
  audio.addEventListener('error', function () { setPlaying(false); });
  if (heroBtn) heroBtn.addEventListener('click', toggle);
  pBtn.addEventListener('click', toggle);
  $$('[data-play]').forEach(function (a) { a.addEventListener('click', function (e) { if (a.hasAttribute('data-stay')) e.preventDefault(); setTimeout(play, 50); closeMenu(); }); });

  var vol = $('#p-vol');
  audio.volume = parseFloat(vol.value);
  vol.addEventListener('input', function () { audio.volume = parseFloat(vol.value); });

  // Controles del sistema (pantalla bloqueada, auriculares)
  if ('mediaSession' in navigator) {
    navigator.mediaSession.metadata = new MediaMetadata({ title: 'UDPlay 88.1', artist: 'FM Santa María', album: 'En vivo' });
    navigator.mediaSession.setActionHandler('play', play);
    navigator.mediaSession.setActionHandler('pause', pause);
  }

  /* ---------- Pestañas Audio / Video ---------- */
  var tabAudio = $('#tab-audio'), tabVideo = $('#tab-video');
  var panelAudio = $('#panel-audio'), panelVideo = $('#panel-video'), videoBox = $('#video-box');

  function showTab(which) {
    if (!tabAudio) return;
    var v = which === 'video';
    tabAudio.setAttribute('aria-selected', String(!v));
    tabVideo.setAttribute('aria-selected', String(v));
    panelAudio.hidden = v;
    panelVideo.hidden = !v;
    if (v) {
      pause(); // evita doble audio
      if (!videoBox.firstChild) {
        var f = document.createElement('iframe');
        f.src = videoBox.getAttribute('data-src');
        f.setAttribute('allowfullscreen', '');
        f.setAttribute('allow', 'autoplay; fullscreen');
        f.title = 'Transmisión en video de UDPlay';
        videoBox.appendChild(f);
      }
    }
  }
  function stopVideo() {
    // Al volver al audio, se descarga el iframe para cortar el video.
    if (!videoBox) return;
    videoBox.innerHTML = '';
    if (!panelVideo.hidden) showTab('audio');
  }
  if (tabAudio) {
    tabAudio.addEventListener('click', function () { stopVideo(); showTab('audio'); });
    tabVideo.addEventListener('click', function () { showTab('video'); });
  }

  /* ---------- Menú móvil ---------- */
  var burger = $('#burger'), nav = $('#nav');
  function closeMenu() { nav.classList.remove('open'); burger.setAttribute('aria-expanded', 'false'); }
  burger.addEventListener('click', function () {
    var open = nav.classList.toggle('open');
    burger.setAttribute('aria-expanded', String(open));
  });
  $$('#nav a').forEach(function (a) { a.addEventListener('click', closeMenu); });

  /* ---------- Programación ---------- */
  var selectedDay = arNow().day;

  function renderDays() {
    if (!$('#days')) return;
    var box = $('#days'), today = arNow().day;
    box.innerHTML = '';
    // Orden: Lunes ... Domingo
    [1, 2, 3, 4, 5, 6, 0].forEach(function (d) {
      var b = document.createElement('button');
      b.className = 'day' + (d === today ? ' today' : '');
      b.setAttribute('role', 'tab');
      b.setAttribute('aria-selected', String(d === selectedDay));
      b.innerHTML = SHORT[d] + (d === today ? '<small>Hoy</small>' : '<small>&nbsp;</small>');
      b.addEventListener('click', function () { selectedDay = d; renderDays(); renderSched(); });
      box.appendChild(b);
    });
  }
  function renderSched() {
    if (!$('#sched')) return;
    var list = $('#sched'), n = arNow();
    list.innerHTML = '';
    slotsFor(selectedDay).forEach(function (s) {
      var live = selectedDay === n.day && n.t >= s.start && n.t < s.end;
      var li = document.createElement('li');
      li.className = 'slot' + (live ? ' now' : '');
      var t = document.createElement('div'); t.className = 't'; t.textContent = fmt(s.start) + ' – ' + fmt(s.end);
      var mid = document.createElement('div');
      var h3 = document.createElement('h3'); h3.textContent = s.name;
      var h = document.createElement('div'); h.className = 'h'; h.textContent = s.host || '';
      mid.appendChild(h3); mid.appendChild(h);
      if (s.note) { var nn = document.createElement('div'); nn.className = 'n'; nn.textContent = s.note; mid.appendChild(nn); }
      li.appendChild(t); li.appendChild(mid);
      if (live || s.rep) {
        var bd = document.createElement('span'); bd.className = 'badge'; bd.textContent = live ? 'Al aire' : 'Repetición';
        li.appendChild(bd);
      }
      list.appendChild(li);
    });
    if (!list.children.length) {
      list.innerHTML = '<li class="slot empty">Sin programas cargados para este día.</li>';
    }
  }

  /* ---------- "Ahora / Después" ---------- */
  function updateNow() {
    var n = arNow(), today = slotsFor(n.day), cur = null, nxt = null, nxtDay = n.day;
    today.forEach(function (s) { if (n.t >= s.start && n.t < s.end) cur = s; });
    today.forEach(function (s) { if (!nxt && s.start > n.t) nxt = s; });
    for (var k = 1; k <= 7 && !nxt; k++) {            // si hoy no queda nada, buscar el próximo día con programas
      nxtDay = (n.day + k) % 7;
      nxt = slotsFor(nxtDay)[0] || null;
    }
    var nowName = cur ? cur.name : 'Música e informativos';
    var nowHost = cur ? (cur.host || '') : '';
    if ($('#now-name')) { $('#now-name').textContent = nowName; $('#now-host').textContent = nowHost; }
    $('#p-name').textContent = nowName;
    $('#p-sub').textContent = cur ? 'UDPlay 88.1 · ' + nowHost : 'UDPlay 88.1 · FM Santa María';
    if (nxt && $('#next-name')) {
      $('#next-name').textContent = nxt.name;
      var when = nxtDay === n.day ? 'hoy ' : (nxtDay === (n.day + 1) % 7 ? 'mañana ' : DAYS[nxtDay].toLowerCase() + ' ');
      $('#next-time').textContent = when + fmt(nxt.start);
    }
    if ('mediaSession' in navigator) {
      navigator.mediaSession.metadata = new MediaMetadata({ title: nowName, artist: 'UDPlay 88.1 · FM Santa María', album: 'En vivo' });
    }
  }

  /* ---------- Noticias ---------- */
  var news = [], activeCat = '';

  function fromApi(d) {
    return d.map(function (p) {
      var m = (p._embedded && p._embedded['wp:featuredmedia'] && p._embedded['wp:featuredmedia'][0]) || {};
      var sz = (m.media_details && m.media_details.sizes) || {};
      var img = (sz.medium_large || sz.large || sz.full || {}).source_url || m.source_url || '';
      var cats = [];
      ((p._embedded && p._embedded['wp:term']) || []).forEach(function (g) {
        g.forEach(function (t) { if (t.taxonomy === 'category') cats.push(t.name); });
      });
      var ex = document.createElement('div'); ex.innerHTML = p.excerpt.rendered;
      var tt = document.createElement('div'); tt.innerHTML = p.title.rendered;
      return { title: tt.textContent, link: p.link, date: p.date, img: img, cat: cats.filter(function (c) { return !/uncategor|sin categor/i.test(c); })[0] || '', excerpt: ex.textContent.trim().slice(0, 180) };
    });
  }
  function loadNews() {
    if (!$('#news-grid')) return;
    fetch(CONFIG.newsApi).then(function (r) { if (!r.ok) throw 0; return r.json(); })
      .then(function (d) { news = fromApi(d); renderNews(); })
      .catch(function () {
        fetch(CONFIG.newsFallback).then(function (r) { return r.json(); })
          .then(function (d) { news = d; renderNews(); })
          .catch(function () { $('#news-grid').innerHTML = '<p class="muted">No pudimos cargar las noticias. <a href="https://udplay.com.ar/">Verlas en la web actual</a>.</p>'; });
      });
  }
  function dateEs(iso) {
    return new Date(iso).toLocaleDateString('es-AR', { day: 'numeric', month: 'long', year: 'numeric' });
  }
  function norm(s) { return (s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase(); }

  function card(n, feature) {
    var a = document.createElement('a');
    a.className = 'card' + (feature ? ' feature' : '');
    a.href = n.link; a.target = '_blank'; a.rel = 'noopener';
    var im = document.createElement('div'); im.className = 'img';
    if (n.img) { var i = document.createElement('img'); i.src = n.img; i.alt = ''; i.loading = 'lazy'; im.appendChild(i); }
    var b = document.createElement('div'); b.className = 'body';
    var meta = document.createElement('div'); meta.className = 'meta';
    if (n.cat) { var c = document.createElement('span'); c.className = 'cat'; c.textContent = n.cat; meta.appendChild(c); }
    var d = document.createElement('time'); d.textContent = dateEs(n.date); meta.appendChild(d);
    var h = document.createElement('h3'); h.textContent = n.title;
    b.appendChild(meta); b.appendChild(h);
    if (n.excerpt) { var p = document.createElement('p'); p.textContent = n.excerpt; b.appendChild(p); }
    a.appendChild(im); a.appendChild(b);
    return a;
  }
  function renderNews() {
    var grid = $('#news-grid'); grid.innerHTML = '';
    var items = news.filter(function (n) { return !activeCat || norm(n.cat) === norm(activeCat); });
    if (!items.length) { grid.innerHTML = '<p class="muted">No hay notas en esta categoría por ahora.</p>'; return; }
    items.slice(0, 7).forEach(function (n, i) { grid.appendChild(card(n, i === 0)); });
  }
  if ($('#news-grid')) $$('#chips .chip').forEach(function (c) {
    c.addEventListener('click', function () {
      $$('#chips .chip').forEach(function (x) { x.classList.remove('on'); });
      c.classList.add('on'); activeCat = c.getAttribute('data-cat'); renderNews();
    });
  });

  /* ---------- WhatsApp y YouTube ---------- */
  $$('[data-wa]').forEach(function (b) {
    var num = CONFIG.whatsapp[b.getAttribute('data-wa')];
    if (num) b.href = 'https://wa.me/' + num + '?text=' + encodeURIComponent(CONFIG.whatsappText);
  });
  $$('[data-yt]').forEach(function (a) {
    if (CONFIG.youtube) {
      a.href = CONFIG.youtube; a.target = '_blank'; a.rel = 'noopener';
    } else if (a.classList.contains('big')) {
      a.setAttribute('aria-disabled', 'true');
      $('.yt-label', a).textContent = 'Canal de YouTube (próximamente)';
      a.addEventListener('click', function (e) { e.preventDefault(); });
    }
  });

  /* ---------- Videos de YouTube ---------- */
  var modal = $('#vmodal'), vframe = $('#vframe');
  function openVideo(id) {
    pause(); // si suena la radio, se pausa para escuchar el video
    vframe.innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0" title="Video de UDPlay" allow="autoplay; encrypted-media; fullscreen; picture-in-picture" allowfullscreen></iframe>';
    if (modal.showModal) modal.showModal(); else modal.setAttribute('open', '');
  }
  function closeVideo() { vframe.innerHTML = ''; if (modal.close) modal.close(); else modal.removeAttribute('open'); }
  if (modal) {
    $('#vclose').addEventListener('click', closeVideo);
    modal.addEventListener('close', function () { vframe.innerHTML = ''; });
    modal.addEventListener('click', function (e) { if (e.target === modal) closeVideo(); });
  }

  function loadVideos() {
    if (!$('#yt-grid')) return;
    fetch('data/videos.json').then(function (r) { return r.json(); }).then(function (list) {
      var grid = $('#yt-grid'); grid.innerHTML = '';
      var seen = {};
      list = list.filter(function (v) { var k = v.title + '|' + v.date; if (seen[k]) return false; seen[k] = 1; return true; });
      list.slice(0, 6).forEach(function (v) {
        var b = document.createElement('button');
        b.className = 'vcard'; b.type = 'button';
        var th = document.createElement('div'); th.className = 'vthumb';
        var im = document.createElement('img'); im.loading = 'lazy'; im.alt = '';
        im.src = 'https://i.ytimg.com/vi/' + v.id + '/hqdefault.jpg'; th.appendChild(im);
        var t = document.createElement('strong'); t.textContent = v.title;
        var d = document.createElement('time'); d.textContent = dateEs(v.date + 'T12:00:00');
        b.appendChild(th); b.appendChild(t); b.appendChild(d);
        b.addEventListener('click', function () { openVideo(v.id); });
        grid.appendChild(b);
      });
    }).catch(function () { $('#yt-grid').innerHTML = ''; });
  }

  /* ---------- Auspiciantes (data/sponsors.json) ---------- */
  var SPONSOR_GROUPS = [
    { key: 'instituciones', title: 'Instituciones y organizaciones' },
    { key: 'comercios', title: 'Comercios y empresas' }
  ];
  function sponsorItem(sp) {
    var li = document.createElement('li');
    if (sp.wide) li.className = 'wide';
    var el = document.createElement(sp.url ? 'a' : 'div');
    el.className = 'sp' + (sp.round ? ' round' : '') + (sp.bleed ? ' bleed' : '');
    if (sp.bleed) el.style.background = sp.bleed;
    if (sp.url) { el.href = sp.url; el.target = '_blank'; el.rel = 'noopener sponsored'; }
    el.title = sp.name;
    var im = document.createElement('img');
    im.src = sp.logo; im.alt = sp.name; im.loading = 'lazy'; el.appendChild(im);
    li.appendChild(el);
    return li;
  }
  function loadSponsors() {
    if (!$('#spons-groups')) return;
    fetch('data/sponsors.json').then(function (r) { return r.json(); }).then(function (list) {
      if (!list.length) return;
      var box = $('#spons-groups'); box.innerHTML = '';
      // Una sola grilla (sin subtítulos): primero los anchos, después los cuadrados y al final los redondos.
      var rank = function (sp) { return sp.round ? 2 : (sp.wide ? 0 : 1); };
      var items = list.map(function (sp, i) { return { sp: sp, i: i }; })
        .sort(function (a, b) { return rank(a.sp) - rank(b.sp) || a.i - b.i; });
      var ul = document.createElement('ul'); ul.className = 'spons';
      items.forEach(function (o) { ul.appendChild(sponsorItem(o.sp)); });
      box.appendChild(ul);
      $('#auspiciantes').hidden = false;
    }).catch(function () {});
  }

  /* ---------- Utilidades compartidas con las otras páginas ---------- */
  window.UDP = { $: $, $$: $$, DAYS: DAYS, SHORT: SHORT, CONFIG: CONFIG, arNow: arNow, fmt: fmt, slotsFor: slotsFor,
    fromApi: fromApi, card: card, dateEs: dateEs, norm: norm };

  /* ---------- Init ---------- */
  renderDays(); renderSched(); updateNow(); loadNews(); loadVideos(); loadSponsors();
  setInterval(function () { updateNow(); renderSched(); renderDays(); }, 60000);
})();
