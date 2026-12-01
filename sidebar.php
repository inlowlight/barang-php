<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// 1. Cek Login Global
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 2. Cek Akses Halaman (Proteksi)
$currentPage = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? 'staff';

// UPDATE: Tambahkan halaman laporan ke daftar akses Admin agar tidak ter-redirect
$adminPages = [
    'users.php', 'master_kategori.php', 'input.php', 'output.php', 'hapus_harian.php', 'import_data.php', 'request_admin.php',
    'laporan.php', 'laporan_persediaan.php', 'laporan_penpeng.php', 'laporan_ringkasan.php', 'laporan_pengadaan.php', 'lap_stok_kritis.php',
    'rekap_barang_keluar.php'
];

// Jika staff mencoba akses halaman admin
if($role == 'staff' && in_array($currentPage, $adminPages)) {
    header("Location: index.php"); // Redirect ke Dashboard User
    exit;
}
?>

<!-- TOAST CONTAINER (GLOBAL) -->
<div id="toast-container" class="fixed top-5 right-5 z-[9999] flex flex-col gap-2 pointer-events-none"></div>

<!-- ANNOUNCEMENT BANNER (GLOBAL) -->
<?php
$__annFile = __DIR__ . '/announcement.json';
if(file_exists($__annFile)) {
    $__ann = json_decode(file_get_contents($__annFile), true);
    if(!empty($__ann['active']) && !empty($__ann['message'])) {
        $__typeStyles = [
            'info' => 'bg-sky-200 border-black text-black',
            'warning' => 'bg-amber-200 border-black text-black',
            'maintenance' => 'bg-pink-200 border-black text-black'
        ];
        $__typeIcons = ['info' => 'fa-info-circle', 'warning' => 'fa-triangle-exclamation', 'maintenance' => 'fa-wrench'];
        $__type = $__ann['type'] ?? 'info';
        $__style = $__typeStyles[$__type] ?? $__typeStyles['info'];
        $__icon = $__typeIcons[$__type] ?? 'fa-info-circle';
        echo '<div id="announcement-banner" class="fixed top-0 left-0 right-0 z-[9990] '.$__style.' border-b-2 px-4 py-3 text-sm font-black text-center shadow-[0_4px_0_#111]">';
        echo '<i class="fa-solid '.$__icon.' mr-1"></i> '.htmlspecialchars($__ann['message']);
        echo ' <button onclick="document.getElementById(\'announcement-banner\').style.display=\'none\';document.body.style.paddingTop=\'0\'" class="ml-3 opacity-60 hover:opacity-100"><i class="fa-solid fa-xmark"></i></button>';
        echo '</div>';
        echo '<script>document.body.style.paddingTop="44px";</script>';
    }
}
?>

<!-- TOAST SCRIPT (GLOBAL) -->
<script>
    function showToast(msg, type='success') {
        const container = document.getElementById('toast-container');
        const el = document.createElement('div');
        const colorClass = type === 'error' ? 'bg-rose-200 text-black' : 'bg-lime-200 text-black';
        const iconClass = type === 'error' ? 'fa-circle-xmark' : 'fa-circle-check';

        el.className = `${colorClass} px-6 py-4 rounded-xl shadow-[5px_5px_0_#111] transition-all duration-500 transform translate-x-full mb-2 text-sm font-black pointer-events-auto flex items-center gap-3 border-2 border-black`;
        el.innerHTML = `<i class="fa-solid ${iconClass} text-lg"></i> <span>${msg}</span>`;
        
        container.appendChild(el);
        requestAnimationFrame(() => el.classList.remove('translate-x-full'));
        setTimeout(() => {
            el.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => el.remove(), 500);
        }, 5000);
    }
    window.alert = function(msg) { showToast(msg, 'success'); };
</script>

<!-- Sidebar HTML -->
<style>
    .neo-sidebar-link {
        border: 2px solid transparent;
        border-radius: 14px;
        margin: 0 12px 6px;
        padding: 11px 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 900;
        color: #111;
        transition: transform .15s ease, background .15s ease, box-shadow .15s ease;
    }
    .neo-sidebar-link:hover {
        transform: translate(2px, 2px);
        background: rgba(255,255,255,.7);
        border-color: #111;
        box-shadow: 3px 3px 0 #111;
    }
    .neo-sidebar-link.active {
        background: #d9f99d;
        border-color: #111;
        box-shadow: 4px 4px 0 #111;
    }
    #sidebar nav a {
        border: 2px solid transparent !important;
        border-radius: 14px;
        margin: 0 12px 6px;
        padding: 11px 14px !important;
        display: flex !important;
        align-items: center;
        gap: 12px;
        color: #111 !important;
        font-weight: 900;
        background: transparent !important;
        transition: transform .15s ease, background .15s ease, box-shadow .15s ease;
    }
    #sidebar nav a:hover {
        transform: translate(2px, 2px);
        background: rgba(255,255,255,.75) !important;
        border-color: #111 !important;
        box-shadow: 3px 3px 0 #111;
    }
    #sidebar nav a.bg-slate-800,
    #sidebar nav a.active {
        background: #d9f99d !important;
        border-color: #111 !important;
        box-shadow: 4px 4px 0 #111;
    }
    #sidebar nav a[href*="logout"] {
        background: #fecdd3 !important;
    }
    #sidebar nav i {
        color: #111 !important;
    }
    #sidebar nav > div:not(.my-4) {
        margin: 18px 18px 8px !important;
        padding: 0 !important;
        font-size: 10px !important;
        letter-spacing: .18em;
        text-transform: uppercase;
        font-weight: 900 !important;
        color: #525252 !important;
    }
    #sidebar .my-4 {
        border-top: 2px solid #111 !important;
        margin: 18px 16px !important;
    }
    .neo-sidebar-title {
        margin: 18px 18px 8px;
        font-size: 10px;
        letter-spacing: .18em;
        text-transform: uppercase;
        font-weight: 900;
        color: #525252;
    }

    body {
        background:
            linear-gradient(90deg, rgba(17,17,17,.055) 1px, transparent 1px),
            linear-gradient(rgba(17,17,17,.055) 1px, transparent 1px),
            radial-gradient(circle at 10% 4%, rgba(249,168,212,.26), transparent 28%),
            radial-gradient(circle at 92% 6%, rgba(147,197,253,.32), transparent 30%),
            radial-gradient(circle at 74% 92%, rgba(167,243,208,.32), transparent 32%),
            #fbf7ef !important;
        background-size: 32px 32px, 32px 32px, auto, auto, auto, auto !important;
        color: #111 !important;
    }
    main { background: transparent !important; }
    main > header,
    main header.bg-white,
    main header[class*="bg-white"] {
        background: rgba(255,255,255,.58) !important;
        border-bottom: 2px solid #111 !important;
        box-shadow: 0 5px 0 #111 !important;
        backdrop-filter: blur(16px) saturate(150%);
        -webkit-backdrop-filter: blur(16px) saturate(150%);
    }
    main h1,
    main h2,
    main h3 {
        color: #111 !important;
        font-weight: 900 !important;
        letter-spacing: -0.015em;
    }
    main div.bg-white,
    main section.bg-white,
    main article.bg-white,
    main form.bg-white,
    main .shadow-lg,
    main .shadow-sm {
        background: rgba(255,255,255,.78) !important;
        border: 2px solid #111 !important;
        box-shadow: 5px 5px 0 #111 !important;
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
    }
    main table thead,
    main thead.bg-gray-100,
    main thead.bg-gray-50 {
        background: #111 !important;
        color: #fff !important;
        border-color: #111 !important;
    }
    main tbody tr { border-color: #111 !important; }
    main tbody tr:hover { background: rgba(217,249,157,.38) !important; }
    main input,
    main select,
    main textarea {
        border: 2px solid #111 !important;
        border-radius: 12px !important;
        background: rgba(255,255,255,.86) !important;
        color: #111 !important;
        box-shadow: 3px 3px 0 #111 !important;
    }
    main input:focus,
    main select:focus,
    main textarea:focus {
        outline: none !important;
        box-shadow: 4px 4px 0 #111 !important;
        background: #fff !important;
    }
    main button,
    main a[class*="bg-blue-"],
    main a[class*="bg-green-"],
    main a[class*="bg-red-"],
    main a[class*="bg-orange-"],
    main a[class*="bg-gray-"] {
        border: 2px solid #111 !important;
        border-radius: 12px !important;
        box-shadow: 4px 4px 0 #111 !important;
        font-weight: 900 !important;
        transition: transform .15s ease, box-shadow .15s ease, background .15s ease !important;
    }
    main button:hover,
    main a[class*="bg-blue-"]:hover,
    main a[class*="bg-green-"]:hover,
    main a[class*="bg-red-"]:hover,
    main a[class*="bg-orange-"]:hover,
    main a[class*="bg-gray-"]:hover {
        transform: translate(2px, 2px);
        box-shadow: 2px 2px 0 #111 !important;
    }
    main .bg-blue-600,
    main .hover\:bg-blue-700:hover { background: #93c5fd !important; color: #111 !important; }
    main .bg-green-600,
    main .hover\:bg-green-700:hover { background: #a7f3d0 !important; color: #111 !important; }
    main .bg-red-500,
    main .bg-red-600,
    main .hover\:bg-red-500:hover,
    main .hover\:bg-red-600:hover { background: #fda4af !important; color: #111 !important; }
    main .fixed .bg-white,
    main div[id*="Modal"] > div,
    main div[id*="modal"] > div {
        background: rgba(255,255,255,.92) !important;
        border: 2px solid #111 !important;
        box-shadow: 7px 7px 0 #111 !important;
        backdrop-filter: blur(16px);
    }
    body > div.fixed[id*="Modal"],
    body > div.fixed[id*="modal"] {
        background: rgba(17,17,17,.5) !important;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }
    body > div.fixed[id*="Modal"] > div,
    body > div.fixed[id*="modal"] > div,
    body > div.fixed[id*="Modal"] > div > div,
    body > div.fixed[id*="modal"] > div > div {
        border-color: #111 !important;
    }
    body > div.fixed[id*="Modal"] > div,
    body > div.fixed[id*="modal"] > div {
        background: rgba(255,255,255,.92) !important;
        border: 2px solid #111 !important;
        border-radius: 18px !important;
        box-shadow: 8px 8px 0 #111 !important;
        backdrop-filter: blur(16px) saturate(145%);
        -webkit-backdrop-filter: blur(16px) saturate(145%);
        overflow: hidden;
    }
    body > div.fixed[id*="Modal"] .bg-blue-600,
    body > div.fixed[id*="modal"] .bg-blue-600,
    body > div.fixed[id*="Modal"] .bg-gray-50,
    body > div.fixed[id*="modal"] .bg-gray-50 {
        background: #93c5fd !important;
        color: #111 !important;
        border-bottom: 2px solid #111 !important;
    }
    body > div.fixed[id*="Modal"] .bg-red-600,
    body > div.fixed[id*="modal"] .bg-red-600 {
        background: #fda4af !important;
        color: #111 !important;
        border-bottom: 2px solid #111 !important;
    }
    body > div.fixed[id*="Modal"] h3,
    body > div.fixed[id*="modal"] h3,
    body > div.fixed[id*="Modal"] .text-white,
    body > div.fixed[id*="modal"] .text-white {
        color: #111 !important;
    }
    body > div.fixed[id*="Modal"] input,
    body > div.fixed[id*="Modal"] select,
    body > div.fixed[id*="Modal"] textarea,
    body > div.fixed[id*="modal"] input,
    body > div.fixed[id*="modal"] select,
    body > div.fixed[id*="modal"] textarea {
        border: 2px solid #111 !important;
        border-radius: 12px !important;
        box-shadow: 3px 3px 0 #111 !important;
        background: rgba(255,255,255,.9) !important;
    }
    body > div.fixed[id*="Modal"] button,
    body > div.fixed[id*="modal"] button {
        border: 2px solid #111 !important;
        border-radius: 12px !important;
        box-shadow: 4px 4px 0 #111 !important;
        color: #111 !important;
        font-weight: 900 !important;
    }
    body > div.fixed[id*="Modal"] button:hover,
    body > div.fixed[id*="modal"] button:hover {
        transform: translate(2px, 2px);
        box-shadow: 2px 2px 0 #111 !important;
    }
    body > div.fixed[id*="Modal"] .bg-blue-600,
    body > div.fixed[id*="modal"] .bg-blue-600 {
        background: #93c5fd !important;
    }
    body > div.fixed[id*="Modal"] .bg-gray-100,
    body > div.fixed[id*="modal"] .bg-gray-100 {
        background: #fff !important;
    }
</style>

<aside id="sidebar" class="w-72 flex-col border-r-2 border-black bg-white/72 text-black shadow-[8px_0_0_#111] backdrop-blur-xl transition-transform duration-300 z-50 fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 md:static md:flex h-screen md:h-full">
    
    <div class="relative flex h-40 flex-shrink-0 flex-col justify-center gap-3 border-b-2 border-black bg-sky-200 p-6">
        <div class="flex items-center gap-3">
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl border-2 border-black bg-white shadow-[4px_4px_0_#111]"><i class="fa-solid fa-database text-xl"></i></span>
            <div>
                <h1 class="text-xl font-black tracking-tight">BARANG BARANG</h1>
                <p class="text-[10px] font-black uppercase tracking-[0.18em]"><?php echo $_SESSION['role']; ?> KOMIDAG</p>
            </div>
        </div>
        <p class="mt-1 truncate rounded-full border-2 border-black bg-lime-200 px-3 py-1.5 text-sm font-black text-black shadow-[4px_4px_0_#111]"><i class="fa-solid fa-user-circle mr-1"></i> Hi, <?php echo $_SESSION['fullname']; ?></p>
        <button onclick="toggleSidebar()" class="absolute right-5 top-5 rounded-lg border-2 border-black bg-white px-2 py-1 shadow-[3px_3px_0_#111] md:hidden"><i class="fa-solid fa-times"></i></button>
    </div>

    <nav class="custom-scrollbar flex-1 space-y-1 overflow-y-auto py-4" style="height: calc(100vh - 10rem);">
        
        <!-- DASHBOARD (Available for ALL) -->
        <a href="index.php" class="neo-sidebar-link <?php echo $currentPage == 'index.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-chart-pie w-6 text-center"></i> Dashboard
        </a>

        <?php if($role == 'admin'): ?>
            <!-- MENU ADMIN -->
            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase mt-4">Permintaan Barang</div>
            <a href="request_admin.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'request_admin.php' ? 'border-red-400 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-user-check w-6 text-center text-red-400"></i> Approval Admin
            </a>

            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase mt-4">Logistik</div>
            <a href="request_user.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'request_user.php' ? 'border-blue-300 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-store w-6 text-center text-blue-300"></i> Request
            </a>  <a href="input.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'input.php' ? 'border-green-500 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-boxes-packing w-6 text-center text-green-400"></i> Input Masuk
            </a>
            <a href="output.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'output.php' ? 'border-orange-500 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-dolly w-6 text-center text-orange-400"></i> Input Keluar
            </a>
            <a href="import_data.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'import_data.php' ? 'border-teal-400 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-file-import w-6 text-center text-teal-400"></i> Import Excel
            </a><a href="hapus_harian.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'hapus_harian.php' ? 'border-red-400 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-calendar-xmark w-6 text-center text-red-400"></i> Hapus Data - Harian
            </a>
<a href="lap_stok_kritis.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'lap_stok_kritis.php' ? 'border-red-500 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-triangle-exclamation w-6 text-center text-red-400"></i> Cek Stok Minim
            </a>
            <a href="rekap_barang_keluar.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'rekap_barang_keluar.php' ? 'border-cyan-500 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-arrow-right-from-bracket w-6 text-center text-cyan-400"></i> Rekap Brg Keluar
            </a>
            
              <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase mt-4">Perkarcisan</div>
            <a href="perkarcisan/" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 border-transparent">
                <i class="fa-solid fa-ticket w-6 text-center text-amber-400"></i> Dashboard Karcis
            </a>
            <a href="perkarcisan/laporan/" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 border-transparent">
                <i class="fa-solid fa-chart-line w-6 text-center text-sky-400"></i> Laporan Karcis
            </a>

            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase mt-4">Laporan Operasional</div>
            <a href="laporan_persediaan.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'laporan_persediaan.php' ? 'border-teal-500 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-warehouse w-6 text-center"></i> Lap Persediaan
            </a>
             <a href="laporan.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'laporan.php' ? 'border-purple-500 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-clipboard-list w-6 text-center"></i> Lap. Mutasi
            </a>
            <a href="laporan_penpeng.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'laporan_penpeng.php' ? 'border-yellow-500 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-book-open w-6 text-center"></i> Lap. Pen. & Peng.
            </a>
            <a href="laporan_ringkasan.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'laporan_ringkasan.php' ? 'border-pink-500 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-table w-6 text-center"></i> Laporan LRA
            </a>

            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase mt-4">Laporan Tahunan</div>
            <a href="laporan_pengadaan.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'laporan_pengadaan.php' ? 'border-indigo-500 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-building w-6 text-center"></i> Lap. Pengadaan
            </a>
 
            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase mt-4">Sistem</div>
            <a href="users.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'users.php' ? 'border-pink-500 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-users-gear w-6 text-center text-pink-400"></i> Kelola Pengguna
            </a>
            <a href="master_kategori.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'master_kategori.php' ? 'border-gray-500 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-tags w-6 text-center"></i> Kategori
            </a>
                <a href="maintenance.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'maintenance.php' ? 'border-amber-500 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-screwdriver-wrench w-6 text-center text-amber-400"></i> Maintenance
            </a>
        <?php endif; ?>

        <?php if($role == 'staff'): ?>
            <!-- MENU STAFF -->
            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase mt-4">Menu Utama</div>
            <a href="request_user.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'request_user.php' ? 'border-blue-300 bg-slate-800' : 'border-transparent'; ?>">
                <i class="fa-solid fa-store w-6 text-center text-blue-300"></i> Katalog Barang
            </a>
        <?php endif; ?>
        
        <div class="my-4 border-t border-slate-700 mx-4"></div> <a href="profile.php" class="block px-6 py-3 hover:bg-slate-800 transition flex items-center gap-3 border-l-4 <?php echo $currentPage == 'profile.php' ? 'border-indigo-400 bg-slate-800' : 'border-transparent'; ?>">
            <i class="fa-solid fa-user-circle w-6 text-center text-indigo-300"></i> Profil Saya
        </a>
        <a href="api.php?action=logout" class="block px-6 py-3 hover:bg-red-900/50 text-red-300 transition flex items-center gap-3 mb-4">
            <i class="fa-solid fa-right-from-bracket w-6 text-center"></i> Logout
        </a>

    </nav>
</aside>

<div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>

<script>
    function toggleSidebar() {
        const sb = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sb.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>
