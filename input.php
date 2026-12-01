<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Pengadaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
                     <h1 class="text-xl font-bold text-gray-800">Input Pengadaan</h1>
                </div>
                
                <div class="relative w-full max-w-md group hidden md:block">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none"><i class="fa-solid fa-search text-gray-400"></i></div>
                    <input type="text" id="cat-search-desktop" class="block w-full p-2.5 pl-10 text-sm border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Cari Kategori..." autocomplete="off">
                </div>
            </div>
            <div class="relative w-full max-w-6xl mx-auto md:hidden">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none"><i class="fa-solid fa-search text-gray-400"></i></div>
                <input type="text" id="cat-search-mobile" class="block w-full p-2.5 pl-10 text-sm border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Cari Kategori..." autocomplete="off">
            </div>
        </header>

        <div class="p-6 md:p-8 max-w-6xl mx-auto">
            <!-- 1. PILIH KATEGORI -->
            <div id="category-selection" class="fade-in">
                <div class="mb-6"><h2 class="text-lg font-semibold text-gray-700">Pilih Kategori</h2></div>
                <div id="category-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="col-span-full text-center py-10"><i class="fa-solid fa-circle-notch fa-spin text-blue-500 text-2xl"></i></div>
                </div>
                <div id="no-results" class="hidden text-center py-12"><p class="text-gray-500">Kategori tidak ditemukan.</p></div>
            </div>

            <!-- 2. FORM INPUT -->
            <div id="input-form-container" class="hidden fade-in">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden relative">
                    <button onclick="resetSelection()" class="absolute top-6 right-6 text-gray-400 hover:text-red-600 flex items-center gap-2 text-sm transition font-medium group"><span class="group-hover:underline">Ganti</span> <i class="fa-solid fa-times-circle text-lg"></i></button>
                    <div class="p-6 md:p-8">
                        <div class="mb-6 border-b pb-4"><span class="text-xs font-bold text-blue-600 uppercase bg-blue-50 px-2 py-1 rounded">Input Multi Barang</span><h2 class="text-2xl font-bold text-gray-900 mt-2" id="selected-cat-name-display">-</h2></div>
                        <form onsubmit="submitForm(event)">
                            <input type="hidden" id="selected-cat-id" name="category_id">
                            <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Penerimaan</label>
                                <div class="flex gap-2 max-w-sm"><input type="date" id="date_input" required class="flex-1 border-gray-300 rounded-lg p-2.5 border"><button type="button" onclick="setToday()" class="bg-blue-100 text-blue-600 px-3 rounded-lg hover:bg-blue-200 font-bold text-xs uppercase">Now</button></div>
                            </div>
                            <div class="mb-4"><label class="block text-sm font-bold text-gray-700 mb-3">Daftar Barang</label><div id="items-container" class="space-y-4"></div></div>
                            <button type="button" onclick="addItemRow()" class="w-full py-2 border-2 border-dashed border-blue-300 text-blue-600 font-bold rounded-lg hover:bg-blue-50 transition mb-6 flex justify-center items-center gap-2"><i class="fa-solid fa-plus-circle"></i> Tambah Barang Lain</button>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 pt-4 border-t">
                                <div><label class="block text-sm font-medium text-gray-700 mb-2">Keterangan / Sumber</label><textarea id="note" rows="3" class="w-full border-gray-300 rounded-lg p-2.5 border"></textarea></div>
                                <div class="bg-blue-50 p-4 rounded-lg flex flex-col justify-center items-end border border-blue-100"><span class="text-sm font-bold text-gray-600 uppercase">Total Estimasi Harga</span><input type="text" id="grand_total_display" readonly class="bg-transparent text-right font-bold text-3xl text-blue-700 outline-none w-full mt-1" value="Rp 0"></div>
                            </div>
                            <div class="mb-6 flex items-start p-4 bg-orange-50 border border-orange-200 rounded-lg"><div class="flex items-center h-5"><input id="auto_out" type="checkbox" class="w-5 h-5 text-orange-600 border-gray-300 rounded focus:ring-orange-500"></div><div class="ml-3 text-sm"><label for="auto_out" class="font-bold text-gray-700 cursor-pointer">Langsung Dikeluarkan?</label><p class="text-gray-500 text-xs">Otomatis catat pengeluaran (Barang Pakai Habis Langsung).</p></div></div>
                            <div class="flex gap-4 border-t pt-6"><button type="button" onclick="resetFormOnly()" class="px-6 py-3 bg-white border border-gray-300 text-gray-700 font-bold rounded-lg hover:bg-gray-50">Reset</button><button type="submit" id="btn-save" class="flex-1 px-6 py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 shadow-lg transition flex justify-center items-center gap-2"><i class="fa-solid fa-save"></i> SIMPAN</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        let categories = [];
        document.addEventListener('DOMContentLoaded', () => {
            loadCategories();
            // Handle both desktop and mobile search inputs
            ['cat-search-desktop', 'cat-search-mobile'].forEach(id => {
                document.getElementById(id).addEventListener('input', (e) => {
                    const term = e.target.value.toLowerCase();
                    // Sync both inputs
                    document.getElementById('cat-search-desktop').value = e.target.value;
                    document.getElementById('cat-search-mobile').value = e.target.value;
                    
                    const formContainer = document.getElementById('input-form-container');
                    if(!formContainer.classList.contains('hidden') && term.length > 0) resetSelection();
                    filterCategories(term);
                });
            });
        });

        async function loadCategories() {
            try {
                const res = await fetch('api.php?action=get_all');
                const data = await res.json();
                if(data.categories) { categories = data.categories; renderCategories(categories); }
            } catch(e) { showToast('Gagal memuat kategori', 'error'); }
        }

        function renderCategories(list) {
            const container = document.getElementById('category-list');
            const noRes = document.getElementById('no-results');
            container.innerHTML = '';
            if(list.length === 0) noRes.classList.remove('hidden');
            else {
                noRes.classList.add('hidden');
                list.forEach(c => {
                    const div = document.createElement('div');
                    div.className = 'bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:border-blue-500 hover:shadow-md cursor-pointer transition group relative overflow-hidden';
                    div.onclick = () => selectCategory(c.id, c.name);
                    div.innerHTML = `<div class="absolute top-0 right-0 p-3 opacity-5 group-hover:opacity-10 transition transform group-hover:scale-110"><i class="fa-solid fa-folder-open text-5xl text-blue-600"></i></div><div class="relative z-10"><span class="text-xs font-mono text-gray-400 block mb-1">${c.code || '-'}</span><h3 class="font-bold text-gray-800 text-lg group-hover:text-blue-600 leading-tight">${c.name}</h3></div>`;
                    container.appendChild(div);
                });
            }
        }

        function filterCategories(term) { renderCategories(categories.filter(c => c.name.toLowerCase().includes(term) || (c.code && c.code.toLowerCase().includes(term)))); }
        function selectCategory(id, name) {
            document.getElementById('selected-cat-id').value = id;
            document.getElementById('selected-cat-name-display').innerText = name;
            document.getElementById('category-selection').classList.add('hidden');
            document.getElementById('input-form-container').classList.remove('hidden');
            if(!document.getElementById('date_input').value) setToday();
            document.getElementById('items-container').innerHTML = ''; addItemRow(); window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        function resetSelection() { document.getElementById('input-form-container').classList.add('hidden'); document.getElementById('category-selection').classList.remove('hidden'); const isMobile = window.innerWidth < 768; document.getElementById(isMobile ? 'cat-search-mobile' : 'cat-search-desktop').focus(); }

        function addItemRow() {
            const container = document.getElementById('items-container');
            const rowId = 'row-' + Date.now();
            const div = document.createElement('div');
            div.className = "item-row bg-gray-50 p-4 rounded-lg border border-gray-200 relative animate-pulse-once";
            div.id = rowId;
            div.innerHTML = `<div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start"><div class="md:col-span-4"><label class="block text-xs font-bold text-gray-500 mb-1">Nama Barang</label><input type="text" class="inp-name w-full border border-gray-300 rounded p-2 text-sm focus:ring-2 ring-blue-200 outline-none" required placeholder="Nama Barang..."></div><div class="md:col-span-2"><label class="block text-xs font-bold text-gray-500 mb-1">Jumlah</label><input type="text" inputmode="decimal" class="inp-qty w-full border border-gray-300 rounded p-2 text-sm focus:ring-2 ring-blue-200 outline-none" required placeholder="0" oninput="calcTotal()"></div><div class="md:col-span-2"><label class="block text-xs font-bold text-gray-500 mb-1">Satuan</label><input type="text" class="inp-unit w-full border border-gray-300 rounded p-2 text-sm focus:ring-2 ring-blue-200 outline-none" required placeholder="Pcs/Rim"></div><div class="md:col-span-3"><label class="block text-xs font-bold text-gray-500 mb-1">Harga Satuan (Rp)</label><input type="number" class="inp-price w-full border border-gray-300 rounded p-2 text-sm focus:ring-2 ring-blue-200 outline-none" required placeholder="0" oninput="calcTotal()"><div class="text-[10px] text-blue-600 font-bold mt-1 text-right row-total-display">Rp 0</div></div><div class="md:col-span-1 text-right pt-6"><button type="button" onclick="removeRow('${rowId}')" class="bg-rose-200 text-black border-2 border-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] p-2 rounded-lg transition"><i class="fa-solid fa-trash"></i></button></div></div>`;
            container.appendChild(div);
            setTimeout(() => div.classList.remove('animate-pulse-once'), 500);
        }

        function removeRow(id) { if(document.querySelectorAll('.item-row').length > 1) { document.getElementById(id).remove(); calcTotal(); } else showToast("Minimal satu barang!", "error"); }
        function resetFormOnly() { document.getElementById('items-container').innerHTML = ''; addItemRow(); document.getElementById('grand_total_display').value = 'Rp 0'; document.getElementById('note').value = ''; document.getElementById('auto_out').checked = false; }
        function setToday() { const today = new Date(); document.getElementById('date_input').value = today.toISOString().split('T')[0]; }
        
        function calcTotal() {
            let grandTotal = 0;
            document.querySelectorAll('.item-row').forEach(row => {
                const qty = parseFloat(row.querySelector('.inp-qty').value.replace(',', '.')) || 0;
                const price = parseFloat(row.querySelector('.inp-price').value) || 0;
                const rowTotal = qty * price;
                grandTotal += rowTotal;
                row.querySelector('.row-total-display').innerText = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(rowTotal);
            });
            document.getElementById('grand_total_display').value = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(grandTotal);
        }

        async function submitForm(e) {
            e.preventDefault();
            const btn = document.getElementById('btn-save');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Memproses...`;

            const date = document.getElementById('date_input').value;
            const catId = document.getElementById('selected-cat-id').value;
            const note = document.getElementById('note').value;
            const isAutoOut = document.getElementById('auto_out').checked;
            const rows = document.querySelectorAll('.item-row');
            
            let successCount = 0; let failCount = 0;

            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const name = row.querySelector('.inp-name').value;
                const qty = parseFloat(row.querySelector('.inp-qty').value.replace(',', '.')) || 0;
                const unit = row.querySelector('.inp-unit').value;
                const price = parseFloat(row.querySelector('.inp-price').value) || 0;

                try {
                    const res = await fetch('api.php?action=add_procurement', { method: 'POST', body: JSON.stringify({ date, category_id: catId, item_name: name, qty, unit, price, note }) });
                    const json = await res.json();
                    if(json.status === 'success') {
                        successCount++;
                        if(isAutoOut) {
                            await fetch('api.php?action=add_transaction', { method: 'POST', body: JSON.stringify({ procurement_id: json.id, date, qty, note: "Langsung Pakai: " + note }) });
                        }
                    } else failCount++;
                } catch(err) { failCount++; }
            }

            btn.innerHTML = originalText; btn.disabled = false;
            if(failCount === 0) { showToast(`✅ Berhasil menyimpan ${successCount} barang!`, 'success'); resetFormOnly(); } 
            else showToast(`⚠️ Selesai. Sukses: ${successCount}, Gagal: ${failCount}`, 'error');
        }
    </script>
</body>
</html>
