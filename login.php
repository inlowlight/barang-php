<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: " . ($_SESSION['role'] == 'admin' ? 'index.php' : 'request_user.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gudang Barang</title>
    <meta name="description" content="Login ke sistem manajemen Gudang Barang">
    <link rel="icon" href="favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --ink: #111111;
            --paper: #fbf7ef;
            --sky: #93c5fd;
            --lime: #d9f99d;
            --mint: #a7f3d0;
            --pink: #f9a8d4;
            --rose: #fda4af;
            --amber: #fde68a;
        }

        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            font-family: Inter, system-ui, sans-serif;
            background:
                linear-gradient(90deg, rgba(17,17,17,.06) 1px, transparent 1px),
                linear-gradient(rgba(17,17,17,.06) 1px, transparent 1px),
                radial-gradient(circle at 12% 10%, rgba(249,168,212,.42), transparent 28%),
                radial-gradient(circle at 88% 8%, rgba(147,197,253,.48), transparent 30%),
                radial-gradient(circle at 68% 90%, rgba(167,243,208,.44), transparent 32%),
                var(--paper);
            background-size: 34px 34px, 34px 34px, auto, auto, auto, auto;
            overflow-x: hidden;
        }

        .display { font-family: "Space Grotesk", Inter, sans-serif; }
        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(360px, .75fr);
            gap: 28px;
            align-items: stretch;
            padding: 28px;
        }

        .hero,
        .login-card,
        .mini-card {
            border: 2px solid var(--ink);
            border-radius: 22px;
            box-shadow: 8px 8px 0 var(--ink);
            backdrop-filter: blur(16px) saturate(150%);
            -webkit-backdrop-filter: blur(16px) saturate(150%);
        }

        .hero {
            min-height: calc(100vh - 56px);
            background: rgba(255,255,255,.52);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            position: relative;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            border: 2px solid var(--ink);
            border-radius: 50%;
            background: rgba(217,249,157,.7);
            right: -80px;
            top: -80px;
            box-shadow: 8px 8px 0 var(--ink);
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border: 2px solid var(--ink);
            border-radius: 28px;
            background: rgba(249,168,212,.75);
            left: 42px;
            bottom: 36px;
            transform: rotate(-8deg);
            box-shadow: 7px 7px 0 var(--ink);
        }

        .hero-inner {
            position: relative;
            z-index: 1;
            padding: clamp(28px, 5vw, 62px);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            border: 2px solid var(--ink);
            border-radius: 999px;
            background: #fff;
            padding: 10px 14px;
            box-shadow: 4px 4px 0 var(--ink);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .08em;
            font-size: 12px;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border: 2px solid var(--ink);
            border-radius: 11px;
            background: var(--sky);
        }

        h1 {
            margin: 34px 0 16px;
            max-width: 760px;
            font-size: clamp(42px, 7vw, 94px);
            line-height: .92;
            letter-spacing: -0.06em;
        }

        .hero-copy {
            max-width: 620px;
            font-size: clamp(16px, 2vw, 20px);
            line-height: 1.65;
            font-weight: 700;
            color: #303030;
        }

        .metric-row {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            padding: 0 clamp(22px, 4vw, 48px) clamp(22px, 4vw, 48px);
        }

        .mini-card {
            background: rgba(255,255,255,.72);
            padding: 18px;
        }

        .mini-card:nth-child(2) { background: rgba(147,197,253,.7); }
        .mini-card:nth-child(3) { background: rgba(253,230,138,.78); }
        .mini-card span {
            display: block;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .mini-card strong {
            display: block;
            margin-top: 8px;
            font-size: 22px;
            font-weight: 900;
        }

        .side {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: min(100%, 470px);
            background: rgba(255,255,255,.76);
            padding: 28px;
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            align-items: flex-start;
            margin-bottom: 26px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 2px solid var(--ink);
            border-radius: 999px;
            background: var(--lime);
            box-shadow: 3px 3px 0 var(--ink);
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .1em;
            white-space: nowrap;
        }

        .login-title {
            margin: 0 0 8px;
            font-size: 32px;
            letter-spacing: -0.04em;
            line-height: 1;
        }

        .login-subtitle {
            margin: 0;
            color: #4a4a4a;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.5;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap > i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
        }

        input {
            width: 100%;
            min-height: 52px;
            border: 2px solid var(--ink);
            border-radius: 14px;
            background: rgba(255,255,255,.9);
            box-shadow: 4px 4px 0 var(--ink);
            padding: 0 48px 0 44px;
            color: var(--ink);
            font: 800 15px Inter, sans-serif;
            outline: none;
            transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
        }

        input:focus {
            background: #fff;
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0 var(--ink);
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border: 2px solid var(--ink);
            border-radius: 10px;
            background: var(--amber);
            box-shadow: 2px 2px 0 var(--ink);
            cursor: pointer;
            padding: 0;
            line-height: 1;
        }

        .toggle-password i {
            position: static;
            transform: none;
            font-size: 14px;
        }

        .toggle-password .eye-closed {
            position: relative;
            width: 16px;
            height: 10px;
            display: block;
        }

        .toggle-password .eye-closed::before {
            content: "";
            position: absolute;
            left: 1px;
            right: 1px;
            top: 0;
            height: 9px;
            border-bottom: 3px solid var(--ink);
            border-radius: 0 0 999px 999px;
        }

        .toggle-password .eye-closed::after {
            content: "";
            position: absolute;
            left: 50%;
            bottom: -1px;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: var(--ink);
            transform: translateX(-50%);
        }

        .actions {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            margin-top: 24px;
        }

        .btn {
            min-height: 54px;
            border: 2px solid var(--ink);
            border-radius: 14px;
            box-shadow: 5px 5px 0 var(--ink);
            cursor: pointer;
            color: var(--ink);
            font: 900 14px Inter, sans-serif;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .btn:hover {
            transform: translate(2px, 2px);
            box-shadow: 3px 3px 0 var(--ink);
        }

        .btn:disabled {
            opacity: .65;
            cursor: wait;
        }

        .btn-primary { background: var(--sky); }
        .btn-secondary { background: #fff; padding-inline: 18px; }

        .help-strip {
            margin-top: 22px;
            border: 2px solid var(--ink);
            border-radius: 16px;
            background: rgba(167,243,208,.58);
            padding: 14px;
            font-size: 12px;
            font-weight: 800;
            line-height: 1.5;
        }

        .toast-container {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 50;
            display: grid;
            gap: 10px;
        }

        .toast {
            min-width: 260px;
            max-width: min(360px, calc(100vw - 44px));
            border: 2px solid var(--ink);
            border-radius: 14px;
            box-shadow: 5px 5px 0 var(--ink);
            background: #fff;
            padding: 14px 16px;
            font-weight: 900;
            transform: translateX(24px);
            opacity: 0;
            transition: opacity .2s ease, transform .2s ease;
        }

        .toast.active { opacity: 1; transform: translateX(0); }
        .toast-success { background: var(--lime); }
        .toast-error { background: var(--rose); }

        .spinner {
            width: 16px;
            height: 16px;
            display: inline-block;
            border: 2px solid var(--ink);
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 980px) {
            .page {
                grid-template-columns: 1fr;
                padding: 18px;
            }
            .hero {
                min-height: auto;
            }
            .metric-row {
                grid-template-columns: 1fr;
            }
            .side {
                align-items: flex-start;
            }
        }

        @media (max-width: 540px) {
            .login-card {
                padding: 20px;
                box-shadow: 5px 5px 0 var(--ink);
            }
            .card-top {
                display: block;
            }
            .pill {
                margin-top: 14px;
            }
            .actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="hero" aria-label="Gudang Barang">
            <div class="hero-inner">
                <div class="brand">
                    <span class="brand-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                    Gudang Barang
                </div>
                <h1 class="display">Kelola stok dan mutasi.</h1>
                <p class="hero-copy">Masuk untuk pantau aset, request barang,cek stok, dan laporan operasional.</p>
            </div>

            <div class="metric-row">
                <div class="mini-card">
                    <span>Dashboard</span>
                    <strong>Real-time</strong>
                </div>
                <div class="mini-card">
                    <span>Pantau</span>
                    <strong>Request</strong>
                </div>
                <div class="mini-card">
                    <span>Stok</span>
                    <strong>Rapi</strong>
                </div>
            </div>
        </section>

        <section class="side">
            <div class="login-card">
                <div class="card-top">
                    <div>
                        <h2 class="display login-title">Masuk</h2>
                        <p class="login-subtitle">Gunakan akun yang sudah terdaftar untuk melanjutkan.</p>
                    </div>
                    <span class="pill"><i class="fa-solid fa-shield-halved"></i> Secure</span>
                </div>

                <form id="loginForm" onsubmit="handleLogin(event)">
                    <div class="field">
                        <label for="username">Username</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" id="username" name="username" required autocomplete="username" placeholder="Masukkan username">
                        </div>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                            <button type="button" class="toggle-password" onclick="togglePassword()" aria-label="Tampilkan password">
                                <i class="fa-solid fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="actions">
                        <button type="submit" id="btnLogin" class="btn btn-primary">
                            <span id="btnLoginText"><i class="fa-solid fa-right-to-bracket"></i> Masuk</span>
                        </button>
                        <a href="self-order/index.php" class="btn btn-secondary" title="Self order">
                            <i class="fa-solid fa-store"></i>
                        </a>
                    </div>
                </form>

                <div class="help-strip">
                    Untuk permintaan barang login menggunakan akun staf atau langsung klik tombol request disamping kanan login.
                </div>
            </div>
        </section>
    </main>

    <div class="toast-container" id="toastContainer"></div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            icon.className = visible ? 'fa-solid fa-eye' : 'eye-closed';
        }

        function showToast(msg, type = 'info') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.textContent = msg;
            container.appendChild(toast);

            requestAnimationFrame(() => toast.classList.add('active'));
            setTimeout(() => {
                toast.classList.remove('active');
                setTimeout(() => toast.remove(), 250);
            }, 3600);
        }

        async function handleLogin(event) {
            event.preventDefault();
            const btn = document.getElementById('btnLogin');
            const btnText = document.getElementById('btnLoginText');
            const originalText = btnText.innerHTML;

            btn.disabled = true;
            btnText.innerHTML = '<span class="spinner"></span> Memproses';

            const data = Object.fromEntries(new FormData(event.target).entries());

            try {
                const res = await fetch('api.php?action=login', {
                    method: 'POST',
                    body: JSON.stringify(data)
                });
                const json = await res.json();

                if (json.status === 'success') {
                    showToast('Login berhasil. Mengalihkan...', 'success');
                    btnText.innerHTML = '<i class="fa-solid fa-check"></i> Berhasil';
                    setTimeout(() => {
                        window.location.href = json.redirect;
                    }, 700);
                } else {
                    showToast(json.msg || 'Username atau password salah', 'error');
                    btn.disabled = false;
                    btnText.innerHTML = originalText;
                }
            } catch (error) {
                showToast('Gagal terhubung ke server', 'error');
                btn.disabled = false;
                btnText.innerHTML = originalText;
            }
        }
    </script>
</body>
</html>
