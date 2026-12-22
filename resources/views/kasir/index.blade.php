<x-layouts.kasir title="Kasir">
  <x-slot:center>
    <label for="pos-search" class="sr-only">Cari produk atau scan barcode</label>
    <div class="relative">
      <svg aria-hidden="true" class="pointer-events-none absolute top-1/2 left-3.5 size-5 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path>
      </svg>
      <input id="pos-search" type="search" autocomplete="off" placeholder="Cari nama produk atau scan barcode"
             class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 pe-14 ps-11 text-sm text-gray-900 shadow-sm transition placeholder:text-gray-500 focus:border-teal-700 focus:bg-white focus:ring-4 focus:ring-teal-700/10 focus:outline-none" />
      <kbd class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2 rounded-md border border-gray-200 bg-white px-1.5 py-0.5 text-[11px] font-medium text-gray-500 shadow-sm">F2</kbd>
    </div>
  </x-slot:center>

  <div class="touch-manipulation md:flex md:h-full md:overflow-hidden">
    {{-- produk --}}
    <section class="min-w-0 flex-1 bg-slate-50/80 p-3 md:overflow-y-auto md:p-5" aria-label="Daftar produk">
      <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
          <p class="mb-1 text-xs font-semibold tracking-[0.16em] text-teal-700 uppercase">Point of sale</p>
          <h1 class="m-0 text-xl font-bold tracking-tight text-gray-900 sm:text-2xl">Pilih produk</h1>
          <p class="mb-0 mt-1 text-sm text-gray-500">Ketuk produk untuk menambahkannya ke keranjang.</p>
        </div>
        <div class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-600 shadow-sm">
          <svg aria-hidden="true" class="size-4 text-teal-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"></path><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v8.5"></path>
          </svg>
          <span id="product-count" aria-live="polite">0 produk</span>
        </div>
      </div>
      <div id="category-chips" class="mb-5 flex gap-2 overflow-x-auto pb-1"></div>
      <div id="product-grid" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5"></div>
      <div id="grid-empty" hidden class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center">
        <span class="mx-auto mb-3 flex size-12 items-center justify-center rounded-2xl bg-gray-100 text-gray-500">
          <svg aria-hidden="true" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4M8 11h6"></path>
          </svg>
        </span>
        <p class="m-0 font-semibold text-gray-800">Produk tidak ditemukan</p>
        <p class="mb-0 mt-1 text-sm text-gray-500">Coba kata kunci atau kategori yang berbeda.</p>
      </div>
    </section>

    {{-- keranjang: di tablet dan layar lebar berdiri di kanan dan bisa digulir sendiri; tombol Bayar selalu terlihat --}}
    <aside class="flex w-full shrink-0 flex-col border-t border-gray-200 bg-white md:h-full md:w-80 md:overflow-y-auto md:border-s md:border-t-0 lg:w-[26rem]" aria-label="Keranjang">
      <div class="flex items-center justify-between border-b border-gray-100 px-4 py-4">
        <div class="flex items-center gap-3">
          <span class="flex size-10 items-center justify-center rounded-xl bg-teal-50 text-teal-800">
            <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.7a2 2 0 0 0 1.9-1.4L22 8H6"></path><circle cx="10" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle>
            </svg>
          </span>
          <div>
            <h2 class="m-0 text-base font-bold text-gray-900">Keranjang</h2>
            <p class="m-0 mt-0.5 text-xs text-gray-500">Ringkasan pesanan</p>
          </div>
        </div>
        <button id="cart-clear" type="button" class="inline-flex min-h-10 items-center gap-1.5 rounded-lg px-2.5 text-sm font-medium text-red-700 transition hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700">
          <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"></path>
          </svg>
          Kosongkan
        </button>
      </div>

      <ul id="cart-list" class="m-0 list-none px-4 py-1"></ul>
      <div id="cart-empty" class="mx-4 my-5 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-8 text-center">
        <span class="mx-auto mb-3 flex size-12 items-center justify-center rounded-2xl bg-white text-gray-400 shadow-sm">
          <svg aria-hidden="true" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.7a2 2 0 0 0 1.9-1.4L22 8H6"></path><circle cx="10" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle>
          </svg>
        </span>
        <p class="m-0 text-sm font-semibold text-gray-800">Keranjang masih kosong</p>
        <p class="mb-0 mt-1 text-xs leading-relaxed text-gray-500">Pilih produk atau scan barcode untuk mulai transaksi.</p>
      </div>

      <div class="mt-auto flex flex-col gap-3 border-t border-gray-100 bg-gray-50/70 p-4">
        <div class="flex justify-between text-sm text-gray-600"><span>Subtotal</span><span id="t-subtotal" class="font-medium text-gray-900">Rp 0</span></div>
        <div class="flex items-center justify-between gap-3 text-sm text-gray-800">
          <label for="discount" class="inline-flex items-center gap-1.5 text-gray-600">
            <svg aria-hidden="true" class="size-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0l-7.2-7.2a2 2 0 0 1 0-2.8l7.2-7.2a2 2 0 0 1 2.8 0l7.2 7.2a2 2 0 0 1 0 2.8Z"></path><circle cx="8.5" cy="8.5" r="1"></circle>
            </svg>
            Diskon (Rp)
          </label>
          <input id="discount" type="number" min="0" step="1" inputmode="numeric" placeholder="0"
                 class="h-11 w-32 rounded-lg border border-gray-200 bg-white px-3 text-end text-sm text-gray-900 shadow-sm focus:border-teal-700 focus:ring-4 focus:ring-teal-700/10 focus:outline-none" />
        </div>
        <div class="flex items-end justify-between border-t border-dashed border-gray-200 pt-3">
          <span class="text-sm font-semibold text-gray-700">Total pembayaran</span>
          <span id="t-total" class="text-xl font-extrabold tracking-tight text-teal-800">Rp 0</span>
        </div>

        <p class="mb-0 mt-1 text-xs font-semibold text-gray-500">METODE PEMBAYARAN</p>
        <div class="flex gap-2" role="group" aria-label="Metode pembayaran">
          <button type="button" data-method="cash" class="inline-flex min-h-11 flex-1 items-center justify-center gap-1.5 rounded-xl border text-sm font-semibold transition">
            <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="13" rx="2"></rect><path d="M3 10h18m-9 3h.01"></path></svg>
            Tunai
          </button>
          <button type="button" data-method="qris" class="inline-flex min-h-11 flex-1 items-center justify-center gap-1.5 rounded-xl border text-sm font-semibold transition">
            <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h5v5H4zM15 4h5v5h-5zM4 15h5v5H4zM15 15h2v2h-2zm3 3h2v2h-2zm0-5h2"></path></svg>
            QRIS
          </button>
          <button type="button" data-method="transfer" class="inline-flex min-h-11 flex-1 items-center justify-center gap-1.5 rounded-xl border text-sm font-semibold transition">
            <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10h18M5 10V7l7-4 7 4v3m-14 0v9m5-9v9m4-9v9m5-9v9M3 21h18"></path></svg>
            Transfer
          </button>
        </div>

        <div id="cash-box" class="flex flex-col gap-2">
          <label for="paid" class="text-xs font-medium text-gray-600">Uang diterima</label>
          <div class="relative">
            <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-sm font-medium text-gray-400">Rp</span>
            <input id="paid" type="number" min="0" step="1" inputmode="numeric" placeholder="Masukkan nominal" aria-label="Uang diterima"
                   class="h-11 w-full rounded-lg border border-gray-200 bg-white ps-10 pe-3 text-sm text-gray-900 shadow-sm focus:border-teal-700 focus:ring-4 focus:ring-teal-700/10 focus:outline-none" />
          </div>
          <div id="quick" class="flex flex-wrap gap-2"></div>
          <p id="t-change" class="m-0 min-h-5 text-sm font-semibold text-gray-800"></p>
        </div>
      </div>

      <div class="sticky bottom-0 flex flex-col gap-2 border-t border-gray-100 bg-white p-4 shadow-[0_-8px_20px_rgba(15,23,42,0.06)]">
        <p id="pos-notice" role="status" class="m-0 min-h-5 text-sm text-amber-800"></p>
        <p id="pay-msg" role="alert" class="m-0 text-sm font-medium text-red-700"></p>
        <button id="pay" type="button"
                class="inline-flex h-14 w-full items-center justify-center gap-2 rounded-xl bg-teal-700 text-base font-bold text-white shadow-lg shadow-teal-700/15 transition hover:bg-teal-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 disabled:cursor-not-allowed disabled:bg-gray-200 disabled:text-gray-500 disabled:shadow-none">
          <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 10h18m-9 4h4"></path></svg>
          <span id="pay-label">Bayar</span>
        </button>
      </div>
    </aside>
  </div>

  {{-- transaksi berhasil --}}
  <dialog id="done-dialog" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-3xl bg-white p-0 text-gray-900 shadow-2xl backdrop:bg-slate-950/50">
    <div class="p-6 text-center sm:p-7">
      <div class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-teal-50 text-teal-800" aria-hidden="true">
        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"></path></svg>
      </div>
      <h2 class="mb-1 text-xl font-bold">Transaksi berhasil</h2>
      <p id="done-invoice" class="mb-5 text-sm text-gray-500"></p>
      <div class="mb-3 flex justify-between rounded-xl bg-gray-50 px-3 py-2.5 text-sm"><span class="text-gray-600">Total</span><span id="done-total" class="font-semibold"></span></div>
      <div class="mb-5 flex justify-between rounded-xl bg-gray-50 px-3 py-2.5 text-sm"><span class="text-gray-600">Dibayar</span><span id="done-paid" class="font-semibold"></span></div>
      <p class="mb-1 text-sm text-gray-600">Kembalian</p>
      <p id="done-change" class="mb-5 text-3xl font-extrabold tracking-tight text-teal-800"></p>
      <label class="mb-5 flex min-h-11 items-center justify-center gap-2 text-sm text-gray-800">
        <input id="auto-print" type="checkbox" class="size-4" /> Cetak struk otomatis
      </label>
      <div class="flex gap-3">
        <button id="done-print" type="button" class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
          <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><path d="M6 14h12v7H6z"></path></svg>
          Cetak struk
        </button>
        <button id="done-new" type="button" class="min-h-11 flex-1 rounded-xl bg-teal-700 text-sm font-bold text-white shadow-sm transition hover:bg-teal-800">Transaksi baru</button>
      </div>
      <a id="done-open" href="#" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-teal-800 underline underline-offset-4">
        Buka struk di tab baru
        <svg aria-hidden="true" class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3h7v7m0-7L10 14"></path><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path></svg>
      </a>
    </div>
  </dialog>

  @push('scripts')
    <script>
      (() => {
        const PRODUCTS = @json($products);
        const CATEGORIES = @json($categories);
        const CHECKOUT_URL = @json(route('kasir.checkout'));
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;
        const CART_KEY = 'pos.cart.v1';
        const PRINT_KEY = 'pos.autoprint';

        const $ = (id) => document.getElementById(id);
        const rupiah = (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(v || 0));
        const fmtQty = (v) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 3 }).format(v);
        const round3 = (v) => Math.round(v * 1000) / 1000;
        const newToken = () => (window.crypto && crypto.randomUUID ? crypto.randomUUID() : Date.now().toString(36) + Math.random().toString(36).slice(2));

        const byId = new Map(PRODUCTS.map((p) => [p.id, p]));
        const search = $('pos-search');
        const grid = $('product-grid');
        const cartList = $('cart-list');
        const doneDialog = $('done-dialog');
        // Layar sentuh: jangan fokus otomatis ke kolom cari, supaya keyboard layar tidak muncul sendiri
        const isTouch = window.matchMedia('(pointer: coarse)').matches;
        const focusSearch = () => { if (!isTouch) search.focus(); };

        let cart = new Map(); // product_id -> qty
        let category = 0;
        let query = '';
        let method = 'cash';
        let busy = false;
        let token = newToken();
        let noticeTimer = null;

        /* ---------- simpan keranjang di browser (tahan refresh) ---------- */
        function save() {
          try { localStorage.setItem(CART_KEY, JSON.stringify({ items: [...cart], token })); } catch (e) {}
        }
        function load() {
          try {
            const saved = JSON.parse(localStorage.getItem(CART_KEY) || 'null');
            if (!saved) return;
            token = saved.token || token;
            (saved.items || []).forEach(([id, qty]) => {
              const p = byId.get(id);
              if (p && p.stock > 0) cart.set(id, Math.min(round3(qty), p.stock));
            });
          } catch (e) {}
        }

        function notify(text) {
          const el = $('pos-notice');
          el.textContent = text;
          clearTimeout(noticeTimer);
          if (text) noticeTimer = setTimeout(() => { el.textContent = ''; }, 5000);
        }

        /* ---------- daftar produk ---------- */
        function visibleProducts() {
          const q = query.trim().toLowerCase();
          return PRODUCTS.filter((p) =>
            (!category || p.category_id === category) &&
            (!q || p.name.toLowerCase().includes(q) || (p.barcode || '').toLowerCase().includes(q)));
        }

        function productCard(p) {
          const out = p.stock <= 0;
          const el = document.createElement('button');
          el.type = 'button';
          el.dataset.id = p.id;
          el.disabled = out;
          el.setAttribute('aria-label', `${p.name}, ${rupiah(p.price)}, ${out ? 'habis' : `stok ${fmtQty(p.stock)} ${p.unit}`}`);
          el.className = 'group flex min-w-0 flex-col rounded-2xl border border-gray-200/90 bg-white p-2.5 text-start shadow-sm shadow-slate-200/50 transition duration-200 hover:-translate-y-0.5 hover:border-teal-600 hover:shadow-md hover:shadow-teal-900/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0 disabled:hover:shadow-sm sm:p-3';
          el.innerHTML = `
            <span class="relative block w-full overflow-hidden rounded-xl bg-slate-100">
              <img alt="" width="400" height="300" loading="lazy" decoding="async" class="aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-[1.03]" />
              <span data-stock-badge class="absolute top-2 left-2 inline-flex items-center rounded-full px-2 py-1 text-[10px] font-bold shadow-sm"></span>
              <span aria-hidden="true" class="absolute right-2 bottom-2 flex size-8 items-center justify-center rounded-full bg-white text-teal-800 opacity-0 shadow-md transition group-hover:opacity-100 group-focus-visible:opacity-100">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg>
              </span>
            </span>
            <span class="mt-3 line-clamp-2 min-h-10 text-sm leading-5 font-semibold text-gray-900" data-name></span>
            <span class="mt-1 block text-sm font-bold text-teal-800" data-price></span>
            <span class="mt-2 flex items-center gap-1.5 text-xs" data-stock></span>`;
          el.querySelector('img').src = p.image;
          el.querySelector('[data-name]').textContent = p.name;
          el.querySelector('[data-price]').textContent = rupiah(p.price);
          const stockEl = el.querySelector('[data-stock]');
          const badge = el.querySelector('[data-stock-badge]');
          badge.textContent = out ? 'Habis' : 'Tersedia';
          badge.className += out ? ' bg-red-50 text-red-700' : ' bg-white/95 text-teal-800';
          stockEl.innerHTML = out
            ? '<svg aria-hidden="true" class="size-3.5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9"></circle><path d="m9 9 6 6m0-6-6 6"></path></svg>'
            : '<svg aria-hidden="true" class="size-3.5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l1 13H5L6 7Zm3 0V5a3 3 0 0 1 6 0v2"></path></svg>';
          stockEl.append(document.createTextNode(out ? 'Stok habis' : `Stok ${fmtQty(p.stock)} ${p.unit}`));
          stockEl.classList.add(out ? 'text-red-700' : 'text-gray-500');
          return el;
        }

        function renderGrid() {
          const list = visibleProducts();
          grid.replaceChildren(...list.map(productCard));
          $('product-count').textContent = `${list.length} produk`;
          $('grid-empty').hidden = list.length > 0;
        }

        function renderChips() {
          const chips = [{ id: 0, name: 'Semua' }, ...CATEGORIES];
          $('category-chips').replaceChildren(...chips.map((c) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.dataset.category = c.id;
            b.setAttribute('aria-pressed', String(category === c.id));
            b.className = 'min-h-10 shrink-0 rounded-xl border px-4 text-sm font-semibold shadow-sm transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 ' +
              (category === c.id ? 'border-teal-800 bg-teal-800 text-white shadow-teal-900/10' : 'border-gray-200 bg-white text-gray-600 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-900');
            b.textContent = c.name;
            return b;
          }));
        }

        /* ---------- keranjang ---------- */
        function setQty(id, qty) {
          const p = byId.get(id);
          if (!p) return;
          qty = round3(qty);

          if (!(qty > 0)) {
            cart.delete(id);
          } else if (qty > p.stock) {
            if (p.stock <= 0) { notify(`${p.name} sedang habis.`); return; }
            cart.set(id, p.stock);
            notify(`Stok ${p.name} hanya ${fmtQty(p.stock)} ${p.unit}.`);
          } else {
            cart.set(id, qty);
          }
          afterCartChange();
        }
        const addToCart = (id, step = 1) => setQty(id, (cart.get(id) || 0) + step);

        function cartRow(id, qty) {
          const p = byId.get(id);
          const li = document.createElement('li');
          li.dataset.id = id;
          li.className = 'flex flex-col gap-2.5 border-b border-gray-100 py-4 last:border-0';
          li.innerHTML = `
            <div class="flex items-start justify-between gap-3">
              <div class="min-w-0">
                <p class="m-0 text-sm leading-snug font-semibold text-gray-900" data-name></p>
                <p class="m-0 mt-1 text-xs text-gray-500" data-price></p>
              </div>
              <p class="m-0 shrink-0 text-sm font-bold text-gray-900" data-line></p>
            </div>
            <div class="flex items-center gap-2">
              <button type="button" data-act="dec" aria-label="Kurangi" class="inline-flex size-10 items-center justify-center rounded-lg border border-gray-200 bg-white text-lg text-gray-700 transition hover:border-teal-300 hover:bg-teal-50 hover:text-teal-800 focus-visible:outline-2 focus-visible:outline-teal-700">−</button>
              <input type="number" data-act="qty" min="0" step="any" inputmode="decimal" aria-label="Jumlah" class="h-10 w-16 rounded-lg border border-gray-200 bg-white text-center text-sm font-semibold text-gray-900 focus:border-teal-700 focus:ring-2 focus:ring-teal-700/10 focus:outline-none" />
              <button type="button" data-act="inc" aria-label="Tambah" class="inline-flex size-10 items-center justify-center rounded-lg border border-gray-200 bg-white text-lg text-gray-700 transition hover:border-teal-300 hover:bg-teal-50 hover:text-teal-800 focus-visible:outline-2 focus-visible:outline-teal-700">+</button>
              <span class="min-w-0 truncate text-xs text-gray-500" data-unit></span>
              <button type="button" data-act="del" aria-label="Hapus produk" class="ms-auto inline-flex size-10 shrink-0 items-center justify-center rounded-lg text-red-600 transition hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-red-700">
                <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"></path></svg>
              </button>
            </div>`;
          li.querySelector('[data-name]').textContent = p.name;
          li.querySelector('[data-price]').textContent = `${rupiah(p.price)} / ${p.unit}`;
          li.querySelector('[data-line]').textContent = rupiah(Math.round(qty * p.price));
          li.querySelector('[data-act="qty"]').value = qty;
          li.querySelector('[data-unit]').textContent = p.unit;
          return li;
        }

        function renderCart() {
          cartList.replaceChildren(...[...cart].map(([id, qty]) => cartRow(id, qty)));
          $('cart-empty').hidden = cart.size > 0;
          cartList.hidden = cart.size === 0;
        }

        /* ---------- total dan pembayaran ---------- */
        function totals() {
          let subtotal = 0;
          cart.forEach((qty, id) => { subtotal += Math.round(qty * byId.get(id).price); });
          const discount = Math.min(Math.max(parseInt($('discount').value, 10) || 0, 0), subtotal);
          const total = subtotal - discount;
          const paid = parseInt($('paid').value, 10) || 0;
          return { subtotal, discount, total, paid };
        }

        function quickAmounts(total) {
          if (total <= 0) return [];
          const set = new Set([total]);
          [5000, 10000, 20000, 50000, 100000].forEach((d) => {
            const v = Math.ceil(total / d) * d;
            if (v > total) set.add(v);
          });
          return [...set].sort((a, b) => a - b).slice(0, 4);
        }

        function renderTotals() {
          const { subtotal, total, paid } = totals();
          $('t-subtotal').textContent = rupiah(subtotal);
          $('t-total').textContent = rupiah(total);

          document.querySelectorAll('[data-method]').forEach((b) => {
            const on = b.dataset.method === method;
            b.setAttribute('aria-pressed', String(on));
            b.className = 'inline-flex min-h-11 flex-1 items-center justify-center gap-1.5 rounded-xl border text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 ' +
              (on ? 'border-teal-800 bg-teal-800 text-white shadow-sm shadow-teal-900/10' : 'border-gray-200 bg-white text-gray-600 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-900');
          });

          const cash = method === 'cash';
          $('cash-box').hidden = !cash;

          if (cash) {
            $('quick').replaceChildren(...quickAmounts(total).map((amount, i) => {
              const b = document.createElement('button');
              b.type = 'button';
              b.dataset.amount = amount;
              b.className = 'min-h-9 rounded-lg border border-gray-200 bg-white px-3 text-xs font-medium text-gray-700 shadow-sm transition hover:border-teal-300 hover:bg-teal-50 hover:text-teal-900 focus-visible:outline-2 focus-visible:outline-teal-700';
              b.textContent = i === 0 ? 'Uang pas' : rupiah(amount);
              return b;
            }));

            const change = $('t-change');
            if ($('paid').value === '' || total <= 0) {
              change.textContent = '';
            } else if (paid >= total) {
              change.textContent = `Kembalian ${rupiah(paid - total)}`;
              change.className = 'm-0 text-sm font-semibold text-teal-800';
            } else {
              change.textContent = `Kurang ${rupiah(total - paid)}`;
              change.className = 'm-0 text-sm font-semibold text-red-700';
            }
          }

          const ready = cart.size > 0 && (!cash || paid >= total);
          $('pay').disabled = busy || !ready;
          $('pay-label').textContent = busy ? 'Memproses…' : `Bayar ${rupiah(total)}`;
        }

        function afterCartChange() {
          save();
          renderCart();
          renderTotals();
        }

        function applyStocks(list) {
          (list || []).forEach(({ id, stock }) => {
            const p = byId.get(id);
            if (p) p.stock = stock;
            const qty = cart.get(id);
            if (qty !== undefined && qty > stock) {
              if (stock <= 0) cart.delete(id); else cart.set(id, stock);
            }
          });
          renderGrid();
          afterCartChange();
        }

        /* ---------- checkout ---------- */
        async function checkout() {
          const { total, discount, paid } = totals();
          if ($('pay').disabled) return;

          busy = true;
          $('pay-msg').textContent = '';
          renderTotals();

          const body = {
            client_token: token,
            items: [...cart].map(([product_id, qty]) => ({ product_id, qty })),
            discount,
            payment_method: method,
            paid_amount: method === 'cash' ? paid : total,
          };

          try {
            const res = await fetch(CHECKOUT_URL, {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
              body: JSON.stringify(body),
            });
            const data = await res.json().catch(() => ({}));

            if (res.status === 401 || res.status === 419) {
              $('pay-msg').textContent = 'Sesi login habis. Muat ulang halaman (F5) dan masuk lagi. Keranjang tetap tersimpan.';
              return;
            }
            if (!res.ok) {
              let text = data.message || 'Transaksi gagal. Coba lagi.';
              if (data.errors) text = Object.values(data.errors).flat()[0] || text;
              $('pay-msg').textContent = text;
              if (data.stocks) applyStocks(data.stocks);
              return;
            }

            applyStocks(data.stocks);
            showSuccess(data);
          } catch (e) {
            // Aman ditekan ulang: token yang sama tidak akan membuat transaksi ganda
            $('pay-msg').textContent = 'Tidak bisa terhubung ke server. Periksa koneksi, lalu tekan Bayar lagi. Transaksi tidak akan tercatat dua kali.';
          } finally {
            busy = false;
            renderTotals();
          }
        }

        function printReceipt(url) {
          let frame = $('print-frame');
          if (!frame) {
            frame = document.createElement('iframe');
            frame.id = 'print-frame';
            frame.title = 'Cetak struk';
            frame.setAttribute('aria-hidden', 'true');
            frame.style.cssText = 'position:fixed;width:0;height:0;border:0;';
            document.body.appendChild(frame);
          }
          frame.src = url + (url.includes('?') ? '&' : '?') + 'print=1&t=' + Date.now();
        }

        function showSuccess(data) {
          cart.clear();
          token = newToken();
          $('discount').value = '';
          $('paid').value = '';
          afterCartChange();

          $('done-invoice').textContent = data.invoice_no;
          $('done-total').textContent = rupiah(data.total);
          $('done-paid').textContent = rupiah(data.paid);
          $('done-change').textContent = rupiah(data.change);
          $('done-open').href = data.receipt_url;
          doneDialog.dataset.receipt = data.receipt_url;
          doneDialog.showModal();
          $('done-new').focus();

          if ($('auto-print').checked) printReceipt(data.receipt_url);
        }

        /* ---------- event ---------- */
        grid.addEventListener('click', (e) => {
          const btn = e.target.closest('button[data-id]');
          if (btn) addToCart(Number(btn.dataset.id));
        });

        $('category-chips').addEventListener('click', (e) => {
          const btn = e.target.closest('[data-category]');
          if (!btn) return;
          category = Number(btn.dataset.category);
          renderChips();
          renderGrid();
        });

        cartList.addEventListener('click', (e) => {
          const btn = e.target.closest('[data-act]');
          if (!btn || btn.tagName !== 'BUTTON') return;
          const id = Number(btn.closest('li').dataset.id);
          if (btn.dataset.act === 'inc') addToCart(id, 1);
          if (btn.dataset.act === 'dec') addToCart(id, -1);
          if (btn.dataset.act === 'del') setQty(id, 0);
        });
        cartList.addEventListener('change', (e) => {
          if (e.target.dataset.act !== 'qty') return;
          const id = Number(e.target.closest('li').dataset.id);
          setQty(id, parseFloat(e.target.value) || 0);
        });

        $('cart-clear').addEventListener('click', () => {
          if (cart.size === 0) return;
          cart.clear();
          afterCartChange();
          focusSearch();
        });

        document.querySelectorAll('[data-method]').forEach((b) => b.addEventListener('click', () => {
          method = b.dataset.method;
          renderTotals();
        }));
        $('discount').addEventListener('input', renderTotals);
        $('paid').addEventListener('input', renderTotals);
        $('paid').addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); checkout(); } });
        $('quick').addEventListener('click', (e) => {
          const btn = e.target.closest('[data-amount]');
          if (!btn) return;
          $('paid').value = btn.dataset.amount;
          renderTotals();
        });
        $('pay').addEventListener('click', checkout);

        // pencarian dan scan barcode
        search.addEventListener('input', () => { query = search.value; renderGrid(); });
        search.addEventListener('keydown', (e) => {
          if (e.key === 'Escape') { search.value = ''; query = ''; renderGrid(); return; }
          if (e.key !== 'Enter') return;
          e.preventDefault();

          const value = search.value.trim();
          if (!value) return;

          const exact = PRODUCTS.find((p) => p.barcode === value);
          const matches = visibleProducts();
          const target = exact || (matches.length === 1 ? matches[0] : null);

          if (target) {
            addToCart(target.id);
            search.value = '';
            query = '';
            renderGrid();
          } else {
            notify(matches.length ? 'Pilih produk dari daftar.' : 'Produk tidak ditemukan.');
          }
        });
        document.addEventListener('keydown', (e) => {
          if (e.key === 'F2') { e.preventDefault(); search.focus(); search.select(); }
        });

        // dialog berhasil
        $('done-print').addEventListener('click', () => printReceipt(doneDialog.dataset.receipt));
        $('done-new').addEventListener('click', () => doneDialog.close());
        doneDialog.addEventListener('close', focusSearch);
        $('auto-print').addEventListener('change', (e) => {
          try { localStorage.setItem(PRINT_KEY, e.target.checked ? '1' : '0'); } catch (err) {}
        });
        try { $('auto-print').checked = localStorage.getItem(PRINT_KEY) === '1'; } catch (e) {}

        /* ---------- mulai ---------- */
        load();
        renderChips();
        renderGrid();
        afterCartChange();
        focusSearch();
      })();
    </script>
  @endpush
</x-layouts.kasir>
