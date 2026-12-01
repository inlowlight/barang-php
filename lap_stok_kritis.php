<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Kritis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Eksport Excel/PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>
</head>
<body class="flex bg-gray-50 font-sans text-gray-800 h-screen overflow-hidden">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 flex flex-col h-full overflow-hidden relative">
        <!-- Header -->
        <header class="bg-white shadow-sm p-4 z-20 border-b flex flex-col md:flex-row justify-between items-center sticky top-0 gap-4">
             <div class="flex items-center gap-3 w-full md:w-auto">
                <button onclick="toggleSidebar()" class="md:hidden text-gray-600"><i class="fa-solid fa-bars text-xl"></i></button>
                <div>
                    <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <span class="bg-red-100 text-red-600 p-2 rounded-lg"><i class="fa-solid fa-triangle-exclamation"></i></span>
                        Monitoring Stok
                    </h1>
                    <p class="text-xs text-gray-500">Cek barang habis atau menipis.</p>
                </div>
            </div>
            
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <!-- Filter Mode -->
                <div class="flex bg-gray-100 p-1 rounded-lg border">
                    <button onclick="setMode('empty')" id="btn-empty" class="px-4 py-2 rounded-md text-sm font-bold transition-all bg-white text-red-600 shadow-sm">
                        <i class="fa-solid fa-ban mr-1"></i> Stok Kosong (0)
                    </button>
                    <button onclick="setMode('low')" id="btn-low" class="px-4 py-2 rounded-md text-sm font-bold transition-all text-gray-500 hover:bg-gray-200">
                        <i class="fa-solid fa-arrow-trend-down mr-1"></i> Stok Menipis
                    </button>
                </div>

                <!-- Input Threshold (Hanya muncul saat mode Low) -->
                <div id="threshold-container" class="hidden flex items-center bg-white border border-gray-300 rounded-lg px-2 py-1 shadow-sm">
                    <span class="text-xs text-gray-500 mr-2 font-bold">Batas < :</span>
                    <input type="number" id="threshold" value="5" min="1" max="100" class="w-12 text-sm font-bold text-center outline-none border-b border-gray-200 focus:border-blue-500" onchange="renderTable()">
                </div>

                <!-- Search -->
                <div class="flex items-center bg-white border border-gray-300 rounded-lg px-3 py-1 shadow-sm flex-1 md:flex-none">
                    <i class="fa-solid fa-search text-gray-400 mr-2"></i>
                    <input type="text" id="searchInput" onkeyup="renderTable()" placeholder="Cari barang..." class="text-sm outline-none py-1 bg-transparent w-full md:w-40">
                    <kbd class="hidden md:inline-block ml-2 px-1.5 py-0.5 text-[10px] font-mono bg-gray-100 text-gray-400 border border-gray-200 rounded">/</kbd>
                </div>

                <button onclick="exportData()" class="bg-blue-600 text-white px-3 py-2 rounded shadow hover:bg-blue-700 flex items-center gap-2 text-sm font-bold transition">
                    <i class="fa-solid fa-file-export"></i> Export
                </button>
                <button onclick="loadAiMatches()" id="btn-ai-match" class="bg-lime-200 text-black border-2 border-black shadow-[4px_4px_0_#111] px-3 py-2 rounded-lg flex items-center gap-2 text-sm font-black transition">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> AI Match
                </button>
            </div>
        </header>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto p-4 md:p-6">
            <section id="ai-panel" class="hidden mb-6 bg-white rounded-xl shadow-lg border-2 border-black overflow-hidden">
                <div class="bg-lime-200 border-b-2 border-black p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-black text-black flex items-center gap-2"><i class="fa-solid fa-wand-magic-sparkles"></i> Rekomendasi AI Stok Pengganti</h2>
                        <p class="text-xs font-bold text-neutral-700" id="ai-config-label">Mencocokkan stok kosong/kritis dengan batch lain bernama sama.</p>
                    </div>
                    <button onclick="document.getElementById('ai-panel').classList.add('hidden')" class="bg-white border-2 border-black shadow-[3px_3px_0_#111] px-3 py-2 rounded-lg font-black"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="p-4 grid grid-cols-1 xl:grid-cols-2 gap-4">
                    <div>
                        <h3 class="font-black text-sm uppercase tracking-wider mb-3">Ada Padanan Stok</h3>
                        <div id="ai-match-list" class="space-y-3"></div>
                    </div>
                    <div>
                        <h3 class="font-black text-sm uppercase tracking-wider mb-3">Belum Ada Padanan</h3>
                        <div id="ai-unmatched-list" class="space-y-3"></div>
                    </div>
                </div>
            </section>

            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden min-h-[500px]">
                <div class="overflow-x-auto">
                    <table id="reportTable" class="w-full text-sm text-left border-collapse">
                        <thead class="bg-gray-800 text-white uppercase text-xs tracking-wider">
                            <tr>
                                <th class="p-3 w-12 text-center">No</th>
                                <th class="p-3">Nama Barang</th>
                                <th class="p-3 text-center w-24">Satuan</th>
                                <th class="p-3 text-center w-32">Total Stok</th>
                                <th class="p-3 text-center w-32">Status</th>
                            </tr>
                        </thead>
                        <tbody id="table-body" class="divide-y divide-gray-100">
                            <tr><td colspan="5" class="p-8 text-center text-gray-400">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
        let db = { categories: [], procurements: [], transactions: [] };
        let currentMode = 'empty'; // 'empty' or 'low'

        document.addEventListener('DOMContentLoaded', loadData);

        async function loadData() {
            try {
                const res = await fetch('api.php?action=get_all');
                const data = await res.json();
                db.categories = data.categories || [];
                db.procurements = data.procurements || [];
                db.transactions = data.transactions || [];
                renderTable();
            } catch(e) { console.error(e); }
        }

        function setMode(mode) {
            currentMode = mode;
            // Update UI Buttons
            document.getElementById('btn-empty').className = mode === 'empty' ? "px-4 py-2 rounded-md text-sm font-bold transition-all bg-white text-red-600 shadow-sm" : "px-4 py-2 rounded-md text-sm font-bold transition-all text-gray-500 hover:bg-gray-200";
            document.getElementById('btn-low').className = mode === 'low' ? "px-4 py-2 rounded-md text-sm font-bold transition-all bg-white text-orange-600 shadow-sm" : "px-4 py-2 rounded-md text-sm font-bold transition-all text-gray-500 hover:bg-gray-200";
            
            // Toggle Threshold Input
            const thContainer = document.getElementById('threshold-container');
            if(mode === 'low') thContainer.classList.remove('hidden');
            else thContainer.classList.add('hidden');

            renderTable();
        }

        function renderTable() {
            const tbody = document.getElementById('table-body');
            tbody.innerHTML = '';
            
            const limit = parseInt(document.getElementById('threshold').value) || 5;
            let grandTotalItems = 0;
            let html = '';

            // 1. Group Categories
            db.categories.forEach(cat => {
                // Filter items in this category
                const catProcs = db.procurements.filter(p => p.category_id == cat.id);
                if(catProcs.length === 0) return;

                // 2. Aggregate Items by Name (Case Insensitive)
                const aggregatedItems = {};

                catProcs.forEach(proc => {
                    const cleanName = proc.item_name.trim().toLowerCase(); // Normalize name
                    
                    // Ambil semua transaksi untuk batch ini
                    const procTrans = db.transactions.filter(t => t.procurement_id == proc.id);

                    // Skip jika SEMUA transaksi adalah "langsung pakai" / "import auto"
                    // (barang yg langsung keluar, bukan stok kritis sebenarnya)
                    if (procTrans.length > 0 && procTrans.every(t => {
                        const note = (t.note || '').toLowerCase();
                        return note.includes('import auto') || note.includes('langsung pakai');
                    })) return;

                    // Hitung sisa stok untuk batch ini
                    const out = procTrans.reduce((sum, t) => sum + parseFloat(t.qty), 0);
                    const remain = parseFloat(proc.qty) - out;

                    if (!aggregatedItems[cleanName]) {
                        aggregatedItems[cleanName] = {
                            displayName: proc.item_name, // Pakai nama asli pertama yg ketemu
                            unit: proc.unit,
                            totalStock: 0
                        };
                    }
                    aggregatedItems[cleanName].totalStock += remain;
                });

                // 3. Filter Items based on Mode
                const filteredItems = Object.values(aggregatedItems).filter(item => {
                    if (currentMode === 'empty' && item.totalStock > 0) return false;
                    if (currentMode === 'low' && (item.totalStock <= 0 || item.totalStock >= limit)) return false;
                    return true;
                });

                // Apply search
                const searchQuery = (document.getElementById('searchInput').value || '').toLowerCase();
                const searchedItems = searchQuery ? filteredItems.filter(item => item.displayName.toLowerCase().includes(searchQuery)) : filteredItems;

                // 4. Render Row Group
                if (searchedItems.length > 0) {
                    grandTotalItems += searchedItems.length;
                    
                    // Header Kategori
                    html += `<tr class="bg-gray-100 border-b border-gray-200"><td colspan="5" class="p-3 font-bold text-gray-800 uppercase tracking-wide"><i class="fa-solid fa-folder text-blue-500 mr-2"></i> ${cat.name}</td></tr>`;

                    searchedItems.forEach((item, index) => {
                        let statusBadge = '';
                        if (item.totalStock <= 0) statusBadge = '<span class="bg-red-100 text-red-600 px-2 py-1 rounded text-xs font-bold uppercase">Kosong</span>';
                        else statusBadge = '<span class="bg-orange-100 text-orange-600 px-2 py-1 rounded text-xs font-bold uppercase">Menipis</span>';

                        html += `
                            <tr class="hover:bg-red-50/30 border-b last:border-0 transition">
                                <td class="p-3 text-center text-gray-500">${index + 1}</td>
                                <td class="p-3 font-bold text-gray-700">${item.displayName}</td>
                                <td class="p-3 text-center text-gray-500 text-xs">${item.unit}</td>
                                <td class="p-3 text-center font-bold text-xl ${item.totalStock <= 0 ? 'text-red-600' : 'text-orange-500'}">${item.totalStock}</td>
                                <td class="p-3 text-center">${statusBadge}</td>
                            </tr>
                        `;
                    });
                }
            });

            if (grandTotalItems === 0) {
                html = `<tr><td colspan="5" class="p-10 text-center text-gray-400 flex flex-col items-center gap-2"><i class="fa-solid fa-check-circle text-4xl text-green-200"></i><span>Aman! Tidak ada barang ${currentMode === 'empty' ? 'kosong' : 'kritis'}.</span></td></tr>`;
            }

            tbody.innerHTML = html;
        }

        function exportData() {
            const table = document.getElementById("reportTable");
            const wb = XLSX.utils.table_to_book(table, {sheet: "Stok Kritis"});
            const fileName = currentMode === 'empty' ? 'Laporan_Stok_Kosong.xlsx' : 'Laporan_Stok_Menipis.xlsx';
            XLSX.writeFile(wb, fileName);
        }

        async function loadAiMatches() {
            const panel = document.getElementById('ai-panel');
            const btn = document.getElementById('btn-ai-match');
            const matchList = document.getElementById('ai-match-list');
            const unmatchedList = document.getElementById('ai-unmatched-list');
            const limit = parseInt(document.getElementById('threshold').value) || 5;

            panel.classList.remove('hidden');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Analisis...';
            matchList.innerHTML = '<div class="p-4 border-2 border-black rounded-xl bg-white font-bold">Mencari padanan stok...</div>';
            unmatchedList.innerHTML = '<div class="p-4 border-2 border-black rounded-xl bg-white font-bold">Menganalisis...</div>';

            try {
                const res = await fetch(`api.php?action=get_stock_ai_matches&threshold=${limit}`);
                const data = await res.json();
                if (data.status !== 'success') throw new Error(data.msg || 'Gagal memuat AI Match');

                document.getElementById('ai-config-label').innerText = `Model: ${data.ai_config.model} | API: ${data.ai_config.configured ? 'aktif' : 'belum diisi'} | Batas kritis: < ${data.threshold}`;
                matchList.innerHTML = renderAiMatches(data.matches, true);
                unmatchedList.innerHTML = renderAiMatches(data.unmatched, false);
            } catch (error) {
                matchList.innerHTML = `<div class="p-4 border-2 border-black rounded-xl bg-rose-100 font-black">Gagal: ${error.message}</div>`;
                unmatchedList.innerHTML = '';
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-wand-magic-sparkles"></i> AI Match';
            }
        }

        function renderAiMatches(rows, hasAlternative) {
            if (!rows || rows.length === 0) {
                return `<div class="p-4 border-2 border-black rounded-xl bg-white font-bold">${hasAlternative ? 'Tidak ada padanan stok yang ditemukan.' : 'Semua item kritis punya padanan atau tidak ada data.'}</div>`;
            }

            return rows.slice(0, 12).map(row => {
                const critical = row.critical_batches.map(batch => `
                    <span class="inline-block bg-rose-100 border-2 border-black rounded-lg px-2 py-1 text-xs font-black mr-1 mb-1">${batch.category}: ${batch.remain} ${batch.unit}</span>
                `).join('');

                const alternatives = hasAlternative ? row.alternatives.map(batch => `
                    <div class="mt-2 rounded-xl border-2 border-black bg-lime-100 p-3">
                        <p class="font-black">${batch.item_name}</p>
                        <p class="text-xs font-bold text-neutral-700">${batch.category} | Sisa ${batch.remain} ${batch.unit} | Tgl ${batch.date}</p>
                    </div>
                `).join('') : '<div class="mt-2 rounded-xl border-2 border-black bg-amber-100 p-3 text-sm font-black">Tidak ada batch bernama sama yang masih tersedia.</div>';

                return `
                    <article class="rounded-2xl border-2 border-black bg-white p-4 shadow-[4px_4px_0_#111]">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h4 class="font-black text-black">${row.item_name}</h4>
                                <p class="text-xs font-bold text-neutral-600">Total gabungan: ${row.total_stock} ${row.unit || ''}</p>
                            </div>
                            <span class="${hasAlternative ? 'bg-lime-200' : 'bg-amber-200'} border-2 border-black rounded-lg px-2 py-1 text-xs font-black">${hasAlternative ? 'MATCH' : 'NO MATCH'}</span>
                        </div>
                        <div class="mt-3">${critical}</div>
                        ${alternatives}
                    </article>
                `;
            }).join('');
        }

        // Keyboard shortcut: "/" to focus search
        document.addEventListener('keydown', function(e) {
            if (e.key === '/' && !['INPUT','TEXTAREA','SELECT'].includes(document.activeElement.tagName)) {
                e.preventDefault();
                document.getElementById('searchInput').focus();
            }
        });
    </script>
</body>
</html>
