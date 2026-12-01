<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .spin-anim { animation: spin 1s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
    </style>
</head>
<body class="flex bg-gray-50 font-sans text-gray-800">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 h-screen overflow-y-auto p-4 md:p-8">
        <!-- Header -->
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="md:hidden text-gray-600 hover:text-blue-600">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Dashboard</h1>
                    <p class="text-sm text-gray-500">Halaman Utama.</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <!-- Year Filter -->
                <div class="bg-white border border-gray-200 rounded-lg px-4 py-2 shadow-sm flex items-center gap-2">
                    <i class="fa-regular fa-calendar-alt text-gray-400"></i>
                    <select id="yearFilter" onchange="renderDashboard()" class="text-sm font-bold text-blue-600 outline-none cursor-pointer bg-transparent">
                        <!-- Options via JS -->
                    </select>
                </div>

                <!-- Tombol Refresh Baru -->
                <button onclick="loadData()" id="btn-refresh" class="bg-white border border-gray-200 text-gray-600 hover:text-blue-600 px-4 py-2 rounded-lg shadow-sm transition flex items-center gap-2" title="Segarkan Data">
                    <i class="fa-solid fa-arrows-rotate" id="icon-refresh"></i>
                    <span class="text-sm font-semibold hidden md:inline">Refresh</span>
                </button>
            </div>
        </header>

        <!-- Kartu Ringkasan dengan Gradient -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Card 1: Total Aset -->
            <div class="rounded-2xl p-6 bg-gradient-to-br from-blue-500 to-blue-700 text-white shadow-lg transform hover:-translate-y-1 transition duration-300">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-blue-100 text-xs font-semibold uppercase tracking-wider">Total Aset</p>
                        <h3 class="text-2xl font-bold mt-1" id="val-asset">Rp 0</h3>
                    </div>
                    <div class="p-2 bg-white/20 rounded-lg">
                        <i class="fa-solid fa-vault text-2xl"></i>
                    </div>
                </div>
                <p class="text-blue-100 text-xs mt-4">Sisa stok</p>
            </div>

            <!-- Card 2: Pengadaan -->
            <div class="rounded-2xl p-6 bg-gradient-to-br from-emerald-500 to-emerald-700 text-white shadow-lg transform hover:-translate-y-1 transition duration-300">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-emerald-100 text-xs font-semibold uppercase tracking-wider">Pengadaan Thn Ini</p>
                        <h3 class="text-2xl font-bold mt-1" id="val-procurement">Rp 0</h3>
                    </div>
                    <div class="p-2 bg-white/20 rounded-lg">
                        <i class="fa-solid fa-boxes-packing text-2xl"></i>
                    </div>
                </div>
                <p class="text-emerald-100 text-xs mt-4" id="count-procurement">0 Item Baru</p>
            </div>

            <!-- Card 3: Pemakaian -->
            <div class="rounded-2xl p-6 bg-gradient-to-br from-orange-400 to-red-500 text-white shadow-lg transform hover:-translate-y-1 transition duration-300">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-orange-100 text-xs font-semibold uppercase tracking-wider">Pemakaian Thn Ini</p>
                        <h3 class="text-2xl font-bold mt-1" id="val-usage">Rp 0</h3>
                    </div>
                    <div class="p-2 bg-white/20 rounded-lg">
                        <i class="fa-solid fa-dolly text-2xl"></i>
                    </div>
                </div>
                <p class="text-orange-100 text-xs mt-4" id="count-usage">0 Kali Transaksi</p>
            </div>

            <!-- Card 4: Stok Minim -->
            <div class="rounded-2xl p-6 bg-white border border-gray-100 shadow-lg transform hover:-translate-y-1 transition duration-300 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400 text-xs font-semibold uppercase tracking-wider group-hover:text-red-500 transition">Perlu Restock</p>
                        <h3 class="text-3xl font-bold mt-1 text-gray-800 group-hover:text-red-600 transition" id="val-lowstock">0</h3>
                    </div>
                    <div class="p-2 bg-red-50 rounded-lg text-red-500 group-hover:bg-red-100 transition">
                        <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
                    </div>
                </div>
                <p class="text-gray-400 text-xs mt-4">Item stok < 10 unit</p>
            </div>
        </div>

        <!-- Grafik & Statistik -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Grafik Trend -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 lg:col-span-2">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-gray-800">Tren Arus Barang (Tahun <span class="year-label"></span>)</h3>
                    <span class="px-2 py-1 bg-gray-100 text-xs rounded text-gray-500">Bulanan</span>
                </div>
                <div class="h-72">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

            <!-- Grafik Donat Kategori -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                <h3 class="font-bold text-gray-800 mb-6">Distribusi Nilai Aset</h3>
                <div class="flex-1 flex items-center justify-center relative">
                    <div class="h-48 w-48">
                        <canvas id="categoryChart"></canvas>
                    </div>
                    <!-- Center Text -->
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <span class="text-xs text-gray-400 font-bold">BY VALUE</span>
                    </div>
                </div>
                <div class="mt-6 space-y-3 overflow-y-auto max-h-32 text-xs custom-scrollbar" id="cat-legend">
                    <!-- Legend generated JS -->
                </div>
            </div>
        </div>

        <!-- Tabel Bawah -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Stok Menipis List -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100 bg-red-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-red-700 flex items-center gap-2">
                        <i class="fa-solid fa-bell-slash"></i> Stok Sedikit (< 10)
                    </h3>
                </div>
                <div class="p-0">
                    <table class="w-full text-sm text-left">
                        <tbody id="low-stock-list" class="divide-y divide-gray-50"></tbody>
                    </table>
                </div>
            </div>

            <!-- Aktivitas Terbaru -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100 bg-blue-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-blue-800 flex items-center gap-2">
                        <i class="fa-solid fa-rss"></i> Aktivitas Terkini
                    </h3>
                    <span class="text-[10px] text-blue-600 bg-white px-2 py-1 rounded-full shadow-sm">Real-time</span>
                </div>
                <div class="p-5 space-y-4" id="recent-activity">
                    <!-- Items -->
                </div>
            </div>
        </div>
    </main>

    <script>
        // Global Data & Charts
        let rawData = {};
        let charts = {};

        // Init Year Filter
        const yearSelect = document.getElementById('yearFilter');
        const currYear = new Date().getFullYear();
        for(let y = currYear; y >= 2020; y--) { yearSelect.add(new Option(y, y)); }

        const formatRupiah = (n) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n);

        // Fetch Data
        async function loadData() {
            // Animasi Loading Tombol
            const btn = document.getElementById('btn-refresh');
            const icon = document.getElementById('icon-refresh');
            if(btn && icon) {
                icon.classList.add('spin-anim');
                btn.disabled = true;
            }

            try {
                const res = await fetch('api.php?action=get_all');
                const data = await res.json();
                
                // Parsing Data dengan ID
                rawData.categories = data.categories || [];
                rawData.procurements = (data.procurements || []).map(p => ({
                    ...p, 
                    id: parseInt(p.id),
                    qty: parseFloat(p.qty), 
                    price: parseFloat(p.price),
                    year: new Date(p.date).getFullYear(), 
                    month: new Date(p.date).getMonth()
                }));
                rawData.transactions = (data.transactions || []).map(t => ({
                    ...t, 
                    id: parseInt(t.id),
                    qty: parseFloat(t.qty),
                    year: new Date(t.date).getFullYear(), 
                    month: new Date(t.date).getMonth()
                }));
                
                renderDashboard();
            } catch(e) { 
                console.error(e); 
                alert('Gagal mengambil data terbaru. Cek koneksi.');
            } finally {
                // Hentikan Animasi
                if(btn && icon) {
                    setTimeout(() => {
                        icon.classList.remove('spin-anim');
                        btn.disabled = false;
                    }, 500);
                }
            }
        }

        function renderDashboard() {
            const selectedYear = parseInt(yearSelect.value);
            document.querySelector('.year-label').innerText = selectedYear;

            // Calculations
            let totalAssetVal = 0, yearProcVal = 0, yearProcCount = 0;
            let yearUsageVal = 0, yearUsageCount = 0, lowStockCount = 0;
            let lowStockItems = [];

            rawData.procurements.forEach(proc => {
                const totalOut = rawData.transactions.filter(t => t.procurement_id == proc.id).reduce((a,b) => a + b.qty, 0);
                const remain = proc.qty - totalOut;
                
                if(remain > 0) totalAssetVal += (remain * proc.price);
                if(remain > 0 && remain < 10) {
                    lowStockCount++;
                    lowStockItems.push({ 
                        name: proc.item_name, remain: remain, unit: proc.unit, 
                        cat: rawData.categories.find(c => c.id == proc.category_id)?.name || '-' 
                    });
                }
                if(proc.year === selectedYear) {
                    yearProcVal += (proc.qty * proc.price);
                    yearProcCount++;
                }
            });

            rawData.transactions.forEach(trans => {
                if(trans.year === selectedYear) {
                    const parent = rawData.procurements.find(p => p.id == trans.procurement_id);
                    if(parent) yearUsageVal += (trans.qty * parent.price);
                    yearUsageCount++;
                }
            });

            // Update Cards
            document.getElementById('val-asset').innerText = formatRupiah(totalAssetVal);
            document.getElementById('val-procurement').innerText = formatRupiah(yearProcVal);
            document.getElementById('count-procurement').innerText = `${yearProcCount} Item`;
            document.getElementById('val-usage').innerText = formatRupiah(yearUsageVal);
            document.getElementById('count-usage').innerText = `${yearUsageCount} Transaksi`;
            document.getElementById('val-lowstock').innerText = lowStockCount;

            // Charts Data
            const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            const dataProc = new Array(12).fill(0), dataUsage = new Array(12).fill(0);

            rawData.procurements.filter(p => p.year === selectedYear).forEach(p => dataProc[p.month] += (p.qty * p.price));
            rawData.transactions.filter(t => t.year === selectedYear).forEach(t => {
                const parent = rawData.procurements.find(p => p.id == t.procurement_id);
                if(parent) dataUsage[t.month] += (t.qty * parent.price);
            });

            updateCharts(months, dataProc, dataUsage);

            // Low Stock Table
            const lsBody = document.getElementById('low-stock-list');
            lsBody.innerHTML = lowStockItems.slice(0, 5).map(item => `
                <tr class="hover:bg-red-50/30 transition">
                    <td class="p-4 font-medium text-gray-700 w-1/2 truncate">${item.name}</td>
                    <td class="p-4 text-gray-500 text-xs w-1/3 truncate">${item.cat}</td>
                    <td class="p-4 text-right font-bold text-red-600">${parseFloat(item.remain.toFixed(2))} ${item.unit}</td>
                </tr>
            `).join('') || '<tr><td colspan="3" class="p-6 text-center text-gray-400 italic">Stok aman.</td></tr>';

            // Activity Feed (Logika Sort Baru)
            const acts = [
                ...rawData.procurements.map(p => ({
                    t:'in', id: p.id, d: p.date, n: p.item_name, v: `+${parseFloat(p.qty)} ${p.unit}`
                })),
                ...rawData.transactions.map(t => {
                    const p = rawData.procurements.find(x => x.id == t.procurement_id);
                    return {
                        t:'out', id: t.id, d: t.date, n: p ? p.item_name : 'Item Terhapus', v: `-${parseFloat(t.qty)} ${p ? p.unit : ''}`
                    };
                })
            ].sort((a,b) => {
                const da = new Date(a.d);
                const db = new Date(b.d);
                // Urutkan tanggal DESC, jika tanggal sama, gunakan ID DESC (Data input terakhir)
                if(da.getTime() !== db.getTime()) return db - da;
                return b.id - a.id; 
            }).slice(0, 6);

            document.getElementById('recent-activity').innerHTML = acts.map(a => `
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full flex-shrink-0 flex items-center justify-center ${a.t==='in'?'bg-emerald-100 text-emerald-600':'bg-orange-100 text-orange-600'}">
                        <i class="fa-solid ${a.t==='in'?'fa-download':'fa-upload'}"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-800 truncate" title="${a.n}">${a.n}</p>
                        <p class="text-xs text-gray-400">${a.d} • ${a.t==='in'?'Masuk':'Keluar'}</p>
                    </div>
                    <span class="font-bold text-sm ${a.t==='in'?'text-emerald-600':'text-orange-600'} whitespace-nowrap">${a.v}</span>
                </div>
            `).join('') || '<div class="text-center text-gray-400 text-sm">Belum ada aktivitas.</div>';
        }

        function updateCharts(labels, d1, d2) {
            // Trend Chart
            const ctx1 = document.getElementById('trendChart').getContext('2d');
            if(charts.trend) charts.trend.destroy();
            
            const grad1 = ctx1.createLinearGradient(0,0,0,400); grad1.addColorStop(0, '#34d399'); grad1.addColorStop(1, '#059669');
            const grad2 = ctx1.createLinearGradient(0,0,0,400); grad2.addColorStop(0, '#fb923c'); grad2.addColorStop(1, '#ea580c');

            charts.trend = new Chart(ctx1, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        { label: 'Masuk (Rp)', data: d1, backgroundColor: '#10b981', borderRadius: 4, barPercentage: 0.6 },
                        { label: 'Keluar (Rp)', data: d2, backgroundColor: '#f97316', borderRadius: 4, barPercentage: 0.6 }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { callback: v => v/1000000 + 'Jt' } }, x: { grid: { display: false } } }
                }
            });

            // Category Chart
            const ctx2 = document.getElementById('categoryChart').getContext('2d');
            if(charts.cat) charts.cat.destroy();

            const catVals = {};
            rawData.procurements.forEach(p => {
                const out = rawData.transactions.filter(t => t.procurement_id == p.id).reduce((a,b)=>a+b.qty,0);
                if(p.qty-out > 0) {
                    const cName = rawData.categories.find(c => c.id == p.category_id)?.name || 'Lainnya';
                    catVals[cName] = (catVals[cName]||0) + ((p.qty-out)*p.price);
                }
            });
            const sCats = Object.entries(catVals).sort((a,b)=>b[1]-a[1]).slice(0,5);
            const colors = ['#3b82f6','#8b5cf6','#ec4899','#f43f5e','#f59e0b'];

            charts.cat = new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: sCats.map(x=>x[0]),
                    datasets: [{ data: sCats.map(x=>x[1]), backgroundColor: colors, borderWidth: 0, hoverOffset: 10 }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, cutout: '75%' }
            });

            const totalVal = sCats.reduce((a,b)=>a+b[1],0);
            document.getElementById('cat-legend').innerHTML = sCats.map((x,i) => `
                <div class="flex justify-between items-center text-xs">
                    <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full" style="background:${colors[i]}"></span> <span class="truncate max-w-[100px] text-gray-600">${x[0]}</span></div>
                    <span class="font-bold text-gray-800">${totalVal > 0 ? ((x[1]/totalVal)*100).toFixed(1) : 0}%</span>
                </div>
            `).join('');
        }

        loadData();
    </script>
</body>
</html>