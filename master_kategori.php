<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Kategori</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .copy-toast {
            position: fixed; bottom: 2rem; left: 50%; transform: translateX(-50%) translateY(20px);
            background: #1e293b; color: #fff; padding: 0.6rem 1.2rem; border-radius: 0.75rem;
            font-size: 0.85rem; font-weight: 600; z-index: 9999; opacity: 0;
            transition: all 0.3s cubic-bezier(.4,0,.2,1); pointer-events: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .copy-toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }
        .modal-backdrop { transition: opacity 0.2s ease; }
        .modal-content { transition: transform 0.2s ease, opacity 0.2s ease; }
    </style>
</head>
<body class="flex bg-gray-50 font-sans text-gray-800 h-screen overflow-hidden">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 h-full overflow-y-auto w-full">
        <!-- Header Sticky -->
        <header class="bg-white shadow-sm p-4 sticky top-0 z-20 border-b border-gray-200">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 max-w-7xl mx-auto">
                <div class="flex items-center gap-3 w-full md:w-auto">
                    <button onclick="toggleSidebar()" class="md:hidden text-gray-600 hover:text-blue-600"><i class="fa-solid fa-bars text-2xl"></i></button>
                    <div><h1 class="text-xl md:text-2xl font-bold text-gray-900">Master Kategori</h1><p class="text-xs md:text-sm text-gray-500">Kelola nama kategori dan kode rekening aset.</p></div>
                </div>
                <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-5 rounded-lg shadow transition flex items-center gap-2 text-sm whitespace-nowrap">
                    <i class="fa-solid fa-plus-circle"></i> Tambah Kategori
                </button>
            </div>
        </header>

        <div class="p-6 md:p-8 max-w-7xl mx-auto">
            <!-- List Data (Full Width) -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="p-4 bg-gray-50 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <h3 class="font-bold text-gray-700">Daftar Kategori Tersedia</h3>
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <div class="flex items-center bg-white border border-gray-300 rounded-lg px-3 py-1.5 shadow-sm flex-1 sm:flex-none">
                            <i class="fa-solid fa-search text-gray-400 mr-2"></i>
                            <input type="text" id="searchInput" oninput="filterTable()" placeholder="Cari kategori..." class="text-sm outline-none bg-transparent w-full sm:w-44">
                            <kbd class="hidden sm:inline-block ml-2 px-1.5 py-0.5 text-[10px] font-mono bg-gray-100 text-gray-400 border border-gray-200 rounded">/</kbd>
                        </div>
                        <button onclick="loadData()" class="text-gray-500 hover:text-blue-600 text-sm whitespace-nowrap"><i class="fa-solid fa-sync"></i> Refresh</button>
                    </div>
                </div>
                <div class="overflow-x-auto max-h-[70vh]">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs sticky top-0 z-10 shadow-sm"><tr><th class="p-4 font-bold border-b w-12 text-center">No</th><th class="p-4 font-bold border-b w-40">Kode Rekening</th><th class="p-4 font-bold border-b">Nama Kategori</th><th class="p-4 font-bold border-b text-center w-32">Aksi</th></tr></thead>
                        <tbody id="cat-list" class="divide-y divide-gray-100"><tr><td colspan="4" class="p-6 text-center text-gray-500 italic">Memuat Data...</td></tr></tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Tambah Kategori -->
    <div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4 backdrop-blur-sm modal-backdrop">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-0 overflow-hidden modal-content">
            <div class="bg-sky-200 p-4 flex justify-between items-center border-b-2 border-black"><h3 class="font-bold text-lg text-black flex items-center gap-2"><i class="fa-solid fa-plus-circle"></i> Tambah Kategori</h3><button onclick="closeAddModal()" class="bg-white text-black px-3 py-2"><i class="fa-solid fa-times text-xl"></i></button></div>
            <div class="p-6">
                <form onsubmit="addCategory(event)">
                    <div class="mb-4"><label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kategori</label><input type="text" name="name" required class="w-full border-gray-300 rounded-lg p-2.5 border text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" placeholder="Contoh: Belanja Modal Alat Besar"></div>
                    <div class="mb-6"><label class="block text-sm font-semibold text-gray-700 mb-2">Kode Rekening</label><input type="text" name="code" class="w-full border-gray-300 rounded-lg p-2.5 border text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none font-mono" placeholder="Contoh: 5.2.01.01..."></div>
                    <div class="flex justify-end gap-3 pt-4 border-t-2 border-black">
                        <button type="button" onclick="closeAddModal()" class="px-5 py-2.5 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200">Batal</button>
                        <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-bold shadow-md flex items-center gap-2"><i class="fa-solid fa-save"></i> SIMPAN BARU</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4 backdrop-blur-sm modal-backdrop">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-0 overflow-hidden modal-content">
            <div class="bg-sky-200 p-4 flex justify-between items-center border-b-2 border-black"><h3 class="font-bold text-lg text-black flex items-center gap-2"><i class="fa-solid fa-pen-to-square"></i> Edit Kategori</h3><button onclick="closeModal()" class="bg-white text-black px-3 py-2"><i class="fa-solid fa-times text-xl"></i></button></div>
            <div class="p-6">
                <input type="hidden" id="edit-id">
                <div class="mb-4"><label class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori</label><input type="text" id="edit-name" class="w-full border-gray-300 rounded-lg p-2.5 border text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></div>
                <div class="mb-6"><label class="block text-sm font-bold text-gray-700 mb-2">Kode Rekening</label><input type="text" id="edit-code" class="w-full border-gray-300 rounded-lg p-2.5 border text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></div>
                <div class="flex justify-end gap-3 pt-4 border-t-2 border-black"><button onclick="closeModal()" class="px-5 py-2.5 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200">Batal</button><button onclick="saveCategory()" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-bold shadow-md">Simpan Perubahan</button></div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4 backdrop-blur-sm modal-backdrop">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm p-0 overflow-hidden modal-content">
            <div class="bg-rose-200 p-4 flex justify-between items-center border-b-2 border-black"><h3 class="font-bold text-lg text-black flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> Hapus Kategori</h3><button onclick="closeDeleteModal()" class="bg-white text-black px-3 py-2"><i class="fa-solid fa-times text-xl"></i></button></div>
            <div class="p-6">
                <p class="text-gray-700 mb-2">Yakin ingin menghapus kategori:</p>
                <p class="font-bold text-gray-900 text-lg mb-1" id="delete-name"></p>
                <p class="font-mono text-sm text-gray-500 mb-6" id="delete-code"></p>
                <div class="flex justify-end gap-3 pt-4 border-t-2 border-black">
                    <button onclick="closeDeleteModal()" class="px-5 py-2.5 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200">Batal</button>
                    <button onclick="confirmDelete()" class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold shadow-md flex items-center gap-2"><i class="fa-solid fa-trash"></i> Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Copy Toast -->
    <div id="copyToast" class="copy-toast"><i class="fa-solid fa-check mr-2"></i><span id="copyToastText">Kode tersalin!</span></div>

    <script>
        let allCategories = [];
        let deleteTargetId = null;

        async function loadData() {
            try {
                const res = await fetch('api.php?action=get_all');
                const data = await res.json();
                allCategories = data.categories || [];
                filterTable();
            } catch(e) { showToast('Gagal memuat data', 'error'); }
        }

        function filterTable() {
            const q = (document.getElementById('searchInput').value || '').toLowerCase();
            const filtered = q ? allCategories.filter(c => c.name.toLowerCase().includes(q) || (c.code||'').toLowerCase().includes(q)) : allCategories;
            renderTable(filtered);
        }

        function renderTable(list) {
            const tbody = document.getElementById('cat-list');
            if(list.length === 0) { tbody.innerHTML = '<tr><td colspan="4" class="p-8 text-center text-gray-400 bg-gray-50">Tidak ada kategori ditemukan.</td></tr>'; return; }
            tbody.innerHTML = list.map((c, i) => `<tr class="hover:bg-blue-50 transition group">
                <td class="p-4 text-center text-gray-500 font-medium">${i+1}</td>
                <td class="p-4 font-mono text-gray-600 font-semibold group-hover:text-blue-700">
                    ${c.code ? `<span class="cursor-pointer hover:text-blue-600 inline-flex items-center gap-1.5 transition" onclick="copyCode('${(c.code||'').replace(/'/g, "\\'")}', event)" title="Klik untuk salin kode">
                        ${c.code} <i class="fa-regular fa-copy text-xs text-gray-400 group-hover:text-blue-400"></i>
                    </span>` : '<span class="text-xs text-gray-400 italic">Tanpa Kode</span>'}
                </td>
                <td class="p-4 font-bold text-gray-800 group-hover:text-blue-800">${c.name}</td>
                <td class="p-4 text-center">
                    <div class="flex items-center justify-center gap-1.5">
                        <button onclick="openModal(${c.id}, '${c.name.replace(/'/g, "\\'")}', '${c.code||''}')" class="bg-sky-200 border-2 border-black text-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] p-2 rounded-lg transition" title="Edit Kategori"><i class="fa-solid fa-pen text-xs"></i></button>
                        <button onclick="openDeleteModal(${c.id}, '${c.name.replace(/'/g, "\\'")}', '${c.code||''}')" class="bg-rose-200 border-2 border-black text-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] p-2 rounded-lg transition" title="Hapus Kategori"><i class="fa-solid fa-trash text-xs"></i></button>
                    </div>
                </td>
            </tr>`).join('');
        }

        // Copy kode ke clipboard
        function copyCode(code, event) {
            event.stopPropagation();
            navigator.clipboard.writeText(code).then(() => {
                const toast = document.getElementById('copyToast');
                document.getElementById('copyToastText').textContent = `Kode "${code}" tersalin!`;
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 2000);
            }).catch(() => {
                // Fallback for older browsers
                const ta = document.createElement('textarea');
                ta.value = code;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
                const toast = document.getElementById('copyToast');
                document.getElementById('copyToastText').textContent = `Kode "${code}" tersalin!`;
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 2000);
            });
        }

        async function addCategory(e) {
            e.preventDefault();
            const f = e.target;
            try {
                const res = await fetch('api.php?action=add_category', { method: 'POST', body: JSON.stringify({ name: f.name.value, code: f.code.value }) });
                const json = await res.json();
                if(json.status === 'success') { showToast('Kategori Berhasil Ditambahkan', 'success'); f.reset(); closeAddModal(); loadData(); } 
                else showToast('Gagal: ' + json.msg, 'error');
            } catch(err) { showToast('Error koneksi', 'error'); }
        }

        // Modal Tambah
        function openAddModal() { 
            const m = document.getElementById('addModal'); 
            m.classList.remove('hidden'); 
            m.classList.add('flex');
            setTimeout(() => m.querySelector('input[name="name"]').focus(), 100);
        }
        function closeAddModal() { 
            const m = document.getElementById('addModal'); 
            m.classList.add('hidden'); 
            m.classList.remove('flex'); 
        }

        // Modal Edit
        function openModal(id, name, code) { document.getElementById('edit-id').value = id; document.getElementById('edit-name').value = name; document.getElementById('edit-code').value = code; document.getElementById('editModal').classList.remove('hidden'); document.getElementById('editModal').classList.add('flex'); }
        function closeModal() { document.getElementById('editModal').classList.add('hidden'); document.getElementById('editModal').classList.remove('flex'); }

        // Modal Hapus
        function openDeleteModal(id, name, code) {
            deleteTargetId = id;
            document.getElementById('delete-name').textContent = name;
            document.getElementById('delete-code').textContent = code || 'Tanpa Kode';
            const m = document.getElementById('deleteModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }
        function closeDeleteModal() {
            deleteTargetId = null;
            const m = document.getElementById('deleteModal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        async function confirmDelete() {
            if(!deleteTargetId) return;
            try {
                const res = await fetch('api.php?action=delete_category', { method: 'POST', body: JSON.stringify({ id: deleteTargetId }) });
                const json = await res.json();
                if(json.status === 'success') { showToast('Kategori Berhasil Dihapus', 'success'); closeDeleteModal(); loadData(); }
                else showToast(json.msg || 'Gagal menghapus', 'error');
            } catch(err) { showToast('Error Server', 'error'); }
        }

        async function saveCategory() {
            const id = document.getElementById('edit-id').value;
            const name = document.getElementById('edit-name').value;
            const code = document.getElementById('edit-code').value;
            if(!name) return showToast("Nama Kategori kosong!", "error");
            try {
                const res = await fetch('api.php?action=update_category', { method: 'POST', body: JSON.stringify({ id, name, code }) });
                const json = await res.json();
                if(json.status === 'success') { showToast('Kategori Diperbarui', 'success'); closeModal(); loadData(); } 
                else showToast('Gagal Update: ' + json.msg, 'error');
            } catch(err) { showToast('Error Server', 'error'); }
        }
        loadData();

        // Keyboard shortcut: / to focus search
        document.addEventListener('keydown', e => {
            if(e.key === '/' && !['INPUT','TEXTAREA','SELECT'].includes(document.activeElement.tagName)) {
                e.preventDefault();
                document.getElementById('searchInput').focus();
            }
            if(e.key === 'Escape') {
                closeAddModal();
                closeModal();
                closeDeleteModal();
                document.getElementById('searchInput').blur();
                document.getElementById('searchInput').value = '';
                filterTable();
            }
        });
    </script>
</body>
</html>
