<?php
// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self-Order | Request Barang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
</head>
<body>

    <!-- AUTH SCREEN -->
    <div id="auth-screen" class="auth-overlay">
        <div class="auth-card">
            <div class="auth-icon">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <h1 class="auth-title">Selamat Datang</h1>
            <p class="auth-subtitle">Masukkan NIP / username untuk mulai request barang</p>
            
            <form onsubmit="checkUser(event)" autocomplete="off">
                <div class="auth-input-wrapper">
                    <input type="text" id="usernameInput" class="auth-input" 
                        placeholder="Ketik NIP / username..." 
                        oninput="handleUsernameInput(this.value)"
                        onfocus="handleUsernameInput(this.value)"
                        autocomplete="off" required>
                    <div id="usernameSuggestions" class="auth-suggestions"></div>
                </div>
                
                <div class="auth-buttons">
                    <button type="submit" id="btnCheck" class="btn-primary">
                        Lanjutkan <i class="fa-solid fa-arrow-right"></i>
                    </button>
                    <button type="button" onclick="openAiModal()" class="btn-secondary" title="Request dengan Catatan AI">
                        <i class="fa-solid fa-robot"></i>
                    </button>
                </div>
            </form>
            
            <div id="authMsg" class="auth-error hidden" style="margin-top:16px;color:#c62828;font-weight:600;"></div>
        </div>
    </div>

    <!-- MAIN APP -->
    <div id="main-app" class="hidden">
        <!-- Header -->
        <header class="header">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <span>REQUEST</span>
            </div>

            <!-- Compact search - appears in header on scroll -->
            <div class="header-search-compact" id="headerSearchCompact">
                <div class="compact-search-inner" id="compactSearchInner">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" id="searchBarCompact" placeholder="Cari..." 
                        oninput="syncSearch(this.value, 'searchBar')"
                        onfocus="expandCompactSearch()" 
                        onblur="collapseCompactSearch()">
                </div>
            </div>

            <div class="header-right">
                <span id="displayName" class="user-name">-</span>
                <button onclick="openCartModal()" class="cart-btn" title="Keranjang">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span id="cartBadge" class="cart-badge">0</span>
                </button>
                <button onclick="logoutPublic()" class="logout-btn" title="Keluar">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </div>
        </header>

        <!-- Main Content (Full Width) -->
        <main class="main-content-mobile">
            <!-- Search - original position -->
            <div class="search-bar" id="searchBarOriginal">
                <div class="search-input">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" id="searchBar" placeholder="Cari barang..." 
                        oninput="syncSearch(this.value, 'searchBarCompact')">
                </div>
            </div>

            <!-- Product Grid - 2 columns on mobile -->
            <div class="product-grid-mobile" id="itemGrid">
                <!-- Products loaded via JS -->
            </div>
        </main>
    </div>

    <!-- Cart Modal (Full Screen on Mobile) -->
    <div id="cartModal" class="cart-modal">
        <div class="cart-modal-content">
            <div class="cart-modal-header">
                <h2><i class="fa-solid fa-basket-shopping"></i> Keranjang</h2>
                <button onclick="closeCartModal()" class="close-btn">&times;</button>
            </div>
            <div class="cart-modal-body" id="cartItems">
                <div class="empty-state">Keranjang kosong</div>
            </div>
            <div class="cart-modal-footer">
                <label class="date-label">Tanggal Request</label>
                <input type="date" id="reqDate" class="date-input">
                <button onclick="submitRequest()" class="btn-submit">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Permintaan
                </button>
            </div>
        </div>
    </div>

    <!-- AI Modal -->
    <div id="aiModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-icon">
                <i class="fa-solid fa-robot"></i>
            </div>
            <h2 class="modal-title">Request dengan Catatan</h2>
            <p class="modal-subtitle">Sistem akan mencocokkan nama dan barang secara otomatis</p>
            
            <input type="text" id="aiUsername" class="modal-input" placeholder="Nama Anda...">
            <textarea id="aiNote" class="modal-textarea" placeholder="Contoh: HVS A4 2, bolpen 3, penggaris besi 1..."></textarea>
            
            <div class="modal-buttons">
                <button onclick="closeAiModal()" class="btn-cancel">Batal</button>
                <button id="btnAiProcess" onclick="processAiRequest()" class="btn-process">
                    <i class="fa-solid fa-magic"></i> Proses
                </button>
            </div>
        </div>
    </div>

    <!-- Confirm Modal -->
    <div id="confirmModal" class="modal-overlay">
        <div class="modal-content" style="text-align:center;">
            <div class="modal-icon" id="confirmIcon" style="margin:0 auto 20px;">
                <i class="fa-solid fa-question"></i>
            </div>
            <h2 class="modal-title" id="confirmTitle">Konfirmasi</h2>
            <p class="modal-subtitle" id="confirmMessage">Apakah Anda yakin?</p>
            
            <div class="modal-buttons">
                <button onclick="closeConfirmModal(false)" class="btn-cancel">Batal</button>
                <button onclick="closeConfirmModal(true)" class="btn-primary">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="toast-container"></div>

    <script>
        // State
        let currentUser = null;
        let inventory = [];
        let cart = [];
        let debounceTimer;
        const colors = ['yellow', 'green', 'pink', 'blue', 'purple', 'orange'];

        // Username Autocomplete
        function handleUsernameInput(val) {
            clearTimeout(debounceTimer);
            const suggestionsBox = document.getElementById('usernameSuggestions');
            const msg = document.getElementById('authMsg');
            msg.classList.add('hidden');

            if (val.length < 2) {
                suggestionsBox.classList.remove('show');
                return;
            }

            debounceTimer = setTimeout(async () => {
                try {
                    const res = await fetch('../api.php?action=search_username', {
                        method: 'POST', 
                        body: JSON.stringify({ query: val })
                    });
                    const json = await res.json();

                    if (json.status === 'success' && json.data.length > 0) {
                        suggestionsBox.innerHTML = json.data.map(u => `
                            <div class="suggestion-item" onclick="selectSuggestion('${u.username}')">
                                <div class="suggestion-name">${u.fullname}</div>
                                <div class="suggestion-username">${u.username}</div>
                            </div>
                        `).join('');
                        suggestionsBox.classList.add('show');
                    } else {
                        suggestionsBox.innerHTML = '<div class="suggestion-item" style="color:var(--text-gray);cursor:default;">User tidak ditemukan</div>';
                        suggestionsBox.classList.add('show');
                    }
                } catch (e) {
                    console.error(e);
                }
            }, 400);
        }

        function selectSuggestion(username) {
            document.getElementById('usernameInput').value = username;
            document.getElementById('usernameSuggestions').classList.remove('show');
            document.getElementById('btnCheck').click();
        }

        document.addEventListener('click', function(e) {
            const input = document.getElementById('usernameInput');
            const box = document.getElementById('usernameSuggestions');
            if (e.target !== input && e.target !== box && !box.contains(e.target)) {
                box.classList.remove('show');
            }
        });

        // Auth
        async function checkUser(e) {
            e.preventDefault();
            const btn = document.getElementById('btnCheck');
            const userIn = document.getElementById('usernameInput').value.trim();
            const msg = document.getElementById('authMsg');
            
            if(!userIn) return;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner loading"></i> Cek...';
            msg.classList.add('hidden');
            document.getElementById('usernameSuggestions').classList.remove('show');

            try {
                const res = await fetch('../api.php?action=check_username', {
                    method: 'POST', 
                    body: JSON.stringify({ username: userIn })
                });
                const json = await res.json();
                
                if(json.status === 'success') {
                    currentUser = { username: userIn, fullname: json.user.fullname };
                    document.getElementById('displayName').innerText = json.user.fullname;
                    document.getElementById('auth-screen').classList.add('hidden');
                    document.getElementById('main-app').classList.remove('hidden');
                    document.getElementById('reqDate').valueAsDate = new Date();
                    loadCatalog();
                } else {
                    msg.innerText = "Username tidak terdaftar di sistem!";
                    msg.classList.remove('hidden');
                }
            } catch(err) {
                msg.innerText = "Gagal menghubungi server.";
                msg.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.innerHTML = 'Lanjutkan <i class="fa-solid fa-arrow-right"></i>';
            }
        }

        function logoutPublic() {
            currentUser = null;
            cart = [];
            document.getElementById('usernameInput').value = '';
            document.getElementById('main-app').classList.add('hidden');
            document.getElementById('auth-screen').classList.remove('hidden');
        }

        // Catalog
        async function loadCatalog() {
            try {
                const res = await fetch('../api.php?action=get_public_data');
                const data = await res.json();
                const transactions = data.transactions || [];
                
                inventory = (data.procurements || []).map(p => {
                    const out = transactions.filter(t => t.procurement_id == p.id).reduce((a,b)=>a+parseFloat(b.qty), 0);
                    return { ...p, remain: parseFloat(p.qty) - out };
                }).filter(p => p.remain > 0);

                renderGrid(inventory);
            } catch(e) { 
                showToast('Gagal memuat katalog', 'error'); 
            }
        }

        function renderGrid(items) {
            const grid = document.getElementById('itemGrid');
            if(items.length === 0) {
                grid.innerHTML = '<div class="empty-state" style="grid-column:1/-1;">Tidak ada barang tersedia.</div>';
                return;
            }
            grid.innerHTML = items.map((item, i) => `
                <div class="product-card-mobile ${colors[i % colors.length]}">
                    <div class="product-top">
                        <div class="product-icon-box">
                            <i class="fa-solid fa-box"></i>
                        </div>
                        <span class="stock-badge">${item.remain} ${item.unit}</span>
                    </div>
                    <div class="product-info">
                        <div class="product-name">${item.item_name}</div>
                        <div class="product-unit">${item.unit}</div>
                    </div>
                    <div class="product-action">
                        <button class="add-cart-btn" onclick="addToCart(${item.id})">
                            <i class="fa-solid fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            `).join('');
        }

        function filterItems() {
            const term = document.getElementById('searchBar').value.toLowerCase();
            renderGrid(inventory.filter(i => i.item_name.toLowerCase().includes(term)));
        }

        // Compact Search Sync & Animation
        function syncSearch(value, targetId) {
            const target = document.getElementById(targetId);
            if (target) target.value = value;
            filterItems();
        }

        function expandCompactSearch() {
            document.getElementById('compactSearchInner').classList.add('expanded');
            document.getElementById('headerSearchCompact').classList.add('expanded-container');
        }

        function collapseCompactSearch() {
            setTimeout(() => {
                document.getElementById('compactSearchInner').classList.remove('expanded');
                document.getElementById('headerSearchCompact').classList.remove('expanded-container');
            }, 150);
        }

        // IntersectionObserver: show compact search when original scrolls out
        const searchObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                const compact = document.getElementById('headerSearchCompact');
                if (!entry.isIntersecting) {
                    compact.classList.add('visible');
                } else {
                    compact.classList.remove('visible');
                }
            });
        }, { threshold: 0, rootMargin: '-56px 0px 0px 0px' });

        // Start observing when main app is shown
        const origObserveSearch = loadCatalog;
        loadCatalog = async function() {
            await origObserveSearch();
            const el = document.getElementById('searchBarOriginal');
            if (el) searchObserver.observe(el);
        };

        // Cart
        function addToCart(id) {
            const item = inventory.find(i => i.id == id);
            const exist = cart.find(c => c.id == id);
            
            if(exist) {
                if(exist.qty < item.remain) { 
                    exist.qty++; 
                    showToast('Ditambahkan (+1)'); 
                } else {
                    showToast('Stok maksimal!', 'error');
                }
            } else {
                cart.push({ ...item, qty: 1, note: '' });
                showToast('Masuk keranjang');
            }
            updateCartUI();
        }

        function updateCartUI() {
            const container = document.getElementById('cartItems');
            const badge = document.getElementById('cartBadge');
            
            badge.textContent = cart.length;
            if(cart.length > 0) {
                badge.classList.add('show');
            } else {
                badge.classList.remove('show');
            }
            
            if(cart.length > 0) {
                container.innerHTML = cart.map((c, i) => `
                    <div class="cart-item">
                        <div class="cart-item-top">
                            <div class="cart-item-info">
                                <span class="cart-item-name">${c.item_name}</span>
                                <span class="cart-item-unit">${c.unit}</span>
                            </div>
                            <div class="cart-item-actions">
                                <button class="action-btn note-btn ${c.note ? 'active' : ''}" onclick="toggleNote(${i})">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>
                                <button class="action-btn del-btn" onclick="delItem(${i})">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="cart-item-controls">
                            <button class="qty-btn" onclick="modQty(${i}, -1)">-</button>
                            <input type="number" class="qty-input" value="${c.qty}" min="1" max="${c.remain}" onchange="setQty(${i}, this.value)">
                            <button class="qty-btn" onclick="modQty(${i}, 1)">+</button>
                        </div>

                        <div class="cart-item-note ${c.note ? 'show' : ''}" id="note-box-${i}">
                            <input type="text" class="note-input" id="note-input-${i}" placeholder="Tulis catatan..." value="${c.note || ''}" onchange="setNote(${i}, this.value)">
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state">Keranjang kosong</div>';
            }
        }

        function toggleNote(i) {
            const box = document.getElementById(`note-box-${i}`);
            box.classList.toggle('show');
            if(box.classList.contains('show')) {
                setTimeout(() => {
                    const inp = document.getElementById(`note-input-${i}`);
                    if(inp) inp.focus();
                }, 100);
            }
        }

        function modQty(i, d) {
            const item = cart[i];
            const n = item.qty + d;
            if(n > 0 && n <= item.remain) { 
                item.qty = n; 
                updateCartUI(); 
            }
        }
        
        function setQty(i, val) {
            const item = cart[i];
            let n = parseInt(val) || 1;
            if(n < 1) n = 1;
            if(n > item.remain) n = item.remain;
            item.qty = n;
            updateCartUI();
        }

        function delItem(i) { 
            cart.splice(i, 1); 
            updateCartUI(); 
        }

        function setNote(i, val) {
            cart[i].note = val;
            // update UI to reflect 'active' status on button if needed, but easier to just re-render or let it be.
            // Re-rendering might lose focus if typing, but onchange only fires on blur/enter.
            updateCartUI(); 
        }

        function openCartModal() {
            document.getElementById('cartModal').classList.add('show');
        }
        
        function closeCartModal() {
            document.getElementById('cartModal').classList.remove('show');
        }

        // Submit
        let confirmResolve = null;

        function showConfirm(message, title = 'Konfirmasi') {
            return new Promise((resolve) => {
                confirmResolve = resolve;
                document.getElementById('confirmTitle').innerText = title;
                document.getElementById('confirmMessage').innerText = message;
                document.getElementById('confirmModal').classList.add('show');
            });
        }

        function closeConfirmModal(result) {
            document.getElementById('confirmModal').classList.remove('show');
            if(confirmResolve) confirmResolve(result);
        }

        async function submitRequest() {
            if(!currentUser) return showToast('Sesi habis, silakan login ulang.', 'error');
            const date = document.getElementById('reqDate').value;
            
            if(cart.length === 0) return showToast('Keranjang kosong!', 'error');
            if(!date) return showToast('Pilih tanggal!', 'error');

            const confirmed = await showConfirm(`Kirim permintaan atas nama ${currentUser.fullname}?`, 'Kirim Permintaan');
            if(!confirmed) return;

            try {
                const res = await fetch('../api.php?action=create_public_request', {
                    method: 'POST',
                    body: JSON.stringify({
                        username: currentUser.username,
                        request_date: date,
                        items: cart.map(c => ({ procurement_id: c.id, qty: c.qty, note: c.note || '' }))
                    })
                });
                const json = await res.json();
                
                if(json.status === 'success') {
                    showToast('Permintaan Terkirim!', 'success');
                    cart = [];
                    updateCartUI(); 
                    closeCartModal();
                    loadCatalog();
                } else {
                    showToast('Gagal: ' + json.msg, 'error');
                }
            } catch(e) {
                showToast('Error koneksi server.', 'error');
            }
        }

        // AI Modal
        function openAiModal() {
            document.getElementById('aiUsername').value = document.getElementById('usernameInput').value;
            document.getElementById('aiModal').classList.add('show');
        }

        function closeAiModal() { 
            document.getElementById('aiModal').classList.remove('show'); 
        }

        async function processAiRequest() {
            const inputName = document.getElementById('aiUsername').value.trim();
            const note = document.getElementById('aiNote').value.trim();
            const btn = document.getElementById('btnAiProcess');

            if(!inputName || !note) return showToast('Nama dan Catatan wajib diisi!', 'error');

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner loading"></i> Memproses...';

            try {
                const resAi = await fetch('../api.php?action=ai_process_note', {
                    method: 'POST', 
                    body: JSON.stringify({ username: inputName, note: note })
                });
                const jsonAi = await resAi.json();

                if(jsonAi.status === 'success') {
                    if (!jsonAi.identified_username) {
                        throw new Error('AI tidak bisa mengenali nama peminta dalam sistem.');
                    }

                    const resUser = await fetch('../api.php?action=check_username', {
                        method: 'POST', 
                        body: JSON.stringify({ username: jsonAi.identified_username })
                    });
                    const jsonUser = await resUser.json();
                    
                    if(jsonUser.status !== 'success') throw new Error('User teridentifikasi tidak ditemukan di database.');

                    currentUser = { username: jsonAi.identified_username, fullname: jsonUser.user.fullname };
                    document.getElementById('displayName').innerText = jsonUser.user.fullname;

                    if(inventory.length === 0) await loadCatalog();

                    if(jsonAi.items && jsonAi.items.length > 0) {
                        cart = []; 
                        let matchedCount = 0;
                        
                        jsonAi.items.forEach(aiItem => {
                            const invItem = inventory.find(i => i.id == aiItem.procurement_id);
                            if(invItem) {
                                const qty = Math.min(aiItem.qty, invItem.remain);
                                if(qty > 0) {
                                    cart.push({ ...invItem, qty: qty, note: '' });
                                    matchedCount++;
                                }
                            }
                        });

                        if(matchedCount > 0) {
                            showToast(`Berhasil menemukan ${matchedCount} barang!`, 'success');
                            closeAiModal();
                            document.getElementById('auth-screen').classList.add('hidden');
                            document.getElementById('main-app').classList.remove('hidden');
                            document.getElementById('reqDate').valueAsDate = new Date();
                            updateCartUI();
                            openCartModal();
                        } else {
                            showToast(`Tidak ada barang yang cocok di stok.`, 'warning');
                        }
                    } else {
                        showToast(`Sistem tidak mengenali barang dalam catatan.`, 'warning');
                    }
                } else {
                    showToast('Gagal memproses catatan.', 'error');
                }
            } catch(e) {
                showToast(e.message || 'Gagal memproses', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-magic"></i> Proses';
            }
        }

        // Toast
        function showToast(msg, type='success') {
            const c = document.getElementById('toast-container');
            const el = document.createElement('div');
            el.className = `toast ${type}`;
            const icon = type === 'error' ? 'fa-circle-xmark' : (type === 'warning' ? 'fa-triangle-exclamation' : 'fa-circle-check');
            el.innerHTML = `<i class="fa-solid ${icon}"></i><span>${msg}</span>`;
            c.appendChild(el);
            setTimeout(() => { el.remove(); }, 4000);
        }
    </script>
</body>
</html>
