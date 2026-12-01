<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$fullname = $_SESSION['fullname'] ?? 'Pengguna';
$role = $_SESSION['role'] ?? 'staff';
$hour = (int) date('G');
$greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --ink: #111111;
            --paper: #fbf7ef;
            --mint: #a7f3d0;
            --sky: #93c5fd;
            --pink: #f9a8d4;
            --lime: #d9f99d;
            --amber: #fde68a;
            --coral: #fb7185;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Inter, system-ui, sans-serif;
        }

        .display-font {
            font-family: "Space Grotesk", Inter, sans-serif;
        }

        .neo-bg {
            background:
                linear-gradient(90deg, rgba(17, 17, 17, .055) 1px, transparent 1px),
                linear-gradient(rgba(17, 17, 17, .055) 1px, transparent 1px),
                radial-gradient(circle at 12% 8%, rgba(251, 113, 133, .28), transparent 28%),
                radial-gradient(circle at 88% 4%, rgba(147, 197, 253, .36), transparent 30%),
                radial-gradient(circle at 70% 88%, rgba(167, 243, 208, .34), transparent 32%),
                var(--paper);
            background-size: 32px 32px, 32px 32px, auto, auto, auto, auto;
        }

        .neo-card {
            background: rgba(255, 255, 255, .82);
            border: 2px solid var(--ink);
            border-radius: 18px;
            box-shadow: 7px 7px 0 var(--ink);
            backdrop-filter: blur(16px) saturate(145%);
            -webkit-backdrop-filter: blur(16px) saturate(145%);
        }

        .neo-panel {
            background: rgba(255, 255, 255, .68);
            border: 2px solid var(--ink);
            border-radius: 16px;
            box-shadow: 5px 5px 0 var(--ink);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .neo-button {
            border: 2px solid var(--ink);
            border-radius: 12px;
            box-shadow: 4px 4px 0 var(--ink);
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .neo-button:hover {
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0 var(--ink);
        }

        .neo-button:active {
            transform: translate(4px, 4px);
            box-shadow: 0 0 0 var(--ink);
        }

        .liquid-glass {
            background: rgba(255, 255, 255, .46);
            border: 1px solid rgba(255, 255, 255, .65);
            backdrop-filter: blur(18px) saturate(165%);
        }

        .stat-chip {
            border: 2px solid var(--ink);
            border-radius: 999px;
            box-shadow: 3px 3px 0 var(--ink);
        }

        .table-row:hover {
            background: rgba(255, 255, 255, .6);
        }

        .spin-anim {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Approval card blink */
        @keyframes approval-pulse {

            0%,
            100% {
                background-color: rgba(251, 113, 133, .22);
                box-shadow: inset 0 0 0 0 transparent;
            }

            50% {
                background-color: rgba(251, 113, 133, .6);
                box-shadow: inset 0 0 32px rgba(251, 113, 133, .3);
            }
        }

        @keyframes approval-icon-bounce {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
            }

            25% {
                transform: scale(1.15) rotate(-6deg);
            }

            50% {
                transform: scale(1.25) rotate(0deg);
            }

            75% {
                transform: scale(1.15) rotate(6deg);
            }
        }

        @keyframes approval-number-pop {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.08);
            }
        }

        @keyframes dot-ping {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.6);
                opacity: .4;
            }
        }

        @keyframes subtitle-fade {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: .45;
            }
        }

        .approval-blink {
            animation: approval-pulse 1.4s ease-in-out infinite;
            position: relative;
            display: flex !important;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .approval-blink .approval-icon {
            animation: approval-icon-bounce 1.8s ease-in-out infinite;
            font-size: 2rem;
        }

        .approval-blink .approval-label {
            font-size: 0.8rem;
            letter-spacing: 0.18em;
        }

        .approval-blink .approval-number {
            font-size: 3.5rem;
            line-height: 1.1;
            animation: approval-number-pop 1.4s ease-in-out infinite;
        }

        .approval-blink .approval-sub {
            display: block !important;
            animation: subtitle-fade 1.4s ease-in-out infinite;
        }

        .approval-blink::after {
            content: '';
            position: absolute;
            top: 8px;
            right: 8px;
            width: 11px;
            height: 11px;
            background: #fb7185;
            border: 2px solid var(--ink);
            border-radius: 50%;
            animation: dot-ping 1.4s ease-in-out infinite;
        }

        .approval-sub {
            display: none;
        }

        @media (max-width: 768px) {

            .neo-card,
            .neo-panel {
                box-shadow: 4px 4px 0 var(--ink);
            }
        }
    </style>
</head>

<body class="flex h-screen overflow-hidden neo-bg text-neutral-950">
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 h-screen overflow-y-auto">
        <header class="sticky top-0 z-30 border-b-2 border-black liquid-glass">
            <div
                class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 md:px-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()" class="neo-button bg-white px-3 py-2 md:hidden"
                        aria-label="Buka menu">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-neutral-700">Inventaris KOMIDAG
                        </p>
                        <h1 class="display-font text-3xl font-black leading-tight md:text-5xl"><?php echo $greeting; ?>,
                            <?php echo htmlspecialchars($fullname); ?>
                        </h1>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button onclick="openSearch()" class="neo-button bg-white px-4 py-3 text-left text-sm font-black">
                        <i class="fa-solid fa-magnifying-glass mr-2"></i>Cari barang
                    </button>
                    <div class="stat-chip bg-amber-200 px-4 py-2 text-sm font-black">
                        <i class="fa-regular fa-calendar mr-1"></i><?php echo date('d M Y'); ?>
                    </div>
                    <button onclick="loadDashboard()" id="btn-refresh"
                        class="neo-button bg-lime-200 px-4 py-3 text-sm font-black">
                        <i class="fa-solid fa-arrows-rotate mr-2" id="icon-refresh"></i>Refresh
                    </button>
                </div>
            </div>
        </header>

        <section class="mx-auto max-w-7xl space-y-6 px-4 py-6 md:px-8">
            <div class="neo-card overflow-hidden">
                <div class="grid gap-0 lg:grid-cols-[1.25fr_.75fr]">
                    <div class="border-b-2 border-black bg-white/55 p-5 md:border-b-0 md:border-r-2 md:p-7">
                        <div class="mb-5 flex flex-wrap items-center gap-3">
                            <span
                                class="stat-chip bg-pink-200 px-3 py-1 text-xs font-black uppercase tracking-wider"><?php echo htmlspecialchars($role); ?></span>
                            <span class="stat-chip bg-sky-200 px-3 py-1 text-xs font-black uppercase tracking-wider"
                                id="health-label">Memuat data</span>
                        </div>
                        <h2 class="display-font max-w-3xl text-3xl font-black leading-tight md:text-5xl">Pusat kontrol
                            barang dan alat tulis kantor Dinas Komidag.</h2>
                        <p class="mt-4 max-w-2xl text-sm font-semibold text-neutral-700 md:text-base">Pantau nilai,
                            stok, permintaan, dan mutasi barang.</p>
                    </div>
                    <div class="grid grid-cols-2 gap-0 bg-white/25">
                        <a href="request_admin.php" id="approval-card"
                            class="relative border-b-2 border-r-2 border-black p-5 transition hover:bg-rose-100 <?php echo $role === 'admin' ? '' : 'hidden'; ?>">
                            <i class="fa-solid fa-user-check mb-4 text-2xl approval-icon"></i>
                            <p class="text-xs font-black uppercase tracking-wider approval-label">Approval</p>
                            <p class="display-font text-3xl font-black approval-number" id="hero-pending">0</p>
                            <p class="mt-1 text-xs font-bold text-rose-600 approval-sub">Perlu Disetujui!</p>
                        </a>
                        <a href="<?php echo $role === 'admin' ? 'input.php' : 'request_user.php'; ?>"
                            class="border-b-2 border-black p-5 transition hover:bg-lime-100">
                            <i class="fa-solid fa-plus mb-4 text-2xl"></i>
                            <p class="text-xs font-black uppercase tracking-wider">
                                <?php echo $role === 'admin' ? 'Barang Masuk' : 'Request Baru'; ?>
                            </p>
                            <p class="text-sm font-bold">Buka halaman</p>
                        </a>
                        <a href="lap_stok_kritis.php"
                            class="border-r-2 border-black p-5 transition hover:bg-amber-100 <?php echo $role === 'admin' ? '' : 'hidden'; ?>">
                            <i class="fa-solid fa-triangle-exclamation mb-4 text-2xl"></i>
                            <p class="text-xs font-black uppercase tracking-wider">Stok Kritis</p>
                            <p class="display-font text-3xl font-black" id="hero-critical">0</p>
                        </a>
                        <a href="laporan.php"
                            class="p-5 transition hover:bg-sky-100 <?php echo $role === 'admin' ? '' : 'col-span-2'; ?>">
                            <i class="fa-solid fa-chart-line mb-4 text-2xl"></i>
                            <p class="text-xs font-black uppercase tracking-wider">Laporan</p>
                            <p class="text-sm font-bold">Analisa data</p>
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4" id="stats-grid">
                <article class="neo-panel bg-sky-100 p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-black uppercase tracking-wider">Nilai Aset Aktif</p>
                            <h3 class="display-font mt-3 text-3xl font-black" id="stat-asset">Rp 0</h3>
                        </div>
                        <span class="rounded-full border-2 border-black bg-white px-3 py-2"><i
                                class="fa-solid fa-vault"></i></span>
                    </div>
                    <p class="mt-4 text-xs font-bold text-neutral-700" id="stat-asset-sub">Sisa stok bernilai.</p>
                </article>

                <article class="neo-panel bg-lime-100 p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-black uppercase tracking-wider">Barang Tersedia</p>
                            <h3 class="display-font mt-3 text-3xl font-black" id="stat-available">0</h3>
                        </div>
                        <span class="rounded-full border-2 border-black bg-white px-3 py-2"><i
                                class="fa-solid fa-boxes-stacked"></i></span>
                    </div>
                    <p class="mt-4 text-xs font-bold text-neutral-700" id="stat-available-sub">SKU dengan stok positif.
                    </p>
                </article>

                <article class="neo-panel bg-rose-100 p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-black uppercase tracking-wider">Stok Kritis</p>
                            <h3 class="display-font mt-3 text-3xl font-black" id="stat-critical">0</h3>
                        </div>
                        <span class="rounded-full border-2 border-black bg-white px-3 py-2"><i
                                class="fa-solid fa-bolt"></i></span>
                    </div>
                    <p class="mt-4 text-xs font-bold text-neutral-700">Sisa stok di bawah 10 unit.</p>
                </article>

                <article class="neo-panel bg-amber-100 p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-black uppercase tracking-wider">
                                <?php echo $role === 'admin' ? 'Permintaan Pending' : 'Request Saya'; ?>
                            </p>
                            <h3 class="display-font mt-3 text-3xl font-black" id="stat-requests">0</h3>
                        </div>
                        <span class="rounded-full border-2 border-black bg-white px-3 py-2"><i
                                class="fa-solid fa-inbox"></i></span>
                    </div>
                    <p class="mt-4 text-xs font-bold text-neutral-700" id="stat-requests-sub">Perlu tindak lanjut.</p>
                </article>
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                <section class="neo-card p-5 xl:col-span-2 md:p-6">
                    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="display-font text-2xl font-black">Arus Barang Bulanan</h2>
                            <p class="text-sm font-semibold text-neutral-600">Masuk vs keluar berdasarkan tahun pilihan.
                            </p>
                        </div>
                        <select id="yearFilter" onchange="renderDashboard()"
                            class="neo-button bg-white px-4 py-2 text-sm font-black outline-none"></select>
                    </div>
                    <div class="h-72">
                        <canvas id="flowChart"></canvas>
                    </div>
                </section>

                <section class="neo-card overflow-hidden">
                    <div class="border-b-2 border-black bg-lime-200 p-5">
                        <h2 class="display-font text-2xl font-black">Sinyal Operasional</h2>
                        <p class="text-sm font-semibold text-neutral-700">Ringkasan cepat untuk tindak lanjut.</p>
                    </div>
                    <div id="signal-list" class="divide-y-2 divide-black"></div>
                </section>
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                <section class="neo-card overflow-hidden xl:col-span-2">
                    <div
                        class="flex flex-col gap-3 border-b-2 border-black bg-white/55 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="display-font text-2xl font-black">
                                <?php echo $role === 'admin' ? 'Prioritas Restock' : 'Rekomendasi Barang Tersedia'; ?>
                            </h2>
                            <p class="text-sm font-semibold text-neutral-600">
                                <?php echo $role === 'admin' ? 'Urut dari stok paling rawan.' : 'Barang yang stoknya masih bisa diajukan.'; ?>
                            </p>
                        </div>
                        <a href="<?php echo $role === 'admin' ? 'lap_stok_kritis.php' : 'request_user.php'; ?>"
                            class="neo-button bg-lime-200 px-4 py-2 text-center text-sm font-black">Buka detail</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[680px] text-left text-sm">
                            <thead class="border-b-2 border-black bg-neutral-950 text-white">
                                <tr>
                                    <th class="p-4">Barang</th>
                                    <th class="p-4">Kategori</th>
                                    <th class="p-4">Sisa</th>
                                    <th class="p-4">Nilai</th>
                                    <th class="p-4">Status</th>
                                </tr>
                            </thead>
                            <tbody id="priority-list"></tbody>
                        </table>
                    </div>
                </section>

                <section class="neo-card overflow-hidden">
                    <div class="border-b-2 border-black bg-white/55 p-5">
                        <h2 class="display-font text-2xl font-black">Aktivitas Terbaru</h2>
                        <p class="text-sm font-semibold text-neutral-600">Permintaan dan transaksi terakhir.</p>
                    </div>
                    <div id="activity-list" class="max-h-[430px] overflow-y-auto p-4"></div>
                </section>
            </div>

            <?php if ($role !== 'admin'): ?>
                <section class="neo-card overflow-hidden">
                    <div
                        class="flex flex-col gap-3 border-b-2 border-black bg-white/55 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="display-font text-2xl font-black">Riwayat Permintaan Saya</h2>
                            <p class="text-sm font-semibold text-neutral-600">Status pengajuan barang terbaru.</p>
                        </div>
                        <a href="request_user.php"
                            class="neo-button bg-sky-200 px-4 py-2 text-center text-sm font-black">Request baru</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[620px] text-left text-sm">
                            <thead class="border-b-2 border-black bg-neutral-950 text-white">
                                <tr>
                                    <th class="p-4">Tanggal</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4">Catatan Admin</th>
                                    <th class="p-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="staff-history"></tbody>
                        </table>
                    </div>
                </section>
            <?php endif; ?>
        </section>
    </main>

    <div id="searchOverlay"
        class="fixed inset-0 z-[80] hidden items-start justify-center bg-black/45 px-4 pt-[12vh] backdrop-blur-sm"
        onclick="closeSearch(event)">
        <div class="neo-card w-full max-w-2xl overflow-hidden" onclick="event.stopPropagation()">
            <div class="flex items-center gap-3 border-b-2 border-black bg-white p-4">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input id="globalSearchInput" oninput="handleGlobalSearch(this.value)"
                    class="w-full bg-transparent text-base font-bold outline-none"
                    placeholder="Cari nama barang, kategori, unit, atau catatan..." autocomplete="off">
                <button onclick="closeSearch()" class="neo-button bg-rose-100 px-3 py-1 text-xs font-black">ESC</button>
            </div>
            <div id="searchResults" class="max-h-[55vh] overflow-y-auto bg-white/80 p-3">
                <div class="p-8 text-center text-sm font-bold text-neutral-500">Ketik minimal 2 karakter.</div>
            </div>
        </div>
    </div>

    <div id="detailModal"
        class="fixed inset-0 z-[90] hidden items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
        <div class="neo-card max-h-[80vh] w-full max-w-2xl overflow-hidden bg-white">
            <div class="flex items-center justify-between border-b-2 border-black bg-sky-200 p-4">
                <h3 class="display-font text-xl font-black">Detail Permintaan</h3>
                <button onclick="closeDetail()" class="neo-button bg-white px-3 py-1"><i
                        class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[520px] text-sm">
                    <thead class="bg-neutral-950 text-white">
                        <tr>
                            <th class="p-3 text-left">Barang</th>
                            <th class="p-3 text-center">Req</th>
                            <th class="p-3 text-center">Approve</th>
                            <th class="p-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody id="modal-items"></tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const USER_ROLE = <?php echo json_encode($role); ?>;
        const USER_FULLNAME = <?php echo json_encode($fullname); ?>;
        const LOW_STOCK_LIMIT = 10;
        const CRITICAL_LIMIT = 5;
        let dashboardData = { categories: [], procurements: [], transactions: [], requests: [], request_items: [] };
        let flowChart = null;
        let searchTimeout = null;

        const rupiah = (value) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(Number(value || 0));
        const numberFmt = (value) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(Number(value || 0));
        const safeDate = (value) => {
            const date = new Date(value);
            return Number.isNaN(date.getTime()) ? null : date;
        };

        function initYears() {
            const select = document.getElementById('yearFilter');
            const currentYear = new Date().getFullYear();
            select.innerHTML = '';
            for (let year = currentYear; year >= currentYear - 6; year--) {
                select.add(new Option(year, year));
            }
        }

        function normalizeData(data) {
            const categories = (data.categories || []).map(cat => ({ ...cat, id: String(cat.id) }));
            const procurements = (data.procurements || []).map(item => {
                const date = safeDate(item.date);
                return {
                    ...item,
                    id: String(item.id),
                    category_id: String(item.category_id),
                    qty: parseFloat(item.qty) || 0,
                    price: parseFloat(item.price) || 0,
                    year: date ? date.getFullYear() : null,
                    month: date ? date.getMonth() : null
                };
            });
            const transactions = (data.transactions || []).map(item => {
                const date = safeDate(item.date);
                return {
                    ...item,
                    id: String(item.id),
                    procurement_id: String(item.procurement_id),
                    qty: parseFloat(item.qty) || 0,
                    year: date ? date.getFullYear() : null,
                    month: date ? date.getMonth() : null
                };
            });
            return {
                categories,
                procurements,
                transactions,
                requests: data.requests || [],
                request_items: data.request_items || []
            };
        }

        function buildInventory() {
            const transactionMap = dashboardData.transactions.reduce((map, trans) => {
                map[trans.procurement_id] = (map[trans.procurement_id] || 0) + trans.qty;
                return map;
            }, {});
            const categoryMap = dashboardData.categories.reduce((map, cat) => {
                map[cat.id] = cat.name || 'Tanpa kategori';
                return map;
            }, {});

            return dashboardData.procurements.map(item => {
                const used = transactionMap[item.id] || 0;
                const remain = item.qty - used;
                return {
                    ...item,
                    used,
                    remain,
                    assetValue: Math.max(remain, 0) * item.price,
                    categoryName: categoryMap[item.category_id] || 'Tanpa kategori'
                };
            });
        }

        async function loadDashboard() {
            const refreshIcon = document.getElementById('icon-refresh');
            const refreshBtn = document.getElementById('btn-refresh');
            refreshIcon.classList.add('spin-anim');
            refreshBtn.disabled = true;

            try {
                const res = await fetch('api.php?action=get_all');
                const data = await res.json();
                if (data.status === 'error') throw new Error(data.msg || 'Gagal memuat data');
                dashboardData = normalizeData(data);
                window._dashData = dashboardData;
                renderDashboard();
                if (USER_ROLE !== 'admin') await loadStaffHistory();
            } catch (error) {
                console.error(error);
                alert('Gagal mengambil data dashboard.');
            } finally {
                refreshIcon.classList.remove('spin-anim');
                refreshBtn.disabled = false;
            }
        }

        function renderDashboard() {
            const selectedYear = parseInt(document.getElementById('yearFilter').value, 10);
            const inventory = buildInventory();
            const availableItems = inventory.filter(item => item.remain > 0);
            const criticalItems = inventory.filter(item => item.remain > 0 && item.remain < LOW_STOCK_LIMIT);
            const totalAsset = availableItems.reduce((sum, item) => sum + item.assetValue, 0);
            const pendingRequests = dashboardData.requests.filter(req => req.status === 'pending');
            const myRequests = dashboardData.requests.filter(req => (req.user_name || '').toLowerCase() === USER_FULLNAME.toLowerCase());
            const monthNow = new Date().getMonth();
            const yearNow = new Date().getFullYear();
            const monthOut = dashboardData.transactions.filter(item => item.month === monthNow && item.year === yearNow).length;

            document.getElementById('stat-asset').textContent = rupiah(totalAsset);
            document.getElementById('stat-asset-sub').textContent = `${availableItems.length} batch masih bernilai.`;
            document.getElementById('stat-available').textContent = `${availableItems.length} item`;
            document.getElementById('stat-available-sub').textContent = `${numberFmt(availableItems.reduce((sum, item) => sum + Math.max(item.remain, 0), 0))} total unit tersisa.`;
            document.getElementById('stat-critical').textContent = `${criticalItems.length} item`;
            document.getElementById('stat-requests').textContent = USER_ROLE === 'admin' ? pendingRequests.length : myRequests.length;
            document.getElementById('stat-requests-sub').textContent = USER_ROLE === 'admin' ? `${monthOut} transaksi keluar bulan ini.` : 'Total riwayat pengajuan.';
            document.getElementById('hero-pending').textContent = pendingRequests.length;
            const approvalCard = document.getElementById('approval-card');
            if (approvalCard) {
                if (pendingRequests.length > 0) {
                    approvalCard.classList.add('approval-blink');
                } else {
                    approvalCard.classList.remove('approval-blink');
                }
            }
            document.getElementById('hero-critical').textContent = criticalItems.filter(item => item.remain < CRITICAL_LIMIT).length;
            document.getElementById('health-label').textContent = criticalItems.length ? `${criticalItems.length} stok perlu dicek` : 'Stok terlihat aman';

            renderFlowChart(selectedYear);
            renderOperationalSignals(inventory, pendingRequests, monthOut);
            renderPriorityList(USER_ROLE === 'admin' ? criticalItems : availableItems.slice().sort((a, b) => a.remain - b.remain));
            renderActivities(inventory);
        }

        function renderFlowChart(year) {
            const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const incoming = Array(12).fill(0);
            const outgoing = Array(12).fill(0);

            dashboardData.procurements.forEach(item => {
                if (item.year === year && item.month !== null) incoming[item.month] += item.qty;
            });
            dashboardData.transactions.forEach(item => {
                if (item.year === year && item.month !== null) outgoing[item.month] += item.qty;
            });

            const ctx = document.getElementById('flowChart');
            const chartData = {
                labels,
                datasets: [
                    { label: 'Masuk', data: incoming, backgroundColor: '#a7f3d0', borderColor: '#111111', borderWidth: 2, borderRadius: 8 },
                    { label: 'Keluar', data: outgoing, backgroundColor: '#f9a8d4', borderColor: '#111111', borderWidth: 2, borderRadius: 8 }
                ]
            };

            if (!flowChart) {
                flowChart = new Chart(ctx, {
                    type: 'bar',
                    data: chartData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { labels: { color: '#111111', font: { weight: 'bold' } } } },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: '#111111', font: { weight: 'bold' } } },
                            y: { beginAtZero: true, grid: { color: 'rgba(17,17,17,.1)' }, ticks: { color: '#111111', font: { weight: 'bold' } } }
                        }
                    }
                });
            } else {
                flowChart.data = chartData;
                flowChart.update();
            }
        }

        function renderOperationalSignals(inventory, pendingRequests, monthOut) {
            const emptyCount = inventory.filter(item => item.remain <= 0).length;
            const lowCount = inventory.filter(item => item.remain > 0 && item.remain < LOW_STOCK_LIMIT).length;
            const highValue = inventory.slice().sort((a, b) => b.assetValue - a.assetValue)[0];
            const rows = [
                { icon: 'fa-ban', tone: 'bg-rose-200', title: 'Batch Kosong', value: `${emptyCount} batch`, meta: 'Cek restock atau padanan stok.', href: 'lap_stok_kritis.php' },
                { icon: 'fa-triangle-exclamation', tone: 'bg-amber-200', title: 'Stok Rendah', value: `${lowCount} batch`, meta: `Batas dashboard < ${LOW_STOCK_LIMIT} unit.`, href: 'lap_stok_kritis.php' },
                { icon: 'fa-inbox', tone: 'bg-sky-200', title: 'Approval Pending', value: `${pendingRequests.length} request`, meta: USER_ROLE === 'admin' ? 'Perlu diproses admin.' : 'Pantau status request.', href: USER_ROLE === 'admin' ? 'request_admin.php' : 'request_user.php' },
                { icon: 'fa-arrow-right-from-bracket', tone: 'bg-lime-200', title: 'Transaksi Bulan Ini', value: `${monthOut} kali`, meta: 'Frekuensi barang keluar.', href: 'rekap_barang_keluar.php' }
            ];
            if (highValue) {
                rows.push({ icon: 'fa-vault', tone: 'bg-pink-200', title: 'Aset Terbesar', value: highValue.item_name, meta: rupiah(highValue.assetValue), href: 'laporan.php' });
            }

            document.getElementById('signal-list').innerHTML = rows.map(row => `
                <a href="${row.href}" class="flex items-start gap-3 p-4 transition hover:bg-white/65">
                    <span class="${row.tone} flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border-2 border-black shadow-[3px_3px_0_#111]"><i class="fa-solid ${row.icon}"></i></span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-xs font-black uppercase tracking-wider text-neutral-500">${row.title}</span>
                        <span class="block truncate font-black text-black">${row.value}</span>
                        <span class="block text-xs font-bold text-neutral-600">${row.meta}</span>
                    </span>
                    <i class="fa-solid fa-arrow-right mt-2"></i>
                </a>
            `).join('');
        }

        function renderPriorityList(items) {
            const tbody = document.getElementById('priority-list');
            const sorted = items.slice().sort((a, b) => a.remain - b.remain).slice(0, 8);
            if (!sorted.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="p-6 text-center font-bold text-neutral-500">Tidak ada item prioritas saat ini.</td></tr>';
                return;
            }

            tbody.innerHTML = sorted.map(item => {
                const status = item.remain <= 0 ? ['Kosong', 'bg-rose-200'] : item.remain < CRITICAL_LIMIT ? ['Kritis', 'bg-rose-200'] : item.remain < LOW_STOCK_LIMIT ? ['Rendah', 'bg-amber-200'] : ['Tersedia', 'bg-lime-200'];
                return `
                    <tr class="table-row border-b-2 border-black last:border-b-0">
                        <td class="p-4 font-black">${item.item_name}</td>
                        <td class="p-4 font-semibold text-neutral-700">${item.categoryName}</td>
                        <td class="p-4 font-black">${numberFmt(Math.max(item.remain, 0))} ${item.unit || ''}</td>
                        <td class="p-4 font-semibold">${rupiah(item.assetValue)}</td>
                        <td class="p-4"><span class="stat-chip ${status[1]} px-3 py-1 text-xs font-black">${status[0]}</span></td>
                    </tr>
                `;
            }).join('');
        }

        function renderActivities(inventory) {
            const procMap = inventory.reduce((map, item) => { map[item.id] = item; return map; }, {});
            const transActivities = dashboardData.transactions.slice(0, 5).map(item => ({
                type: 'Keluar',
                icon: 'fa-arrow-up-right-from-square',
                color: 'bg-pink-200',
                title: procMap[item.procurement_id]?.item_name || 'Barang keluar',
                meta: `${numberFmt(item.qty)} ${procMap[item.procurement_id]?.unit || ''} - ${item.date || '-'}`
            }));
            const requestActivities = dashboardData.requests.slice(0, 5).map(item => ({
                type: item.status || 'request',
                icon: 'fa-inbox',
                color: item.status === 'pending' ? 'bg-amber-200' : item.status === 'approved' ? 'bg-lime-200' : 'bg-sky-200',
                title: item.user_name || 'Permintaan barang',
                meta: `${item.request_date || '-'} - ${item.admin_note || 'Tanpa catatan'}`
            }));
            const activities = [...requestActivities, ...transActivities].slice(0, 8);
            const wrap = document.getElementById('activity-list');
            wrap.innerHTML = activities.length ? activities.map(item => `
                <div class="mb-3 rounded-2xl border-2 border-black bg-white/75 p-3">
                    <div class="flex items-start gap-3">
                        <span class="${item.color} flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 border-black"><i class="fa-solid ${item.icon}"></i></span>
                        <div class="min-w-0">
                            <p class="text-xs font-black uppercase tracking-wider text-neutral-500">${item.type}</p>
                            <p class="truncate font-black">${item.title}</p>
                            <p class="text-xs font-semibold text-neutral-600">${item.meta}</p>
                        </div>
                    </div>
                </div>
            `).join('') : '<div class="p-6 text-center text-sm font-bold text-neutral-500">Belum ada aktivitas.</div>';
        }

        async function loadStaffHistory() {
            const tbody = document.getElementById('staff-history');
            if (!tbody) return;
            try {
                const data = await fetch('api.php?action=get_user_history').then(res => res.json());
                if (!data.length) {
                    tbody.innerHTML = '<tr><td colspan="4" class="p-6 text-center font-bold text-neutral-500">Belum ada riwayat permintaan.</td></tr>';
                    return;
                }
                tbody.innerHTML = data.slice(0, 8).map(item => {
                    const badge = item.status === 'pending' ? 'bg-amber-200' : item.status === 'approved' ? 'bg-lime-200' : item.status === 'rejected' ? 'bg-rose-200' : 'bg-sky-200';
                    return `
                        <tr class="border-b-2 border-black last:border-b-0">
                            <td class="p-4 font-bold">${item.request_date}</td>
                            <td class="p-4"><span class="stat-chip ${badge} px-3 py-1 text-xs font-black uppercase">${item.status}</span></td>
                            <td class="p-4 font-semibold text-neutral-700">${item.admin_note || '-'}</td>
                            <td class="p-4 text-center"><button onclick="openDetail(${item.id})" class="neo-button bg-white px-3 py-1 text-xs font-black">Detail</button></td>
                        </tr>
                    `;
                }).join('');
            } catch (error) {
                tbody.innerHTML = '<tr><td colspan="4" class="p-6 text-center font-bold text-rose-600">Gagal memuat riwayat.</td></tr>';
            }
        }

        async function openDetail(id) {
            const modal = document.getElementById('detailModal');
            const tbody = document.getElementById('modal-items');
            tbody.innerHTML = '<tr><td colspan="4" class="p-5 text-center font-bold">Memuat...</td></tr>';
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            try {
                const items = await fetch(`api.php?action=get_request_detail&id=${id}`).then(res => res.json());
                tbody.innerHTML = items.map(item => `
                    <tr class="border-b-2 border-black last:border-b-0">
                        <td class="p-3 font-black">${item.item_name}</td>
                        <td class="p-3 text-center font-bold">${numberFmt(item.qty_req)}</td>
                        <td class="p-3 text-center font-bold">${numberFmt(item.qty_approved)}</td>
                        <td class="p-3 text-center font-black uppercase">${item.status}</td>
                    </tr>
                `).join('');
            } catch (error) {
                tbody.innerHTML = '<tr><td colspan="4" class="p-5 text-center font-bold text-rose-600">Gagal memuat detail.</td></tr>';
            }
        }

        function closeDetail() {
            document.getElementById('detailModal').classList.add('hidden');
            document.getElementById('detailModal').classList.remove('flex');
        }

        function openSearch() {
            const overlay = document.getElementById('searchOverlay');
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            setTimeout(() => document.getElementById('globalSearchInput').focus(), 50);
        }

        function closeSearch(event) {
            if (event && event.target && event.target.id !== 'searchOverlay') return;
            const overlay = document.getElementById('searchOverlay');
            overlay.classList.add('hidden');
            overlay.classList.remove('flex');
            document.getElementById('globalSearchInput').value = '';
            document.getElementById('searchResults').innerHTML = '<div class="p-8 text-center text-sm font-bold text-neutral-500">Ketik minimal 2 karakter.</div>';
        }

        function handleGlobalSearch(query) {
            clearTimeout(searchTimeout);
            const results = document.getElementById('searchResults');
            if (query.trim().length < 2) {
                results.innerHTML = '<div class="p-8 text-center text-sm font-bold text-neutral-500">Ketik minimal 2 karakter.</div>';
                return;
            }

            searchTimeout = setTimeout(() => {
                const q = query.toLowerCase();
                const matched = buildInventory().filter(item =>
                    (item.item_name || '').toLowerCase().includes(q) ||
                    (item.categoryName || '').toLowerCase().includes(q) ||
                    (item.unit || '').toLowerCase().includes(q) ||
                    (item.note || '').toLowerCase().includes(q)
                ).slice(0, 12);

                results.innerHTML = matched.length ? matched.map(item => `
                    <a href="${USER_ROLE === 'admin' ? 'laporan.php' : 'request_user.php?search=' + encodeURIComponent(item.item_name)}" class="mb-2 flex items-center gap-3 rounded-2xl border-2 border-black bg-white p-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border-2 border-black bg-sky-200"><i class="fa-solid fa-box"></i></span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-black">${item.item_name}</span>
                            <span class="block truncate text-xs font-semibold text-neutral-600">${item.categoryName} - ${item.unit || '-'}</span>
                        </span>
                        <span class="text-right text-xs font-black">${numberFmt(Math.max(item.remain, 0))}<br><span class="font-semibold text-neutral-500">sisa</span></span>
                    </a>
                `).join('') : '<div class="p-8 text-center text-sm font-bold text-neutral-500">Barang tidak ditemukan.</div>';
            }, 150);
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
                event.preventDefault();
                openSearch();
            }
            if (event.key === 'Escape') closeSearch();
        });

        document.addEventListener('DOMContentLoaded', () => {
            initYears();
            loadDashboard();
        });
    </script>
</body>

</html>