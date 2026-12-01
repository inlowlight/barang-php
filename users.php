<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Kelola Pengguna</h1>
                    <p class="text-sm text-gray-500">Tambah akun staf atau administrator.</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3 w-full md:w-auto">
                <!-- Search -->
                <div class="flex items-center bg-white border border-gray-300 rounded-lg px-3 py-1 shadow-sm flex-1 md:flex-none">
                    <i class="fa-solid fa-search text-gray-400 mr-2"></i>
                    <input type="text" id="searchInput" onkeyup="filterUsers()" placeholder="Cari user..." class="text-sm outline-none py-1 bg-transparent w-full md:w-40">
                    <kbd class="hidden md:inline-block ml-2 px-1.5 py-0.5 text-[10px] font-mono bg-gray-100 text-gray-400 border border-gray-200 rounded">/</kbd>
                </div>
                <button onclick="openModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 font-bold flex items-center gap-2 text-sm transition transform active:scale-95 whitespace-nowrap">
                    <i class="fa-solid fa-user-plus"></i> Tambah User
                </button>
            </div>
        </header>

        <!-- Content -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs border-b">
                        <tr>
                            <th class="p-4 w-1/4">Nama Lengkap</th>
                            <th class="p-4 w-1/4">Username</th>
                            <th class="p-4 text-center">Role</th>
                            <th class="p-4">Terdaftar</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="userTable" class="divide-y divide-gray-100">
                        <tr><td colspan="5" class="p-6 text-center text-gray-400">Memuat data...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Form -->
    <div id="userModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-50 p-4 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md transform transition-all scale-100 overflow-hidden">
            <div class="flex justify-between items-center p-5 bg-sky-200 border-b-2 border-black">
                <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Tambah Pengguna</h3>
                <button onclick="closeModal()" class="bg-white text-black px-3 py-2"><i class="fa-solid fa-times text-xl"></i></button>
            </div>
            
            <form id="userForm" onsubmit="saveUser(event)" class="p-6">
                <input type="hidden" name="id" id="userId">
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 mb-1">Nama Lengkap</label>
                    <input type="text" name="fullname" id="fullname" class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-blue-500 focus:border-blue-500 border" required placeholder="Contoh: Budi Santoso">
                </div>
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 mb-1">Username</label>
                    <input type="text" name="username" id="username" class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-blue-500 focus:border-blue-500 border" required placeholder="Tanpa spasi">
                </div>
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 mb-1">Role (Hak Akses)</label>
                    <select name="role" id="role" class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-blue-500 focus:border-blue-500 border bg-white">
                        <option value="staff">Staff (Hanya Request)</option>
                        <option value="admin">Admin (Full Akses)</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-500 mb-1">Password</label>
                    <input type="password" name="password" id="password" class="w-full border-gray-300 rounded-lg p-2.5 text-sm focus:ring-blue-500 focus:border-blue-500 border" placeholder="••••••••">
                    <p class="text-[10px] text-gray-400 mt-1 italic">* Kosongkan jika tidak ingin mengubah password user lama.</p>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t-2 border-black">
                    <button type="button" onclick="closeModal()" class="px-5 py-2.5 bg-gray-100 rounded-lg text-gray-700 font-bold hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 shadow-lg transition">Simpan User</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', loadUsers);

        let allUsers = [];

        async function loadUsers() {
            try {
                const res = await fetch('api.php?action=get_users');
                allUsers = await res.json();
                filterUsers();
            } catch(e) { console.error(e); showToast('Gagal memuat user', 'error'); }
        }

        function filterUsers() {
            const searchQuery = (document.getElementById('searchInput').value || '').toLowerCase();
            const tbody = document.getElementById('userTable');
            
            let users = allUsers;
            if(searchQuery) {
                users = allUsers.filter(u => 
                    u.fullname.toLowerCase().includes(searchQuery) || 
                    u.username.toLowerCase().includes(searchQuery) || 
                    u.role.toLowerCase().includes(searchQuery)
                );
            }

            if(users.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="p-6 text-center text-gray-400 italic">Tidak ada user ditemukan.</td></tr>';
                return;
            }

            tbody.innerHTML = users.map(u => `
                <tr class="hover:bg-blue-50/50 transition border-b last:border-0 group">
                    <td class="p-4 font-bold text-gray-800">${u.fullname}</td>
                    <td class="p-4 text-gray-600 font-mono text-xs bg-gray-50 rounded w-fit inline-block my-3 mx-4">${u.username}</td>
                    <td class="p-4 text-center"><span class="px-3 py-1 rounded-full text-[10px] uppercase font-bold tracking-wide ${u.role==='admin'?'bg-purple-100 text-purple-700 border border-purple-200':'bg-green-100 text-green-700 border border-green-200'}">${u.role}</span></td>
                    <td class="p-4 text-xs text-gray-400">${u.created_at}</td>
                    <td class="p-4 text-center">
                        <button onclick='editUser(${JSON.stringify(u)})' class="bg-sky-200 border-2 border-black text-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] p-2 rounded-lg transition mx-1" title="Edit"><i class="fa-solid fa-pen"></i></button>
                        <button onclick="deleteUser(${u.id})" class="bg-rose-200 border-2 border-black text-black shadow-[3px_3px_0_#111] hover:shadow-[1px_1px_0_#111] p-2 rounded-lg transition mx-1" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
            `).join('');
        }

        function openModal() {
            document.getElementById('userForm').reset();
            document.getElementById('userId').value = '';
            document.getElementById('modalTitle').innerText = 'Tambah Pengguna';
            document.getElementById('userModal').classList.remove('hidden');
            document.getElementById('userModal').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('userModal').classList.add('hidden');
            document.getElementById('userModal').classList.remove('flex');
        }

        function editUser(u) {
            openModal();
            document.getElementById('modalTitle').innerText = 'Edit Pengguna';
            document.getElementById('userId').value = u.id;
            document.getElementById('fullname').value = u.fullname;
            document.getElementById('username').value = u.username;
            document.getElementById('role').value = u.role;
        }

        async function saveUser(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());

            try {
                const res = await fetch('api.php?action=save_user', { method: 'POST', body: JSON.stringify(data) });
                const json = await res.json();
                if(json.status === 'success') {
                    showToast('Data pengguna berhasil disimpan', 'success');
                    closeModal();
                    loadUsers();
                } else {
                    showToast(json.msg, 'error');
                }
            } catch(err) { showToast('Error Server', 'error'); }
        }

        async function deleteUser(id) {
            if(!confirm('Yakin ingin menghapus pengguna ini selamanya?')) return;
            try {
                const res = await fetch('api.php?action=delete_user', { method: 'POST', body: JSON.stringify({id}) });
                const json = await res.json();
                if(json.status === 'success') {
                    showToast('Pengguna berhasil dihapus', 'success');
                    loadUsers();
                } else { showToast(json.msg, 'error'); }
            } catch(e) { showToast('Error koneksi', 'error'); }
        }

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
