(function () {
  "use strict";
  var S = window.MADAR || {}, $ = function (s, r) { return (r || document).querySelector(s); }, $$ = function (s, r) { return [].slice.call((r || document).querySelectorAll(s)); };
  var money = function (n) { return Number(n).toLocaleString("en-US") + " " + S.currency; };
  var iso = function (d) { return d.getFullYear() + "-" + ("0" + (d.getMonth() + 1)).slice(-2) + "-" + ("0" + d.getDate()).slice(-2); };
  var clock = function (t) { var h = +t.split(":")[0], m = t.split(":")[1]; return (h % 12 || 12) + (m === "00" ? "" : ":" + m) + (h < 12 ? " ص" : " م"); };
  var service = function (id) { return (S.services || []).filter(function (x) { return x.id === id; })[0]; };
  var waLink = function (text) { return "https://wa.me/" + String(S.whatsapp).replace(/\D/g, "") + (text ? "?text=" + encodeURIComponent(text) : ""); };

  // بيانات المتجر داخل الصفحة
  $$("[data-brand]").forEach(function (e) { e.textContent = S.brand; });
  $$("[data-price]").forEach(function (e) { var s = service(e.dataset.price); if (s) e.textContent = money(s.price); });
  $$("[data-phone]").forEach(function (e) { e.textContent = S.phone; e.href = "tel:" + S.phone.replace(/\s/g, ""); });
  $$("[data-wa]").forEach(function (e) { if (S.whatsapp) { e.href = waLink(); e.target = "_blank"; e.rel = "noopener"; } else { e.href = "tel:" + (S.phone || "").replace(/\s/g, ""); } });

  // قائمة الموبايل
  var menu = $(".menu"), nav = $(".nav");
  if (menu) {
    var toggle = function (o) { nav.classList.toggle("open", o); menu.setAttribute("aria-expanded", o); };
    menu.addEventListener("click", function () { toggle(!nav.classList.contains("open")); });
    nav.addEventListener("click", function (e) { if (e.target.closest("a")) toggle(false); });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape" && nav.classList.contains("open")) { toggle(false); menu.focus(); } });
  }

  // الأيام المتاحة
  var days = [], now = new Date(), i = 0;
  var openTimes = function (d) { return (S.times || []).filter(function (t) { return iso(d) !== iso(now) || +t.split(":")[0] > now.getHours(); }); };
  while (days.length < (S.daysAhead || 7) && i < 60) {
    var d = new Date(now.getFullYear(), now.getMonth(), now.getDate() + i++);
    if ((S.closedDays || []).indexOf(d.getDay()) < 0 && openTimes(d).length) days.push(d);
  }
  var fmt = function (d, o) { return new Intl.DateTimeFormat("ar-EG-u-nu-latn", o).format(d); };
  var option = function (v, t) { var o = document.createElement("option"); o.value = v; o.textContent = t; return o; };

  // شريط الحجز السريع في الرئيسية
  var quick = $(".quick");
  if (quick) {
    S.services.forEach(function (s) { quick.service.appendChild(option(s.id, s.name)); });
    S.cities.forEach(function (c) { quick.city.appendChild(option(c, c)); });
    days.forEach(function (d) { quick.date.appendChild(option(iso(d), fmt(d, { weekday: "long", day: "numeric", month: "long" }))); });
  }

  // صفحة الحجز
  var form = $("#booking");
  if (!form) return;
  var q = new URLSearchParams(location.search), msg = $(".msg");
  var radio = function (name, value, title, sub, checked, off) {
    var l = document.createElement("label"), n = document.createElement("input"), s = document.createElement("span"), b = document.createElement("b");
    l.className = "opt"; n.type = "radio"; n.name = name; n.value = value; n.required = true; n.checked = !!checked; n.disabled = !!off;
    b.textContent = title; s.appendChild(b);
    if (sub) { var m = document.createElement("small"); m.textContent = sub; s.appendChild(m); }
    l.appendChild(n); l.appendChild(s); return l;
  };
  S.services.forEach(function (s) { $("#services").appendChild(radio("service", s.id, s.name, "يبدأ من " + money(s.price), q.get("service") === s.id)); });
  S.cities.forEach(function (c) { form.city.appendChild(option(c, c)); });
  if (S.cities.indexOf(q.get("city")) > -1) form.city.value = q.get("city");
  var wanted = days.some(function (d) { return iso(d) === q.get("date"); }) ? q.get("date") : days.length && iso(days[0]);
  days.forEach(function (d) { $("#days").appendChild(radio("date", iso(d), fmt(d, { weekday: "long" }), fmt(d, { day: "numeric", month: "short" }), iso(d) === wanted)); });
  var dayOf = function () { return days.filter(function (d) { return iso(d) === form.elements.date.value; })[0]; };
  var drawTimes = function () {
    var box = $("#times"), keep = form.elements.time ? form.elements.time.value : "", d = dayOf(), ok = d ? openTimes(d) : [];
    box.textContent = "";
    S.times.forEach(function (t) { var off = ok.indexOf(t) < 0; box.appendChild(radio("time", t, clock(t), "", keep === t && !off, off)); });
  };
  var data = function () {
    var s = service(form.elements.service.value), d = dayOf(), t = form.elements.time.value;
    return { service: s, city: form.city.value, date: d ? iso(d) : "", dateLabel: d ? fmt(d, { weekday: "long", day: "numeric", month: "long" }) : "", time: t, name: form.name_.value.trim(), phone: form.phone.value.trim(), address: form.address.value.trim() };
  };
  var put = function (k, v) { $('[data-sum="' + k + '"]').textContent = v || "لم يُحدد"; };
  var refresh = function () {
    var x = data(); put("service", x.service && x.service.name); put("city", x.city); put("date", x.dateLabel); put("time", x.time && clock(x.time));
    $('[data-sum="total"]').textContent = x.service ? money(x.service.price) : "0 " + S.currency;
  };
  drawTimes(); refresh();
  form.addEventListener("change", function (e) { if (e.target.name === "date") drawTimes(); msg.textContent = ""; refresh(); });
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    var x = data();
    // منصتك تقدر تستلم الطلب من هنا وتمنع الإرسال لواتساب بـ preventDefault
    var go = document.dispatchEvent(new CustomEvent("madar:booking", { detail: x, cancelable: true }));
    if (!go) return;
    if (!S.whatsapp) { msg.textContent = "الحجز لم يُرسل: رقم واتساب المتجر غير مضاف في الإعدادات."; return; }
    var text = ["طلب حجز جديد", "الخدمة: " + x.service.name, "المدينة: " + x.city, "الموعد: " + x.dateLabel + "، " + clock(x.time), "الاسم: " + x.name, "الجوال: " + x.phone, "العنوان: " + x.address].join("\n");
    window.open(waLink(text), "_blank", "noopener");
    msg.textContent = "فتحنا لك واتساب برسالة الحجز. اضغط إرسال هناك عشان يوصلنا طلبك.";
  });
})();
