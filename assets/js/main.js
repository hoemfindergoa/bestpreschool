/* Best Preschool and Daycare — interactions & animations */
(function () {
  'use strict';
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  /* ---------- header / nav ---------- */
  const header = $('#siteHeader');
  const toTop = $('#toTop');
  const onScroll = () => {
    const y = window.scrollY;
    header && header.classList.toggle('scrolled', y > 40);
    toTop && toTop.classList.toggle('show', y > 600);
  };
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
  toTop && toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  const burger = $('#burger'), nav = $('#mainNav');
  burger && burger.addEventListener('click', () => { burger.classList.toggle('open'); nav.classList.toggle('open'); });
  /* a menu item that points to a section (Our Partners) is marked while that section is open */
  const tops = $$('.main-nav > a, .dd > a'), was = tops.filter(a => a.classList.contains('active'));
  const markTop = () => {
    const hit = location.hash && tops.find(a => a.hash === location.hash && a.pathname === location.pathname);
    tops.forEach(a => a.classList.toggle('active', hit ? a === hit : was.includes(a)));
  };
  markTop(); window.addEventListener('hashchange', markTop);
  tops.filter(a => a.hash).forEach(a => a.addEventListener('click', () => { burger && burger.classList.remove('open'); nav.classList.remove('open'); }));
  $$('.dd > a').forEach(a => a.addEventListener('click', e => {
    if (window.innerWidth <= 960) { e.preventDefault(); a.parentElement.classList.toggle('open'); }
  }));

  /* ---------- dark / light theme switch ---------- */
  const root = document.documentElement, tt = $('#themeToggle');
  const setTheme = t => {
    root.classList.add('theme-anim');
    root.setAttribute('data-theme', t);
    try { localStorage.setItem('bp-theme', t); } catch (e) {}
    const m = $('meta[name="theme-color"]'); m && m.setAttribute('content', t === 'dark' ? '#0d1233' : '#ffffff');
    tt && tt.setAttribute('aria-pressed', t === 'dark');
    setTimeout(() => root.classList.remove('theme-anim'), 500);
  };
  tt && tt.addEventListener('click', () => setTheme(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark'));
  tt && tt.setAttribute('aria-pressed', root.getAttribute('data-theme') === 'dark');

  /* ---------- reveal on scroll ---------- */
  const io = new IntersectionObserver(entries => entries.forEach(en => {
    if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
  }), { threshold: .14 });
  $$('.reveal, .reveal-pop').forEach((el, i) => { el.style.transitionDelay = (el.dataset.delay || 0) + 'ms'; io.observe(el); });

  /* ---------- counters ---------- */
  const cio = new IntersectionObserver(entries => entries.forEach(en => {
    if (!en.isIntersecting) return;
    const el = en.target, to = +el.dataset.count, suf = el.dataset.suffix || '';
    const t0 = performance.now(), dur = 1600;
    const tick = t => { const p = Math.min(1, (t - t0) / dur); el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))) + suf; if (p < 1) requestAnimationFrame(tick); };
    requestAnimationFrame(tick); cio.unobserve(el);
  }), { threshold: .5 });
  $$('[data-count]').forEach(el => cio.observe(el));

  /* ---------- FAQ ---------- */
  $$('.faq-q').forEach(q => q.addEventListener('click', () => {
    const f = q.parentElement, a = f.querySelector('.faq-a'), open = f.classList.toggle('open');
    a.style.maxHeight = open ? a.scrollHeight + 'px' : 0;
  }));

  /* ---------- hero balloons ---------- */
  const balloonBox = $('.hero-balloons');
  if (balloonBox && !reduce) {
    const colors = ['#ff4d8d', '#ffd21f', '#3b5bdb', '#22b07d', '#9775fa', '#ff6b4a'];
    for (let i = 0; i < 9; i++) {
      const b = document.createElement('span');
      b.className = 'balloon';
      b.style.left = (Math.random() * 96) + '%';
      b.style.background = colors[i % colors.length];
      b.style.animationDuration = (14 + Math.random() * 12) + 's';
      b.style.animationDelay = (-Math.random() * 20) + 's';
      b.style.transform = 'scale(' + (.6 + Math.random() * .6) + ')';
      balloonBox.appendChild(b);
    }
  }

  /* ---------- flying bees ---------- */
  const layer = $('#bee-layer');
  if (layer && !reduce) {
    const beeMarkup = (w) => `<svg class="bee-svg" width="${w}" viewBox="0 0 64 52"><g class="wing wing-l"><ellipse cx="24" cy="12" rx="10" ry="13" fill="#e8f6ff" stroke="#1d2a6b" stroke-width="2"/></g><g class="wing wing-r"><ellipse cx="38" cy="11" rx="9" ry="12" fill="#e8f6ff" stroke="#1d2a6b" stroke-width="2"/></g><path d="M8 32 L1 33 L8 36Z" fill="#1d2a6b"/><ellipse cx="30" cy="32" rx="22" ry="15" fill="#ffd21f" stroke="#1d2a6b" stroke-width="2.5"/><path d="M22 18.5 Q19 32 22 45.5" stroke="#1d2a6b" stroke-width="6" fill="none"/><path d="M33 17.2 Q30 32 33 46.8" stroke="#1d2a6b" stroke-width="6" fill="none"/><circle cx="50" cy="29" r="10" fill="#ffd21f" stroke="#1d2a6b" stroke-width="2.5"/><circle cx="53" cy="27" r="2.6" fill="#1d2a6b"/><circle cx="54" cy="33" r="2" fill="#ff8fab"/><path d="M48 34 Q51 37 55 35" stroke="#1d2a6b" stroke-width="1.6" fill="none"/><path d="M47 20 Q46 12 42 9" stroke="#1d2a6b" stroke-width="2" fill="none"/><circle cx="42" cy="9" r="2.4" fill="#1d2a6b"/><path d="M53 20 Q56 12 60 10" stroke="#1d2a6b" stroke-width="2" fill="none"/><circle cx="60" cy="10" r="2.4" fill="#1d2a6b"/></svg>`;
    const count = window.innerWidth < 700 ? 0 : 3;
    const bees = [];
    let mouse = null, mouseT = 0;
    window.addEventListener('mousemove', e => { mouse = { x: e.clientX, y: e.clientY }; mouseT = performance.now(); }, { passive: true });

    for (let i = 0; i < count; i++) {
      const el = document.createElement('div');
      el.className = 'flybee';
      const size = 34 + Math.random() * 18;
      el.innerHTML = beeMarkup(size);
      layer.appendChild(el);
      const W = window.innerWidth, H = window.innerHeight;
      bees.push({ el, x: i % 2 ? W - 60 : 10, y: Math.random() * H, vx: 0, vy: 0, tx: i % 2 ? W - 70 : 20, ty: Math.random() * H,
                  speed: .8 + Math.random() * .7, t: Math.random() * 100, size, follower: false, trail: 0 });
    }
    const pick = b => { const side = Math.max(20, window.innerWidth * .06); if (b.left === undefined) b.left = b.x < window.innerWidth / 2; b.tx = b.left ? Math.random() * side : window.innerWidth - 50 - Math.random() * side; b.ty = 60 + Math.random() * (window.innerHeight - 120); };
    let last = performance.now();
    const loop = now => {
      const dt = Math.min(40, now - last) / 16.67; last = now;
      bees.forEach(b => {
        b.t += .05 * dt;
        let tx = b.tx, ty = b.ty;
        if (b.follower && mouse && now - mouseT < 2500) { tx = mouse.x - 60; ty = mouse.y - 40; }
        const dx = tx - b.x, dy = ty - b.y, d = Math.hypot(dx, dy);
        if (d < 30 && !(b.follower && mouse && now - mouseT < 2500)) pick(b);
        const ax = dx / (d || 1) * .12 * b.speed, ay = dy / (d || 1) * .12 * b.speed;
        b.vx = (b.vx + ax * dt) * .97; b.vy = (b.vy + ay * dt) * .97;
        const sp = Math.hypot(b.vx, b.vy), max = 3.2 * b.speed;
        if (sp > max) { b.vx *= max / sp; b.vy *= max / sp; }
        b.x += b.vx * dt; b.y += (b.vy + Math.sin(b.t * 2) * .9) * dt;
        const flip = b.vx < 0 ? -1 : 1;
        const tilt = Math.max(-18, Math.min(18, b.vy * 5));
        b.el.style.transform = `translate(${b.x}px,${b.y}px) scaleX(${flip}) rotate(${tilt * flip}deg)`;
        b.trail += dt;
        if (b.trail > 9 && sp > 1.2) {
          b.trail = 0;
          const dot = document.createElement('span');
          dot.className = 'bee-trail';
          dot.style.left = (b.x + (flip > 0 ? 4 : b.size - 8)) + 'px';
          dot.style.top = (b.y + b.size * .55) + 'px';
          layer.appendChild(dot);
          setTimeout(() => dot.remove(), 1000);
        }
      });
      requestAnimationFrame(loop);
    };
    requestAnimationFrame(loop);
    document.addEventListener('visibilitychange', () => { last = performance.now(); });
  }

  /* ---------- modals ---------- */
  let lastFocus = null;
  const openModal = id => {
    const m = document.getElementById(id); if (!m) return;
    $$('.modal.show').forEach(x => x.classList.remove('show'));
    lastFocus = document.activeElement;
    m.classList.add('show'); m.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-open');
    burger && burger.classList.remove('open'); nav && nav.classList.remove('open');
    setTimeout(() => { const f = m.querySelector('input:not([type=hidden]):not([type=radio]):not(.hp), select'); f && f.focus({ preventScroll: true }); }, 350);
  };
  const closeModal = m => {
    m.classList.remove('show'); m.setAttribute('aria-hidden', 'true');
    if (!$('.modal.show')) document.body.classList.remove('modal-open');
    lastFocus && lastFocus.focus && lastFocus.focus({ preventScroll: true });
  };
  document.addEventListener('click', e => {
    const op = e.target.closest('[data-open]');
    if (op) {
      e.preventDefault();
      const id = op.dataset.open;
      openModal(id);
    }
    const cl = e.target.closest('[data-close]');
    if (cl) closeModal(cl.closest('.modal'));
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') $$('.modal.show').forEach(closeModal); });

  /* ---------- admissions page: search inside the two lists ---------- */
  $$('[data-locgrid]').forEach(wrap => {
    const ss = $('[data-f="state"]', wrap), sq = $('[data-f="q"]', wrap), none = $('[data-empty]', wrap), res = $('[data-results]', wrap);
    if (!ss || !sq) return; // a state's own page has no search
    const first = 'first' in wrap.dataset;
    const apply = () => {
      const q = sq.value.trim().toLowerCase(); let all = 0;
      $$('[data-group]', wrap).forEach(g => {
        let n = 0;
        $$('.lcard', g).forEach(c => {
          const ok = (ss.value === 'all' || c.dataset.state === ss.value) && (!q || c.dataset.search.includes(q));
          c.style.display = ok ? '' : 'none'; if (ok) { n++; c.classList.add('in'); }
        });
        $('.lg-num', g).textContent = n; g.hidden = !n; all += n;
      });
      const idle = first && !q && ss.value === 'all';
      res.hidden = idle; none.hidden = idle || all > 0;
    };
    ss.addEventListener('change', () => {
      if (!first || ss.value === 'all') return apply();
      const u = new URL(location.href); u.searchParams.set('state', ss.value); location.href = u.pathname + u.search;
    });
    sq.addEventListener('input', apply); apply();
  });

  /* ---------- photos & videos: tabs + full-screen viewer ---------- */
  $$('[data-gallery]').forEach(w => {
    const tabs = $$('[data-g]', w);
    tabs.forEach(t => t.addEventListener('click', () => {
      tabs.forEach(x => x.classList.toggle('on', x === t));
      $$('.g-tile', w).forEach(i => { i.hidden = t.dataset.g !== 'all' && i.dataset.kind !== t.dataset.g; });
    }));
    w.addEventListener('click', e => { const t = e.target.closest('.g-tile'); if (t) viewer($$('.g-tile', w).filter(x => !x.hidden), t); });
  });
  function viewer(items, cur) {
    let n = items.indexOf(cur);
    const box = document.createElement('div');
    box.className = 'viewer'; box.setAttribute('role', 'dialog'); box.setAttribute('aria-modal', 'true'); box.setAttribute('aria-label', 'Photos and videos');
    box.innerHTML = '<button class="v-x" aria-label="Close">×</button><button class="v-nav v-prev" aria-label="Previous">‹</button><figure><div class="v-stage"></div><figcaption></figcaption></figure><button class="v-nav v-next" aria-label="Next">›</button>';
    const show = () => {
      const t = items[n], st = $('.v-stage', box); let el; st.innerHTML = '';
      if (t.dataset.type === 'yt') { el = document.createElement('iframe'); el.src = 'https://www.youtube-nocookie.com/embed/' + t.dataset.src + '?autoplay=1&rel=0'; el.allow = 'autoplay; encrypted-media; fullscreen'; el.allowFullscreen = true; el.title = t.dataset.title || 'Video'; }
      else if (t.dataset.type === 'file') { el = document.createElement('video'); el.src = t.dataset.src; el.controls = true; el.autoplay = true; el.playsInline = true; }
      else { el = document.createElement('img'); el.src = t.dataset.src; el.alt = t.dataset.title || ''; }
      st.appendChild(el); $('figcaption', box).textContent = t.dataset.title || '';
    };
    const go = d => { n = (n + d + items.length) % items.length; show(); };
    const close = () => { box.remove(); document.removeEventListener('keydown', key); document.body.classList.remove('modal-open'); cur.focus({ preventScroll: true }); };
    const key = e => { if (e.key === 'Escape') close(); if (e.key === 'ArrowRight') go(1); if (e.key === 'ArrowLeft') go(-1); };
    box.addEventListener('click', e => { if (e.target.closest('.v-x') || e.target === box) close(); else if (e.target.closest('.v-prev')) go(-1); else if (e.target.closest('.v-next')) go(1); });
    if (items.length < 2) $$('.v-nav', box).forEach(b => b.remove());
    document.addEventListener('keydown', key); document.body.classList.add('modal-open'); document.body.appendChild(box); show(); $('.v-x', box).focus();
  }

  /* ---------- franchise: brand card selects the brand in the form ---------- */
  $$('[data-brand-pick]').forEach(b => b.addEventListener('click', e => {
    const box = $('#apply'), r = box && $(`input[name=brand][value="${b.dataset.brandPick}"]`, box); if (!r) return;
    e.preventDefault(); r.checked = true;
    box.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
  }));

  /* ---------- AJAX forms ---------- */
  function confetti() {
    if (reduce) return;
    const colors = ['#ff4d8d', '#ffd21f', '#3b5bdb', '#22b07d', '#9775fa', '#ff6b4a'];
    for (let i = 0; i < 90; i++) {
      const c = document.createElement('i');
      c.className = 'confetti';
      c.style.left = Math.random() * 100 + 'vw';
      c.style.background = colors[i % colors.length];
      c.style.animationDuration = (2 + Math.random() * 2.5) + 's';
      c.style.animationDelay = (Math.random() * .6) + 's';
      c.style.borderRadius = Math.random() > .5 ? '50%' : '2px';
      document.body.appendChild(c);
      setTimeout(() => c.remove(), 5500);
    }
  }
  $$('.ajax-form').forEach(form => {
    form.addEventListener('submit', async e => {
      e.preventDefault();
      if (!form.reportValidity()) return;
      const btn = $('button[type=submit]', form), txt = btn.innerHTML;
      let msg = $('.form-msg', form);
      if (!msg) { msg = document.createElement('div'); msg.className = 'form-msg'; form.appendChild(msg); }
      msg.className = 'form-msg';
      btn.disabled = true; btn.innerHTML = '<span class="spinner"></span> Sending…';
      const fd = new FormData(form);
      fd.append('type', form.dataset.type); fd.append('csrf', window.CSRF);
      try {
        const res = await fetch('api/submit.php', { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();
        if (!data.ok) throw new Error(data.message || 'Something went wrong');
        form.reset();
        const m = form.closest('.modal'); m && closeModal(m);
        $('#successMsg').textContent = data.message;
        openModal('successModal'); confetti();
      } catch (err) {
        msg.textContent = '⚠️ ' + (err.message || 'Could not send. Please try again.');
        msg.className = 'form-msg err';
      } finally { btn.disabled = false; btn.innerHTML = txt; }
    });
  });

  /* auto-open popups via URL: ?apply=admission | ?apply=franchise */
  const ap = new URLSearchParams(location.search).get('apply');
  if (ap === 'admission') location.replace('admissions.php');
  if (ap === 'franchise') openModal('franchiseModal');
})();
