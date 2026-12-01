<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        #btnSave {
            background: #c7d2fe !important;
            color: #111 !important;
            border: 2px solid #111 !important;
            box-shadow: 4px 4px 0 #111 !important;
        }
        #btnSave:hover {
            background: #a5b4fc !important;
            color: #111 !important;
        }
    </style>
</head>
<body class="flex bg-gray-50 font-sans text-gray-800 h-screen overflow-hidden">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 flex flex-col h-full overflow-hidden relative">
        <!-- Header -->
        <header class="bg-white shadow-sm p-4 z-20 border-b flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="md:hidden text-gray-600"><i class="fa-solid fa-bars text-xl"></i></button>
                <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <span class="bg-indigo-100 text-indigo-600 p-2 rounded-lg"><i class="fa-solid fa-user-gear"></i></span>
                    Pengaturan Profil
                </h1>
            </div>
        </header>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto p-4 md:p-8 flex justify-center">
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 w-full max-w-2xl p-6 md:p-8 h-fit">
                
                <div class="flex items-center gap-4 mb-8 border-b pb-6">
                    <div class="w-16 h-16 bg-indigo-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Edit Identitas</h2>
                        <p class="text-sm text-gray-500">Update akun dan password.</p>
                    </div>
                </div>

                <form onsubmit="updateProfile(event)" class="space-y-6">
                    <!-- Username & Fullname -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fa-solid fa-id-card"></i></span>
                                <input type="text" id="fullname" name="fullname" required class="w-full pl-10 border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5 border">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Username (Login)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fa-solid fa-user-tag"></i></span>
                                <input type="text" id="username" name="username" required class="w-full pl-10 border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5 border bg-gray-50">
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-6 mt-6">
                        <h3 class="text-md font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-lock text-gray-400"></i> Ganti Password
                        </h3>
                        <p class="text-xs text-gray-500 mb-4 bg-yellow-50 p-2 rounded border border-yellow-100">
                            <i class="fa-solid fa-info-circle text-yellow-600 mr-1"></i> Biarkan kosong jika tidak ingin mengganti password.
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                                <input type="password" id="password" name="password" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5 border" placeholder="••••••••">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                                <input type="password" id="confirm_password" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5 border" placeholder="••••••••">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-6">
                        <button type="submit" id="btnSave" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition transform active:scale-95 flex items-center gap-2">
                            <i class="fa-solid fa-save"></i> SIMPAN
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', loadProfile);

        async function loadProfile() {
            try {
                const res = await fetch('api.php?action=get_profile');
                const data = await res.json();
                
                if (data) {
                    document.getElementById('fullname').value = data.fullname;
                    document.getElementById('username').value = data.username;
                }
            } catch (e) {
                showToast('Gagal memuat profil', 'error');
            }
        }

        async function updateProfile(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSave');
            const originalText = btn.innerHTML;
            
            const pass = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;

            if (pass && pass !== confirm) {
                showToast('Konfirmasi password tidak cocok!', 'error');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Menyimpan...';

            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());

            try {
                const res = await fetch('api.php?action=update_profile', {
                    method: 'POST',
                    body: JSON.stringify(data)
                });
                const json = await res.json();

                if (json.status === 'success') {
                    showToast('Profil berhasil diperbarui!', 'success');
                    document.getElementById('password').value = '';
                    document.getElementById('confirm_password').value = '';
                    // Update nama di sidebar secara real-time (opsional, reload lebih mudah)
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast(json.msg || 'Gagal memperbarui profil', 'error');
                }
            } catch (err) {
                showToast('Terjadi kesalahan sistem', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }
    </script>
</body>
</html>
