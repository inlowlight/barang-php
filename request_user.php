<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .catalog-card { transition: transform .15s ease, box-shadow .15s ease; }
        .catalog-card:hover { transform: translate(2px, 2px); box-shadow: 3px 3px 0 #111 !important; }
        .cart-bounce { animation: bounce 0.5s; }
        @keyframes bounce { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.18); } }
    </style>
</head>
<body class="flex bg-gray-100 font-sans text-gray-800 h-screen overflow-hidden">
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 flex flex-col h-full overflow-hidden relative">
        <header class="p-4 md:p-6 z-20 sticky top-0">
            <div class="max-w-7xl mx-auto flex flex-col gap-4">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <button onclick="toggleSidebar()" class="md:hidden bg-white text-black px-3 py-2"><i class="fa-solid fa-bars text-xl"></i></button>
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.22em] text-neutral-600">Katalog Request</p>
                            <h1 class="text-3xl md:text-5xl font-black text-black leading-tight">Pilih Barang</h1>
                        </div>
                    </div>

                    <button onclick="toggleCart()" class="relative bg-lime-200 text-black border-2 border-black shadow-[5px_5px_0_#111] px-4 py-3 rounded-xl font-black flex items-center gap-2">
                        <i class="fa-solid fa-cart-shopping text-xl" id="cartIcon"></i>
                        <span class="hidden sm:inline">Keranjang</span>
                        <span id="cartCount" class="absolute -top-2 -right-2 bg-rose-200 text-black text-[11px] font-black px-2 py-0.5 rounded-full border-2 border-black hidden">0</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-3 lg:grid-cols-[1fr_auto_auto]">
                    <div class="relative">
                        <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-black"></i>
                        <input type="text" id="searchBar" oninput="filterItems()" class="w-full bg-white border-2 border-black rounded-2xl py-4 pl-11 pr-4 text-sm font-bold shadow-[4px_4px_0_#111] outline-none" placeholder="Cari nama barang...">
                    </div>
                    <div class="bg-sky-200 border-2 border-black rounded-2xl px-4 py-3 shadow-[4px_4px_0_#111] font-black text-sm">
                        <i class="fa-solid fa-boxes-stacked mr-2"></i><span id="totalItems">0</span> barang tersedia
                    </div>
                    <div class="bg-amber-200 border-2 border-black rounded-2xl px-4 py-3 shadow-[4px_4px_0_#111] font-black text-sm">
                        <i class="fa-solid fa-user mr-2"></i><?php echo $_SESSION['fullname']; ?>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-4 md:p-6" id="catalog-container">
            <div class="max-w-7xl mx-auto">
                <div id="itemGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-5">
                    <div class="col-span-full p-10 text-center font-black text-neutral-500">Memuat katalog...</div>
                </div>
            </div>
        </div>

        <div id="cartOverlay" class="fixed inset-0 bg-black/55 z-40 hidden transition-opacity backdrop-blur-sm" onclick="toggleCart()"></div>

        <aside id="cartSidebar" class="fixed inset-y-0 right-0 w-full md:w-[430px] bg-white z-50 transform translate-x-full transition-transform duration-300 flex flex-col border-l-2 border-black shadow-[-8px_0_0_#111]">
            <div class="p-5 border-b-2 border-black bg-lime-200 text-black flex justify-between items-center">
                <div>
                    <p class="text-xs font-black uppercase tracking-wider">Request Barang</p>
                    <h2 class="font-black text-2xl flex items-center gap-2"><i class="fa-solid fa-basket-shopping"></i> Keranjang</h2>
                </div>
                <button onclick="toggleCart()" class="bg-white text-black border-2 border-black shadow-[3px_3px_0_#111] px-3 py-2 rounded-lg transition"><i class="fa-solid fa-times text-lg"></i></button>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-[#fbf7ef]" id="cartItems"></div>

            <div class="p-4 bg-white border-t-2 border-black">
                <div class="mb-3 p-3 bg-sky-100 rounded-xl border-2 border-black flex items-center justify-between">
                    <span class="text-xs text-black font-black uppercase">Pemohon</span>
                    <span class="font-black text-black text-sm"><?php echo $_SESSION['fullname']; ?></span>
                </div>
                <div class="mb-4">
                    <label class="block text-xs font-black text-black uppercase tracking-wider mb-2">Tanggal Request</label>
                    <input type="date" id="reqDate" class="w-full border-2 border-black rounded-xl p-3 text-sm font-bold shadow-[3px_3px_0_#111]">
                </div>
                <button onclick="submitRequest()" class="w-full bg-lime-200 text-black border-2 border-black shadow-[5px_5px_0_#111] hover:shadow-[2px_2px_0_#111] font-black py-3 rounded-xl flex justify-center items-center gap-2 transition">
                    <i class="fa-solid fa-paper-plane"></i> KIRIM REQUEST
                </button>
            </div>
        </aside>
    </main>

    <div id="confirmModal" class="fixed inset-0 z-[200] hidden">
        <div class="absolute inset-0 bg-black/55 backdrop-blur-sm" onclick="closeConfirmModal(false)"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div id="confirmModalContent" class="bg-white rounded-2xl border-2 border-black shadow-[8px_8px_0_#111] w-full max-w-sm transform scale-95 opacity-0 transition-all duration-300 overflow-hidden">
                <div class="bg-sky-200 border-b-2 border-black p-5 text-center">
                    <div id="confirmIcon" class="w-16 h-16 mx-auto mb-3 rounded-2xl border-2 border-black bg-white shadow-[4px_4px_0_#111] flex items-center justify-center text-black">
                        <i class="fa-solid fa-paper-plane text-3xl"></i>
                    </div>
                    <h3 id="confirmTitle" class="text-xl font-black text-black">Konfirmasi</h3>
                </div>
                <div class="p-6 text-center">
                    <p id="confirmMessage" class="text-black text-sm font-bold mb-6">Apakah Anda yakin?</p>
                    <div class="flex gap-3">
                        <button onclick="closeConfirmModal(false)" class="flex-1 py-3 px-4 bg-white border-2 border-black shadow-[3px_3px_0_#111] text-black font-black rounded-xl transition">Batal</button>
                        <button onclick="closeConfirmModal(true)" class="flex-1 py-3 px-4 bg-lime-200 border-2 border-black shadow-[3px_3px_0_#111] text-black font-black rounded-xl transition">Ya, Kirim</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="toast-container" class="fixed bottom-5 right-5 z-[100] flex flex-col-reverse gap-2 pointer-events-none"></div>

    <script>
        let inventory = [], cart = [], db = {};
        const STORAGE_KEY = `asetku_cart_<?php echo $_SESSION['user_id']; ?>`;

        document.addEventListener('DOMContentLoaded', async () => {
            await loadData();
            document.getElementById('reqDate').valueAsDate = new Date();

            const searchParam = new URLSearchParams(window.location.search).get('search');
            if(searchParam) {
                document.getElementById('searchBar').value = searchParam;
                filterItems();
                showToast(`Menampilkan hasil pencarian: "${searchParam}"`, 'success');
            }
        });

        function saveCart() { localStorage.setItem(STORAGE_KEY, JSON.stringify(cart)); }
        function loadCart() {
            const saved = localStorage.getItem(STORAGE_KEY);
            if (saved) {
                try {
                    const parsedCart = JSON.parse(saved);
                    cart = parsedCart.map(c => {
                        const freshItem = inventory.find(i => i.id == c.id);
                        if (freshItem) return { ...c, remain: freshItem.remain };
                        return null;
                    }).filter(Boolean);
                    updateCartUI();
                } catch (e) { console.error(e); }
            }
        }

        async function loadData() {
            try {
                const res = await fetch('api.php?action=get_all');
                const data = await res.json();
                db.transactions = data.transactions || [];
                const catMap = (data.categories || []).reduce((map, c) => { map[c.id] = c.name; return map; }, {});

                inventory = (data.procurements || []).map(p => {
                    const out = db.transactions.filter(t => t.procurement_id == p.id).reduce((a,b)=>a+parseFloat(b.qty), 0);
                    return { ...p, remain: parseFloat(p.qty) - out, category_name: catMap[p.category_id] || 'Tanpa kategori' };
                }).filter(p => p.remain > 0);

                document.getElementById('totalItems').innerText = inventory.length;
                renderCatalog(inventory);
                loadCart();
                updateCartUI();
            } catch(e) {
                console.error(e);
                showToast('Gagal memuat katalog', 'error');
            }
        }

        function renderCatalog(items) {
            const grid = document.getElementById('itemGrid');
            if(items.length === 0) {
                grid.innerHTML = '<div class="col-span-full border-2 border-black rounded-2xl bg-white p-12 text-center shadow-[6px_6px_0_#111]"><i class="fa-solid fa-box-open text-5xl mb-4"></i><p class="font-black">Tidak ada barang ditemukan.</p></div>';
                return;
            }

            grid.innerHTML = items.map(item => {
                const stockTone = item.remain < 5 ? 'bg-rose-200' : item.remain < 10 ? 'bg-amber-200' : 'bg-lime-200';
                return `
                <article class="catalog-card bg-white rounded-2xl border-2 border-black shadow-[6px_6px_0_#111] overflow-hidden flex flex-col h-full">
                    <div class="p-4 border-b-2 border-black ${stockTone} flex items-start justify-between gap-3">
                        <span class="h-12 w-12 shrink-0 rounded-xl border-2 border-black bg-white shadow-[3px_3px_0_#111] flex items-center justify-center"><i class="fa-solid fa-box text-xl"></i></span>
                        <span class="text-right text-xs font-black uppercase">Stok<br><strong class="text-lg">${item.remain} ${item.unit || ''}</strong></span>
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <p class="text-[11px] font-black uppercase tracking-wider text-neutral-500 mb-2">${item.category_name}</p>
                        <h3 class="font-black text-lg text-black leading-tight mb-3" title="${item.item_name}">${item.item_name}</h3>
                        <div class="mt-auto">
                            <button onclick="addToCart(${item.id})" class="w-full py-3 bg-sky-200 border-2 border-black text-black text-sm font-black rounded-xl shadow-[4px_4px_0_#111] hover:shadow-[2px_2px_0_#111] transition flex justify-center items-center gap-2">
                                <i class="fa-solid fa-cart-plus"></i> Tambah
                            </button>
                        </div>
                    </div>
                </article>`;
            }).join('');
        }

        function filterItems() {
            const term = document.getElementById('searchBar').value.toLowerCase();
            renderCatalog(inventory.filter(i =>
                i.item_name.toLowerCase().includes(term) ||
                (i.category_name || '').toLowerCase().includes(term) ||
                (i.unit || '').toLowerCase().includes(term)
            ));
        }

        function addToCart(id) {
            const item = inventory.find(i => i.id == id);
            const exist = cart.find(c => c.id == id);

            if(exist) {
                if(exist.qty < item.remain) {
                    exist.qty++;
                    saveCart();
                    showToast(`${item.item_name} ditambahkan (+1)`, 'success');
                } else showToast('Stok maksimal tercapai!', 'error');
            } else {
                cart.push({ ...item, qty: 1, note: '' });
                saveCart();
                showToast(`${item.item_name} masuk keranjang`, 'success');
            }
            animateCartIcon();
            updateCartUI();
        }

        function updateCartUI() {
            const container = document.getElementById('cartItems');
            const countBadge = document.getElementById('cartCount');

            if(cart.length > 0) {
                countBadge.innerText = cart.length;
                countBadge.classList.remove('hidden');

                container.innerHTML = cart.map((c, i) => `
                    <div class="bg-white p-4 rounded-2xl border-2 border-black shadow-[4px_4px_0_#111]">
                        <div class="flex gap-3">
                            <div class="w-11 h-11 bg-sky-100 rounded-xl flex items-center justify-center text-black border-2 border-black"><i class="fa-solid fa-box"></i></div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-black text-black truncate">${c.item_name}</h4>
                                <p class="text-[11px] font-bold text-neutral-500">${c.category_name || ''}</p>
                                <div class="flex items-center gap-2 mt-3">
                                    <button onclick="changeQty(${i}, -1)" class="w-7 h-7 bg-white border-2 border-black rounded-lg text-black font-black transition">-</button>
                                    <input type="number" value="${c.qty}" min="1" max="${c.remain}" onchange="setQty(${i}, this.value)" class="w-14 h-8 text-sm font-black text-center border-2 border-black rounded-lg outline-none">
                                    <button onclick="changeQty(${i}, 1)" class="w-7 h-7 bg-lime-200 border-2 border-black rounded-lg text-black font-black transition">+</button>
                                    <button onclick="removeItem(${i})" class="ml-auto bg-rose-200 text-black border-2 border-black shadow-[2px_2px_0_#111] w-8 h-8 rounded-lg flex items-center justify-center transition"><i class="fa-solid fa-trash text-xs"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <input type="text" placeholder="Catatan item..." value="${c.note || ''}" onchange="setNote(${i}, this.value)" class="w-full border-2 border-black rounded-xl px-3 py-2 text-xs font-bold outline-none bg-white">
                        </div>
                    </div>
                `).join('');
            } else {
                countBadge.classList.add('hidden');
                container.innerHTML = '<div class="text-center text-black mt-16 flex flex-col items-center"><div class="bg-white border-2 border-black shadow-[4px_4px_0_#111] p-5 rounded-2xl mb-4"><i class="fa-solid fa-cart-arrow-down text-4xl"></i></div><p class="font-black">Keranjang masih kosong.</p><p class="text-xs font-bold text-neutral-500 mt-1">Pilih barang dari katalog.</p></div>';
            }
        }

        function changeQty(index, delta) {
            const item = cart[index];
            const newVal = item.qty + delta;
            if(newVal > 0 && newVal <= item.remain) {
                item.qty = newVal;
                saveCart();
                updateCartUI();
            }
        }

        function setQty(index, val) {
            const item = cart[index];
            let n = parseInt(val) || 1;
            if(n < 1) n = 1;
            if(n > item.remain) n = item.remain;
            item.qty = n;
            saveCart();
            updateCartUI();
        }

        function removeItem(index) {
            cart.splice(index, 1);
            saveCart();
            updateCartUI();
        }

        function setNote(index, val) {
            cart[index].note = val;
            saveCart();
        }

        function toggleCart() {
            document.getElementById('cartSidebar').classList.toggle('translate-x-full');
            document.getElementById('cartOverlay').classList.toggle('hidden');
        }

        function animateCartIcon() {
            const icon = document.getElementById('cartIcon');
            icon.classList.add('cart-bounce');
            setTimeout(() => icon.classList.remove('cart-bounce'), 500);
        }

        let confirmResolve = null;
        function showConfirm(message, title = 'Konfirmasi') {
            return new Promise((resolve) => {
                confirmResolve = resolve;
                document.getElementById('confirmTitle').innerText = title;
                document.getElementById('confirmMessage').innerText = message;
                document.getElementById('confirmModal').classList.remove('hidden');
                setTimeout(() => {
                    document.getElementById('confirmModalContent').classList.remove('scale-95', 'opacity-0');
                    document.getElementById('confirmModalContent').classList.add('scale-100', 'opacity-100');
                }, 10);
            });
        }

        function closeConfirmModal(result) {
            document.getElementById('confirmModalContent').classList.add('scale-95', 'opacity-0');
            document.getElementById('confirmModalContent').classList.remove('scale-100', 'opacity-100');
            setTimeout(() => {
                document.getElementById('confirmModal').classList.add('hidden');
                if(confirmResolve) confirmResolve(result);
            }, 200);
        }

        async function submitRequest() {
            const date = document.getElementById('reqDate').value;
            if(cart.length === 0) return showToast('Keranjang kosong!', 'error');
            if(!date) return showToast('Tanggal wajib diisi!', 'error');

            const confirmed = await showConfirm(`Kirim permintaan untuk ${cart.length} jenis barang?`, 'Kirim Request');
            if(!confirmed) return;

            try {
                const res = await fetch('api.php?action=create_request', {
                    method: 'POST',
                    body: JSON.stringify({
                        request_date: date,
                        items: cart.map(c => ({ procurement_id: c.id, qty: c.qty, note: c.note || '' }))
                    })
                });
                const json = await res.json();
                if(json.status === 'success') {
                    showToast('Permintaan terkirim! Menunggu Admin.', 'success');
                    cart = [];
                    saveCart();
                    updateCartUI();
                    toggleCart();
                    loadData();
                } else showToast(json.msg, 'error');
            } catch(e) { showToast('Error koneksi', 'error'); }
        }

        function showToast(msg, type='success') {
            const c = document.getElementById('toast-container');
            const el = document.createElement('div');
            const icon = type === 'error' ? 'fa-circle-xmark' : 'fa-circle-check';
            const bgColor = type === 'error' ? 'bg-rose-200' : 'bg-lime-200';
            el.className = `${bgColor} text-black border-2 border-black shadow-[5px_5px_0_#111] px-4 py-3 rounded-xl text-sm font-black flex items-center gap-3 transform transition-all duration-300 translate-x-full pointer-events-auto`;
            el.innerHTML = `<i class="fa-solid ${icon}"></i><span>${msg}</span>`;
            c.appendChild(el);
            requestAnimationFrame(()=>el.classList.remove('translate-x-full'));
            setTimeout(() => { el.classList.add('translate-x-full'); setTimeout(()=>el.remove(),300); }, 4000);
        }
    </script>
</body>
</html>
