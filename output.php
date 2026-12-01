<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Pengeluaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        .select2-container .select2-selection--single { height: 38px; border: 1px solid #d1d5db; border-radius: 0.5rem; display: flex; align-items: center; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { top: 6px; }
        .select2-container { width: 100% !important; }
        .fade-in { animation: fadeIn 0.3s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="flex bg-gray-50 font-sans text-gray-800 h-screen overflow-hidden">

    <?php include 'sidebar.php'; ?>

    <main class="flex-1 h-full overflow-y-auto">
        <header class="bg-white shadow-sm p-4 sticky top-0 z-20 border-b">
            <div class="flex justify-between items-center gap-4 max-w-6xl mx-auto mb-4 md:mb-0">
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()" class="md:hidden text-gray-600"><i class="fa-solid fa-bars text-xl"></i></button>
                    <div><h1 class="text-xl font-bold text-gray-800">Input Pengeluaran</h1><p class="text-xs text-gray-500">Multi-item output (Admin Mode).</p></div>
                </div>
                <div class="relative w-full max-w-md group hidden md:block">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none"><i class="fa-solid fa-search text-gray-400"></i></div>
                    <input type="text" id="cat-search-desktop" class="block w-full p-2.5 pl-10 text-sm border-gray-300 rounded-lg bg-gray-50 focus:ring-orange-500 focus:border-orange-500 outline-none transition" placeholder="Cari Kategori Stok..." autocomplete="off">
                </div>
            </div>
            <div class="relative w-full max-w-6xl mx-auto md:hidden">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none"><i class="fa-solid fa-search text-gray-400"></i></div>
                <input type="text" id="cat-search-mobile" class="block w-full p-2.5 pl-10 text-sm border-gray-300 rounded-lg bg-gray-50 focus:ring-orange-500 focus:border-orange-500 outline-none transition" placeholder="Cari Kategori Stok..." autocomplete="off">
            </div>
        </header>

        <div class="p-6 md:p-8 max-w-6xl mx-auto">
            <!-- 1. PILIH KATEGORI -->
            <div id="category-selection" class="fade-in">
                <div class="mb-4"><h2 class="text-lg font-semibold text-gray-700">Pilih Kategori (Stok Tersedia)</h2></div>
                <div id="category-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="col-span-full text-center py-10"><i class="fa-solid fa-circle-notch fa-spin text-orange-500 text-2xl"></i></div>
                </div>
                <div id="no-results" class="hidden text-center py-12"><p class="text-gray-500">Tidak ada kategori dengan stok tersedia.</p></div>
            </div>

            <!-- 2. FORM MULTI ITEM -->
            <div id="input-form-container" class="hidden fade-in">
                <div class="bg-white rounded-xl shadow-lg border-t-4 border-orange-500 overflow-hidden relative">
                    <button onclick="resetSelection()" class="absolute top-6 right-6 text-gray-400 hover:text-red-600 flex items-center gap-2 text-sm transition font-medium group"><span class="group-hover:underline">Ganti Kategori</span> <i class="fa-solid fa-times-circle text-lg"></i></button>
                    <div class="p-6 md:p-8">
                        <div class="mb-6 border-b pb-4"><span class="text-xs font-bold text-orange-600 uppercase tracking-wider bg-orange-50 px-2 py-1 rounded">Input Multi Pengeluaran</span><h2 class="text-2xl font-bold text-gray-900 mt-2" id="selected-cat-name-display">-</h2></div>
                        <form onsubmit="submitForm(event)">
                            <input type="hidden" id="selected-cat-id">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div><label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Keluar</label><div class="flex gap-2"><input type="date" name="date" id="date_input" required class="flex-1 border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 p-2.5 border"><button type="button" onclick="setToday()" class="bg-orange-100 text-orange-600 px-3 py-2 rounded-lg hover:bg-orange-200 font-bold text-xs uppercase">Now</button></div></div>
                                <div><label class="block text-sm font-medium text-gray-700 mb-2">Bidang / Keterangan</label><textarea name="note" id="note" rows="1" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 p-2.5 border" required placeholder="Bidang/Yang meminta..."></textarea></div>
                            </div>
                            <div class="mb-4"><label class="block text-sm font-bold text-gray-700 mb-3">Daftar Barang Keluar</label><div id="items-container" class="space-y-4"></div></div>
                            <button type="button" onclick="addItemRow()" class="w-full py-2 border-2 border-dashed border-orange-300 text-orange-600 font-bold rounded-lg hover:bg-orange-50 transition mb-6 flex justify-center items-center gap-2"><i class="fa-solid fa-plus-circle"></i> Tambah Barang Lain</button>
                            <div class="flex gap-4 border-t pt-6"><button type="button" onclick="resetFormOnly()" class="px-6 py-3 bg-white border border-gray-300 text-gray-700 font-bold rounded-lg hover:bg-gray-50">Reset</button><button type="submit" id="btn-save" class="flex-1 px-6 py-3 bg-amber-200 text-black border-2 border-black shadow-[5px_5px_0_#111] hover:shadow-[2px_2px_0_#111] font-black rounded-lg transition flex justify-center items-center gap-2"><i class="fa-solid fa-save"></i> SIMPAN PENGELUARAN</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        let db = { categories: [], procurements: [], transactions: [] };
        let activeItems = [];

        $(document).ready(function() {
            loadData();
            // Handle both desktop and mobile search inputs
            ['cat-search-desktop', 'cat-search-mobile'].forEach(id => {
                $('#' + id).on('input', function() {
                    const term = $(this).val().toLowerCase();
                    // Sync both inputs
                    $('#cat-search-desktop').val($(this).val());
                    $('#cat-search-mobile').val($(this).val());
                    
                    if(!$('#input-form-container').hasClass('hidden') && term.length > 0) resetSelection();
                    renderCategories(term);
                });
            });
        });

        async function loadData() {
            try {
                const res = await fetch('api.php?action=get_all');
                const data = await res.json();
                db.categories = data.categories || [];
                db.procurements = (data.procurements || []).map(p => ({...p, qty: parseFloat(p.qty)}));
                db.transactions = (data.transactions || []).map(t => ({...t, qty: parseFloat(t.qty)}));
                processStockData();
            } catch(e) { showToast("Gagal memuat data stok.", "error"); }
        }

        function processStockData() {
            db.procurements.forEach(p => {
                const out = db.transactions.filter(t => t.procurement_id == p.id).reduce((a,b) => a + b.qty, 0);
                p.currentStock = parseFloat((p.qty - out).toFixed(3));
            });
            renderCategories();
        }

        function renderCategories(filterText = '') {
            const container = document.getElementById('category-list');
            const noRes = document.getElementById('no-results');
            container.innerHTML = '';
            const activeCats = db.categories.filter(c => {
                if (filterText && !c.name.toLowerCase().includes(filterText) && (!c.code || !c.code.toLowerCase().includes(filterText))) return false;
                return db.procurements.some(p => p.category_id == c.id && p.currentStock > 0);
            });

            if(activeCats.length === 0) noRes.classList.remove('hidden');
            else {
                noRes.classList.add('hidden');
                activeCats.forEach(c => {
                    const itemCount = db.procurements.filter(p => p.category_id == c.id && p.currentStock > 0).length;
                    const div = document.createElement('div');
                    div.className = 'bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:border-orange-500 hover:shadow-md cursor-pointer transition group relative overflow-hidden';
                    div.onclick = () => selectCategory(c.id, c.name);
                    div.innerHTML = `<div class="absolute top-0 right-0 p-3 opacity-5 group-hover:opacity-10 transition transform group-hover:scale-110"><i class="fa-solid fa-dolly text-5xl text-orange-600"></i></div><div class="relative z-10"><span class="text-xs font-mono text-gray-400 block mb-1">${c.code || '-'}</span><h3 class="font-bold text-gray-800 text-lg group-hover:text-orange-600 leading-tight">${c.name}</h3><span class="inline-block mt-2 px-2 py-1 bg-orange-100 text-orange-700 text-xs rounded-md font-bold">${itemCount} Batch Tersedia</span></div>`;
                    container.appendChild(div);
                });
            }
        }

        function selectCategory(id, name) {
            document.getElementById('selected-cat-id').value = id;
            document.getElementById('selected-cat-name-display').innerText = name;
            activeItems = db.procurements.filter(p => p.category_id == id && p.currentStock > 0);
            document.getElementById('category-selection').classList.add('hidden');
            document.getElementById('input-form-container').classList.remove('hidden');
            if(!document.getElementById('date_input').value) setToday();
            document.getElementById('items-container').innerHTML = ''; addItemRow(); window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        function resetSelection() { document.getElementById('input-form-container').classList.add('hidden'); document.getElementById('category-selection').classList.remove('hidden'); const isMobile = window.innerWidth < 768; document.getElementById(isMobile ? 'cat-search-mobile' : 'cat-search-desktop').focus(); }

        function addItemRow() {
            const container = document.getElementById('items-container');
            const rowId = 'row-' + Date.now();
            let options = '<option value="">-- Pilih Barang --</option>';
            activeItems.forEach(p => { options += `<option value="${p.id}" data-stock="${p.currentStock}" data-unit="${p.unit}">${p.item_name} (Sisa: ${p.currentStock} ${p.unit})</option>`; });
            const div = document.createElement('div');
            div.className = "item-row bg-gray-50 p-4 rounded-lg border border-gray-200 relative animate-pulse-once";
            div.id = rowId;
            div.innerHTML = `<div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start"><div class="md:col-span-6"><label class="block text-xs font-bold text-gray-500 mb-1">Barang</label><select class="select-item w-full" style="width:100%">${options}</select><div class="text-[10px] text-orange-600 font-bold mt-1 text-right stock-hint"></div></div><div class="md:col-span-3"><label class="block text-xs font-bold text-gray-500 mb-1">Jumlah Keluar</label><input type="text" inputmode="decimal" class="inp-qty w-full border border-gray-300 rounded p-2 text-sm focus:ring-2 ring-orange-200 outline-none" required placeholder="0"></div><div class="md:col-span-2 pt-6"><button type="button" onclick="toggleItemNote('${rowId}')" class="bg-sky-200 text-black border-2 border-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] p-2 rounded-lg transition" title="Catatan Item"><i class="fa-solid fa-message"></i></button></div><div class="md:col-span-1 text-right pt-6"><button type="button" onclick="removeRow('${rowId}')" class="bg-rose-200 text-black border-2 border-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] p-2 rounded-lg transition"><i class="fa-solid fa-trash"></i></button></div></div><div class="item-note-row hidden mt-2"><label class="block text-xs font-bold text-blue-500 mb-1"><i class="fa-solid fa-message mr-1"></i>Catatan Item</label><input type="text" class="inp-note w-full border border-blue-200 rounded p-2 text-sm focus:ring-2 ring-blue-200 outline-none bg-blue-50/50" placeholder="Catatan khusus untuk item ini..."></div>`;
            container.appendChild(div);
            $(div).find('.select-item').select2({ placeholder: "-- Cari Barang --", width: '100%' }).on('select2:select', function(e) {
                const opt = $(this).find(':selected');
                $(div).find('.stock-hint').text(`Maksimal: ${opt.data('stock')} ${opt.data('unit')}`);
                $(div).find('.inp-qty').attr('placeholder', `Maks ${opt.data('stock')}`);
            });
            setTimeout(() => div.classList.remove('animate-pulse-once'), 500);
        }

        function toggleItemNote(rowId) {
            const row = document.getElementById(rowId);
            const noteRow = row.querySelector('.item-note-row');
            noteRow.classList.toggle('hidden');
            if (!noteRow.classList.contains('hidden')) noteRow.querySelector('.inp-note').focus();
        }

        function removeRow(id) { if(document.querySelectorAll('.item-row').length > 1) document.getElementById(id).remove(); else showToast("Minimal satu barang!", "error"); }
        function resetFormOnly() { document.getElementById('items-container').innerHTML = ''; addItemRow(); document.getElementById('note').value = ''; }
        function setToday() { const today = new Date(); document.getElementById('date_input').value = today.toISOString().split('T')[0]; }

        async function submitForm(e) {
            e.preventDefault();
            const btn = document.getElementById('btn-save');
            const originalText = btn.innerHTML;
            btn.disabled = true;

            const date = document.getElementById('date_input').value;
            const globalNote = document.getElementById('note').value;
            const rows = document.querySelectorAll('.item-row');
            
            let successCount = 0; let failCount = 0;

            for(let i=0; i<rows.length; i++) {
                const row = rows[i];
                const procId = $(row).find('.select-item').val();
                const qtyVal = parseFloat(row.querySelector('.inp-qty').value.replace(',', '.')) || 0;
                const stock = parseFloat($(row).find('.select-item').find(':selected').data('stock') || 0);
                const itemNote = (row.querySelector('.inp-note') ? row.querySelector('.inp-note').value : '').trim();
                
                if(!procId) continue;
                if(qtyVal > stock) { failCount++; showToast(`Baris ${i+1}: Jumlah melebihi stok!`, "error"); continue; }

                // Format note: BIDANG (catatan) atau BIDANG saja
                const note = itemNote ? globalNote + ' (' + itemNote + ')' : globalNote;

                btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan item ${i+1}...`;
                try {
                    const res = await fetch('api.php?action=add_transaction', { method: 'POST', body: JSON.stringify({ procurement_id: procId, date, qty: qtyVal, note }) });
                    const json = await res.json();
                    if(json.status === 'success') successCount++; else failCount++;
                } catch(err) { failCount++; }
            }

            btn.innerHTML = originalText; btn.disabled = false;
            if(failCount === 0) { showToast(`✅ Sukses! ${successCount} barang dikeluarkan.`, 'success'); await loadData(); resetFormOnly(); }
            else { showToast(`⚠️ Selesai. Sukses: ${successCount}, Gagal: ${failCount}`, 'error'); await loadData(); }
        }
    </script>
</body>
</html>
