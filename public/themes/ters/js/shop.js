/* متجر العرض: سلة وعرض منتج داخل الصفحة. في ووردبريس يستبدله WooCommerce */
(() => {
const $ = i => document.getElementById(i), P = JSON.parse($('data').textContent), by = Object.fromEntries(P.map(p => [p.k, p]));
const sar = n => n.toLocaleString('en-US') + ' ' + (window.TERS_CURRENCY || 'ر.س'), bag = document.querySelector('.bag'), cart = $('cart'), pv = $('pv');
const imgOf = k => (by[k] && by[k].img) ? by[k].img : ((window.TERS_IMG_BASE || 'img/') + k + '.webp');
let items = {};
const paint = () => {
  const e = Object.entries(items), n = e.reduce((s, x) => s + x[1], 0); bag.querySelector('b').textContent = n; bag.setAttribute('aria-label', `السلة، ${n} قطع`);
  $('cl').innerHTML = e.length ? e.map(([k, q]) => `<li><img src="${imgOf(k)}" alt=""><div><strong>${by[k].n}</strong>${sar(by[k].p * q)}</div><div class="qty"><button data-q="-1" data-k="${k}" aria-label="أنقص ${by[k].n}">−</button><span>${q}</span><button data-q="1" data-k="${k}" aria-label="زد ${by[k].n}">+</button></div></li>`).join('') : '<li style="display:block">سلتك فاضية. اختر قطعة من المتجر وتلقاها هنا.</li>';
  $('ct').textContent = sar(e.reduce((s, [k, q]) => s + by[k].p * q, 0));
};
const add = (k, img) => { items[k] = (items[k] || 0) + 1; Tirs.fly(img); setTimeout(paint, Tirs.calm ? 0 : 750); };
const vt = f => document.startViewTransition && !Tirs.calm ? document.startViewTransition(f) : (f(), null);
const open = (k, img) => {
  const p = by[k]; if (img) img.style.viewTransitionName = 'part';
  vt(() => { if (img) img.style.viewTransitionName = ''; $('pi').src = imgOf(k); $('pi').alt = p.n; $('pn').textContent = p.n; $('pp').textContent = sar(p.p); $('pk').textContent = 'رقم القطعة ' + p.s; $('ps').innerHTML = p.d.map(x => `<div><dt>${x[0]}</dt><dd>${x[1]}</dd></div>`).join(''); $('pa').dataset.add = k; pv.showModal(); });
};
document.addEventListener('click', e => {
  const a = e.target.closest('[data-add]'), o = e.target.closest('[data-open]'), q = e.target.closest('[data-q]'), t = e.target.closest('[data-cat]');
  if (a) { e.preventDefault(); const k = a.dataset.add; if (k === 'kit') { ['wheel', 'disc', 'pads', 'caliper', 'coilover'].forEach((x, i) => setTimeout(() => add(x, document.querySelector(`.part[data-k=${x}] img`)), i * 110)); return; } add(k, (a.closest('.part,.card,dialog') || document).querySelector('img')); }
  else if (o) { e.preventDefault(); open(o.dataset.open, o.closest('.card') && o.closest('.card').querySelector('img')); }
  else if (q) { const k = q.dataset.k; items[k] += +q.dataset.q; if (items[k] < 1) delete items[k]; paint(); const b = $('cl').querySelector(`[data-k="${k}"][data-q="${q.dataset.q}"]`); (b || $('cx')).focus(); }
  else if (t && t.tagName === 'BUTTON') filter(t.dataset.cat);
});
const cards = [...document.querySelectorAll('.card')];
const filter = c => { cards.forEach(x => { x.style.viewTransitionName = 'c-' + x.dataset.k; x.classList.add('in'); }); const r = vt(() => { document.querySelectorAll('.tabs button').forEach(b => b.setAttribute('aria-pressed', b.dataset.cat === c)); cards.forEach(x => { x.hidden = c !== '' && x.dataset.cat !== c; x.style.display = x.hidden ? 'none' : ''; x.style.animation = 'none'; }); }); const end = () => cards.forEach(x => { x.style.viewTransitionName = ''; }); r ? r.finished.then(end) : end(); };
bag.addEventListener('click', e => { e.preventDefault(); cart.showModal(); });
$('cx').addEventListener('click', () => cart.close()); cart.addEventListener('click', e => { if (e.target === cart) cart.close(); });
$('px').addEventListener('click', () => vt(() => pv.close()));
$('out').addEventListener('click', () => { $('cn').textContent = 'هذي نسخة عرض، فالدفع غير مفعّل. في ووردبريس يفتح صفحة الدفع.'; });
document.querySelector('.fit form').addEventListener('submit', e => { if (!e.defaultPrevented) { e.preventDefault(); filter(''); $('shop').scrollIntoView({ behavior: Tirs.calm ? 'auto' : 'smooth' }); } });
document.querySelector('.find').addEventListener('submit', e => { e.preventDefault(); const v = $('q').value.trim(); let n = 0; cards.forEach(x => { const m = x.textContent.includes(v); n += m; x.classList.add('in'); x.style.display = m ? '' : 'none'; }); $('none').textContent = n ? '' : `ما لقينا "${v}". جرب اسم ثاني أو أرسل لنا رقم الهيكل.`; $('shop').scrollIntoView({ behavior: Tirs.calm ? 'auto' : 'smooth' }); });
const hot = self.claude && self.claude.hot; paint();
if (hot) { hot.snapshot && hot.snapshot(() => ({ items })); hot.ready && hot.ready(d => { if (d && d.items) { items = d.items; paint(); } }); }
})();
