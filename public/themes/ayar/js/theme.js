(() => {
const $ = i => document.getElementById(i), n = x => x.toLocaleString('en-US');
const menu = $('menu'), nav = $('nav');
menu.addEventListener('click', () => menu.setAttribute('aria-expanded', nav.classList.toggle('open')));
nav.addEventListener('click', e => { if (e.target.closest('a')) { nav.classList.remove('open'); menu.setAttribute('aria-expanded', false); } });

if ($('odo')) {
  const drum = $('drum'), wheel = '<span><i>' + [...Array(10).keys()].map(d => `<b>${d}</b>`).join('') + '</i></span>';
  drum.innerHTML = wheel.repeat(6);
  const rows = AYAR.plan.map(([t, k]) => {
    const li = document.createElement('li');
    li.innerHTML = '<strong></strong><div class="bar"><i></i></div><span></span>';
    li.firstChild.textContent = t;
    return { li, k: +k };
  });
  $('list').replaceChildren(...rows.map(r => r.li));
  const draw = v => {
    v = Math.max(0, Math.min(999999, Math.round(v) || 0));
    [...String(v).padStart(6, '0')].forEach((d, i) => { drum.children[i].firstChild.style.transform = `translateY(${-d * 10}%)`; });
    rows.forEach(r => {
      const m = v % r.k, late = v >= r.k && m <= 1000;
      r.left = late ? 0 : r.k - m; r.now = late || r.left <= 1500;
      r.li.className = r.now ? 'now' : '';
      r.li.querySelector('i').style.width = (r.now ? 100 : Math.round((1 - r.left / r.k) * 100)) + '%';
      r.li.lastChild.textContent = r.now ? 'مستحق' : `بعد ${n(r.left)} كم`;
    });
    rows.sort((a, b) => a.left / a.k - b.left / b.k).forEach(r => $('list').append(r.li));
    const c = rows.filter(r => r.now).length;
    $('sum').textContent = !c ? 'سيارتك تمام، ما فيه شي مستحق الآن' : c === 1 ? 'خدمة وحدة مستحقة الآن' : c === 2 ? 'خدمتين مستحقة الآن' : `${c} خدمات مستحقة الآن`;
    $('bookdue').textContent = c ? 'احجز المستحق' : 'احجز فحص';
    $('bookdue').dataset.s = c ? 'الصيانة المستحقة حسب العداد' : 'فحص عام';
  };
  $('km').addEventListener('input', e => { $('kmn').value = e.target.value; draw(+e.target.value); });
  $('kmn').addEventListener('input', e => { $('km').value = e.target.value; draw(+e.target.value); });
  draw(+$('kmn').value);
}

if ($('tabs')) {
  const tabs = [...$('tabs').children], items = [...$('bl').children];
  const show = b => { tabs.forEach(t => t.setAttribute('aria-pressed', t === b)); items.forEach(l => { l.hidden = l.dataset.city !== b.textContent; }); };
  tabs.forEach(t => t.addEventListener('click', () => show(t)));
  show(tabs[0]);
}

document.addEventListener('click', e => { const a = e.target.closest('[data-s]'); if (a && $('fs')) $('fs').value = a.dataset.s; });

const f = $('f');
if (f) {
  f.noValidate = true;
  const msg = $('msg'), btn = f.querySelector('button');
  f.addEventListener('submit', async e => {
    e.preventDefault();
    f.querySelectorAll('[aria-invalid]').forEach(x => x.removeAttribute('aria-invalid'));
    btn.disabled = true; msg.className = 'wide'; msg.textContent = 'نسجل حجزك...';
    try {
      const fd = new FormData(f);
      if (f.elements['car']) fd.set('name', f.elements['car'].value);
      const r = await fetch(AYAR.api, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: fd }), d = await r.json();
      if (!r.ok) {
        msg.className = 'wide bad'; msg.textContent = d.message;
        const x = d.data && d.data.field && f.elements[d.data.field];
        if (x) { x.setAttribute('aria-invalid', true); x.focus(); }
      } else {
        f.reset(); msg.className = 'wide ok';
        msg.textContent = `وصلنا حجزك رقم ${d.id}، ونتواصل معك لتأكيد الموعد. `;
        if (d.whatsapp) { const a = document.createElement('a'); a.href = d.whatsapp; a.textContent = 'أكّد أسرع على واتساب'; msg.append(a); }
      }
    } catch (_) { msg.className = 'wide bad'; msg.textContent = 'ما قدرنا نوصل للموقع. تأكد من الإنترنت وجرب مرة ثانية.'; }
    btn.disabled = false;
  });
}
})();
