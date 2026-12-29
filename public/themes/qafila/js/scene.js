/* قافلة: مشهد واحد ثلاثي الأبعاد، الكاميرا فيه تتحرك مع التمرير */
(() => {
const T = window.THREE, story = document.querySelector('.story'), cv = document.getElementById('gl');
if (!story || !cv) return;
const calm = matchMedia('(prefers-reduced-motion:reduce)').matches;
const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v)), span = (p, a, b) => clamp((p - a) / (b - a)), ease = t => t * t * (3 - 2 * t), mix = (a, b, t) => a + (b - a) * t;
const caps = [...story.querySelectorAll('.cap')], cityBox = story.querySelector('.cities');
const marks = [[0, .17], [.23, .43], [.49, .69], [.77, 1.01]];
const caption = p => { caps.forEach((c, i) => { const [a, b] = marks[i], o = Math.min(i ? span(p, a, a + .05) : 1, i < 3 ? 1 - span(p, b - .04, b) : 1); c.style.opacity = o; c.style.transform = `translateY(${(1 - ease(o)) * (p < a + .05 && i ? 50 : -50)}px)`; c.style.visibility = o < .02 ? 'hidden' : 'visible'; }); document.querySelectorAll('.dots i').forEach((d, i) => d.classList.toggle('on', p >= marks[i][0] - .03 && p < (marks[i + 1] || [2])[0] - .03)); };
let R; try { R = new T.WebGLRenderer({ canvas: cv, antialias: true, alpha: false, powerPreference: 'high-performance', preserveDrawingBuffer: !!window.QSHOT }); } catch (_) { story.classList.add('flat'); return; }
story.classList.add('live');
const css = k => getComputedStyle(document.documentElement).getPropertyValue(k).trim(), VIO = new T.Color(css('--violet')), LIM = new T.Color(css('--lime')), LIL = new T.Color(css('--lilac')), NIGHT = new T.Color(css('--night'));
const S = new T.Scene(); S.background = NIGHT; S.fog = new T.FogExp2(NIGHT, .014);
const cam = new T.PerspectiveCamera(38, 1, .1, 400), add = { blending: T.AdditiveBlending, transparent: true, depthWrite: false };

/* الأرضية: توهج بنفسجي */
const floor = new T.Mesh(new T.PlaneGeometry(320, 320), new T.ShaderMaterial({ ...add, uniforms: { c: { value: VIO }, o: { value: 1 } }, vertexShader: 'varying vec2 v;void main(){v=uv-.5;gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.);}', fragmentShader: 'varying vec2 v;uniform vec3 c;uniform float o;void main(){float d=length(v*vec2(1.,1.5));gl_FragColor=vec4(c*exp(-d*d*90.)*.17*o,1.);}' }));
floor.rotation.x = -Math.PI / 2; floor.position.y = -.06; S.add(floor);

/* شرائط الضوء */
const vs = 'attribute float a;varying vec2 v;varying float d;void main(){v=uv;vec4 m=modelViewMatrix*vec4(position,1.);d=-m.z;gl_Position=projectionMatrix*m;}';
const fs = 'varying vec2 v;varying float d;uniform vec3 c;uniform float t,s,o,k,f;void main(){float x=abs(v.y-.5)*2.;float core=smoothstep(.16,.0,x),halo=pow(1.-x,3.)*.32;float run=pow(fract(v.x*k-t*s),6.);float ends=smoothstep(0.,.08,v.x)*smoothstep(1.,.92,v.x);float z=exp(-d*f);vec3 q=c*(core*(.42+run*1.5)+halo*(.45+run))+vec3(1.)*core*run*.6;gl_FragColor=vec4(q*ends*o*z,1.);}';
const trails = [];
const ribbon = (pts, w, color, speed, k, flat = true) => {
  const cur = new T.CatmullRomCurve3(pts), n = 220, pos = [], uv = [], ix = [], up = new T.Vector3(0, 1, 0), s = new T.Vector3();
  for (let i = 0; i <= n; i++) { const u = i / n, p = cur.getPoint(u), g = cur.getTangent(u); s.crossVectors(g, up).normalize().multiplyScalar(w / 2); pos.push(p.x - s.x, p.y, p.z - s.z, p.x + s.x, p.y, p.z + s.z); uv.push(u, 0, u, 1); if (i < n) { const b = i * 2; ix.push(b, b + 1, b + 2, b + 1, b + 3, b + 2); } }
  const g = new T.BufferGeometry(); g.setAttribute('position', new T.Float32BufferAttribute(pos, 3)); g.setAttribute('uv', new T.Float32BufferAttribute(uv, 2)); g.setIndex(ix);
  const m = new T.Mesh(g, new T.ShaderMaterial({ ...add, side: T.DoubleSide, uniforms: { c: { value: color }, t: { value: 0 }, s: { value: speed }, o: { value: 1 }, k: { value: k }, f: { value: .012 } }, vertexShader: vs, fragmentShader: fs })); m.frustumCulled = false; m.curve = cur; trails.push(m); return m;
};
const road = new T.Group(); S.add(road);
[-9.5, -7.4, -5.6, -4.2, -3.1, -2.3, 2.3, 3.0, 4.0, 5.4, 7.2, 9.6].forEach((z, i) => { const far = Math.sign(z), pts = []; for (let j = 0; j <= 8; j++) { const x = 90 - j * 25, e = Math.abs(x) / 90; pts.push(new T.Vector3(x, .02 + (i % 3) * .015, z + far * e * e * (6 + i % 4 * 5) + Math.sin(x * .045 + i) * e * 7)); } road.add(ribbon(pts, i % 3 ? .42 : .7, i % 4 === 1 ? LIM : i % 4 === 3 ? LIL : VIO, .16 + (i % 5) * .05, 2 + i % 3)); });

/* أدوات الرسم بالخطوط المضيئة */
const cyl = new T.CylinderGeometry(1, 1, 1, 6), Y = new T.Vector3(0, 1, 0);
const wire = (segs, r, color, o = 1) => { const g = new T.Group(), M = new T.Matrix4(), q = new T.Quaternion(), d = new T.Vector3(), mid = new T.Vector3(), mats = [new T.MeshBasicMaterial({ color, transparent: true, opacity: o, fog: false }), new T.MeshBasicMaterial({ color, ...add, opacity: .16 * o, fog: false })];
  mats.forEach((mt, k) => { const im = new T.InstancedMesh(cyl, mt, segs.length), rr = k ? r * 4.2 : r; segs.forEach(([a, b], i) => { d.subVectors(b, a); const L = d.length(); mid.addVectors(a, b).multiplyScalar(.5); q.setFromUnitVectors(Y, d.normalize()); im.setMatrixAt(i, M.compose(mid.clone(), q.clone(), new T.Vector3(rr, L, rr))); }); im.frustumCulled = false; g.add(im); }); g.mats = mats; g.base = [o, .16 * o]; return g; };
const fade = (g, o) => g.mats.forEach((m, i) => { m.opacity = g.base[i] * o; });
const V = (x, y, z) => new T.Vector3(x, y, z);
const boxSeg = (x0, y0, z0, x1, y1, z1) => { const c = [[x0, y0, z0], [x1, y0, z0], [x1, y1, z0], [x0, y1, z0], [x0, y0, z1], [x1, y0, z1], [x1, y1, z1], [x0, y1, z1]].map(a => V(...a)); return [[0, 1], [1, 2], [2, 3], [3, 0], [4, 5], [5, 6], [6, 7], [7, 4], [0, 4], [1, 5], [2, 6], [3, 7]].map(e => [c[e[0]], c[e[1]]]); };
const ring = (x, y, z, r, n = 26) => Array.from({ length: n }, (_, i) => { const a = i / n * 6.2832, b = (i + 1) / n * 6.2832; return [V(x + Math.cos(a) * r, y + Math.sin(a) * r, z), V(x + Math.cos(b) * r, y + Math.sin(b) * r, z)]; });

/* الشاحنة: مقدمتها ناحية سالب x */
const truck = new T.Group(); S.add(truck);
const TX0 = -1.7, TX1 = 7.1, TY0 = 1.15, TY1 = 4.05, TZ = 1.3;
const shell = boxSeg(TX0, TY0, -TZ, TX1, TY1, TZ), ribs = []; for (let i = 1; i < 11; i++) { const x = mix(TX0, TX1, i / 11); ribs.push([V(x, TY0, TZ), V(x, TY1, TZ)], [V(x, TY0, -TZ), V(x, TY1, -TZ)], [V(x, TY1, -TZ), V(x, TY1, TZ)]); }
const prof = [[-2.1, .75], [-2.1, 3.55], [-2.75, 3.95], [-3.75, 3.55], [-4.35, 2.35], [-4.62, 2.2], [-4.75, .75]], cab = [];
prof.forEach((a, i) => { const b = prof[(i + 1) % prof.length]; [TZ - .08, -TZ + .08].forEach(z => cab.push([V(a[0], a[1], z), V(b[0], b[1], z)])); cab.push([V(a[0], a[1], -TZ + .08), V(a[0], a[1], TZ - .08)]); });
const win = [[-2.75, 2.35], [-2.75, 3.4], [-3.62, 3.4], [-4.12, 2.35]]; [TZ - .06, -TZ + .06].forEach(z => win.forEach((a, i) => { const b = win[(i + 1) % 4]; cab.push([V(a[0], a[1], z), V(b[0], b[1], z)]); }));
for (let i = 0; i < 4; i++) cab.push([V(-4.76, 1.05 + i * .24, -.8), V(-4.76, 1.05 + i * .24, .8)]);
cab.push([V(-2.45, .75, TZ - .08), V(-2.45, 3.6, TZ - .08)], [V(-2.95, 1.9, TZ - .06), V(-2.7, 1.9, TZ - .06)]);
const wheels = [], tyre = []; [-3.65, -.9, 4.3, 5.35, 6.4].forEach(x => [TZ, -TZ].forEach(z => { tyre.push(...ring(x, .55, z, .55)); wheels.push(...ring(x, .55, z, .3, 16)); for (let k = 0; k < 5; k++) { const a = k / 5 * 6.2832; wheels.push([V(x, .55, z), V(x + Math.cos(a) * .3, .55 + Math.sin(a) * .3, z)]); } }));
const frame = [[V(-2.1, .95, .7), V(TX1, .95, .7)], [V(-2.1, .95, -.7), V(TX1, .95, -.7)]];
const w1 = wire(shell, .022, LIL), w2 = wire(ribs, .011, VIO, .9), w3 = wire(cab, .018, LIL), w4 = wire([...tyre, ...frame], .018, VIO), w5 = wire(wheels, .012, LIL, .8); truck.add(w1, w2, w3, w4, w5);
const skin = (geo, o) => { const m = new T.Mesh(geo, new T.MeshBasicMaterial({ color: NIGHT.clone().lerp(VIO, .22), transparent: true, opacity: o, side: T.DoubleSide, depthWrite: false })); truck.add(m); return m; };
const bodySkin = skin(new T.BoxGeometry(TX1 - TX0, TY1 - TY0, TZ * 2), .62); bodySkin.position.set((TX0 + TX1) / 2, (TY0 + TY1) / 2, 0);
const sh = new T.Shape(prof.map(a => new T.Vector2(...a))), cg = new T.ExtrudeGeometry(sh, { depth: TZ * 2 - .16, bevelEnabled: false }); cg.translate(0, 0, -TZ + .08); skin(cg, .72);
const glow = (color, s) => { const c = document.createElement('canvas'); c.width = c.height = 64; const x = c.getContext('2d'), g = x.createRadialGradient(32, 32, 0, 32, 32, 32); g.addColorStop(0, '#fff'); g.addColorStop(.25, 'rgba(255,255,255,.55)'); g.addColorStop(1, 'rgba(255,255,255,0)'); x.fillStyle = g; x.fillRect(0, 0, 64, 64); const sp = new T.Sprite(new T.SpriteMaterial({ map: new T.CanvasTexture(c), color, ...add, fog: false })); sp.scale.setScalar(s); return sp; };
[.85, -.85].forEach(z => { const g = glow(LIM, 1.5); g.position.set(-4.8, 1.45, z); truck.add(g); const b = glow(VIO, .9); b.position.set(TX1 + .05, 1.35, z); truck.add(b); });

/* الحمولة */
const cargo = [], cw = .98, slots = []; for (let i = 0; i < 8; i++) for (let j = 0; j < 2; j++) for (let k = 0; k < 2; k++) if (!(j && (i === 7 || (i === 3 && k)))) slots.push([TX0 + .62 + i * 1.07, TY0 + .58 + j * 1.05, k ? .6 : -.6]);
slots.forEach((s, i) => { const g = new T.Group(), h = cw / 2, lime = i % 5 === 1, w = wire(boxSeg(-h, -h, -h, h, h, h), .014, lime ? LIM : VIO), m = new T.Mesh(new T.BoxGeometry(cw, cw, cw), new T.MeshBasicMaterial({ color: lime ? LIM : VIO, transparent: true, opacity: lime ? .5 : .32, depthWrite: false })); g.add(w, m); g.w = w; g.m = m; g.mo = m.material.opacity; g.s = s; g.d = (i * 7 % slots.length) / slots.length; truck.add(g); cargo.push(g); });

/* البوابات على الطريق */
const gates = new T.Group(), gx = [-24, -50, -76]; gx.forEach((x, i) => { const g = wire([[V(x, 0, -4.6), V(x, 6.6, -4.6)], [V(x, 6.6, -4.6), V(x, 6.6, 4.6)], [V(x, 6.6, 4.6), V(x, 0, 4.6)], [V(x, 5.9, -4.6), V(x, 5.9, 4.6)]], .05, i === 1 ? LIM : LIL); gates.add(g); }); S.add(gates);

/* شبكة المدن بإحداثياتها الحقيقية */
const FIX = [['الرياض', 24.71, 46.68], ['جدة', 21.49, 39.19], ['الدمام', 26.42, 50.09], ['المدينة', 24.47, 39.61], ['تبوك', 28.38, 36.57], ['حائل', 27.52, 41.69], ['أبها', 18.22, 42.5], ['جازان', 16.89, 42.55], ['نجران', 17.49, 44.13], ['عرعر', 30.98, 41.04]], RT = document.getElementById('rates'), CITY = (RT ? Object.entries(JSON.parse(RT.textContent).cities).map(([n, c]) => [n, c[0], c[1]]) : FIX).slice(0, 16);
const lo = k => Math.min(...CITY.map(c => c[k])), hi = k => Math.max(...CITY.map(c => c[k])), sc = Math.min(3.5, 47 / Math.max(.5, hi(2) - lo(2)), 53 / Math.max(.5, hi(1) - lo(1))); const at = c => V((c[2] - (lo(2) + hi(2)) / 2) * sc, .1, -(c[1] - (lo(1) + hi(1)) / 2) * sc * 1.08), net = new T.Group(), by = Object.fromEntries(CITY.map(c => [c[0], c])); S.add(net);
(LINKS => { const ok = LINKS.filter(l => by[l[0]] && by[l[1]]); CITY.forEach((c, i) => { if (i && !ok.some(l => l.includes(c[0]))) ok.push([CITY[0][0], c[0]]); }); return ok; })([['الرياض', 'جدة'], ['الرياض', 'الدمام'], ['الرياض', 'حائل'], ['الرياض', 'أبها'], ['الرياض', 'نجران'], ['جدة', 'المدينة'], ['المدينة', 'تبوك'], ['المدينة', 'حائل'], ['حائل', 'عرعر'], ['جدة', 'أبها'], ['أبها', 'جازان'], ['الدمام', 'عرعر']]).forEach(([a, b], i) => { const p = at(by[a]), q = at(by[b]), m = p.clone().add(q).multiplyScalar(.5), n = V(-(q.z - p.z), 0, q.x - p.x).multiplyScalar(i % 2 ? .13 : -.13); m.add(n); const r = ribbon([p, p.clone().lerp(m, .55).add(n.clone().multiplyScalar(.18)), m, m.clone().lerp(q, .45).add(n.clone().multiplyScalar(.18)), q], i < 5 ? 1.9 : 1.4, i < 3 ? LIM : i % 3 ? VIO : LIL, .28, 1); r.material.uniforms.f.value = .002; net.add(r); });
const pins = CITY.map((c, i) => { const g = glow(i ? LIL : LIM, i ? 3.4 : 6); g.position.copy(at(c)); net.add(g); const e = document.createElement('span'); e.textContent = c[0]; cityBox.append(e); return { p: at(c), e, g }; });

/* الكاميرا */
const K = [[0, [-13.5, 4.6, 15.5], [1, 1.9, 0]], [.17, [-10, 4.2, 14], [1, 2, 0]], [.3, [1, 8.6, 19.5], [2.8, 2.5, 0]], [.43, [5.5, 6.6, 18.5], [2.7, 2.2, 0]], [.55, [18, 5.6, -6.4], [-14, 2.2, -1.2]], [.67, [16.5, 4.4, -5.2], [-18, 2.8, -1.2]], [.8, [2, 88, 34], [0, 0, 0]], [1, [0, 98, 14], [0, 0, -1]]];
const P = V(0, 0, 0), L = V(0, 0, 0), look = p => { let i = 0; while (i < K.length - 2 && p > K[i + 1][0]) i++; const t = ease(span(p, K[i][0], K[i + 1][0])); P.fromArray(K[i][1]).lerp(V(...K[i + 1][1]), t); L.fromArray(K[i][2]).lerp(V(...K[i + 1][2]), t); };
let W, H, wide; const size = () => { W = cv.clientWidth; H = cv.clientHeight; wide = W > 900; R.setPixelRatio(window.QSHOT || Math.min(devicePixelRatio, wide ? 1.75 : 1.5)); R.setSize(W, H, false); cam.aspect = W / H; cam.fov = wide ? 38 : 66; cam.setViewOffset(W, H, wide ? W * .19 : 0, wide ? 0 : -H * .16, W, H); cam.updateProjectionMatrix(); };
size(); addEventListener('resize', size);
let mx = 0, my = 0, cx = 0, cy = 0; if (matchMedia('(hover:hover)').matches) addEventListener('pointermove', e => { mx = e.clientX / innerWidth - .5; my = e.clientY / innerHeight - .5; });
const v = V(0, 0, 0);
const draw = (p, t) => {
  caption(p); look(p); cx += (mx - cx) * .05; cy += (my - cy) * .05;
  const drive = span(p, .44, .7), up = ease(span(p, .7, .8)); if (!wide) P.sub(L).multiplyScalar(p > .72 ? 1.06 : 1.22).add(L); cam.position.set(P.x + cx * 3, P.y - cy * 1.6, P.z); cam.lookAt(L);
  trails.forEach(m => { m.material.uniforms.t.value = t * (1 + (road.children.includes(m) ? ease(drive) * 1.6 : 0)); });
  road.children.forEach(m => { m.material.uniforms.o.value = 1 - up; }); road.visible = up < 1;
  truck.visible = up < .98; truck.scale.setScalar(1 - up * .9); truck.position.y = Math.sin(t * 7) * .012;
  const open = ease(span(p, .17, .24)) * (1 - ease(span(p, .45, .5)));
  bodySkin.material.opacity = mix(.62, .06, open); fade(w2, mix(1, .28, open));
  cargo.forEach(g => { const a = ease(span(p, .2 + g.d * .13, .27 + g.d * .14)); g.visible = a > .01 && open > .02; g.position.set(g.s[0] + (1 - a) * 1.5, g.s[1] + (1 - a) * 8, g.s[2]); g.rotation.set((1 - a) * 1.4, (1 - a) * 2.2, 0); fade(g.w, a * open); g.m.material.opacity = g.mo * a * open; });
  gates.visible = drive > .01 && up < .9; gates.position.x = mix(-10, 74, drive); gates.children.forEach(g => fade(g, Math.min(span(drive, 0, .12), 1 - up)));
  net.visible = up > .02; net.children.forEach(m => { if (m.material.uniforms) m.material.uniforms.o.value = ease(span(p, .74, .9)); else m.material.opacity = ease(span(p, .76, .86)); });
  floor.material.uniforms.o.value = 1 + up * 1.6; S.fog.density = mix(.014, .001, up);
  R.render(S, cam);
  const o = ease(span(p, .8, .88)); cityBox.style.opacity = o; if (o > .01) pins.forEach(q => { v.copy(q.p).project(cam); q.e.style.transform = `translate(-50%,0) translate(${((v.x + 1) / 2 * W).toFixed(1)}px,${((1 - v.y) / 2 * H + 10).toFixed(1)}px)`; });
};
const prog = () => { const r = story.getBoundingClientRect(); return clamp(-r.top / Math.max(1, r.height - innerHeight)); };
window.Qafila = { draw, size };
if (window.QSHOT) return;
let cur = prog(), vis = true; new IntersectionObserver(e => { vis = e[0].isIntersecting; }).observe(story);
if (calm) { const f = () => draw(prog(), 3); f(); addEventListener('scroll', f, { passive: true }); addEventListener('resize', f); return; }
const t0 = performance.now(); (function loop() { requestAnimationFrame(loop); if (!vis) return; cur += (prog() - cur) * .09; draw(cur, (performance.now() - t0) / 1000 + 3); })();
})();
