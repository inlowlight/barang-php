<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Barang Keluar</title>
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
                    <h1 class="text-xl md:text-2xl font-bold text-gray-900">Rekap Barang Keluar</h1>
                    <p class="text-xs md:text-sm text-gray-500">Daftar barang yang telah dikeluarkan berdasarkan permintaan.</p>
                </div>
            </div>
            
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <!-- Filter Tahun -->
                <div class="flex items-center bg-white border border-gray-300 rounded-lg px-3 py-1 shadow-sm">
                    <span class="text-sm text-gray-600 mr-2">Tahun:</span>
                    <select id="yearFilter" onchange="renderTable()" class="text-sm font-bold text-blue-600 outline-none cursor-pointer py-1 bg-transparent">
                    </select>
                </div>

                <!-- Filter Bulan -->
                <div class="flex items-center bg-white border border-gray-300 rounded-lg px-3 py-1 shadow-sm">
                    <span class="text-sm text-gray-600 mr-2">Bulan:</span>
                    <select id="monthFilter" onchange="renderTable()" class="text-sm font-bold text-blue-600 outline-none cursor-pointer py-1 bg-transparent">
                        <option value="">Semua</option>
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>

                <!-- Filter Pencarian -->
                <div class="flex items-center bg-white border border-gray-300 rounded-lg px-3 py-1 shadow-sm flex-1 md:flex-none">
                    <i class="fa-solid fa-search text-gray-400 mr-2"></i>
                    <input type="text" id="searchFilter" onkeyup="renderTable()" placeholder="Cari peminta/barang..." class="text-sm outline-none py-1 bg-transparent w-full md:w-40">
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

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="rounded-xl shadow-lg p-5 text-black bg-sky-200 border-2 border-black">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs uppercase font-black tracking-wider">Total Transaksi</p>
                        <p class="text-3xl font-black text-black" id="statTotalTrans">-</p>
                    </div>
                    <div class="bg-white p-3 rounded-lg border-2 border-black shadow-[3px_3px_0_#111]">
                        <i class="fa-solid fa-receipt text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="rounded-xl shadow-lg p-5 text-black bg-amber-200 border-2 border-black">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs uppercase font-black tracking-wider">Jumlah Peminta</p>
                        <p class="text-3xl font-black text-black" id="statTotalPeminta">-</p>
                    </div>
                    <div class="bg-white p-3 rounded-lg border-2 border-black shadow-[3px_3px_0_#111]">
                        <i class="fa-solid fa-users text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="rounded-xl shadow-lg p-5 text-black bg-pink-200 border-2 border-black">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs uppercase font-black tracking-wider">Total Item Keluar</p>
                        <p class="text-3xl font-black text-black" id="statTotalItem">-</p>
                    </div>
                    <div class="bg-white p-3 rounded-lg border-2 border-black shadow-[3px_3px_0_#111]">
                        <i class="fa-solid fa-boxes-stacked text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table id="reportTable" class="w-full text-sm text-left border-collapse">
                    <thead class="bg-gray-800 text-white uppercase tracking-wider text-xs">
                        <tr>
                            <th class="p-4 border-b border-gray-700 w-10">No</th>
                            <th class="p-4 border-b border-gray-700 cursor-pointer hover:bg-gray-700 transition select-none" onclick="toggleSort('date')">
                                <div class="flex items-center gap-2">
                                    Tanggal
                                    <span id="sort-icon-date" class="text-yellow-400"><i class="fa-solid fa-sort-down"></i></span>
                                </div>
                            </th>
                            <th class="p-4 border-b border-gray-700 cursor-pointer hover:bg-gray-700 transition select-none" onclick="toggleSort('peminta')">
                                <div class="flex items-center gap-2">
                                    Nama Peminta
                                    <span id="sort-icon-peminta" class="text-gray-500"><i class="fa-solid fa-sort"></i></span>
                                </div>
                            </th>
                            <th class="p-4 border-b border-gray-700 cursor-pointer hover:bg-gray-700 transition select-none" onclick="toggleSort('barang')">
                                <div class="flex items-center gap-2">
                                    Barang yang Diminta
                                    <span id="sort-icon-barang" class="text-gray-500"><i class="fa-solid fa-sort"></i></span>
                                </div>
                            </th>
                            <th class="p-4 border-b border-gray-700 text-center">Qty</th>
                            <th class="p-4 border-b border-gray-700 text-center">Satuan</th>
                        </tr>
                    </thead>
                    <tbody id="table-body" class="divide-y divide-gray-200">
                        <tr><td class="p-6 text-center text-gray-500" colspan="6">Memuat Data...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        let db = { procurements: [], transactions: [], categories: [] };
        const currYear = new Date().getFullYear();
        const currMonth = new Date().getMonth() + 1;
        const yearSelect = document.getElementById('yearFilter');
        const monthSelect = document.getElementById('monthFilter');
        
        // Sorting state
        let sortColumn = 'date';  // default sort by date
        let sortDirection = 'desc'; // default descending (newest first)
        
        // Populate year filter
        for(let y = currYear; y >= 2020; y--) { yearSelect.add(new Option(y, y)); }
        // Set current month as default
        monthSelect.value = currMonth;
        
        function toggleSort(column) {
            if(sortColumn === column) {
                // Toggle direction if same column
                sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                // New column, default to ascending (except date which defaults to desc)
                sortColumn = column;
                sortDirection = column === 'date' ? 'desc' : 'asc';
            }
            updateSortIcons();
            renderTable();
        }
        
        function updateSortIcons() {
            const columns = ['date', 'peminta', 'barang'];
            columns.forEach(col => {
                const icon = document.getElementById(`sort-icon-${col}`);
                if(col === sortColumn) {
                    icon.className = 'text-yellow-400';
                    icon.innerHTML = sortDirection === 'asc' 
                        ? '<i class="fa-solid fa-sort-up"></i>' 
                        : '<i class="fa-solid fa-sort-down"></i>';
                } else {
                    icon.className = 'text-gray-500';
                    icon.innerHTML = '<i class="fa-solid fa-sort"></i>';
                }
            });
        }

        const formatTanggal = (dateStr) => {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateStr).toLocaleDateString('id-ID', options);
        };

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

        function renderTable() {
            const tbody = document.getElementById('table-body');
            const selectedYear = parseInt(yearSelect.value);
            const selectedMonth = monthSelect.value ? parseInt(monthSelect.value) : null;
            const searchQuery = document.getElementById('searchFilter').value.toLowerCase();

            // Filter: only barang pakai habis (5.1.02.01)
            const pakaiHabisIds = new Set(db.categories.filter(c => c.code && c.code.startsWith('5.1.02.01')).map(c => String(c.id)));
            
            // Filter transactions by year, month, and category
            let filtered = db.transactions.filter(t => {
                const proc = db.procurements.find(p => p.id == t.procurement_id);
                if (!proc || !pakaiHabisIds.has(String(proc.category_id))) return false;
                const date = new Date(t.date);
                const yearMatch = date.getFullYear() === selectedYear;
                const monthMatch = selectedMonth ? (date.getMonth() + 1) === selectedMonth : true;
                return yearMatch && monthMatch;
            });

            // Exclude entries with "import auto" or "langsung pakai" in nama peminta
            filtered = filtered.filter(t => {
                const peminta = (t.note || '').toLowerCase();
                return !peminta.includes('import auto') && !peminta.includes('langsung pakai');
            });

            // Apply search filter
            if(searchQuery) {
                filtered = filtered.filter(t => {
                    const proc = db.procurements.find(p => p.id == t.procurement_id);
                    const itemName = proc ? proc.item_name.toLowerCase() : '';
                    const peminta = (t.note || '').toLowerCase();
                    return itemName.includes(searchQuery) || peminta.includes(searchQuery);
                });
            }

            // Apply sorting based on current sort state
            filtered.sort((a, b) => {
                let valA, valB;
                
                if(sortColumn === 'date') {
                    valA = new Date(a.date);
                    valB = new Date(b.date);
                } else if(sortColumn === 'peminta') {
                    valA = (a.note || '').toLowerCase();
                    valB = (b.note || '').toLowerCase();
                } else if(sortColumn === 'barang') {
                    const procA = db.procurements.find(p => p.id == a.procurement_id);
                    const procB = db.procurements.find(p => p.id == b.procurement_id);
                    valA = (procA ? procA.item_name : '').toLowerCase();
                    valB = (procB ? procB.item_name : '').toLowerCase();
                }
                
                if(sortColumn === 'date') {
                    return sortDirection === 'asc' ? valA - valB : valB - valA;
                } else {
                    if(valA < valB) return sortDirection === 'asc' ? -1 : 1;
                    if(valA > valB) return sortDirection === 'asc' ? 1 : -1;
                    return 0;
                }
            });

            // Update stats
            const uniquePeminta = [...new Set(filtered.map(t => t.note).filter(n => n))];
            document.getElementById('statTotalTrans').textContent = filtered.length;
            document.getElementById('statTotalPeminta').textContent = uniquePeminta.length;
            document.getElementById('statTotalItem').textContent = filtered.reduce((sum, t) => sum + t.qty, 0).toFixed(2);

            if(filtered.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="p-10 text-center text-gray-400 italic">Tidak ada data barang keluar untuk periode ini.</td></tr>';
                return;
            }

            let rowsHtml = '';
            filtered.forEach((t, index) => {
                const proc = db.procurements.find(p => p.id == t.procurement_id);
                const itemName = proc ? proc.item_name : '-';
                const unit = proc ? proc.unit : '-';
                const peminta = t.note || '-';

                rowsHtml += `
                <tr class="hover:bg-blue-50/50 transition group">
                    <td class="p-4 text-center text-gray-500">${index + 1}</td>
                    <td class="p-4 text-gray-600">
                        <div class="flex items-center gap-2">
                            <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs font-bold">${formatTanggal(t.date)}</span>
                        </div>
                    </td>
                    <td class="p-4 font-bold text-gray-800">
                        <div class="flex items-center gap-2">
                            <span class="bg-orange-100 text-orange-600 p-1.5 rounded-lg">
                                <i class="fa-solid fa-user text-xs"></i>
                            </span>
                            ${peminta}
                        </div>
                    </td>
                    <td class="p-4 text-gray-700">${itemName}</td>
                    <td class="p-4 text-center font-bold text-red-600 bg-red-50 rounded">${t.qty}</td>
                    <td class="p-4 text-center text-gray-600">${unit}</td>
                </tr>`;
            });

            tbody.innerHTML = rowsHtml;
        }

        function exportExcel() {
            const year = yearSelect.value;
            const monthName = monthSelect.value ? monthSelect.options[monthSelect.selectedIndex].text : 'Semua';
            const table = document.getElementById("reportTable");
            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.table_to_sheet(table, { raw: true });
            
            const border = { top:{style:'thin',color:{rgb:'D1D5DB'}}, bottom:{style:'thin',color:{rgb:'D1D5DB'}}, left:{style:'thin',color:{rgb:'D1D5DB'}}, right:{style:'thin',color:{rgb:'D1D5DB'}} };
            const borderBold = { top:{style:'medium',color:{rgb:'1F2937'}}, bottom:{style:'medium',color:{rgb:'1F2937'}}, left:{style:'medium',color:{rgb:'1F2937'}}, right:{style:'medium',color:{rgb:'1F2937'}} };
            const sHeader = { font:{bold:true,color:{rgb:'FFFFFF'},sz:10}, fill:{fgColor:{rgb:'1F2937'}}, alignment:{horizontal:'center',vertical:'center',wrapText:true}, border:borderBold };
            const sCell = { font:{sz:9,color:{rgb:'374151'}}, alignment:{vertical:'center'}, border };
            const sCellCenter = { font:{sz:9,color:{rgb:'374151'}}, alignment:{vertical:'center',horizontal:'center'}, border };
            const sCellBold = { font:{bold:true,sz:9,color:{rgb:'1F2937'}}, alignment:{vertical:'center'}, border };

            const COLS = 6;
            const ws2 = {};
            const merges = [];
            let R = 0;
            function setCell(r,c,v,s,t){ ws2[XLSX.utils.encode_cell({r,c})] = {v,t:t||'s',s:s||{}}; }

            setCell(R,0,'REKAP BARANG KELUAR',{font:{bold:true,sz:14,color:{rgb:'1F2937'}},alignment:{horizontal:'center',vertical:'center'}});
            merges.push({s:{r:R,c:0},e:{r:R,c:COLS-1}});
            R++;
            setCell(R,0,`Periode: ${monthName} ${year}`,{font:{sz:10,color:{rgb:'6B7280'}},alignment:{horizontal:'center',vertical:'center'}});
            merges.push({s:{r:R,c:0},e:{r:R,c:COLS-1}});
            R+=2;

            const origRange = XLSX.utils.decode_range(ws['!ref']);
            for(let oR = origRange.s.r; oR <= origRange.e.r; oR++) {
                for(let C = origRange.s.c; C <= origRange.e.c; C++) {
                    const src = ws[XLSX.utils.encode_cell({r:oR,c:C})];
                    if(!src) continue;
                    const val = src.v; let style = sCell; let type = src.t || 's';
                    const sv = val ? String(val) : '';

                    // No column
                    if(C === 0 && oR > 0) { const n = parseFloat(sv); if(!isNaN(n)){ setCell(R,C,n,sCellCenter,'n'); continue; } }
                    // Qty column (4)
                    if(C === 4 && oR > 0) { const n = parseFloat(sv); if(!isNaN(n)){ setCell(R,C,n,sCellCenter,'n'); continue; } }

                    if(oR === 0) { style = sHeader; }
                    else if(C === 2) { style = sCellBold; } // Nama Peminta
                    else if(C === 5) { style = sCellCenter; } // Satuan
                    
                    setCell(R,C,val,style,type);
                }
                R++;
            }

            ws2['!ref'] = XLSX.utils.encode_range({s:{r:0,c:0},e:{r:R,c:COLS-1}});
            ws2['!merges'] = merges;
            ws2['!cols'] = [{wch:5},{wch:22},{wch:28},{wch:38},{wch:10},{wch:10}];
            ws2['!rows'] = []; ws2['!rows'][0]={hpt:28}; ws2['!rows'][1]={hpt:18}; ws2['!rows'][3]={hpt:22};
            
            XLSX.utils.book_append_sheet(wb, ws2, "Rekap Barang Keluar");
            XLSX.writeFile(wb, `Rekap_Barang_Keluar_${monthName}_${year}.xlsx`);
        }

        function exportPDF() { 
            const { jsPDF } = window.jspdf; 
            const doc = new jsPDF('landscape'); 
            
            const monthName = monthSelect.value ? monthSelect.options[monthSelect.selectedIndex].text : 'Semua Bulan';
            
            // Title
            doc.setFontSize(16);
            doc.setFont(undefined, 'bold');
            doc.text('Rekap Barang Keluar', 14, 15);
            doc.setFontSize(11);
            doc.setFont(undefined, 'normal');
            doc.text(`Periode: ${monthName} ${yearSelect.value}`, 14, 22);
            
            doc.autoTable({ 
                html: '#reportTable', 
                startY: 28, 
                theme: 'grid',
                styles: {
                    fontSize: 9,
                    cellPadding: 3,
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
                    0: { halign: 'center', cellWidth: 12 },
                    1: { cellWidth: 45 },
                    2: { cellWidth: 50 },
                    3: { cellWidth: 80 },
                    4: { halign: 'center', cellWidth: 20 },
                    5: { halign: 'center', cellWidth: 20 }
                }
            }); 
            
            doc.save(`Rekap_Barang_Keluar_${monthName}_${yearSelect.value}.pdf`); 
        }

        loadData();

        // Keyboard shortcut: "/" to focus search
        document.addEventListener('keydown', function(e) {
            if (e.key === '/' && !['INPUT','TEXTAREA','SELECT'].includes(document.activeElement.tagName)) {
                e.preventDefault();
                document.getElementById('searchFilter').focus();
            }
        });
    </script>
</body>
</html>
