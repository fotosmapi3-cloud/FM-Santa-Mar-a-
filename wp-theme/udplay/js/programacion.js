/* Página de Programación: vista por día (la arma app.js), semana completa y listado de programas. */
(function () {
  'use strict';
  var U = window.UDP;
  if (!U || !U.$('#week')) return;
  var $ = U.$, $$ = U.$$;
  var ORDER = [1, 2, 3, 4, 5, 6, 0];                 // lunes a domingo
  var FULL = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
  var ABBR = ['dom', 'lun', 'mar', 'mié', 'jue', 'vie', 'sáb'];

  /* ----- vistas: por día / semana ----- */
  var views = { day: $('#view-day'), week: $('#view-week') };
  function setView(v) {
    Object.keys(views).forEach(function (k) { views[k].hidden = k !== v; });
    $$('#seg button').forEach(function (b) { b.setAttribute('aria-pressed', String(b.getAttribute('data-view') === v)); });
    try { history.replaceState(null, '', v === 'week' ? '#semana' : location.pathname); } catch (e) {}
  }
  $$('#seg button').forEach(function (b) { b.addEventListener('click', function () { setView(b.getAttribute('data-view')); }); });

  /* ----- semana completa ----- */
  function renderWeek() {
    var box = $('#week'), n = U.arNow();
    box.innerHTML = '';
    ORDER.forEach(function (d) {
      var col = document.createElement('section');
      col.className = 'wk-day' + (d === n.day ? ' today' : '');
      var h = document.createElement('h3');
      h.innerHTML = FULL[d] + (d === n.day ? ' <small>Hoy</small>' : '');
      col.appendChild(h);
      var ul = document.createElement('ul');
      U.slotsFor(d).forEach(function (s) {
        var live = d === n.day && n.t >= s.start && n.t < s.end;
        var li = document.createElement('li');
        if (live) li.className = 'now';
        li.innerHTML = '<time></time><strong></strong><span></span>';
        li.querySelector('time').textContent = U.fmt(s.start) + ' – ' + U.fmt(s.end);
        li.querySelector('strong').textContent = s.name + (s.rep ? ' (rep.)' : '');
        li.querySelector('span').textContent = s.host || '';
        ul.appendChild(li);
      });
      col.appendChild(ul);
      box.appendChild(col);
    });
  }

  /* ----- listado de programas ----- */
  function dayLabel(days) {
    var ds = ORDER.filter(function (d) { return days.indexOf(d) > -1; });
    if (ds.length === 7) return 'Todos los días';
    var runs = [], cur = [ds[0]];
    for (var i = 1; i < ds.length; i++) {
      if (ORDER.indexOf(ds[i]) === ORDER.indexOf(ds[i - 1]) + 1) cur.push(ds[i]); else { runs.push(cur); cur = [ds[i]]; }
    }
    runs.push(cur);
    var parts = runs.map(function (r) {
      if (r.length >= 3) return cap(ABBR[r[0]]) + ' a ' + ABBR[r[r.length - 1]];
      return r.map(function (d, i) { return i ? ABBR[d] : cap(ABBR[d]); }).join(' y ');
    });
    return parts.length > 1 ? parts.slice(0, -1).join(', ') + ' y ' + parts[parts.length - 1].toLowerCase() : parts[0];
  }
  function cap(s) { return s.charAt(0).toUpperCase() + s.slice(1); }

  function renderPrograms() {
    var map = {}, order = [];
    (window.UDP_SCHEDULE || []).forEach(function (s) {
      var key = s.name + '|' + (s.host || '');
      if (!map[key]) { map[key] = { name: s.name, host: s.host || '', lines: {} }; order.push(key); }
      var lk = s.start + '-' + s.end + (s.rep ? 'r' : '');
      var L = map[key].lines[lk] || (map[key].lines[lk] = { s: s, days: [] });
      s.days.forEach(function (d) { if (L.days.indexOf(d) < 0) L.days.push(d); });
    });
    var box = $('#programs'); box.innerHTML = '';
    order.forEach(function (k) {
      var p = map[k], li = document.createElement('li'), h = document.createElement('h3'), w = document.createElement('p');
      h.textContent = p.name; w.className = 'who'; w.textContent = p.host;
      li.appendChild(h); li.appendChild(w);
      var ul = document.createElement('ul');
      Object.keys(p.lines).forEach(function (lk) {
        var L = p.lines[lk], x = document.createElement('li');
        x.textContent = dayLabel(L.days) + ' · ' + U.fmt(L.s.start).replace(' hs', '') + ' a ' + U.fmt(L.s.end) + (L.s.rep ? ' (repetición)' : '');
        ul.appendChild(x);
      });
      li.appendChild(ul); box.appendChild(li);
    });
  }

  renderWeek(); renderPrograms();
  setInterval(renderWeek, 60000);
  setView(location.hash === '#semana' ? 'week' : 'day');
})();
