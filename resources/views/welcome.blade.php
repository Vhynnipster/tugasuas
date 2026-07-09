<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QRCafeSaaS - Solusi Digitalisasi Menu Cafe & Restoran Anda</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            200: '#ddd6fe',
                            300: '#c4b5fd',
                            400: '#a78bfa',
                            500: '#8b5cf6',
                            600: '#7c3aed',
                            700: '#6d28d9',
                            800: '#5b21b6',
                            900: '#4c1d95',
                        },
                        dark: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            800: '#1e293b',
                            900: '#0f172a',
                            950: '#020617',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #020617;
            background-image: 
                radial-gradient(at 0% 0%, rgba(124, 58, 237, 0.08) 0px, transparent 50%), 
                radial-gradient(at 100% 0%, rgba(79, 70, 229, 0.08) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(99, 102, 241, 0.05) 0px, transparent 50%);
        }
        .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .glass-panel {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="text-slate-200 antialiased min-h-screen flex flex-col">

    <!-- Top Navigation Bar -->
    <nav class="border-b border-slate-900/60 bg-dark-950/40 backdrop-blur-md sticky top-0 z-50 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <a href="/" class="flex items-center space-x-3 group">
                        <div class="bg-gradient-to-tr from-primary-600 to-indigo-500 p-2 rounded-xl text-white shadow-lg shadow-primary-500/20 group-hover:scale-105 transition-all">
                            <i class="fa-solid fa-qrcode text-lg animate-pulse"></i>
                        </div>
                        <span class="font-display font-bold text-xl tracking-tight bg-gradient-to-r from-white via-slate-200 to-primary-400 bg-clip-text text-transparent">
                            QRCafe<span class="text-primary-500 text-sm font-semibold ml-0.5">SaaS</span>
                        </span>
                    </a>
                </div>
                
                <div class="hidden md:flex space-x-8 text-sm">
                    <a href="#fitur" class="text-slate-400 hover:text-white transition-colors">Fitur</a>
                    <a href="#cara-kerja" class="text-slate-400 hover:text-white transition-colors">Cara Kerja</a>
                    <a href="#harga" class="text-slate-400 hover:text-white transition-colors">Harga</a>
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" 
                            class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-primary-600 hover:bg-primary-500 transition-all shadow-md shadow-primary-600/10">
                            Dashboard Admin <i class="fa-solid fa-arrow-right ml-1.5 text-[10px]"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Log In</a>
                        <a href="{{ route('register') }}" 
                            class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-gradient-to-r from-primary-600 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 transition-all shadow-md shadow-primary-600/15">
                            Daftarkan Cafe
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        <!-- Hero Section -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-20 text-center relative overflow-hidden">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-primary-600/10 rounded-full blur-3xl pointer-events-none"></div>
            
            <div class="relative z-10 max-w-3xl mx-auto">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-primary-500/10 text-primary-400 border border-primary-500/20 mb-6">
                    <i class="fa-solid fa-sparkles mr-1.5 animate-pulse"></i> Solusi Menu Digital Premium
                </span>
                
                <h1 class="font-display font-extrabold text-4xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-tight">
                    Sajikan Menu Digital Cafe Anda <span class="bg-gradient-to-r from-primary-400 via-indigo-400 to-indigo-300 bg-clip-text text-transparent">Secara Instan</span>
                </h1>
                
                <p class="mt-6 text-base sm:text-lg text-slate-400 max-w-2xl mx-auto leading-relaxed">
                    Ubah menu fisik menjadi menu digital interaktif. Pelanggan cukup memindai QR code meja dari perangkat apa pun, tanpa unduh aplikasi, dan langsung pesan.
                </p>

                <!-- Action Cards & Scanner Trigger -->
                <div class="mt-10 flex flex-col sm:flex-row justify-center items-center gap-4">
                    <button onclick="openScannerModal()" 
                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 border border-transparent text-sm font-bold rounded-xl text-white bg-gradient-to-r from-primary-600 via-primary-500 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 shadow-xl shadow-primary-600/20 transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                        <i class="fa-solid fa-qrcode text-lg mr-2 animate-bounce"></i> Pindai QR Code Meja
                    </button>
                    
                    <a href="{{ route('register') }}" 
                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 border border-slate-800 rounded-xl text-sm font-semibold text-slate-300 bg-slate-900/60 hover:bg-slate-800/80 backdrop-blur-xl transition-all">
                        Daftar Sebagai Cafe Owner
                    </a>
                </div>
            </div>
        </section>

        <!-- Customer Scanner Modal -->
        <div id="customer-scanner-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
            <!-- Overlay -->
            <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeScannerModal()"></div>
            
            <!-- Modal Content -->
            <div class="relative bg-slate-900 border border-slate-800 p-6 rounded-2xl max-w-sm w-full mx-4 shadow-2xl space-y-4">
                <div class="flex justify-between items-center pb-2 border-b border-slate-800">
                    <h3 class="font-display font-semibold text-white flex items-center gap-2">
                        <i class="fa-solid fa-camera text-primary-400"></i> Pindai QR Code Meja
                    </h3>
                    <button onclick="closeScannerModal()" class="text-slate-500 hover:text-slate-200">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>
                
                <!-- Manual code entry inside modal -->
                <div>
                    <label for="table-code-modal" class="block text-[10px] font-semibold text-slate-400 mb-1.5 uppercase tracking-wider">Masukkan Kode Meja</label>
                    <div class="flex gap-1.5">
                        <input type="text" id="table-code-modal" placeholder="Kode 12-digit / URL..." 
                            class="flex-grow px-3 py-2 border border-slate-800 rounded-xl bg-slate-950 text-slate-100 placeholder-slate-650 text-xs focus:outline-none focus:ring-1 focus:ring-primary-500">
                        <button onclick="handleManualCodeModal()" 
                            class="px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-500 text-xs font-semibold text-white shadow-md active:scale-95">
                            Buka
                        </button>
                    </div>
                    <div id="manual-error-modal" class="text-rose-400 text-[10px] mt-1.5 hidden flex items-center gap-1">
                        <i class="fa-solid fa-circle-exclamation"></i> Format kode/tautan tidak valid.
                    </div>
                </div>
                
                <div class="relative flex py-1 items-center">
                    <div class="flex-grow border-t border-slate-800/80"></div>
                    <span class="flex-shrink mx-3 text-slate-600 text-[10px] font-bold uppercase tracking-wider">Atau Pindai Kamera</span>
                    <div class="flex-grow border-t border-slate-800/80"></div>
                </div>
                
                <div class="flex justify-between items-center bg-slate-950 px-2 py-1.5 rounded-lg text-xs">
                    <span class="text-slate-400 text-[10px]"><i class="fa-solid fa-video text-primary-400 mr-1"></i> Kamera</span>
                    <select id="camera-select-modal" onchange="switchCameraModal()" 
                        class="bg-transparent text-slate-200 border-none outline-none focus:ring-0 max-w-[130px] truncate text-[10px] font-semibold cursor-pointer">
                        <option value="" class="bg-slate-950 text-slate-200">Mendeteksi...</option>
                    </select>
                </div>
                
                <!-- Scan Window -->
                <div class="relative w-full aspect-square max-w-[240px] mx-auto rounded-xl overflow-hidden bg-slate-950 border border-slate-800">
                    <div id="reader-modal" class="w-full h-full"></div>
                    
                    <!-- Overlay reticle -->
                    <div class="absolute inset-0 pointer-events-none flex flex-col justify-between p-6 border-0">
                        <div class="flex justify-between">
                            <div class="w-5 h-5 border-t-2 border-l-2 border-primary-500 rounded-tl-md"></div>
                            <div class="w-5 h-5 border-t-2 border-r-2 border-primary-500 rounded-tr-md"></div>
                        </div>
                        <div class="w-full flex justify-center text-center">
                            <span class="text-[9px] font-bold uppercase tracking-wider text-primary-400 bg-slate-950/80 px-2 py-0.5 rounded backdrop-blur-sm animate-pulse">Arahkan ke QR</span>
                        </div>
                        <div class="flex justify-between">
                            <div class="w-5 h-5 border-b-2 border-l-2 border-primary-500 rounded-bl-md"></div>
                            <div class="w-5 h-5 border-b-2 border-r-2 border-primary-500 rounded-br-md"></div>
                        </div>
                    </div>
                </div>
                
                <div id="scanner-feedback-modal" class="text-center text-[10px] text-slate-400 mt-2">
                    Menghubungkan kamera...
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <section id="fitur" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 border-t border-slate-900/60 scroll-mt-16">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-white tracking-tight">
                    Mengapa Memilih QRCafeSaaS?
                </h2>
                <p class="text-slate-400 mt-4 text-sm sm:text-base">
                    Sistem digitalisasi menu terintegrasi yang dirancang khusus untuk mempermudah operasional bisnis kuliner Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass-panel p-6 rounded-2xl flex flex-col justify-between hover:border-slate-800 transition-colors">
                    <div>
                        <div class="bg-primary-500/10 text-primary-400 p-3.5 rounded-xl inline-block mb-6 border border-primary-500/10">
                            <i class="fa-solid fa-mobile-screen-button text-2xl"></i>
                        </div>
                        <h3 class="font-display font-bold text-lg text-white mb-2">Desain Ramah Perangkat</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Pelanggan dapat membuka menu dengan cepat dari peramban perangkat apa pun (Ponsel, Tablet, Laptop, desktop) tanpa harus mengunduh aplikasi tambahan.
                        </p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="glass-panel p-6 rounded-2xl flex flex-col justify-between hover:border-slate-800 transition-colors">
                    <div>
                        <div class="bg-indigo-500/10 text-indigo-400 p-3.5 rounded-xl inline-block mb-6 border border-indigo-500/10">
                            <i class="fa-solid fa-list-check text-2xl"></i>
                        </div>
                        <h3 class="font-display font-bold text-lg text-white mb-2">Manajemen Menu Dinamis</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Perbarui nama menu, foto hidangan, harga, kategori, hingga status ketersediaan secara langsung (*real-time*) lewat dashboard admin Anda.
                        </p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="glass-panel p-6 rounded-2xl flex flex-col justify-between hover:border-slate-800 transition-colors">
                    <div>
                        <div class="bg-emerald-500/10 text-emerald-400 p-3.5 rounded-xl inline-block mb-6 border border-emerald-500/10">
                            <i class="fa-solid fa-qrcode text-2xl"></i>
                        </div>
                        <h3 class="font-display font-bold text-lg text-white mb-2">Generator QR Meja Instan</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Cukup ketik nomor/nama meja, dan sistem SaaS kami otomatis membuat QR code beresolusi tinggi yang siap dicetak dengan tiket layout yang elegan.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section id="cara-kerja" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 border-t border-slate-900/60 scroll-mt-16 bg-slate-950/20 rounded-3xl">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-white tracking-tight">
                    Bagaimana Sistem Bekerja?
                </h2>
                <p class="text-slate-400 mt-4 text-sm sm:text-base">
                    Hanya butuh 3 langkah mudah untuk membawa cafe Anda ke masa depan digital.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <!-- Step 1 -->
                <div class="relative">
                    <div class="bg-slate-900 border border-slate-800 w-12 h-12 rounded-full flex items-center justify-center text-primary-400 font-bold mx-auto mb-4">
                        1
                    </div>
                    <h3 class="font-display font-semibold text-white mb-2">Daftarkan Akun & Cafe</h3>
                    <p class="text-xs text-slate-400 px-4 leading-relaxed">
                        Daftar akun cafe owner dan isi profil cafe Anda. Kategori menu default siap disesuaikan.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="relative">
                    <div class="bg-slate-900 border border-slate-800 w-12 h-12 rounded-full flex items-center justify-center text-primary-400 font-bold mx-auto mb-4">
                        2
                    </div>
                    <h3 class="font-display font-semibold text-white mb-2">Buat Menu & Nomor Meja</h3>
                    <p class="text-xs text-slate-400 px-4 leading-relaxed">
                        Unggah foto menu hidangan lezat Anda, tentukan harga, dan buat daftar meja dengan sekali klik.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="relative">
                    <div class="bg-slate-900 border border-slate-800 w-12 h-12 rounded-full flex items-center justify-center text-primary-400 font-bold mx-auto mb-4">
                        3
                    </div>
                    <h3 class="font-display font-semibold text-white mb-2">Cetak & Siap Digunakan</h3>
                    <p class="text-xs text-slate-400 px-4 leading-relaxed">
                        Unduh atau cetak QR code meja dan tempelkan di meja cafe. Pelanggan dapat memindainya langsung!
                    </p>
                </div>
            </div>
        </section>

        <!-- Pricing Tier Section -->
        <section id="harga" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 border-t border-slate-900/60 scroll-mt-16">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-white tracking-tight">
                    Paket Harga SaaS yang Fleksibel
                </h2>
                <p class="text-slate-400 mt-4 text-sm sm:text-base">
                    Pilih paket sesuai kebutuhan bisnis cafe Anda, mulai dari gratis hingga fitur profesional tanpa batas.
                </p>
            </div>

            <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Free Tier -->
                <div class="glass-panel p-8 rounded-3xl flex flex-col justify-between border-slate-800 relative">
                    <div>
                        <h3 class="font-display font-bold text-xl text-white">Free Starter Plan</h3>
                        <p class="text-xs text-slate-400 mt-1">Cocok untuk mencoba digitalisasi menu awal.</p>
                        
                        <div class="mt-6 mb-6">
                            <span class="text-4xl font-extrabold text-white">Rp 0</span>
                            <span class="text-slate-500 text-xs font-semibold"> / selamanya</span>
                        </div>
                        
                        <ul class="space-y-3.5 text-xs text-slate-300 border-t border-slate-800/80 pt-6">
                            <li class="flex items-center"><i class="fa-solid fa-circle-check text-emerald-400 mr-2.5"></i> Batas hingga 15 Item Menu</li>
                            <li class="flex items-center"><i class="fa-solid fa-circle-check text-emerald-400 mr-2.5"></i> Batas hingga 5 Nomor Meja</li>
                            <li class="flex items-center"><i class="fa-solid fa-circle-check text-emerald-400 mr-2.5"></i> Generator QR Code Standar</li>
                            <li class="flex items-center text-slate-500"><i class="fa-solid fa-circle-xmark text-slate-600 mr-2.5"></i> Tanpa Logo Custom Cafe</li>
                        </ul>
                    </div>
                    
                    <a href="{{ route('register') }}" 
                        class="w-full mt-8 py-3 rounded-xl border border-slate-800 hover:bg-slate-900 font-semibold text-sm text-center text-slate-200 block transition-colors">
                        Mulai Secara Gratis
                    </a>
                </div>

                <!-- Pro Plan -->
                <div class="glass-panel p-8 rounded-3xl flex flex-col justify-between border-primary-500/30 relative overflow-hidden ring-1 ring-primary-500/20 bg-gradient-to-b from-primary-950/20 to-transparent">
                    <div class="absolute top-0 right-0 bg-primary-600 text-white font-bold text-[9px] uppercase tracking-wider py-1 px-4 rounded-bl-xl shadow-md">Terpopuler</div>
                    
                    <div>
                        <h3 class="font-display font-bold text-xl text-white">Pro Coffee Business</h3>
                        <p class="text-xs text-slate-400 mt-1">Fitur lengkap tanpa batas untuk cafe profesional.</p>
                        
                        <div class="mt-6 mb-6">
                            <span class="text-4xl font-extrabold text-white">Rp 99.000</span>
                            <span class="text-slate-500 text-xs font-semibold"> / bulan</span>
                        </div>
                        
                        <ul class="space-y-3.5 text-xs text-slate-300 border-t border-slate-800/80 pt-6">
                            <li class="flex items-center"><i class="fa-solid fa-circle-check text-primary-400 mr-2.5"></i> Item Menu Tanpa Batas</li>
                            <li class="flex items-center"><i class="fa-solid fa-circle-check text-primary-400 mr-2.5"></i> Nomor Meja Tanpa Batas</li>
                            <li class="flex items-center"><i class="fa-solid fa-circle-check text-primary-400 mr-2.5"></i> Download & Cetak QR Instan</li>
                            <li class="flex items-center"><i class="fa-solid fa-circle-check text-primary-400 mr-2.5"></i> Unggah Logo Custom Cafe</li>
                            <li class="flex items-center"><i class="fa-solid fa-circle-check text-primary-400 mr-2.5"></i> Prioritas Bantuan Staf Admin</li>
                        </ul>
                    </div>
                    
                    <a href="{{ route('register') }}" 
                        class="w-full mt-8 py-3 rounded-xl bg-gradient-to-r from-primary-600 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 font-bold text-sm text-center text-white block transition-all shadow-lg shadow-primary-600/20 transform hover:scale-[1.01]">
                        Langganan Sekarang
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-900 bg-slate-950/60 py-10 text-slate-500 text-xs mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center space-x-3">
                <div class="bg-slate-900 p-2 rounded-xl text-primary-400 border border-slate-800">
                    <i class="fa-solid fa-qrcode text-base"></i>
                </div>
                <span class="font-display font-bold text-base text-slate-300">
                    QRCafe<span class="text-primary-500 text-xs font-semibold ml-0.5">SaaS</span>
                </span>
            </div>
            <p>&copy; 2026 QRCafeSaaS - Solusi Digitalisasi Menu Cafe & Restoran. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <!-- HTML5 QRCode Scanner Script -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        let html5QrCode = null;
        let isScanning = false;
        let audioContext = null;

        function playBeep() {
            try {
                if (!audioContext) {
                    audioContext = new (window.AudioContext || window.webkitAudioContext)();
                }
                const osc = audioContext.createOscillator();
                const gain = audioContext.createGain();
                
                osc.type = "sine";
                osc.frequency.value = 1200; 
                gain.gain.setValueAtTime(0.2, audioContext.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.15);
                
                osc.connect(gain);
                gain.connect(audioContext.destination);
                
                osc.start();
                osc.stop(audioContext.currentTime + 0.15);
            } catch (e) {
                console.error("Audio beep failed:", e);
            }
        }

        function openScannerModal() {
            document.getElementById('customer-scanner-modal').classList.remove('hidden');
            isScanning = true;
            initScannerModal();
        }

        function closeScannerModal() {
            document.getElementById('customer-scanner-modal').classList.add('hidden');
            document.getElementById('manual-error-modal').classList.add('hidden');
            document.getElementById('table-code-modal').value = '';
            
            isScanning = false;
            if (html5QrCode) {
                html5QrCode.stop().then(() => {
                    console.log("Scanner stopped.");
                }).catch(err => {
                    console.error("Error stopping scanner:", err);
                });
            }
        }

        function initScannerModal() {
            const feedback = document.getElementById('scanner-feedback-modal');
            const cameraSelect = document.getElementById('camera-select-modal');
            
            feedback.innerText = "Membuka kamera...";
            cameraSelect.innerHTML = `<option value="">Mendeteksi...</option>`;

            // Request cameras
            Html5Qrcode.getCameras().then(devices => {
                if (devices && devices.length) {
                    // Populate cameras
                    cameraSelect.innerHTML = '';
                    devices.forEach((device, index) => {
                        const option = document.createElement('option');
                        option.value = device.id;
                        option.text = device.label || `Kamera ${index + 1}`;
                        cameraSelect.appendChild(option);
                    });

                    // Prefer back camera if available
                    let cameraId = devices[0].id;
                    const backCamera = devices.find(device => 
                        device.label.toLowerCase().includes('back') || 
                        device.label.toLowerCase().includes('belakang') || 
                        device.label.toLowerCase().includes('environment')
                    );
                    
                    if (backCamera) {
                        cameraId = backCamera.id;
                        cameraSelect.value = cameraId;
                    }

                    // Start scanning
                    startScanningWithId(cameraId);
                } else {
                    feedback.innerText = "Kamera tidak ditemukan pada perangkat Anda.";
                    stopScanning();
                }
            }).catch(err => {
                console.error("Camera detection error:", err);
                feedback.innerText = "Izin kamera ditolak atau tidak didukung.";
                stopScanning();
            });
        }

        // Start scanner with specific camera ID
        function startScanningWithId(cameraId) {
            const feedback = document.getElementById('scanner-feedback');
            
            if (html5QrCode) {
                html5QrCode.stop().then(() => {
                    launchScanner(cameraId);
                }).catch(() => {
                    launchScanner(cameraId);
                });
            } else {
                html5QrCode = new Html5Qrcode("reader");
                launchScanner(cameraId);
            }
        }

        function launchScanner(cameraId) {
            const feedback = document.getElementById('scanner-feedback');
            isScanning = true;

            html5QrCode.start(
                cameraId,
                {
                    fps: 15,
                    qrbox: function(width, height) {
                        const minDim = Math.min(width, height);
                        return {
                            width: Math.floor(minDim * 0.75),
                            height: Math.floor(minDim * 0.75)
                        };
                    }
                },
                (decodedText, decodedResult) => {
                    // Success callback
                    playBeep();
                    feedback.innerHTML = `<span class="text-emerald-400 font-bold"><i class="fa-solid fa-circle-check"></i> QR Code Terdeteksi! Mengalihkan...</span>`;
                    
                    // Parse target identifier
                    processScannedText(decodedText);
                },
                (errorMessage) => {
                    // verbose error logs, omit to avoid performance clutter
                }
            ).then(() => {
                feedback.innerText = "Arahkan kamera ke QR Code di meja Anda.";
            }).catch(err => {
                console.error("Failed to start scan:", err);
                feedback.innerText = "Gagal memulai kamera. Perangkat mungkin sedang menggunakan kamera di tab/app lain.";
                stopScanning();
            });
        }

        // Switch camera handler
        function switchCamera() {
            const cameraSelect = document.getElementById('camera-select');
            if (cameraSelect.value && isScanning) {
                startScanningWithId(cameraSelect.value);
            }
        }

        // Stop scanning helper
        function stopScanning() {
            const scannerContainer = document.getElementById('scanner-container');
            const btnText = document.getElementById('scanner-btn-text');
            const btnToggle = document.getElementById('btn-toggle-scanner');
            const feedback = document.getElementById('scanner-feedback');

            isScanning = false;
            btnToggle.classList.replace('text-rose-400', 'text-primary-400');
            btnToggle.classList.replace('bg-rose-500/5', 'bg-primary-500/5');
            btnToggle.classList.replace('border-rose-500/20', 'border-primary-500/20');
            btnText.innerText = "Aktifkan Kamera Scanner";
            scannerContainer.classList.add('hidden');

            if (html5QrCode) {
                html5QrCode.stop().then(() => {
                    feedback.innerText = "Kamera dimatikan.";
                }).catch(err => {
                    console.error("Failed to stop scanner:", err);
                });
            }
        }

        // Process code or full URL scanned
        function processScannedText(decodedText) {
            // Trim whitespace
            let text = decodedText.trim();
            let identifier = "";

            // Check if it's a URL ending with /menu/12-char-code
            const urlRegex = /\/menu\/([a-zA-Z0-9]{12})/i;
            const match = text.match(urlRegex);

            if (match && match[1]) {
                identifier = match[1];
            } else if (text.length === 12 && /^[a-zA-Z0-9]+$/.test(text)) {
                // If it is just a 12-char code
                identifier = text;
            } else {
                // Fallback: try to see if there is any 12 character alphanumeric string at the end of the text
                const generalMatch = /([a-zA-Z0-9]{12})$/.exec(text);
                if (generalMatch) {
                    identifier = generalMatch[1];
                }
            }

            if (identifier) {
                // Stop scanner
                if (html5QrCode) {
                    html5QrCode.stop().then(() => {
                        window.location.href = `/menu/${identifier}`;
                    }).catch(() => {
                        window.location.href = `/menu/${identifier}`;
                    });
                } else {
                    window.location.href = `/menu/${identifier}`;
                }
            } else {
                document.getElementById('scanner-feedback').innerHTML = `<span class="text-rose-400 font-semibold"><i class="fa-solid fa-circle-xmark"></i> QR Code bukan merupakan menu cafe yang valid.</span>`;
            }
        }

        // Handle manual text input
        function handleManualCode() {
            const input = document.getElementById('table-code');
            const error = document.getElementById('manual-error');
            let text = input.value.trim();
            let identifier = "";

            error.classList.add('hidden');

            // Try to extract identifier
            const urlRegex = /\/menu\/([a-zA-Z0-9]{12})/i;
            const match = text.match(urlRegex);

            if (match && match[1]) {
                identifier = match[1];
            } else if (text.length === 12 && /^[a-zA-Z0-9]+$/.test(text)) {
                identifier = text;
            } else {
                const generalMatch = /([a-zA-Z0-9]{12})$/.exec(text);
                if (generalMatch) {
                    identifier = generalMatch[1];
                }
            }

            if (identifier) {
                window.location.href = `/menu/${identifier}`;
            } else {
                error.classList.remove('hidden');
            }
        }
    </script>
</body>
</html>
