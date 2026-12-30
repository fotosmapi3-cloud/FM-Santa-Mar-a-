(function () {
  'use strict';

  /* ---------- Config (viene de WordPress: Ajustes → UDPlay) ---------- */
  var CONFIG = window.UDP_CONF || { whatsapp: {}, whatsappText: '', youtube: '' };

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
    if (hh >= 24) hh -= 24;
    return (hh === 0 ? '00' : hh) + (mm ? ':' + String(mm).padStart(2, '0') : '') + ' hs';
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
      var when = nxtDay === n.day ? 'hoy ' : (nxtDay === (n.day + 1) % 7 ? 'mañana ' : DAYS[nxtDay] + ' ');
      $('#next-time').textContent = when + fmt(nxt.start);
    }
    if ('mediaSession' in navigator) {
      navigator.mediaSession.metadata = new MediaMetadata({ title: nowName, artist: 'UDPlay 88.1 · FM Santa María', album: 'En vivo' });
    }
  }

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

  $$('.vcard').forEach(function (b) {
    b.addEventListener('click', function () { openVideo(b.getAttribute('data-video')); });
  });

  /* ---------- Utilidades compartidas con las otras páginas ---------- */
  window.UDP = { $: $, $$: $$, DAYS: DAYS, SHORT: SHORT, CONFIG: CONFIG, arNow: arNow, fmt: fmt, slotsFor: slotsFor };

  /* ---------- Init ---------- */
  renderDays(); renderSched(); updateNow();
  setInterval(function () { updateNow(); renderSched(); renderDays(); }, 60000);
})();
