/* Micro Escape — interaksi halaman: tinggi header, filter spot, peta interaktif, animasi muncul saat scroll. */
(function () {
  "use strict";
  const root = document.documentElement;
  root.classList.add("me-js");
  const reduced = matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* Tinggi header → variabel CSS, supaya hero stiker pas satu layar. */
  const header = document.querySelector(".site-header");
  const setHeader = () => root.style.setProperty("--me-header", `${header ? header.offsetHeight : 0}px`);
  setHeader();
  addEventListener("resize", setHeader);

  /* ---- Filter spot: mood × budget × area ---- */
  document.querySelectorAll("[data-me-filter]").forEach((wrap) => {
    const grid = wrap.parentElement.querySelector(".me-spot-grid");
    if (!grid) return;
    const cards = [...grid.querySelectorAll(".me-spot-card")];
    const count = wrap.querySelector(".me-filter-count");
    const empty = wrap.parentElement.querySelector(".me-empty");
    const state = { mood: "all", cost: "all", area: "all" };

    const params = new URLSearchParams(location.search);
    ["mood", "cost", "area"].forEach((k) => { if (params.get(k)) state[k] = params.get(k); });

    const apply = () => {
      let shown = 0;
      cards.forEach((c) => {
        const ok =
          (state.mood === "all" || c.dataset.mood.split(" ").includes(state.mood)) &&
          (state.cost === "all" || Number(c.dataset.cost) <= Number(state.cost)) &&
          (state.area === "all" || c.dataset.area === state.area);
        c.hidden = !ok;
        if (ok) shown++;
      });
      wrap.querySelectorAll("[data-filter]").forEach((b) => {
        b.setAttribute("aria-pressed", String(state[b.dataset.filter] === b.dataset.value));
      });
      if (count) count.textContent = count.dataset.template.replace("%d", shown);
      if (empty) empty.hidden = shown > 0;
    };

    wrap.addEventListener("click", (e) => {
      const b = e.target.closest("[data-filter]");
      if (!b) return;
      state[b.dataset.filter] = b.dataset.value;
      apply();
      const url = new URL(location.href);
      ["mood", "cost", "area"].forEach((k) => (state[k] === "all" ? url.searchParams.delete(k) : url.searchParams.set(k, state[k])));
      history.replaceState(null, "", url);
    });
    apply();
  });

  /* ---- Peta interaktif: klik nama spot, peta Google Maps berpindah ---- */
  document.querySelectorAll("[data-me-map]").forEach((wrap) => {
    const frame = wrap.querySelector("iframe");
    const open = wrap.querySelector(".me-map-open");
    const label = wrap.querySelector(".me-map-label");
    wrap.addEventListener("click", (e) => {
      const b = e.target.closest("[data-q]");
      if (!b) return;
      const q = encodeURIComponent(b.dataset.q);
      frame.src = `https://maps.google.com/maps?q=${q}&z=16&output=embed`;
      frame.title = b.dataset.title;
      open.href = `https://www.google.com/maps/search/?api=1&query=${q}`;
      if (label) label.textContent = b.dataset.name;
      wrap.querySelectorAll("[data-q]").forEach((x) => x.setAttribute("aria-pressed", String(x === b)));
    });
  });

  /* ---- Embed Google Maps menghitung tata letaknya sekali saat dimuat. Kalau ukuran kotaknya
     berubah sesudah itu (lebar layar berubah, HP diputar), peta tampil kecil di pojok.
     Muat ulang peta setelah ukurannya stabil. ---- */
  if ("ResizeObserver" in window) {
    document.querySelectorAll('iframe[src*="maps.google."], iframe[src*="google.com/maps"]').forEach((frame) => {
      let loadedW = 0, loadedH = 0, timer = 0;
      const remember = () => { loadedW = frame.clientWidth; loadedH = frame.clientHeight; };
      frame.addEventListener("load", remember);
      remember(); // iframe bisa saja sudah termuat sebelum skrip ini jalan
      new ResizeObserver(() => {
        if (!loadedW) return;
        if (Math.abs(frame.clientWidth - loadedW) < 40 && Math.abs(frame.clientHeight - loadedH) < 40) return;
        clearTimeout(timer);
        timer = setTimeout(() => { remember(); frame.src = frame.src; }, 400);
      }).observe(frame);
    });
  }

  /* ---- Filter kategori di halaman Ide Aktivitas ---- */
  document.querySelectorAll("[data-me-ideas]").forEach((list) => {
    const bar = list.previousElementSibling;
    if (!bar) return;
    const cards = [...list.children];
    bar.addEventListener("click", (e) => {
      const b = e.target.closest("[data-idea-cat]");
      if (!b) return;
      const cat = b.dataset.ideaCat;
      bar.querySelectorAll("[data-idea-cat]").forEach((x) => x.setAttribute("aria-pressed", String(x === b)));
      cards.forEach((c) => { c.hidden = cat !== "all" && c.dataset.cat !== cat; });
    });
  });

  /* ---- Muncul saat di-scroll ---- */
  if (!reduced && "IntersectionObserver" in window) {
    const targets = document.querySelectorAll(".me-section .me-title, .me-section .me-lede, .me-moods > li, .me-steps > li, .me-routes > li, .me-spot-card, .me-map, .entry-content > .wp-block-table, .me-route-cards > li, .me-tips > li, .me-about-goals > li, .me-about-who > li, .me-about-feats > li, .me-mg");
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (!en.isIntersecting) return;
        en.target.classList.add("is-in");
        io.unobserve(en.target);
      });
    }, { rootMargin: "0px 0px -8% 0px" });
    targets.forEach((t, i) => {
      t.classList.add("me-reveal");
      t.style.setProperty("--me-delay", `${(i % 5) * 70}ms`);
      io.observe(t);
    });
  }
})();
