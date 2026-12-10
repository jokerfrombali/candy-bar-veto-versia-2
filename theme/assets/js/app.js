/* CandyBar v2 — интерфейс для всех вариантов. Работает и в WordPress, и в статической копии (CB.static). */
(() => {
  'use strict';
  const CB = window.CB || {};
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const on = (ev, sel, fn) => document.addEventListener(ev, (e) => { const t = e.target.closest(sel); if (t) fn(e, t); });
  const rub = (v) => Math.round(v).toLocaleString('ru-RU').replace(/,/g, ' ') + ' ₽';
  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const store = {
    get: (k, d) => { try { return JSON.parse(localStorage.getItem(k)) ?? d; } catch (_) { return d; } },
    set: (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch (_) {} },
  };
  const plural = (n, a, b, c) => { n = Math.abs(n) % 100; const n1 = n % 10; if (n > 10 && n < 20) return c; if (n1 > 1 && n1 < 5) return b; return n1 === 1 ? a : c; };
  const ICON = {
    minus: '<svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M5 12h14"/></svg>',
    plus: '<svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>',
    bag: '<svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>',
    close: '<svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>',
    heart: '<svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M12 20s-7-4.4-9.2-8.6C1.2 8.3 3 4.5 6.6 4.5c2.1 0 3.5 1.2 5.4 3.3 1.9-2.1 3.3-3.3 5.4-3.3 3.6 0 5.4 3.8 3.8 6.9C19 15.6 12 20 12 20Z"/></svg>',
    cart: '<svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6.2"/><circle cx="10" cy="20.5" r="1.3"/><circle cx="17" cy="20.5" r="1.3"/></svg>',
  };
  const asset = (u) => (CB.static && CB.root && u && u.startsWith('/') && !u.startsWith(CB.root) ? CB.root.replace(/\/$/, '') + u : u);
  const url = (u) => (CB.static && CB.vbase && u && u.startsWith('/') && !u.startsWith(CB.vbase) ? CB.vbase.replace(/\/$/, '') + u : u);

  /* ---------- оверлей, шторки, модалки ---------- */
  const overlay = $('.overlay');
  let openEl = null;
  function openLayer(el) {
    closeLayer();
    el.hidden = false;
    if (!el.classList.contains('modal')) overlay.hidden = false;
    document.body.classList.add('lock');
    openEl = el;
    const f = el.querySelector('input:not([type=hidden]):not([type=range]), button');
    if (f && el.classList.contains('modal')) setTimeout(() => f.focus(), 50);
  }
  function closeLayer() {
    if (!openEl) return;
    openEl.hidden = true;
    overlay.hidden = true;
    document.body.classList.remove('lock');
    openEl = null;
  }
  on('click', '[data-close]', (e, t) => { if (t.classList.contains('overlay') || t.closest('.drawer,.modal')) closeLayer(); });
  on('click', '.modal', (e, t) => { if (e.target === t) closeLayer(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { closeLayer(); closeMega(); closeFilters(); } });
  on('click', '[data-open-menu]', () => {
    const m = $('#menu');
    const ms = $('.menu-search', m);
    if (ms && !ms.firstChild) { const s = $('form[data-search]'); if (s) { const c = s.cloneNode(true); ms.appendChild(c); initSearch(c); } }
    openLayer(m);
  });
  on('click', '[data-open-cart]', () => { renderCart(); openLayer($('#cart')); });
  on('click', '[data-open-search]', () => {
    const bar = $('.searchbar');
    if (bar) { bar.hidden = !bar.hidden; if (!bar.hidden) $('input[type=search]', bar).focus(); return; }
    const inp = $('.hdr input[type=search]');
    if (inp) { window.scrollTo({ top: 0, behavior: 'smooth' }); inp.focus(); }
  });

  /* ---------- шапка: тень и мегаменю ---------- */
  const hdr = $('.hdr');
  const setH = () => hdr && document.documentElement.style.setProperty('--hdr-total', hdr.offsetHeight + 'px');
  setH(); addEventListener('resize', setH);
  addEventListener('scroll', () => hdr && hdr.classList.toggle('scrolled', scrollY > 10), { passive: true });
  const megaBtn = $('[data-mega]');
  const mega = $('.mega');
  function closeMega() { if (mega && !mega.hidden) { mega.hidden = true; megaBtn.setAttribute('aria-expanded', 'false'); } }
  if (megaBtn && mega) {
    megaBtn.addEventListener('click', () => { const open = mega.hidden; mega.hidden = !open; megaBtn.setAttribute('aria-expanded', String(open)); });
    $$('[data-mega-i]', mega).forEach((a) => a.addEventListener('mouseenter', () => {
      $$('[data-mega-i]', mega).forEach((x) => x.classList.toggle('on', x === a));
      $$('[data-mega-p]', mega).forEach((p) => { p.hidden = p.dataset.megaP !== a.dataset.megaI; });
    }));
    document.addEventListener('click', (e) => { if (!e.target.closest('.mega,[data-mega]')) closeMega(); });
  }

  /* ---------- слайдер главной (A) ---------- */
  $$('[data-slider]').forEach((s) => {
    const slides = $$('.hero-slide', s);
    const dots = $('.hero-dots', s);
    if (slides.length < 2) return;
    let i = 0;
    slides.forEach((_, k) => { const b = document.createElement('button'); b.type = 'button'; b.setAttribute('aria-label', 'Слайд ' + (k + 1)); b.onclick = () => go(k); dots.appendChild(b); });
    const go = (k) => { i = (k + slides.length) % slides.length; slides.forEach((x, n) => x.classList.toggle('on', n === i)); $$('button', dots).forEach((x, n) => x.classList.toggle('on', n === i)); };
    go(0);
    setInterval(() => !document.hidden && go(i + 1), 5000);
  });

  /* ---------- ленты ---------- */
  on('click', '[data-rail]', (e, b) => { const t = $('.rail-track', b.closest('.rail')); t.scrollBy({ left: t.clientWidth * 0.9 * +b.dataset.rail, behavior: 'smooth' }); });

  /* ---------- «читать полностью» ---------- */
  on('click', '[data-clamp-btn]', (e, b) => { const c = b.closest('[data-clamp]'); c.classList.toggle('open'); b.textContent = c.classList.contains('open') ? 'Свернуть' : 'Читать полностью'; });

  /* ---------- количество ---------- */
  function clampQty(box, v) {
    const min = +box.dataset.min || 1, step = +box.dataset.step || 1;
    v = Math.max(min, Math.round(+v || min));
    if (step > 1) v = Math.max(min, Math.ceil(v / step) * step);
    return Math.min(v, 9999);
  }
  on('click', '.qty [data-q]', (e, b) => {
    const box = b.closest('.qty'), inp = $('input', box);
    const step = +box.dataset.step || 1;
    inp.value = clampQty(box, (+inp.value || 0) + step * +b.dataset.q);
    inp.dispatchEvent(new Event('input', { bubbles: true }));
    const id = box.dataset.cartId;
    if (id) setQty(+id, +inp.value);
  });
  document.addEventListener('change', (e) => {
    const inp = e.target.closest('.qty input');
    if (!inp) return;
    const box = inp.closest('.qty');
    inp.value = clampQty(box, inp.value);
    inp.dispatchEvent(new Event('input', { bubbles: true }));
    if (box.dataset.cartId) setQty(+box.dataset.cartId, +inp.value);
  });

  /* ---------- корзина ---------- */
  let cart = store.get('cb2cart', []);
  const cartSum = () => cart.reduce((s, x) => s + x.p * x.q, 0);
  let syncT = null;
  function saveCart(sync = true) {
    store.set('cb2cart', cart);
    paintCounts();
    if (sync && !CB.static && CB.ajax) { clearTimeout(syncT); syncT = setTimeout(syncServer, 300); }
  }
  function serverCall(op, items) {
    const fd = new FormData();
    fd.append('action', 'cb2_cart'); fd.append('nonce', CB.nonce); fd.append('op', op);
    if (items) fd.append('items', JSON.stringify(items));
    return fetch(CB.ajax, { method: 'POST', body: fd, credentials: 'same-origin' }).then((r) => r.json());
  }
  function syncServer() {
    const m = {}; cart.forEach((x) => { m[x.id] = x.q; });
    return serverCall('sync', m).catch(() => {});
  }
  function addToCart(p, q, from) {
    q = Math.max(p.m || 1, q || p.m || 1);
    const ex = cart.find((x) => x.id === p.id);
    if (ex) ex.q += q; else cart.push({ ...p, q });
    saveCart();
    renderCart();
    if (from) fly(from, p.i);
    toast(`Добавлено: ${esc(p.n)} — ${q} шт. <a href="#" data-open-cart>В корзину</a>`);
  }
  function setQty(id, q) {
    const it = cart.find((x) => x.id === id);
    if (!it) return;
    it.q = q;
    if (q <= 0) cart = cart.filter((x) => x.id !== id);
    saveCart();
    renderCart();
  }
  function paintCounts() {
    const n = cart.length;
    $$('[data-cart-count]').forEach((el) => { el.textContent = n; el.hidden = !n; });
    $$('[data-cart-total]').forEach((el) => { el.textContent = n ? rub(cartSum()) : 'Корзина'; });
  }
  function minBar(box, sum) {
    if (!box) return;
    const min = CB.minOrder || 1000, ok = sum >= min;
    box.hidden = false;
    box.classList.toggle('ok', ok);
    $('.minbar-txt, [data-min-txt]', box).innerHTML = ok ? '✓ Минимальная сумма заказа набрана' : `До минимальной суммы заказа (${rub(min)}) не хватает <b>${rub(min - sum)}</b>`;
    $('.minbar-track i, [data-min-bar]', box).style.width = Math.min(100, (sum / min) * 100) + '%';
  }
  function renderCart() {
    const body = $('[data-cart-body]'), foot = $('[data-cart-foot]');
    if (!body) return;
    if (!cart.length) {
      body.innerHTML = `<div class="cart-empty">${ICON.bag}<p><b>В корзине пока пусто</b></p><p>Загляните в каталог — там более 590 десертов.</p><a class="btn btn-primary" href="${url('/catalog/')}">В каталог</a></div>`;
      foot.hidden = true;
      return;
    }
    body.innerHTML = cart.map((x) => `<div class="cart-item"><a href="${esc(url(x.u))}"><img src="${esc(asset(x.i))}" alt=""></a><div><a href="${esc(url(x.u))}">${esc(x.n)}</a><div class="qty" data-min="${x.m || 1}" data-step="${x.s || 1}" data-cart-id="${x.id}"><button type="button" data-q="-1" aria-label="Меньше">${ICON.minus}</button><input type="number" value="${x.q}" aria-label="Количество"><button type="button" data-q="1" aria-label="Больше">${ICON.plus}</button></div></div><div class="cart-item-r"><b>${rub(x.p * x.q)}</b><button type="button" data-rm="${x.id}">Удалить</button></div></div>`).join('');
    foot.hidden = false;
    $('[data-cart-sum]').textContent = rub(cartSum());
    minBar($('.minbar', foot), cartSum());
  }
  on('click', '[data-rm]', (e, b) => setQty(+b.dataset.rm, 0));
  on('click', '[data-add]', (e, b) => {
    const box = b.closest('[data-p]');
    if (!box) return;
    const p = JSON.parse(box.dataset.p);
    const inp = $('.qty input', box);
    addToCart(p, inp ? +inp.value : p.m, b);
    b.classList.add('is-added');
    setTimeout(() => b.classList.remove('is-added'), 1200);
  });
  on('click', '[data-add-main]', () => { const b = $('[data-buybox] [data-add]'); if (b) b.click(); });
  on('click', '[data-checkout]', () => {
    if (cartSum() < (CB.minOrder || 1000)) { toast('Минимальная сумма заказа — ' + rub(CB.minOrder || 1000)); return; }
    if (CB.static) { closeLayer(); openModal('order'); return; }
    syncServer().then(() => { location.href = CB.checkout; });
  });
  function fly(from, img) {
    const target = $$('[data-open-cart]').find((x) => x.offsetParent);
    if (!target || !img) return;
    const a = from.getBoundingClientRect(), b = target.getBoundingClientRect();
    const el = document.createElement('img');
    el.src = asset(img); el.className = 'fly';
    el.style.left = a.left + a.width / 2 - 28 + 'px'; el.style.top = a.top - 10 + 'px';
    document.body.appendChild(el);
    requestAnimationFrame(() => { el.style.transform = `translate(${b.left - a.left - a.width / 2 + 40}px, ${b.top - a.top + 10}px) scale(.3)`; el.style.opacity = '.4'; });
    setTimeout(() => el.remove(), 700);
  }
  if (!CB.static && CB.ajax) {
    serverCall('get').then((r) => { if (r && r.success) { cart = r.data.items; saveCart(false); renderCart(); } }).catch(() => {});
  }
  paintCounts();

  /* ---------- тост ---------- */
  let toastT;
  function toast(html) {
    const t = $('.toast');
    t.innerHTML = html; t.hidden = false;
    clearTimeout(toastT); toastT = setTimeout(() => { t.hidden = true; }, 3500);
  }

  /* ---------- избранное ---------- */
  let favs = store.get('cb2fav', {});
  function paintFavs() {
    const n = Object.keys(favs).length;
    $$('[data-fav]').forEach((b) => b.classList.toggle('on', !!favs[b.dataset.fav]));
    $$('[data-fav-count]').forEach((el) => { el.textContent = n; el.hidden = !n; });
  }
  on('click', '[data-fav]', (e, b) => {
    const id = b.dataset.fav;
    if (favs[id]) delete favs[id];
    else {
      const box = b.closest('.pc, .pd-buy, [data-p]');
      const pdata = box && (box.dataset.p || ($('[data-p]', box) || {}).dataset?.p);
      favs[id] = pdata ? JSON.parse(pdata) : { id: +id };
      toast('Добавлено в избранное');
    }
    store.set('cb2fav', favs);
    paintFavs();
  });
  paintFavs();
  const miniCard = (p) => `<article class="pc"><a class="pc-media" href="${esc(url(p.u))}"><img class="pc-img" src="${esc(asset((p.i || '').replace(/-150x150(\.\w+)$/, '-460x460$1')))}" alt="${esc(p.n)}" loading="lazy"></a><button type="button" class="pc-fav${favs[p.id] ? ' on' : ''}" data-fav="${p.id}" aria-label="В избранное">${ICON.heart}</button><div class="pc-body"><a class="pc-name" href="${esc(url(p.u))}">${esc(p.n)}</a><div class="pc-foot"><div class="pc-price"><b>${p.p ? rub(p.p) : 'По запросу'}</b>${p.m > 1 ? '<small>/шт</small>' : ''}</div>${p.p ? `<div class="pc-buy" data-p='${esc(JSON.stringify(p))}'><button type="button" class="btn btn-primary pc-add" data-add>${ICON.cart}<span>В корзину</span></button></div>` : ''}</div></div></article>`;
  const favBox = $('[data-favs]');
  if (favBox && new URLSearchParams(location.search).has('fav')) {
    const list = Object.values(favs).filter((p) => p.n);
    favBox.hidden = false;
    $('[data-favs-grid]', favBox).innerHTML = list.length ? list.map(miniCard).join('') : '<p class="muted">Вы ещё ничего не добавили в избранное — нажмите ♡ на карточке товара.</p>';
    favBox.scrollIntoView();
  }

  /* ---------- живой поиск ---------- */
  let index = null;
  const loadIndex = () => index || (index = fetch(CB.static ? CB.vbase + 'search-index.json' : CB.home + '?cb2=search-index').then((r) => r.json()).catch(() => []));
  const norm = (s) => s.toLowerCase().replace(/ё/g, 'е');
  function initSearch(form) {
    const inp = $('input[type=search]', form), drop = $('.search-drop', form);
    if (CB.static) form.addEventListener('submit', (e) => { e.preventDefault(); const a = $('a', drop); if (a) location.href = a.href; });
    let sel = -1;
    inp.addEventListener('focus', loadIndex);
    inp.addEventListener('input', async () => {
      const q = norm(inp.value.trim());
      if (q.length < 2) { drop.hidden = true; return; }
      const words = q.split(/\s+/);
      const data = await loadIndex();
      const res = data.filter((x) => { const n = norm(x.n + ' ' + x.c); return words.every((w) => n.includes(w)); })
        .sort((a, b) => (b.t === 'cat') - (a.t === 'cat') || norm(a.n).indexOf(words[0]) - norm(b.n).indexOf(words[0])).slice(0, 8);
      const hl = (s) => esc(s).replace(new RegExp('(' + words.map((w) => w.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')).join('|') + ')', 'gi'), '<mark>$1</mark>');
      drop.innerHTML = res.length
        ? res.map((x) => `<a href="${esc(url(x.u))}"><img src="${esc(asset(x.i))}" alt="" loading="lazy"><span><b>${hl(x.n)}</b><small>${esc(x.c)}</small></span>${x.p ? `<span class="sd-price">${rub(x.p)}</span>` : ''}</a>`).join('') + (CB.static ? '' : `<a class="sd-all" href="${CB.home}?s=${encodeURIComponent(inp.value)}&post_type=product">Все результаты</a>`)
        : '<p class="muted" style="padding:12px">Ничего не нашлось. Попробуйте «макаруны», «торт», «логотип».</p>';
      drop.hidden = false; sel = -1;
    });
    inp.addEventListener('keydown', (e) => {
      const items = $$('a', drop);
      if (!items.length || drop.hidden) return;
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); sel = (sel + (e.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length; items.forEach((a, i) => a.classList.toggle('on', i === sel)); }
      if (e.key === 'Enter' && sel >= 0) { e.preventDefault(); location.href = items[sel].href; }
    });
    document.addEventListener('click', (e) => { if (!form.contains(e.target)) drop.hidden = true; });
  }
  $$('form[data-search]').forEach(initSearch);

  /* ---------- каталог: фильтры, сортировка, «Показать ещё» ---------- */
  const catalog = $('[data-catalog]');
  const filters = $('#filters');
  function closeFilters() { if (filters && filters.classList.contains('open')) { filters.classList.remove('open'); document.body.classList.remove('lock'); } }
  on('click', '[data-filters-open]', () => { filters.classList.add('open'); document.body.classList.add('lock'); });
  on('click', '[data-filters-close]', closeFilters);
  if (catalog && $('[data-grid]', catalog)) {
    const grid = $('[data-grid]', catalog);
    const cards = $$('.pc', grid);
    const PAGE = 24;
    let limit = PAGE;
    const val = (f) => $$(`[data-f="${f}"]`, filters);
    function apply() {
      const pmin = +val('pmin')[0]?.value || 0, pmax = +val('pmax')[0]?.value || Infinity;
      const fast = val('fast')[0]?.checked, single = val('single')[0]?.checked;
      const types = val('type').filter((x) => x.checked).map((x) => x.value);
      const flav = val('flavor').filter((x) => x.checked).map((x) => x.value);
      const sort = $('[data-sort]').value;
      let list = cards.filter((c) => {
        const d = c.dataset, p = +d.price;
        if (p && (p < pmin || p > pmax)) return false;
        if (!p && (pmin || pmax < Infinity)) return false;
        if (fast && +d.days !== 1) return false;
        if (single && +d.min > 1) return false;
        if (types.length && !types.some((t) => d.type.split(', ').includes(t))) return false;
        if (flav.length && !flav.includes(d.flavor)) return false;
        return true;
      });
      const by = { order: (a, b) => a.dataset.order - b.dataset.order, 'price-asc': (a, b) => (+a.dataset.price || 1e9) - (+b.dataset.price || 1e9), 'price-desc': (a, b) => b.dataset.price - a.dataset.price, name: (a, b) => a.dataset.name.localeCompare(b.dataset.name, 'ru'), min: (a, b) => a.dataset.min - b.dataset.min };
      if (sort !== 'order') list.sort(by[sort]); else list.sort((a, b) => cards.indexOf(a) - cards.indexOf(b));
      cards.forEach((c) => { c.hidden = true; });
      list.forEach((c, i) => { grid.appendChild(c); c.hidden = i >= limit; });
      $$('[data-found]').forEach((el) => { el.textContent = list.length; });
      const more = $('[data-more]'), shown = $('[data-shown]');
      more.hidden = list.length <= limit;
      if (more && !more.hidden) more.textContent = `Показать ещё ${Math.min(PAGE, list.length - limit)} из ${list.length - limit}`;
      shown.textContent = list.length ? `Показано ${Math.min(limit, list.length)} из ${list.length}` : '';
      $('[data-empty]').hidden = !!list.length;
      // активные фильтры
      const chips = [];
      if (pmin) chips.push(['pmin', `от ${pmin} ₽`]);
      if (pmax < Infinity) chips.push(['pmax', `до ${pmax} ₽`]);
      if (fast) chips.push(['fast', 'За 1 день']);
      if (single) chips.push(['single', 'От 1 шт.']);
      types.forEach((t) => chips.push(['type:' + t, t]));
      flav.forEach((t) => chips.push(['flavor:' + t, t]));
      $('[data-active-filters]').innerHTML = chips.map((c) => `<button type="button" data-unf="${esc(c[0])}">${esc(c[1])} ${ICON.close}</button>`).join('');
      const fc = $('[data-f-count]'); if (fc) { fc.textContent = chips.length; fc.hidden = !chips.length; }
    }
    filters.addEventListener('input', () => { limit = PAGE; apply(); });
    $('[data-sort]').addEventListener('change', () => { limit = PAGE; apply(); });
    $('[data-more]').addEventListener('click', () => { limit += PAGE; apply(); });
    on('click', '[data-f-reset]', () => { $$('input', filters).forEach((x) => { if (x.type === 'checkbox') x.checked = false; else x.value = ''; }); limit = PAGE; apply(); });
    on('click', '[data-unf]', (e, b) => {
      const [f, v] = b.dataset.unf.split(':');
      $$(`[data-f="${f}"]`, filters).forEach((x) => { if (v === undefined || x.value === v) { if (x.type === 'checkbox') x.checked = false; else x.value = ''; } });
      apply();
    });
    apply();
  }

  /* ---------- «Показать ещё» для отзывов ---------- */
  $$('[data-reveal]').forEach((box) => {
    const n = +box.dataset.reveal, items = [...box.children];
    let lim = n;
    const btn = $('[data-reveal-more]');
    const paint = () => { items.forEach((x, i) => { x.hidden = i >= lim; }); if (btn) btn.hidden = lim >= items.length; };
    if (btn) btn.addEventListener('click', () => { lim += n; paint(); });
    paint();
  });

  /* ---------- галерея и лайтбокс ---------- */
  function lightbox(list, start) {
    let i = start;
    const lb = document.createElement('div');
    lb.className = 'lb';
    lb.innerHTML = `<img alt=""><button class="lb-x" type="button" aria-label="Закрыть">${ICON.close}</button>${list.length > 1 ? '<button class="lb-p" type="button" aria-label="Назад"><svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 5-7 7 7 7"/></svg></button><button class="lb-n" type="button" aria-label="Вперёд"><svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 5 7 7-7 7"/></svg></button>' : ''}`;
    const img = $('img', lb);
    const show = () => { img.src = list[(i = (i + list.length) % list.length)]; };
    lb.addEventListener('click', (e) => { if (e.target.closest('.lb-p')) { i--; show(); } else if (e.target.closest('.lb-n')) { i++; show(); } else if (e.target !== img) close(); });
    const key = (e) => { if (e.key === 'ArrowLeft') { i--; show(); } if (e.key === 'ArrowRight') { i++; show(); } if (e.key === 'Escape') close(); };
    const close = () => { lb.remove(); document.removeEventListener('keydown', key); document.body.classList.remove('lock'); };
    document.addEventListener('keydown', key);
    document.body.appendChild(lb); document.body.classList.add('lock');
    show();
  }
  $$('[data-gallery]').forEach((g) => {
    const main = $('.pd-main', g), slides = $$('.pd-slide', g), thumbs = $$('[data-thumb]', g), cnt = $('[data-g-count]', g);
    let cur = 0;
    const go = (k) => { cur = (k + slides.length) % slides.length; main.scrollTo({ left: main.clientWidth * cur, behavior: 'smooth' }); };
    main.addEventListener('scroll', () => {
      const k = Math.round(main.scrollLeft / main.clientWidth);
      if (k === cur && thumbs[k]?.classList.contains('on')) return;
      cur = k;
      thumbs.forEach((t, n) => t.classList.toggle('on', n === k));
      thumbs[k]?.scrollIntoView({ block: 'nearest', inline: 'nearest' });
      if (cnt && slides.length > 1) cnt.textContent = `${k + 1} / ${slides.length}`;
    }, { passive: true });
    thumbs.forEach((t) => t.addEventListener('click', () => go(+t.dataset.thumb)));
    $$('[data-g]', g).forEach((b) => b.addEventListener('click', () => go(cur + +b.dataset.g)));
    const list = slides.map((s) => { const im = $('img', s); return im.dataset.full || im.src; });
    slides.forEach((s, k) => s.addEventListener('click', () => lightbox(list, k)));
  });
  $$('[data-lightbox]').forEach((box) => {
    const links = $$('a', box), list = links.map((a) => a.href);
    links.forEach((a, k) => a.addEventListener('click', (e) => { e.preventDefault(); lightbox(list, k); }));
  });

  /* ---------- карточка товара ---------- */
  const buy = $('[data-buybox]');
  if (buy) {
    const p = JSON.parse(buy.dataset.p);
    const inp = $('[data-qty-main]', buy);
    const pmin = $('[data-pd-min]', buy);
    const paint = () => {
      if (!inp) return;
      const q = +inp.value || p.m, sum = q * p.p;
      $$('[data-line-total]').forEach((el) => { el.textContent = rub(sum); });
      $$('[data-line-qty]').forEach((el) => { el.textContent = q + ' шт.'; });
      if (sum < (CB.minOrder || 1000)) minBar(pmin, sum + cartSum()); else if (pmin) pmin.hidden = true;
    };
    if (inp) { inp.addEventListener('input', paint); paint(); }
    // калькулятор гостей
    const gBtn = $('[data-g-apply]', buy);
    if (gBtn) gBtn.addEventListener('click', () => {
      const guests = +$('[data-g-guests]', buy).value || 1, per = +$('[data-g-per]', buy).value || 1;
      const box = $('.qty', buy);
      inp.value = clampQty(box, guests * per);
      paint();
      $('[data-g-res]', buy).innerHTML = `На ${guests} ${plural(guests, 'гостя', 'гостей', 'гостей')} по ${per} шт. — <b>${inp.value} шт. на ${rub(inp.value * p.p)}</b>. Количество подставлено, можно добавлять в корзину.`;
    });
    // липкая панель на мобильном
    const sticky = $('[data-pd-sticky]');
    if (sticky && 'IntersectionObserver' in window) {
      new IntersectionObserver(([e]) => { sticky.hidden = e.isIntersecting || e.boundingClientRect.top > 0; }).observe($('.pd-btns', buy) || buy);
    }
  }
  // дата готовности (считаем на клиенте, чтобы и статическая копия показывала актуальную дату)
  $$('[data-ready]').forEach((el) => {
    const days = +el.dataset.ready || 1;
    const now = new Date(new Date().toLocaleString('en-US', { timeZone: 'Europe/Moscow' }));
    const d = new Date(now);
    d.setDate(d.getDate() + days + (now.getHours() >= 16 ? 1 : 0));
    const dd = new Date(now); dd.setHours(0, 0, 0, 0);
    const diff = Math.round((new Date(d).setHours(0, 0, 0, 0) - dd) / 864e5);
    const txt = d.toLocaleDateString('ru-RU', { weekday: 'short', day: 'numeric', month: 'long' });
    el.textContent = (diff === 1 ? 'завтра, ' : diff === 2 ? 'послезавтра, ' : '') + txt;
    const sub = el.closest('div').querySelector('.muted');
    if (sub) sub.textContent = now.getHours() >= 16 ? 'при заказе сейчас (после 16:00 — +1 день)' : 'при заказе сегодня до 16:00';
  });
  // навигация по секциям
  const pdNav = $('[data-pd-nav]');
  if (pdNav && 'IntersectionObserver' in window) {
    const links = $$('a', pdNav);
    const io = new IntersectionObserver((ents) => ents.forEach((e) => { if (e.isIntersecting) links.forEach((a) => a.classList.toggle('on', a.getAttribute('href') === '#' + e.target.id)); }), { rootMargin: '-40% 0px -55% 0px' });
    links.forEach((a) => { const s = $(a.getAttribute('href')); if (s) io.observe(s); });
  }
  // недавно просмотренные
  const viewed = $('[data-viewed]');
  let recent = store.get('cb2recent', []);
  if (viewed) {
    const me = JSON.parse(viewed.dataset.viewed);
    const others = recent.filter((x) => x.id !== me.id);
    const box = $('[data-recent]');
    if (box && others.length) { box.hidden = false; $('[data-recent-track]', box).innerHTML = others.slice(0, 10).map(miniCard).join(''); }
    recent = [me, ...others].slice(0, 16);
    store.set('cb2recent', recent);
  }

  /* ---------- модальные окна и заявки ---------- */
  const modal = $('#modal');
  const M = {
    call: ['Заказать звонок', 'Перезвоним в рабочее время, обычно в течение 15 минут.', false, false],
    oneclick: ['Купить в 1 клик', 'Оставьте телефон — менеджер перезвонит, уточнит количество, дату и оформит заказ.', false, true],
    custom: ['Индивидуальный заказ', 'Расскажите о празднике: дата, количество гостей, цвета, логотип. Пришлём варианты и смету.', false, true],
    calc: ['Рассчитать кенди-бар', 'Подберём десерты, посуду и декор под ваш праздник. Смета — в течение 15 минут в рабочее время.', true, true],
    review: ['Оставить отзыв', 'Спасибо, что делитесь впечатлениями! Отзыв появится после модерации.', false, true],
    order: ['Оформление заказа', 'Оставьте контакты — менеджер подтвердит заказ, дату и способ доставки.', false, true],
  };
  let ctx = '';
  function openModal(kind, product) {
    const m = M[kind] || M.call;
    $('[data-m-title]', modal).textContent = m[0];
    $('[data-m-sub]', modal).textContent = m[1];
    $('[data-m-calc]', modal).hidden = !m[2];
    $('[data-m-comment]', modal).hidden = !m[3];
    $('[name=type]', modal).value = kind === 'review' ? 'review' : 'call';
    $('[name=phone]', modal).required = kind !== 'review';
    $('[name=phone]', modal).closest('label').hidden = kind === 'review';
    $('[data-m-msg]', modal).hidden = true;
    $('form', modal).hidden = false;
    $('button[type=submit]', modal).hidden = false;
    ctx = kind + (product ? ': ' + product : '');
    if (kind === 'order') ctx += '\n' + cart.map((x) => `${x.n} — ${x.q} шт. × ${rub(x.p)}`).join('\n') + '\nИтого: ' + rub(cartSum());
    openLayer(modal);
    if (m[2]) calcPaint($('[data-m-calc]', modal));
  }
  on('click', '[data-modal]', (e, b) => { e.preventDefault(); openModal(b.dataset.modal, b.dataset.product || ''); });
  $('form[data-lead]', modal).addEventListener('submit', async (e) => {
    e.preventDefault();
    const f = e.target, msg = $('[data-m-msg]', f);
    const calc = $('[data-m-calc]', f);
    const extra = calc.hidden ? '' : `\nГостей: ${$('[data-guests]', calc).value}, десертов ≈ ${$('[data-calc-qty]', calc).textContent}`;
    f.text.value = ctx + extra + '\n' + (f.comment.value || '');
    const show = (t, err) => { msg.textContent = t; msg.classList.toggle('err', !!err); msg.hidden = false; };
    if (CB.static) {
      show('Это демонстрационная статическая версия — заявка не отправляется. Позвоните нам: ' + (CB.phone || '') + '.');
      if (ctx.startsWith('order')) { cart = []; saveCart(false); renderCart(); }
      return;
    }
    const fd = new FormData(f);
    fd.append('action', 'cb_lead'); fd.append('nonce', CB.nonce);
    try {
      const r = await (await fetch(CB.ajax, { method: 'POST', body: fd })).json();
      show(r.data?.message || (r.success ? 'Спасибо!' : 'Ошибка'), !r.success);
      if (r.success) $('button[type=submit]', f).hidden = true;
    } catch (_) { show('Не удалось отправить. Позвоните нам: ' + (CB.phone || ''), true); }
  });

  /* ---------- калькулятор гостей (главная C и модалка) ---------- */
  function calcPaint(box) {
    const g = +$('[data-guests]', box).value, per = +($('.calc-chips .on', box)?.dataset.per || 3);
    $('[data-guests-out]', box).textContent = g;
    $('[data-calc-qty]', box).textContent = g * per;
    $('[data-calc-sum]', box).textContent = rub(g * per * 150);
  }
  $$('.calc').forEach((box) => {
    $('[data-guests]', box).addEventListener('input', () => calcPaint(box));
    $$('.calc-chips button', box).forEach((b) => b.addEventListener('click', () => { $$('.calc-chips button', box).forEach((x) => x.classList.toggle('on', x === b)); calcPaint(box); }));
    calcPaint(box);
  });
  on('click', '[data-calc-inline] [data-modal]', () => {
    const src = $('[data-calc-inline]'), dst = $('[data-m-calc]', modal);
    $('[data-guests]', dst).value = $('[data-guests]', src).value;
    const per = $('.calc-chips .on', src).dataset.per;
    $$('.calc-chips button', dst).forEach((x) => x.classList.toggle('on', x.dataset.per === per));
    calcPaint(dst);
  });

  /* ---------- переключатель вариантов ---------- */
  $$('[data-variant]').forEach((a) => {
    const v = a.dataset.variant;
    if (CB.static && CB.vbase && CB.root) {
      const rest = location.pathname.startsWith(CB.vbase) ? location.pathname.slice(CB.vbase.length) : '';
      a.href = CB.root + v + '/' + rest + location.hash;
    } else {
      const u = new URL(location.href); u.searchParams.set('v', v); a.href = u.pathname + u.search + u.hash;
    }
  });
})();
