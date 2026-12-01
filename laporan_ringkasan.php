<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Ringkasan (LRA)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>
</head>
<body class="flex bg-gray-50 font-sans text-gray-800 h-screen overflow-hidden">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 h-screen overflow-y-auto p-4 md:p-6 w-full">
        <!-- Header SAMA -->
        <header class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="md:hidden text-gray-600 hover:text-blue-600"><i class="fa-solid fa-bars text-2xl"></i></button>
                <div><h1 class="text-xl font-bold text-gray-900">Laporan Ringkasan Aset</h1><p class="text-xs text-gray-500">LRA.</p></div>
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
                    <input type="text" id="searchInput" onkeyup="loadData()" placeholder="Cari kategori..." class="text-sm outline-none py-1 bg-transparent w-full md:w-40">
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
                <table id="reportTable" class="w-full text-xs text-left border-collapse min-w-[1000px]">
                    <thead class="bg-gray-800 text-white uppercase tracking-wider text-center">
                        <tr>
                            <th class="p-3 border border-gray-600 w-12">No</th>
                            <th class="p-3 border border-gray-600 text-left w-32">Kode Rekening</th>
                            <th class="p-3 border border-gray-600 text-left">Kategori</th>
                            <th class="p-3 border border-gray-600 text-right w-36 bg-blue-900">Saldo Awal</th>
                            <th class="p-3 border border-gray-600 text-right w-36 bg-green-900">Penambahan</th>
                            <th class="p-3 border border-gray-600 text-right w-36 bg-red-900">Pengurangan</th>
                            <th class="p-3 border border-gray-600 text-right w-36 bg-gray-700">Saldo Akhir</th>
                        </tr>
                    </thead>
                    <tbody id="table-body" class="bg-white text-gray-700"></tbody>
                    <tfoot class="bg-slate-800 text-white font-bold shadow-lg text-sm">
                        <tr>
                            <td colspan="3" class="p-3 text-right uppercase tracking-wider border-t border-gray-600">TOTAL :</td>
                            <td class="p-3 text-right text-blue-300" id="ft-awal">0</td>
                            <td class="p-3 text-right text-green-300" id="ft-tambah">0</td>
                            <td class="p-3 text-right text-red-300" id="ft-kurang">0</td>
                            <td class="p-3 text-right text-yellow-300" id="ft-akhir">0</td>
                        </tr>
                    </tfoot>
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

            let tAwal = 0, tTambah = 0, tKurang = 0, tAkhir = 0;
            const searchQuery = (document.getElementById('searchInput').value || '').toLowerCase();

            categories.forEach((cat, index) => {
                // FILTER: Hanya 5.1.02.01...
                if (cat.code && !cat.code.startsWith('5.1.02.01')) return;
                if (searchQuery && !cat.name.toLowerCase().includes(searchQuery) && !(cat.code||'').toLowerCase().includes(searchQuery)) return;

                const catProcs = procurements.filter(p => p.category_id == cat.id);
                let catSaldoAwal = 0;
                let catTambah = 0;
                let catKurang = 0;

                catProcs.forEach(proc => {
                    const dateString = proc.date; const targetDate = `${selectedYear}-01-01`;
                    const transBefore = transactions.filter(t => t.procurement_id == proc.id && t.year < selectedYear);
                    const qtyOutBefore = transBefore.reduce((a,b) => a + b.qty, 0);
                    
                    let qtyAwalItem = 0;
                    if(proc.year < selectedYear) qtyAwalItem = proc.qty - qtyOutBefore;
                    else if (dateString === targetDate) qtyAwalItem = proc.qty;
                    if(qtyAwalItem < 0) qtyAwalItem = 0;
                    catSaldoAwal += qtyAwalItem * proc.price;

                    if(proc.year === selectedYear && dateString !== targetDate) catTambah += proc.qty * proc.price;

                    const transCurrent = transactions.filter(t => t.procurement_id == proc.id && t.year == selectedYear);
                    const qtyOutCurrent = transCurrent.reduce((a,b) => a + b.qty, 0);
                    catKurang += qtyOutCurrent * proc.price;
                });

                const catAkhir = (catSaldoAwal + catTambah) - catKurang;

                if(catSaldoAwal > 0 || catTambah > 0 || catKurang > 0 || catAkhir > 0) {
                    rowsHtml += `<tr class="border-b border-gray-200 hover:bg-blue-50 transition"><td class="p-3 border-r border-gray-200 text-center text-gray-500">${index+1}</td><td class="p-3 border-r border-gray-200 font-mono font-bold text-gray-600">${cat.code || '-'}</td><td class="p-3 border-r border-gray-200 font-medium text-gray-800">${cat.name}</td><td class="p-3 border-r border-gray-200 text-right text-blue-700 bg-blue-50/30">${formatRupiah(catSaldoAwal)}</td><td class="p-3 border-r border-gray-200 text-right text-green-700 bg-green-50/30">${formatRupiah(catTambah)}</td><td class="p-3 border-r border-gray-200 text-right text-red-700 bg-red-50/30">${formatRupiah(catKurang)}</td><td class="p-3 text-right font-bold text-gray-900 bg-gray-50">${formatRupiah(catAkhir)}</td></tr>`;
                    tAwal += catSaldoAwal; tTambah += catTambah; tKurang += catKurang; tAkhir += catAkhir;
                }
            });

            if(rowsHtml === '') rowsHtml = '<tr><td colspan="7" class="p-10 text-center text-gray-400 italic">Tidak ada mutasi data.</td></tr>';
            tbody.innerHTML = rowsHtml;
            document.getElementById('ft-awal').innerText = formatRupiah(tAwal);
            document.getElementById('ft-tambah').innerText = formatRupiah(tTambah);
            document.getElementById('ft-kurang').innerText = formatRupiah(tKurang);
            document.getElementById('ft-akhir').innerText = formatRupiah(tAkhir);
        }
        function exportExcel() {
            const year = yearSelect.value;
            const table = document.getElementById("reportTable");
            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.table_to_sheet(table, { raw: true });
            
            function parseRupiah(s) { return parseFloat(String(s).replace(/[Rp.\s]/g,'').replace(',','.')) || 0; }
            
            const border = { top:{style:'thin',color:{rgb:'9CA3AF'}}, bottom:{style:'thin',color:{rgb:'9CA3AF'}}, left:{style:'thin',color:{rgb:'9CA3AF'}}, right:{style:'thin',color:{rgb:'9CA3AF'}} };
            const borderBold = { top:{style:'medium',color:{rgb:'1F2937'}}, bottom:{style:'medium',color:{rgb:'1F2937'}}, left:{style:'medium',color:{rgb:'1F2937'}}, right:{style:'medium',color:{rgb:'1F2937'}} };

            const sHeader = { font:{bold:true,color:{rgb:'FFFFFF'},sz:11}, fill:{fgColor:{rgb:'1F2937'}}, alignment:{horizontal:'center',vertical:'center',wrapText:true}, border:borderBold };
            const sHeaderBlue = { font:{bold:true,color:{rgb:'FFFFFF'},sz:11}, fill:{fgColor:{rgb:'1E3A8A'}}, alignment:{horizontal:'center',vertical:'center',wrapText:true}, border:borderBold };
            const sHeaderGreen = { font:{bold:true,color:{rgb:'FFFFFF'},sz:11}, fill:{fgColor:{rgb:'166534'}}, alignment:{horizontal:'center',vertical:'center',wrapText:true}, border:borderBold };
            const sHeaderRed = { font:{bold:true,color:{rgb:'FFFFFF'},sz:11}, fill:{fgColor:{rgb:'991B1B'}}, alignment:{horizontal:'center',vertical:'center',wrapText:true}, border:borderBold };
            const sHeaderGray = { font:{bold:true,color:{rgb:'FBBF24'},sz:11}, fill:{fgColor:{rgb:'374151'}}, alignment:{horizontal:'center',vertical:'center',wrapText:true}, border:borderBold };
            const sCell = { font:{sz:10,color:{rgb:'374151'}}, alignment:{vertical:'center'}, border };
            const sCellCenter = { font:{sz:10,color:{rgb:'374151'}}, alignment:{vertical:'center',horizontal:'center'}, border };
            const sCellMono = { font:{sz:10,color:{rgb:'374151'},bold:true}, alignment:{vertical:'center'}, border };
            const sCellMoney = { font:{sz:10,color:{rgb:'374151'}}, alignment:{vertical:'center',horizontal:'right'}, border, numFmt:'#,##0' };
            const sGrand = { font:{bold:true,color:{rgb:'FFFFFF'},sz:12}, fill:{fgColor:{rgb:'1E293B'}}, border:borderBold };
            const sGrandMoney = { font:{bold:true,color:{rgb:'FBBF24'},sz:12}, fill:{fgColor:{rgb:'1E293B'}}, border:borderBold, numFmt:'#,##0' };

            const ws2 = {};
            const merges = [];
            const COLS = 7;
            let R = 0;
            function setCell(r,c,v,s,t){ ws2[XLSX.utils.encode_cell({r,c})] = {v,t:t||'s',s:s||{}}; }

            setCell(R,0,'LAPORAN RINGKASAN ASET (LRA)',{font:{bold:true,sz:14,color:{rgb:'1F2937'}},alignment:{horizontal:'center',vertical:'center'},border});
            merges.push({s:{r:R,c:0},e:{r:R,c:COLS-1}});
            R++;
            setCell(R,0,`Tahun ${year} \u2014 Barang Pakai Habis`,{font:{sz:10,color:{rgb:'6B7280'}},alignment:{horizontal:'center',vertical:'center'},border});
            merges.push({s:{r:R,c:0},e:{r:R,c:COLS-1}});
            R+=2;

            const origRange = XLSX.utils.decode_range(ws['!ref']);
            for(let oR = origRange.s.r; oR <= origRange.e.r; oR++) {
                let isTotal = false;
                // Check if this row is a total row
                for(let C = origRange.s.c; C <= origRange.e.c; C++) {
                    const src = ws[XLSX.utils.encode_cell({r:oR,c:C})];
                    if(src && String(src.v||'').toLowerCase().includes('total')) { isTotal = true; break; }
                }
                for(let C = origRange.s.c; C <= origRange.e.c; C++) {
                    const src = ws[XLSX.utils.encode_cell({r:oR,c:C})];
                    if(!src) continue;
                    const val = src.v; let style = sCell; let type = src.t || 's';
                    const sv = val ? String(val) : '';

                    // No column
                    if(C === 0 && oR > 0 && !isTotal) { const n = parseFloat(sv); if(!isNaN(n)){ setCell(R,C,n,sCellCenter,'n'); continue; } }
                    // Kode Rekening column (bold monospace)
                    if(C === 1 && oR > 0 && !isTotal) { setCell(R,C,val,sCellMono); continue; }
                    // Money columns (3-6)
                    if(C >= 3 && C <= 6 && oR > 0) {
                        const n = parseRupiah(sv);
                        if(n > 0) { setCell(R,C,n,isTotal ? sGrandMoney : sCellMoney,'n'); continue; }
                    }

                    if(oR === 0) {
                        if(sv.includes('Saldo Awal') || C===3) style = sHeaderBlue;
                        else if(sv.includes('Penambahan') || C===4) style = sHeaderGreen;
                        else if(sv.includes('Pengurangan') || C===5) style = sHeaderRed;
                        else if(sv.includes('Saldo Akhir') || C===6) style = sHeaderGray;
                        else style = sHeader;
                    } else if(isTotal) { style = sGrand; }
                    
                    setCell(R,C,val,style,type);
                }
                R++;
            }
            if(ws['!merges']) { ws['!merges'].forEach(m => { merges.push({s:{r:m.s.r+4,c:m.s.c},e:{r:m.e.r+4,c:m.e.c}}); }); }

            ws2['!ref'] = XLSX.utils.encode_range({s:{r:0,c:0},e:{r:R,c:COLS-1}});
            ws2['!merges'] = merges;
            ws2['!cols'] = [{wch:6},{wch:20},{wch:38},{wch:18},{wch:18},{wch:18},{wch:18}];
            ws2['!rows'] = []; ws2['!rows'][0]={hpt:28}; ws2['!rows'][1]={hpt:18}; ws2['!rows'][3]={hpt:24};

            XLSX.utils.book_append_sheet(wb, ws2, "LRA");
            XLSX.writeFile(wb, `Laporan_LRA_${year}.xlsx`);
        }
        function exportPDF() { 
            const { jsPDF } = window.jspdf; 
            const doc = new jsPDF('landscape'); 
            
            // Title
            doc.setFontSize(16);
            doc.setFont(undefined, 'bold');
            doc.text('Laporan Ringkasan Aset (LRA)', 14, 15);
            doc.setFontSize(11);
            doc.setFont(undefined, 'normal');
            doc.text(`Tahun ${yearSelect.value} - Barang Pakai Habis`, 14, 22);
            
            doc.autoTable({ 
                html: '#reportTable', 
                startY: 28,
                theme: 'grid',
                styles: {
                    fontSize: 9,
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
                    0: { halign: 'center', cellWidth: 12 },
                    1: { cellWidth: 35 },
                    2: { cellWidth: 60 },
                    3: { halign: 'right' },
                    4: { halign: 'right' },
                    5: { halign: 'right' },
                    6: { halign: 'right' }
                },
                didParseCell: function(data) {
                    if (data.cell.raw && data.cell.raw.textContent) {
                        const text = data.cell.raw.textContent;
                        // Header column colors
                        if (data.section === 'head') {
                            if (text.includes('Saldo Awal')) {
                                data.cell.styles.fillColor = [30, 58, 138];
                            } else if (text.includes('Penambahan')) {
                                data.cell.styles.fillColor = [22, 101, 52];
                            } else if (text.includes('Pengurangan')) {
                                data.cell.styles.fillColor = [153, 27, 27];
                            } else if (text.includes('Saldo Akhir')) {
                                data.cell.styles.fillColor = [55, 65, 81];
                            }
                        }
                        // Total rows
                        if (text.toLowerCase().includes('total')) {
                            data.cell.styles.fillColor = [30, 41, 59];
                            data.cell.styles.fontStyle = 'bold';
                            data.cell.styles.textColor = [255, 255, 255];
                        }
                    }
                }
            }); 
            doc.save("LRA.pdf"); 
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