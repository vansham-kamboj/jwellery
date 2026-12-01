/* Backend connection — loads settings and products from the store API before the app starts.
   The API address comes from js/site-env.js, which frontend/build-env.js writes from frontend/.env.
   If there is no address or the API can't be reached, the built-in catalogue is used instead. */
(() => {
  // Removes the start-up logo screen (index.html #preload) once the shop or the notice is on screen.
  const hidePreload = () => {
    const p = document.getElementById('preload');
    if (!p || p.classList.contains('done')) return;
    p.classList.add('done');
    setTimeout(() => p.remove(), 300);
  };
  const startApp = () => {
    const s = document.createElement('script');
    s.src = 'js/app.js?v=20261201';   // bump with the script tags in index.html after each update
    s.onload = hidePreload;
    s.onerror = hidePreload;
    document.body.appendChild(s);
  };

  // Finish names â†’ the keys the design already understands (colour filters, swatches).
  const keyOf = f => /rose/i.test(f.name) ? 'rosetone' : /fine gold/i.test(f.name) ? 'finegold'
    : /fine silver/i.test(f.name) ? 'finesilver' : /silver/i.test(f.name) ? 'plainsilver' : /gold/i.test(f.name) ? 'gold' : f.slug;

  const PHOTO_SOON = '../assets/brand/photo-soon.svg';
  const toProduct = d => {
    const bullion = d.kind === 'bullion';
    const pics = (d.gallery || []).filter(m => m.type === 'image').map(m => m.url);
    const video = (d.gallery || []).find(m => m.type === 'video');
    const sizes = d.sizes && d.sizes.options.some(o => o.in_stock)
      ? { label: d.sizes.label, opts: d.sizes.options.filter(o => o.in_stock).map(o => o.label), def: d.sizes.default } : false;
    const sw = d.finishes.filter(f => f.in_stock).map(keyOf);
    const main = d.image || pics[0] || PHOTO_SOON;   // pieces whose photos aren't uploaded yet
    return {
      id: d.slug, real: true, name: d.name, cat: d.category.slug, price: d.price || 0, wasPrice: d.original_price,
      priceOnRequest: !!d.price_on_request, stock: d.stock, inStock: d.in_stock,
      tag: d.in_stock ? (d.offer_badge || d.tag || '') : (d.tag || 'Sold out'), desc: d.description || '',
      img: main, img2: d.image_alt || main, gallery: pics.length ? pics : [main], video: video ? video.url : null,
      fin: sw[0] || 'plainsilver', sw: sw.length ? sw : ['plainsilver'], material: d.material || '', care: d.care || '',
      sizes, rating: null, reviews: 0, bullion, short: d.short_name, metal: d.metal, grams: d.weight_grams, purity: d.purity, sku: d.sku,
      brand: d.brand, design: d.design, packaging: d.packaging, certificate: d.certificate,
      featured: !!d.is_featured, bestseller: !!d.is_bestseller, taxExempt: d.tax_exempt, confirmed: true, customerReviews: d.reviews || [],
      perks: bullion ? BULLION_PERKS : JEWELLERY_PERKS, accordions: bullion ? BULLION_DETAILS : (['silver-bowls', 'silver-spoons'].includes(d.category.slug) ? JEWELLERY_DETAILS.slice(1) : JEWELLERY_DETAILS)
    };
  };

  /* Keep products fresh while a page is open: prices, stock and new pieces from the admin appear
     within about 30 seconds (and as soon as the visitor comes back to the tab). */
  let lastProducts = '';
  async function refreshProducts() {
    if (!window.AVYA_API || document.hidden) return;
    try {
      const res = await fetch(window.AVYA_API.base + '/products?full=1&per_page=500', { headers: { Accept: 'application/json' }, cache: 'no-store' });
      if (!res.ok) return;
      const list = await res.json();
      const sig = JSON.stringify(list.data);
      if (sig === lastProducts) return;
      lastProducts = sig;
      saveCache(window.AVYA_API.site, list.data);
      PRODUCTS.length = 0;
      PRODUCTS.push(...list.data.map(toProduct));
      window.dispatchEvent(new Event('avya:products'));   // js/app.js redraws the page
    } catch (e) { /* offline for a moment — try again next time */ }
  }
  setInterval(refreshProducts, 30000);
  document.addEventListener('visibilitychange', refreshProducts);

  /* The last good copy of the store, kept in the visitor's browser. If the store can't be reached for a moment
     (a busy server, a rate limit, a weak signal) the shop opens from this copy and refreshes itself a few seconds
     later, instead of showing "We'll be right back". Anything older than 12 hours is ignored. */
  const CACHE_KEY = 'avya.catalogue.v1';
  const CACHE_MAX_AGE = 12 * 3600 * 1000;
  function saveCache(site, data) {
    try { localStorage.setItem(CACHE_KEY, JSON.stringify({ t: Date.now(), site, data })); } catch (e) { /* storage full or blocked */ }
  }
  function readCache() {
    try {
      const c = JSON.parse(localStorage.getItem(CACHE_KEY));
      if (c && c.site && Array.isArray(c.data) && Date.now() - c.t < CACHE_MAX_AGE) return c;
    } catch (e) { /* nothing usable saved */ }
    return null;
  }
  function apply(base, site, data) {
    site.finishes.forEach(f => { const k = keyOf(f); SW[k] = f.swatch_hex; FINISH_OF[k] = f.name; });
    PRODUCTS.length = 0;
    PRODUCTS.push(...data.map(toProduct));
    lastProducts = JSON.stringify(data);
    window.AVYA_API = { base, site };
  }

  async function fetchStore(base) {
    const ctrl = new AbortController();
    const timer = setTimeout(() => ctrl.abort(), 20000);
    const get = path => fetch(base + path, { signal: ctrl.signal, headers: { Accept: 'application/json' } })
      .then(r => {
        if (!r.ok) {
          const err = new Error(path + ' answered ' + r.status);
          err.status = r.status;
          err.retryAfter = Number(r.headers.get('Retry-After')) || 0;
          throw err;
        }
        return r.json();
      });
    try {
      return await Promise.all([get('/site'), get('/products?full=1&per_page=500')]);
    } finally {
      clearTimeout(timer);
    }
  }

  /* avyajewels.ca and www.avyajewels.ca are the same shop, but the configured API address names only one of them.
     A visitor on the other one would be calling a different site, and the browser blocks that (CORS) — which showed
     the "We'll be right back" page to everyone who arrived through www. So the API is always called on the page's own address. */
  function apiBase(configured) {
    try {
      const u = new URL(configured, location.href);
      const bare = h => h.replace(/^www\./i, '').toLowerCase();
      if (bare(u.hostname) === bare(location.hostname) && u.hostname.toLowerCase() !== location.hostname.toLowerCase()) {
        return location.origin + u.pathname.replace(/\/+$/, '');
      }
    } catch (e) { /* not a full address: use it as written */ }
    return configured;
  }

  async function connect() {
    const configured = ((window.AVYA_ENV || {}).AVYA_API_URL || '').replace(/\/+$/, '');
    if (!configured) return;
    const base = apiBase(configured);
    let lastError;
    const cached = readCache();
    for (let attempt = 0; attempt < 3; attempt++) {
      try {
        const [site, list] = await fetchStore(base);
        apply(base, site, list.data);
        saveCache(site, list.data);
        return;
      } catch (e) {
        lastError = e;
        if (cached && e.status === 429) break;   // told to slow down: open from the saved copy right away
        // With a saved copy there is no reason to keep the visitor waiting; without one, give the store a few seconds.
        if (attempt < 2) await new Promise(r => setTimeout(r, cached ? 700 : Math.min(e.retryAfter * 1000 || 0, 6000) || 1500 * (attempt + 1)));
      }
    }
    if (cached) {
      console.warn('Store API unavailable — showing the last saved copy for now.', lastError);
      apply(base, cached.site, cached.data);
      setTimeout(refreshProducts, 8000);      // pick up the live catalogue as soon as the store answers
      return;
    }
    throw lastError;
  }

  const env = document.createElement('script');
  env.src = 'js/site-env.js?t=' + Date.now();   // never cached: it holds the API address
  /* If the store can't be reached, never show the built-in catalogue (its pieces and prices may be out of date):
     show a short notice and keep trying. The built-in catalogue is only for running without any API address. */
  const showDown = () => {
    const wa = ((window.AVYA_ENV || {}).WHATSAPP_API_URL || 'https://wa.me').replace(/\/+$/, '');
    document.getElementById('app').innerHTML = `<main class="iv-down" role="status">
      <img src="../assets/brand/avya-logo.png?v=20261103" alt="Avya Jewels" width="420" height="191">
      <h1>We’ll be right back</h1>
      <p>Our shop is taking a short break. This page will open by itself as soon as it’s ready.</p>
      <a href="${wa}/16477185454" target="_blank" rel="noopener">Message us on WhatsApp</a></main>`;
    hidePreload();
  };
  const boot = () => connect().then(startApp, err => {
    console.warn('Store API unavailable — trying again shortly.', err);
    showDown();
    setTimeout(boot, 15000);
  });
  env.onload = boot;
  env.onerror = () => { showDown(); setTimeout(() => location.reload(), 15000); };
  document.head.appendChild(env);
})();
