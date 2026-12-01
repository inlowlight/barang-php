<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Persediaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>
</head>
<body class="flex bg-gray-50 font-sans text-gray-800 h-screen overflow-hidden">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 h-screen overflow-y-auto p-4 md:p-6 w-full">
        <header class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="md:hidden text-gray-600 hover:text-blue-600"><i class="fa-solid fa-bars text-2xl"></i></button>
                <div><h1 class="text-xl font-bold text-gray-900">Laporan Persediaan</h1><p class="text-sm text-gray-500">Mutasi Barang Pakai Habis.</p></div>
            </div>
            
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <div class="flex items-center bg-white border border-gray-300 rounded-lg px-3 py-1 shadow-sm flex-1 md:flex-none">
                    <span class="text-sm text-gray-600 mr-2">Tahun:</span>
                    <select id="yearFilter" onchange="loadData()" class="text-sm font-bold text-blue-600 outline-none cursor-pointer py-1 bg-transparent w-full">
                        <option value="<?=date('Y');?>"><?=date('Y');?></option>
                    </select>
                </div>
                <!-- Search -->
                <div class="flex items-center bg-white border border-gray-300 rounded-lg px-3 py-1 shadow-sm flex-1 md:flex-none">
                    <i class="fa-solid fa-search text-gray-400 mr-2"></i>
                    <input type="text" id="searchInput" onkeyup="loadData()" placeholder="Cari barang..." class="text-sm outline-none py-1 bg-transparent w-full md:w-40">
                    <kbd class="hidden md:inline-block ml-2 px-1.5 py-0.5 text-[10px] font-mono bg-gray-100 text-gray-400 border border-gray-200 rounded">/</kbd>
                </div>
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
                <table id="reportTable" class="w-full text-xs text-left border-collapse min-w-[1400px]">
                    <thead class="bg-gray-800 text-white uppercase tracking-wider text-center align-middle">
                        <tr>
                            <th rowspan="2" class="p-2 border border-gray-500 w-8">No</th><th rowspan="2" class="p-2 border border-gray-500 w-48">Uraian / Jenis Barang</th><th rowspan="2" class="p-2 border border-gray-500 w-16">Satuan</th>
                            <th colspan="3" class="p-2 border border-gray-500 bg-blue-900">Saldo Awal</th>
                            <th colspan="3" class="p-2 border border-gray-500 bg-green-900">Penambahan</th>
                            <th colspan="2" class="p-2 border border-gray-500 bg-red-900">Pengurangan</th>
                            <th colspan="3" class="p-2 border border-gray-500 bg-gray-700">Sisa Akhir</th>
                        </tr>
                        <tr>
                            <th class="p-2 border border-gray-500">Unit</th><th class="p-2 border border-gray-500">Harga</th><th class="p-2 border border-gray-500">Jml Harga</th>
                            <th class="p-2 border border-gray-500">Unit</th><th class="p-2 border border-gray-500">Harga</th><th class="p-2 border border-gray-500">Jml Harga</th>
                            <th class="p-2 border border-gray-500">Unit</th><th class="p-2 border border-gray-500">Jml Harga</th>
                            <th class="p-2 border border-gray-500 text-yellow-300">Unit</th><th class="p-2 border border-gray-500 text-yellow-300">Harga</th><th class="p-2 border border-gray-500 text-yellow-300">Jml Harga</th>
                        </tr>
                    </thead>
                    <tbody id="table-body" class="bg-white text-gray-700"></tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        const formatRupiah = (n) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n);
        const yearSelect = document.getElementById('yearFilter');
        for(let y = new Date().getFullYear(); y >= 2020; y--) { yearSelect.add(new Option(y, y)); }

        async function loadData() {
            try {
                const res = await fetch('api.php?action=get_all');
                const data = await res.json();
                renderTable(data);
            } catch(e) { console.error(e); }
        }

        function renderTable(data) {
            const selectedYear = parseInt(yearSelect.value);
            const tbody = document.getElementById('table-body');
            let rowsHtml = '';
            
            const categories = data.categories || [];
            const procurements = (data.procurements || []).map(p => ({...p, qty: parseFloat(p.qty), price: parseFloat(p.price), year: new Date(p.date).getFullYear()}));
            const transactions = (data.transactions || []).map(t => ({...t, qty: parseFloat(t.qty), year: new Date(t.date).getFullYear()}));

            let gTotalSisa = 0;

            categories.forEach(cat => {
                // FILTER: Hanya 5.1.02.01...
                if (cat.code && !cat.code.startsWith('5.1.02.01')) return;

                const catProcs = procurements.filter(p => p.category_id == cat.id);
                const searchQuery = (document.getElementById('searchInput').value || '').toLowerCase();
                let catRows = '';
                let itemNumber = 1;
                let subSisaVal = 0;

                catProcs.forEach(proc => {
                    if(searchQuery && !proc.item_name.toLowerCase().includes(searchQuery)) return;
                    const dateString = proc.date; const targetDate = `${selectedYear}-01-01`;
                    const transBefore = transactions.filter(t => t.procurement_id == proc.id && t.year < selectedYear);
                    const qtyOutBefore = transBefore.reduce((a,b) => a + b.qty, 0);
                    
                    let saldoAwalQty = 0;
                    if(proc.year < selectedYear) saldoAwalQty = proc.qty - qtyOutBefore;
                    else if (dateString === targetDate) saldoAwalQty = proc.qty;
                    if(saldoAwalQty < 0) saldoAwalQty = 0;
                    const saldoAwalVal = saldoAwalQty * proc.price;

                    let tambahQty = 0;
                    if(proc.year === selectedYear && dateString !== targetDate) tambahQty = proc.qty;
                    const tambahVal = tambahQty * proc.price;

                    const transCurrent = transactions.filter(t => t.procurement_id == proc.id && t.year == selectedYear);
                    const kurangQty = transCurrent.reduce((a,b) => a + b.qty, 0);
                    const kurangVal = kurangQty * proc.price;

                    const sisaQty = (saldoAwalQty + tambahQty) - kurangQty;
                    const sisaVal = sisaQty * proc.price;

                    if(saldoAwalQty > 0 || tambahQty > 0 || kurangQty > 0) {
                        subSisaVal += sisaVal;
                        catRows += `<tr class="border-b hover:bg-gray-50"><td class="p-2 border text-center text-gray-500">${itemNumber++}</td><td class="p-2 border font-medium">${proc.item_name}</td><td class="p-2 border text-center text-gray-600">${proc.unit}</td><td class="p-2 border text-center bg-blue-50">${saldoAwalQty>0?saldoAwalQty:'-'}</td><td class="p-2 border text-right text-gray-500 text-[10px]">${saldoAwalQty>0?formatRupiah(proc.price):'-'}</td><td class="p-2 border text-right bg-blue-50 text-blue-800">${saldoAwalQty>0?formatRupiah(saldoAwalVal):'-'}</td><td class="p-2 border text-center bg-green-50">${tambahQty>0?tambahQty:'-'}</td><td class="p-2 border text-right text-gray-500 text-[10px]">${tambahQty>0?formatRupiah(proc.price):'-'}</td><td class="p-2 border text-right bg-green-50 text-green-800">${tambahQty>0?formatRupiah(tambahVal):'-'}</td><td class="p-2 border text-center bg-red-50">${kurangQty>0?kurangQty:'-'}</td><td class="p-2 border text-right bg-red-50 text-red-800">${kurangQty>0?formatRupiah(kurangVal):'-'}</td><td class="p-2 border text-center bg-yellow-50 font-bold">${sisaQty>0?sisaQty:'-'}</td><td class="p-2 border text-right text-gray-500 text-[10px]">${sisaQty>0?formatRupiah(proc.price):'-'}</td><td class="p-2 border text-right bg-yellow-50 font-bold text-gray-800">${sisaQty>0?formatRupiah(sisaVal):'-'}</td></tr>`;
                    }
                });

                if(catRows !== '') {
                    gTotalSisa += subSisaVal;
                    rowsHtml += `<tr class="bg-gray-100 border-b border-gray-300"><td colspan="14" class="p-2 font-bold text-gray-800 uppercase pl-4 border-l-4 border-l-blue-600"><i class="fa-solid fa-folder mr-2 text-blue-500"></i> ${cat.name}</td></tr>` + catRows;
                    rowsHtml += `<tr class="bg-gray-200 font-bold text-xs"><td colspan="13" class="p-2 text-right">Subtotal Aset:</td><td class="p-2 text-right text-gray-800">${formatRupiah(subSisaVal)}</td></tr>`;
                }
            });

            if(rowsHtml !== '') {
                rowsHtml += `<tr class="bg-slate-800 text-white font-bold text-sm"><td colspan="13" class="p-3 text-right">GRAND TOTAL SISA ASET:</td><td class="p-3 text-right text-yellow-400">${formatRupiah(gTotalSisa)}</td></tr>`;
            } else { rowsHtml = '<tr><td colspan="14" class="p-10 text-center text-gray-400 italic">Tidak ada data.</td></tr>'; }
            tbody.innerHTML = rowsHtml;
        }
        async function exportExcel() {
            const year = parseInt(yearSelect.value);
            const res = await fetch('api.php?action=get_all');
            const data = await res.json();
            const categories = data.categories || [];
            const procurements = (data.procurements||[]).map(p=>({...p, qty:parseFloat(p.qty), price:parseFloat(p.price), year:new Date(p.date).getFullYear()}));
            const transactions = (data.transactions||[]).map(t=>({...t, qty:parseFloat(t.qty), year:new Date(t.date).getFullYear()}));

            const wb = XLSX.utils.book_new();
            const ws = {};
            const merges = [];
            const COLS = 14;
            let R = 0;
            function sc(r,c,v,s,t){ ws[XLSX.utils.encode_cell({r,c})]={v,t:t||'s',s:s||{}}; }

            const border = {top:{style:'thin',color:{rgb:'9CA3AF'}},bottom:{style:'thin',color:{rgb:'9CA3AF'}},left:{style:'thin',color:{rgb:'9CA3AF'}},right:{style:'thin',color:{rgb:'9CA3AF'}}};
            const bBold = {top:{style:'medium',color:{rgb:'1F2937'}},bottom:{style:'medium',color:{rgb:'1F2937'}},left:{style:'medium',color:{rgb:'1F2937'}},right:{style:'medium',color:{rgb:'1F2937'}}};
            const sH = {font:{bold:true,color:{rgb:'FFFFFF'},sz:10},fill:{fgColor:{rgb:'1F2937'}},alignment:{horizontal:'center',vertical:'center',wrapText:true},border:bBold};
            const sHBlue = {...sH, fill:{fgColor:{rgb:'1E3A8A'}}};
            const sHGreen = {...sH, fill:{fgColor:{rgb:'166534'}}};
            const sHRed = {...sH, fill:{fgColor:{rgb:'991B1B'}}};
            const sHGray = {font:{bold:true,color:{rgb:'FBBF24'},sz:10},fill:{fgColor:{rgb:'374151'}},alignment:{horizontal:'center',vertical:'center',wrapText:true},border:bBold};
            const sCell = {font:{sz:9,color:{rgb:'374151'}},alignment:{vertical:'center'},border};
            const sCtr = {font:{sz:9,color:{rgb:'374151'}},alignment:{vertical:'center',horizontal:'center'},border};
            const sMon = {font:{sz:9,color:{rgb:'374151'}},alignment:{vertical:'center',horizontal:'right'},border,numFmt:'#,##0'};
            const sCat = {font:{bold:true,sz:10,color:{rgb:'1E3A8A'}},fill:{fgColor:{rgb:'E0E7FF'}},border};
            const sSub = {font:{bold:true,sz:9},fill:{fgColor:{rgb:'D1D5DB'}},border};
            const sSubM = {font:{bold:true,sz:9},fill:{fgColor:{rgb:'D1D5DB'}},border,numFmt:'#,##0'};
            const sGrand = {font:{bold:true,color:{rgb:'FFFFFF'},sz:11},fill:{fgColor:{rgb:'1E293B'}},border:bBold};
            const sGrandM = {font:{bold:true,color:{rgb:'FBBF24'},sz:11},fill:{fgColor:{rgb:'1E293B'}},border:bBold,numFmt:'#,##0'};

            // Title
            sc(R,0,'LAPORAN PERSEDIAAN / MUTASI BARANG',{font:{bold:true,sz:14,color:{rgb:'1F2937'}},alignment:{horizontal:'center',vertical:'center'},border});
            merges.push({s:{r:R,c:0},e:{r:R,c:COLS-1}}); R++;
            sc(R,0,`Tahun ${year} \u2014 Barang Pakai Habis`,{font:{sz:10,color:{rgb:'6B7280'}},alignment:{horizontal:'center',vertical:'center'},border});
            merges.push({s:{r:R,c:0},e:{r:R,c:COLS-1}}); R+=2;

            // Header row 1
            const hR1 = R;
            sc(R,0,'No',sH); sc(R,1,'Uraian / Jenis Barang',sH); sc(R,2,'Satuan',sH);
            sc(R,3,'Saldo Awal',sHBlue); merges.push({s:{r:R,c:3},e:{r:R,c:5}});
            sc(R,6,'Penambahan',sHGreen); merges.push({s:{r:R,c:6},e:{r:R,c:8}});
            sc(R,9,'Pengurangan',sHRed); merges.push({s:{r:R,c:9},e:{r:R,c:10}});
            sc(R,11,'Sisa Akhir',sHGray); merges.push({s:{r:R,c:11},e:{r:R,c:13}});
            R++;
            // Header row 2
            merges.push({s:{r:hR1,c:0},e:{r:R,c:0}}); // No rowspan
            merges.push({s:{r:hR1,c:1},e:{r:R,c:1}}); // Uraian rowspan
            merges.push({s:{r:hR1,c:2},e:{r:R,c:2}}); // Satuan rowspan
            sc(R,3,'Unit',sHBlue); sc(R,4,'Harga',sHBlue); sc(R,5,'Jml Harga',sHBlue);
            sc(R,6,'Unit',sHGreen); sc(R,7,'Harga',sHGreen); sc(R,8,'Jml Harga',sHGreen);
            sc(R,9,'Unit',sHRed); sc(R,10,'Jml Harga',sHRed);
            sc(R,11,'Unit',sHGray); sc(R,12,'Harga',sHGray); sc(R,13,'Jml Harga',sHGray);
            R++;

            // Data rows
            let gTotalSisa = 0;
            categories.forEach(cat => {
                if(cat.code && !cat.code.startsWith('5.1.02.01')) return;
                const catProcs = procurements.filter(p => p.category_id == cat.id);
                let itemNumber = 1, subSisaVal = 0, hasData = false;
                const dataRows = [];

                catProcs.forEach(proc => {
                    const transBefore = transactions.filter(t => t.procurement_id == proc.id && t.year < year);
                    const qtyOutBefore = transBefore.reduce((a,b) => a + b.qty, 0);
                    let saldoAwalQty = 0;
                    if(proc.year < year) saldoAwalQty = proc.qty - qtyOutBefore;
                    else if(proc.date === `${year}-01-01`) saldoAwalQty = proc.qty;
                    if(saldoAwalQty < 0) saldoAwalQty = 0;
                    const saldoAwalVal = saldoAwalQty * proc.price;
                    let tambahQty = 0;
                    if(proc.year === year && proc.date !== `${year}-01-01`) tambahQty = proc.qty;
                    const tambahVal = tambahQty * proc.price;
                    const transCurrent = transactions.filter(t => t.procurement_id == proc.id && t.year == year);
                    const kurangQty = transCurrent.reduce((a,b) => a + b.qty, 0);
                    const kurangVal = kurangQty * proc.price;
                    const sisaQty = (saldoAwalQty + tambahQty) - kurangQty;
                    const sisaVal = sisaQty * proc.price;

                    if(saldoAwalQty > 0 || tambahQty > 0 || kurangQty > 0) {
                        hasData = true;
                        subSisaVal += sisaVal;
                        dataRows.push({no: itemNumber++, name: proc.item_name, unit: proc.unit, price: proc.price,
                            saQty: saldoAwalQty, saVal: saldoAwalVal, tQty: tambahQty, tVal: tambahVal,
                            kQty: kurangQty, kVal: kurangVal, sQty: sisaQty, sVal: sisaVal});
                    }
                });

                if(hasData) {
                    gTotalSisa += subSisaVal;
                    // Category header
                    sc(R,0,cat.name,sCat);
                    for(let c=1;c<COLS;c++) sc(R,c,'',sCat);
                    merges.push({s:{r:R,c:0},e:{r:R,c:COLS-1}}); R++;
                    // Data
                    dataRows.forEach(d => {
                        sc(R,0,d.no,sCtr,'n'); sc(R,1,d.name,sCell); sc(R,2,d.unit,sCtr);
                        sc(R,3,d.saQty>0?d.saQty:'-', d.saQty>0?sCtr:sCtr, d.saQty>0?'n':'s');
                        sc(R,4,d.saQty>0?d.price:'-', d.saQty>0?sMon:sCtr, d.saQty>0?'n':'s');
                        sc(R,5,d.saQty>0?d.saVal:'-', d.saQty>0?sMon:sCtr, d.saQty>0?'n':'s');
                        sc(R,6,d.tQty>0?d.tQty:'-', d.tQty>0?sCtr:sCtr, d.tQty>0?'n':'s');
                        sc(R,7,d.tQty>0?d.price:'-', d.tQty>0?sMon:sCtr, d.tQty>0?'n':'s');
                        sc(R,8,d.tQty>0?d.tVal:'-', d.tQty>0?sMon:sCtr, d.tQty>0?'n':'s');
                        sc(R,9,d.kQty>0?d.kQty:'-', d.kQty>0?sCtr:sCtr, d.kQty>0?'n':'s');
                        sc(R,10,d.kQty>0?d.kVal:'-', d.kQty>0?sMon:sCtr, d.kQty>0?'n':'s');
                        sc(R,11,d.sQty>0?d.sQty:'-', d.sQty>0?sCtr:sCtr, d.sQty>0?'n':'s');
                        sc(R,12,d.sQty>0?d.price:'-', d.sQty>0?sMon:sCtr, d.sQty>0?'n':'s');
                        sc(R,13,d.sQty>0?d.sVal:'-', d.sQty>0?sMon:sCtr, d.sQty>0?'n':'s');
                        R++;
                    });
                    // Subtotal
                    sc(R,0,'Subtotal Aset:',sSub);
                    for(let c=1;c<13;c++) sc(R,c,'',sSub);
                    merges.push({s:{r:R,c:0},e:{r:R,c:12}});
                    sc(R,13,subSisaVal,sSubM,'n'); R++;
                }
            });
            // Grand Total
            if(gTotalSisa > 0) {
                sc(R,0,'GRAND TOTAL SISA ASET:',sGrand);
                for(let c=1;c<13;c++) sc(R,c,'',sGrand);
                merges.push({s:{r:R,c:0},e:{r:R,c:12}});
                sc(R,13,gTotalSisa,sGrandM,'n'); R++;
            }

            ws['!ref'] = XLSX.utils.encode_range({s:{r:0,c:0},e:{r:R,c:COLS-1}});
            ws['!merges'] = merges;
            ws['!cols'] = [{wch:5},{wch:30},{wch:8},{wch:8},{wch:14},{wch:16},{wch:8},{wch:14},{wch:16},{wch:8},{wch:16},{wch:8},{wch:14},{wch:16}];
            ws['!rows'] = []; ws['!rows'][0]={hpt:28}; ws['!rows'][1]={hpt:18};

            XLSX.utils.book_append_sheet(wb, ws, "Persediaan");
            XLSX.writeFile(wb, `Laporan_Persediaan_${year}.xlsx`);
        }
        function exportPDF() { 
            const { jsPDF } = window.jspdf; 
            const doc = new jsPDF('landscape', 'mm', 'a3'); 
            
            // Title
            doc.setFontSize(16);
            doc.setFont(undefined, 'bold');
            doc.text('Laporan Persediaan / Mutasi Barang', 14, 15);
            doc.setFontSize(11);
            doc.setFont(undefined, 'normal');
            doc.text(`Tahun ${yearSelect.value} - Barang Pakai Habis`, 14, 22);
            
            doc.autoTable({ 
                html: '#reportTable', 
                startY: 28,
                theme: 'grid',
                styles: {
                    fontSize: 7,
                    cellPadding: 1.5,
                    lineColor: [0, 0, 0],
                    lineWidth: 0.1
                },
                headStyles: { 
                    fillColor: [31, 41, 55], 
                    textColor: [255, 255, 255],
                    fontStyle: 'bold',
                    halign: 'center',
                    fontSize: 7
                },
                columnStyles: { 
                    0: { halign: 'center', cellWidth: 8 }
                },
                didParseCell: function(data) {
                    if (data.cell.raw && data.cell.raw.textContent) {
                        const text = data.cell.raw.textContent;
                        // Header section colors
                        if (data.section === 'head') {
                            if (text.includes('Saldo Awal')) {
                                data.cell.styles.fillColor = [30, 58, 138];
                            } else if (text.includes('Penambahan')) {
                                data.cell.styles.fillColor = [22, 101, 52];
                            } else if (text.includes('Pengurangan')) {
                                data.cell.styles.fillColor = [153, 27, 27];
                            } else if (text.includes('Sisa')) {
                                data.cell.styles.fillColor = [55, 65, 81];
                            }
                        }
                        // Category rows
                        if (text.includes('folder') || text.includes('📁')) {
                            data.cell.styles.fillColor = [229, 231, 235];
                            data.cell.styles.fontStyle = 'bold';
                        }
                        // Subtotal rows
                        if (text.toLowerCase().includes('subtotal')) {
                            data.cell.styles.fillColor = [209, 213, 219];
                            data.cell.styles.fontStyle = 'bold';
                        }
                        // Grand total rows
                        if (text.toLowerCase().includes('grand total')) {
                            data.cell.styles.fillColor = [30, 41, 59];
                            data.cell.styles.fontStyle = 'bold';
                            data.cell.styles.textColor = [255, 255, 255];
                        }
                    }
                }
            }); 
            doc.save("Laporan_Persediaan.pdf"); 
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