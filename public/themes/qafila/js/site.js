(() => {
const $ = i => document.getElementById(i), n = x => Math.round(x).toLocaleString('en-US'), top = document.querySelector('.top'), story = document.querySelector('.story');
const bar = () => top.classList.toggle('solid', !story || story.getBoundingClientRect().bottom < 80); bar(); addEventListener('scroll', bar, { passive: true });
const m = $('menu'), nav = $('nav'); m.addEventListener('click', () => { m.setAttribute('aria-expanded', nav.classList.toggle('open')); top.classList.add('solid'); }); nav.addEventListener('click', e => { if (e.target.closest('a')) { nav.classList.remove('open'); m.setAttribute('aria-expanded', false); bar(); } });
const f = $('calc');
if (f) {
  const D = JSON.parse($('rates').textContent), R = Math.PI / 180; let shown = 0, raf;
  const km = (a, b) => { const d = Math.sin((b[0] - a[0]) * R / 2) ** 2 + Math.cos(a[0] * R) * Math.cos(b[0] * R) * Math.sin((b[1] - a[1]) * R / 2) ** 2; return 12742 * Math.asin(Math.sqrt(d)) * 1.25; };
  const run = trip => {
    const a = $('from').value, b = $('to').value, w = +$('kg').value, t = D.types[$('type').value], d = a === b ? 25 : km(D.cities[a], D.cities[b]), price = Math.max(D.min, (D.base + d * D.km * Math.pow(w / 1000, .62)) * t.x);
    $('kgo').textContent = w >= 1000 ? (w / 1000).toLocaleString('en-US') + ' طن' : w + ' كجم'; $('pa').textContent = a; $('pb').textContent = b;
    const days = Math.max(1, Math.ceil(d / 550)) + t.d; $('eta').textContent = `نحو ${n(d / 10) * 10 || n(d)} كم، والوصول خلال ${days === 1 ? 'يوم' : days === 2 ? 'يومين' : days + ' أيام'}`.replace(/نحو [\d,]+/, 'نحو ' + n(Math.round(d / 10) * 10));
    cancelAnimationFrame(raf); const s = shown, t0 = performance.now(), calm = matchMedia('(prefers-reduced-motion:reduce)').matches; (function c(now) { const k = calm ? 1 : Math.min(1, Math.max(0, (now - t0) / 600)); shown = s + (price - s) * (1 - (1 - k) ** 3); $('sum').textContent = n(shown) + ' ر.س'; if (k < 1) raf = requestAnimationFrame(c); })(t0); f.dataset.price = Math.round(price);
    if (trip) { const p = $('path'); p.classList.remove('go'); void p.offsetWidth; p.classList.add('go'); }
  };
  f.addEventListener('input', e => { if (['from', 'to', 'kg', 'type'].includes(e.target.id)) run(e.target.id !== 'kg'); }); run(false);
  new IntersectionObserver((e, o) => { if (e[0].isIntersecting) { run(true); o.disconnect(); } }, { threshold: .5 }).observe($('path'));
  $('want').addEventListener('click', () => { $('ask').hidden = false; $('want').hidden = true; $('nm').focus(); });
  f.addEventListener('submit', async e => {
    e.preventDefault(); const g = $('msg'), ph = $('ph'), bad = t => { g.className = 'msg full bad'; g.textContent = t; }; if ($('ask').hidden) return $('want').click();
    if (!$('nm').value.trim()) { bad('اكتب اسمك.'); return $('nm').focus(); }
    const d = ph.value.replace(/[٠-٩]/g, x => '٠١٢٣٤٥٦٧٨٩'.indexOf(x)).replace(/\D/g, '').replace(/^(00)?966(?=5)/, '0'); if (!/^05\d{8}$/.test(d)) { bad('رقم الجوال يبدأ بـ 05 ويتكون من 10 أرقام.'); return ph.focus(); }
    if (!f.dataset.api) { g.className = 'msg full good'; g.textContent = 'النموذج شغال. هذي نسخة عرض، فما انرسل طلب فعلي.'; return; }
    const b = f.querySelector('[type=submit]'); b.disabled = true; try { const fd = new FormData(f); fd.append('estimated_price', f.dataset.price || ''); const r = await fetch(f.dataset.api, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: fd }), j = await r.json(); if (!r.ok) bad(j.message || 'تعذّر إرسال الطلب، تحقق من البيانات.'); else { g.className = 'msg full good'; g.textContent = `وصلنا طلبك رقم ${j.id}، ونتواصل معك لتأكيد السعر.`; $('nm').value = ph.value = ''; } } catch (_) { bad('ما قدرنا نوصل للموقع. تأكد من الإنترنت وجرب مرة ثانية.'); } b.disabled = false;
  });
}
const tr = $('track');
if (tr) {
  const li = [...document.querySelectorAll('.steps li')], ol = document.querySelector('.steps');
  const show = k => { li.forEach((x, i) => { x.style.setProperty('--d', i / li.length * 1.8 + 's'); x.classList.toggle('on', i <= k); }); ol.style.setProperty('--at', k < 0 ? 0 : k / (li.length - 1)); };
  tr.addEventListener('submit', async e => { e.preventDefault(); const c = $('no').value.trim().toUpperCase(), g = $('tm'); show(-1); if (!c) { g.textContent = 'اكتب رقم الشحنة الموجود في رسالة التأكيد.'; return $('no').focus(); } let k = c === 'QF-1024' ? 2 : -1; if (tr.dataset.api) { try { const r = await fetch(tr.dataset.api + encodeURIComponent(c)), j = await r.json(); k = r.ok ? j.step : -1; } catch (_) { k = -1; } } setTimeout(() => show(k), 60); g.textContent = k < 0 ? 'ما لقينا شحنة بهذا الرقم. تأكد منه وجرب مرة ثانية.' : `الشحنة ${c}: ${li[k].querySelector('h3').textContent}`; });
}
})();
