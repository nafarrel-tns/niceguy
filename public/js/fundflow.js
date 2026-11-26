(function () {
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fmtRp = function (n) { return 'Rp' + Math.round(n).toLocaleString('id-ID'); };
  window.toast = function (type, msg) { window.dispatchEvent(new CustomEvent('toast', { detail: { type: type, msg: msg } })); };

  /* ---------- Komponen Alpine ---------- */
  document.addEventListener('alpine:init', function () {
    Alpine.data('toasts', function (initial) {
      return {
        items: [],
        init: function () {
          var self = this;
          (initial || []).forEach(function (t) { self.add(t.type, t.msg); });
          window.addEventListener('toast', function (e) { self.add(e.detail.type, e.detail.msg); });
        },
        add: function (type, msg) {
          var id = Date.now() + Math.random(), self = this;
          this.items.push({ id: id, type: type, msg: msg });
          setTimeout(function () { self.remove(id); }, 5500);
        },
        remove: function (id) { this.items = this.items.filter(function (i) { return i.id !== id; }); }
      };
    });

    Alpine.data('reportForm', function (init, sectors, existing) {
      init = init || {};
      return {
        title: init.title || '', sector: init.sector || '', vendor: init.vendor || '', amount: init.amount || '',
        file: null, preview: null, fileError: '', existing: existing || null,
        busy: false, progress: 0, errors: init.errors || {}, drag: false, confirm: false,
        get sectorName() { var s = sectors.find(function (x) { return String(x.id) === String(this.sector); }.bind(this)); return s ? s.name : '—'; },
        get amountFmt() { return this.amount ? fmtRp(Number(this.amount)) : '—'; },
        get fileLabel() { return this.file ? this.file.name + ' (' + (this.file.size / 1024 / 1024).toFixed(2) + ' MB)' : (this.existing ? 'Dokumen terunggah sebelumnya' : '—'); },
        pick: function (f) {
          if (!f) return;
          this.fileError = '';
          if (['application/pdf', 'image/jpeg', 'image/png'].indexOf(f.type) < 0) { this.fileError = 'Format harus PDF, JPG, atau PNG.'; return; }
          if (f.size > 5 * 1024 * 1024) { this.fileError = 'Ukuran maksimal 5 MB.'; return; }
          this.file = f; this.preview = f.type.indexOf('image/') === 0 ? URL.createObjectURL(f) : null;
        },
        drop: function (e) { this.drag = false; this.pick(e.dataTransfer.files[0]); },
        remove: function () { this.file = null; this.preview = null; this.progress = 0; this.$refs.input.value = ''; },
        submit: function (form) {
          if (!this.confirm || this.busy) return;
          var self = this; this.busy = true; this.errors = {}; this.progress = 0;
          var fd = new FormData(form); if (this.file) fd.set('receipt', this.file);
          var x = new XMLHttpRequest();
          x.open('POST', form.action);
          x.setRequestHeader('Accept', 'application/json');
          x.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
          x.upload.onprogress = function (e) { if (e.lengthComputable) self.progress = Math.round(e.loaded / e.total * 100); };
          x.onload = function () {
            self.busy = false; var r = {};
            try { r = JSON.parse(x.responseText); } catch (e) {}
            if (x.status >= 200 && x.status < 300 && r.redirect) { window.location.href = r.redirect; }
            else if (x.status === 422) { self.errors = r.errors || {}; toast('error', 'Periksa kembali isian formulir.'); }
            else { toast('error', 'Pengiriman gagal. Silakan coba lagi.'); }
          };
          x.onerror = function () { self.busy = false; toast('error', 'Koneksi bermasalah. Silakan coba lagi.'); };
          x.send(fd);
        }
      };
    });

    Alpine.data('autoFilter', function () {
      return { t: null, go: function (form) { clearTimeout(this.t); this.t = setTimeout(function () { form.requestSubmit(); }, 450); } };
    });

    Alpine.data('evidence', function () {
      return {
        zoom: 1,
        fs: function (el) { if (el.requestFullscreen) el.requestFullscreen(); },
        z: function (d) { this.zoom = Math.min(3, Math.max(0.5, +(this.zoom + d).toFixed(2))); }
      };
    });
  });

  /* ---------- Count-up ---------- */
  function countUp(el) {
    var target = parseFloat(el.dataset.count), kind = el.dataset.format || 'rupiah';
    var out = function (v) {
      if (kind === 'rupiah') return fmtRp(v);
      if (kind === 'pct') return v.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '%';
      return Math.round(v).toLocaleString('id-ID');
    };
    var start = null, dur = 1500;
    function step(ts) {
      if (!start) start = ts;
      var p = Math.min((ts - start) / dur, 1), e = 1 - Math.pow(1 - p, 4);
      el.textContent = out(target * e);
      if (p < 1) requestAnimationFrame(step); else el.textContent = out(target); // nilai akhir = nilai database
    }
    requestAnimationFrame(step);
  }

  function onVisible(els, cb, opts) {
    if (!('IntersectionObserver' in window)) { els.forEach(cb); return; }
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { io.unobserve(e.target); cb(e.target); } });
    }, opts || { threshold: 0.18, rootMargin: '0px 0px -6% 0px' });
    els.forEach(function (el) { io.observe(el); });
  }

  document.addEventListener('DOMContentLoaded', function () {
    /* Reveal otomatis di halaman dasbor/panel dan elemen umum */
    [].forEach.call(document.querySelectorAll('[data-layout="panel"] #main > div > *'), function (el) {
      if (el.classList.contains('grid')) {
        [].forEach.call(el.children, function (c, i) { c.classList.add('rv'); c.style.setProperty('--i', Math.min(i, 10)); });
      } else { el.classList.add('rv'); }
    });
    [].forEach.call(document.querySelectorAll('[data-stagger]'), function (parent) {
      [].forEach.call(parent.children, function (c, i) { c.classList.add('rv'); c.style.setProperty('--i', Math.min(i, 10)); });
    });
    [].forEach.call(document.querySelectorAll('.ledger tbody'), function (tb) {
      [].forEach.call(tb.children, function (tr, i) { tr.classList.add('rv'); tr.style.setProperty('--i', Math.min(i, 10)); });
    });
    var rvs = [].slice.call(document.querySelectorAll('.rv'));
    if (reduce) rvs.forEach(function (el) { el.classList.add('in'); });
    else onVisible(rvs, function (el) { el.classList.add('in'); });

    /* Hero masuk */
    var hero = document.querySelector('[data-hero-root]');
    if (hero) {
      var delay = document.documentElement.classList.contains('intro') ? 1700 : 80;
      setTimeout(function () { hero.classList.add('hero-in'); }, reduce ? 0 : delay);
    }

    /* Count-up & bar */
    var counters = [].slice.call(document.querySelectorAll('[data-count]'));
    if (!reduce) onVisible(counters, countUp, { threshold: 0.4 });
    var bars = [].slice.call(document.querySelectorAll('[data-bar]'));
    bars.forEach(function (b) { b.dataset.w = b.dataset.bar; if (!reduce) b.style.width = '0%'; });
    if (reduce) bars.forEach(function (b) { b.style.width = b.dataset.w + '%'; });
    else onVisible(bars, function (b) { b.style.width = b.dataset.w + '%'; }, { threshold: 0.3 });

    /* Animasi 'in' untuk blok SVG/liquid */
    onVisible([].slice.call(document.querySelectorAll('[data-inview]')), function (el) { el.classList.add('in'); }, { threshold: 0.25 });

    /* Indikator navigasi yang bergeser */
    [].forEach.call(document.querySelectorAll('[data-nav]'), function (nav) {
      var ind = nav.querySelector('[data-ind]'); if (!ind) return;
      var links = [].slice.call(nav.querySelectorAll('a'));
      var active = nav.querySelector('a.active');
      function to(el) { ind.style.left = el.offsetLeft + 'px'; ind.style.width = el.offsetWidth + 'px'; }
      function rest() { nav.classList.remove('hovering'); if (active) { ind.style.opacity = 1; to(active); } else { ind.style.opacity = 0; } }
      links.forEach(function (a) {
        a.addEventListener('mouseenter', function () { nav.classList.add('hovering'); ind.style.opacity = 1; to(a); });
        a.addEventListener('focus', function () { nav.classList.add('hovering'); ind.style.opacity = 1; to(a); });
      });
      nav.addEventListener('mouseleave', rest); nav.addEventListener('focusout', rest);
      rest(); window.addEventListener('resize', rest);
      if (document.fonts && document.fonts.ready) document.fonts.ready.then(rest);
    });

    /* Tilt kartu & kilau kursor (hanya pointer halus) */
    if (!reduce && window.matchMedia('(pointer:fine)').matches) {
      [].forEach.call(document.querySelectorAll('[data-tilt]'), function (el) {
        el.addEventListener('mousemove', function (e) {
          var r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
          el.style.transform = 'perspective(900px) rotateY(' + (x * 7) + 'deg) rotateX(' + (-y * 7) + 'deg) translateY(-4px)';
        });
        el.addEventListener('mouseleave', function () { el.style.transform = ''; });
      });
      [].forEach.call(document.querySelectorAll('.cursor-glow'), function (el) {
        el.addEventListener('mousemove', function (e) {
          var r = el.getBoundingClientRect();
          el.style.setProperty('--mx', (e.clientX - r.left) + 'px'); el.style.setProperty('--my', (e.clientY - r.top) + 'px');
        });
      });
      [].forEach.call(document.querySelectorAll('[data-magnet]'), function (el) {
        el.addEventListener('mousemove', function (e) {
          var r = el.getBoundingClientRect();
          el.style.transform = 'translate(' + ((e.clientX - r.left - r.width / 2) * .18) + 'px,' + ((e.clientY - r.top - r.height / 2) * .28) + 'px)';
        });
        el.addEventListener('mouseleave', function () { el.style.transform = ''; });
      });
    }

    /* GSAP: parallax halus */
    if (window.gsap && window.ScrollTrigger && !reduce) {
      gsap.registerPlugin(ScrollTrigger);
      gsap.utils.toArray('[data-parallax]').forEach(function (el) {
        var amt = parseFloat(el.dataset.parallax) || 8;
        gsap.fromTo(el, { yPercent: amt }, { yPercent: -amt, ease: 'none', scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: 0.6 } });
      });
    }
  });

  /* ---------- Transisi halaman (peningkatan progresif) ---------- */
  document.addEventListener('click', function (e) {
    if (reduce || e.defaultPrevented) return;
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a || a.target || a.hasAttribute('download') || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
    var u; try { u = new URL(a.href, location.href); } catch (err) { return; }
    if (u.origin !== location.origin) return;
    if (u.pathname === location.pathname && u.search === location.search) return; // anchor / halaman yang sama
    if (/\/dokumen$/.test(u.pathname)) return;
    e.preventDefault();
    document.body.classList.add('leaving');
    setTimeout(function () { location.href = u.href; }, 210);
  });
  window.addEventListener('pageshow', function () { document.body.classList.remove('leaving'); });
})();
