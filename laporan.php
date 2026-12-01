<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Umum</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Libraries Eksport -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>
</head>
<body class="flex bg-gray-50 font-sans text-gray-800 h-screen overflow-hidden">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 h-screen overflow-y-auto p-4 md:p-8 w-full">
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="md:hidden text-gray-600 hover:text-blue-600">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-gray-900">Laporan Aset (Persediaan)</h1>
                    <p class="text-xs md:text-sm text-gray-500">Barang Pakai Habis.</p>
                </div>
            </div>
            
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <div class="flex items-center bg-white border border-gray-300 rounded-lg px-3 py-1 shadow-sm flex-1 md:flex-none">
                    <span class="text-sm text-gray-600 mr-2">Tahun:</span>
                    <select id="yearFilter" onchange="loadData()" class="text-sm font-bold text-blue-600 outline-none cursor-pointer py-1 bg-transparent w-full">
                        <!-- Options generated JS -->
                    </select>
                </div>

                <div class="flex bg-white p-1 rounded-lg shadow-sm border overflow-x-auto">
                    <button onclick="switchTab('stok')" class="px-3 py-2 rounded-md text-xs md:text-sm font-medium transition-all whitespace-nowrap" id="btn-stok">Stok</button>
                    <button onclick="switchTab('masuk')" class="px-3 py-2 rounded-md text-xs md:text-sm font-medium transition-all whitespace-nowrap" id="btn-masuk">Masuk</button>
                    <button onclick="switchTab('keluar')" class="px-3 py-2 rounded-md text-xs md:text-sm font-medium transition-all whitespace-nowrap" id="btn-keluar">Keluar</button>
                </div>

                <!-- Search -->
                <div class="flex items-center bg-white border border-gray-300 rounded-lg px-3 py-1 shadow-sm flex-1 md:flex-none">
                    <i class="fa-solid fa-search text-gray-400 mr-2"></i>
                    <input type="text" id="searchInput" onkeyup="renderTable()" placeholder="Cari barang..." class="text-sm outline-none py-1 bg-transparent w-full md:w-40">
                    <kbd class="hidden md:inline-block ml-2 px-1.5 py-0.5 text-[10px] font-mono bg-gray-100 text-gray-400 border border-gray-200 rounded">/</kbd>
                </div>

                <!-- Tombol Ekspor -->
                <button onclick="exportExcel()" class="bg-green-600 text-white px-3 py-2 rounded shadow hover:bg-green-700 flex items-center gap-2 text-sm font-bold">
                    <i class="fa-solid fa-file-excel"></i> <span class="hidden sm:inline">Excel</span>
                </button>
                <button onclick="exportPDF()" class="bg-red-600 text-white px-3 py-2 rounded shadow hover:bg-red-700 flex items-center gap-2 text-sm font-bold">
                    <i class="fa-solid fa-file-pdf"></i> <span class="hidden sm:inline">PDF</span>
                </button>
            </div>
        </header>

        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table id="reportTable" class="w-full text-xs text-left border-collapse min-w-[1000px]">
                    <thead class="bg-gray-800 text-white uppercase tracking-wider" id="table-head"></thead>
                    <tbody id="table-body" class="divide-y divide-gray-200">
                        <tr><td class="p-6 text-center text-gray-500">Memuat Data...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Edit -->
    <div id="editModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-50 p-4 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg transform transition-all scale-100 max-h-[90vh] overflow-hidden flex flex-col">
            <div class="flex justify-between items-center p-5 bg-sky-200 border-b-2 border-black">
                <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Edit Data</h3>
                <button onclick="closeEditModal()" class="bg-white text-black px-3 py-2 transition"><i class="fa-solid fa-times text-xl"></i></button>
            </div>
            <form id="editForm" onsubmit="saveEdit(event)" class="p-6 overflow-y-auto">
                <input type="hidden" id="edit_id"><input type="hidden" id="edit_type">
                <div id="editFields" class="space-y-4"></div>
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t-2 border-black">
                    <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-bold shadow-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let db = { procurements: [], transactions: [], categories: [] };
        let currentTab = 'stok';
        const currYear = new Date().getFullYear();
        const yearSelect = document.getElementById('yearFilter');
        for(let y = currYear; y >= 2020; y--) { yearSelect.add(new Option(y, y)); }
        const formatRupiah = (number) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);

        async function loadData() {
            try {
                const res = await fetch('api.php?action=get_all');
                const data = await res.json();
                db.categories = data.categories || [];
                db.procurements = (data.procurements || []).map(p => ({...p, qty: parseFloat(p.qty), price: parseFloat(p.price)}));
                db.transactions = (data.transactions || []).map(t => ({...t, qty: parseFloat(t.qty)}));
                renderTable();
            } catch(e) { console.error(e); }
        }

        function switchTab(tab) {
            currentTab = tab;
            ['stok','masuk','keluar'].forEach(t => {
                const btn = document.getElementById('btn-'+t);
                if(t === tab) btn.className = "px-3 py-2 rounded-md text-xs md:text-sm font-medium transition-all bg-blue-600 text-white shadow";
                else btn.className = "px-3 py-2 rounded-md text-xs md:text-sm font-medium transition-all bg-white text-gray-600 hover:bg-gray-50 border border-transparent";
            });
            renderTable();
        }

        function renderTable() {
            const thead = document.getElementById('table-head');
            const tbody = document.getElementById('table-body');
            const selectedYear = parseInt(yearSelect.value);
            const searchQuery = (document.getElementById('searchInput').value || '').toLowerCase();
            let rowsHtml = '';
            let grandTotalValue = 0;
            
            // Header
            if(currentTab === 'stok') {
                // REVISI: Hapus kolom Kode
                thead.innerHTML = `<tr><th class="p-3 border-b border-gray-700 w-10">No</th><th class="p-3 border-b border-gray-700">Barang</th><th class="p-3 border-b border-gray-700 text-center">Sisa Qty</th><th class="p-3 border-b border-gray-700 text-center">Satuan</th><th class="p-3 border-b border-gray-700 text-right">Harga</th><th class="p-3 border-b border-gray-700 text-right">Nilai Aset</th><th class="p-3 border-b border-gray-700 text-center w-16">Aksi</th></tr>`;
            } else if (currentTab === 'masuk') {
                thead.innerHTML = `<tr><th class="p-3 border-b border-gray-700 w-10">No</th><th class="p-3 border-b border-gray-700">Tanggal</th><th class="p-3 border-b border-gray-700">Barang</th><th class="p-3 border-b border-gray-700 text-center">Qty Masuk</th><th class="p-3 border-b border-gray-700 text-center">Satuan</th><th class="p-3 border-b border-gray-700 text-right">Total</th><th class="p-3 border-b border-gray-700 text-center w-16">Aksi</th></tr>`;
            } else {
                thead.innerHTML = `<tr><th class="p-3 border-b border-gray-700 w-10">No</th><th class="p-3 border-b border-gray-700">Tanggal</th><th class="p-3 border-b border-gray-700">Barang</th><th class="p-3 border-b border-gray-700 text-center">Qty Keluar</th><th class="p-3 border-b border-gray-700 text-center">Satuan</th><th class="p-3 border-b border-gray-700">Keperluan</th><th class="p-3 border-b border-gray-700 text-center w-16">Aksi</th></tr>`;
            }

            let hasData = false;
            db.categories.forEach(cat => {
                // FILTER: Hanya Barang Pakai Habis
                if (cat.code && !cat.code.startsWith('5.1.02.01')) return;

                let catItems = [];
                let catRows = '';
                let catTotalValue = 0;

                if(currentTab === 'stok') {
                    catItems = db.procurements.filter(p => p.category_id == cat.id && new Date(p.date).getFullYear() <= selectedYear);
                    catItems = catItems.filter(p => {
                        const out = db.transactions.filter(t => t.procurement_id == p.id && new Date(t.date).getFullYear() <= selectedYear).reduce((a,b) => a + b.qty, 0);
                        p._remain = parseFloat((p.qty - out).toFixed(3));
                        return p._remain > 0;
                    });
                    if(searchQuery) catItems = catItems.filter(p => p.item_name.toLowerCase().includes(searchQuery) || (p.unit||'').toLowerCase().includes(searchQuery) || (p.note||'').toLowerCase().includes(searchQuery));
                    catItems.forEach((p, i) => {
                        const val = p._remain * p.price; catTotalValue += val;
                        // REVISI: Hapus td Kode
                        catRows += `<tr class="hover:bg-gray-50 group"><td class="p-3 border-b text-center text-gray-500">${i+1}</td><td class="p-3 border-b font-medium text-gray-800">${p.item_name}</td><td class="p-3 border-b text-center text-blue-600 font-bold bg-blue-50 rounded">${p._remain}</td><td class="p-3 border-b text-center text-gray-600">${p.unit}</td><td class="p-3 border-b text-right text-gray-600">${formatRupiah(p.price)}</td><td class="p-3 border-b text-right font-bold text-gray-800">${formatRupiah(val)}</td><td class="p-3 border-b text-center"><div class="flex items-center justify-center gap-2"><button onclick="openEditModal('procurement', ${p.id})" class="bg-sky-200 text-black border-2 border-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] px-2.5 py-2 rounded-lg transition" title="Edit"><i class="fa-solid fa-pen-to-square"></i></button><button onclick="deleteData('procurement', ${p.id})" class="bg-rose-200 text-black border-2 border-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] px-2.5 py-2 rounded-lg transition" title="Hapus"><i class="fa-solid fa-trash"></i></button></div></td></tr>`;
                    });
                } else if (currentTab === 'masuk') {
                    catItems = db.procurements.filter(p => p.category_id == cat.id && new Date(p.date).getFullYear() == selectedYear);
                    if(searchQuery) catItems = catItems.filter(p => p.item_name.toLowerCase().includes(searchQuery) || (p.unit||'').toLowerCase().includes(searchQuery) || (p.note||'').toLowerCase().includes(searchQuery));
                    catItems.forEach((p, i) => {
                        const val = p.qty * p.price; catTotalValue += val;
                        catRows += `<tr class="hover:bg-gray-50 group"><td class="p-3 border-b text-center text-gray-500">${i+1}</td><td class="p-3 border-b text-gray-600">${p.date}</td><td class="p-3 border-b font-medium text-gray-800">${p.item_name}</td><td class="p-3 border-b text-center font-bold text-green-600 bg-green-50">${p.qty}</td><td class="p-3 border-b text-center text-gray-600">${p.unit}</td><td class="p-3 border-b text-right font-bold text-gray-800">${formatRupiah(val)}</td><td class="p-3 border-b text-center"><div class="flex items-center justify-center gap-2"><button onclick="openEditModal('procurement', ${p.id})" class="bg-sky-200 text-black border-2 border-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] px-2.5 py-2 rounded-lg transition" title="Edit"><i class="fa-solid fa-pen-to-square"></i></button><button onclick="deleteData('procurement', ${p.id})" class="bg-rose-200 text-black border-2 border-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] px-2.5 py-2 rounded-lg transition" title="Hapus"><i class="fa-solid fa-trash"></i></button></div></td></tr>`;
                    });
                } else {
                    catItems = db.transactions.filter(t => {
                        const p = db.procurements.find(proc => proc.id == t.procurement_id);
                        return p && p.category_id == cat.id && new Date(t.date).getFullYear() == selectedYear;
                    });
                    if(searchQuery) catItems = catItems.filter(t => { const p = db.procurements.find(proc => proc.id == t.procurement_id); return (p && p.item_name.toLowerCase().includes(searchQuery)) || (t.note||'').toLowerCase().includes(searchQuery); });
                    catItems.forEach((t, i) => {
                        const p = db.procurements.find(proc => proc.id == t.procurement_id);
                        const estimatedVal = t.qty * (p ? p.price : 0); catTotalValue += estimatedVal;
                        catRows += `<tr class="hover:bg-gray-50 group"><td class="p-3 border-b text-center text-gray-500">${i+1}</td><td class="p-3 border-b text-gray-600">${t.date}</td><td class="p-3 border-b font-medium text-gray-800">${p ? p.item_name : '?'}</td><td class="p-3 border-b text-center text-red-600 font-bold bg-red-50">${t.qty}</td><td class="p-3 border-b text-center text-gray-600">${p ? p.unit : ''}</td><td class="p-3 border-b text-gray-600 italic truncate max-w-xs">${t.note}</td><td class="p-3 border-b text-center"><div class="flex items-center justify-center gap-2"><button onclick="openEditModal('transaction', ${t.id})" class="bg-sky-200 text-black border-2 border-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] px-2.5 py-2 rounded-lg transition" title="Edit"><i class="fa-solid fa-pen-to-square"></i></button><button onclick="deleteData('transaction', ${t.id})" class="bg-rose-200 text-black border-2 border-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] px-2.5 py-2 rounded-lg transition" title="Hapus"><i class="fa-solid fa-trash"></i></button></div></td></tr>`;
                    });
                }

                if(catItems.length > 0) {
                    hasData = true;
                    grandTotalValue += catTotalValue;
                    
                    // REVISI: Tampilkan Nama Kategori dan Kodenya di Header Kategori
                    let headerColSpan = currentTab === 'stok' ? 7 : (currentTab === 'keluar' ? 7 : 7);
                    rowsHtml += `<tr class="bg-gray-100 border-b-2 border-gray-200">
                        <td colspan="${headerColSpan}" class="p-3 font-bold text-gray-800 uppercase tracking-wide">
                            <i class="fa-solid fa-folder text-blue-500 mr-2"></i> ${cat.name} 
                            <span class="text-gray-500 font-mono text-xs ml-2 bg-white px-2 py-0.5 rounded border">${cat.code || 'NO CODE'}</span>
                        </td>
                    </tr>` + catRows;

                    const displayTotal = currentTab === 'keluar' ? `<span class="text-xs text-gray-400 font-normal mr-2">(Est)</span> ${formatRupiah(catTotalValue)}` : formatRupiah(catTotalValue);
                    if(currentTab !== 'keluar') {
                        const colspanLabel = currentTab === 'masuk' ? 5 : (currentTab === 'keluar' ? 5 : 5);
                        const colspanVal = 2;
                        rowsHtml += `<tr class="bg-blue-50 border-b-2 border-blue-100"><td colspan="${colspanLabel}" class="p-3 text-right font-bold text-blue-800 text-xs uppercase">Total ${cat.name}</td><td colspan="${colspanVal}" class="p-3 text-right font-bold text-blue-800 pr-16">${displayTotal}</td></tr>`;
                    }
                }
            });

            if(hasData) {
                if(currentTab !== 'keluar') {
                    const colspanLabel = currentTab === 'masuk' ? 5 : 5;
                    rowsHtml += `<tr class="bg-slate-800 text-white shadow-lg"><td colspan="${colspanLabel}" class="p-4 text-right font-bold text-lg uppercase tracking-wider">Grand Total</td><td colspan="2" class="p-4 text-right font-bold text-xl text-yellow-400 pr-16">${formatRupiah(grandTotalValue)}</td></tr>`;
                }
            } else {
                let colspan = currentTab === 'stok' ? 7 : 7;
                rowsHtml = `<tr><td colspan="${colspan}" class="p-10 text-center text-gray-400 italic">Tidak ada data untuk tahun ${selectedYear}</td></tr>`;
            }
            tbody.innerHTML = rowsHtml;
        }

        // Edit Modal & Export Functions
        function openEditModal(type, id) {
            const modal = document.getElementById('editModal');
            const fieldsDiv = document.getElementById('editFields');
            document.getElementById('edit_type').value = type;
            document.getElementById('edit_id').value = id;
            fieldsDiv.innerHTML = '';
            let data;
            if(type === 'procurement') {
                data = db.procurements.find(p => p.id == id);
                document.getElementById('modalTitle').innerText = "Edit Data Pengadaan";
                let catOptions = db.categories.map(c => `<option value="${c.id}" ${c.id == data.category_id ? 'selected' : ''}>${c.name}</option>`).join('');
                fieldsDiv.innerHTML = `<div class="grid grid-cols-2 gap-4"><div class="col-span-2"><label class="block text-sm font-bold text-gray-700 mb-1">Nama Barang</label><input type="text" name="item_name" value="${data.item_name}" required class="w-full border p-2 rounded"></div><div class="col-span-2"><label class="block text-sm font-bold text-gray-700 mb-1">Kategori</label><select name="category_id" class="w-full border p-2 rounded">${catOptions}</select></div><div><label class="block text-sm font-bold text-gray-700 mb-1">Tanggal</label><input type="date" name="date" value="${data.date}" required class="w-full border p-2 rounded"></div><div><label class="block text-sm font-bold text-gray-700 mb-1">Satuan</label><input type="text" name="unit" value="${data.unit}" required class="w-full border p-2 rounded"></div><div><label class="block text-sm font-bold text-gray-700 mb-1">Jumlah</label><input type="text" name="qty" value="${data.qty}" required class="w-full border p-2 rounded"></div><div><label class="block text-sm font-bold text-gray-700 mb-1">Harga</label><input type="number" name="price" value="${data.price}" required class="w-full border p-2 rounded"></div><div class="col-span-2"><label class="block text-sm font-bold text-gray-700 mb-1">Ket</label><textarea name="note" class="w-full border p-2 rounded">${data.note}</textarea></div></div>`;
            } else {
                data = db.transactions.find(t => t.id == id);
                document.getElementById('modalTitle').innerText = "Edit Data Pengeluaran";
                fieldsDiv.innerHTML = `<div class="grid grid-cols-2 gap-4"><div><label class="block text-sm font-bold text-gray-700 mb-1">Tanggal</label><input type="date" name="date" value="${data.date}" required class="w-full border p-2 rounded"></div><div><label class="block text-sm font-bold text-gray-700 mb-1">Jumlah</label><input type="text" name="qty" value="${data.qty}" required class="w-full border p-2 rounded"></div><div class="col-span-2"><label class="block text-sm font-bold text-gray-700 mb-1">Keperluan</label><textarea name="note" class="w-full border p-2 rounded">${data.note}</textarea></div></div>`;
            }
            modal.classList.remove('hidden'); modal.classList.add('flex');
        }
        function closeEditModal() { document.getElementById('editModal').classList.add('hidden'); document.getElementById('editModal').classList.remove('flex'); }
        
        async function deleteData(type, id) {
            if(!confirm('Apakah Anda yakin ingin menghapus data ini?')) return;
            
            const action = type === 'procurement' ? 'delete_procurement' : 'delete_transaction';
            try {
                const response = await fetch(`api.php?action=${action}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                });
                const result = await response.json();
                
                if(result.status === 'success') {
                    alert('Data berhasil dihapus');
                    loadData();
                } else {
                    alert(result.msg || 'Gagal menghapus data');
                }
            } catch(e) {
                alert('Terjadi kesalahan saat menghapus data');
            }
        }
        
        async function saveEdit(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());
            data.id = document.getElementById('edit_id').value;
            const type = document.getElementById('edit_type').value;
            const action = type === 'procurement' ? 'update_procurement' : 'update_transaction';
            try {
                await fetch(`api.php?action=${action}`, { method: 'POST', body: JSON.stringify(data) });
                alert('Berhasil Update'); closeEditModal(); loadData();
            } catch(e) { alert('Gagal Update'); }
        }
        
        function exportExcel() {
            const year = yearSelect.value;
            const table = document.getElementById("reportTable");
            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.table_to_sheet(table, { raw: true });
            
            function parseRupiah(s) { return parseFloat(String(s).replace(/[Rp.\s]/g,'').replace(',','.')) || 0; }
            
            const border = { top:{style:'thin',color:{rgb:'9CA3AF'}}, bottom:{style:'thin',color:{rgb:'9CA3AF'}}, left:{style:'thin',color:{rgb:'9CA3AF'}}, right:{style:'thin',color:{rgb:'9CA3AF'}} };
            const borderBold = { top:{style:'medium',color:{rgb:'1F2937'}}, bottom:{style:'medium',color:{rgb:'1F2937'}}, left:{style:'medium',color:{rgb:'1F2937'}}, right:{style:'medium',color:{rgb:'1F2937'}} };
            const sHeader = { font:{bold:true,color:{rgb:'FFFFFF'},sz:10}, fill:{fgColor:{rgb:'1F2937'}}, alignment:{horizontal:'center',vertical:'center',wrapText:true}, border:borderBold };
            const sCell = { font:{sz:9,color:{rgb:'374151'}}, alignment:{vertical:'center'}, border };
            const sCellCenter = { font:{sz:9,color:{rgb:'374151'}}, alignment:{vertical:'center',horizontal:'center'}, border };
            const sMoney = { font:{sz:9,color:{rgb:'374151'}}, alignment:{vertical:'center',horizontal:'right'}, border, numFmt:'#,##0' };
            const sCat = { font:{bold:true,sz:10,color:{rgb:'1E3A8A'}}, fill:{fgColor:{rgb:'E0E7FF'}}, border };
            const sSub = { font:{bold:true,color:{rgb:'1E40AF'},sz:9}, fill:{fgColor:{rgb:'DBEAFE'}}, border };
            const sSubMoney = { font:{bold:true,color:{rgb:'1E40AF'},sz:9}, fill:{fgColor:{rgb:'DBEAFE'}}, border, numFmt:'#,##0' };
            const sGrand = { font:{bold:true,color:{rgb:'FFFFFF'},sz:11}, fill:{fgColor:{rgb:'1E293B'}}, border:borderBold };
            const sGrandMoney = { font:{bold:true,color:{rgb:'FBBF24'},sz:12}, fill:{fgColor:{rgb:'1E293B'}}, border:borderBold, numFmt:'#,##0' };

            const tabLabel = currentTab === 'stok' ? 'STOK' : currentTab === 'masuk' ? 'BARANG MASUK' : 'BARANG KELUAR';
            const COLS = 6;
            const ws2 = {};
            const merges = [];
            let R = 0;
            function setCell(r,c,v,s,t){ ws2[XLSX.utils.encode_cell({r,c})] = {v,t:t||'s',s:s||{}}; }

            setCell(R,0,`LAPORAN ASET \u2014 ${tabLabel}`,{font:{bold:true,sz:14,color:{rgb:'1F2937'}},alignment:{horizontal:'center',vertical:'center'},border});
            merges.push({s:{r:R,c:0},e:{r:R,c:COLS-1}});
            R++;
            setCell(R,0,`Tahun ${year} \u2014 Barang Pakai Habis`,{font:{sz:10,color:{rgb:'6B7280'}},alignment:{horizontal:'center',vertical:'center'},border});
            merges.push({s:{r:R,c:0},e:{r:R,c:COLS-1}});
            R+=2;

            const origRange = XLSX.utils.decode_range(ws['!ref']);
            const maxC = Math.min(origRange.e.c, 5);
            // Determine money columns per tab
            const moneyCols = currentTab === 'stok' ? [4,5] : currentTab === 'masuk' ? [5] : [];
            const qtyCol = currentTab === 'stok' ? 2 : 3;

            for(let oR = origRange.s.r; oR <= origRange.e.r; oR++) {
                // Pre-scan row
                let rowType = 'data';
                if(oR === 0) { rowType = 'header'; }
                else {
                    for(let C = origRange.s.c; C <= maxC; C++) {
                        const src = ws[XLSX.utils.encode_cell({r:oR,c:C})];
                        if(!src) continue;
                        const sv = String(src.v||'');
                        if(sv.includes('folder') || sv.includes('\ud83d\udcc2') || sv.includes('NO CODE')) { rowType = 'category'; break; }
                        if(sv.toLowerCase().includes('grand total')) { rowType = 'grandtotal'; break; }
                        if(sv.toLowerCase().includes('total')) { rowType = 'subtotal'; break; }
                    }
                }

                for(let C = origRange.s.c; C <= maxC; C++) {
                    const src = ws[XLSX.utils.encode_cell({r:oR,c:C})];
                    if(!src) continue;
                    const val = src.v; let style = sCell; let type = src.t || 's';
                    const sv = val ? String(val) : '';

                    // No column
                    if(C === 0 && rowType === 'data') { const n = parseFloat(sv); if(!isNaN(n)){ setCell(R,C,n,sCellCenter,'n'); continue; } }
                    // Qty column
                    if(C === qtyCol && rowType === 'data') { const n = parseFloat(sv); if(!isNaN(n)){ setCell(R,C,n,sCellCenter,'n'); continue; } }
                    // Money columns
                    if(moneyCols.includes(C) && (rowType === 'data' || rowType === 'subtotal' || rowType === 'grandtotal')) {
                        const n = parseRupiah(sv);
                        if(n > 0){
                            const ms = rowType === 'grandtotal' ? sGrandMoney : rowType === 'subtotal' ? sSubMoney : sMoney;
                            setCell(R,C,n,ms,'n'); continue;
                        }
                    }

                    if(rowType === 'header') { style = sHeader; }
                    else if(rowType === 'category') { style = sCat; }
                    else if(rowType === 'grandtotal') { style = sGrand; }
                    else if(rowType === 'subtotal') { style = sSub; }
                    
                    setCell(R,C,val,style,type);
                }
                R++;
            }
            if(ws['!merges']) { ws['!merges'].forEach(m => { if(m.e.c <= maxC){ merges.push({s:{r:m.s.r+4,c:m.s.c},e:{r:m.e.r+4,c:Math.min(m.e.c,maxC)}}); } }); }

            ws2['!ref'] = XLSX.utils.encode_range({s:{r:0,c:0},e:{r:R,c:COLS-1}});
            ws2['!merges'] = merges;
            ws2['!cols'] = currentTab === 'stok'
                ? [{wch:5},{wch:35},{wch:10},{wch:10},{wch:16},{wch:18}]
                : currentTab === 'masuk'
                ? [{wch:5},{wch:14},{wch:35},{wch:10},{wch:10},{wch:18}]
                : [{wch:5},{wch:14},{wch:35},{wch:10},{wch:10},{wch:28}];
            ws2['!rows'] = []; ws2['!rows'][0]={hpt:28}; ws2['!rows'][1]={hpt:18}; ws2['!rows'][3]={hpt:22};
            
            XLSX.utils.book_append_sheet(wb, ws2, "Laporan");
            XLSX.writeFile(wb, `Laporan_${currentTab}_${year}.xlsx`);
        }
        function exportPDF() { 
            const { jsPDF } = window.jspdf; 
            const doc = new jsPDF('landscape'); 
            
            // Title
            doc.setFontSize(16);
            doc.setFont(undefined, 'bold');
            doc.text(`Laporan Aset (${currentTab.toUpperCase()})`, 14, 15);
            doc.setFontSize(11);
            doc.setFont(undefined, 'normal');
            doc.text(`Tahun ${yearSelect.value} - Barang Pakai Habis`, 14, 22);
            
            doc.autoTable({ 
                html: '#reportTable', 
                startY: 28, 
                theme: 'grid',
                styles: {
                    fontSize: 8,
                    cellPadding: 2,
                    lineColor: [0, 0, 0],
                    lineWidth: 0.1
                },
                headStyles: { 
                    fillColor: [31, 41, 55], 
                    textColor: [255, 255, 255],
                    fontStyle: 'bold',
                    halign: 'center'
                },
                columnStyles: { 
                    0: { halign: 'center', cellWidth: 10 },
                    6: { cellWidth: 0 } // Hide Aksi column
                },
                didParseCell: function(data) {
                    // Hide action column
                    if (data.column.index === 6) {
                        data.cell.text = '';
                    }
                    // Style category rows
                    if (data.cell.raw && data.cell.raw.textContent) {
                        const text = data.cell.raw.textContent;
                        if (text.includes('folder') || text.includes('📁') || data.cell.raw.closest('tr')?.classList.contains('bg-gray-100')) {
                            data.cell.styles.fillColor = [229, 231, 235];
                            data.cell.styles.fontStyle = 'bold';
                        }
                        // Style subtotal rows
                        if (text.toLowerCase().includes('total') && !text.toLowerCase().includes('grand')) {
                            data.cell.styles.fillColor = [219, 234, 254];
                            data.cell.styles.fontStyle = 'bold';
                            data.cell.styles.textColor = [30, 64, 175];
                        }
                        // Style grand total rows
                        if (text.toLowerCase().includes('grand total')) {
                            data.cell.styles.fillColor = [30, 41, 59];
                            data.cell.styles.fontStyle = 'bold';
                            data.cell.styles.textColor = [255, 255, 255];
                        }
                    }
                }
            }); 
            doc.save(`Laporan_Umum_${currentTab}.pdf`); 
        }

        loadData();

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
