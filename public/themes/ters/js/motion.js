/* الحركة المشتركة: تفكيك الطقم، الحزام، السيارة، المستودع، رقم الهيكل، طيران القطعة للسلة */
(() => {
const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
const calm = matchMedia('(prefers-reduced-motion:reduce)').matches, wide = matchMedia('(min-width:981px)');
const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v)), span = (p, a, b) => clamp((p - a) / (b - a));
const ease = t => t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2, mix = (a, b, t) => a + (b - a) * t;
const setBar = () => document.documentElement.style.setProperty('--bar', $('.top') ? $('.top').offsetHeight + 'px' : '0px'); setBar(); addEventListener('resize', setBar);
const scenes = [];
const progress = el => { const r = el.getBoundingClientRect(); return clamp((bar() - r.top) / Math.max(1, r.height - innerHeight + bar())); };
const head = $('.top'), bar = () => head ? head.offsetHeight : 0;

/* 1. الطقم: كل قيمة [x, y, scale, rotate, opacity]، والإحداثيات نسبة من المسرح */
const kit = $('.kit');
if (kit && !calm) {
  kit.classList.add('live', 'go');
  const stage = $('.stage', kit), wipe = $('.wipe', kit), lead = $('.lead', kit), kt = $('.kt', kit);
  const Z = { wheel: 5, caliper: 4, pads: 3, disc: 2, coilover: 1 };
  const A = { wheel: [0, 0, 1, 0, 1], disc: [.02, -.01, .58, 0, 1], pads: [.03, 0, .2, 0, 0], caliper: [-.05, -.02, .3, 0, 1], coilover: [.1, -.06, .6, 0, 0] };
  const B = { wheel: [-.37, .03, .52, -6, 1], disc: [-.185, .015, .47, 0, 1], pads: [.005, 0, .42, 0, 1], caliper: [.185, -.015, .43, 5, 1], coilover: [.36, -.03, .47, 6, 1] };
  const M = { wheel: [-.24, -.29, .56, -6, 1], disc: [.24, -.135, .5, 0, 1], pads: [-.24, .02, .5, 0, 1], caliper: [.24, .175, .47, 5, 1], coilover: [-.24, .33, .56, 8, 1] };
  const parts = $$('.part', kit).map((el, i) => ({ k: el.dataset.k, i, img: $('img', el), tag: $('.tag', el) })).filter(p => A[p.k]);
  let W, H, S, mx = 0, my = 0, cx = 0, cy = 0;
  const size = () => {
    W = stage.clientWidth; H = stage.clientHeight; const d = wide.matches;
    S = d ? Math.min(H * .84, W * .47) : Math.min(W * .84, H * .5);
    kit.style.setProperty('--W', S + 'px');
    parts.forEach(p => { p.img.style.zIndex = Z[p.k]; const b = (d ? B : M)[p.k];
      p.tag.style.left = (d ? 50 + b[0] * 100 : (b[0] < 0 ? 54 : 4)) + '%'; p.tag.style.top = (d ? 74 : 50 + b[1] * 100 + 3) + '%'; });
  };
  size(); addEventListener('resize', size);
  if (matchMedia('(hover:hover)').matches) stage.addEventListener('pointermove', e => { mx = e.clientX / W - .5; my = e.clientY / H - .5; });
  const t0 = performance.now();
  scenes.push({ el: kit, cur: 0, alive: true, draw(p) {
    const d = wide.matches, ox = d ? -.23 : 0, oy = d ? 0 : .2, inn = ease(clamp((performance.now() - t0) / 1100));
    cx += (mx - cx) * .06; cy += (my - cy) * .06;
    parts.forEach(q => {
      const a = A[q.k], b = (d ? B : M)[q.k], t = ease(span(p, .03 + q.i * .025, .37 + q.i * .03)), depth = (6 - Z[q.k]) * 5 * t + 8;
      const x = mix((ox + a[0] * S / W) * W, b[0] * W, t) - (1 - inn) * W * .7 * (1 - t) + cx * depth, y = mix(oy * H + a[1] * S, b[1] * H + (d ? -.02 * H : .035 * H), t) + cy * depth - Math.sin(t * Math.PI) * H * .05;
      q.img.style.transform = `translate3d(${x.toFixed(1)}px,${y.toFixed(1)}px,0) rotate(${(mix(a[3], b[3], t) - (1 - inn) * 25).toFixed(2)}deg) scale(${mix(a[2], b[2], t).toFixed(4)})`;
      q.img.style.opacity = mix(a[4], b[4], clamp(t * 4));
      const l = span(p, .44 + q.i * .035, .54 + q.i * .035); q.tag.style.opacity = l; q.tag.style.transform = `translateY(${(1 - ease(l)) * 26}px)`; q.tag.classList.toggle('in', l > .02);
    });
    const w = ease(span(p, .07, .38)); wipe.style.clipPath = `circle(${(w * 125).toFixed(1)}% at ${(50 + ox * 100).toFixed(1)}% ${50 + oy * 100}%)`;
    const h = span(p, .03, .16); lead.style.opacity = 1 - h; lead.style.transform = `translateY(${-h * 80}px)`; lead.style.visibility = h >= 1 ? 'hidden' : '';
    const k = span(p, .42, .54); kt.style.opacity = k; kt.style.transform = `translateY(${(1 - ease(k)) * -30}px)`; kt.classList.toggle('in', k > .02);
  } });
}

/* 2. الحزام: يتسارع مع سرعة التمرير */
const belt = $('.belt ul');
if (belt && !calm) {
  const n = belt.children.length, w0 = belt.scrollWidth, copies = Math.ceil(innerWidth * 2 / w0) + 1;
  const src = [...belt.children]; for (let i = 0; i < copies; i++) src.forEach(c => { const x = c.cloneNode(true); x.setAttribute('aria-hidden', 'true'); $$('a', x).forEach(a => { a.tabIndex = -1; }); belt.append(x); });
  let x = 0, last = scrollY, v = 0, stop = false;
  belt.addEventListener('pointerenter', () => { stop = true; }); belt.addEventListener('pointerleave', () => { stop = false; });
  scenes.push({ el: belt.parentElement, alive: true, tick() { const dy = scrollY - last; last = scrollY; v += (dy * .55 - v) * .1; x += (stop ? 0 : 1.1) + v; const L = belt.children[n].offsetLeft - belt.children[0].offsetLeft; x = ((x % L) + L) % L; belt.style.transform = `translate3d(${-(L - x)}px,0,0) skewX(${clamp(v * -.35, -8, 8)}deg)`; } });
}

/* 3. السيارة تقترب مع التمرير */
const fit = $('.fit');
if (fit && !calm) scenes.push({ el: fit, draw() { const r = fit.getBoundingClientRect(), t = clamp(1 - r.top / innerHeight); $('.car', fit).style.transform = `scale(${mix(1.28, 1, ease(t)).toFixed(4)})`; } });

/* 4. المستودع يتفتح ثم يدخل اللوح الأحمر */
const ware = $('.ware');
if (ware && !calm) {
  ware.classList.add('live'); const f = $('figure', ware), pn = $('.panel', ware);
  scenes.push({ el: ware, cur: 0, draw(p) {
    if (!wide.matches) { f.style.clipPath = pn.style.transform = ''; return; }
    const r = ware.getBoundingClientRect(), pre = clamp(1 - r.top / innerHeight), a = ease(clamp(pre * .45 + span(p, 0, .4) * .55)), b = ease(span(p, .42, .72));
    f.style.clipPath = `inset(${mix(26, 0, a)}% ${mix(34, 0, a)}% round ${mix(12, 0, a)}px)`; $('img', f).style.transform = `scale(${mix(1.3, 1, a)}) translateX(${-b * 9}%)`; pn.style.transform = `translateX(${(1 - b) * 101}%)`;
  } });
}

/* حلقة واحدة لكل المشاهد، وتشتغل للظاهر منها بس */
if (scenes.length) {
  const io = new IntersectionObserver(es => es.forEach(e => { scenes.find(s => s.el === e.target).vis = e.isIntersecting; }), { rootMargin: '20%' });
  scenes.forEach(s => { io.observe(s.el); if (s.draw) s.draw(0); });
  (function loop() { scenes.forEach(s => { if (!s.vis) return; if (s.tick) return s.tick(); const t = 'cur' in s ? progress(s.el) : 0; if ('cur' in s) s.cur += (t - s.cur) * .14; s.draw(s.cur); }); requestAnimationFrame(loop); })();
}

/* 5. نزول المنتجات */
const drop = els => { if (calm) return; const io = new IntersectionObserver(es => es.filter(e => e.isIntersecting).forEach((e, i) => { e.target.style.animationDelay = i * 80 + 'ms'; e.target.classList.add('in'); io.unobserve(e.target); }), { rootMargin: '0px 0px -8%' }); els.forEach(e => io.observe(e)); };
$$('ul.products').forEach(u => { if (!calm) u.classList.add('drop'); drop($$('.card', u)); });

/* 6. طيران القطعة للسلة */
const fly = img => {
  const bag = $('.bag'); if (!img || !bag) return; const done = () => { bag.classList.remove('bump'); void bag.offsetWidth; bag.classList.add('bump'); };
  if (calm) return done();
  const a = img.getBoundingClientRect(), b = bag.getBoundingClientRect(), c = document.createElement('img'), s = Math.min(a.width, 320);
  c.src = img.currentSrc || img.src; c.alt = ''; c.className = 'fly'; c.width = c.height = s; (img.closest('dialog') || document.body).append(c);
  const x0 = a.left + a.width / 2 - s / 2, y0 = a.top + a.height / 2 - s / 2, x1 = b.left + b.width / 2 - s / 2, y1 = b.top + b.height / 2 - s / 2, k = [];
  for (let i = 0; i <= 20; i++) { const t = i / 20, u = 1 - t, yc = Math.min(y0, y1) - 90; k.push({ transform: `translate(${mix(x0, x1, t)}px,${u * u * y0 + 2 * u * t * yc + t * t * y1}px) rotate(${t * -220}deg) scale(${mix(1, .1, t)})`, opacity: t > .9 ? .3 : 1 }); }
  c.animate(k, { duration: 850, easing: 'cubic-bezier(.45,.05,.55,.95)' }).onfinish = () => { c.remove(); done(); };
};

/* 7. اختيار السيارة */
const form = $('.fit form');
if (form) {
  const [mk, md, yr] = $$('select', form), data = JSON.parse($('#cars').textContent), said = $('.said', fit), go = $('.btn', form);
  const fill = (s, list) => { s.replaceChildren(s.options[0], ...list.map(v => new Option(v, v))); s.disabled = !list.length; s.value = ''; };
  const sync = () => { [mk, md, yr].forEach(s => s.classList.toggle('ok', !!s.value)); const ok = mk.value && md.value && yr.value; fit.classList.toggle('lit', !!ok); said.textContent = ok ? `جاهزين: ${mk.value} ${md.value} ${yr.value}` : ''; go.disabled = false; };
  mk.addEventListener('change', () => { fill(md, Object.keys(data[mk.value] || {})); fill(yr, []); sync(); });
  md.addEventListener('change', () => { const r = (data[mk.value] || {})[md.value]; fill(yr, r ? Array.from({ length: r[1] - r[0] + 1 }, (_, i) => String(r[1] - i)) : []); sync(); });
  yr.addEventListener('change', sync);
  form.addEventListener('submit', e => { const miss = [mk, md, yr].find(s => !s.value); if (miss) { e.preventDefault(); said.textContent = 'اختر الشركة والموديل والسنة عشان نعرض القطع المناسبة.'; (miss.disabled ? mk : miss).focus(); } });
}

/* 8. رقم الهيكل: 17 خانة، بدون I وO وQ */
const vin = $('.vin form');
if (vin) {
  const inp = $('input', vin), cells = $$('.cells i', vin), out = $('output', vin);
  const show = () => { inp.value = inp.value.toUpperCase().replace(/[^A-HJ-NPR-Z0-9]/g, '').slice(0, 17); cells.forEach((c, i) => { c.textContent = inp.value[i] || ''; c.classList.toggle('f', i < inp.value.length); }); out.textContent = !inp.value ? '' : inp.value.length < 17 ? `باقي ${17 - inp.value.length} خانة` : 'الرقم مكتمل.'; };
  inp.addEventListener('input', show); inp.addEventListener('focus', () => inp.setSelectionRange(17, 17));
  vin.addEventListener('submit', e => { e.preventDefault(); if (inp.value.length < 17) { out.textContent = 'رقم الهيكل 17 خانة. تلقاه في الاستمارة أو أسفل الزجاج الأمامي.'; inp.focus(); return; } const wa = vin.dataset.wa; if (wa) location.href = `https://wa.me/${wa}?text=${encodeURIComponent('السلام عليكم، أبحث عن قطعة لسيارة رقم هيكلها: ' + inp.value)}`; else out.textContent = 'الرقم صحيح الطول. أضف رقم الواتساب من إعدادات الثيم عشان ينرسل الطلب.'; });
}

const menu = $('#menu'); if (menu) menu.addEventListener('click', () => menu.setAttribute('aria-expanded', $('#nav').classList.toggle('open')));
$('#nav') && $('#nav').addEventListener('click', e => { if (e.target.closest('a')) { $('#nav').classList.remove('open'); menu.setAttribute('aria-expanded', false); } });
window.Tirs = { fly, calm, drop };
})();
