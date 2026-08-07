<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Situs Dalam Pengembangan | MKDev Webapps</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-dark: #0b0f19;
            --card-bg: rgba(20, 26, 44, 0.6);
            --primary-cyan: #00f2fe;
            --secondary-blue: #4facfe;
            --text-muted: #8fa0dd;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
        }

        /* Background Glow Effect */
        body::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: linear-gradient(45deg, var(--primary-cyan), var(--secondary-blue));
            border-radius: 50%;
            filter: blur(150px);
            top: 15%;
            left: 10%;
            z-index: 0;
            opacity: 0.4;
        }

        body::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            background: linear-gradient(45deg, #b5179e, #7209b7);
            border-radius: 50%;
            filter: blur(130px);
            bottom: 15%;
            right: 10%;
            z-index: 0;
            opacity: 0.3;
        }

        .main-container {
            z-index: 10;
            position: relative;
            max-width: 650px;
            width: 100%;
            padding: 20px;
        }

        /* Glassmorphism Card */
        .dev-card {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .brand-logo {
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: 2px;
            background: linear-gradient(45deg, #ffffff, var(--text-muted));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        /* Animated Icon */
        .icon-box {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px auto;
            background: rgba(0, 242, 254, 0.1);
            border: 1px solid rgba(0, 242, 254, 0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .icon-box i {
            font-size: 2.2rem;
            background: linear-gradient(45deg, var(--primary-cyan), var(--secondary-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: pulse 2s infinite alternate;
        }

        h1 {
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 15px;
            background: linear-gradient(45deg, #ffffff, #e2e8f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        p.subtitle {
            color: var(--text-muted);
            font-size: 1.05rem;
            line-height: 1.6;
            margin-bottom: 35px;
        }

        /* Custom Progress Bar */
        .progress-wrapper {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 6px;
            border-radius: 50px;
            margin-bottom: 15px;
        }

        .progress-bar-custom {
            height: 12px;
            border-radius: 50px;
            background: linear-gradient(90deg, var(--secondary-blue), var(--primary-cyan));
            box-shadow: 0 0 15px rgba(0, 242, 254, 0.6);
            width: 75%; /* Sesuaikan tingkat progres di sini */
            transition: width 1s ease-in-out;
        }

        .status-text {
            font-size: 0.85rem;
            color: var(--primary-cyan);
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* Footer Info */
        .footer-info {
            margin-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            padding-top: 25px;
        }

        .badge-shortcut {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            padding: 3px 8px;
            border-radius: 6px;
            font-family: monospace;
            font-size: 0.8rem;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 0.8; }
            100% { transform: scale(1.1); opacity: 1; filter: drop-shadow(0 0 8px rgba(0,242,254,0.5)); }
        }

        /* Toast Alert Styling */
        .custom-toast {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: rgba(11, 15, 25, 0.9);
            border: 1px solid var(--primary-cyan);
            color: #fff;
            padding: 12px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            display: none;
            z-index: 1000;
            align-items: center;
            gap: 10px;
            backdrop-filter: blur(8px);
        }
    </style>
</head>
<body>

    <div class="main-container">
        <div class="dev-card">
            <div class="brand-logo">MKDev Webapps</div>

            <div class="icon-box">
                <i class="bi bi-cpu-fill"></i>
            </div>

            <h1>Situs Dalam Pengembangan</h1>
            
            <p class="subtitle">
                Kami sedang meracik kode baru, mengoptimalkan database, dan memoles visual antarmuka sistem agar lebih responsif, segar, dan andal untukmu. 
            </p>

            <div class="mx-auto" style="max-width: 455px;">
                <div class="d-flex justify-content-between mb-2 px-1">
                    <span class="text-white-50 small">Tahap Pengembangan</span>
                    <span class="status-text">75% SELESAI</span>
                </div>
                <div class="progress-wrapper">
                    <div class="progress-bar-custom"></div>
                </div>
                <p class="text-white-50 small mt-3">
                    <i class="bi bi-info-circle me-1 text-info"></i> Seluruh data antrean aplikasi POS dan log lokal tetap aman tersimpan di sistem.
                </p>
            </div>

            <div class="footer-info d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="text-start">
                    <span class="d-block text-white-50 small">Developer Hub</span>
                    <span class="small text-white font-monospace">v2.0.1-beta</span>
                </div>
                <div class="text-end">
                    <span class="text-white-50 small d-block mb-1">Butuh bantuan cepat?</span>
                    <button class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="triggerSecretCallback()">
                        <i class="bi bi-terminal me-1"></i> Hubungi Dev
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="devToast" class="custom-toast">
        <i class="bi bi-patch-check-fill text-info"></i>
        <span id="toastMessage">Menghubungkan ke core engineer...</span>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Fungsi Interaksi Interaktif saat tombol diklik
        function triggerSecretCallback() {
            showToast("Membuka jalur pintas komunikasi MKDev...");
            setTimeout(() => {
                // Kamu bisa mengarahkan ini ke nomor WhatsApp milikmu atau route internal admin back-end
                window.location.href = "https://wa.me/6285797122038?text=Halo%20MKDev,%20saya%20terkait%20pembaruan%20aplikasi%20Bumdes";
            }, 1200);
        }

        // Helper fungsi Toast Notification ala Aplikasi POS Modern
        function showToast(message) {
            const toast = document.getElementById('devToast');
            document.getElementById('toastMessage').innerText = message;
            toast.style.display = 'flex';
            
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        // BONUS INTERAKTIF: Hotkey Rahasia (Tekan F2 atau H untuk langsung memicu kontak developer)
        document.addEventListener('keydown', function(e) {
            if (e.key === 'F2' || e.key === 'h' || e.key === 'H') {
                e.preventDefault();
                triggerSecretCallback();
            }
        });
    </script>
</body>
</html>