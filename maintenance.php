<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .spin-anim { animation: spin 1s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        .tab-active { border-color: #3b82f6; color: #3b82f6; background: #eff6ff; }
        .pulse-dot { animation: pulse-dot 2s infinite; }
        @keyframes pulse-dot { 0%,100% { opacity: 1; } 50% { opacity: 0.3; } }
        .glass-card { background: rgba(255,255,255,0.8); backdrop-filter: blur(12px); }
        #btn-backup,
        #btn-push,
        #btn-pull {
            color: #fff !important;
            text-shadow: 0 1px 1px rgba(0,0,0,.25);
        }
        main button.bg-teal-600,
        main button.bg-emerald-600,
        main button.bg-rose-600,
        main button.bg-red-600 {
            background: #fda4af !important;
            color: #111 !important;
        }
        main button.bg-teal-600,
        main button.bg-emerald-600 {
            background: #a7f3d0 !important;
        }
        #sql-modal #btn-copy-sql {
            background: rgba(255,255,255,.16) !important;
            color: #fff !important;
            border-color: rgba(255,255,255,.55) !important;
            box-shadow: none !important;
        }
        #sql-modal #btn-copy-sql:hover {
            background: rgba(255,255,255,.26) !important;
            color: #fff !important;
        }
    </style>
</head>
<body class="flex bg-gray-50 font-sans text-gray-800">

    <?php include 'sidebar.php'; ?>
    <style id="maintenance-contrast">
        body { background: #eef2f7 !important; }
        body #maintenancePage {
            background: #eef2f7 !important;
            color: #111 !important;
        }
        body #maintenancePage h1,
        body #maintenancePage h2,
        body #maintenancePage h3,
        body #maintenancePage h4,
        body #maintenancePage p,
        body #maintenancePage label,
        body #maintenancePage span,
        body #maintenancePage div {
            color: inherit;
        }
        body #maintenancePage h1,
        body #maintenancePage h2,
        body #maintenancePage h3,
        body #maintenancePage h4 {
            color: #111 !important;
        }
        body #maintenancePage p,
        body #maintenancePage label,
        body #maintenancePage .text-gray-400,
        body #maintenancePage .text-gray-500,
        body #maintenancePage .text-gray-600 {
            color: #334155 !important;
        }
        body #maintenancePage .bg-white,
        body #maintenancePage .glass-card {
            background: #fff !important;
            border: 2px solid #111 !important;
            box-shadow: 5px 5px 0 #111 !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }
        body #maintenancePage [class*="bg-gradient-to-r"],
        body #maintenancePage [class*="bg-gradient-to-br"] {
            background: #f8fafc !important;
            color: #111 !important;
        }
        body #maintenancePage .rounded-2xl,
        body #maintenancePage .rounded-xl,
        body #maintenancePage .rounded-lg {
            border-radius: 10px !important;
        }
        body #maintenancePage .tab-btn {
            background: #fff !important;
            color: #111 !important;
            border: 2px solid #111 !important;
            border-bottom-width: 4px !important;
            box-shadow: 3px 3px 0 #111 !important;
        }
        body #maintenancePage .tab-btn.tab-active {
            background: #fde68a !important;
            color: #111 !important;
            border-color: #111 !important;
        }
        body #maintenancePage button,
        body #maintenancePage a[class*="bg-"] {
            color: #111 !important;
            background: #e0f2fe !important;
            border: 2px solid #111 !important;
            box-shadow: 4px 4px 0 #111 !important;
        }
        body #maintenancePage button:hover,
        body #maintenancePage a[class*="bg-"]:hover {
            background: #bae6fd !important;
            color: #111 !important;
        }
        body #maintenancePage .btn-danger,
        body #maintenancePage button.bg-red-600,
        body #maintenancePage button.bg-rose-600,
        body #maintenancePage #confirm-ok {
            background: #fecaca !important;
            color: #111 !important;
        }
        body #maintenancePage .btn-success,
        body #maintenancePage button.bg-teal-600,
        body #maintenancePage button.bg-emerald-600 {
            background: #bbf7d0 !important;
            color: #111 !important;
        }
        body #maintenancePage button.bg-yellow-500,
        body #maintenancePage button.bg-amber-500,
        body #maintenancePage #btn-restore-upload,
        body #maintenancePage #btn-optimize {
            background: #fde68a !important;
            color: #111 !important;
        }
        body #maintenancePage #btn-backup,
        body #maintenancePage #btn-push,
        body #maintenancePage #btn-pull {
            background: #bfdbfe !important;
            color: #111 !important;
            text-shadow: none !important;
        }
        body #maintenancePage input,
        body #maintenancePage select,
        body #maintenancePage textarea {
            background: #fff !important;
            color: #111 !important;
            border: 2px solid #111 !important;
            box-shadow: 3px 3px 0 #111 !important;
        }
        body #maintenancePage table thead,
        body #maintenancePage thead.bg-gray-50 {
            background: #111 !important;
            color: #fff !important;
        }
        body #maintenancePage table thead th {
            color: #fff !important;
        }
        body #maintenancePage code,
        body #maintenancePage pre {
            color: #d1fae5 !important;
        }
        body > #sql-modal .text-white,
        body > #sql-modal #btn-copy-sql {
            color: #fff !important;
        }
    </style>

    <main id="maintenancePage" class="flex-1 h-screen overflow-y-auto p-4 md:p-8">
        <!-- Header -->
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="md:hidden text-gray-600 hover:text-blue-600">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                        <i class="fa-solid fa-screwdriver-wrench text-blue-500 mr-2"></i>Maintenance
                    </h1>
                    <p class="text-sm text-gray-500">Backup, Restore, Sinkronisasi & Tools Sistem</p>
                </div>
            </div>
        </header>

        <!-- Tabs -->
        <div class="flex border-b border-gray-200 mb-6 gap-1 overflow-x-auto">
            <button onclick="switchTab('backup')" id="tab-backup" class="tab-btn flex items-center gap-2 px-5 py-3 text-sm font-semibold border-b-2 rounded-t-lg transition-all whitespace-nowrap tab-active">
                <i class="fa-solid fa-database"></i> Backup & Restore
            </button>
            <button onclick="switchTab('supabase')" id="tab-supabase" class="tab-btn flex items-center gap-2 px-5 py-3 text-sm font-semibold border-b-2 border-transparent text-gray-500 hover:text-blue-500 rounded-t-lg transition-all whitespace-nowrap">
                <i class="fa-solid fa-cloud"></i> Supabase Sync
            </button>
            <button onclick="switchTab('tools')" id="tab-tools" class="tab-btn flex items-center gap-2 px-5 py-3 text-sm font-semibold border-b-2 border-transparent text-gray-500 hover:text-blue-500 rounded-t-lg transition-all whitespace-nowrap">
                <i class="fa-solid fa-gear"></i> System Tools
            </button>
            <button onclick="switchTab('announce')" id="tab-announce" class="tab-btn flex items-center gap-2 px-5 py-3 text-sm font-semibold border-b-2 border-transparent text-gray-500 hover:text-blue-500 rounded-t-lg transition-all whitespace-nowrap">
                <i class="fa-solid fa-bullhorn"></i> Pengumuman
            </button>
        </div>

        <!-- ================================================ -->
        <!-- TAB 1: BACKUP & RESTORE                          -->
        <!-- ================================================ -->
        <div id="panel-backup" class="tab-panel">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Create Backup -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-sky-50 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-500 text-white flex items-center justify-center shadow">
                            <i class="fa-solid fa-download"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">Buat Backup</h3>
                            <p class="text-xs text-gray-500">Export database ke file .sql</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-600 mb-4">
                            Backup akan menyimpan <strong>semua 6 tabel</strong> (categories, users, procurements, transactions, requests, request_items) ke file SQL.
                        </p>
                        <button onclick="createBackup()" id="btn-backup" 
                            class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-blue-500/25 transition-all hover:shadow-blue-500/40 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-hard-drive" id="icon-backup"></i>
                            <span>Backup Database Sekarang</span>
                        </button>
                    </div>
                </div>

                <!-- Restore from Upload -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-amber-50 to-orange-50 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow">
                            <i class="fa-solid fa-upload"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">Restore dari File</h3>
                            <p class="text-xs text-gray-500">Upload file .sql untuk restore</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-amber-400 transition-colors cursor-pointer relative" id="upload-zone">
                            <input type="file" id="restore-file" accept=".sql" class="absolute inset-0 opacity-0 cursor-pointer" onchange="handleFileSelect(this)">
                            <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-300 mb-2"></i>
                            <p class="text-sm text-gray-500" id="upload-label">Klik atau drag file .sql ke sini</p>
                        </div>
                        <button onclick="restoreFromUpload()" id="btn-restore-upload" 
                            class="w-full mt-4 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-amber-950 font-bold py-3 px-6 rounded-xl shadow-lg shadow-amber-500/25 transition-all flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed" disabled>
                            <i class="fa-solid fa-arrows-rotate"></i>
                            <span>Restore Database</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Backup List -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-6">
                <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-slate-50 to-gray-50 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-slate-600 text-white flex items-center justify-center shadow">
                            <i class="fa-solid fa-folder-open"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">File Backup Tersedia</h3>
                            <p class="text-xs text-gray-500" id="backup-count">Memuat...</p>
                        </div>
                    </div>
                    <button onclick="loadBackupList()" class="text-sm text-blue-600 hover:text-blue-800 font-semibold">
                        <i class="fa-solid fa-arrows-rotate mr-1"></i> Refresh
                    </button>
                </div>
                <div class="divide-y divide-gray-50" id="backup-list">
                    <div class="p-8 text-center text-gray-400"><i class="fa-solid fa-spinner spin-anim mr-2"></i>Memuat...</div>
                </div>
            </div>

            <!-- Auto Backup Scheduler -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-6">
                <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-cyan-50 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center shadow">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-800">Auto Backup Scheduler</h3>
                        <p class="text-xs text-gray-500">Jadwalkan backup otomatis via cron / Task Scheduler</p>
                    </div>
                    <span id="sched-status" class="px-3 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-500">
                        <i class="fa-solid fa-circle text-[8px] mr-1"></i> Nonaktif
                    </span>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
                            <select id="sched-enabled" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-teal-300">
                                <option value="0">Nonaktif</option>
                                <option value="1">Aktif</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Frekuensi</label>
                            <select id="sched-freq" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-teal-300">
                                <option value="daily">Harian</option>
                                <option value="weekly">Mingguan</option>
                                <option value="monthly">Bulanan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Jam</label>
                            <input type="time" id="sched-time" value="02:00" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-teal-300">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Simpan (max file)</label>
                            <input type="number" id="sched-retention" min="1" max="50" value="5" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-teal-300">
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row gap-3 items-start">
                        <button onclick="saveBackupSchedule()" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2.5 px-5 rounded-xl shadow transition flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Jadwal
                        </button>
                        <div class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-gray-600 font-mono flex-1">
                            <strong>Cron command:</strong> php <?php echo str_replace('\\','/',__DIR__); ?>/cron_backup.php
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================================================ -->
        <!-- TAB 2: SUPABASE SYNC                             -->
        <!-- ================================================ -->
        <div id="panel-supabase" class="tab-panel hidden">
            <!-- Config Section -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-emerald-50 to-teal-50 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800">Konfigurasi Supabase</h3>
                        <p class="text-xs text-gray-500">Atur koneksi ke project Supabase</p>
                    </div>
                    <span id="supa-status" class="ml-auto px-3 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-500">
                        <i class="fa-solid fa-circle text-[8px] mr-1"></i> Belum diatur
                    </span>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Supabase Project URL</label>
                        <input type="url" id="supa-url" placeholder="https://xxxxxxx.supabase.co" 
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">API Key (anon/service_role)</label>
                        <div class="relative">
                            <input type="password" id="supa-key" placeholder="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." 
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 pr-12 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition font-mono">
                            <button onclick="toggleKeyVisibility()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i class="fa-solid fa-eye" id="icon-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <button onclick="saveSupabaseConfig()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-6 rounded-xl shadow transition flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Konfigurasi
                        </button>
                        <button onclick="testSupabaseConnection()" id="btn-test-conn" class="bg-white border-2 border-emerald-200 text-emerald-700 hover:bg-emerald-50 font-semibold py-2.5 px-6 rounded-xl transition flex items-center gap-2">
                            <i class="fa-solid fa-plug-circle-check" id="icon-test"></i> Test Koneksi
                        </button>
                    </div>
                </div>
            </div>

            <!-- Setup Tables -->
            <div class="bg-white rounded-2xl shadow-sm border-2 border-amber-200 overflow-hidden mb-6" id="setup-section">
                <div class="p-5 border-b border-amber-200 bg-gradient-to-r from-amber-50 to-yellow-50 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-800">Setup Tabel Supabase</h3>
                        <p class="text-xs text-gray-500">Buat tabel di Supabase sebelum sync (wajib pertama kali)</p>
                    </div>
                    <button onclick="showSetupSQL()" class="bg-amber-500 hover:bg-amber-600 text-amber-950 font-bold py-2.5 px-5 rounded-xl shadow transition flex items-center gap-2">
                        <i class="fa-solid fa-code"></i> Generate SQL
                    </button>
                </div>
                <div class="p-5">
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800">
                        <i class="fa-solid fa-circle-info mr-1"></i>
                        <strong>Langkah pertama:</strong> Klik "Generate SQL" → Copy SQL → Paste di <strong>Supabase Dashboard → SQL Editor</strong> → Run. Setelah itu baru bisa sync.
                    </div>
                </div>
            </div>

            <!-- Sync Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Push to Supabase -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">MySQL → Supabase</h3>
                            <p class="text-xs text-gray-500">Push data lokal ke cloud</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-4 text-sm text-blue-800">
                            <i class="fa-solid fa-info-circle mr-1"></i>
                            Data di Supabase akan <strong>di-replace</strong> dengan data MySQL lokal.
                        </div>
                        <button onclick="syncToSupabase()" id="btn-push" 
                            class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-blue-500/25 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-arrow-up" id="icon-push"></i> Sync ke Supabase
                        </button>
                    </div>
                </div>

                <!-- Pull from Supabase -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-fuchsia-50 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center shadow">
                            <i class="fa-solid fa-cloud-arrow-down"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">Supabase → MySQL</h3>
                            <p class="text-xs text-gray-500">Pull data cloud ke lokal</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4 text-sm text-red-800">
                            <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                            Data MySQL lokal akan <strong>dihapus & diganti</strong> data dari Supabase!
                        </div>
                        <button onclick="restoreFromSupabase()" id="btn-pull" 
                            class="w-full bg-gradient-to-r from-purple-600 to-fuchsia-600 hover:from-purple-700 hover:to-fuchsia-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-purple-500/25 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-arrow-down" id="icon-pull"></i> Restore dari Supabase
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table Comparison -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-cyan-50 to-sky-50 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-cyan-600 text-white flex items-center justify-center shadow">
                            <i class="fa-solid fa-code-compare"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">Perbandingan Data</h3>
                            <p class="text-xs text-gray-500">MySQL vs Supabase record count</p>
                        </div>
                    </div>
                    <button onclick="loadComparison()" class="text-sm text-cyan-600 hover:text-cyan-800 font-semibold">
                        <i class="fa-solid fa-arrows-rotate mr-1"></i> Refresh
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-gray-600">Tabel</th>
                                <th class="px-6 py-3 text-center font-semibold text-gray-600">MySQL</th>
                                <th class="px-6 py-3 text-center font-semibold text-gray-600">Supabase</th>
                                <th class="px-6 py-3 text-center font-semibold text-gray-600">Status</th>
                            </tr>
                        </thead>
                        <tbody id="comparison-body" class="divide-y divide-gray-50">
                            <tr><td colspan="4" class="px-6 py-8 text-center text-gray-400">Klik Refresh untuk memuat</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Sync Log -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-slate-50 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gray-600 text-white flex items-center justify-center shadow">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800">Riwayat Sinkronisasi</h3>
                        <p class="text-xs text-gray-500">Log aktivitas sync terakhir</p>
                    </div>
                </div>
                <div class="p-5 space-y-3 max-h-80 overflow-y-auto" id="sync-log">
                    <div class="text-center text-gray-400 text-sm py-4">Memuat...</div>
                </div>
            </div>
        </div>

        <!-- ================================================ -->
        <!-- TAB 3: SYSTEM TOOLS                              -->
        <!-- ================================================ -->
        <div id="panel-tools" class="tab-panel hidden">
            <!-- System Info Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="rounded-2xl p-5 bg-gradient-to-br from-blue-500 to-blue-700 text-white shadow-lg">
                    <p class="text-blue-100 text-xs font-semibold uppercase tracking-wider">PHP Version</p>
                    <h3 class="text-xl font-bold mt-1" id="sys-php">-</h3>
                </div>
                <div class="rounded-2xl p-5 bg-gradient-to-br from-emerald-500 to-emerald-700 text-white shadow-lg">
                    <p class="text-emerald-100 text-xs font-semibold uppercase tracking-wider">MySQL Version</p>
                    <h3 class="text-xl font-bold mt-1" id="sys-mysql">-</h3>
                </div>
                <div class="rounded-2xl p-5 bg-gradient-to-br from-violet-500 to-violet-700 text-white shadow-lg">
                    <p class="text-violet-100 text-xs font-semibold uppercase tracking-wider">Database Size</p>
                    <h3 class="text-xl font-bold mt-1" id="sys-dbsize">-</h3>
                </div>
                <div class="rounded-2xl p-5 bg-gradient-to-br from-orange-400 to-red-500 text-white shadow-lg">
                    <p class="text-orange-100 text-xs font-semibold uppercase tracking-wider">Disk Usage</p>
                    <h3 class="text-xl font-bold mt-1" id="sys-disk">-</h3>
                    <div class="w-full bg-white/20 rounded-full h-2 mt-2">
                        <div class="bg-white rounded-full h-2 transition-all" id="disk-bar" style="width:0%"></div>
                    </div>
                </div>
            </div>

            <!-- Server Details + Table Stats -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Server Details -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-slate-50 to-gray-50 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-slate-700 text-white flex items-center justify-center shadow">
                            <i class="fa-solid fa-server"></i>
                        </div>
                        <h3 class="font-bold text-gray-800">Info Server</h3>
                    </div>
                    <div class="p-5 space-y-3 text-sm" id="server-info">
                        <div class="text-center text-gray-400 py-4"><i class="fa-solid fa-spinner spin-anim mr-2"></i>Memuat...</div>
                    </div>
                </div>

                <!-- Table Stats -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow">
                            <i class="fa-solid fa-table"></i>
                        </div>
                        <h3 class="font-bold text-gray-800">Statistik Tabel</h3>
                    </div>
                    <div class="divide-y divide-gray-50" id="table-stats">
                        <div class="p-5 text-center text-gray-400"><i class="fa-solid fa-spinner spin-anim mr-2"></i>Memuat...</div>
                    </div>
                </div>
            </div>

            <!-- Health Check -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-rose-50 to-pink-50 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center shadow">
                            <i class="fa-solid fa-stethoscope"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">Database Health Check</h3>
                            <p class="text-xs text-gray-500">Analisa integritas data & orphan records</p>
                        </div>
                    </div>
                    <button onclick="runHealthCheck()" id="btn-health" class="bg-rose-600 hover:bg-rose-700 text-white font-bold py-2.5 px-5 rounded-xl shadow transition flex items-center gap-2">
                        <i class="fa-solid fa-heartbeat" id="icon-health"></i> Run Check
                    </button>
                </div>
                <div id="health-results" class="p-5">
                    <div class="text-center text-gray-400 text-sm py-4"><i class="fa-solid fa-hand-pointer mr-1"></i> Klik "Run Check" untuk memulai</div>
                </div>
            </div>

            <!-- Database Optimizer -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-amber-50 to-yellow-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">Database Optimizer</h3>
                            <p class="text-xs text-gray-500">Check, repair, dan optimize tabel aplikasi</p>
                        </div>
                    </div>
                    <button onclick="runDbOptimize()" id="btn-optimize" class="bg-amber-500 hover:bg-amber-600 text-amber-950 font-bold py-2.5 px-5 rounded-xl shadow transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-broom" id="icon-optimize"></i> Optimize Database
                    </button>
                </div>
                <div class="p-5">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
                        <div class="rounded-xl border border-gray-100 bg-gray-50 p-3">
                            <p class="text-xs font-bold text-gray-500 uppercase">Check</p>
                            <p class="text-sm text-gray-700 mt-1">Memeriksa status tiap tabel.</p>
                        </div>
                        <div class="rounded-xl border border-gray-100 bg-gray-50 p-3">
                            <p class="text-xs font-bold text-gray-500 uppercase">Repair</p>
                            <p class="text-sm text-gray-700 mt-1">Mencoba perbaikan jika engine mendukung.</p>
                        </div>
                        <div class="rounded-xl border border-gray-100 bg-gray-50 p-3">
                            <p class="text-xs font-bold text-gray-500 uppercase">Optimize</p>
                            <p class="text-sm text-gray-700 mt-1">Merapikan tabel dan fragmentasi.</p>
                        </div>
                    </div>
                    <div id="optimize-results" class="text-center text-gray-400 text-sm py-4">
                        Klik "Optimize Database" untuk menjalankan perawatan tabel.
                    </div>
                </div>
            </div>

            <!-- Storage Monitor -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-sky-50 to-blue-50 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-sky-600 text-white flex items-center justify-center shadow">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800">Storage Monitor</h3>
                        <p class="text-xs text-gray-500">Detail penggunaan penyimpanan</p>
                    </div>
                </div>
                <div class="p-5">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                        <div class="rounded-xl p-4 bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200">
                            <p class="text-xs font-semibold text-blue-600 uppercase">Database</p>
                            <h4 class="text-xl font-bold text-blue-900 mt-1" id="stor-db">-</h4>
                        </div>
                        <div class="rounded-xl p-4 bg-gradient-to-br from-amber-50 to-amber-100 border border-amber-200">
                            <p class="text-xs font-semibold text-amber-600 uppercase">Backup Files</p>
                            <h4 class="text-xl font-bold text-amber-900 mt-1" id="stor-backup">-</h4>
                            <p class="text-xs text-amber-600 mt-0.5" id="stor-backup-count"></p>
                        </div>
                        <div class="rounded-xl p-4 bg-gradient-to-br from-emerald-50 to-emerald-100 border border-emerald-200">
                            <p class="text-xs font-semibold text-emerald-600 uppercase">Disk Tersedia</p>
                            <h4 class="text-xl font-bold text-emerald-900 mt-1" id="stor-disk">-</h4>
                            <div class="w-full bg-emerald-200 rounded-full h-1.5 mt-2">
                                <div class="bg-emerald-600 rounded-full h-1.5 transition-all" id="stor-disk-bar" style="width:0%"></div>
                            </div>
                        </div>
                    </div>
                    <h4 class="text-sm font-bold text-gray-700 mb-3">Ukuran per Tabel</h4>
                    <div class="space-y-2" id="table-size-bars">
                        <div class="text-center text-gray-400 text-sm py-2">Memuat...</div>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="bg-white rounded-2xl shadow-sm border-2 border-red-100 overflow-hidden">
                <div class="p-5 border-b border-red-100 bg-gradient-to-r from-red-50 to-rose-50 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-red-600 text-white flex items-center justify-center shadow">
                        <i class="fa-solid fa-skull-crossbones"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-red-800">Danger Zone</h3>
                        <p class="text-xs text-red-500">Operasi berbahaya — hati-hati!</p>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 p-4 bg-red-50/50 rounded-xl border border-red-100">
                        <div>
                            <h4 class="font-bold text-gray-800 text-sm">Hapus Data Lama</h4>
                            <p class="text-xs text-gray-500 mt-1">Hapus transaksi & request yang sudah lebih dari X bulan. Barang masuk (procurements) TIDAK akan dihapus.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <select id="clear-months" class="border border-gray-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-300">
                                <option value="6">6 bulan</option>
                                <option value="12" selected>12 bulan</option>
                                <option value="24">24 bulan</option>
                                <option value="36">36 bulan</option>
                            </select>
                            <button onclick="clearOldData()" class="bg-red-600 hover:bg-red-700 text-white text-sm font-bold py-2 px-4 rounded-lg shadow transition flex items-center gap-1 whitespace-nowrap">
                                <i class="fa-solid fa-trash-can"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ================================================ -->
        <!-- TAB 4: PENGUMUMAN                                -->
        <!-- ================================================ -->
        <div id="panel-announce" class="tab-panel hidden">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-yellow-50 to-amber-50 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-yellow-500 text-white flex items-center justify-center shadow">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800">System Announcement</h3>
                        <p class="text-xs text-gray-500">Banner pengumuman ditampilkan di semua halaman</p>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="ann-active" class="w-5 h-5 rounded text-yellow-500 focus:ring-yellow-400">
                            <span class="text-sm font-semibold text-gray-700">Aktifkan Banner</span>
                        </label>
                        <select id="ann-type" class="border border-gray-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-yellow-300">
                            <option value="info">ℹ️ Info</option>
                            <option value="warning">⚠️ Warning</option>
                            <option value="maintenance">🔧 Maintenance</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Pesan Pengumuman</label>
                        <textarea id="ann-message" rows="3" placeholder="Contoh: Sistem akan maintenance pada Sabtu 15 Maret 2026 pukul 22:00 WIB" 
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 outline-none transition resize-none"></textarea>
                    </div>
                    <div class="flex flex-col md:flex-row gap-3 items-start">
                        <button onclick="saveAnnouncement()" class="bg-yellow-500 hover:bg-yellow-600 text-yellow-950 font-bold py-2.5 px-6 rounded-xl shadow transition flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan & Publish
                        </button>
                        <button onclick="clearAnnouncement()" class="bg-white border-2 border-gray-200 text-gray-600 hover:bg-gray-50 font-semibold py-2.5 px-6 rounded-xl transition flex items-center gap-2">
                            <i class="fa-solid fa-xmark"></i> Nonaktifkan
                        </button>
                    </div>

                    <!-- Preview -->
                    <div class="mt-4">
                        <h4 class="text-sm font-bold text-gray-700 mb-2">Preview:</h4>
                        <div id="ann-preview" class="rounded-xl p-4 bg-blue-50 border border-blue-200 text-sm text-blue-800 hidden">
                            <i class="fa-solid fa-info-circle mr-1"></i>
                            <span id="ann-preview-text"></span>
                        </div>
                        <div id="ann-preview-empty" class="text-center text-gray-400 text-sm py-4">Belum ada pengumuman aktif</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- SQL Preview Modal -->
    <div id="sql-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[9998] hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] flex flex-col">
            <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-amber-50 to-yellow-50 rounded-t-2xl flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow">
                        <i class="fa-solid fa-code"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800">SQL Setup untuk Supabase</h3>
                        <p class="text-xs text-gray-500">Copy dan paste ke Supabase SQL Editor</p>
                    </div>
                </div>
                <button onclick="closeSQLModal()" class="text-gray-400 hover:text-gray-600 text-xl"><i class="fa-solid fa-times"></i></button>
            </div>
            <div class="p-5 flex-1 overflow-y-auto">
                <div class="bg-gray-900 rounded-xl p-5 relative">
                    <button onclick="copySQLToClipboard()" class="absolute top-3 right-3 bg-white/10 hover:bg-white/20 text-white text-xs font-bold py-2 px-3 rounded-lg transition flex items-center gap-1" id="btn-copy-sql">
                        <i class="fa-solid fa-copy"></i> Copy
                    </button>
                    <pre id="sql-content" class="text-green-400 text-xs font-mono whitespace-pre-wrap leading-relaxed overflow-x-auto"></pre>
                </div>
            </div>
            <div class="p-5 border-t border-gray-100 bg-gray-50 rounded-b-2xl">
                <div class="flex flex-col md:flex-row gap-3 items-center justify-between">
                    <div class="text-xs text-gray-500">
                        <strong>Instruksi:</strong> 1. Copy SQL → 2. Buka Supabase Dashboard → 3. SQL Editor → 4. Paste & Run
                    </div>
                    <div class="flex gap-2">
                        <button onclick="copySQLToClipboard()" class="bg-amber-500 hover:bg-amber-600 text-amber-950 font-bold py-2.5 px-6 rounded-xl shadow transition flex items-center gap-2">
                            <i class="fa-solid fa-copy"></i> Copy SQL
                        </button>
                        <button onclick="closeSQLModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2.5 px-6 rounded-xl transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirm Modal -->
    <div id="confirm-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[9999] hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 transform scale-95 transition-all" id="confirm-box">
            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-triangle-exclamation text-3xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2" id="confirm-title">Konfirmasi</h3>
                <p class="text-sm text-gray-600 mb-6" id="confirm-msg">Apakah Anda yakin?</p>
            </div>
            <div class="flex gap-3">
                <button onclick="closeConfirm()" class="flex-1 py-3 rounded-xl border border-gray-200 font-semibold text-gray-600 hover:bg-gray-50 transition">Batal</button>
                <button onclick="executeConfirm()" id="confirm-ok" class="flex-1 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold shadow transition">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>

    <script>
    // ===================================
    // TAB SWITCHING
    // ===================================
    function switchTab(tab) {
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('tab-active');
            b.classList.add('border-transparent','text-gray-500');
        });
        document.getElementById('panel-' + tab).classList.remove('hidden');
        const btn = document.getElementById('tab-' + tab);
        btn.classList.add('tab-active');
        btn.classList.remove('border-transparent','text-gray-500');

        if(tab === 'backup') { loadBackupList(); loadBackupSchedule(); }
        if(tab === 'supabase') { loadSupabaseConfig(); loadSyncLog(); }
        if(tab === 'tools') loadSystemInfo();
        if(tab === 'announce') loadAnnouncement();
    }

    // ===================================
    // HELPER FUNCTIONS
    // ===================================
    const formatSize = (bytes) => {
        if(bytes === 0) return '0 B';
        const k = 1024, dm = 2;
        const sizes = ['B','KB','MB','GB','TB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    };

    let confirmCallback = null;
    function showConfirm(title, msg, callback) {
        document.getElementById('confirm-title').textContent = title;
        document.getElementById('confirm-msg').innerHTML = msg;
        confirmCallback = callback;
        document.getElementById('confirm-modal').classList.remove('hidden');
        setTimeout(() => document.getElementById('confirm-box').classList.remove('scale-95'), 10);
    }
    function closeConfirm() {
        document.getElementById('confirm-box').classList.add('scale-95');
        setTimeout(() => document.getElementById('confirm-modal').classList.remove('hidden') || document.getElementById('confirm-modal').classList.add('hidden'), 200);
        confirmCallback = null;
    }
    function executeConfirm() {
        if(confirmCallback) confirmCallback();
        closeConfirm();
    }

    function setLoading(btnId, iconId, loading) {
        const btn = document.getElementById(btnId);
        const icon = document.getElementById(iconId);
        if(loading) {
            btn.disabled = true;
            btn.classList.add('opacity-70');
            icon.className = 'fa-solid fa-spinner spin-anim';
        } else {
            btn.disabled = false;
            btn.classList.remove('opacity-70');
        }
    }

    // ===================================
    // TAB 1: BACKUP & RESTORE
    // ===================================
    async function createBackup() {
        setLoading('btn-backup','icon-backup',true);
        try {
            const res = await fetch('api.php?action=backup_mysql', { method:'POST' });
            const data = await res.json();
            if(data.status === 'success') {
                showToast(`Backup berhasil! ${data.filename} (${formatSize(data.size)})`, 'success');
                loadBackupList();
            } else {
                showToast(data.msg || 'Gagal backup', 'error');
            }
        } catch(e) { showToast('Error: ' + e.message, 'error'); }
        document.getElementById('icon-backup').className = 'fa-solid fa-hard-drive';
        setLoading('btn-backup','icon-backup',false);
        document.getElementById('icon-backup').className = 'fa-solid fa-hard-drive';
    }

    async function loadBackupList() {
        try {
            const res = await fetch('api.php?action=get_backup_list');
            const data = await res.json();
            const el = document.getElementById('backup-list');
            document.getElementById('backup-count').textContent = data.length + ' file backup';

            if(data.length === 0) {
                el.innerHTML = '<div class="p-8 text-center text-gray-400"><i class="fa-solid fa-box-open mr-2"></i>Belum ada backup</div>';
                return;
            }

            el.innerHTML = data.map(f => `
                <div class="flex items-center justify-between px-5 py-4 hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-file-code text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-800 truncate">${f.name}</p>
                            <p class="text-xs text-gray-400">${f.date} • ${formatSize(f.size)}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-1 opacity-100 md:opacity-0 md:group-hover:opacity-100 md:group-focus-within:opacity-100 transition">
                        <a href="api.php?action=download_backup&file=${encodeURIComponent(f.name)}" 
                            class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition" title="Download">
                            <i class="fa-solid fa-download text-xs"></i>
                        </a>
                        <button onclick="restoreFromBackup('${f.name}')" 
                            class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 flex items-center justify-center transition" title="Restore">
                            <i class="fa-solid fa-arrows-rotate text-xs"></i>
                        </button>
                        <button onclick="deleteBackup('${f.name}')" 
                            class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition" title="Hapus">
                            <i class="fa-solid fa-trash text-xs"></i>
                        </button>
                    </div>
                </div>
            `).join('');
        } catch(e) {
            document.getElementById('backup-list').innerHTML = '<div class="p-6 text-center text-red-500">Error: ' + e.message + '</div>';
        }
    }

    function handleFileSelect(input) {
        const file = input.files[0];
        if(file) {
            document.getElementById('upload-label').innerHTML = `<span class="text-amber-600 font-bold">${file.name}</span> (${formatSize(file.size)})`;
            document.getElementById('btn-restore-upload').disabled = false;
        }
    }

    async function restoreFromUpload() {
        const fileInput = document.getElementById('restore-file');
        if(!fileInput.files[0]) return;

        showConfirm('Restore Database?', 
            'Data MySQL saat ini akan <strong class="text-red-600">DIHAPUS</strong> dan diganti dengan data dari file backup. Pastikan Anda sudah backup data saat ini!',
            async () => {
                const formData = new FormData();
                formData.append('backup_file', fileInput.files[0]);
                try {
                    const res = await fetch('api.php?action=restore_mysql', { method:'POST', body: formData });
                    const data = await res.json();
                    if(data.status === 'success') {
                        showToast(data.msg, 'success');
                    } else {
                        showToast(data.msg || 'Gagal restore', 'error');
                    }
                } catch(e) { showToast('Error: ' + e.message, 'error'); }
            }
        );
    }

    function restoreFromBackup(filename) {
        showConfirm('Restore dari Backup?', 
            `Data MySQL akan <strong class="text-red-600">DIHAPUS</strong> dan diganti dari file:<br><code class="bg-gray-100 px-2 py-1 rounded text-xs">${filename}</code>`,
            async () => {
                const formData = new FormData();
                formData.append('backup_name', filename);
                try {
                    const res = await fetch('api.php?action=restore_mysql', { method:'POST', body: formData });
                    const data = await res.json();
                    if(data.status === 'success') {
                        showToast('Database berhasil di-restore!', 'success');
                    } else {
                        showToast(data.msg || 'Gagal restore', 'error');
                    }
                } catch(e) { showToast('Error: ' + e.message, 'error'); }
            }
        );
    }

    function deleteBackup(filename) {
        showConfirm('Hapus Backup?', `Hapus file <code class="bg-gray-100 px-2 py-1 rounded text-xs">${filename}</code>? File yang dihapus tidak bisa dikembalikan.`,
            async () => {
                try {
                    const res = await fetch('api.php?action=delete_backup', {
                        method:'POST', headers:{'Content-Type':'application/json'},
                        body: JSON.stringify({filename})
                    });
                    const data = await res.json();
                    if(data.status === 'success') {
                        showToast('File backup dihapus', 'success');
                        loadBackupList();
                    } else {
                        showToast(data.msg, 'error');
                    }
                } catch(e) { showToast('Error: ' + e.message, 'error'); }
            }
        );
    }

    // ===================================
    // TAB 2: SUPABASE SYNC
    // ===================================
    async function loadSupabaseConfig() {
        try {
            const res = await fetch('api.php?action=get_supabase_config');
            const data = await res.json();
            if(data.config) {
                document.getElementById('supa-url').value = data.config.url || '';
                if(data.config.key_masked) {
                    document.getElementById('supa-key').placeholder = data.config.key_masked;
                }
                if(data.config.url && data.config.key_masked) {
                    document.getElementById('supa-status').innerHTML = '<i class="fa-solid fa-circle text-[8px] mr-1 pulse-dot"></i> Terkonfigurasi';
                    document.getElementById('supa-status').className = 'ml-auto px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
                }
            }
        } catch(e) { console.error(e); }
    }

    async function saveSupabaseConfig() {
        const url = document.getElementById('supa-url').value.trim();
        const key = document.getElementById('supa-key').value.trim();
        
        if(!url) { showToast('URL Supabase wajib diisi!', 'error'); return; }
        
        const payload = { url };
        if(key) payload.key = key;
        else {
            // If key field is empty but we have existing config, load existing key
            try {
                const existing = await fetch('api.php?action=get_supabase_config');
                const eData = await existing.json();
                if(eData.config?.key) payload.key = eData.config.key;
                else { showToast('API Key wajib diisi!', 'error'); return; }
            } catch(e) { showToast('API Key wajib diisi!', 'error'); return; }
        }
        
        try {
            const res = await fetch('api.php?action=save_supabase_config', {
                method:'POST', headers:{'Content-Type':'application/json'},
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if(data.status === 'success') {
                showToast('Konfigurasi Supabase tersimpan!', 'success');
                loadSupabaseConfig();
            } else {
                showToast(data.msg, 'error');
            }
        } catch(e) { showToast('Error: ' + e.message, 'error'); }
    }

    async function testSupabaseConnection() {
        setLoading('btn-test-conn','icon-test',true);
        try {
            const res = await fetch('api.php?action=get_supabase_counts');
            const data = await res.json();
            if(data.status === 'success') {
                showToast('Koneksi Supabase berhasil! ✅', 'success');
                loadComparison();
            } else {
                showToast(data.msg === 'not_configured' ? 'Belum dikonfigurasi!' : (data.msg || 'Gagal koneksi'), 'error');
            }
        } catch(e) { showToast('Error: ' + e.message, 'error'); }
        document.getElementById('icon-test').className = 'fa-solid fa-plug-circle-check';
        setLoading('btn-test-conn','icon-test',false);
        document.getElementById('icon-test').className = 'fa-solid fa-plug-circle-check';
    }

    function toggleKeyVisibility() {
        const input = document.getElementById('supa-key');
        const icon = document.getElementById('icon-eye');
        if(input.type === 'password') {
            input.type = 'text';
            icon.className = 'fa-solid fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'fa-solid fa-eye';
        }
    }

    // SQL Modal functions
    async function showSetupSQL() {
        try {
            const res = await fetch('api.php?action=get_supabase_setup_sql');
            const data = await res.json();
            if(data.status === 'success') {
                document.getElementById('sql-content').textContent = data.sql;
                document.getElementById('sql-modal').classList.remove('hidden');
            } else {
                showToast(data.msg || 'Error', 'error');
            }
        } catch(e) { showToast('Error: ' + e.message, 'error'); }
    }
    function closeSQLModal() {
        document.getElementById('sql-modal').classList.add('hidden');
    }
    function copySQLToClipboard() {
        const sql = document.getElementById('sql-content').textContent;
        navigator.clipboard.writeText(sql).then(() => {
            const btn = document.getElementById('btn-copy-sql');
            btn.innerHTML = '<i class="fa-solid fa-check"></i> Copied!';
            showToast('SQL berhasil di-copy! Paste ke Supabase SQL Editor.', 'success');
            setTimeout(() => { btn.innerHTML = '<i class="fa-solid fa-copy"></i> Copy'; }, 2000);
        });
    }

    async function syncToSupabase() {
        showConfirm('Sync ke Supabase?',
            'Data di Supabase akan <strong class="text-red-600">di-replace</strong> dengan data MySQL lokal. Lanjutkan?',
            async () => {
                setLoading('btn-push','icon-push',true);
                try {
                    const res = await fetch('api.php?action=sync_to_supabase', { method:'POST' });
                    const data = await res.json();
                    if(data.status === 'success') {
                        let summary = Object.entries(data.results).map(([k,v]) => `${k}: ${v.count}`).join(', ');
                        showToast('Sync berhasil! ' + summary, 'success');
                    } else if(data.status === 'partial') {
                        let errors = Object.entries(data.results).filter(([k,v]) => v.status === 'error').map(([k,v]) => `${k}: ${v.msg}`);
                        showToast('Sync sebagian gagal! ' + errors.join(' | '), 'error');
                    } else if(data.results) {
                        let errors = Object.entries(data.results).filter(([k,v]) => v.status === 'error').map(([k,v]) => `${k}: ${v.msg}`);
                        showToast('Sync gagal: ' + (errors.join(' | ') || data.msg || 'Unknown error'), 'error');
                    } else {
                        showToast(data.msg || 'Gagal sync', 'error');
                    }
                    loadComparison();
                    loadSyncLog();
                } catch(e) { showToast('Error: ' + e.message, 'error'); }
                document.getElementById('icon-push').className = 'fa-solid fa-arrow-up';
                setLoading('btn-push','icon-push',false);
                document.getElementById('icon-push').className = 'fa-solid fa-arrow-up';
            }
        );
    }

    async function restoreFromSupabase() {
        showConfirm('Restore dari Supabase?',
            'Data MySQL lokal akan <strong class="text-red-600">DIHAPUS SEMUA</strong> dan diganti data dari Supabase. Sangat disarankan backup dulu!',
            async () => {
                setLoading('btn-pull','icon-pull',true);
                try {
                    const res = await fetch('api.php?action=restore_from_supabase', { method:'POST' });
                    const data = await res.json();
                    if(data.status === 'success') {
                        let summary = Object.entries(data.results).map(([k,v]) => `${k}: ${v.count}`).join(', ');
                        showToast('Restore berhasil! ' + summary, 'success');
                        loadComparison();
                        loadSyncLog();
                    } else {
                        showToast(data.msg || 'Gagal restore', 'error');
                    }
                } catch(e) { showToast('Error: ' + e.message, 'error'); }
                document.getElementById('icon-pull').className = 'fa-solid fa-arrow-down';
                setLoading('btn-pull','icon-pull',false);
                document.getElementById('icon-pull').className = 'fa-solid fa-arrow-down';
            }
        );
    }

    async function loadComparison() {
        const body = document.getElementById('comparison-body');
        body.innerHTML = '<tr><td colspan="4" class="px-6 py-6 text-center text-gray-400"><i class="fa-solid fa-spinner spin-anim mr-2"></i>Memuat...</td></tr>';
        
        try {
            // Get MySQL counts from system info
            const sysRes = await fetch('api.php?action=get_system_info');
            const sysData = await sysRes.json();
            const mysqlCounts = sysData.table_stats;

            // Get Supabase counts
            let supaCounts = {};
            try {
                const supaRes = await fetch('api.php?action=get_supabase_counts');
                const supaData = await supaRes.json();
                if(supaData.status === 'success') supaCounts = supaData.counts;
            } catch(e) {}

            const tables = ['categories','users','procurements','transactions','requests','request_items'];
            const icons = {
                categories: 'fa-tags', users: 'fa-users', procurements: 'fa-boxes-packing',
                transactions: 'fa-dolly', requests: 'fa-clipboard-list', request_items: 'fa-list-check'
            };

            body.innerHTML = tables.map(t => {
                const m = mysqlCounts[t] ?? '-';
                const s = supaCounts[t] !== undefined ? (supaCounts[t] === -1 ? '<span class="text-red-500">Error</span>' : supaCounts[t]) : '<span class="text-gray-300">-</span>';
                const match = supaCounts[t] !== undefined && supaCounts[t] === m;
                const statusIcon = supaCounts[t] === undefined ? '<span class="bg-gray-100 text-gray-400 px-2 py-1 rounded-full text-xs">N/A</span>'
                    : match ? '<span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-bold"><i class="fa-solid fa-check mr-1"></i>Sinkron</span>'
                    : '<span class="bg-amber-100 text-amber-700 px-2 py-1 rounded-full text-xs font-bold"><i class="fa-solid fa-triangle-exclamation mr-1"></i>Beda</span>';
                return `<tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-3 font-medium text-gray-800"><i class="fa-solid ${icons[t]} text-gray-400 mr-2 w-5 text-center"></i>${t}</td>
                    <td class="px-6 py-3 text-center font-bold text-blue-600">${m}</td>
                    <td class="px-6 py-3 text-center font-bold text-emerald-600">${s}</td>
                    <td class="px-6 py-3 text-center">${statusIcon}</td>
                </tr>`;
            }).join('');
        } catch(e) {
            body.innerHTML = `<tr><td colspan="4" class="px-6 py-6 text-center text-red-500">${e.message}</td></tr>`;
        }
    }

    async function loadSyncLog() {
        const el = document.getElementById('sync-log');
        try {
            const res = await fetch('api.php?action=get_sync_log');
            const logs = await res.json();
            if(logs.length === 0) {
                el.innerHTML = '<div class="text-center text-gray-400 text-sm py-4"><i class="fa-solid fa-inbox mr-1"></i> Belum ada aktivitas sync</div>';
                return;
            }
            el.innerHTML = logs.slice(0,20).map(log => {
                const isPush = log.direction === 'push';
                return `<div class="flex items-start gap-3 p-3 rounded-xl ${isPush ? 'bg-blue-50/50' : 'bg-purple-50/50'}">
                    <div class="w-8 h-8 rounded-lg ${isPush ? 'bg-blue-100 text-blue-600' : 'bg-purple-100 text-purple-600'} flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fa-solid ${isPush ? 'fa-arrow-up' : 'fa-arrow-down'} text-xs"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-800">${isPush ? 'MySQL → Supabase' : 'Supabase → MySQL'}</p>
                        <p class="text-xs text-gray-400 mt-0.5">${log.date}</p>
                    </div>
                </div>`;
            }).join('');
        } catch(e) {
            el.innerHTML = '<div class="text-center text-red-500 text-sm py-4">Error loading log</div>';
        }
    }

    // ===================================
    // TAB 3: SYSTEM TOOLS
    // ===================================
    async function loadSystemInfo() {
        try {
            const res = await fetch('api.php?action=get_system_info');
            const d = await res.json();

            document.getElementById('sys-php').textContent = d.php_version;
            document.getElementById('sys-mysql').textContent = d.mysql_version;
            document.getElementById('sys-dbsize').textContent = formatSize(d.db_size_bytes);
            
            const diskUsed = d.disk_total - d.disk_free;
            const diskPct = ((diskUsed / d.disk_total) * 100).toFixed(1);
            document.getElementById('sys-disk').textContent = formatSize(d.disk_free) + ' free';
            document.getElementById('disk-bar').style.width = diskPct + '%';

            // Server info
            document.getElementById('server-info').innerHTML = `
                <div class="flex justify-between py-2 border-b border-gray-50"><span class="text-gray-500">Web Server</span><span class="font-semibold">${d.server_software}</span></div>
                <div class="flex justify-between py-2 border-b border-gray-50"><span class="text-gray-500">Database</span><span class="font-semibold font-mono text-xs">${d.db_name}</span></div>
                <div class="flex justify-between py-2 border-b border-gray-50"><span class="text-gray-500">Server Time</span><span class="font-semibold">${d.server_time}</span></div>
                <div class="flex justify-between py-2 border-b border-gray-50"><span class="text-gray-500">Upload Max</span><span class="font-semibold">${d.upload_max}</span></div>
                <div class="flex justify-between py-2 border-b border-gray-50"><span class="text-gray-500">Post Max</span><span class="font-semibold">${d.post_max}</span></div>
                <div class="flex justify-between py-2"><span class="text-gray-500">Max Execution</span><span class="font-semibold">${d.max_execution}s</span></div>
            `;

            // Table stats
            const icons = {
                categories: 'fa-tags', users: 'fa-users', procurements: 'fa-boxes-packing',
                transactions: 'fa-dolly', requests: 'fa-clipboard-list', request_items: 'fa-list-check'
            };
            const colors = {
                categories: 'bg-purple-100 text-purple-600', users: 'bg-pink-100 text-pink-600',
                procurements: 'bg-emerald-100 text-emerald-600', transactions: 'bg-orange-100 text-orange-600',
                requests: 'bg-blue-100 text-blue-600', request_items: 'bg-cyan-100 text-cyan-600'
            };
            const total = Object.values(d.table_stats).reduce((a,b)=>a+b,0);
            document.getElementById('table-stats').innerHTML = Object.entries(d.table_stats).map(([k,v]) => `
                <div class="flex items-center justify-between px-5 py-3 hover:bg-gray-50 transition">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg ${colors[k] || 'bg-gray-100 text-gray-500'} flex items-center justify-center">
                            <i class="fa-solid ${icons[k] || 'fa-table'} text-xs"></i>
                        </div>
                        <span class="font-medium text-gray-700">${k}</span>
                    </div>
                    <span class="font-bold text-gray-800">${v.toLocaleString('id-ID')}</span>
                </div>
            `).join('') + `
                <div class="flex items-center justify-between px-5 py-3 bg-gray-50 border-t border-gray-100">
                    <span class="font-bold text-gray-600">Total Records</span>
                    <span class="font-bold text-blue-600 text-lg">${total.toLocaleString('id-ID')}</span>
                </div>
            `;

            // Storage Monitor
            loadStorageMonitor(d);
        } catch(e) {
            console.error(e);
            document.getElementById('server-info').innerHTML = '<div class="text-center text-red-500">Gagal memuat</div>';
        }
    }

    async function clearOldData() {
        const months = document.getElementById('clear-months').value;
        showConfirm('Hapus Data Lama?',
            `Transaksi dan request lebih dari <strong>${months} bulan</strong> akan dihapus permanen. Request yang masih <em>pending</em> TIDAK akan dihapus.<br><br><strong class="text-red-600">Tindakan ini tidak bisa dibatalkan!</strong>`,
            async () => {
                try {
                    const res = await fetch('api.php?action=clear_old_data', {
                        method:'POST', headers:{'Content-Type':'application/json'},
                        body: JSON.stringify({ months: parseInt(months) })
                    });
                    const data = await res.json();
                    if(data.status === 'success') {
                        const d = data.deleted;
                        showToast(`Dihapus: ${d.transactions} transaksi, ${d.requests} request, ${d.request_items} item (sebelum ${data.cutoff_date})`, 'success');
                        loadSystemInfo();
                    } else {
                        showToast(data.msg || 'Gagal', 'error');
                    }
                } catch(e) { showToast('Error: ' + e.message, 'error'); }
            }
        );
    }

    async function runDbOptimize() {
        showConfirm('Optimize Database?',
            'Sistem akan menjalankan CHECK, REPAIR, dan OPTIMIZE untuk tabel aplikasi. Proses ini aman untuk maintenance ringan, tetapi sebaiknya dilakukan saat pengguna tidak sedang ramai.',
            async () => {
                setLoading('btn-optimize','icon-optimize',true);
                const target = document.getElementById('optimize-results');
                target.innerHTML = '<div class="text-center text-gray-500 py-4"><i class="fa-solid fa-spinner spin-anim mr-2"></i>Menjalankan optimasi tabel...</div>';
                try {
                    const res = await fetch('api.php?action=optimize_database', { method:'POST' });
                    const data = await res.json();
                    if(data.status === 'success') {
                        const stepLabels = { check: 'Check', repair: 'Repair', optimize: 'Optimize' };
                        const tableHtml = Object.entries(data.results).map(([table, steps]) => {
                            const badges = Object.entries(steps).map(([step, result]) => {
                                const ok = result.status === 'success';
                                return `<div class="rounded-lg border border-gray-100 bg-gray-50 p-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-gray-700">${stepLabels[step] || step}</span>
                                        <span class="${ok ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700'} px-2 py-0.5 rounded-full text-[11px] font-bold">${ok ? 'OK' : 'Cek'}</span>
                                    </div>
                                    <p class="text-[11px] text-gray-500 mt-1 break-words">${result.message}</p>
                                </div>`;
                            }).join('');
                            return `<div class="border-2 border-black rounded-xl p-3 bg-white">
                                <div class="font-black text-gray-900 mb-2"><i class="fa-solid fa-table mr-2"></i>${table}</div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-2">${badges}</div>
                            </div>`;
                        }).join('');
                        target.innerHTML = `<div class="mb-3 flex items-center justify-between gap-3">
                            <p class="text-sm font-bold text-gray-800"><i class="fa-solid fa-circle-check text-green-700 mr-1"></i>Optimasi selesai</p>
                            <span class="text-xs font-bold text-gray-500">${data.date}</span>
                        </div>
                        <div class="space-y-3">${tableHtml}</div>`;
                        showToast('Database optimizer selesai dijalankan', 'success');
                        loadSystemInfo();
                    } else {
                        target.innerHTML = `<div class="text-center text-red-600 py-4">${data.msg || 'Gagal menjalankan optimizer'}</div>`;
                        showToast(data.msg || 'Gagal menjalankan optimizer', 'error');
                    }
                } catch(e) {
                    target.innerHTML = `<div class="text-center text-red-600 py-4">Error: ${e.message}</div>`;
                    showToast('Error: ' + e.message, 'error');
                }
                document.getElementById('icon-optimize').className = 'fa-solid fa-broom';
                setLoading('btn-optimize','icon-optimize',false);
                document.getElementById('icon-optimize').className = 'fa-solid fa-broom';
            }
        );
    }

    // ===================================
    // TAB 3: HEALTH CHECK & STORAGE
    // ===================================
    async function runHealthCheck() {
        setLoading('btn-health','icon-health',true);
        try {
            const res = await fetch('api.php?action=get_db_health');
            const data = await res.json();
            if(data.status === 'success') {
                const statusIcons = {
                    ok: '<span class="bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-bold"><i class="fa-solid fa-check mr-1"></i>OK</span>',
                    warning: '<span class="bg-amber-100 text-amber-700 px-2.5 py-1 rounded-full text-xs font-bold"><i class="fa-solid fa-triangle-exclamation mr-1"></i>Warning</span>',
                    danger: '<span class="bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-xs font-bold"><i class="fa-solid fa-circle-xmark mr-1"></i>Bahaya</span>',
                    info: '<span class="bg-blue-100 text-blue-700 px-2.5 py-1 rounded-full text-xs font-bold"><i class="fa-solid fa-info-circle mr-1"></i>Info</span>'
                };
                let html = `<div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-14 h-14 rounded-full flex items-center justify-center text-xl font-bold ${
                            data.score >= 80 ? 'bg-green-100 text-green-700' : data.score >= 50 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700'
                        }">${data.score}%</div>
                        <div>
                            <p class="font-bold text-gray-800">Health Score</p>
                            <p class="text-xs text-gray-500">${data.score >= 80 ? 'Database sehat' : data.score >= 50 ? 'Ada beberapa masalah' : 'Perlu perhatian!'}</p>
                        </div>
                    </div>
                </div>`;
                html += '<div class="space-y-2">';
                data.issues.forEach(i => {
                    html += `<div class="flex items-center justify-between p-3 rounded-xl border border-gray-100 hover:bg-gray-50 transition">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-800">${i.check}</p>
                            <p class="text-xs text-gray-500">${i.desc}</p>
                        </div>
                        <div class="flex items-center gap-3 flex-shrink-0">
                            ${i.count > 0 ? '<span class="text-sm font-bold text-gray-600">'+i.count+'</span>' : ''}
                            ${statusIcons[i.status]}
                        </div>
                    </div>`;
                });
                html += '</div>';
                document.getElementById('health-results').innerHTML = html;
            } else {
                showToast(data.msg || 'Error', 'error');
            }
        } catch(e) { showToast('Error: ' + e.message, 'error'); }
        document.getElementById('icon-health').className = 'fa-solid fa-heartbeat';
        setLoading('btn-health','icon-health',false);
        document.getElementById('icon-health').className = 'fa-solid fa-heartbeat';
    }

    function loadStorageMonitor(d) {
        // Called from loadSystemInfo with the data
        document.getElementById('stor-db').textContent = formatSize(d.db_size_bytes);
        document.getElementById('stor-backup').textContent = formatSize(d.backup_total_size);
        document.getElementById('stor-backup-count').textContent = d.backup_count + ' file backup';
        
        const diskUsed = d.disk_total - d.disk_free;
        const diskPct = ((diskUsed / d.disk_total) * 100).toFixed(1);
        document.getElementById('stor-disk').textContent = formatSize(d.disk_free) + ' free';
        document.getElementById('stor-disk-bar').style.width = diskPct + '%';

        // Table size bars
        if(d.table_sizes) {
            const maxSize = Math.max(...Object.values(d.table_sizes), 1);
            const colors = ['bg-blue-500','bg-emerald-500','bg-violet-500','bg-orange-500','bg-pink-500','bg-cyan-500'];
            document.getElementById('table-size-bars').innerHTML = Object.entries(d.table_sizes).map(([k,v], i) => `
                <div class="flex items-center gap-3">
                    <span class="text-xs font-medium text-gray-600 w-28 truncate">${k}</span>
                    <div class="flex-1 bg-gray-100 rounded-full h-3 overflow-hidden">
                        <div class="${colors[i % colors.length]} h-3 rounded-full transition-all" style="width:${Math.max(2, v/maxSize*100)}%"></div>
                    </div>
                    <span class="text-xs font-bold text-gray-600 w-16 text-right">${formatSize(v)}</span>
                </div>
            `).join('');
        }
    }

    // ===================================
    // TAB 4: ANNOUNCEMENT
    // ===================================
    async function loadAnnouncement() {
        try {
            const res = await fetch('api.php?action=get_announcement');
            const data = await res.json();
            document.getElementById('ann-active').checked = data.active || false;
            document.getElementById('ann-type').value = data.type || 'info';
            document.getElementById('ann-message').value = data.message || '';
            updateAnnouncementPreview();
        } catch(e) { console.error(e); }
    }

    function updateAnnouncementPreview() {
        const active = document.getElementById('ann-active').checked;
        const msg = document.getElementById('ann-message').value.trim();
        const type = document.getElementById('ann-type').value;
        const preview = document.getElementById('ann-preview');
        const empty = document.getElementById('ann-preview-empty');
        
        if(active && msg) {
            const typeStyles = {
                info: 'bg-blue-50 border-blue-200 text-blue-800',
                warning: 'bg-amber-50 border-amber-200 text-amber-800',
                maintenance: 'bg-purple-50 border-purple-200 text-purple-800'
            };
            const typeIcons = { info: 'fa-info-circle', warning: 'fa-triangle-exclamation', maintenance: 'fa-wrench' };
            preview.className = 'rounded-xl p-4 border text-sm ' + typeStyles[type];
            preview.innerHTML = `<i class="fa-solid ${typeIcons[type]} mr-1"></i> ${msg}`;
            preview.classList.remove('hidden');
            empty.classList.add('hidden');
        } else {
            preview.classList.add('hidden');
            empty.classList.remove('hidden');
        }
    }

    // Live preview
    document.getElementById('ann-active').addEventListener('change', updateAnnouncementPreview);
    document.getElementById('ann-type').addEventListener('change', updateAnnouncementPreview);
    document.getElementById('ann-message').addEventListener('input', updateAnnouncementPreview);

    async function saveAnnouncement() {
        const payload = {
            active: document.getElementById('ann-active').checked,
            type: document.getElementById('ann-type').value,
            message: document.getElementById('ann-message').value.trim()
        };
        if(payload.active && !payload.message) { showToast('Pesan tidak boleh kosong!', 'error'); return; }
        try {
            const res = await fetch('api.php?action=save_announcement', {
                method:'POST', headers:{'Content-Type':'application/json'},
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if(data.status === 'success') {
                showToast(payload.active ? 'Pengumuman dipublish!' : 'Pengumuman disimpan', 'success');
            } else {
                showToast(data.msg || 'Gagal', 'error');
            }
        } catch(e) { showToast('Error: ' + e.message, 'error'); }
    }

    async function clearAnnouncement() {
        document.getElementById('ann-active').checked = false;
        document.getElementById('ann-message').value = '';
        updateAnnouncementPreview();
        await saveAnnouncement();
    }

    // ===================================
    // BACKUP SCHEDULER
    // ===================================
    async function loadBackupSchedule() {
        try {
            const res = await fetch('api.php?action=get_backup_schedule');
            const data = await res.json();
            document.getElementById('sched-enabled').value = data.enabled ? '1' : '0';
            document.getElementById('sched-freq').value = data.frequency || 'daily';
            document.getElementById('sched-time').value = data.time || '02:00';
            document.getElementById('sched-retention').value = data.retention || 5;
            const badge = document.getElementById('sched-status');
            if(data.enabled) {
                badge.innerHTML = '<i class="fa-solid fa-circle text-[8px] mr-1 pulse-dot"></i> Aktif';
                badge.className = 'px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
            } else {
                badge.innerHTML = '<i class="fa-solid fa-circle text-[8px] mr-1"></i> Nonaktif';
                badge.className = 'px-3 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-500';
            }
        } catch(e) { console.error(e); }
    }

    async function saveBackupSchedule() {
        const payload = {
            enabled: document.getElementById('sched-enabled').value === '1',
            frequency: document.getElementById('sched-freq').value,
            time: document.getElementById('sched-time').value,
            retention: parseInt(document.getElementById('sched-retention').value)
        };
        try {
            const res = await fetch('api.php?action=save_backup_schedule', {
                method:'POST', headers:{'Content-Type':'application/json'},
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if(data.status === 'success') {
                showToast('Jadwal backup tersimpan!', 'success');
                loadBackupSchedule();
            } else {
                showToast(data.msg || 'Gagal', 'error');
            }
        } catch(e) { showToast('Error: ' + e.message, 'error'); }
    }

    // ===================================
    // INIT
    // ===================================
    loadBackupList();
    loadBackupSchedule();
    </script>
</body>
</html>
