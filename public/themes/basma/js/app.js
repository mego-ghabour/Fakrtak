/* تفاعلات «بَسمة». الإعدادات تأتي من window.BASMA (في ووردبريس يطبعها القالب). */
{
const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
const C = window.BASMA || {}, base = document.currentScript.src, calm = matchMedia('(prefers-reduced-motion:reduce)').matches;
const clamp = (x, a = 0, b = 1) => Math.min(b, Math.max(a, x)), sm = (a, b, x) => { const t = clamp((x - a) / (b - a)); return t * t * (3 - 2 * t); };
document.documentElement.classList.remove('nojs');

/* الظهور عند التمرير */
const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { rootMargin: '0px 0px -8% 0px' }); $$('.r').forEach(e => io.observe(e));

/* القائمة */
const top = $('.top'), menu = $('.menu');
const openMenu = v => { top.classList.toggle('open', v); menu.setAttribute('aria-expanded', v); $('path', menu).setAttribute('d', v ? 'M6 6 26 26M26 6 6 26' : 'M4 9H28M4 21Q16 31 28 21'); };
menu.onclick = () => openMenu(!top.classList.contains('open')); $$('.top nav a').forEach(a => a.addEventListener('click', () => openMenu(false))); addEventListener('keydown', e => e.key === 'Escape' && openMenu(false));

/* ---------- القصة: خمس لقطات فيديو، كل لقطة تطلع فوق اللي قبلها بحافة على شكل ابتسامة ---------- */
const story = $('.story'); let pReal = 0, pNow = -1, seen = true, last = 0;
const CUT = [0, .15, .37, .67, .84, 1], TW = .085; // بداية كل لقطة، وطول الانتقال
const caps = story ? $$('.cap', story) : [], rail = story ? $$('.rail button', story) : [], parts = $$('.parts li'), clips = story ? $$('.clip', story) : [], stage = $('.stage'), edge = $('.edge path'), mob = innerWidth <= 900;
const V = clips.map(c => { const v = $('video', c); v.muted = true; v.poster = mob ? v.dataset.pm : v.dataset.p; return { c, v, mode: c.dataset.mode, on: false, want: -1 }; });
const load = o => { if (o.ld) return; o.ld = 1; const u = mob ? o.v.dataset.m : o.v.dataset.src;
  if (o.mode === 'scrub') fetch(u).then(r => r.blob()).then(b => { o.v.src = URL.createObjectURL(b); o.v.preload = 'auto'; o.v.load(); o.v.addEventListener('loadeddata', () => { o.ok = 1; seek(o); }, { once: true }); }).catch(() => { o.v.src = u; o.v.preload = 'auto'; o.v.addEventListener('loadeddata', () => { o.ok = 1; seek(o); }, { once: true }); });
  else { o.v.src = u; o.v.preload = 'auto'; } };
const seek = o => { if (!o.ok || o.want < 0 || o.v.seeking) return; const t = o.want * (o.v.duration - .05); if (Math.abs(o.v.currentTime - t) > .03) o.v.currentTime = t; };
V.forEach(o => { if (o.mode === 'scrub') o.v.addEventListener('seeked', () => seek(o)); });
const play = (o, on) => { if (o.mode === 'scrub' || o.on === on) return; o.on = on; if (on) { if (o.mode === 'once') o.v.currentTime = 0; o.v.play().catch(() => { o.on = false; }); } else o.v.pause(); };
const paint = p => {
  const w = stage.clientWidth, h = stage.clientHeight; let line = '';
  V.forEach((o, i) => {
    const t = i ? clamp((p - CUT[i] + TW / 2) / TW) : 1, cov = i < 4 ? clamp((p - CUT[i + 1] + TW / 2) / TW) : 0, vis = t > 0 && cov < 1; o.c.style.visibility = vis ? 'visible' : 'hidden';
    if (p > CUT[i] - .16) load(o); play(o, vis && seen && !document.hidden); if (!vis) return;
    const e = t * t * (3 - 2 * t), sag = Math.min(w * .16, h * .3) * Math.sin(Math.PI * Math.min(1, e * .9 + .1)), y = (h + 12) * (1 - e) - sag * e * (1 - e) * 2;
    if (t < 1) { const d = `M0 ${y.toFixed(1)}Q${w / 2} ${(y + sag * 2).toFixed(1)} ${w} ${y.toFixed(1)}`; o.c.style.clipPath = `path("${d}V${h}H0Z")`; line = d; } else o.c.style.clipPath = 'none';
    o.c.style.setProperty('--s', (1 + .07 * clamp((p - CUT[i]) / (CUT[i + 1] - CUT[i])) + .05 * cov).toFixed(4));
    if (o.mode === 'scrub') { o.want = clamp((p - CUT[i] - .005) / (CUT[i + 1] - CUT[i] - .045)); seek(o); }
  });
  edge.setAttribute('d', line || 'M-9-9');
  caps.forEach((c, i) => { const a = CUT[i] + TW * .45, b = CUT[i + 1] - TW * .55, o = (i ? sm(a - .02, a + .025, p) : 1) * (i < 4 ? 1 - sm(b - .025, b + .015, p) : 1); c.style.opacity = o; c.style.visibility = o > .02 ? 'visible' : 'hidden'; c.style.setProperty('--y', ((p < a + .025 ? 1 - o : o - 1) * 46).toFixed(1) + 'px'); });
  rail.forEach((b, i) => { b.style.setProperty('--f', clamp((p - CUT[i]) / (CUT[i + 1] - CUT[i])).toFixed(3)); const on = p >= CUT[i] && (p < CUT[i + 1] || i === 4); b.classList.toggle('on', on); on ? b.setAttribute('aria-current', 'step') : b.removeAttribute('aria-current'); });
  const z = V[2] ? clamp((p - CUT[2]) / (CUT[3] - CUT[2])) : 0; [.02, .3, .66].forEach((v, i) => parts[i]?.classList.toggle('on', z > v));
};
const track = () => { if (!story) return; const r = story.getBoundingClientRect(); pReal = clamp(-r.top / (r.height - innerHeight)); seen = r.bottom > 0 && r.top < innerHeight; };
if (story) {
  rail.forEach((b, i) => b.onclick = () => { const t = [0, .25, .4, .75, 1][i], r = story.getBoundingClientRect(); scrollTo({ top: scrollY + r.top + t * (r.height - innerHeight), behavior: calm ? 'auto' : 'smooth' }); });
  if (calm) { story.classList.add('flat'); parts.forEach(l => l.classList.add('on')); } else {
    new ResizeObserver(() => { pNow = -1; }).observe(stage); document.addEventListener('visibilitychange', () => { pNow = -1; });
    window.basma = { jump: p => { pReal = pNow = p; paint(p); }, V };
    requestAnimationFrame(function loop(t) {
      requestAnimationFrame(loop); const dt = Math.min(.05, (t - last) / 1000 || .016); last = t; if (window.basmaHold) return;
      if (!seen) { V.forEach(o => play(o, false)); return; } const d = pReal - pNow; if (Math.abs(d) < 2e-5 && V.some(o => o.on)) return; pNow = pNow < 0 || Math.abs(d) < 2e-4 ? pReal : pNow + d * (1 - Math.exp(-dt * 9)); paint(pNow);
    });
  }
}

/* ---------- حركات مربوطة بالتمرير ---------- */
const smiles = $$('.smile path'), path = $('.path'), pics = $$('.card img'), wa = $('.wa'); let y0 = scrollY;
const onScroll = () => {
  track(); const y = scrollY, h = innerHeight; top.classList.toggle('solid', y > 40 && !(story && seen && pReal < .999 && !story.classList.contains('flat'))); top.classList.toggle('up', y > y0 + 4 && y > 300 && !(story && seen && pReal < .99) ? true : y < y0 - 4 ? false : top.classList.contains('up') && !(story && seen && pReal < .99)); if (Math.abs(y - y0) > 4) y0 = y;
  const bk = $('#book')?.getBoundingClientRect(); wa?.classList.toggle('in', !(story && seen) && y > 200 && !(bk && bk.top < h && bk.bottom > 0));
  if (calm) return;
  smiles.forEach(s => { const r = s.parentNode.getBoundingClientRect(), k = clamp((h - r.top) / (h * .75)); s.setAttribute('d', `M0 0H1000V${(4 + 0 * k).toFixed(1)}Q500 ${(4 + 190 * k).toFixed(1)} 0 4Z`); });
  if (path) { const r = path.getBoundingClientRect(); path.style.setProperty('--f', clamp((h * .92 - r.top) / (h * .62)).toFixed(3)); }
  pics.forEach(i => { const r = i.parentNode.getBoundingClientRect(); if (r.bottom > -100 && r.top < h + 100) i.style.setProperty('--py', (clamp((r.top + r.height / 2 - h / 2) / h, -1, 1) * -5 - 4).toFixed(2) + '%'); });
};
addEventListener('scroll', onScroll, { passive: true }); addEventListener('resize', onScroll); onScroll();

/* ---------- اختار حالتك ---------- */
const mouth = $('.mouth');
if (mouth) {
  const NS = 'http://www.w3.org/2000/svg', el = (n, a, p) => { const e = document.createElementNS(NS, n); for (const k in a) e.setAttribute(k, a[k]); p.append(e); return e; };
  const N = ['القاطع الأوسط', 'القاطع الجانبي', 'الناب', 'الضاحك الأول', 'الضاحك الثاني', 'الضرس الأول', 'الضرس الثاني'];
  // مواضع الأسنان على الصورة: [س، ص، نصف العرض، نصف الارتفاع]، من الأمام للخلف
  const POS = { 11: [[640, 206, 46, 45], [567, 228, 35, 40], [517, 275, 39, 44], [492, 346, 46, 38], [468, 409, 44, 36], [452, 490, 55, 55], [433, 580, 52, 51]], 21: [[731, 205, 46, 46], [804, 229, 34, 40], [855, 277, 38, 42], [881, 346, 45, 38], [906, 407, 44, 35], [926, 489, 54, 55], [944, 578, 51, 51]], 31: [[717, 1162, 31, 34], [773, 1152, 30, 34], [822, 1123, 34, 34], [853, 1063, 39, 37], [878, 1002, 42, 36], [902, 922, 54, 56], [929, 820, 51, 55]], 41: [[658, 1162, 31, 34], [602, 1152, 30, 34], [553, 1123, 34, 34], [519, 1066, 39, 35], [493, 1004, 41, 35], [471, 922, 55, 56], [443, 821, 52, 54]] };
  const all = []; for (const q of [11, 21, 31, 41]) POS[q].forEach(([x, y, rx, ry], i) => { const nm = `${N[i]} ${q < 30 ? 'العلوي' : 'السفلي'} ${q === 11 || q === 41 ? 'الأيمن' : 'الأيسر'}`, G = el('g', { class: 't', tabindex: -1, role: 'radio', 'aria-checked': false, 'aria-label': nm }, mouth); el('ellipse', { cx: x - 270, cy: y - 90, rx, ry }, G); all.push({ G, nm, code: q + i }); });
  const tx = (s, x, y, c = '') => { el('text', { x, y, class: c }, mouth).textContent = s; }; tx('الفك العلوي', 418, 470, 'dk'); tx('الفك السفلي', 418, 745, 'dk'); tx('يمينك', 62, 606, 'sm'); tx('يسارك', 773, 606, 'sm');
  const CASES = JSON.parse($('#cases').textContent), res = $('.res'); let tooth = all.find(t => t.code === 14);
  const show = () => {
    const c = CASES[$('input[name=sym]:checked').value]; all.forEach(t => { const on = t === tooth; t.G.classList.toggle('on', on); t.G.setAttribute('aria-checked', on); t.G.setAttribute('tabindex', on ? 0 : -1); });
    res.classList.toggle('hot', !!c.hot); $('#rTooth').textContent = c.all ? 'الحالة تخص أكثر من سن' : tooth.nm; $('#rT').textContent = c.t; $('#rP').textContent = c.p; const b = $('#rB'); b.hidden = !!c.hot; b.dataset.s = c.s; $('#rTel').hidden = !c.hot;
  };
  all.forEach((t, k) => { t.G.addEventListener('click', () => { tooth = t; show(); }); t.G.addEventListener('keydown', e => { const m = { ArrowRight: -1, ArrowUp: -1, ArrowLeft: 1, ArrowDown: 1 }[e.key]; if (m) { e.preventDefault(); tooth = all[(k + m + all.length) % all.length]; show(); tooth.G.focus(); } }); });
  $$('input[name=sym]').forEach(i => i.addEventListener('change', show)); show();
  $('#rB').addEventListener('click', () => { pick('#bService', $('#rB').dataset.s); const n = $('#bNote'); if (n) n.value = `${$('input[name=sym]:checked').parentNode.innerText.trim()}، ${$('#rTooth').textContent}`; });
}

/* ---------- الحجز ---------- */
const F = $('#bForm');
function pick(sel, v) { const e = $(sel); if (!e || ![...e.options].some(o => o.value === String(v))) return; e.value = v; e.dispatchEvent(new Event('change', { bubbles: true })); }
if (F) {
  const sv = $('#bService'), dr = $('#bDoctor'), days = $('#bDays'), times = $('#bTimes'), err = $('#bErr'), pad = n => String(n).padStart(2, '0'), iso = d => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
  const chip = (nm, v, t, id) => { const l = document.createElement('label'); l.className = 'chip'; const i = Object.assign(document.createElement('input'), { type: 'radio', name: nm, value: v, id }), s = document.createElement('span'); s.textContent = t; l.append(i, s); return l; };
  const fmt = t => { const [h, m] = t.split(':').map(Number); return `${h % 12 || 12}:${pad(m)} ${h < 12 ? 'ص' : 'م'}`; };
  const T = C.times || ['10:00', '11:30', '16:00', '17:30', '19:00', '20:30'], off = C.off || [5], dl = {};
  for (let n = 1, d = new Date(); n <= 6;) { d = new Date(d.getFullYear(), d.getMonth(), d.getDate() + 1); if (off.includes(d.getDay())) continue; const t = d.toLocaleDateString('ar-SA-u-ca-gregory-nu-latn', { weekday: 'long', day: 'numeric', month: 'long' }); dl[iso(d)] = t; days.append(chip('date', iso(d), t, 'bd' + n++)); }
  T.forEach((t, i) => times.append(chip('time', t, fmt(t), 'bt' + i)));
  const opt = [...dr.options].map(o => o.cloneNode(true)), ticket = () => {
    const d = F.elements.date.value, t = F.elements.time.value, nm = F.elements.name.value.trim(), k = [sv.value, d, t, nm && /^05\d{8}$/.test(tel(F.elements.phone.value))].filter(Boolean).length;
    $('#tS').textContent = sv.selectedOptions[0]?.textContent || 'اختر الخدمة'; $('#tD').textContent = dr.selectedOptions[0]?.textContent || ''; $('#tW').textContent = d ? dl[d] + (t ? '، ' + fmt(t) : '') : 'اختر اليوم والوقت';
    $('.tick path').style.d = `path("M20 30Q200 ${30 + k * 27} 380 30")`; $('.tick path').setAttribute('d', `M20 30Q200 ${30 + k * 27} 380 30`);
  };
  const tel = v => v.replace(/[٠-٩]/g, c => '٠١٢٣٤٥٦٧٨٩'.indexOf(c)).replace(/\D/g, '').replace(/^(00)?966/, '0').replace(/^5/, '05');
  sv.addEventListener('change', () => { const c = dr.value, ok = opt.filter(o => !o.dataset.s || !sv.value || o.dataset.s.split(',').includes(sv.value)); dr.replaceChildren(...ok.map(o => o.cloneNode(true))); if (ok.some(o => o.value === c)) dr.value = c; slots(); });
  async function slots() { if (!C.ajax) return; const d = F.elements.date.value; if (!d) return; const q = new URLSearchParams({ action: 'basma_slots', date: d, doctor: dr.value }); try { const j = await (await fetch(C.ajax + '?' + q)).json(); $$('input', times).forEach(i => { i.disabled = j.data.includes(i.value); if (i.disabled) i.checked = false; }); ticket(); } catch { } }
  dr.addEventListener('change', slots); days.addEventListener('change', slots); F.addEventListener('input', e => { ticket(); err.textContent = ''; e.target.removeAttribute('aria-invalid'); }); F.addEventListener('change', ticket); ticket();
  $$('[data-doctor]').forEach(b => b.addEventListener('click', () => { sv.value = ''; sv.dispatchEvent(new Event('change')); pick('#bService', b.dataset.service); pick('#bDoctor', b.dataset.doctor); $('#book').scrollIntoView(); }));
  const qs = new URLSearchParams(location.search).get('service'); if (qs) pick('#bService', qs);
  $$('[data-service]:not([data-doctor])').forEach(b => b.addEventListener('click', () => pick('#bService', b.dataset.service)));
  F.addEventListener('submit', async e => {
    e.preventDefault(); const v = Object.fromEntries(new FormData(F)); v.phone = tel(v.phone || ''); let bad = '', foc = null; $$('[aria-invalid]', F).forEach(x => x.removeAttribute('aria-invalid')); const no = (m, x) => { if (!bad) { bad = m; foc = x; } x?.setAttribute('aria-invalid', true); };
    if (!v.service) no('اختر الخدمة أولًا.', sv); if (!v.date) no('اختر اليوم.', $('input', days)); if (!v.time) no('اختر الوقت.', $('input', times)); if ((v.name || '').trim().length < 3) no('اكتب اسمك.', $('#bName')); if (!/^05\d{8}$/.test(v.phone)) no('اكتب رقم جوال سعودي يبدأ بـ 05.', $('#bPhone'));
    err.textContent = bad; if (bad) { foc?.focus(); return; }
    const btn = $('button[type=submit]', F); btn.disabled = true; let ref = '', msg = '';
    if (C.ajax) {
      try {
        const p = new URLSearchParams({ ...v, action: 'basma_book', _token: C.csrf || '' });
        const r = await fetch(C.ajax, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: p });
        const j = await r.json();
        if (!r.ok || !j.success) throw (j.message || j.data);
        ref = j.data?.ref || j.id || '';
        msg = `رقم الحجز ${ref}. بنتواصل معك على ${v.phone} لتأكيده.`;
      } catch (x) {
        err.textContent = typeof x === 'string' ? x : 'ما قدرنا نرسل الحجز. جرّب مرة ثانية أو اتصل بنا.';
        btn.disabled = false; slots(); return;
      }
    }
    else msg = 'هذي نسخة عرض، فما انحفظ حجز فعلي. في ثيم ووردبريس يتسجل الطلب في لوحة التحكم.';
    btn.disabled = false; const sum = `${sv.selectedOptions[0].textContent}، ${dl[v.date]}، ${fmt(v.time)}`; $('#dSum').textContent = sum; $('#dMsg').textContent = msg; const a = $('#dWa'); if (C.wa) a.href = `https://wa.me/${C.wa}?text=${encodeURIComponent(`السلام عليكم، حجزت موعد${ref ? ' رقم ' + ref : ''}: ${sum}. الاسم: ${v.name}`)}`; else a.hidden = true;
    $('.book .w').classList.add('sent'); $('.done h2').focus();
  });
  $('#again').addEventListener('click', () => { F.reset(); sv.dispatchEvent(new Event('change')); $('.book .w').classList.remove('sent'); ticket(); });
}
}
