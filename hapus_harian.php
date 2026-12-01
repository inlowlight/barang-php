<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Data Harian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .fade-in { animation: fadeIn 0.3s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .shake { animation: shake 0.4s; }
        @keyframes shake { 0%,100%{transform:translateX(0)} 25%{transform:translateX(-6px)} 75%{transform:translateX(6px)} }
        .row-hover:hover { background: #fef2f2; }
        .cb-row:checked ~ .row-label { text-decoration: line-through; color: #9ca3af; }
    </style>
</head>
<body class="flex bg-gray-50 font-sans text-gray-800 h-screen overflow-hidden">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 h-full overflow-y-auto">
        <header class="bg-white shadow-sm p-4 sticky top-0 z-20 border-b">
            <div class="flex justify-between items-center gap-4 max-w-6xl mx-auto">
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()" class="md:hidden text-gray-600"><i class="fa-solid fa-bars text-xl"></i></button>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800"><i class="fa-solid fa-calendar-xmark text-red-500 mr-2"></i>Hapus Data Harian</h1>
                        <p class="text-xs text-gray-500">Hapus data masuk/keluar berdasarkan tanggal input (created_at)</p>
                    </div>
                </div>
            </div>
        </header>

        <div class="p-6 md:p-8 max-w-6xl mx-auto">

            <!-- FILTER CARD -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 mb-6 fade-in">
                <div class="flex flex-col md:flex-row gap-4 items-end">
                    <div class="flex-1">
                        <label class="block text-sm font-bold text-gray-700 mb-2"><i class="fa-solid fa-database mr-1 text-blue-500"></i> Jenis Data</label>
                        <select id="dataType" onchange="resetResults()" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 ring-blue-200 outline-none bg-white">
                            <option value="procurements">📦 Barang Masuk (Procurements)</option>
                            <option value="transactions">📤 Barang Keluar (Transactions)</option>
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-bold text-gray-700 mb-2"><i class="fa-solid fa-calendar mr-1 text-green-500"></i> Tanggal Input (created_at)</label>
                        <input type="date" id="filterDate" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 ring-blue-200 outline-none">
                    </div>
                    <div>
                        <button onclick="loadData()" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-lg shadow transition flex items-center gap-2">
                            <i class="fa-solid fa-magnifying-glass"></i> Tampilkan
                        </button>
                    </div>
                </div>
                <div class="mt-3 p-3 bg-amber-50 border border-amber-200 rounded-lg text-xs text-amber-800">
                    <i class="fa-solid fa-circle-info mr-1"></i> 
                    <strong>Catatan:</strong> Fitur ini menampilkan data berdasarkan tanggal <strong>created_at</strong> (kapan data tersebut di-input ke sistem), bukan tanggal transaksi. Cocok untuk membatalkan import Excel yang salah.
                </div>
            </div>

            <!-- RESULTS AREA -->
            <div id="resultArea" class="hidden fade-in">
                <!-- Stats Bar -->
                <div class="bg-white rounded-xl shadow border border-gray-100 p-4 mb-4 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex items-center gap-4 flex-wrap">
                        <span class="flex items-center gap-1.5 text-sm font-bold text-gray-700">
                            <i class="fa-solid fa-list text-blue-500"></i> Total: <span id="totalCount" class="text-blue-600">0</span>
                        </span>
                        <span class="flex items-center gap-1.5 text-sm font-bold text-gray-700">
                            <i class="fa-solid fa-check-double text-green-500"></i> Dipilih: <span id="selectedCount" class="text-green-600">0</span>
                        </span>
                    </div>
                    <div class="flex items-center gap-3">
                        <button onclick="toggleAll(true)" class="bg-blue-100 text-blue-700 px-4 py-2 rounded-lg text-xs font-bold hover:bg-blue-200 transition flex items-center gap-1">
                            <i class="fa-solid fa-check-double"></i> Check All
                        </button>
                        <button onclick="toggleAll(false)" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-xs font-bold hover:bg-gray-200 transition flex items-center gap-1">
                            <i class="fa-solid fa-square"></i> Uncheck All
                        </button>
                        <button onclick="confirmDelete()" id="btnDelete" disabled class="bg-red-600 hover:bg-red-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white px-5 py-2 rounded-lg text-sm font-bold shadow transition flex items-center gap-2">
                            <i class="fa-solid fa-trash-can"></i> Hapus Terpilih (<span id="deleteCountBtn">0</span>)
                        </button>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto max-h-[60vh] overflow-y-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-800 text-white text-xs uppercase sticky top-0 z-10">
                                <tr id="tableHead"></tr>
                            </thead>
                            <tbody id="tableBody"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Empty State -->
                <div id="emptyState" class="hidden text-center py-16">
                    <i class="fa-solid fa-inbox text-gray-300 text-6xl mb-4"></i>
                    <p class="text-gray-400 font-bold text-lg">Tidak ada data ditemukan</p>
                    <p class="text-gray-400 text-sm">Coba pilih tanggal lain atau jenis data yang berbeda.</p>
                </div>
            </div>

            <!-- INITIAL STATE -->
            <div id="initialState" class="text-center py-20 fade-in">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-red-50 rounded-full mb-6">
                    <i class="fa-solid fa-calendar-xmark text-red-400 text-4xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-600 mb-2">Hapus Data Harian</h3>
                <p class="text-gray-400 max-w-md mx-auto">Pilih jenis data dan tanggal input, lalu klik <strong>Tampilkan</strong> untuk melihat data yang bisa dihapus.</p>
            </div>
        </div>
    </main>

    <!-- CONFIRM DELETE MODAL -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-60 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all scale-95" id="deleteModalContent">
            <div class="p-6 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-4">
                    <i class="fa-solid fa-triangle-exclamation text-red-500 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Konfirmasi Hapus Data</h3>
                <p class="text-gray-500 text-sm mb-1">Anda akan menghapus <strong id="modalDeleteCount" class="text-red-600">0</strong> data.</p>
                <p class="text-gray-500 text-sm mb-4">Data yang dihapus <strong class="text-red-600">TIDAK BISA</strong> dikembalikan!</p>
                
                <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-6 text-left">
                    <p class="text-xs font-bold text-red-700 mb-1"><i class="fa-solid fa-shield-halved mr-1"></i> Verifikasi Keamanan</p>
                    <p class="text-xs text-red-600 mb-2">Ketik <strong>HAPUS</strong> untuk mengkonfirmasi:</p>
                    <input type="text" id="confirmInput" class="w-full border border-red-300 rounded p-2 text-sm text-center font-bold uppercase focus:ring-2 ring-red-200 outline-none" placeholder="Ketik HAPUS di sini..." autocomplete="off">
                </div>

                <div class="flex gap-3">
                    <button onclick="closeDeleteModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3 rounded-xl transition">Batal</button>
                    <button onclick="executeDelete()" id="btnConfirmDelete" disabled class="flex-1 bg-red-600 hover:bg-red-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-bold py-3 rounded-xl transition flex justify-center items-center gap-2">
                        <i class="fa-solid fa-trash-can"></i> Hapus Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- PROGRESS MODAL -->
    <div id="progressModal" class="fixed inset-0 bg-black bg-opacity-60 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
            <div class="text-center mb-4">
                <i class="fa-solid fa-spinner fa-spin text-red-500 text-3xl mb-3"></i>
                <h3 class="text-lg font-bold text-gray-900">Menghapus Data...</h3>
                <p class="text-sm text-gray-500">Mohon tunggu, jangan tutup halaman ini.</p>
            </div>
            <div class="mb-3">
                <div class="flex justify-between text-xs font-bold text-gray-600 mb-1">
                    <span>Progress</span>
                    <span id="progressText">0/0</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div id="progressBar" class="bg-red-500 h-3 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
            </div>
            <div class="bg-gray-900 text-green-400 p-3 rounded-lg font-mono text-xs h-32 overflow-y-auto" id="deleteLog"></div>
        </div>
    </div>

    <script>
        let currentData = [];
        
        document.addEventListener('DOMContentLoaded', () => {
            // Set default date to today
            document.getElementById('filterDate').value = new Date().toISOString().split('T')[0];
            
            // Enable confirm button only when user types HAPUS
            document.getElementById('confirmInput').addEventListener('input', (e) => {
                document.getElementById('btnConfirmDelete').disabled = e.target.value.toUpperCase() !== 'HAPUS';
            });
        });

        function resetResults() {
            document.getElementById('resultArea').classList.add('hidden');
            document.getElementById('initialState').classList.remove('hidden');
            currentData = [];
        }

        async function loadData() {
            const type = document.getElementById('dataType').value;
            const date = document.getElementById('filterDate').value;
            
            if(!date) {
                showToast('Pilih tanggal terlebih dahulu!', 'error');
                return;
            }

            try {
                const res = await fetch(`api.php?action=get_data_by_created_date&type=${type}&date=${date}`);
                const json = await res.json();
                
                if(json.status === 'error') {
                    showToast(json.msg, 'error');
                    return;
                }

                currentData = json.data || [];
                document.getElementById('initialState').classList.add('hidden');
                document.getElementById('resultArea').classList.remove('hidden');

                if(currentData.length === 0) {
                    document.getElementById('emptyState').classList.remove('hidden');
                    document.querySelector('.bg-white.rounded-xl.shadow-lg.border.overflow-hidden').classList.add('hidden');
                } else {
                    document.getElementById('emptyState').classList.add('hidden');
                    document.querySelector('.bg-white.rounded-xl.shadow-lg.border.overflow-hidden').classList.remove('hidden');
                }
                
                document.getElementById('totalCount').innerText = currentData.length;
                renderTable(type);
                updateSelectedCount();
            } catch(e) {
                showToast('Gagal memuat data: ' + e.message, 'error');
            }
        }

        function renderTable(type) {
            const thead = document.getElementById('tableHead');
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = '';

            if(type === 'procurements') {
                thead.innerHTML = '<th class="p-3 w-10"><input type="checkbox" id="checkAll" onchange="toggleAll(this.checked)" class="w-4 h-4 rounded"></th><th class="p-3">#</th><th class="p-3">Kode Rek.</th><th class="p-3">Nama Barang</th><th class="p-3 text-right">Qty</th><th class="p-3">Satuan</th><th class="p-3 text-right">Harga</th><th class="p-3">Tgl Transaksi</th><th class="p-3">Keterangan</th><th class="p-3">Created At</th>';
                
                currentData.forEach((item, idx) => {
                    const harga = new Intl.NumberFormat('id-ID').format(item.price || 0);
                    const tr = document.createElement('tr');
                    tr.className = 'border-b row-hover transition-colors cursor-pointer';
                    tr.onclick = (e) => { if(e.target.type !== 'checkbox') toggleRow(item.id); };
                    tr.innerHTML = `
                        <td class="p-3"><input type="checkbox" class="row-cb w-4 h-4 rounded text-red-600 focus:ring-red-500" data-id="${item.id}" onchange="updateSelectedCount()"></td>
                        <td class="p-3 text-gray-400 text-xs">${idx+1}</td>
                        <td class="p-3 font-mono text-xs text-gray-600">${escHtml(item.category_code || '-')}</td>
                        <td class="p-3 font-bold text-gray-800">${escHtml(item.item_name)}</td>
                        <td class="p-3 text-right font-bold">${parseFloat(item.qty).toLocaleString('id-ID')}</td>
                        <td class="p-3 text-gray-600">${escHtml(item.unit || '-')}</td>
                        <td class="p-3 text-right text-gray-600">${harga}</td>
                        <td class="p-3 text-gray-600">${item.date || '-'}</td>
                        <td class="p-3 text-gray-500 text-xs truncate max-w-[150px]">${escHtml(item.note || '-')}</td>
                        <td class="p-3 text-xs text-gray-400">${formatTimestamp(item.created_at)}</td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                thead.innerHTML = '<th class="p-3 w-10"><input type="checkbox" id="checkAll" onchange="toggleAll(this.checked)" class="w-4 h-4 rounded"></th><th class="p-3">#</th><th class="p-3">Nama Barang (Induk)</th><th class="p-3 text-right">Qty Keluar</th><th class="p-3">Tgl Transaksi</th><th class="p-3">Catatan</th><th class="p-3">Created At</th>';
                
                currentData.forEach((item, idx) => {
                    const tr = document.createElement('tr');
                    tr.className = 'border-b row-hover transition-colors cursor-pointer';
                    tr.onclick = (e) => { if(e.target.type !== 'checkbox') toggleRow(item.id); };
                    tr.innerHTML = `
                        <td class="p-3"><input type="checkbox" class="row-cb w-4 h-4 rounded text-red-600 focus:ring-red-500" data-id="${item.id}" onchange="updateSelectedCount()"></td>
                        <td class="p-3 text-gray-400 text-xs">${idx+1}</td>
                        <td class="p-3 font-bold text-gray-800">${escHtml(item.item_name || 'ID:'+item.procurement_id)}</td>
                        <td class="p-3 text-right font-bold text-red-600">${parseFloat(item.qty).toLocaleString('id-ID')}</td>
                        <td class="p-3 text-gray-600">${item.date || '-'}</td>
                        <td class="p-3 text-gray-500 text-xs truncate max-w-[200px]">${escHtml(item.note || '-')}</td>
                        <td class="p-3 text-xs text-gray-400">${formatTimestamp(item.created_at)}</td>
                    `;
                    tbody.appendChild(tr);
                });
            }
        }

        function toggleRow(id) {
            const cb = document.querySelector(`.row-cb[data-id="${id}"]`);
            if(cb) { cb.checked = !cb.checked; updateSelectedCount(); }
        }

        function toggleAll(checked) {
            document.querySelectorAll('.row-cb').forEach(cb => cb.checked = checked);
            const checkAll = document.getElementById('checkAll');
            if(checkAll) checkAll.checked = checked;
            updateSelectedCount();
        }

        function updateSelectedCount() {
            const selected = document.querySelectorAll('.row-cb:checked').length;
            const total = document.querySelectorAll('.row-cb').length;
            document.getElementById('selectedCount').innerText = selected;
            document.getElementById('deleteCountBtn').innerText = selected;
            document.getElementById('btnDelete').disabled = selected === 0;
            
            // Sync "check all" checkbox
            const checkAll = document.getElementById('checkAll');
            if(checkAll) {
                checkAll.checked = selected === total && total > 0;
                checkAll.indeterminate = selected > 0 && selected < total;
            }
        }

        function confirmDelete() {
            const selected = document.querySelectorAll('.row-cb:checked').length;
            if(selected === 0) return;
            
            document.getElementById('modalDeleteCount').innerText = selected;
            document.getElementById('confirmInput').value = '';
            document.getElementById('btnConfirmDelete').disabled = true;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
            
            setTimeout(() => document.getElementById('confirmInput').focus(), 200);
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
        }

        async function executeDelete() {
            closeDeleteModal();
            
            const type = document.getElementById('dataType').value;
            const selectedIds = [...document.querySelectorAll('.row-cb:checked')].map(cb => parseInt(cb.dataset.id));
            
            if(selectedIds.length === 0) return;
            
            // Show progress modal
            const progressModal = document.getElementById('progressModal');
            progressModal.classList.remove('hidden');
            progressModal.classList.add('flex');
            
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');
            const deleteLog = document.getElementById('deleteLog');
            deleteLog.innerHTML = `> Memulai penghapusan ${selectedIds.length} data...<br>`;
            
            let success = 0, fail = 0;
            
            for(let i = 0; i < selectedIds.length; i++) {
                const id = selectedIds[i];
                const percent = Math.round(((i+1) / selectedIds.length) * 100);
                progressText.innerText = `${i+1}/${selectedIds.length} (${percent}%)`;
                progressBar.style.width = `${percent}%`;
                
                try {
                    const action = type === 'procurements' ? 'delete_procurement_force' : 'delete_transaction';
                    const res = await fetch(`api.php?action=${action}`, {
                        method: 'POST',
                        body: JSON.stringify({ id: id })
                    });
                    const json = await res.json();
                    if(json.status === 'success') {
                        success++;
                        deleteLog.innerHTML += `> [OK] ID ${id} dihapus${json.related ? ' (+'+json.related+' transaksi terkait)' : ''}<br>`;
                    } else {
                        fail++;
                        deleteLog.innerHTML += `> <span class="text-red-400">[GAGAL] ID ${id}: ${json.msg || 'Error'}</span><br>`;
                    }
                } catch(e) {
                    fail++;
                    deleteLog.innerHTML += `> <span class="text-red-400">[ERROR] ID ${id}: ${e.message}</span><br>`;
                }
                deleteLog.scrollTop = deleteLog.scrollHeight;
            }
            
            deleteLog.innerHTML += `<br>=== SELESAI === Sukses: ${success}, Gagal: ${fail}<br>`;
            
            setTimeout(() => {
                progressModal.classList.add('hidden');
                progressModal.classList.remove('flex');
                showToast(`Selesai! ${success} data berhasil dihapus${fail > 0 ? ', '+fail+' gagal' : ''}.`, success > 0 ? 'success' : 'error');
                loadData(); // Reload
            }, 1500);
        }

        function escHtml(str) { const d = document.createElement('div'); d.textContent = str; return d.innerHTML; }
        
        function formatTimestamp(ts) {
            if(!ts) return '-';
            const d = new Date(ts);
            return d.toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
        }
    </script>
</body>
</html>
