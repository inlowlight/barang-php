<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pen & Peng</title>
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
                <div><h1 class="text-xl md:text-2xl font-bold text-gray-900">Laporan Pen. & Peng.</h1><p class="text-xs md:text-sm text-gray-500">Barang Pakai Habis.</p></div>
            </div>
            
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <div class="flex items-center bg-white border border-gray-300 rounded-lg px-3 py-1 shadow-sm flex-1 md:flex-none">
                    <span class="text-sm text-gray-600 mr-2">Tahun:</span>
                    <select id="yearFilter" onchange="loadData()" class="text-sm font-bold text-blue-600 outline-none cursor-pointer py-1 bg-transparent"><option value="<?=date('Y');?>"><?=date('Y');?></option></select>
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
                    <thead class="bg-gray-800 text-white uppercase tracking-wider">
                        <tr>
                            <th rowspan="2" class="p-2 border border-gray-600 text-center w-8">No</th>
                            <th colspan="6" class="p-2 border border-gray-600 text-center bg-blue-900">Penerimaan</th>
                            <th colspan="6" class="p-2 border border-gray-600 text-center bg-orange-900">Pengeluaran</th>
                            <th colspan="4" class="p-2 border border-gray-600 text-center bg-gray-700">Saldo Akhir</th>
                        </tr>
                        <tr>
                            <th class="p-2 border border-gray-600 w-24">Tgl</th><th class="p-2 border border-gray-600 w-12 text-center">Qty</th><th class="p-2 border border-gray-600 w-12 text-center">Sat</th><th class="p-2 border border-gray-600">Barang</th><th class="p-2 border border-gray-600 text-right">Harga</th><th class="p-2 border border-gray-600 text-right">Total</th>
                            <th class="p-2 border border-gray-600 w-24">Tgl Keluar</th><th class="p-2 border border-gray-600 w-12 text-center">Qty</th><th class="p-2 border border-gray-600 w-12 text-center">Sat</th><th class="p-2 border border-gray-600">Barang</th><th class="p-2 border border-gray-600 text-right">Total</th><th class="p-2 border border-gray-600 w-24">Tgl Serah</th>
                            <th class="p-2 border border-gray-600 text-center w-12 text-yellow-300">Qty</th><th class="p-2 border border-gray-600 text-center w-12 text-yellow-300">Sat</th><th class="p-2 border border-gray-600 text-right text-yellow-300">Nilai</th><th class="p-2 border border-gray-600 w-32">Ket</th>
                        </tr>
                    </thead>
                    <tbody id="table-body" class="bg-white"></tbody>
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
            const procurements = (data.procurements || []).map(p => ({...p, qty: parseFloat(p.qty), price: parseFloat(p.price), year: new Date(p.date).getFullYear()})).sort((a,b) => new Date(a.date) - new Date(b.date));
            const transactions = (data.transactions || []).map(t => ({...t, qty: parseFloat(t.qty), year: new Date(t.date).getFullYear()}));

            let gTotalMasuk = 0, gTotalKeluar = 0, gTotalSaldo = 0;

            categories.forEach(cat => {
                // FILTER: Hanya 5.1.02.01...
                if (cat.code && !cat.code.startsWith('5.1.02.01')) return;

                const catProcs = procurements.filter(p => p.category_id == cat.id && p.year == selectedYear);
                const searchQuery = (document.getElementById('searchInput').value || '').toLowerCase();
                const filteredCatProcs = searchQuery ? catProcs.filter(p => p.item_name.toLowerCase().includes(searchQuery) || (p.note||'').toLowerCase().includes(searchQuery)) : catProcs;
                let subMasuk = 0, subKeluar = 0, subSaldo = 0;

                if(filteredCatProcs.length > 0) {
                    rowsHtml += `<tr class="bg-gray-100 border-b"><td colspan="17" class="p-2 font-bold pl-4 border-l-4 border-blue-600 text-gray-800"><i class="fa-solid fa-folder-open mr-2 text-blue-500"></i> ${cat.name}</td></tr>`;

                    filteredCatProcs.forEach((proc, index) => {
                        const procTrans = transactions.filter(t => t.procurement_id == proc.id).sort((a,b) => new Date(a.date) - new Date(b.date));
                        let bal = proc.qty;
                        const vMasuk = proc.qty * proc.price;
                        subMasuk += vMasuk;

                        if(procTrans.length === 0) {
                            subSaldo += vMasuk;
                            rowsHtml += `<tr class="border-b hover:bg-gray-50"><td class="p-2 border text-center">${index+1}</td><td class="p-2 border">${proc.date}</td><td class="p-2 border text-center font-bold text-blue-700">${proc.qty}</td><td class="p-2 border text-center">${proc.unit}</td><td class="p-2 border">${proc.item_name}</td><td class="p-2 border text-right">${formatRupiah(proc.price)}</td><td class="p-2 border text-right font-bold">${formatRupiah(vMasuk)}</td><td colspan="6" class="p-2 border text-center bg-gray-50">-</td><td class="p-2 border text-center font-bold bg-yellow-50">${bal}</td><td class="p-2 border text-center">${proc.unit}</td><td class="p-2 border text-right font-bold">${formatRupiah(vMasuk)}</td><td class="p-2 border text-xs italic">${proc.note}</td></tr>`;
                        } else {
                            const ft = procTrans[0]; bal -= ft.qty;
                            const vKeluar = ft.qty * proc.price; subKeluar += vKeluar;
                            const vSisa = bal * proc.price;
                            
                            rowsHtml += `<tr class="border-b hover:bg-gray-50"><td class="p-2 border text-center" rowspan="${procTrans.length}">${index+1}</td><td class="p-2 border" rowspan="${procTrans.length}">${proc.date}</td><td class="p-2 border text-center font-bold text-blue-700" rowspan="${procTrans.length}">${proc.qty}</td><td class="p-2 border text-center" rowspan="${procTrans.length}">${proc.unit}</td><td class="p-2 border" rowspan="${procTrans.length}">${proc.item_name}</td><td class="p-2 border text-right" rowspan="${procTrans.length}">${formatRupiah(proc.price)}</td><td class="p-2 border text-right font-bold" rowspan="${procTrans.length}">${formatRupiah(vMasuk)}</td><td class="p-2 border text-red-600">${ft.date}</td><td class="p-2 border text-center font-bold text-red-700">${ft.qty}</td><td class="p-2 border text-center">${proc.unit}</td><td class="p-2 border text-xs">${proc.item_name}</td><td class="p-2 border text-right">${formatRupiah(vKeluar)}</td><td class="p-2 border">${ft.date}</td><td class="p-2 border text-center font-bold bg-yellow-50">${bal}</td><td class="p-2 border text-center">${proc.unit}</td><td class="p-2 border text-right font-bold">${formatRupiah(vSisa)}</td><td class="p-2 border text-xs italic">${ft.note}</td></tr>`;

                            for(let i=1; i<procTrans.length; i++) {
                                const nt = procTrans[i]; bal -= nt.qty;
                                const vKN = nt.qty * proc.price; subKeluar += vKN;
                                const vSN = bal * proc.price;
                                rowsHtml += `<tr class="border-b hover:bg-gray-50"><td class="p-2 border text-red-600">${nt.date}</td><td class="p-2 border text-center font-bold text-red-700">${nt.qty}</td><td class="p-2 border text-center">${proc.unit}</td><td class="p-2 border text-xs">${proc.item_name}</td><td class="p-2 border text-right">${formatRupiah(vKN)}</td><td class="p-2 border">${nt.date}</td><td class="p-2 border text-center font-bold bg-yellow-50">${bal}</td><td class="p-2 border text-center">${proc.unit}</td><td class="p-2 border text-right font-bold">${formatRupiah(vSN)}</td><td class="p-2 border text-xs italic">${nt.note}</td></tr>`;
                            }
                            subSaldo += (bal * proc.price);
                        }
                    });
                    gTotalMasuk += subMasuk; gTotalKeluar += subKeluar; gTotalSaldo += subSaldo;
                    rowsHtml += `<tr class="bg-blue-50 font-bold border-b-2 border-blue-200"><td colspan="6" class="p-2 text-right text-blue-800">SUBTOTAL ${cat.name} :</td><td class="p-2 text-right text-blue-800 border-t border-blue-300">${formatRupiah(subMasuk)}</td><td colspan="4" class="p-2 text-right text-blue-800">Total Keluar:</td><td class="p-2 text-right text-red-800 border-t border-red-300">${formatRupiah(subKeluar)}</td><td colspan="3" class="p-2 text-right text-blue-800">Total Aset:</td><td class="p-2 text-right text-green-800 border-t border-green-300">${formatRupiah(subSaldo)}</td><td class="p-2"></td></tr>`;
                }
            });

            if(rowsHtml !== '') {
                rowsHtml += `<tr class="bg-slate-800 text-white font-bold text-sm"><td colspan="6" class="p-3 text-right">GRAND TOTAL :</td><td class="p-3 text-right text-yellow-400">${formatRupiah(gTotalMasuk)}</td><td colspan="4" class="p-3 text-right">Keluar:</td><td class="p-3 text-right text-red-300">${formatRupiah(gTotalKeluar)}</td><td colspan="3" class="p-3 text-right">Sisa:</td><td class="p-3 text-right text-green-300">${formatRupiah(gTotalSaldo)}</td><td></td></tr>`;
            } else { rowsHtml = '<tr><td colspan="17" class="p-4 text-center">Tidak ada data.</td></tr>'; }
            tbody.innerHTML = rowsHtml;
        }
        async function exportExcel() {
            const year = parseInt(yearSelect.value);
            const res = await fetch('api.php?action=get_all');
            const data = await res.json();
            const categories = data.categories || [];
            const procurements = (data.procurements||[]).map(p=>({...p, qty:parseFloat(p.qty), price:parseFloat(p.price), year:new Date(p.date).getFullYear()})).sort((a,b)=>new Date(a.date)-new Date(b.date));
            const transactions = (data.transactions||[]).map(t=>({...t, qty:parseFloat(t.qty), year:new Date(t.date).getFullYear()}));

            const wb = XLSX.utils.book_new();
            const ws = {};
            const merges = [];
            const COLS = 17;
            let R = 0;
            function sc(r,c,v,s,t){ ws[XLSX.utils.encode_cell({r,c})]={v,t:t||'s',s:s||{}}; }

            const border = {top:{style:'thin',color:{rgb:'9CA3AF'}},bottom:{style:'thin',color:{rgb:'9CA3AF'}},left:{style:'thin',color:{rgb:'9CA3AF'}},right:{style:'thin',color:{rgb:'9CA3AF'}}};
            const bBold = {top:{style:'medium',color:{rgb:'1F2937'}},bottom:{style:'medium',color:{rgb:'1F2937'}},left:{style:'medium',color:{rgb:'1F2937'}},right:{style:'medium',color:{rgb:'1F2937'}}};
            const sH = {font:{bold:true,color:{rgb:'FFFFFF'},sz:10},fill:{fgColor:{rgb:'1F2937'}},alignment:{horizontal:'center',vertical:'center',wrapText:true},border:bBold};
            const sHBlue = {...sH, fill:{fgColor:{rgb:'1E3A8A'}}};
            const sHOrange = {...sH, fill:{fgColor:{rgb:'9A3412'}}};
            const sHGray = {font:{bold:true,color:{rgb:'FBBF24'},sz:10},fill:{fgColor:{rgb:'374151'}},alignment:{horizontal:'center',vertical:'center',wrapText:true},border:bBold};
            const sCell = {font:{sz:9,color:{rgb:'374151'}},alignment:{vertical:'center'},border};
            const sCtr = {font:{sz:9,color:{rgb:'374151'}},alignment:{vertical:'center',horizontal:'center'},border};
            const sMon = {font:{sz:9,color:{rgb:'374151'}},alignment:{vertical:'center',horizontal:'right'},border,numFmt:'#,##0'};
            const sDate = {font:{sz:9,color:{rgb:'374151'}},alignment:{vertical:'center'},border};
            const sDateRed = {font:{sz:9,color:{rgb:'DC2626'}},alignment:{vertical:'center'},border};
            const sQtyBlue = {font:{bold:true,sz:9,color:{rgb:'1D4ED8'}},alignment:{vertical:'center',horizontal:'center'},border};
            const sQtyRed = {font:{bold:true,sz:9,color:{rgb:'DC2626'}},alignment:{vertical:'center',horizontal:'center'},border};
            const sQtyYellow = {font:{bold:true,sz:9,color:{rgb:'92400E'}},alignment:{vertical:'center',horizontal:'center'},border,fill:{fgColor:{rgb:'FEF9C3'}}};
            const sCat = {font:{bold:true,sz:10,color:{rgb:'1E3A8A'}},fill:{fgColor:{rgb:'E0E7FF'}},border};
            const sSub = {font:{bold:true,color:{rgb:'1E40AF'},sz:9},fill:{fgColor:{rgb:'DBEAFE'}},border};
            const sSubM = {font:{bold:true,color:{rgb:'1E40AF'},sz:9},fill:{fgColor:{rgb:'DBEAFE'}},border,numFmt:'#,##0'};
            const sGrand = {font:{bold:true,color:{rgb:'FFFFFF'},sz:11},fill:{fgColor:{rgb:'1E293B'}},border:bBold};
            const sGrandM = {font:{bold:true,color:{rgb:'FBBF24'},sz:11},fill:{fgColor:{rgb:'1E293B'}},border:bBold,numFmt:'#,##0'};
            const sGrandR = {font:{bold:true,color:{rgb:'FCA5A5'},sz:11},fill:{fgColor:{rgb:'1E293B'}},border:bBold,numFmt:'#,##0'};
            const sGrandG = {font:{bold:true,color:{rgb:'86EFAC'},sz:11},fill:{fgColor:{rgb:'1E293B'}},border:bBold,numFmt:'#,##0'};

            // Title
            sc(R,0,'LAPORAN PENERIMAAN & PENGELUARAN BARANG',{font:{bold:true,sz:14,color:{rgb:'1F2937'}},alignment:{horizontal:'center',vertical:'center'},border});
            merges.push({s:{r:R,c:0},e:{r:R,c:COLS-1}}); R++;
            sc(R,0,`Tahun ${year} \u2014 Barang Pakai Habis`,{font:{sz:10,color:{rgb:'6B7280'}},alignment:{horizontal:'center',vertical:'center'},border});
            merges.push({s:{r:R,c:0},e:{r:R,c:COLS-1}}); R+=2;

            // Header row 1
            const hR1 = R;
            sc(R,0,'No',sH);
            sc(R,1,'Penerimaan',sHBlue); merges.push({s:{r:R,c:1},e:{r:R,c:6}});
            sc(R,7,'Pengeluaran',sHOrange); merges.push({s:{r:R,c:7},e:{r:R,c:12}});
            sc(R,13,'Saldo Akhir',sHGray); merges.push({s:{r:R,c:13},e:{r:R,c:16}});
            R++;
            // Header row 2
            merges.push({s:{r:hR1,c:0},e:{r:R,c:0}}); // No rowspan
            sc(R,1,'Tgl',sHBlue); sc(R,2,'Qty',sHBlue); sc(R,3,'Sat',sHBlue);
            sc(R,4,'Barang',sHBlue); sc(R,5,'Harga',sHBlue); sc(R,6,'Total',sHBlue);
            sc(R,7,'Tgl Keluar',sHOrange); sc(R,8,'Qty',sHOrange); sc(R,9,'Sat',sHOrange);
            sc(R,10,'Barang',sHOrange); sc(R,11,'Total',sHOrange); sc(R,12,'Tgl Serah',sHOrange);
            sc(R,13,'Qty',sHGray); sc(R,14,'Sat',sHGray); sc(R,15,'Nilai',sHGray); sc(R,16,'Ket',sHGray);
            R++;

            // Data
            let gTotalMasuk = 0, gTotalKeluar = 0, gTotalSaldo = 0;

            categories.forEach(cat => {
                if(cat.code && !cat.code.startsWith('5.1.02.01')) return;
                const catProcs = procurements.filter(p => p.category_id == cat.id && p.year == year);
                if(catProcs.length === 0) return;

                let subMasuk = 0, subKeluar = 0, subSaldo = 0;

                // Category header
                sc(R,0,cat.name,sCat);
                for(let c=1;c<COLS;c++) sc(R,c,'',sCat);
                merges.push({s:{r:R,c:0},e:{r:R,c:COLS-1}}); R++;

                catProcs.forEach((proc, index) => {
                    const procTrans = transactions.filter(t => t.procurement_id == proc.id).sort((a,b) => new Date(a.date) - new Date(b.date));
                    let bal = proc.qty;
                    const vMasuk = proc.qty * proc.price;
                    subMasuk += vMasuk;

                    if(procTrans.length === 0) {
                        subSaldo += vMasuk;
                        sc(R,0,index+1,sCtr,'n');
                        sc(R,1,proc.date,sDate); sc(R,2,proc.qty,sQtyBlue,'n'); sc(R,3,proc.unit,sCtr);
                        sc(R,4,proc.item_name,sCell); sc(R,5,proc.price,sMon,'n'); sc(R,6,vMasuk,sMon,'n');
                        sc(R,7,'-',sCtr); sc(R,8,'-',sCtr); sc(R,9,'-',sCtr);
                        sc(R,10,'-',sCtr); sc(R,11,'-',sCtr); sc(R,12,'-',sCtr);
                        sc(R,13,bal,sQtyYellow,'n'); sc(R,14,proc.unit,sCtr); sc(R,15,vMasuk,sMon,'n'); sc(R,16,proc.note||'',sCell);
                        R++;
                    } else {
                        const startR = R;
                        procTrans.forEach((tr, ti) => {
                            const vKeluar = tr.qty * proc.price;
                            subKeluar += vKeluar;
                            bal -= tr.qty;
                            const vSisa = bal * proc.price;

                            if(ti === 0) {
                                // First transaction row - includes procurement info
                                sc(R,0,index+1,sCtr,'n');
                                sc(R,1,proc.date,sDate); sc(R,2,proc.qty,sQtyBlue,'n'); sc(R,3,proc.unit,sCtr);
                                sc(R,4,proc.item_name,sCell); sc(R,5,proc.price,sMon,'n'); sc(R,6,vMasuk,sMon,'n');
                            }
                            sc(R,7,tr.date,sDateRed); sc(R,8,tr.qty,sQtyRed,'n'); sc(R,9,proc.unit,sCtr);
                            sc(R,10,proc.item_name,sCell); sc(R,11,vKeluar,sMon,'n'); sc(R,12,tr.date,sDate);
                            sc(R,13,bal,sQtyYellow,'n'); sc(R,14,proc.unit,sCtr); sc(R,15,vSisa,sMon,'n'); sc(R,16,tr.note||'',sCell);
                            R++;
                        });
                        // Merge procurement columns for multi-transaction items
                        if(procTrans.length > 1) {
                            for(let c of [0,1,2,3,4,5,6]) {
                                merges.push({s:{r:startR,c},e:{r:startR+procTrans.length-1,c}});
                            }
                        }
                        subSaldo += (bal * proc.price);
                    }
                });

                // Subtotal
                gTotalMasuk += subMasuk; gTotalKeluar += subKeluar; gTotalSaldo += subSaldo;
                sc(R,0,`SUBTOTAL ${cat.name} :`,sSub);
                for(let c=1;c<6;c++) sc(R,c,'',sSub);
                merges.push({s:{r:R,c:0},e:{r:R,c:5}});
                sc(R,6,subMasuk,sSubM,'n');
                sc(R,7,'Total Keluar:',sSub);
                for(let c=8;c<11;c++) sc(R,c,'',sSub);
                merges.push({s:{r:R,c:7},e:{r:R,c:10}});
                sc(R,11,subKeluar,sSubM,'n');
                sc(R,12,'Total Aset:',sSub);
                for(let c=13;c<15;c++) sc(R,c,'',sSub);
                merges.push({s:{r:R,c:12},e:{r:R,c:14}});
                sc(R,15,subSaldo,sSubM,'n');
                sc(R,16,'',sSub);
                R++;
            });

            // Grand Total
            if(gTotalMasuk > 0 || gTotalKeluar > 0) {
                sc(R,0,'GRAND TOTAL :',sGrand);
                for(let c=1;c<6;c++) sc(R,c,'',sGrand);
                merges.push({s:{r:R,c:0},e:{r:R,c:5}});
                sc(R,6,gTotalMasuk,sGrandM,'n');
                sc(R,7,'Keluar:',sGrand);
                for(let c=8;c<11;c++) sc(R,c,'',sGrand);
                merges.push({s:{r:R,c:7},e:{r:R,c:10}});
                sc(R,11,gTotalKeluar,sGrandR,'n');
                sc(R,12,'Sisa:',sGrand);
                for(let c=13;c<15;c++) sc(R,c,'',sGrand);
                merges.push({s:{r:R,c:12},e:{r:R,c:14}});
                sc(R,15,gTotalSaldo,sGrandG,'n');
                sc(R,16,'',sGrand);
                R++;
            }

            ws['!ref'] = XLSX.utils.encode_range({s:{r:0,c:0},e:{r:R,c:COLS-1}});
            ws['!merges'] = merges;
            ws['!cols'] = [{wch:5},{wch:12},{wch:7},{wch:6},{wch:24},{wch:14},{wch:16},{wch:12},{wch:7},{wch:6},{wch:24},{wch:16},{wch:12},{wch:7},{wch:6},{wch:16},{wch:18}];
            ws['!rows'] = []; ws['!rows'][0]={hpt:28}; ws['!rows'][1]={hpt:18};

            XLSX.utils.book_append_sheet(wb, ws, "Laporan PenPeng");
            XLSX.writeFile(wb, `Laporan_PenPeng_${year}.xlsx`);
        }
        function exportPDF() { 
            const { jsPDF } = window.jspdf; 
            const doc = new jsPDF('landscape', 'mm', 'a3'); 
            
            // Title
            doc.setFontSize(16);
            doc.setFont(undefined, 'bold');
            doc.text('Laporan Penerimaan & Pengeluaran', 14, 15);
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
                            if (text.includes('Penerimaan')) {
                                data.cell.styles.fillColor = [30, 58, 138];
                            } else if (text.includes('Pengeluaran')) {
                                data.cell.styles.fillColor = [154, 52, 18];
                            } else if (text.includes('Saldo')) {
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
                            data.cell.styles.fillColor = [219, 234, 254];
                            data.cell.styles.fontStyle = 'bold';
                            data.cell.styles.textColor = [30, 64, 175];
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
            doc.save("Laporan_PenPeng.pdf"); 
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