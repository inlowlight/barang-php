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

            <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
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
    <div id="approvalModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50 p-4 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col transform transition-all scale-100">
            <div class="p-5 border-b flex justify-between items-center bg-gray-50 rounded-t-xl">
                <div>
                    <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                        <span class="bg-blue-100 text-blue-600 px-2 py-0.5 rounded text-xs">ID <span id="modalId"></span></span>
                        Detail Permintaan
                    </h3>
                    <p class="text-xs text-gray-500 mt-1" id="modalUser">-</p>
                </div>
                <button onclick="closeModal()" class="bg-white text-black border-2 border-black shadow-[3px_3px_0_#111] px-3 py-2 transition"><i class="fa-solid fa-times text-xl"></i></button>
            </div>
            
            <div class="flex-1 overflow-y-auto p-0">
                <table class="w-full text-sm border-collapse">
                    <thead class="bg-gray-100 text-gray-600 text-xs uppercase sticky top-0 z-10 shadow-sm">
                        <tr>
                            <th class="p-3 text-left border-b w-1/3">Nama Barang</th>
                            <th class="p-3 text-center border-b w-24 bg-blue-50 text-blue-800">Permintaan</th>
                            <th class="p-3 text-center border-b w-24 bg-green-50 text-green-800">Stok Tersedia</th>
                            <th class="p-3 text-center border-b w-32">Keputusan</th>
                            <th class="p-3 text-center border-b w-24">Jml Disetujui</th>
                        </tr>
                    </thead>
                    <tbody id="modalItems" class="divide-y divide-gray-100"></tbody>
                </table>
                
                <div class="p-5 bg-gray-50 border-t mt-auto">
                    <label class="block text-xs font-bold text-gray-500 mb-2">Catatan </label>
                    <textarea id="adminNote" class="w-full border-gray-300 rounded-lg p-3 text-sm focus:ring-blue-500 border bg-white shadow-sm" placeholder="Contoh: Barang diambil di gudang A..."></textarea>
                </div>
            </div>

            <div class="p-5 border-t bg-white rounded-b-xl flex justify-end gap-3" id="modalActions">
                <button onclick="closeModal()" class="px-5 py-2.5 bg-gray-100 border border-gray-200 rounded-lg text-gray-600 font-bold hover:bg-gray-200 transition">Batal</button>
                <button onclick="processRequest()" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 shadow-lg flex items-center gap-2 transition transform active:scale-95">
                    <i class="fa-solid fa-check-circle"></i> Proses
                </button>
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
                    `<button onclick="printPDF(${r.id})" class="text-red-500 hover:text-white hover:bg-red-600 font-bold text-xs border border-red-200 hover:border-red-600 px-3 py-1.5 rounded-lg transition shadow-sm ml-2 flex items-center gap-1">
                        <i class="fa-solid fa-file-pdf"></i> PDF
                     </button>
                     <button onclick="printThermal(${r.id})" class="text-purple-500 hover:text-white hover:bg-purple-600 font-bold text-xs border border-purple-200 hover:border-purple-600 px-3 py-1.5 rounded-lg transition shadow-sm ml-2 flex items-center gap-1">
                        <i class="fa-solid fa-receipt"></i> Struk
                     </button>` : '';

                return `
                <tr class="hover:bg-blue-50/50 border-b last:border-0 transition group">
                    <td class="p-4 text-gray-600 font-medium">${r.request_date}</td>
                    <td class="p-4 font-bold text-gray-800">${r.user_name}</td>
                    <td class="p-4 text-center"><span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase border ${badge}">${r.status}</span></td>
                    <td class="p-4 text-center flex justify-center">
                        <button onclick="openDetail(${r.id}, '${r.user_name}', '${r.status}')" class="text-blue-600 hover:text-white hover:bg-blue-600 font-bold text-xs border border-blue-200 hover:border-blue-600 px-3 py-1.5 rounded-lg transition shadow-sm">
                            ${viewMode === 'pending' ? '<i class="fa-solid fa-gavel mr-1"></i> Review' : '<i class="fa-solid fa-eye mr-1"></i> Detail'}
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
                const stockStyle = currentStock < parseFloat(item.qty_req) ? 'text-red-600 font-bold bg-red-50' : 'text-green-600 font-bold';
                const stockWarning = currentStock < parseFloat(item.qty_req) ? '<i class="fa-solid fa-circle-exclamation text-[10px] ml-1" title="Stok Kurang!"></i>' : '';

                return `
                <tr class="border-b last:border-0 hover:bg-gray-50 transition">
                    <td class="p-3 align-middle">
                        <div class="font-bold text-gray-700 text-sm">${item.item_name}</div>
                        <div class="text-[10px] text-gray-400">${item.category_name || 'Umum'}</div>
                    </td>
                    <td class="p-3 text-center align-middle font-bold bg-blue-50/30 text-blue-800">${parseFloat(item.qty_req)} ${item.unit}</td>
                    <td class="p-3 text-center align-middle ${stockStyle} bg-gray-50">${currentStock} ${item.unit} ${stockWarning}</td>
                    <td class="p-3 text-center align-middle">
                        ${isReadOnly ? 
                            `<span class="text-xs font-bold uppercase px-2 py-1 rounded ${item.status==='approved'?'bg-green-100 text-green-700':(item.status==='rejected'?'bg-red-100 text-red-700':'bg-orange-100 text-orange-700')}">${item.status}</span>` :
                            `<select onchange="updateItemStatus(${index}, this.value)" class="border border-gray-300 rounded-lg p-1.5 text-xs w-full bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                                <option value="approved" selected>Setuju</option>
                                <option value="rejected">Tolak</option>
                            </select>`
                        }
                    </td>
                    <td class="p-3 text-center align-middle">
                        ${isReadOnly ? 
                            `<span class="font-bold text-gray-800">${parseFloat(item.qty_approved)}</span>` :
                            `<input type="number" id="qty_${index}" value="${parseFloat(item.qty_req)}" max="${currentStock}" min="0" class="w-full text-center border border-gray-300 rounded-lg p-1.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none transition" onchange="validateQty(${index}, ${currentStock})">`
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
            if(val > maxStock) { alert('Jumlah melebihi stok tersedia!'); input.classList.add('border-red-500', 'text-red-600'); } 
            else input.classList.remove('border-red-500', 'text-red-600');
        }

        async function processRequest() {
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

            if(!confirm('Proses keputusan ini?')) return;

            try {
                const res = await fetch('api.php?action=process_request', { method: 'POST', body: JSON.stringify(payload) });
                const json = await res.json();
                if(json.status === 'success') { alert('Berhasil diproses!'); closeModal(); loadData(); } else alert('Gagal: ' + json.msg);
            } catch(e) { alert('Error Server'); }
        }

        function closeModal() { document.getElementById('approvalModal').classList.add('hidden'); document.getElementById('approvalModal').classList.remove('flex'); }

        // --- FUNGSI CETAK PDF SIMPLE (REVISI V3) ---
        async function printPDF(reqId) {
            try {
                // 1. Ambil Detail Data
                const reqHeader = db.requests.find(r => r.id == reqId);
                const res = await fetch(`api.php?action=get_request_detail&id=${reqId}`);
                const items = await res.json();

                if(!reqHeader || items.length === 0) return alert("Data tidak ditemukan");

                const { jsPDF } = window.jspdf;
                const doc = new jsPDF('p', 'mm', 'a4'); // Portrait A4

                // --- JUDUL ---
                doc.setFont("helvetica", "bold");
                doc.setFontSize(16);
                doc.text("SURAT PERMINTAAN BARANG", 105, 20, null, null, "center");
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
                    '' // Keterangan Kosong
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

                // Save PDF
                doc.save(`Bukti_Keluar_${reqId}.pdf`);

            } catch(e) {
                console.error(e);
                alert("Gagal membuat PDF");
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

                if(!reqHeader || items.length === 0) return alert("Data tidak ditemukan");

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
                    y += 5;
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
                
                // Save PDF
                doc.save(`Struk_Permintaan_${reqId}.pdf`);

            } catch(e) {
                console.error(e);
                alert("Gagal membuat struk thermal");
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
