/* VITIM — tema de iarnă: ninsoare discretă, ghirlandă sub meniu și panglica spre felicitare.
   Se încarcă doar cât tema e activă. Fără dependențe, fără cookie-uri; alegerea vizitatorului stă în localStorage. */
(function () {
  'use strict';
  var d = document, root = d.documentElement, base = (window.VITIM && window.VITIM.base) || '';
  if (root.classList.contains('season-winter-ready')) return;
  root.classList.add('season-winter', 'season-winter-ready');
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var store = { get: function (k) { try { return localStorage.getItem(k); } catch (e) { return null; } }, set: function (k, v) { try { localStorage.setItem(k, v); } catch (e) {} } };
  var FLAKE = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M12 2v20M3.3 7l17.4 10M20.7 7L3.3 17M12 5.5l-2.2-2M12 5.5l2.2-2M12 18.5l-2.2 2M12 18.5l2.2 2M6.4 8.8l-.6-2.9M6.4 8.8l-2.8.9M17.6 15.2l.6 2.9M17.6 15.2l2.8-.9M17.6 8.8l.6-2.9M17.6 8.8l2.8.9M6.4 15.2l-.6 2.9M6.4 15.2l-2.8-.9"/></svg>';

  // ---------- panglica spre felicitare (se poate închide; nu apare chiar pe pagina felicitării) ----------
  var header = d.querySelector('.site-header');
  if (header && store.get('winter_ribbon') !== 'x' && !/\/craciun\/?$/.test(location.pathname)) {
    var rb = d.createElement('div'); rb.className = 'winter-ribbon';
    // până la Anul Nou duce spre felicitarea de Crăciun; din ianuarie rămâne doar urarea
    var january = new Date().getMonth() === 0;
    rb.innerHTML = FLAKE + '<span>' + (january ? 'La mulți ani de la Echipa VITIM! Un an nou cu sănătate și spor.'
      : 'Sărbători fericite de la Echipa VITIM! <a href="' + base + '/craciun">Deschide felicitarea</a>') + '</span><button type="button" aria-label="Închide">×</button>';
    rb.querySelector('button').addEventListener('click', function () { rb.remove(); store.set('winter_ribbon', 'x'); });
    header.parentNode.insertBefore(rb, header);
  }

  // ---------- ghirlanda de luminițe ----------
  if (header) {
    var row = d.createElement('div'); row.className = 'winter-lights'; row.setAttribute('aria-hidden', 'true');
    var colors = ['#4d82ec', '#ffc94d', '#47d7a0', '#ff5d6c', '#b98cff'], n = 26, html = '';
    for (var i = 0; i < n; i++) {
      var x = (i + 0.5) / n, sag = Math.sin(x * Math.PI) * 9; // firul atârnă puțin la mijloc
      html += '<i style="--x:' + (x * 100).toFixed(2) + '%;--y:' + (sag - 1).toFixed(1) + 'px;--c:' + colors[i % colors.length] + ';--d:' + ((i * 0.37) % 2.6).toFixed(2) + 's"></i>';
    }
    row.innerHTML = html; header.appendChild(row);
  }

  // ---------- ninsoarea ----------
  var cv = d.createElement('canvas'); cv.className = 'winter-snow'; cv.setAttribute('aria-hidden', 'true'); d.body.appendChild(cv);
  var cx = cv.getContext('2d'), W = 0, H = 0, flakes = [], raf = 0, on = store.get('winter_snow') !== 'off', ptr = { x: -999, y: -999 };
  function color() { return root.getAttribute('data-theme') === 'light' ? '120,150,205' : '225,235,255'; }
  function flake(top) { return { x: Math.random() * W, y: top ? -6 : Math.random() * H, r: 0.7 + Math.random() * 2, vy: 0.3 + Math.random() * 0.8, ph: Math.random() * 6.3, a: 0.25 + Math.random() * 0.55, vx: 0 }; }
  function size() {
    var dpr = Math.min(window.devicePixelRatio || 1, 2); W = window.innerWidth; H = window.innerHeight;
    cv.width = W * dpr; cv.height = H * dpr; cx.setTransform(dpr, 0, 0, dpr, 0, 0);
    var want = reduce ? 0 : Math.round(Math.min(90, W * H / 16000));
    while (flakes.length < want) flakes.push(flake(false));
    flakes.length = want;
  }
  function frame(t) {
    raf = requestAnimationFrame(frame);
    cx.clearRect(0, 0, W, H);
    var c = color();
    for (var i = 0; i < flakes.length; i++) {
      var f = flakes[i], dx = f.x - ptr.x, dy = f.y - ptr.y, d2 = dx * dx + dy * dy;
      if (d2 < 9000) { var k = (1 - d2 / 9000) * 0.8, dist = Math.sqrt(d2) || 1; f.vx += dx / dist * k; f.y += dy / dist * k; }
      f.vx *= 0.94; f.x += f.vx + Math.sin(t / 1500 + f.ph) * 0.35; f.y += f.vy;
      if (f.y > H + 6 || f.x < -12 || f.x > W + 12) flakes[i] = flake(true);
      cx.fillStyle = 'rgba(' + c + ',' + f.a + ')'; cx.beginPath(); cx.arc(f.x, f.y, f.r, 0, 6.283); cx.fill();
    }
  }
  function start() { if (!raf && on && !d.hidden && flakes.length) raf = requestAnimationFrame(frame); }
  function stop() { if (raf) { cancelAnimationFrame(raf); raf = 0; } cx.clearRect(0, 0, W, H); }
  size(); root.classList.toggle('winter-off', !on); start();
  window.addEventListener('resize', size);
  d.addEventListener('visibilitychange', function () { if (d.hidden) stop(); else start(); });
  window.addEventListener('pointermove', function (e) { ptr.x = e.clientX; ptr.y = e.clientY; }, { passive: true });
  window.addEventListener('pointerleave', function () { ptr.x = ptr.y = -999; });

  // ---------- butonul de oprire ----------
  if (!reduce) {
    var tg = d.createElement('button'); tg.type = 'button'; tg.className = 'winter-toggle'; tg.innerHTML = FLAKE;
    function label() { var s = on ? 'Oprește ninsoarea' : 'Pornește ninsoarea'; tg.setAttribute('aria-label', s); tg.title = s; tg.setAttribute('aria-pressed', on ? 'true' : 'false'); }
    label();
    tg.addEventListener('click', function () { on = !on; store.set('winter_snow', on ? 'on' : 'off'); root.classList.toggle('winter-off', !on); label(); if (on) start(); else stop(); });
    d.body.appendChild(tg);
  }
})();
