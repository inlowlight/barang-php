<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Library PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>
    <style>
        #approvalModal table thead,
        #approvalModal table thead th {
            background: #111 !important;
            color: #fff !important;
        }
    </style>
</head>
<body class="flex bg-gray-50 font-sans text-gray-800 h-screen overflow-hidden">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 flex flex-col h-full overflow-hidden relative">
        <!-- Header -->
        <header class="bg-white shadow-sm p-4 z-20 border-b flex justify-between items-center sticky top-0">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="md:hidden text-gray-600"><i class="fa-solid fa-bars text-xl"></i></button>
                <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <span class="bg-red-100 text-red-600 p-2 rounded-lg"><i class="fa-solid fa-user-check"></i></span>
                    Persetujuan Permintaan
                </h1>
            </div>
        </header>

        <!-- Tabs & Content -->
        <div class="flex-1 overflow-y-auto p-4 md:p-6">
            <!-- Tabs -->
            <div class="flex space-x-1 bg-gray-200 p-1 rounded-lg w-fit mb-6">
                <button onclick="filterStatus('pending')" id="tab-pending" class="px-4 py-2 rounded-md text-sm font-bold transition bg-white text-gray-800 shadow-sm">Menunggu (Pending)</button>
                <button onclick="filterStatus('history')" id="tab-history" class="px-4 py-2 rounded-md text-sm font-bold transition text-gray-500 hover:text-gray-700">Riwayat Proses</button>
            </div>

            <div class="bg-white rounded-xl shadow border border-gray-100 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs border-b">
                        <tr>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Pemohon</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="requestTable" class="divide-y divide-gray-100">
                        <tr><td colspan="4" class="p-8 text-center text-gray-400">Memuat data...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Approval -->
    <div id="approvalModal" class="fixed inset-0 bg-black/55 hidden flex items-center justify-center z-50 p-4 backdrop-blur-sm">
        <div class="bg-white rounded-[18px] shadow-[8px_8px_0_#111] border-2 border-black w-full max-w-5xl max-h-[90vh] flex flex-col transform transition-all scale-100 overflow-hidden">
            <div class="p-5 border-b-2 border-black flex justify-between items-center bg-sky-200">
                <div>
                    <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                        <span class="bg-white text-black border-2 border-black shadow-[3px_3px_0_#111] px-2 py-0.5 rounded-lg text-xs">ID <span id="modalId"></span></span>
                        Detail Permintaan
                    </h3>
                    <p class="text-xs text-black font-black mt-2" id="modalUser">-</p>
                </div>
                <button onclick="closeModal()" class="bg-white text-black border-2 border-black shadow-[3px_3px_0_#111] px-3 py-2 transition"><i class="fa-solid fa-times text-xl"></i></button>
            </div>
            
            <div class="flex-1 overflow-auto p-0">
                <table class="w-full text-sm border-collapse">
                    <thead class="bg-black text-white text-xs uppercase sticky top-0 z-10 shadow-sm">
                        <tr>
                            <th class="p-3 text-left border-b-2 border-black w-1/3">Nama Barang</th>
                            <th class="p-3 text-center border-b-2 border-black w-24">Permintaan</th>
                            <th class="p-3 text-center border-b-2 border-black w-24">Stok Tersedia</th>
                            <th class="p-3 text-center border-b-2 border-black w-32">Keputusan</th>
                            <th class="p-3 text-center border-b-2 border-black w-24">Jml Disetujui</th>
                        </tr>
                    </thead>
                    <tbody id="modalItems" class="divide-y divide-gray-100"></tbody>
                </table>
                
                <div class="p-5 bg-lime-100 border-t-2 border-black mt-auto">
                    <label class="block text-xs font-black text-black uppercase tracking-wider mb-2">Catatan Admin</label>
                    <textarea id="adminNote" class="w-full border-gray-300 rounded-lg p-3 text-sm focus:ring-blue-500 border bg-white shadow-sm" placeholder="Contoh: Barang diambil di Gudang..."></textarea>
                </div>
            </div>

            <div class="p-5 border-t-2 border-black bg-white flex justify-end gap-3" id="modalActions">
                <button onclick="closeModal()" class="px-5 py-2.5 bg-white border-2 border-black shadow-[4px_4px_0_#111] rounded-lg text-black font-black hover:bg-gray-100 transition">Batal</button>
                <button onclick="processRequest()" class="px-5 py-2.5 bg-lime-200 text-black border-2 border-black shadow-[4px_4px_0_#111] rounded-lg font-black hover:bg-lime-300 flex items-center gap-2 transition transform active:scale-95">
                    <i class="fa-solid fa-check-circle"></i> Proses
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Notifikasi -->
    <div id="notificationModal" class="fixed inset-0 bg-black/55 hidden flex items-center justify-center z-[60] p-4 backdrop-blur-sm transition-opacity duration-300 opacity-0">
        <div class="bg-white rounded-[18px] shadow-[7px_7px_0_#111] border-2 border-black w-full max-w-sm flex flex-col transform scale-95 transition-transform duration-300 overflow-hidden" id="notifContent">
            <div class="p-6 text-center">
                <div id="notifIcon" class="mb-4 text-4xl text-blue-500 animate-bounce">
                    <i class="fa-solid fa-circle-info"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2" id="notifTitle">Informasi</h3>
                <p class="text-sm text-gray-600 mb-6" id="notifMessage">Pesan notifikasi disini.</p>
                <button onclick="closeNotification()" class="w-full py-2.5 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition shadow-md">
                    OK
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi -->
    <div id="confirmationModal" class="fixed inset-0 bg-black/55 hidden flex items-center justify-center z-[70] p-4 backdrop-blur-sm transition-opacity duration-300 opacity-0">
        <div class="bg-white rounded-[18px] shadow-[7px_7px_0_#111] border-2 border-black w-full max-w-sm flex flex-col transform scale-95 transition-transform duration-300 overflow-hidden" id="confirmContent">
            <div class="p-6 text-center">
                <div class="mb-4 text-4xl text-yellow-500 animate-bounce">
                    <i class="fa-solid fa-circle-question"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Konfirmasi</h3>
                <p class="text-sm text-gray-600 mb-6" id="confirmMessage">Yakin?</p>
                <div class="flex gap-3 justify-center">
                    <button onclick="closeConfirmation()" class="px-5 py-2.5 bg-gray-100 border border-gray-200 rounded-lg text-gray-600 font-bold hover:bg-gray-200 transition">
                        Batal
                    </button>
                    <button id="confirmYesBtn" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition shadow-lg">
                        Ya
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Global Data
        let db = { requests: [], transactions: [], procurements: [] };
        let currentItems = [];
        let currentReqId = null;
        let viewMode = 'pending';

        document.addEventListener('DOMContentLoaded', loadData);

        async function loadData() {
            try {
                // Fetch All Data untuk perhitungan stok realtime
                const res = await fetch('api.php?action=get_all');
                const data = await res.json();
                
                db.requests = data.requests || [];
                db.transactions = data.transactions || [];
                db.procurements = data.procurements || []; 
                
                renderTable();
            } catch(e) { console.error(e); }
        }

        function calculateStock(procurementId) {
            const proc = db.procurements.find(p => p.id == procurementId);
            if(!proc) return 0;
            const totalOut = db.transactions.filter(t => t.procurement_id == procurementId).reduce((sum, t) => sum + parseFloat(t.qty), 0);
            return parseFloat(proc.qty) - totalOut;
        }

        function filterStatus(mode) {
            viewMode = mode;
            const activeClass = "px-4 py-2 rounded-md text-sm font-bold transition bg-white text-gray-800 shadow-sm";
            const inactiveClass = "px-4 py-2 rounded-md text-sm font-bold transition text-gray-500 hover:text-gray-700";
            
            document.getElementById('tab-pending').className = mode === 'pending' ? activeClass : inactiveClass;
            document.getElementById('tab-history').className = mode === 'history' ? activeClass : inactiveClass;
            
            renderTable();
        }

        function renderTable() {
            const tbody = document.getElementById('requestTable');
            const filtered = db.requests.filter(r => viewMode === 'pending' ? r.status === 'pending' : r.status !== 'pending');
            
            if(filtered.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="p-8 text-center text-gray-400 italic">Tidak ada data permintaan.</td></tr>';
                return;
            }

            tbody.innerHTML = filtered.map(r => {
                let badge = '';
                if(r.status === 'pending') badge = 'bg-orange-100 text-orange-600 border-orange-200';
                else if(r.status === 'approved') badge = 'bg-green-100 text-green-600 border-green-200';
                else if(r.status === 'rejected') badge = 'bg-red-100 text-red-600 border-red-200';
                else badge = 'bg-blue-100 text-blue-600 border-blue-200'; // partial

                // Tombol PDF dan Thermal hanya muncul di History
                const pdfButton = (viewMode === 'history') ? 
                    `<button onclick="printPDF(${r.id})" class="bg-rose-200 text-black font-black text-xs border-2 border-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] px-2 py-1.5 md:px-3 md:py-1.5 rounded-lg transition ml-1 md:ml-2 flex items-center gap-1">
                        <i class="fa-solid fa-file-pdf"></i> <span class="hidden md:inline">PDF</span>
                     </button>
                     <button onclick="printThermal(${r.id})" class="bg-amber-200 text-black font-black text-xs border-2 border-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] px-2 py-1.5 md:px-3 md:py-1.5 rounded-lg transition ml-1 md:ml-2 flex items-center gap-1">
                        <i class="fa-solid fa-receipt"></i> <span class="hidden md:inline">Struk</span>
                     </button>` : '';

                return `
                <tr class="hover:bg-blue-50/50 border-b last:border-0 transition group">
                    <td class="p-4 text-gray-600 font-medium">${r.request_date}</td>
                    <td class="p-4 font-bold text-gray-800">${r.user_name}</td>
                    <td class="p-4 text-center"><span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase border ${badge}">${r.status}</span></td>
                    <td class="p-4 text-center flex justify-center whitespace-nowrap">
                        <button onclick="openDetail(${r.id}, '${r.user_name}', '${r.status}')" class="bg-sky-200 text-black font-black text-xs border-2 border-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] px-2 py-1.5 md:px-3 md:py-1.5 rounded-lg transition flex items-center gap-1">
                            ${viewMode === 'pending' ? '<i class="fa-solid fa-gavel"></i> <span class="hidden md:inline">Review</span>' : '<i class="fa-solid fa-eye"></i> <span class="hidden md:inline">Detail</span>'}
                        </button>
                        ${pdfButton}
                    </td>
                </tr>
            `}).join('');
        }

        async function openDetail(id, user, status) {
            currentReqId = id;
            document.getElementById('modalId').innerText = "#" + id;
            document.getElementById('modalUser').innerText = "Pemohon: " + user;
            
            const modal = document.getElementById('approvalModal');
            modal.classList.remove('hidden'); modal.classList.add('flex');
            
            document.getElementById('modalItems').innerHTML = '<tr><td colspan="5" class="p-6 text-center text-gray-400"><i class="fa-solid fa-circle-notch fa-spin text-2xl"></i><br>Memuat detail item...</td></tr>';
            
            try {
                const res = await fetch(`api.php?action=get_request_detail&id=${id}`);
                const items = await res.json();
                currentItems = items;
                renderModalItems(items, status);
            } catch(e) { document.getElementById('modalItems').innerHTML = '<tr><td colspan="5" class="p-4 text-center text-red-500">Gagal memuat data.</td></tr>'; }

            const actions = document.getElementById('modalActions');
            const note = document.getElementById('adminNote');
            
            if(status !== 'pending') {
                actions.classList.add('hidden');
                note.disabled = true;
                const reqData = db.requests.find(r => r.id == id);
                note.value = reqData ? (reqData.admin_note || '-') : ''; 
                note.classList.add('bg-gray-100');
            } else {
                actions.classList.remove('hidden');
                note.disabled = false;
                note.value = '';
                note.classList.remove('bg-gray-100');
            }
        }

        function renderModalItems(items, status) {
            const tbody = document.getElementById('modalItems');
            const isReadOnly = status !== 'pending';

            tbody.innerHTML = items.map((item, index) => {
                const currentStock = calculateStock(item.procurement_id);
                const stockStyle = currentStock < parseFloat(item.qty_req) ? 'text-black font-black bg-rose-100' : 'text-black font-black bg-lime-100';
                const stockWarning = currentStock < parseFloat(item.qty_req) ? '<i class="fa-solid fa-circle-exclamation text-[10px] ml-1" title="Stok Kurang!"></i>' : '';

                return `
                <tr class="border-b-2 border-black last:border-b-0 hover:bg-lime-50 transition">
                    <td class="p-3 align-middle">
                        <div class="font-black text-black text-sm">${item.item_name}</div>
                        <div class="text-[10px] font-bold text-neutral-600">${item.category_name || 'Umum'}</div>
                        ${item.note ? `<div class="text-[11px] text-black font-bold bg-sky-100 border-2 border-black rounded-lg px-2 py-1 mt-2"><i class="fa-solid fa-message text-[9px] mr-1"></i>${item.note}</div>` : ''}
                    </td>
                    <td class="p-3 text-center align-middle font-black bg-sky-100 text-black">${parseFloat(item.qty_req)} ${item.unit}</td>
                    <td class="p-3 text-center align-middle ${stockStyle}">${currentStock} ${item.unit} ${stockWarning}</td>
                    <td class="p-3 text-center align-middle">
                        ${isReadOnly ? 
                            `<span class="text-xs font-black uppercase px-2 py-1 rounded-lg border-2 border-black ${item.status==='approved'?'bg-lime-200 text-black':(item.status==='rejected'?'bg-rose-200 text-black':'bg-amber-200 text-black')}">${item.status}</span>` :
                            `<select onchange="updateItemStatus(${index}, this.value)" class="border-2 border-black rounded-lg p-1.5 text-xs w-full bg-white shadow-[2px_2px_0_#111] outline-none font-black">
                                <option value="approved" selected>Setuju</option>
                                <option value="rejected">Tolak</option>
                            </select>`
                        }
                    </td>
                    <td class="p-3 text-center align-middle">
                        ${isReadOnly ? 
                            `<span class="font-black text-black">${parseFloat(item.qty_approved)}</span>` :
                            `<input type="number" id="qty_${index}" value="${parseFloat(item.qty_req)}" max="${currentStock}" min="0" class="w-full text-center border-2 border-black rounded-lg p-1.5 text-sm outline-none transition shadow-[2px_2px_0_#111] font-black" onchange="validateQty(${index}, ${currentStock})">`
                        }
                    </td>
                </tr>
            `}).join('');
        }

        function updateItemStatus(index, val) {
            const input = document.getElementById(`qty_${index}`);
            if(val === 'rejected') {
                input.setAttribute('data-prev', input.value); 
                input.value = 0; input.disabled = true; input.classList.add('bg-gray-100', 'text-gray-400');
            } else {
                const prev = input.getAttribute('data-prev');
                input.value = prev || parseFloat(currentItems[index].qty_req);
                input.disabled = false; input.classList.remove('bg-gray-100', 'text-gray-400');
            }
        }

        function validateQty(index, maxStock) {
            const input = document.getElementById(`qty_${index}`);
            let val = parseFloat(input.value);
            if(val < 0) input.value = 0;
            if(val > maxStock) { showNotification('Jumlah melebihi stok tersedia!', 'error'); input.classList.add('border-red-500', 'text-red-600'); }  
            else input.classList.remove('border-red-500', 'text-red-600');
        }

        function processRequest() {
            const note = document.getElementById('adminNote').value;
            const payload = {
                request_id: currentReqId,
                admin_note: note,
                items: currentItems.map((item, index) => {
                    const statusSelect = document.querySelectorAll('#modalItems select')[index];
                    const qtyInput = document.getElementById(`qty_${index}`);
                    return {
                        id: item.id, procurement_id: item.procurement_id,
                        status: statusSelect.value, qty_approved: parseFloat(qtyInput.value) || 0
                    };
                })
            };

            showConfirmation('Proses?', async () => {
                try {
                    const res = await fetch('api.php?action=process_request', { method: 'POST', body: JSON.stringify(payload) });
                    const json = await res.json();
                    if(json.status === 'success') { 
                        showNotification('Berhasil diproses!', 'success'); 
                        closeModal(); 
                        loadData(); 
                    } else showNotification('Gagal: ' + json.msg, 'error');
                } catch(e) { showNotification('Error Server', 'error'); }
            });
        }

        function closeModal() { document.getElementById('approvalModal').classList.add('hidden'); document.getElementById('approvalModal').classList.remove('flex'); }

        // --- FUNGSI NOTIFIKASI CUSTOM ---
        function showNotification(msg, type='info') {
            const modal = document.getElementById('notificationModal');
            const content = document.getElementById('notifContent');
            const icon = document.getElementById('notifIcon');
            const title = document.getElementById('notifTitle');
            const message = document.getElementById('notifMessage');
            const btn = modal.querySelector('button');

            // Reset classes
            modal.classList.remove('hidden');
            // Trigger reflow for transition
            void modal.offsetWidth; 
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
            content.classList.add('scale-100');

            message.innerText = msg;
            
            if(type === 'success') {
                icon.innerHTML = '<i class="fa-solid fa-circle-check"></i>';
                icon.className = 'mb-4 text-4xl text-green-500 animate-bounce';
                title.innerText = 'Berhasil!';
                btn.className = 'w-full py-2.5 bg-lime-200 text-black border-2 border-black shadow-[4px_4px_0_#111] rounded-lg font-black transition';
            } else if(type === 'error') {
                icon.innerHTML = '<i class="fa-solid fa-circle-xmark"></i>';
                icon.className = 'mb-4 text-4xl text-red-500 animate-pulse';
                title.innerText = 'Oops, Gagal!';
                btn.className = 'w-full py-2.5 bg-rose-200 text-black border-2 border-black shadow-[4px_4px_0_#111] rounded-lg font-black transition';
            } else {
                icon.innerHTML = '<i class="fa-solid fa-circle-info"></i>';
                icon.className = 'mb-4 text-4xl text-blue-500 animate-bounce';
                title.innerText = 'Informasi';
                btn.className = 'w-full py-2.5 bg-sky-200 text-black border-2 border-black shadow-[4px_4px_0_#111] rounded-lg font-black transition';
            }
        }

        function closeNotification() {
            const modal = document.getElementById('notificationModal');
            const content = document.getElementById('notifContent');
            
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // --- FUNGSI KONFIRMASI CUSTOM ---
        function showConfirmation(msg, callback) {
            const modal = document.getElementById('confirmationModal');
            const content = document.getElementById('confirmContent');
            const message = document.getElementById('confirmMessage');
            const yesBtn = document.getElementById('confirmYesBtn');

            modal.classList.remove('hidden');
            void modal.offsetWidth; 
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
            content.classList.add('scale-100');

            message.innerText = msg;
            
            // Unbind previous event to prevent stacking
            yesBtn.onclick = null;
            yesBtn.onclick = () => {
                closeConfirmation();
                if(callback) callback();
            };
        }

        function closeConfirmation() {
            const modal = document.getElementById('confirmationModal');
            const content = document.getElementById('confirmContent');
            
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // --- FUNGSI CETAK PDF SIMPLE (REVISI V3) ---
        async function printPDF(reqId) {
            try {
                // 1. Ambil Detail Data
                const reqHeader = db.requests.find(r => r.id == reqId);
                const res = await fetch(`api.php?action=get_request_detail&id=${reqId}`);
                const items = await res.json();

                if(!reqHeader || items.length === 0) return showNotification("Data tidak ditemukan", "error");

                const { jsPDF } = window.jspdf;
                const doc = new jsPDF('p', 'mm', 'a4'); // Portrait A4

                // --- JUDUL ---
                doc.setFont("helvetica", "bold");
                doc.setFontSize(16);
                doc.text("LEMBAR PERMINTAAN BARANG", 105, 20, null, null, "center");
                doc.setLineWidth(0.5);
                doc.line(15, 25, 195, 25); // Garis bawah judul

                // --- INFO (Tanpa Tanggal di sini) ---
                doc.setFontSize(10);
                doc.setFont("helvetica", "normal");
                
                doc.text("Pemohon", 15, 35); doc.text(`: ${reqHeader.user_name}`, 45, 35);
                doc.text("Catatan", 15, 40); doc.text(`: ${reqHeader.admin_note || '-'}`, 45, 40);

                // --- TABEL DATA ---
                const tableData = items.map((item) => [
                    item.item_name,
                    `${parseFloat(item.qty_approved)} ${item.unit}`,
                    item.note || '' // Keterangan dari item.note
                ]);

                doc.autoTable({
                    startY: 50,
                    head: [['NAMA BARANG', 'BANYAKNYA', 'KETERANGAN']],
                    body: tableData,
                    theme: 'plain', // Style polos
                    styles: { 
                        fontSize: 10, 
                        cellPadding: 3, 
                        lineColor: [0, 0, 0], // Border hitam
                        lineWidth: 0.1,
                        font: "helvetica",
                        textColor: [0, 0, 0]
                    },
                    headStyles: { 
                        fillColor: [255, 255, 255], 
                        textColor: [0, 0, 0], 
                        fontStyle: 'bold', 
                        halign: 'center' 
                    },
                    columnStyles: {
                        0: { halign: 'left', cellWidth: 80 },
                        1: { halign: 'center', cellWidth: 40 },
                        2: { halign: 'center' }
                    }
                });

                // --- TANDA TANGAN (TANPA TITIK-TITIK) ---
                const finalY = doc.lastAutoTable.finalY + 15;
                
                // Kanan Atas: Tanggal
                doc.text(`Trenggalek, ${formatTanggalIndo(reqHeader.request_date)}`, 170, finalY, null, null, "center");

                // Header Tanda Tangan
                doc.text("Mengetahui,", 40, finalY + 5, null, null, "center");
                doc.text("Yang Menerima,", 170, finalY + 5, null, null, "center");

                // Nama Penanda Tangan (Jarak untuk tanda tangan)
                const signSpace = 30; // Jarak vertikal
                
                // Kiri (Petugas)
                doc.text("MISRAN", 40, finalY + 5 + signSpace, null, null, "center");
                doc.text("NIP. 19660309 198903 1 008", 40, finalY + 10 + signSpace, null, null, "center");
                
                // Kanan (Pemohon)
                doc.text(reqHeader.user_name, 170, finalY + 5 + signSpace, null, null, "center");

                // Preview PDF di tab baru
                window.open(doc.output('bloburl'), '_blank');

            } catch(e) {
                console.error(e);
                showNotification("Gagal membuat PDF", "error");
            }
        }

        function formatTanggalIndo(dateStr) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateStr).toLocaleDateString('id-ID', options);
        }

        // --- FUNGSI CETAK THERMAL / STRUK ---
        async function printThermal(reqId) {
            try {
                // 1. Ambil Detail Data
                const reqHeader = db.requests.find(r => r.id == reqId);
                const res = await fetch(`api.php?action=get_request_detail&id=${reqId}`);
                const items = await res.json();

                if(!reqHeader || items.length === 0) return showNotification("Data tidak ditemukan", "error");

                const { jsPDF } = window.jspdf;
                // Ukuran thermal 58mm width, panjang dinamis (estimasi)
                const pageWidth = 58; // mm
                const margin = 3;
                const contentWidth = pageWidth - (margin * 2);
                
                // Hitung tinggi dinamis berdasar jumlah item
                const headerHeight = 45;
                const itemHeight = items.length * 10;
                const footerHeight = 40;
                const totalHeight = headerHeight + itemHeight + footerHeight;
                
                const doc = new jsPDF({
                    orientation: 'portrait',
                    unit: 'mm',
                    format: [pageWidth, totalHeight]
                });

                let y = margin;
                const fontSize = 7;
                const smallFont = 6;
                const boldFont = 8;

                // === HEADER ===
                doc.setFont("helvetica", "bold");
                doc.setFontSize(boldFont + 1);
                doc.text("BUKTI PERMINTAAN BARANG", pageWidth / 2, y + 4, { align: 'center' });
                
                y += 8;
                doc.setFontSize(smallFont);
                doc.setFont("helvetica", "normal");
                doc.text("================================", pageWidth / 2, y, { align: 'center' });
                
                y += 5;
                doc.setFontSize(fontSize);
                doc.text(`No.    : #${reqId}`, margin, y);
                y += 4;
                doc.text(`Tgl    : ${formatTanggalPendek(reqHeader.request_date)}`, margin, y);
                y += 4;
                doc.text(`Pemohon: ${reqHeader.user_name}`, margin, y);
                y += 4;
                const statusText = reqHeader.status === 'approved' ? 'DISETUJUI' : (reqHeader.status === 'rejected' ? 'DITOLAK' : reqHeader.status.toUpperCase());
                doc.text(`Status : ${statusText}`, margin, y);
                
                y += 5;
                doc.setFontSize(smallFont);
                doc.text("--------------------------------", pageWidth / 2, y, { align: 'center' });
                
                // === DAFTAR BARANG ===
                y += 5;
                doc.setFont("helvetica", "bold");
                doc.setFontSize(fontSize);
                doc.text("DAFTAR BARANG", pageWidth / 2, y, { align: 'center' });
                
                y += 4;
                doc.setFont("helvetica", "normal");
                doc.setFontSize(smallFont);
                doc.text("--------------------------------", pageWidth / 2, y, { align: 'center' });
                
                y += 4;
                items.forEach((item, idx) => {
                    const namaBarang = truncateText(item.item_name, 25);
                    const qty = `${parseFloat(item.qty_approved)} ${item.unit}`;
                    
                    doc.setFontSize(fontSize);
                    doc.text(`${idx + 1}. ${namaBarang}`, margin, y);
                    y += 3.5;
                    doc.setFontSize(smallFont);
                    doc.text(`   Qty: ${qty}`, margin, y);
                    
                    if(item.note) {
                        y += 3; 
                        doc.setFont("helvetica", "italic");
                        doc.text(`   Ket: ${truncateText(item.note, 30)}`, margin, y);
                        doc.setFont("helvetica", "normal");
                        y += 5;
                    } else {
                        y += 5;
                    }
                });
                
                // === FOOTER ===
                doc.setFontSize(smallFont);
                doc.text("--------------------------------", pageWidth / 2, y, { align: 'center' });
                
                y += 5;
                if(reqHeader.admin_note) {
                    doc.setFontSize(smallFont);
                    doc.text(`Catatan:`, margin, y);
                    y += 3;
                    const noteLines = doc.splitTextToSize(reqHeader.admin_note, contentWidth);
                    doc.text(noteLines, margin, y);
                    y += (noteLines.length * 3) + 2;
                }
                
                doc.setFontSize(smallFont);
                doc.text("--------------------------------", pageWidth / 2, y, { align: 'center' });
                y += 5;
                
                doc.setFont("helvetica", "bold");
                doc.setFontSize(smallFont);
                doc.text("Terima Kasih", pageWidth / 2, y, { align: 'center' });
                y += 3;
                doc.setFont("helvetica", "normal");
                doc.text(`Dicetak: ${getCurrentDateTime()}`, pageWidth / 2, y, { align: 'center' });
                
                // Preview PDF di tab baru
                window.open(doc.output('bloburl'), '_blank');

            } catch(e) {
                console.error(e);
                showNotification("Gagal membuat struk thermal", "error");
            }
        }

        function truncateText(text, maxLength) {
            if(text.length > maxLength) {
                return text.substring(0, maxLength - 2) + '..';
            }
            return text;
        }

        function formatTanggalPendek(dateStr) {
            const d = new Date(dateStr);
            const day = String(d.getDate()).padStart(2, '0');
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const year = d.getFullYear();
            return `${day}/${month}/${year}`;
        }

        function getCurrentDateTime() {
            const now = new Date();
            const day = String(now.getDate()).padStart(2, '0');
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const year = now.getFullYear();
            const hour = String(now.getHours()).padStart(2, '0');
            const min = String(now.getMinutes()).padStart(2, '0');
            return `${day}/${month}/${year} ${hour}:${min}`;
        }
    </script>
</body>
</html>
