/* Nellai Help Line: small enhancements. The site works without this file. */
(function () {
  'use strict';
  var doc = document.documentElement;
  var i18n = {};
  try { i18n = JSON.parse(document.body.dataset.i18n || '{}'); } catch (e) {}
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function $all(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }
  function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

  /* Toast */
  var toastEl;
  function toast(msg) {
    if (!toastEl) { toastEl = document.createElement('div'); toastEl.className = 'toast'; toastEl.setAttribute('role', 'status'); document.body.appendChild(toastEl); }
    toastEl.textContent = msg;
    toastEl.classList.add('show');
    clearTimeout(toastEl._t);
    toastEl._t = setTimeout(function () { toastEl.classList.remove('show'); }, 1800);
  }

  /* Keep links to a spot on the page (#...) from landing under the sticky header, whose height changes on phones and in Tamil */
  var header = document.querySelector('.site-header');
  function fitScrollPadding() {
    if (!header) { return; }
    doc.style.scrollPaddingTop = (header.offsetHeight + 16) + 'px';
  }
  fitScrollPadding();
  if (header && window.ResizeObserver) { new ResizeObserver(fitScrollPadding).observe(header); }
  else { window.addEventListener('resize', fitScrollPadding); }
  /* Fonts can make the header taller after the browser has already jumped, so jump again once the page has loaded */
  window.addEventListener('load', function () {
    fitScrollPadding();
    var hashTarget = location.hash.length > 1 && document.getElementById(decodeURIComponent(location.hash.slice(1)));
    if (hashTarget) { hashTarget.scrollIntoView({ block: 'start' }); }
  });

  /* Light / dark toggle */
  $all('.theme-toggle').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var current = doc.dataset.theme || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
      var next = current === 'dark' ? 'light' : 'dark';
      doc.dataset.theme = next;
      try { localStorage.setItem('theme', next); } catch (e) {}
    });
  });

  /* Scroll reveal */
  var reveals = $all('.reveal');
  if ('IntersectionObserver' in window && !reduceMotion) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -40px 0px', threshold: 0.05 });
    reveals.forEach(function (el, i) { el.style.transitionDelay = (i % 4) * 60 + 'ms'; io.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('in'); });
  }

  /* Count-up numbers */
  var counters = $all('[data-count]');
  if (counters.length && 'IntersectionObserver' in window && !reduceMotion) {
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        co.unobserve(en.target);
        var el = en.target, end = +el.dataset.count, start = performance.now(), dur = 1100;
        (function step(now) {
          var p = Math.min(1, (now - start) / dur), v = Math.round(end * (1 - Math.pow(1 - p, 3)));
          el.textContent = v;
          if (p < 1) requestAnimationFrame(step);
        })(start);
      });
    });
    counters.forEach(function (el) { el.textContent = '0'; co.observe(el); });
  }

  /* Live Nellai (India) time */
  var clock = document.querySelector('[data-clock]');
  if (clock) {
    var fmt = new Intl.DateTimeFormat(doc.lang === 'ta' ? 'ta-IN' : 'en-IN', { hour: 'numeric', minute: '2-digit', timeZone: 'Asia/Kolkata' });
    var tick = function () { clock.textContent = fmt.format(new Date()); };
    tick(); setInterval(tick, 15000);
  }

  /* Copy a number */
  document.addEventListener('click', function (ev) {
    var btn = ev.target.closest('[data-copy]');
    if (!btn) return;
    var text = btn.dataset.copy;
    var done = function () { btn.classList.add('done'); toast((i18n.copied || 'Copied') + ': ' + text); setTimeout(function () { btn.classList.remove('done'); }, 1500); };
    if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(text).then(done, done);
    else { var ta = document.createElement('textarea'); ta.value = text; document.body.appendChild(ta); ta.select(); try { document.execCommand('copy'); } catch (e) {} ta.remove(); done(); }
  });

  /* Share a page */
  $all('[data-share]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var data = { title: btn.dataset.title || document.title, url: location.href };
      if (navigator.share) { navigator.share(data).catch(function () {}); }
      else if (navigator.clipboard) { navigator.clipboard.writeText(location.href).then(function () { toast(i18n.copied || 'Copied'); }); }
    });
  });

  /* Instant filter for numbers and listings */
  $all('[data-filter]').forEach(function (input) {
    var sel = input.dataset.filter;
    input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase();
      $all(sel).forEach(function (el) { el.classList.toggle('hidden', q !== '' && el.dataset.text.indexOf(q) === -1); });
      $all('[data-group]').forEach(function (g) { g.classList.toggle('empty', !g.querySelector(sel + ':not(.hidden)')); });
    });
  });

  /* Place filters (district + kind + in season) */
  var pf = document.querySelector('[data-place-filters]');
  if (pf) {
    var state = { district: 'all', kind: 'all' };
    var apply = function () {
      $all('.place-card').forEach(function (c) {
        var okD = state.district === 'all' || c.dataset.district === state.district;
        var okK = state.kind === 'all' || (state.kind === 'season' ? c.dataset.season === '1' : c.dataset.kind === state.kind);
        c.classList.toggle('hidden', !(okD && okK));
      });
      $all('[data-district-block]').forEach(function (b) { b.classList.toggle('hidden', !b.querySelector('.place-card:not(.hidden)')); });
    };
    pf.addEventListener('click', function (ev) {
      var b = ev.target.closest('.chip');
      if (!b) return;
      var key = b.dataset.fDistrict !== undefined ? 'district' : 'kind';
      state[key] = b.dataset.fDistrict !== undefined ? b.dataset.fDistrict : b.dataset.fKind;
      $all(key === 'district' ? '[data-f-district]' : '[data-f-kind]', pf).forEach(function (x) { x.classList.toggle('active', x === b); });
      apply();
    });
  }

  /* Food Zone filters (dish + area + time) */
  var ff = document.querySelector('[data-food-filters]');
  if (ff) {
    var fstate = { dish: ff.dataset.initialDish || 'all', area: 'all', time: 'all' };
    var empty = document.querySelector('[data-food-empty]');
    var fapply = function () {
      var shown = 0;
      $all('[data-food-list] .food-card').forEach(function (c) {
        var ok = (fstate.dish === 'all' || (' ' + c.dataset.dishes + ' ').indexOf(' ' + fstate.dish + ' ') !== -1)
          && (fstate.area === 'all' || c.dataset.area === fstate.area)
          && (fstate.time === 'all'
            || (fstate.time === 'open' && c.dataset.open === '1')
            || (fstate.time === 'early' && c.dataset.early === '1')
            || (fstate.time === 'late' && c.dataset.late === '1')
            || (fstate.time === 'veg' && c.dataset.veg === 'veg'));
        c.classList.toggle('hidden', !ok);
        if (ok) { shown++; c.classList.add('in'); }
      });
      if (empty) empty.hidden = shown > 0;
      $all('[data-row]', ff).forEach(function (row) {
        $all('.chip', row).forEach(function (x) { x.classList.toggle('active', x.dataset.v === fstate[row.dataset.row]); });
      });
    };
    ff.addEventListener('click', function (ev) {
      var b = ev.target.closest('.chip');
      if (!b) return;
      fstate[b.closest('[data-row]').dataset.row] = b.dataset.v;
      fapply();
    });
    $all('[data-pick-dish]').forEach(function (a) {
      a.addEventListener('click', function (ev) {
        ev.preventDefault();
        fstate.dish = a.dataset.pickDish;
        fapply();
        document.getElementById('shops').scrollIntoView({ behavior: 'smooth' });
      });
    });
    if (fstate.dish !== 'all') fapply();
  }

  /* Did-you-know facts */
  var facts = document.querySelector('[data-facts]');
  if (facts) {
    var list = $all('.fact', facts), idx = 0;
    var next = function () { list[idx].classList.remove('active'); idx = (idx + 1) % list.length; list[idx].classList.add('active'); };
    var btnNext = facts.querySelector('[data-next-fact]');
    if (btnNext) btnNext.addEventListener('click', next);
  }

  /* Trip planner */
  $all('[data-planner]').forEach(function (form) {
    var cfg; try { cfg = JSON.parse(form.dataset.planner); } catch (e) { return; }
    var out = form.parentNode.querySelector('.plan-out');
    var shuffleBtn = form.querySelector('[data-shuffle]');
    var groups = { temple: ['temple', 'heritage'], nature: ['waterfall', 'river', 'dam', 'scenic'], food: ['food'], wildlife: ['wildlife'] };
    var seed = 0;

    function build() {
      var days = +(form.querySelector('input[name="days"]:checked') || { value: 2 }).value;
      var kinds = [];
      $all('input[name="interest"]:checked', form).forEach(function (i) { kinds = kinds.concat(groups[i.value] || []); });
      if (!kinds.length) { out.innerHTML = '<p class="note">' + esc(cfg.t.empty) + '</p>'; return; }

      var rnd = (function (s) { return function () { s = (s * 9301 + 49297) % 233280; return s / 233280; }; })(seed * 7919 + 17);
      var scored = cfg.places.filter(function (p) { return kinds.indexOf(p.kind) !== -1; }).map(function (p) {
        var inSeason = p.season.indexOf(cfg.month) !== -1, allYear = p.season.length === 12;
        return { p: p, inSeason: inSeason && !allYear, score: (inSeason ? (allYear ? 1 : 2) : -1) + rnd() * 1.2 };
      });
      var byCluster = {};
      scored.forEach(function (s) { (byCluster[s.p.cluster] = byCluster[s.p.cluster] || []).push(s); });
      var clusters = Object.keys(byCluster).map(function (k) {
        var items = byCluster[k].sort(function (a, b) { return b.score - a.score; });
        var top = items.slice(0, 3).reduce(function (t, s) { return t + s.score; }, 0);
        return { key: k, items: items, score: top };
      }).sort(function (a, b) { return b.score - a.score; }).slice(0, days);

      var html = '<div class="plan-days">';
      clusters.forEach(function (c, d) {
        var hours = 0, stops = [];
        c.items.forEach(function (s) { if (hours + s.p.hours <= 9 || !stops.length) { stops.push(s); hours += s.p.hours; } });
        html += '<article class="plan-day"><h3><b>' + (d + 1) + '</b> ' + esc(cfg.t.day) + ' ' + (d + 1) + '</h3>' +
          '<p class="where">' + esc(cfg.clusters[c.key] || c.key) + ' · ~' + hours + ' ' + esc(cfg.t.hrs) + '</p><ol>';
        stops.forEach(function (s) {
          html += '<li><a href="' + esc(s.p.url) + '">' + esc(s.p.name) + '</a><small>~' + s.p.hours + ' ' + esc(cfg.t.hrs) + (s.inSeason ? ' · ✨ ' + esc(cfg.t.season) : '') + '</small></li>';
        });
        html += '</ol></article>';
      });
      html += '</div>';
      var summary = clusters.map(function (c, d) {
        return cfg.t.day + ' ' + (d + 1) + ': ' + c.items.slice(0, 3).map(function (s) { return s.p.name; }).join(', ');
      }).join('\n');
      html += '<p class="plan-send"><a class="btn" rel="nofollow" href="' + esc(cfg.ask + '&msg=' + encodeURIComponent('Nellai trip plan\n' + summary + '\n')) + '">' + esc(cfg.t.send) + '</a></p>';
      out.innerHTML = html;
      if (shuffleBtn) shuffleBtn.hidden = false;
    }

    form.addEventListener('submit', function (ev) { ev.preventDefault(); build(); out.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'nearest' }); });
    if (shuffleBtn) shuffleBtn.addEventListener('click', function () { seed++; build(); });
  });

  /* Contact form: the chosen topic decides whether the phone or the email is required (the server checks too). */
  document.querySelectorAll('form[data-contact]').forEach(function (form) {
    var topic = form.elements.topic;
    function update() {
      var need = topic.options[topic.selectedIndex].dataset.need;
      ['phone', 'email'].forEach(function (k) {
        form.elements[k].required = k === need;
        form.querySelector('[data-star="' + k + '"]').hidden = k !== need;
      });
    }
    topic.addEventListener('change', update);
    window.addEventListener('pageshow', update);
    update();
  });
})();
