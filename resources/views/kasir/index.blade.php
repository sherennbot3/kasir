<x-layouts.kasir title="Kasir">
  <x-slot:center>
    <label for="pos-search" class="sr-only">Cari produk atau scan barcode</label>
    <input id="pos-search" type="search" autocomplete="off" placeholder="Cari produk / scan barcode (F2)"
           class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-900 placeholder:text-gray-500 focus:border-teal-700 focus:ring-2 focus:ring-teal-700/30 focus:outline-none" />
  </x-slot:center>

  <div class="lg:flex lg:h-full lg:overflow-hidden">
    {{-- produk --}}
    <section class="min-w-0 flex-1 p-4 lg:overflow-y-auto" aria-label="Daftar produk">
      <div id="category-chips" class="mb-4 flex flex-wrap gap-2"></div>
      <div id="product-grid" class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5"></div>
      <p id="grid-empty" hidden class="py-12 text-center text-gray-700">Produk tidak ditemukan.</p>
    </section>

    {{-- keranjang --}}
    <aside class="flex w-full shrink-0 flex-col border-t border-gray-200 bg-white lg:h-full lg:w-96 lg:border-s lg:border-t-0" aria-label="Keranjang">
      <div class="flex items-center justify-between px-4 pt-4">
        <h2 class="m-0 text-base font-semibold text-gray-900">Keranjang</h2>
        <button id="cart-clear" type="button" class="min-h-11 rounded-lg px-3 text-sm font-medium text-red-700 hover:bg-red-50">Kosongkan</button>
      </div>

      <ul id="cart-list" class="m-0 min-h-24 flex-1 list-none overflow-y-auto px-4 py-0"></ul>
      <p id="cart-empty" class="m-0 px-4 py-8 text-center text-sm text-gray-700">Keranjang kosong. Pilih produk atau scan barcode.</p>

      <div class="flex flex-col gap-3 border-t border-gray-200 p-4">
        <div class="flex justify-between text-sm text-gray-800"><span>Subtotal</span><span id="t-subtotal">Rp 0</span></div>
        <div class="flex items-center justify-between gap-3 text-sm text-gray-800">
          <label for="discount">Diskon (Rp)</label>
          <input id="discount" type="number" min="0" step="1" inputmode="numeric" placeholder="0"
                 class="h-10 w-32 rounded-lg border border-gray-300 px-3 text-end text-sm text-gray-900 focus:border-teal-700 focus:outline-none" />
        </div>
        <div class="flex justify-between text-xl font-bold text-gray-900"><span>Total</span><span id="t-total" class="text-teal-700">Rp 0</span></div>

        <div class="flex gap-2" role="group" aria-label="Metode pembayaran">
          <button type="button" data-method="cash" class="min-h-11 flex-1 rounded-lg border text-sm font-medium">Tunai</button>
          <button type="button" data-method="qris" class="min-h-11 flex-1 rounded-lg border text-sm font-medium">QRIS</button>
          <button type="button" data-method="transfer" class="min-h-11 flex-1 rounded-lg border text-sm font-medium">Transfer</button>
        </div>

        <div id="cash-box" class="flex flex-col gap-2">
          <input id="paid" type="number" min="0" step="1" inputmode="numeric" placeholder="Uang diterima (Rp)" aria-label="Uang diterima"
                 class="h-11 rounded-lg border border-gray-300 px-3 text-sm text-gray-900 focus:border-teal-700 focus:outline-none" />
          <div id="quick" class="flex flex-wrap gap-2"></div>
          <p id="t-change" class="m-0 text-sm font-semibold text-gray-800"></p>
        </div>

        <p id="pos-notice" role="status" class="m-0 min-h-5 text-sm text-amber-800"></p>
        <p id="pay-msg" role="alert" class="m-0 text-sm font-medium text-red-700"></p>
        <button id="pay" type="button"
                class="h-14 w-full rounded-xl bg-teal-700 text-base font-semibold text-white hover:bg-teal-800 disabled:cursor-not-allowed disabled:bg-gray-300 disabled:text-gray-600">Bayar</button>
      </div>
    </aside>
  </div>

  {{-- transaksi berhasil --}}
  <dialog id="done-dialog" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-white p-0 text-gray-900 shadow-xl backdrop:bg-black/40">
    <div class="p-6 text-center">
      <div class="mx-auto mb-3 flex size-14 items-center justify-center rounded-full bg-teal-100 text-2xl text-teal-800" aria-hidden="true">✓</div>
      <h2 class="mb-1 text-xl font-semibold">Transaksi berhasil</h2>
      <p id="done-invoice" class="mb-4 text-sm text-gray-700"></p>
      <div class="mb-4 flex justify-between text-sm"><span class="text-gray-700">Total</span><span id="done-total" class="font-semibold"></span></div>
      <div class="mb-5 flex justify-between text-sm"><span class="text-gray-700">Dibayar</span><span id="done-paid" class="font-semibold"></span></div>
      <p class="mb-1 text-sm text-gray-700">Kembalian</p>
      <p id="done-change" class="mb-5 text-3xl font-bold text-teal-700"></p>
      <label class="mb-5 flex min-h-11 items-center justify-center gap-2 text-sm text-gray-800">
        <input id="auto-print" type="checkbox" class="size-4" /> Cetak struk otomatis
      </label>
      <div class="flex gap-3">
        <button id="done-print" type="button" class="min-h-11 flex-1 rounded-lg border border-gray-300 bg-white text-sm font-medium text-gray-800 hover:bg-gray-50">Cetak struk</button>
        <button id="done-new" type="button" class="min-h-11 flex-1 rounded-lg bg-teal-700 text-sm font-semibold text-white hover:bg-teal-800">Transaksi baru</button>
      </div>
      <a id="done-open" href="#" target="_blank" rel="noopener" class="mt-4 inline-block text-sm text-teal-800 underline">Buka struk di tab baru</a>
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
          el.className = 'flex flex-col gap-1 rounded-xl border border-gray-200 bg-white p-2.5 text-start shadow-sm transition hover:border-teal-700 focus-visible:ring-2 focus-visible:ring-teal-700 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50';
          el.innerHTML = `
            <img alt="" width="400" height="300" loading="lazy" decoding="async" class="aspect-[4/3] w-full rounded-lg bg-gray-200 object-cover" />
            <span class="mt-1 block text-sm leading-snug font-semibold text-gray-900" data-name></span>
            <span class="block text-sm font-semibold text-teal-700" data-price></span>
            <span class="block text-xs" data-stock></span>`;
          el.querySelector('img').src = p.image;
          el.querySelector('[data-name]').textContent = p.name;
          el.querySelector('[data-price]').textContent = rupiah(p.price);
          const stockEl = el.querySelector('[data-stock]');
          stockEl.textContent = out ? 'Habis' : `Stok ${fmtQty(p.stock)} ${p.unit}`;
          stockEl.classList.add(out ? 'text-red-700' : 'text-gray-700');
          return el;
        }

        function renderGrid() {
          const list = visibleProducts();
          grid.replaceChildren(...list.map(productCard));
          $('grid-empty').hidden = list.length > 0;
        }

        function renderChips() {
          const chips = [{ id: 0, name: 'Semua' }, ...CATEGORIES];
          $('category-chips').replaceChildren(...chips.map((c) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.dataset.category = c.id;
            b.setAttribute('aria-pressed', String(category === c.id));
            b.className = 'min-h-11 rounded-full border px-4 text-sm font-medium ' +
              (category === c.id ? 'border-teal-700 bg-teal-700 text-white' : 'border-gray-300 bg-white text-gray-800 hover:bg-gray-50');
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
          li.className = 'flex flex-col gap-2 border-b border-gray-200 py-3';
          li.innerHTML = `
            <div class="flex items-start justify-between gap-3">
              <div class="min-w-0">
                <p class="m-0 text-sm font-semibold text-gray-900" data-name></p>
                <p class="m-0 text-xs text-gray-700" data-price></p>
              </div>
              <p class="m-0 shrink-0 text-sm font-semibold text-gray-900" data-line></p>
            </div>
            <div class="flex items-center gap-2">
              <button type="button" data-act="dec" aria-label="Kurangi" class="size-11 rounded-lg border border-gray-300 bg-white text-lg text-gray-800 hover:bg-gray-50">−</button>
              <input type="number" data-act="qty" min="0" step="any" inputmode="decimal" aria-label="Jumlah" class="h-11 w-20 rounded-lg border border-gray-300 text-center text-sm text-gray-900" />
              <button type="button" data-act="inc" aria-label="Tambah" class="size-11 rounded-lg border border-gray-300 bg-white text-lg text-gray-800 hover:bg-gray-50">+</button>
              <span class="text-xs text-gray-700" data-unit></span>
              <button type="button" data-act="del" class="ms-auto min-h-11 rounded-lg px-3 text-sm font-medium text-red-700 hover:bg-red-50">Hapus</button>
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
            b.className = 'min-h-11 flex-1 rounded-lg border text-sm font-medium ' +
              (on ? 'border-teal-700 bg-teal-700 text-white' : 'border-gray-300 bg-white text-gray-800 hover:bg-gray-50');
          });

          const cash = method === 'cash';
          $('cash-box').hidden = !cash;

          if (cash) {
            $('quick').replaceChildren(...quickAmounts(total).map((amount, i) => {
              const b = document.createElement('button');
              b.type = 'button';
              b.dataset.amount = amount;
              b.className = 'min-h-11 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 hover:bg-gray-50';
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
          $('pay').textContent = busy ? 'Memproses…' : `Bayar ${rupiah(total)}`;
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
          search.focus();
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
        doneDialog.addEventListener('close', () => search.focus());
        $('auto-print').addEventListener('change', (e) => {
          try { localStorage.setItem(PRINT_KEY, e.target.checked ? '1' : '0'); } catch (err) {}
        });
        try { $('auto-print').checked = localStorage.getItem(PRINT_KEY) === '1'; } catch (e) {}

        /* ---------- mulai ---------- */
        load();
        renderChips();
        renderGrid();
        afterCartChange();
        search.focus();
      })();
    </script>
  @endpush
</x-layouts.kasir>
