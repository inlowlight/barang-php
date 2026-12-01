<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import Data Excel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
        .tab-active { border-bottom: 2px solid #2563eb; color: #2563eb; font-weight: bold; }
        .tab-inactive { color: #6b7280; }
        .tab-inactive:hover { color: #374151; }
        .select2-container { width: 100% !important; }
        .select2-container .select2-selection--single { height: 38px; border: 1px solid #d1d5db; border-radius: 0.375rem; display: flex; align-items: center; }
        .row-ok { background: #ecfdf5; border-left: 4px solid #22c55e; }
        .row-error { background: #fef2f2; border-left: 4px solid #ef4444; }
        .badge-ok { display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; font-size: 0.65rem; font-weight: 700; text-transform: uppercase; background: #dcfce7; color: #166534; border: 1.5px solid #22c55e; border-radius: 4px; }
        .badge-err { display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; font-size: 0.65rem; font-weight: 700; text-transform: uppercase; background: #fee2e2; color: #dc2626; border: 1.5px solid #ef4444; border-radius: 4px; }
        .fade-in { animation: fadeIn 0.3s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="flex bg-gray-50 font-sans text-gray-800 h-screen overflow-hidden">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 h-full overflow-y-auto p-6 md:p-8">
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="md:hidden text-gray-600 hover:text-blue-600"><i class="fa-solid fa-bars text-2xl"></i></button>
                <h1 class="text-2xl font-bold text-gray-900">Import Data</h1>
            </div>
        </div>
        <div class="mb-6 border-b border-gray-200">
            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center">
                <li class="mr-2"><button onclick="switchTab('in')" id="tab-in" class="tab-active inline-block p-4 rounded-t-lg group"><i class="fa-solid fa-boxes-packing mr-2"></i> Import Barang Masuk</button></li>
                <li class="mr-2"><button onclick="switchTab('out')" id="tab-out" class="tab-inactive inline-block p-4 rounded-t-lg group"><i class="fa-solid fa-dolly mr-2"></i> Import Barang Keluar</button></li>
            </ul>
        </div>
        <div id="panel-in" class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 max-w-4xl mx-auto animate-fade-in">
            <div class="flex justify-between items-start mb-4"><div><h2 class="text-lg font-bold text-gray-800">Import Pengadaan</h2><p class="text-sm text-gray-500">Menambah stok barang (Kode Rekening Baru akan dikonfirmasi).</p></div><button onclick="downloadTemplate('in')" class="bg-green-100 text-green-700 px-4 py-2 rounded-lg text-sm font-bold hover:bg-green-200"><i class="fa-solid fa-file-excel mr-1"></i> Template Masuk</button></div>
            <div class="bg-blue-50 p-4 rounded mb-6 text-sm text-blue-800"><p class="font-bold mb-1">Kolom Excel (Urutan A-H):</p><p>Kode | Nama | Jumlah | Satuan | Harga | Tanggal | Keterangan | Langsung Keluar (Ya/Tidak)</p></div>
            <form onsubmit="analyzeFile(event, 'in')"><div class="mb-6"><input type="file" id="fileIn" accept=".xlsx, .xls" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-blue-600 file:text-white border rounded-lg"></div><button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow">ANALISIS FILE MASUK</button></form>
        </div>
        <div id="panel-out" class="hidden bg-white p-6 rounded-xl shadow-lg border border-gray-200 max-w-4xl mx-auto animate-fade-in">
            <div class="flex justify-between items-start mb-4"><div><h2 class="text-lg font-bold text-gray-800">Import Pengeluaran</h2><p class="text-sm text-gray-500">Barang tidak dikenal akan diminta pemetaannya.</p></div><button onclick="downloadTemplate('out')" class="bg-orange-100 text-orange-700 px-4 py-2 rounded-lg text-sm font-bold hover:bg-orange-200"><i class="fa-solid fa-file-excel mr-1"></i> Template Keluar</button></div>
            <div class="bg-orange-50 p-4 rounded mb-6 text-sm text-orange-800"><p class="font-bold mb-1">Kolom Excel (Urutan A-E):</p><p>Nama Barang | Jumlah Keluar | Tanggal | Keperluan | Catatan Item</p></div>
            <form onsubmit="analyzeFile(event, 'out')"><div class="mb-6"><input type="file" id="fileOut" accept=".xlsx, .xls" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-orange-600 file:text-white border rounded-lg"></div><button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 rounded-lg shadow">ANALISIS FILE KELUAR</button></form>
        </div>
        <div id="logArea" class="hidden max-w-4xl mx-auto mt-6">
            <div id="progressContainer" class="hidden mb-4 bg-white p-4 rounded-xl shadow border border-gray-200">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-bold text-gray-700">Progres Import...</span>
                    <span id="progressText" class="text-sm font-bold text-blue-600">0/0 (0%)</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div id="progressBar" class="bg-blue-600 h-2.5 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
            </div>
            <div class="bg-gray-900 text-green-400 p-4 rounded-lg font-mono text-xs h-64 overflow-y-auto" id="logContent"></div>
        </div>
        <!-- Error Summary Panel will be injected here dynamically -->
    </main>

    <div id="mappingModal" class="fixed inset-0 bg-black bg-opacity-60 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl max-h-[90vh] flex flex-col">
            <div class="p-5 border-b flex justify-between items-center bg-yellow-50 rounded-t-xl" id="modalHeader">
                <div><h3 class="text-lg font-bold text-yellow-800" id="mapTitle">Konfirmasi Data</h3><p class="text-sm text-yellow-700" id="mapDesc">Beberapa data tidak dikenali. Mohon tentukan tindakannya.</p></div>
                <span class="px-3 py-1 bg-white border border-gray-300 rounded-full text-xs font-bold text-gray-600" id="previewRowCount"></span>
            </div>
            
            <div class="p-5 overflow-y-auto flex-1 hidden" id="mappingTableContainer">
                <table class="w-full text-sm text-left border-collapse"><thead class="bg-gray-100 text-gray-700 uppercase"><tr><th class="p-3 border w-1/4">Data Excel</th><th class="p-3 border w-1/4">Contoh</th><th class="p-3 border w-1/2">Tindakan</th></tr></thead><tbody id="mappingTableBody"></tbody></table>
            </div>

            <!-- Preview Table Konfirmasi -->
            <div class="overflow-y-auto flex-1 hidden" id="previewTableContainer">
                <div class="overflow-x-auto max-h-[55vh]">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead class="bg-gray-800 text-white uppercase text-[10px] sticky top-0 z-10">
                            <tr id="previewTableHead"></tr>
                        </thead>
                        <tbody id="previewTableBody"></tbody>
                    </table>
                </div>
            </div>

            <div class="p-5 border-t bg-gray-50 rounded-b-xl flex justify-between items-center">
                <div class="flex items-center gap-3" id="previewStats"></div>
                <div class="flex gap-3"><button onclick="closeMappingModal()" class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg font-bold hover:bg-gray-300">Batal</button><button onclick="executeImport()" class="px-5 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 shadow flex items-center gap-2" id="btnLanjutImport"><i class="fa-solid fa-cloud-arrow-up"></i> Import Data (<span id="validCountBtn">0</span> baris)</button></div>
            </div>
        </div>
    </div>

    <script>
        let db = { categories: [], procurements: [] };
        let importContext = { type: '', data: [], mapping: {} };

        async function loadMeta() { try { const res = await fetch('api.php?action=get_all'); const data = await res.json(); db.categories = data.categories || []; db.procurements = data.procurements || []; } catch(e) {} }
        loadMeta();

        function switchTab(type) {
            document.getElementById('panel-in').classList.add('hidden');
            document.getElementById('panel-out').classList.add('hidden');
            document.getElementById('tab-in').className = "tab-inactive inline-block p-4 rounded-t-lg group";
            document.getElementById('tab-out').className = "tab-inactive inline-block p-4 rounded-t-lg group";
            document.getElementById(`panel-${type}`).classList.remove('hidden');
            document.getElementById(`tab-${type}`).className = "tab-active inline-block p-4 rounded-t-lg group";
            document.getElementById('logArea').classList.add('hidden');
            let es = document.getElementById('errorSummaryPanel'); if(es) es.remove();
        }

        function formatExcelDate(dateVal) { if (!dateVal) return new Date().toISOString().split('T')[0]; if (dateVal instanceof Date) { const offset = dateVal.getTimezoneOffset() * 60000; return new Date(dateVal.getTime() - offset).toISOString().split('T')[0]; } if (typeof dateVal === 'string' && dateVal.match(/^\d{4}-\d{2}-\d{2}$/)) return dateVal; return new Date().toISOString().split('T')[0]; }

        function downloadTemplate(type) {
            const ws_data = type === 'in' ? [["Kode Rekening","Nama Barang","Jumlah","Satuan","Harga Satuan","Tanggal (YYYY-MM-DD)","Keterangan", "Langsung Keluar (Ya/Tidak)"],["5.1.02.01.01.0001","Kertas A4",50,"Rim",45000,"2025-01-01","Stok Awal", "Tidak"]] : [["Nama Barang","Jumlah Keluar","Tanggal (YYYY-MM-DD)","Peminta","Catatan"],["Karcis 1000 Hewan",5,"2026-02-10","SEkretariat","Karcis Seri A"]];
            const ws = XLSX.utils.aoa_to_sheet(ws_data); ws['!cols'] = [{wch:20},{wch:30},{wch:10},{wch:10},{wch:15},{wch:15},{wch:30},{wch:15}];
            const wb = XLSX.utils.book_new(); XLSX.utils.book_append_sheet(wb, ws, "Template"); XLSX.writeFile(wb, type === 'in' ? "Template_Masuk.xlsx" : "Template_Keluar.xlsx");
        }

        async function analyzeFile(e, type) {
            e.preventDefault();
            const file = document.getElementById(type === 'in' ? 'fileIn' : 'fileOut').files[0];
            const logArea = document.getElementById('logArea'); const logContent = document.getElementById('logContent');
            if(!file) return;

            // Remove previous error summary
            let es = document.getElementById('errorSummaryPanel'); if(es) es.remove();

            importContext = { type: type, data: [], mapping: {} };
            logArea.classList.remove('hidden'); logContent.innerHTML = `> Membaca file...<br>`;

            const reader = new FileReader();
            reader.onload = function(e) {
                const workbook = XLSX.read(e.target.result, {type: 'array', cellDates: true, dateNF: 'yyyy-mm-dd'});
                const jsonData = XLSX.utils.sheet_to_json(workbook.Sheets[workbook.SheetNames[0]], {header: 1, raw: false});
                if(jsonData.length > 0) jsonData.shift();
                importContext.data = jsonData.filter(row => row[0]);
                logContent.innerHTML += `> Ditemukan ${importContext.data.length} baris.<br>`;

                let missingKeys = [];
                if(type === 'in') {
                    const uniqueCodes = [...new Set(importContext.data.map(row => String(row[0]).trim()))];
                    missingKeys = uniqueCodes.filter(code => !db.categories.some(c => c.code === code));
                } else {
                    const uniqueNames = [...new Set(importContext.data.map(row => String(row[0]).trim()))];
                    missingKeys = uniqueNames.filter(name => !db.procurements.some(p => p.item_name.toLowerCase() === name.toLowerCase()));
                }

                if(missingKeys.length > 0) { logContent.innerHTML += `> PERHATIAN: ${missingKeys.length} data tidak dikenal.<br>`; showMappingModal(type, missingKeys); }
                else showMappingModal(type, []);
            };
            reader.readAsArrayBuffer(file);
        }

        function showMappingModal(type, keys) {
            const tbody = document.getElementById('mappingTableBody');
            const mapContainer = document.getElementById('mappingTableContainer');
            const previewContainer = document.getElementById('previewTableContainer');
            const header = document.getElementById('modalHeader');
            tbody.innerHTML = '';
            
            if(keys.length > 0) {
                document.getElementById('mapTitle').innerText = type === 'in' ? "Pemetaan Barang Baru" : "Barang Tidak Dikenal";
                document.getElementById('mapDesc').innerText = type === 'in' ? `Ditemukan ${importContext.data.length} baris, namun ada ${keys.length} kode baru. Buat baru atau gabung?` : `Ditemukan ${importContext.data.length} baris, namun ${keys.length} nama barang tidak cocok dengan stok.`;
                header.className = "p-5 border-b flex justify-between items-center bg-yellow-50 rounded-t-xl";
                header.querySelector('h3').className = "text-lg font-bold text-yellow-800";
                header.querySelector('p').className = "text-sm text-yellow-700";
                document.getElementById('previewRowCount').innerText = keys.length + ' data';
                
                mapContainer.classList.remove('hidden');
                previewContainer.classList.add('hidden');
                document.getElementById('previewStats').innerHTML = '';
                document.getElementById('validCountBtn').innerText = importContext.data.length;

                keys.forEach(key => {
                    const opts = type === 'in' ? `<option value="__NEW__">-- Buat Baru (Auto) --</option>` + db.categories.map(c => `<option value="${c.id}">${c.code || '-'} — ${c.name}</option>`).join('') : `<option value="">-- Pilih Barang --</option>` + db.procurements.map(p => `<option value="${p.id}">${p.item_name} (${p.qty})</option>`).join('');
                    const row = document.createElement('tr');
                    row.className = "border-b hover:bg-gray-50";
                    row.innerHTML = `<td class="p-3 font-bold">${key}</td><td class="p-3 italic">-</td><td class="p-3"><select class="w-full map-select" data-key="${key}">${opts}</select></td>`;
                    tbody.appendChild(row);
                });
            } else {
                document.getElementById('mapTitle').innerText = "Preview Data Import";
                document.getElementById('mapDesc').innerText = "Periksa data berikut sebelum mengimport.";
                header.className = "p-5 border-b flex justify-between items-center bg-slate-800 rounded-t-xl";
                header.querySelector('h3').className = "text-lg font-bold text-white";
                header.querySelector('p').className = "text-sm text-slate-300";
                document.getElementById('previewRowCount').innerText = importContext.data.length + ' baris';
                document.getElementById('previewRowCount').className = 'px-3 py-1 bg-yellow-400 border border-yellow-600 rounded-full text-xs font-bold text-gray-900';
                
                mapContainer.classList.add('hidden');
                previewContainer.classList.remove('hidden');
                
                buildPreviewTable(type);
            }

            document.getElementById('mappingModal').classList.remove('hidden'); document.getElementById('mappingModal').classList.add('flex');
            $('.map-select').select2({ dropdownParent: $('#mappingModal') });
        }

        function buildPreviewTable(type) {
            const thead = document.getElementById('previewTableHead');
            const tbody = document.getElementById('previewTableBody');
            tbody.innerHTML = '';

            if(type === 'in') {
                thead.innerHTML = '<th class="p-2.5">#</th><th class="p-2.5">Kode</th><th class="p-2.5">Nama Barang</th><th class="p-2.5 text-right">Qty</th><th class="p-2.5">Satuan</th><th class="p-2.5 text-right">Harga</th><th class="p-2.5">Tanggal</th><th class="p-2.5">Ket</th><th class="p-2.5">Lgs Keluar</th><th class="p-2.5 text-center">Status</th>';
            } else {
                thead.innerHTML = '<th class="p-2.5">#</th><th class="p-2.5">Nama Barang</th><th class="p-2.5 text-right">Qty</th><th class="p-2.5">Tanggal</th><th class="p-2.5">Keperluan</th><th class="p-2.5">Catatan</th><th class="p-2.5 text-center">Status</th>';
            }

            let validCount = 0;
            let errorCount = 0;

            importContext.data.forEach((row, idx) => {
                const tr = document.createElement('tr');
                let isOk = true;
                let errMsg = [];

                if(type === 'in') {
                    const code = String(row[0] || '').trim();
                    const name = row[1] || '';
                    const qty = parseFloat(row[2]) || 0;
                    const unit = row[3] || 'Pcs';
                    const price = parseFloat(row[4]) || 0;
                    const dateRaw = row[5];
                    const note = row[6] || '-';
                    const directOut = String(row[7] || '');
                    const date = formatExcelDate(dateRaw);

                    if(!code) { isOk = false; errMsg.push('Kode kosong'); }
                    if(!name) { isOk = false; errMsg.push('Nama kosong'); }
                    if(qty <= 0) { isOk = false; errMsg.push('Qty ≤ 0'); }

                    const harga = new Intl.NumberFormat('id-ID').format(price);
                    tr.innerHTML = `<td class="p-2.5 text-gray-500">${idx+1}</td><td class="p-2.5 font-mono font-semibold text-gray-700">${escHtml(code)}</td><td class="p-2.5 font-bold">${escHtml(name)}</td><td class="p-2.5 text-right font-bold">${qty}</td><td class="p-2.5">${escHtml(unit)}</td><td class="p-2.5 text-right">${harga}</td><td class="p-2.5">${escHtml(date)}</td><td class="p-2.5 text-gray-500 truncate max-w-[120px]">${escHtml(note)}</td><td class="p-2.5">${directOut || '-'}</td><td class="p-2.5 text-center">${isOk ? '<span class="badge-ok"><i class="fa-solid fa-check"></i> OK</span>' : '<span class="badge-err"><i class="fa-solid fa-xmark"></i> '+errMsg.join(', ')+'</span>'}</td>`;
                } else {
                    const name = String(row[0] || '').trim();
                    const qty = parseFloat(row[1]) || 0;
                    const dateRaw = row[2];
                    const keperluan = row[3] || '-';
                    const catatan = (row[4] || '').toString().trim();
                    const date = formatExcelDate(dateRaw);

                    const matched = db.procurements.some(p => p.item_name.toLowerCase() === name.toLowerCase());
                    if(!name) { isOk = false; errMsg.push('Nama kosong'); }
                    if(!matched) { isOk = false; errMsg.push('Barang tidak ditemukan'); }
                    if(qty <= 0) { isOk = false; errMsg.push('Qty ≤ 0'); }

                    tr.innerHTML = `<td class="p-2.5 text-gray-500">${idx+1}</td><td class="p-2.5 font-bold">${escHtml(name)}</td><td class="p-2.5 text-right font-bold">${qty}</td><td class="p-2.5">${escHtml(date)}</td><td class="p-2.5">${escHtml(keperluan)}</td><td class="p-2.5 text-gray-500">${escHtml(catatan || '-')}</td><td class="p-2.5 text-center">${isOk ? '<span class="badge-ok"><i class="fa-solid fa-check"></i> OK</span>' : '<span class="badge-err"><i class="fa-solid fa-xmark"></i> '+errMsg.join(', ')+'</span>'}</td>`;
                }

                tr.className = isOk ? 'row-ok' : 'row-error';
                if(isOk) validCount++; else errorCount++;
                tbody.appendChild(tr);
            });

            document.getElementById('validCountBtn').innerText = validCount;
            document.getElementById('btnLanjutImport').disabled = validCount === 0;
            document.getElementById('previewStats').innerHTML = `
                <span class="flex items-center gap-1 text-xs font-bold text-green-700 bg-green-100 px-3 py-1 rounded-full border border-green-300"><i class="fa-solid fa-circle-check"></i> Valid: ${validCount}</span>
                ${errorCount > 0 ? '<span class="flex items-center gap-1 text-xs font-bold text-red-600 bg-red-100 px-3 py-1 rounded-full border border-red-300"><i class="fa-solid fa-circle-xmark"></i> Error: '+errorCount+'</span>' : ''}
            `;
        }

        function escHtml(str) { const d = document.createElement('div'); d.textContent = str; return d.innerHTML; }

        function closeMappingModal() { document.getElementById('mappingModal').classList.add('hidden'); document.getElementById('mappingModal').classList.remove('flex'); document.getElementById('logContent').innerHTML += `> Dibatalkan user.<br>`; }

        async function executeImport() {
            if(!document.getElementById('mappingModal').classList.contains('hidden')) {
                $('.map-select').each(function() { const key = $(this).attr('data-key'); const val = $(this).val(); if(val) importContext.mapping[key] = val; });
                closeMappingModal();
            }
            const log = document.getElementById('logContent');
            const progressContainer = document.getElementById('progressContainer');
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');

            // Remove previous error summary
            let es = document.getElementById('errorSummaryPanel'); if(es) es.remove();
            
            progressContainer.classList.remove('hidden');
            log.innerHTML += `> Memulai proses import...<br>`;
            let success = 0, fail = 0, tempCat = {};
            let total = importContext.data.length;
            let processed = 0;
            let errorRows = []; // Track which rows failed and why

            for(let row of importContext.data) {
                processed++;
                let percent = Math.round((processed / total) * 100);
                progressText.innerText = `${processed}/${total} (${percent}%)`;
                progressBar.style.width = `${percent}%`;

                if(importContext.type === 'in') {
                    const [code, name, qty, unit, price, dateRaw, note, directOut] = [String(row[0]).trim(), row[1], parseFloat(row[2])||0, row[3]||'Pcs', parseFloat(row[4])||0, row[5], row[6]||'-', String(row[7]||'')];
                    const date = formatExcelDate(dateRaw);
                    let catId = importContext.mapping[code] !== '__NEW__' ? importContext.mapping[code] : null;
                    let errReason = '';
                    
                    if(!catId && !tempCat[code]) {
                        if(db.categories.find(c => c.code === code)) catId = db.categories.find(c => c.code === code).id;
                        else {
                            try {
                                const r = await fetch('api.php?action=add_category', { method:'POST', body:JSON.stringify({name:`Kategori ${code}`, code}) });
                                const j = await r.json();
                                if(j.status === 'success') { catId = j.id; tempCat[code] = catId; }
                                else { errReason = 'Gagal buat kategori: '+(j.msg||'Unknown'); }
                            } catch(e){ errReason = 'Error kategori: '+e.message; }
                        }
                    } else if(tempCat[code]) catId = tempCat[code];

                    if(catId) {
                        try {
                            const r = await fetch('api.php?action=add_procurement', { method:'POST', body:JSON.stringify({date, category_id:catId, item_name:name, qty, unit, price, note}) });
                            const j = await r.json();
                            if(j.status === 'success') {
                                success++;
                                log.innerHTML += `<span class="text-green-400">> [${processed}/${total}] ✓ ${escHtml(name)} (${qty} ${unit})</span><br>`;
                                if(['ya','yes','1'].includes(directOut.toLowerCase())) await fetch('api.php?action=add_transaction', { method: 'POST', body: JSON.stringify({ procurement_id: j.id, date, qty, note: "Import Auto: "+note }) });
                            } else {
                                fail++;
                                errReason = j.msg || 'Server error';
                                log.innerHTML += `<span class="text-red-400">> [${processed}/${total}] ✗ ${escHtml(name)} — ${escHtml(errReason)}</span><br>`;
                                errorRows.push({ row: processed, excelRow: processed + 1, name: name || code, reason: errReason });
                            }
                        } catch(e) {
                            fail++;
                            errReason = 'Network error: ' + e.message;
                            log.innerHTML += `<span class="text-red-400">> [${processed}/${total}] ✗ ${escHtml(name)} — ${escHtml(errReason)}</span><br>`;
                            errorRows.push({ row: processed, excelRow: processed + 1, name: name || code, reason: errReason });
                        }
                    } else {
                        fail++;
                        if(!errReason) errReason = 'Kategori tidak ditemukan untuk kode: ' + code;
                        log.innerHTML += `<span class="text-red-400">> [${processed}/${total}] ✗ ${escHtml(name || code)} — ${escHtml(errReason)}</span><br>`;
                        errorRows.push({ row: processed, excelRow: processed + 1, name: name || code, reason: errReason });
                    }
                } else {
                    // Logic Keluar
                    const [name, reqQty, dateRaw, keperluan, catatan] = [String(row[0]).trim(), parseFloat(row[1])||0, row[2], row[3]||'-', (row[4]||'').trim()];
                    const date = formatExcelDate(dateRaw);
                    const note = catatan ? keperluan + ' (' + catatan + ')' : keperluan;
                    let candidates = importContext.mapping[name] ? [db.procurements.find(p=>p.id==importContext.mapping[name])] : db.procurements.filter(p=>p.item_name.toLowerCase()===name.toLowerCase());
                    if(candidates.length && candidates[0]) {
                        try {
                            const r = await fetch('api.php?action=add_transaction', { method:'POST', body:JSON.stringify({procurement_id: candidates[0].id, date, qty: reqQty, note}) });
                            const j = await r.json();
                            if(j.status === 'success') {
                                success++;
                                log.innerHTML += `<span class="text-green-400">> [${processed}/${total}] ✓ ${escHtml(name)} (${reqQty})</span><br>`;
                            } else {
                                fail++;
                                const errReason = j.msg || 'Server error';
                                log.innerHTML += `<span class="text-red-400">> [${processed}/${total}] ✗ ${escHtml(name)} — ${escHtml(errReason)}</span><br>`;
                                errorRows.push({ row: processed, excelRow: processed + 1, name, reason: errReason });
                            }
                        } catch(e) {
                            fail++;
                            const errReason = 'Network error: ' + e.message;
                            log.innerHTML += `<span class="text-red-400">> [${processed}/${total}] ✗ ${escHtml(name)} — ${escHtml(errReason)}</span><br>`;
                            errorRows.push({ row: processed, excelRow: processed + 1, name, reason: errReason });
                        }
                    } else {
                        fail++;
                        const errReason = 'Barang tidak ditemukan di stok';
                        log.innerHTML += `<span class="text-red-400">> [${processed}/${total}] ✗ ${escHtml(name)} — ${errReason}</span><br>`;
                        errorRows.push({ row: processed, excelRow: processed + 1, name, reason: errReason });
                    }
                }
                log.scrollTop = log.scrollHeight;
            }

            // Final summary in log
            log.innerHTML += `<br><span class="text-yellow-300">═══════════════════════════════════</span><br>`;
            log.innerHTML += `<span class="text-white font-bold">> HASIL IMPORT: </span><span class="text-green-400">Sukses ${success}</span> | <span class="text-red-400">Gagal ${fail}</span> dari ${total} baris<br>`;
            if(errorRows.length > 0) {
                log.innerHTML += `<span class="text-yellow-300">> Scroll ke bawah untuk melihat ringkasan error...</span><br>`;
            }

            // Show visual error summary panel if there are failures
            if(errorRows.length > 0) {
                let summaryHtml = `
                <div class="bg-red-50 border-2 border-red-300 rounded-xl overflow-hidden shadow-lg fade-in">
                    <div class="bg-red-600 text-white px-5 py-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-xmark text-xl"></i>
                            <div>
                                <span class="font-bold text-lg">${errorRows.length} Baris Gagal Di-import</span>
                                <p class="text-red-200 text-xs mt-0.5">Perbaiki baris berikut di file Excel, lalu import ulang</p>
                            </div>
                        </div>
                        <span class="text-xs bg-red-800 px-3 py-1.5 rounded-lg font-bold">Baris Excel = No. baris di file</span>
                    </div>
                    <div class="overflow-x-auto max-h-80 overflow-y-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-red-100 text-red-800 text-xs uppercase sticky top-0 z-10">
                                <tr>
                                    <th class="p-3 text-left w-12">No</th>
                                    <th class="p-3 text-center w-24"><i class="fa-solid fa-file-excel mr-1"></i>Baris Excel</th>
                                    <th class="p-3 text-left">Nama / Kode Barang</th>
                                    <th class="p-3 text-left">Alasan Gagal</th>
                                </tr>
                            </thead>
                            <tbody>`;

                errorRows.forEach((err, i) => {
                    summaryHtml += `
                    <tr class="border-b border-red-200 hover:bg-red-100 transition ${i % 2 === 0 ? 'bg-white' : 'bg-red-50/50'}">
                        <td class="p-3 text-gray-400 text-xs font-bold">${i+1}</td>
                        <td class="p-3 text-center"><span class="inline-flex items-center justify-center bg-red-600 text-white font-bold text-xs w-8 h-8 rounded-full">${err.excelRow}</span></td>
                        <td class="p-3 font-bold text-gray-800">${escHtml(err.name)}</td>
                        <td class="p-3"><span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-semibold">${escHtml(err.reason)}</span></td>
                    </tr>`;
                });

                summaryHtml += `</tbody></table></div>
                    <div class="px-5 py-3 bg-red-100 text-xs text-red-700 flex items-center gap-2 border-t border-red-200">
                        <i class="fa-solid fa-lightbulb text-amber-500"></i>
                        <span><strong>Tips:</strong> "Baris Excel" menunjukkan nomor baris di file Excel (baris 1 = header). Perbaiki data di baris tersebut, lalu upload ulang.</span>
                    </div>
                </div>`;

                const summaryDiv = document.createElement('div');
                summaryDiv.id = 'errorSummaryPanel';
                summaryDiv.className = 'max-w-4xl mx-auto mt-4';
                summaryDiv.innerHTML = summaryHtml;
                document.getElementById('logArea').after(summaryDiv);
            }

            showToast(`Selesai! Sukses: ${success}, Gagal: ${fail}`, success > 0 ? 'success' : 'error');
            loadMeta();
        }
    </script>
</body>
</html>