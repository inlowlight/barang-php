<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oops! - <?php echo isset($_GET['code']) ? htmlspecialchars($_GET['code']) : '404'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #f5f5f0;
            --card-yellow: #f5c842;
            --card-pink: #ffb6c1;
            --card-blue: #87ceeb;
            --card-green: #a8e6cf;
            --border: #2a2a2a;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: hidden;
        }
        
        .container {
            text-align: center;
            max-width: 500px;
            z-index: 10;
        }
        
        .error-code {
            font-size: 8rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 10px;
            position: relative;
            display: inline-block;
        }
        
        .error-code span {
            display: inline-block;
            animation: bounce 0.6s ease infinite;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .error-code span:nth-child(2) { animation-delay: 0.1s; }
        .error-code span:nth-child(3) { animation-delay: 0.2s; }
        
        .error-code span:hover {
            transform: scale(1.2) rotate(10deg);
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .emoji-container {
            font-size: 5rem;
            margin: 20px 0;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .emoji-container:hover {
            transform: scale(1.3) rotate(15deg);
        }
        
        .message {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--border);
        }
        
        .sub-message {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 14px 28px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: var(--card-yellow);
            color: var(--border);
        }
        
        .btn-secondary {
            background: white;
            color: var(--border);
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        /* Floating shapes */
        .shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
        }
        
        .shape {
            position: absolute;
            border: 3px solid var(--border);
            border-radius: 16px;
            animation: float 6s ease-in-out infinite;
        }
        
        .shape-1 { width: 80px; height: 80px; background: var(--card-yellow); top: 10%; left: 5%; animation-delay: 0s; }
        .shape-2 { width: 60px; height: 60px; background: var(--card-pink); top: 20%; right: 10%; animation-delay: 1s; border-radius: 50%; }
        .shape-3 { width: 100px; height: 100px; background: var(--card-blue); bottom: 15%; left: 10%; animation-delay: 2s; }
        .shape-4 { width: 50px; height: 50px; background: var(--card-green); bottom: 25%; right: 15%; animation-delay: 0.5s; border-radius: 50%; }
        .shape-5 { width: 70px; height: 70px; background: var(--card-yellow); top: 50%; left: 80%; animation-delay: 1.5s; }
        .shape-6 { width: 40px; height: 40px; background: var(--card-pink); top: 70%; left: 3%; animation-delay: 2.5s; border-radius: 50%; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        /* Fun fact card */
        .fun-fact {
            margin-top: 40px;
            background: white;
            border: 2px solid var(--border);
            border-radius: 16px;
            padding: 20px;
            max-width: 400px;
        }
        
        .fun-fact-title {
            font-weight: 700;
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .fun-fact-text {
            font-size: 0.95rem;
            line-height: 1.5;
        }
        
        /* Click counter */
        .click-counter {
            margin-top: 20px;
            font-size: 0.85rem;
            color: #999;
        }
        
        .click-counter span {
            font-weight: 700;
            color: var(--border);
        }
        
        /* Easter egg */
        .easter-egg {
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 0.75rem;
            color: #ccc;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .easter-egg:hover {
            color: var(--border);
        }
        
        /* Confetti */
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            pointer-events: none;
            animation: confetti-fall 3s linear forwards;
        }
        
        @keyframes confetti-fall {
            0% { transform: translateY(-100vh) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
        }
        
        @media (max-width: 600px) {
            .error-code { font-size: 5rem; }
            .emoji-container { font-size: 3rem; }
            .message { font-size: 1.2rem; }
            .shape { display: none; }
        }
    </style>
</head>
<body>
    <div class="shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
        <div class="shape shape-5"></div>
        <div class="shape shape-6"></div>
    </div>
    
    <div class="container">
        <?php
        $code = isset($_GET['code']) ? intval($_GET['code']) : 404;
        
        $errors = [
            400 => [
                'emoji' => '🤔',
                'title' => 'Bad Request!',
                'message' => 'Request kamu agak membingungkan. Coba lagi dengan cara yang benar ya!',
                'funFact' => 'Error 400 pertama kali didefinisikan pada RFC 2616 tahun 1999. Sudah lebih dari 25 tahun!'
            ],
            401 => [
                'emoji' => '🔐',
                'title' => 'Siapa Kamu?',
                'message' => 'Halaman ini butuh login dulu. Jangan malu-malu, masuk saja!',
                'funFact' => 'Password yang paling umum digunakan adalah "123456". Jangan pakai itu ya!'
            ],
            403 => [
                'emoji' => '🚫',
                'title' => 'Akses Ditolak!',
                'message' => 'Maaf, kamu tidak punya izin untuk masuk ke sini. Area VIP ini!',
                'funFact' => 'Error 403 beda dengan 401. 401 = belum login, 403 = sudah login tapi tetap tidak boleh.'
            ],
            404 => [
                'emoji' => '🔍',
                'title' => 'Halaman Hilang!',
                'message' => 'Sepertinya halaman ini sedang liburan atau pindah rumah tanpa bilang-bilang.',
                'funFact' => 'Nama "404" berasal dari ruang server di CERN tempat World Wide Web pertama kali dibuat!'
            ],
            500 => [
                'emoji' => '💥',
                'title' => 'Server Kelelahan!',
                'message' => 'Server kami sedang istirahat sebentar. Mungkin terlalu banyak kopi.',
                'funFact' => 'Error 500 adalah "catch-all" untuk kesalahan server. Kalau bingung, server bilang 500!'
            ],
            502 => [
                'emoji' => '🌉',
                'title' => 'Jembatan Rusak!',
                'message' => 'Gateway kami sedang bermasalah. Coba lagi dalam beberapa saat.',
                'funFact' => 'Bad Gateway biasanya terjadi saat server proxy tidak bisa berkomunikasi dengan server utama.'
            ],
            503 => [
                'emoji' => '🛠️',
                'title' => 'Sedang Diperbaiki!',
                'message' => 'Layanan sedang dalam pemeliharaan. Kami akan kembali secepatnya!',
                'funFact' => 'Error 503 sering muncul saat website viral dan servernya kewalahan pengunjung.'
            ],
            504 => [
                'emoji' => '⏰',
                'title' => 'Waktu Habis!',
                'message' => 'Server terlalu lama merespons. Mungkin sedang overthinking.',
                'funFact' => 'Gateway Timeout biasanya terjadi jika proses memakan waktu lebih dari 30-60 detik.'
            ]
        ];
        
        $error = isset($errors[$code]) ? $errors[$code] : $errors[404];
        $codeStr = str_split((string)$code);
        ?>
        
        <div class="error-code" onclick="explodeCode()">
            <?php foreach($codeStr as $digit): ?>
                <span><?php echo $digit; ?></span>
            <?php endforeach; ?>
        </div>
        
        <div class="emoji-container" onclick="changeEmoji(this)">
            <?php echo $error['emoji']; ?>
        </div>
        
        <h1 class="message"><?php echo $error['title']; ?></h1>
        <p class="sub-message"><?php echo $error['message']; ?></p>
        
        <div class="buttons">
            <a href="/" class="btn btn-primary">
                <i class="fa-solid fa-home"></i> Ke Beranda
            </a>
            <a href="javascript:history.back()" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            <a href="/self-order/" class="btn btn-secondary">
                <i class="fa-solid fa-cart-shopping"></i> Self Order
            </a>
        </div>
        
        <div class="fun-fact">
            <div class="fun-fact-title">
                <i class="fa-solid fa-lightbulb"></i> Fun Fact
            </div>
            <div class="fun-fact-text"><?php echo $error['funFact']; ?></div>
        </div>
        
        <div class="click-counter">
            Kamu sudah klik <span id="clicks">0</span> kali di halaman ini 🎯
        </div>
    </div>
    
    <div class="easter-egg" onclick="showEasterEgg()">psst... klik aku</div>
    
    <script>
        let clicks = 0;
        
        document.body.addEventListener('click', () => {
            clicks++;
            document.getElementById('clicks').textContent = clicks;
            
            if(clicks === 10) {
                showConfetti();
            }
            if(clicks === 50) {
                alert('Wow! 50 klik! Kamu benar-benar suka halaman error ini ya? 😄');
            }
        });
        
        const emojis = ['🔍', '😅', '🤷', '🙈', '🤖', '👻', '🎭', '🦄', '🌈', '🎪', '🎨', '🚀'];
        function changeEmoji(el) {
            const randomEmoji = emojis[Math.floor(Math.random() * emojis.length)];
            el.style.transform = 'scale(1.5) rotate(360deg)';
            setTimeout(() => {
                el.textContent = randomEmoji;
                el.style.transform = '';
            }, 300);
        }
        
        function explodeCode() {
            const spans = document.querySelectorAll('.error-code span');
            spans.forEach((span, i) => {
                const angle = (Math.random() - 0.5) * 60;
                const distance = 20 + Math.random() * 30;
                span.style.transform = `translateY(${-distance}px) rotate(${angle}deg)`;
                setTimeout(() => {
                    span.style.transform = '';
                }, 500);
            });
        }
        
        function showConfetti() {
            const colors = ['#f5c842', '#ffb6c1', '#87ceeb', '#a8e6cf', '#dda0dd', '#ffcc80'];
            for(let i = 0; i < 50; i++) {
                setTimeout(() => {
                    const confetti = document.createElement('div');
                    confetti.className = 'confetti';
                    confetti.style.left = Math.random() * 100 + 'vw';
                    confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                    confetti.style.borderRadius = Math.random() > 0.5 ? '50%' : '0';
                    document.body.appendChild(confetti);
                    setTimeout(() => confetti.remove(), 3000);
                }, i * 50);
            }
        }
        
        function showEasterEgg() {
            const messages = [
                'Kamu menemukan easter egg! 🥚',
                'Selamat! Kamu orang yang penasaran! 🎉',
                'Error 404: Easter egg not fou— eh, ketemu! 🐰',
                'Fun fact: Kamu sudah scroll sampai bawah! 📜',
                'Rahasia: Klik angka error 10x untuk kejutan! 🎁'
            ];
            alert(messages[Math.floor(Math.random() * messages.length)]);
        }
        
        // Make shapes draggable (fun interaction)
        document.querySelectorAll('.shape').forEach(shape => {
            shape.style.pointerEvents = 'auto';
            shape.style.cursor = 'grab';
            
            shape.addEventListener('click', () => {
                shape.style.transform = 'scale(1.3) rotate(180deg)';
                setTimeout(() => {
                    shape.style.transform = '';
                }, 500);
            });
        });
    </script>
</body>
</html>
