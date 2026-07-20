/* ALPHATEC TecReg — front-end interactions
   scroll reveals · stat count-up · ambient knowledge-graph canvas · request modals */
(function () {
  'use strict';
  var root = document.documentElement;
  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---- nav scrolled state ---- */
  var nav = document.getElementById('nav');
  if (nav) {
    var onScroll = function () { nav.classList.toggle('scrolled', window.scrollY > 20); };
    addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ---- reveal on scroll ---- */
  var reveals = document.querySelectorAll('.reveal');
  if (reveals.length) {
    if ('IntersectionObserver' in window && !reduce) {
      var io = new IntersectionObserver(function (es) {
        es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
      }, { threshold: 0.12 });
      reveals.forEach(function (el) { io.observe(el); });
    } else {
      reveals.forEach(function (el) { el.classList.add('in'); });
    }
  }

  /* ---- request modals (demo, session, sales) ---- */
  root.classList.add('has-js');
  function initModal(id) {
    var modal = document.getElementById(id);
    if (!modal) return;
    var hash = '#' + id;
    var lastFocus = null;
    var isTarget = function () { return location.hash === hash; };
    var openModal = function () {
      if (modal.classList.contains('is-open')) return;
      lastFocus = document.activeElement;
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('modal-open');
      var f = modal.querySelector('form input:not([tabindex="-1"])') || modal.querySelector('.modal__close');
      if (f) setTimeout(function () { try { f.focus(); } catch (e) {} }, 50);
    };
    var closeModal = function () {
      if (!modal.classList.contains('is-open')) return;
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('modal-open');
      if (isTarget()) history.replaceState(null, '', location.pathname + location.search);
      if (lastFocus && lastFocus.focus) { try { lastFocus.focus(); } catch (e) {} }
    };
    addEventListener('hashchange', function () { if (isTarget()) { openModal(); } else { closeModal(); } });
    Array.prototype.forEach.call(modal.querySelectorAll('.modal__backdrop, .modal__close'), function (el) {
      el.addEventListener('click', function (e) { e.preventDefault(); closeModal(); });
    });
    addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
    modal.addEventListener('keydown', function (e) {
      if (e.key !== 'Tab' || !modal.classList.contains('is-open')) return;
      var f = Array.prototype.filter.call(
        modal.querySelectorAll('a[href], button, input:not([type="hidden"]), select, textarea, [tabindex]:not([tabindex="-1"])'),
        function (x) { return x.offsetParent !== null && x.getAttribute('tabindex') !== '-1'; }
      );
      if (!f.length) return;
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });
    if (isTarget()) { openModal(); }   // opened via hash on load (e.g. after form submit)
  }
  initModal('demo');
  initModal('session');
  initModal('sales');

  /* ---- count-up stats ---- */
  function countUp(el) {
    var target = parseFloat(el.getAttribute('data-count'));
    var suffix = el.getAttribute('data-suffix') || '';
    var isFloat = target % 1 !== 0;
    if (reduce) { el.textContent = (isFloat ? target.toFixed(1) : target.toLocaleString()) + suffix; return; }
    var start = null, dur = 1400;
    function step(ts) {
      if (!start) start = ts;
      var p = Math.min((ts - start) / dur, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      var val = target * eased;
      el.textContent = (isFloat ? val.toFixed(1) : Math.round(val).toLocaleString()) + suffix;
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  var counters = document.querySelectorAll('[data-count]');
  if (counters.length) {
    if ('IntersectionObserver' in window) {
      var sio = new IntersectionObserver(function (es) {
        es.forEach(function (e) { if (e.isIntersecting) { countUp(e.target); sio.unobserve(e.target); } });
      }, { threshold: 0.5 });
      counters.forEach(function (el) { sio.observe(el); });
    } else {
      counters.forEach(countUp);
    }
  }

  /* ---- ambient knowledge-graph canvas ---- */
  var c = document.getElementById('graph');
  if (c && c.getContext) {
    var ctx = c.getContext('2d');
    var DPR = Math.min(window.devicePixelRatio || 1, 2), W, H, nodes = [], raf;
    var stopped = reduce;
    function size() {
      W = c.clientWidth; H = c.clientHeight;
      c.width = W * DPR; c.height = H * DPR; ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
    }
    function init() {
      size();
      var n = Math.round(Math.min(W, 900) / 22);
      nodes = [];
      for (var i = 0; i < n; i++) {
        nodes.push({ x: Math.random() * W, y: Math.random() * H, vx: (Math.random() - 0.5) * 0.18, vy: (Math.random() - 0.5) * 0.18, r: Math.random() * 1.6 + 0.6 });
      }
    }
    function accent() { return getComputedStyle(root).getPropertyValue('--red').trim() || '#7170ff'; }
    function draw() {
      ctx.clearRect(0, 0, W, H);
      var a = accent();
      for (var i = 0; i < nodes.length; i++) {
        var p = nodes[i];
        p.x += p.vx; p.y += p.vy;
        if (p.x < 0 || p.x > W) p.vx *= -1;
        if (p.y < 0 || p.y > H) p.vy *= -1;
        for (var j = i + 1; j < nodes.length; j++) {
          var q = nodes[j], dx = p.x - q.x, dy = p.y - q.y, d = Math.hypot(dx, dy);
          if (d < 130) {
            ctx.globalAlpha = (1 - d / 130) * 0.16;
            ctx.strokeStyle = j % 5 === 0 ? a : '#6b7280';
            ctx.lineWidth = 1;
            ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(q.x, q.y); ctx.stroke();
          }
        }
      }
      for (var k = 0; k < nodes.length; k++) {
        var m = nodes[k];
        ctx.globalAlpha = 0.5; ctx.fillStyle = k % 6 === 0 ? a : '#8a9099';
        ctx.beginPath(); ctx.arc(m.x, m.y, m.r, 0, 7); ctx.fill();
      }
      ctx.globalAlpha = 1;
      if (!stopped) raf = requestAnimationFrame(draw);
    }
    init(); draw();
    addEventListener('resize', function () { if (raf) cancelAnimationFrame(raf); init(); draw(); });
  }

  /* ---- coverflow card carousel (arrows + centered focus) ---- */
  Array.prototype.forEach.call(document.querySelectorAll('.card-carousel'), function (car) {
    var track = car.querySelector('.card-track');
    if (!track) return;
    var cards = Array.prototype.slice.call(track.querySelectorAll('.card'));
    if (!cards.length) return;
    function activeIndex() {
      var t = track.getBoundingClientRect(), mid = t.left + t.width / 2, best = 0, bd = Infinity;
      cards.forEach(function (c, i) { var r = c.getBoundingClientRect(); var d = Math.abs(r.left + r.width / 2 - mid); if (d < bd) { bd = d; best = i; } });
      return best;
    }
    function paint() { var a = activeIndex(); cards.forEach(function (c, i) { c.classList.toggle('is-active', i === a); }); return a; }
    function center(card, smooth) {
      var t = track.getBoundingClientRect(), r = card.getBoundingClientRect();
      track.scrollBy({ left: (r.left + r.width / 2) - (t.left + t.width / 2), behavior: smooth ? 'smooth' : 'auto' });
    }
    var rid;
    var onScrollC = function () { if (rid) cancelAnimationFrame(rid); rid = requestAnimationFrame(paint); };
    track.addEventListener('scroll', onScrollC, { passive: true });
    addEventListener('resize', onScrollC, { passive: true });
    Array.prototype.forEach.call(car.querySelectorAll('.car-arrow'), function (btn) {
      btn.addEventListener('click', function () {
        var dir = parseInt(btn.getAttribute('data-dir'), 10) || 1;
        var i = Math.max(0, Math.min(cards.length - 1, paint() + dir));
        center(cards[i], true);
      });
    });
    center(cards[Math.floor(cards.length / 2)], false);
    paint();
  });
})();
