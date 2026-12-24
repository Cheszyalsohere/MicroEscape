/*
 * Micro Escape — stiker interaktif.
 * Diadaptasi dari template "Sticker Bomb" (HTML/CSS/JS murni) dengan perubahan:
 *  - set stiker baru bertema micro escape Surabaya (kopi, buku, daun, thrift, Tugu Pahlawan, HP "mode tidur", dll.)
 *  - berjalan untuk semua elemen .bomb / .trail di halaman WordPress (bukan id tetap)
 *  - [data-sticker="nama"] di mana pun di halaman otomatis diisi gambar stiker (kartu mood, kartu spot)
 *  - .me-diecut: teks judul diberi bingkai potong ala stiker
 *  - tombol [data-bomb-clear] untuk mengelupas semua stiker
 */
(function () {
  "use strict";

  /* ---- judul bergaya stiker: cincin text-shadow membentuk potongan die-cut ---- */
  const ring = (r, steps, color, dy = 0, blur = 0) => Array.from({ length: steps }, (_, i) => {
    const a = (i / steps) * Math.PI * 2;
    return `${(Math.cos(a) * r).toFixed(3)}em ${(Math.sin(a) * r + dy).toFixed(3)}em ${blur}em ${color}`;
  });
  const diecut = (ink = "#141414") => [
    ...ring(0.012, 12, ink), ...ring(0.026, 24, ink), ...ring(0.06, 32, "#fff"), ...ring(0.095, 40, "#fff"),
    ...ring(0.095, 12, "rgba(0,0,0,0.16)", 0.07, 0.05),
  ].join(", ");
  document.querySelectorAll(".me-diecut").forEach((n) => { n.style.textShadow = diecut(); });

  /* ---- 20 stiker kartun datar dalam kotak 100 × 100 ---- */
  const O = `stroke="#121212" stroke-width="3.2" stroke-linejoin="round" stroke-linecap="round"`;
  const L = (color, w = 3.2) => `stroke="${color}" stroke-width="${w}" stroke-linecap="round" stroke-linejoin="round" fill="none"`;
  const face = (cx, cy, s = 1) =>
    `<ellipse cx="${cx - 9 * s}" cy="${cy - 4 * s}" rx="${3.2 * s}" ry="${4.6 * s}" fill="#121212"/><ellipse cx="${cx + 9 * s}" cy="${cy - 4 * s}" rx="${3.2 * s}" ry="${4.6 * s}" fill="#121212"/><path d="M${cx - 12 * s} ${cy + 6 * s} Q${cx} ${cy + 17 * s} ${cx + 12 * s} ${cy + 6 * s}" fill="none" ${O}/>`;

  const art = {
    // secangkir kopi hangat — coffee shop tenang
    coffee: `<ellipse cx="46" cy="86" rx="36" ry="7" fill="#b07a4f" ${O}/><path d="M72 48c14-3 18 15 1 18" fill="none" stroke="#121212" stroke-width="9" stroke-linecap="round"/><path d="M72 48c14-3 18 15 1 18" ${L("#ff8a3d", 3.5)}/><path d="M20 40h52v24c0 13-11 22-26 22S20 77 20 64z" fill="#ff8a3d" ${O}/><ellipse cx="46" cy="40" rx="26" ry="6" fill="#6b3e26" ${O}/><path d="M30 60c4 6 10 8 16 8" ${L("#fff", 4)} opacity=".7"/><path d="M36 28c-6-6 5-10-1-18M52 28c-6-6 5-10-1-18" ${L("#121212")}/>`,
    // buku terbuka — reading date
    book: `<path d="M6 30v56c16-6 30-4 44 4 14-8 28-10 44-4V30" fill="#3c6bff" ${O}/><path d="M50 26C38 18 22 18 10 22v56c12-4 28-4 40 4z" fill="#fff" ${O}/><path d="M50 26c12-8 28-8 40-4v56c-12-4-28-4-40 4z" fill="#fff" ${O}/><path d="M18 34c8-2 16-2 24 2M18 44c8-2 16-2 24 2M18 54c8-2 16-2 24 2M58 36c8-4 16-4 24-2M58 46c8-4 16-4 24-2M58 56c8-4 16-4 24-2" ${L("#3c6bff", 3)}/>`,
    // daun — butuh udara segar
    leaf: `<path d="M18 82C14 44 40 16 86 14c2 46-22 70-68 68z" fill="#3fd06a" ${O}/><path d="M20 80C38 60 56 42 76 26" ${L("#121212")}/><path d="M42 58l-3-15M55 45l14 2M32 68l-12-2" ${L("#121212", 3)}/><path d="M60 24c6-2 12-2 16-2" ${L("#fff", 4)} opacity=".7"/>`,
    // matahari pagi
    sun: `<path d="M50 6v13M50 81v13M6 50h13M81 50h13M19 19l9 9M72 72l9 9M81 19l-9 9M28 72l-9 9" ${L("#121212", 7)}/><path d="M50 6v13M50 81v13M6 50h13M81 50h13M19 19l9 9M72 72l9 9M81 19l-9 9M28 72l-9 9" ${L("#ffd23f", 3)}/><circle cx="50" cy="50" r="24" fill="#ffd23f" ${O}/>${face(50, 51, 0.8)}`,
    // kamera — street photography
    camera: `<path d="M34 32l6-11h20l6 11" fill="#ff4fa3" ${O}/><rect x="10" y="30" width="80" height="52" rx="11" fill="#ff4fa3" ${O}/><circle cx="50" cy="56" r="18" fill="#fff" ${O}/><circle cx="50" cy="56" r="9" fill="#121212"/><circle cx="54" cy="52" r="3" fill="#fff"/><circle cx="76" cy="41" r="4.5" fill="#ffd23f" ${O}/>`,
    // pensil — sketchwalk
    pencil: `<g transform="rotate(-38 50 50)"><rect x="8" y="40" width="14" height="20" rx="4" fill="#ff8fb3" ${O}/><rect x="22" y="40" width="48" height="20" fill="#ffd23f" ${O}/><path d="M22 50h48" ${L("#e0a800", 3)}/><path d="M70 40l22 10-22 10z" fill="#f2c27b" ${O}/><path d="M85 46.8l7 3.2-7 3.2z" fill="#121212"/></g>`,
    // piringan hitam — vinyl hunting
    vinyl: `<circle cx="50" cy="50" r="40" fill="#161616" ${O}/><circle cx="50" cy="50" r="31" ${L("#3a3a3a", 2)}/><circle cx="50" cy="50" r="24" ${L("#3a3a3a", 2)}/><circle cx="50" cy="50" r="14" fill="#ff2d3d" ${O}/><circle cx="50" cy="50" r="3" fill="#fff4dc"/><path d="M24 34c4-8 11-13 19-15" ${L("#fff", 3.5)} opacity=".5"/>`,
    // kaos — thrifting
    shirt: `<path d="M34 14L10 28l10 19 10-6v45h40V41l10 6 10-19-24-14c-2 8-8 12-16 12s-14-4-16-12z" fill="#7be0a4" ${O}/><path d="M42 50h16M42 60h16" ${L("#121212", 3)}/><path d="M64 70l10-6 8 10-10 6z" fill="#fff4dc" ${O}/>`,
    // tiket — museum hopping
    ticket: `<path d="M8 30h84v13a7 7 0 0 0 0 14v13H8V57a7 7 0 0 0 0-14z" fill="#ffd23f" ${O}/><path d="M68 33v34" stroke="#121212" stroke-width="3" stroke-dasharray="4 5" stroke-linecap="round"/><path d="M38 38l3.5 7.5 8 1-6 5.5 1.6 8-7.1-4-7.1 4 1.6-8-6-5.5 8-1z" fill="#ff2d3d" ${O}/>`,
    // palet cat — galeri seni
    palette: `<path d="M50 12C24 12 10 30 10 50c0 22 18 38 38 38 8 0 10-6 6-12-4-6 0-12 8-12h10c10 0 18-8 18-18 0-20-18-34-40-34z" fill="#fff4dc" ${O}/><circle cx="30" cy="38" r="7" fill="#ff2d3d" ${O}/><circle cx="50" cy="27" r="7" fill="#3c6bff" ${O}/><circle cx="70" cy="35" r="7" fill="#ffd23f" ${O}/><circle cx="27" cy="60" r="7" fill="#3fd06a" ${O}/>`,
    // pin peta
    pin: `<path d="M50 92C30 66 20 52 20 39a30 30 0 0 1 60 0c0 13-10 27-30 53z" fill="#ff2d3d" ${O}/><circle cx="50" cy="39" r="12" fill="#fff" ${O}/><path d="M32 26c3-5 8-8 13-9" ${L("#fff", 4)} opacity=".6"/>`,
    // headphone — me time
    headphones: `<path d="M18 62V50a32 32 0 0 1 64 0v12" ${L("#121212", 10)}/><path d="M18 62V50a32 32 0 0 1 64 0v12" ${L("#c9b8ff", 4)}/><rect x="8" y="52" width="20" height="32" rx="9" fill="#c9b8ff" ${O}/><rect x="72" y="52" width="20" height="32" rx="9" fill="#c9b8ff" ${O}/>`,
    // HP "mode tidur" — kurangi screentime
    phone: `<rect x="27" y="8" width="46" height="84" rx="11" fill="#141414" ${O}/><rect x="33" y="18" width="34" height="62" rx="5" fill="#c9b8ff"/><path d="M41 38h12L41 52h12" ${L("#141414", 4)}/><path d="M55 26h7l-7 8h7" ${L("#141414", 3)}/><circle cx="50" cy="86" r="2.5" fill="#fff4dc"/>`,
    // pohon — taman kota
    tree: `<rect x="43" y="58" width="14" height="30" rx="3" fill="#a0683f" ${O}/><circle cx="50" cy="42" r="30" fill="#2fb36a" ${O}/><circle cx="36" cy="34" r="6" fill="#7be0a4"/><circle cx="62" cy="48" r="4" fill="#7be0a4"/><path d="M26 90h48" ${L("#121212")}/>`,
    // jurnal — journaling
    journal: `<rect x="20" y="10" width="60" height="80" rx="7" fill="#ff8fb3" ${O}/><path d="M32 10v80" ${L("#121212")}/><rect x="42" y="26" width="28" height="14" rx="3" fill="#fff4dc" ${O}/><path d="M74 60l10-4v34l-10-4z" fill="#ffd23f" ${O}/><path d="M46 56c6-4 12 4 18 0" ${L("#121212", 3)}/>`,
    // Tugu Pahlawan — ikon Surabaya
    monument: `<circle cx="70" cy="28" r="14" fill="#ffd23f" ${O}/><path d="M45 84l3-68 2-8 2 8 3 68z" fill="#fff4dc" ${O}/><path d="M46.5 50h7M47.2 34h5.6" ${L("#121212", 2.6)}/><rect x="24" y="82" width="52" height="10" rx="3" fill="#ff7a3d" ${O}/>`,
    // dari template asli
    heart: `<path d="M50 86C20 66 9 47 17 30c8-15 26-14 33 1 7-15 25-16 33-1 8 17-3 36-33 56z" fill="#ff2d55" ${O}/><path d="M28 32c4-5 10-5 13 0" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round"/>`,
    smiley: `<circle cx="50" cy="50" r="38" fill="#ffd400" ${O}/>${face(50, 50, 1.25)}`,
    daisy: `${[0, 45, 90, 135, 180, 225, 270, 315].map((r) => `<ellipse cx="50" cy="24" rx="11" ry="18" transform="rotate(${r} 50 50)" fill="#fff" ${O}/>`).join("")}<circle cx="50" cy="50" r="17" fill="#ffd400" ${O}/>${face(50, 50, 0.62)}`,
    sparkle: `<path d="M50 6c4 26 18 40 44 44-26 4-40 18-44 44-4-26-18-40-44-44 26-4 40-18 44-44z" fill="#3fd0ff" ${O}/><path d="M50 30c2 10 8 16 18 18" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" opacity=".7"/>`,
  };
  const stickerNames = Object.keys(art);

  const cutFilter = (lift, fill) => `<filter id="cut" x="-25%" y="-25%" width="150%" height="150%"><feMorphology in="SourceAlpha" operator="dilate" radius="5.5" result="edge"/><feFlood flood-color="${fill}"/><feComposite in2="edge" operator="in" result="border"/>${lift === null ? "" : `<feGaussianBlur in="edge" stdDeviation="${3.5 * lift}"/><feOffset dy="${4 * lift}" result="blur"/><feFlood flood-color="#000000" flood-opacity="${0.45 * lift}"/><feComposite in2="blur" operator="in" result="shadow"/><feMerge><feMergeNode in="shadow"/><feMergeNode in="border"/><feMergeNode in="SourceGraphic"/></feMerge>`}</filter>`;
  const svgURL = (name, filter) => `data:image/svg+xml;charset=utf-8,${encodeURIComponent(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="-12 -12 124 124" width="248" height="248"><defs>${filter}</defs><g filter="url(#cut)">${art[name]}</g></svg>`)}`;
  /** Satu stiker berbingkai putih dan berbayang sebagai data URL. lift: 1 melayang, 0.5 menempel. */
  const sticker = (name, lift = 1) => svgURL(name, cutFilter(lift, "#ffffff"));
  /** Bentuk potongan stiker (termasuk bingkai), terisi penuh: masker untuk sisi belakangnya. */
  const outline = (name) => svgURL(name, cutFilter(null, "#000000"));

  /* ---- [data-sticker]: isi elemen dengan gambar stiker (kartu mood & spot) ---- */
  document.querySelectorAll("[data-sticker]").forEach((n) => {
    const name = art[n.dataset.sticker] ? n.dataset.sticker : "sparkle";
    const img = document.createElement("img");
    img.src = sticker(name, 0.7);
    img.alt = "";
    img.draggable = false;
    img.setAttribute("aria-hidden", "true");
    n.append(img);
  });

  /* ---- sticker bomb ---- */
  const EDGE = 0.44;
  const CONTROL = "a, button, input, textarea, select, label, [data-bomb-ignore]";
  const rand = (n) => { const x = Math.sin(n * 127.1 + 311.7) * 43758.5453; return x - Math.floor(x); };
  const clamp = (v, lo, hi) => Math.min(hi, Math.max(lo, v));

  // Bagian kotak [0, s]² di satu sisi garis lewat m dengan normal n.
  const halfBox = (s, m, n, keep) => {
    const box = [[0, 0], [s, 0], [s, s], [0, s]];
    const side = (p) => ((p[0] - m[0]) * n[0] + (p[1] - m[1]) * n[1]) * keep;
    const out = [];
    box.forEach((a, i) => {
      const b = box[(i + 1) % 4];
      const fa = side(a), fb = side(b);
      if (fa >= 0) out.push(a);
      if (fa >= 0 !== fb >= 0) { const t = fa / (fa - fb); out.push([a[0] + (b[0] - a[0]) * t, a[1] + (b[1] - a[1]) * t]); }
    });
    return out.length < 3 ? "polygon(0 0, 0 0, 0 0)" : `polygon(${out.map((p) => `${p[0].toFixed(1)}px ${p[1].toFixed(1)}px`).join(", ")})`;
  };

  /**
   * Klik di mana saja: stiker ditempel di titik klik. Stiker berikutnya ikut di bawah kursor.
   * Arahkan kursor ke stiker: ujungnya terangkat; tarik untuk mengelupas; tarik cukup jauh dan stiker lepas.
   */
  function StickerBomb(el, opts = {}) {
    const { initial = 8, limit = 24, size = 1 } = opts;
    const root = el.querySelector(".bomb-layer");
    const hand = el.querySelector(".bomb-hand");
    const settings = { limit, size };
    const faces = stickerNames.map((name) => ({ src: sticker(name, 0.45), mask: outline(name), held: sticker(name) }));
    const reduced = matchMedia("(prefers-reduced-motion: reduce)").matches;
    const all = [];

    // Dek acak supaya gambar yang sama tidak muncul dua kali berturut-turut.
    let deck = [], last = -1;
    const draw = () => {
      if (!deck.length) {
        deck = faces.map((_, i) => i).sort(() => Math.random() - 0.5);
        if (deck[deck.length - 1] === last && deck.length > 1) deck.unshift(deck.pop());
      }
      last = deck.pop();
      return last;
    };
    let next = draw();
    hand.src = faces[next].held;

    const box = () => el.getBoundingClientRect();
    const sizeFor = (w, h) => (w < 640 ? clamp(w * 0.25, 68, 150) : clamp(Math.min(w, h) * 0.22, 90, 220)) * settings.size;

    const make = (fi, fx, fy, rot, k, born) => {
      const node = document.createElement("div");
      node.className = "stk";
      node.style.opacity = "0";
      const front = document.createElement("img");
      front.src = faces[fi].src; front.alt = ""; front.draggable = false; front.className = "stk-front";
      const flap = document.createElement("div");
      flap.className = "stk-flap"; flap.style.display = "none";
      const back = document.createElement("div");
      back.className = "stk-back";
      back.style.maskImage = `url("${faces[fi].mask}")`;
      back.style.webkitMaskImage = `url("${faces[fi].mask}")`;
      const through = document.createElement("img");
      through.src = faces[fi].src; through.alt = ""; through.className = "stk-through";
      back.append(through); flap.append(back); node.append(front, flap); root.append(node);
      const s = { el: node, front, flap, back, fx, fy, rot, k, born, tumble: Math.random() < 0.5 ? -1 : 1, d: [0, 0], dv: [0, 0], aim: [1, 0], off: null };
      all.push(s);
      return s;
    };

    const peelOff = (s, vx, vy, now) => {
      const len = Math.hypot(s.d[0], s.d[1]);
      const a = Math.random() * Math.PI * 2;
      s.off = { at: now, vx: clamp(vx, -1600, 1600), vy: clamp(vy, -1600, 1600) - 420, spin: (Math.random() - 0.5) * 160, dir: len > 1 ? [s.d[0] / len, s.d[1] / len] : [Math.cos(a), Math.sin(a)] };
      root.append(s.el);
    };

    const slap = (x, y, now) => {
      const b = box();
      make(next, x / b.width, y / b.height, (Math.random() - 0.5) * 44, 0.85 + Math.random() * 0.3, now);
      next = draw();
      hand.src = faces[next].held;
      handPop = 0;
      const stuck = all.filter((s) => !s.off);
      const cap = b.width < 640 ? Math.min(settings.limit, 12) : settings.limit;
      stuck.slice(0, Math.max(0, stuck.length - cap)).forEach((s) => peelOff(s, (Math.random() - 0.5) * 300, -80, now));
    };

    const local = (s, x, y, w, h, S) => {
      const vx = x - s.fx * w, vy = y - s.fy * h, r = (-s.rot * Math.PI) / 180;
      return [(vx * Math.cos(r) - vy * Math.sin(r)) / s.k + S / 2, (vx * Math.sin(r) + vy * Math.cos(r)) / s.k + S / 2];
    };
    const hit = (x, y) => {
      const b = box(), S = sizeFor(b.width, b.height);
      for (let i = all.length - 1; i >= 0; i--) {
        const s = all[i];
        if (s.off) continue;
        const p = local(s, x, y, b.width, b.height, S);
        if (Math.hypot(p[0] - S / 2, p[1] - S / 2) < S * 0.46) return s;
      }
      return null;
    };

    const pointer = { x: 0, y: 0, hx: 0, hy: 0, show: false, over: false, vx: 0, vy: 0, t: 0 };
    let handPop = 1, drag = null, press = null, hovered = null;
    const at = (e) => { const b = box(); return [e.clientX - b.left, e.clientY - b.top]; };
    const onMove = (e) => {
      const [x, y] = at(e);
      const now = performance.now(), dt = Math.max(1, now - pointer.t) / 1000;
      pointer.vx += ((x - pointer.x) / dt - pointer.vx) * 0.4;
      pointer.vy += ((y - pointer.y) / dt - pointer.vy) * 0.4;
      pointer.x = x; pointer.y = y; pointer.t = now;
      pointer.show = e.pointerType !== "touch";
      pointer.over = !!e.target.closest(CONTROL);
      if (drag) drag.moved = Math.max(drag.moved, Math.hypot(x - drag.sx, y - drag.sy));
    };
    const onDown = (e) => {
      if (e.button !== 0 || e.target.closest(CONTROL)) return;
      onMove(e);
      const [x, y] = at(e);
      const s = hit(x, y);
      e.preventDefault();
      if (s) {
        const b = box();
        drag = { s, id: e.pointerId, from: local(s, x, y, b.width, b.height, sizeFor(b.width, b.height)), d0: [...s.d], sx: x, sy: y, moved: 0 };
        el.setPointerCapture(e.pointerId);
        root.append(s.el);
        all.splice(all.indexOf(s), 1); all.push(s);
      } else press = { x, y };
    };
    const onUp = (e) => {
      const now = performance.now();
      if (drag && e.pointerId === drag.id) {
        const { s, moved } = drag;
        drag = null;
        const S = sizeFor(box().width, box().height);
        if (moved < 6) slap(pointer.x, pointer.y, now);
        else if (Math.hypot(s.d[0], s.d[1]) > S * 0.55) peelOff(s, pointer.vx, pointer.vy, now);
      } else if (press && e.type === "pointerup") {
        const [x, y] = at(e);
        if (Math.hypot(x - press.x, y - press.y) < 8) slap(x, y, now);
      }
      press = null;
    };
    el.addEventListener("pointermove", onMove);
    el.addEventListener("pointerdown", onDown);
    el.addEventListener("pointerup", onUp);
    el.addEventListener("pointercancel", () => { drag = null; press = null; });
    el.addEventListener("pointerleave", () => { pointer.show = false; });

    // Tombol "bersihkan": semua stiker dikelupas sekaligus.
    const clear = el.querySelector("[data-bomb-clear]");
    if (clear) clear.addEventListener("click", () => {
      const now = performance.now();
      all.filter((s) => !s.off).forEach((s, i) => peelOff(s, (Math.random() - 0.5) * 600, -200 - i * 10, now));
      wake();
    });

    // Stiker pertama ditempel satu per satu saat section pertama kali terlihat.
    let visible = false, seeded = false;
    new IntersectionObserver(([e]) => {
      visible = e.isIntersecting;
      if (!visible || seeded) return;
      seeded = true;
      const now = performance.now();
      for (let i = 0; i < initial; i++) {
        const a = (i / Math.max(1, initial)) * Math.PI * 2 + (rand(i) - 0.5) * 0.6 - Math.PI / 2;
        const r = 0.8 + rand(i + 40) * 0.32;
        make(draw(), clamp(0.5 + Math.cos(a) * 0.43 * r, 0.05, 0.95), clamp(0.5 + Math.sin(a) * 0.41 * r, 0.07, 0.93), (rand(i + 80) - 0.5) * 44, 0.85 + rand(i + 120) * 0.3, now + 300 + i * 130);
      }
      next = draw();
      hand.src = faces[next].held;
    }).observe(el);

    // Hanya berjalan saat terlihat; dengan reduced motion hanya sebentar setelah ada input.
    let then = performance.now(), running = false, onScreen = true, quiet = performance.now() + 1500;
    const wake = () => {
      quiet = performance.now() + 1500;
      if (running || !onScreen) return;
      running = true;
      requestAnimationFrame(tick);
    };
    new IntersectionObserver(([e]) => { onScreen = e.isIntersecting; wake(); }, { rootMargin: "100px" }).observe(el);
    el.addEventListener("pointermove", wake, { passive: true });
    el.addEventListener("pointerdown", wake, { passive: true });
    el.addEventListener("wheel", wake, { passive: true });
    addEventListener("scroll", wake, { passive: true });
    addEventListener("resize", wake);

    // Menggambar lipatan: bagian yang masih menempel di sisi jauh garis lipat, flap dicerminkan.
    const fold = (s, S) => {
      const len = Math.hypot(s.d[0], s.d[1]);
      if (len < 0.6) {
        if (s.flap.style.display !== "none") { s.flap.style.display = "none"; s.front.style.clipPath = ""; }
        return;
      }
      const n = [s.d[0] / len, s.d[1] / len], c = S / 2;
      const m = [c - EDGE * S * n[0] + s.d[0] / 2, c - EDGE * S * n[1] + s.d[1] / 2];
      s.front.style.clipPath = halfBox(S, m, n, 1);
      s.flap.style.display = "";
      const mn = m[0] * n[0] + m[1] * n[1];
      s.back.style.transform = `matrix(${1 - 2 * n[0] * n[0]}, ${-2 * n[0] * n[1]}, ${-2 * n[0] * n[1]}, ${1 - 2 * n[1] * n[1]}, ${2 * mn * n[0]}, ${2 * mn * n[1]})`;
      s.back.style.clipPath = halfBox(S, m, n, -1);
      const angle = Math.atan2(-n[0], n[1]);
      const span = S * (Math.abs(n[0]) + Math.abs(n[1]));
      const s0 = (m[0] - (c + (n[0] * span) / 2)) * -n[0] + (m[1] - (c + (n[1] * span) / 2)) * -n[1];
      s.back.style.backgroundImage = `linear-gradient(${angle.toFixed(4)}rad, rgba(255,255,255,0) ${s0.toFixed(1)}px, rgba(255,255,255,0.85) ${(s0 + 1).toFixed(1)}px, rgba(255,255,255,0) ${(s0 + S * 0.16).toFixed(1)}px, rgba(0,0,0,0.16) ${(s0 + S * 0.75).toFixed(1)}px)`;
    };

    const tick = (now) => {
      if (!onScreen || (reduced && now > quiet)) { running = false; return; }
      requestAnimationFrame(tick);
      const dt = Math.min(0.05, (now - then) / 1000);
      then = now;
      if (!visible) return;
      const b = box(), w = b.width, h = b.height, S = sizeFor(w, h);

      // Stiker berikutnya ikut di bawah kursor; disembunyikan di atas stiker atau tombol.
      const showHand = pointer.show && !pointer.over && !hovered && !drag;
      const follow = 1 - Math.exp(-dt * 18);
      pointer.hx += (pointer.x - pointer.hx) * follow;
      pointer.hy += (pointer.y - pointer.hy) * follow;
      handPop += ((showHand ? 1 : 0) - handPop) * (1 - Math.exp(-dt * 12));
      hand.style.width = `${S * 0.42}px`;
      hand.style.opacity = handPop.toFixed(3);
      hand.style.transform = `translate3d(${(pointer.hx + 14).toFixed(1)}px, ${(pointer.hy + 14).toFixed(1)}px, 0) rotate(${(Math.sin(now / 600) * 8).toFixed(2)}deg) scale(${(0.6 + 0.4 * handPop).toFixed(3)})`;

      hovered = drag ? drag.s : pointer.show && !pointer.over ? hit(pointer.x, pointer.y) : null;
      el.style.cursor = drag ? "grabbing" : hovered ? "grab" : "";

      for (let i = all.length - 1; i >= 0; i--) {
        const s = all[i];
        let x = s.fx * w, y = s.fy * h, rot = s.rot, scale = s.k, alpha = 1;
        // Ditempel: jatuh cepat dari atas, lalu sedikit gepeng saat mendarat.
        const t = (now - s.born) / 1000;
        if (t < 0) { s.el.style.opacity = "0"; continue; }
        if (!reduced) {
          if (t < 0.17) {
            const e = (t / 0.17) ** 2;
            scale *= 1.6 - 0.6 * e;
            alpha = Math.min(1, t / 0.05);
            rot += (1 - e) * 16 * s.tumble;
          } else {
            const u = t - 0.17;
            scale *= 1 - 0.13 * Math.exp(-u * 10) * Math.sin(u * 24);
          }
        }
        // Kelupas: ditarik, terangkat saat hover, terlepas, atau kembali rata.
        if (s.off) {
          const u = (now - s.off.at) / 1000;
          const len = Math.hypot(s.d[0], s.d[1]);
          const grow = Math.min(len + dt * S * (5 + u * 14), S * 2.2);
          s.d = [s.off.dir[0] * grow, s.off.dir[1] * grow];
          if (reduced) alpha = Math.max(0, 1 - u / 0.3);
          else {
            x += s.off.vx * u;
            y += s.off.vy * u + 1100 * u * u;
            rot += s.off.spin * u;
            scale *= 1 + Math.min(u, 0.4) * 0.8;
            alpha = Math.max(0, 1 - Math.max(0, u - 0.4) / 0.5);
          }
          if (alpha <= 0) { s.el.remove(); all.splice(i, 1); continue; }
        } else if (drag && drag.s === s) {
          const p = local(s, pointer.x, pointer.y, w, h, S);
          s.d = [drag.d0[0] + p[0] - drag.from[0], drag.d0[1] + p[1] - drag.from[1]];
          s.dv = [0, 0];
          if (Math.hypot(s.d[0], s.d[1]) > S * 1.25) { drag = null; peelOff(s, pointer.vx, pointer.vy, now); }
        } else {
          let aim = [0, 0];
          if (hovered === s) {
            const p = local(s, pointer.x, pointer.y, w, h, S);
            const ox = p[0] - S / 2, oy = p[1] - S / 2, ol = Math.hypot(ox, oy);
            if (ol > S * 0.1) s.aim = [ox / ol, oy / ol];
            aim = [-s.aim[0] * S * 0.17, -s.aim[1] * S * 0.17];
          }
          for (const k of [0, 1]) {
            s.dv[k] += (-(s.d[k] - aim[k]) * 260 - s.dv[k] * 24) * dt;
            s.d[k] += s.dv[k] * dt;
          }
        }
        s.el.style.width = `${S}px`;
        s.el.style.height = `${S}px`;
        s.el.style.opacity = alpha.toFixed(3);
        s.el.style.transform = `translate3d(${(x - S / 2).toFixed(1)}px, ${(y - S / 2).toFixed(1)}px, 0) rotate(${rot.toFixed(2)}deg) scale(${scale.toFixed(3)})`;
        fold(s, S);
      }
    };
    wake();
  }

  /* ---- sticker trail ---- */
  const TRAIL_CONTROL = "a, button, input, textarea, select, label, [data-trail-ignore]";
  const POOL = 64;
  const backEase = (t) => 1 + 2.7 * (t - 1) ** 3 + 1.7 * (t - 1) ** 2;

  /**
   * Kursor meninggalkan jejak stiker. Pelan: garis rapi; cepat: menyembur; klik: segenggam stiker.
   * Saat diam, "autopilot" menggambar angka delapan.
   */
  function StickerTrail(el, opts = {}) {
    const settings = { size: 1, life: 1.1, density: 1, autopilot: true, ...opts };
    const root = el.querySelector(".trail-layer");
    const faces = stickerNames.map((name) => sticker(name, 0.8));
    const reduced = matchMedia("(prefers-reduced-motion: reduce)").matches;
    let w = el.clientWidth, h = el.clientHeight;
    const unit = () => (w < 640 ? clamp(w * 0.2, 56, 110) : clamp(Math.min(w, h) * 0.15, 68, 150)) * settings.size;

    const pool = Array.from({ length: POOL }, () => {
      const img = document.createElement("img");
      img.alt = ""; img.draggable = false; img.style.opacity = "0";
      root.append(img);
      return { el: img, live: false, x: 0, y: 0, vx: 0, vy: 0, rot: 0, spin: 0, k: 1, born: 0, drop: 0, falling: false };
    });
    let deck = [];
    const draw = () => { if (!deck.length) deck = faces.map((_, i) => i).sort(() => Math.random() - 0.5); return deck.pop(); };

    const stamp = (x, y, vx, vy, now, hang = settings.life) => {
      let bit = pool.find((b) => !b.live);
      if (!bit) bit = pool.reduce((a, b) => (a.born < b.born ? a : b));
      const src = faces[draw()];
      if (bit.el.getAttribute("src") !== src) bit.el.src = src;
      root.append(bit.el);
      Object.assign(bit, { live: true, x, y, vx, vy, rot: (Math.random() - 0.5) * 50, spin: 0, k: 0.8 + Math.random() * 0.35, born: now, drop: now + hang * 1000 * (0.85 + Math.random() * 0.3), falling: false });
    };

    const pen = { x: 0, y: 0, has: false, carry: 0 };
    const trace = (x, y, speed, dx, dy, now) => {
      if (!pen.has) { pen.x = x; pen.y = y; pen.has = true; return; }
      const S = unit();
      const fast = clamp((speed - 500) / 2000, 0, 1);
      const gap = (S * (0.62 + fast * 0.25)) / settings.density;
      const sx = x - pen.x, sy = y - pen.y, len = Math.hypot(sx, sy);
      let along = gap - pen.carry;
      while (along <= len) {
        const f = along / len;
        const side = (Math.random() - 0.5) * 2;
        const fling = reduced ? 0 : fast;
        stamp(pen.x + sx * f, pen.y + sy * f, (dx * 0.35 - dy * side * 0.4) * fling, (dy * 0.35 + dx * side * 0.4) * fling, now);
        along += gap;
      }
      pen.carry = len - (along - gap);
      pen.x = x; pen.y = y;
    };
    const burst = (x, y, now) => {
      for (let i = 0; i < 7; i++) {
        const a = (i / 7) * Math.PI * 2 + Math.random() * 0.6;
        const v = reduced ? 0 : 500 + Math.random() * 500;
        stamp(x, y, Math.cos(a) * v, Math.sin(a) * v - (reduced ? 0 : 200), now, settings.life * 0.6);
      }
    };

    let lastHuman = -1e9, press = null;
    const last = { x: 0, y: 0, t: 0 };
    const at = (e) => { const b = el.getBoundingClientRect(); return [e.clientX - b.left, e.clientY - b.top]; };
    el.addEventListener("pointermove", (e) => {
      if (e.pointerType === "touch" && !e.buttons) return;
      const [x, y] = at(e);
      const now = performance.now();
      if (now - lastHuman > 400) pen.has = false;
      lastHuman = now;
      const dt = Math.max(4, now - last.t) / 1000;
      const dx = (x - last.x) / dt, dy = (y - last.y) / dt;
      last.x = x; last.y = y; last.t = now;
      trace(x, y, Math.hypot(dx, dy), clamp(dx, -3000, 3000), clamp(dy, -3000, 3000), now);
    });
    el.addEventListener("pointerdown", (e) => { if (e.button !== 0 || e.target.closest(TRAIL_CONTROL)) return; const [x, y] = at(e); press = { x, y }; });
    el.addEventListener("pointerup", (e) => {
      if (!press) return;
      const [x, y] = at(e);
      if (Math.hypot(x - press.x, y - press.y) < 8) { lastHuman = performance.now(); burst(x, y, lastHuman); }
      press = null;
    });
    el.addEventListener("pointerleave", () => { pen.has = false; });

    let visible = false;
    new IntersectionObserver(([e]) => { visible = e.isIntersecting; if (visible) el.classList.add("seen"); }).observe(el);

    let auto = 0, autoOn = false, then = performance.now(), running = false, onScreen = true, quiet = performance.now() + 1500;
    const wake = () => {
      quiet = performance.now() + 1500;
      if (running || !onScreen) return;
      running = true;
      requestAnimationFrame(tick);
    };
    new IntersectionObserver(([e]) => { onScreen = e.isIntersecting; wake(); }, { rootMargin: "100px" }).observe(el);
    el.addEventListener("pointermove", wake, { passive: true });
    el.addEventListener("pointerdown", wake, { passive: true });
    el.addEventListener("wheel", wake, { passive: true });
    addEventListener("scroll", wake, { passive: true });
    addEventListener("resize", wake);

    const tick = (now) => {
      if (!onScreen || (reduced && now > quiet)) { running = false; return; }
      requestAnimationFrame(tick);
      const dt = Math.min(0.05, (now - then) / 1000);
      then = now;
      if (!visible) return;
      w = el.clientWidth; h = el.clientHeight;
      const S = unit();
      const idle = now - lastHuman > 2200;
      if (settings.autopilot && !reduced && idle) {
        if (!autoOn) pen.has = false;
        autoOn = true;
        auto += dt * 1.3;
        const ax = w / 2 + Math.sin(auto * 0.8) * w * 0.38;
        const ay = h / 2 + Math.sin(auto * 1.6) * h * 0.26;
        const vx = Math.cos(auto * 0.8) * 0.8 * 1.3 * w * 0.38;
        const vy = Math.cos(auto * 1.6) * 1.6 * 1.3 * h * 0.26;
        trace(ax, ay, Math.hypot(vx, vy) * 0.5, 0, 0, now);
      } else if (autoOn) autoOn = false;

      for (const b of pool) {
        if (!b.live) continue;
        const t = (now - b.born) / 1000;
        let scale = b.k, alpha = 1;
        if (!reduced) scale *= backEase(Math.min(1, t / 0.32));
        const damp = Math.exp(-dt * 4.5);
        if (!b.falling && now >= b.drop) {
          b.falling = true;
          b.vy = reduced ? 0 : -180 - Math.random() * 220;
          b.spin = (Math.random() - 0.5) * 420;
        }
        if (b.falling) {
          const u = (now - b.drop) / 1000;
          if (reduced) alpha = Math.max(0, 1 - u / 0.35);
          else {
            b.vy += 2400 * dt;
            b.vx *= Math.exp(-dt * 0.8);
            b.rot += b.spin * dt;
            alpha = Math.max(0, 1 - Math.max(0, u - 0.45) / 0.35);
          }
        } else {
          b.vx *= damp; b.vy *= damp;
          b.rot += Math.sin(t * 7 + b.k * 20) * 6 * dt;
        }
        b.x += b.vx * dt;
        b.y += b.vy * dt;
        if (alpha <= 0 || b.y - S > h) { b.live = false; b.el.style.opacity = "0"; continue; }
        b.el.style.width = `${S}px`;
        b.el.style.opacity = alpha.toFixed(3);
        b.el.style.transform = `translate3d(${(b.x - S / 2).toFixed(1)}px, ${(b.y - S / 2).toFixed(1)}px, 0) rotate(${b.rot.toFixed(2)}deg) scale(${scale.toFixed(3)})`;
      }
    };
    wake();
  }

  /* ---- boot: opsi dibaca dari data-attribute tiap section ---- */
  document.querySelectorAll(".bomb").forEach((el) => StickerBomb(el, {
    initial: Number(el.dataset.initial || 8),
    limit: Number(el.dataset.limit || 24),
    size: Number(el.dataset.size || 1),
  }));
  document.querySelectorAll(".trail").forEach((el) => StickerTrail(el, {
    size: Number(el.dataset.size || 1),
    life: Number(el.dataset.life || 1.1),
    density: Number(el.dataset.density || 1),
    autopilot: el.dataset.autopilot !== "false",
  }));

  window.MEStickers = { names: stickerNames, sticker };
})();
