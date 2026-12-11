/* Página de Noticias: buscador, categorías y "Ver más".
   Usa la API de WordPress (con filtros del lado del servidor) y, si no responde, data/news.json. */
(function () {
  'use strict';
  var U = window.UDP;
  if (!U || !U.$('#news-list')) return;
  var $ = U.$, $$ = U.$$, CFG = U.CONFIG;

  var BASE = CFG.newsApi.split('/posts?')[0];         // https://udplay.com.ar/wp-json/wp/v2
  var FIELDS = '_embed=wp:featuredmedia,wp:term&_fields=id,date,link,title,excerpt,_links,_embedded';
  var PER = 12;

  var st = { cat: '', catName: '', q: '', page: 1, pages: 1, total: null, offline: false, local: [], busy: false, token: 0 };
  var list = $('#news-list'), more = $('#more'), count = $('#news-count'), chips = $('#chips');

  /* ----- categorías ----- */
  var FALLBACK_CATS = ['Actualidad', 'Cultura', 'Deportes', 'Musica', 'Sociedad'];
  function pretty(n) { return n === 'Musica' ? 'Música' : n; }

  function addChip(label, id, name) {
    var b = document.createElement('button');
    b.type = 'button'; b.className = 'chip'; b.textContent = label;
    b.setAttribute('data-id', id); b.setAttribute('data-name', name);
    chips.appendChild(b);
  }
  function buildChips(cats) {
    chips.innerHTML = '';
    addChip('Todas', '', '');
    cats.forEach(function (c) { addChip(pretty(c.name), c.id, c.name); });
    markChip();
  }
  function markChip() {
    $$('.chip', chips).forEach(function (c) { c.classList.toggle('on', c.getAttribute('data-id') === String(st.cat)); });
  }
  function loadCats() {
    fetch(BASE + '/categories?per_page=50&hide_empty=true&orderby=count&order=desc&_fields=id,name,count')
      .then(function (r) { if (!r.ok) throw 0; return r.json(); })
      .then(function (d) {
        d = d.filter(function (c) { return !/uncategor|sin categor/i.test(c.name) && c.count > 0; });
        if (!d.length) throw 0;
        buildChips(d);
      })
      .catch(function () { buildChips(FALLBACK_CATS.map(function (n, i) { return { id: 'n:' + n, name: n }; })); });
  }
  chips.addEventListener('click', function (e) {
    var b = e.target.closest('.chip'); if (!b) return;
    st.cat = b.getAttribute('data-id'); st.catName = b.getAttribute('data-name');
    markChip(); start();
  });

  /* ----- búsqueda ----- */
  $('#news-search').addEventListener('submit', function (e) {
    e.preventDefault(); st.q = $('#q').value.trim(); start();
  });
  $('#q').addEventListener('input', function () {
    if (!this.value && st.q) { st.q = ''; start(); }
  });

  /* ----- carga ----- */
  function url(page) {
    var u = BASE + '/posts?per_page=' + PER + '&page=' + page + '&' + FIELDS;
    if (st.cat && String(st.cat).indexOf('n:') !== 0) u += '&categories=' + encodeURIComponent(st.cat);
    if (st.q) u += '&search=' + encodeURIComponent(st.q);
    return u;
  }
  function localFiltered() {
    return st.local.filter(function (n) {
      if (st.catName && U.norm(n.cat) !== U.norm(st.catName)) return false;
      if (st.q && U.norm(n.title + ' ' + (n.excerpt || '')).indexOf(U.norm(st.q)) < 0) return false;
      return true;
    });
  }
  function fetchLocal() {
    return (st.local.length ? Promise.resolve(st.local) : fetch(CFG.newsFallback).then(function (r) { return r.json(); }))
      .then(function (d) { st.local = d; st.offline = true; });
  }

  function start() { st.page = 1; st.token++; st.busy = false; list.innerHTML = '<p class="muted">Buscando…</p>'; count.textContent = ''; more.hidden = true; st.total = null; load(); }

  function load() {
    if (st.busy) return; st.busy = true; more.disabled = true;
    var tk = st.token, p;
    if (st.offline) {
      p = Promise.resolve().then(function () {
        var all = localFiltered(); st.total = all.length; st.pages = Math.max(1, Math.ceil(all.length / PER));
        return all.slice((st.page - 1) * PER, st.page * PER);
      });
    } else {
      p = fetch(url(st.page)).then(function (r) {
        if (!r.ok) {
          if (r.status === 400) return { items: [] };        // página fuera de rango
          throw 0;
        }
        st.pages = parseInt(r.headers.get('X-WP-TotalPages') || '1', 10);
        var t = r.headers.get('X-WP-Total'); st.total = t ? parseInt(t, 10) : null;
        return r.json().then(function (d) { return { items: U.fromApi(d) }; });
      }).then(function (o) { return o.items; })
        .catch(function () {
          return fetchLocal().then(function () {
            var all = localFiltered(); st.total = all.length; st.pages = Math.max(1, Math.ceil(all.length / PER));
            return all.slice((st.page - 1) * PER, st.page * PER);
          });
        });
    }
    p.then(function (items) {
      if (tk !== st.token) return;                      // llegó tarde: ya se pidió otra cosa
      st.busy = false;
      if (st.page === 1) list.innerHTML = '';
      var first = st.page === 1 && !st.q && !st.cat;
      items.forEach(function (n, i) { list.appendChild(U.card(n, first && i === 0)); });
      if (!list.children.length) {
        list.innerHTML = '<p class="muted">No encontramos notas' + (st.q ? ' para “' + st.q.replace(/</g, '&lt;') + '”' : ' en esta categoría') + '. Probá con otra búsqueda.</p>';
      }
      var shown = list.querySelectorAll('.card').length;
      count.textContent = st.total != null ? shown + (st.total > shown ? ' de ' + st.total : '') + (shown === 1 ? ' nota' : ' notas') : '';
      var hasMore = st.page < st.pages;
      more.hidden = !hasMore; more.disabled = false;
    }).catch(function () {
      if (tk !== st.token) return;
      st.busy = false; more.disabled = false;
      list.innerHTML = '<p class="muted">No pudimos cargar las noticias. <a href="https://udplay.com.ar/">Verlas en la web actual</a>.</p>';
    });
  }
  more.addEventListener('click', function () { st.page++; load(); });

  loadCats();
  start();
})();
