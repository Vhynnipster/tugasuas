<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - QR Cafe SaaS</title>
    
    <!-- Google Fonts (Inter & Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Premium Icons -->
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
            background-color: #020617; /* Sleek Dark Theme default */
        }
        .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        /* Custom scrollbar for premium look */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0f172a;
        }
        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
    </style>
    @yield('styles')
</head>
<body class="text-slate-200 antialiased min-h-screen flex flex-col">

    <!-- Navigation Header -->
    @auth
    <nav class="border-b border-slate-800 bg-dark-900/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                        <div class="bg-gradient-to-tr from-primary-600 to-indigo-500 p-2 rounded-xl text-white shadow-lg shadow-primary-500/20">
                            <i class="fa-solid fa-qrcode text-lg"></i>
                        </div>
                        <span class="font-display font-bold text-xl tracking-tight bg-gradient-to-r from-white via-slate-200 to-primary-400 bg-clip-text text-transparent">
                            QRCafe<span class="text-primary-500 text-sm font-semibold ml-0.5">SaaS</span>
                        </span>
                    </a>
                    
                    <div class="hidden md:flex ml-10 space-x-4">
                        <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-200' }}">
                            <i class="fa-solid fa-chart-pie mr-1.5"></i> Dashboard
                        </a>
                        <a href="{{ route('menu.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('menu.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-200' }}">
                            <i class="fa-solid fa-utensils mr-1.5"></i> Kelola Menu
                        </a>
                        <a href="{{ route('tables.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('tables.*') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-200' }}">
                            <i class="fa-solid fa-table-list mr-1.5"></i> Kelola Meja & QR
                        </a>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- Quick QR Scanner (Staff/Admin) -->
                    <button onclick="openAdminScanner()" 
                        class="p-2.5 text-primary-400 hover:text-primary-300 hover:bg-primary-500/10 rounded-xl border border-primary-500/10 transition-all flex items-center space-x-1.5"
                        title="Pindai QR Meja">
                        <i class="fa-solid fa-camera text-sm"></i>
                        <span class="hidden lg:inline text-xs font-semibold">Pindai Meja</span>
                    </button>

                    <div class="hidden sm:flex flex-col text-right">
                        <span class="text-xs text-slate-400">Cafe</span>
                        <span class="text-sm font-medium text-slate-200">{{ Auth::user()->cafe->name ?? 'Belum diatur' }}</span>
                    </div>
                    
                    <!-- Profile Dropdown (Simplified for convenience) -->
                    <div class="relative flex items-center space-x-2 border-l border-slate-800 pl-4">
                        <div class="h-9 w-9 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-primary-400 font-semibold shadow-inner">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <span class="hidden md:inline-block text-sm text-slate-300 font-medium">{{ Auth::user()->name }}</span>
                        
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition-all" title="Keluar">
                                <i class="fa-solid fa-right-from-bracket"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Menu Toggles -->
            <div class="md:hidden flex justify-around py-2 border-t border-slate-800/50 text-xs">
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center py-1 {{ request()->routeIs('dashboard') ? 'text-primary-400' : 'text-slate-400' }}">
                    <i class="fa-solid fa-chart-pie text-base mb-0.5"></i> Dashboard
                </a>
                <a href="{{ route('menu.index') }}" class="flex flex-col items-center py-1 {{ request()->routeIs('menu.*') ? 'text-primary-400' : 'text-slate-400' }}">
                    <i class="fa-solid fa-utensils text-base mb-0.5"></i> Menu
                </a>
                <a href="javascript:void(0)" onclick="openAdminScanner()" class="flex flex-col items-center py-1 text-slate-400 hover:text-primary-400">
                    <i class="fa-solid fa-camera text-base mb-0.5"></i> Scan QR
                </a>
                <a href="{{ route('tables.index') }}" class="flex flex-col items-center py-1 {{ request()->routeIs('tables.*') ? 'text-primary-400' : 'text-slate-400' }}">
                    <i class="fa-solid fa-table-list text-base mb-0.5"></i> Meja & QR
                </a>
            </div>
        </div>
    </nav>
    @endauth

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-900 bg-dark-950 py-6 text-center text-xs text-slate-500 mt-auto">
        <div class="max-w-7xl mx-auto px-4">
            <p>&copy; {{ date('Y') }} QRCafeSaaS - Solusi Digitalisasi Menu Cafe Anda.</p>
        </div>
    </footer>

    <!-- Admin Scanner Modal -->
    <div id="admin-scanner-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeAdminScanner()"></div>
        
        <!-- Modal Content -->
        <div class="relative bg-slate-900 border border-slate-855 p-6 rounded-2xl max-w-sm w-full mx-4 shadow-2xl space-y-4">
            <div class="flex justify-between items-center pb-2 border-b border-slate-800">
                <h3 class="font-display font-semibold text-white flex items-center gap-2">
                    <i class="fa-solid fa-camera text-primary-400"></i> Pindai QR Code Meja
                </h3>
                <button onclick="closeAdminScanner()" class="text-slate-500 hover:text-slate-200">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            
            <!-- Manual code entry inside admin modal -->
            <div>
                <label for="admin-table-code" class="block text-[10px] font-semibold text-slate-400 mb-1.5 uppercase tracking-wider">Masukkan Kode/Tautan Meja</label>
                <div class="flex gap-1.5">
                    <input type="text" id="admin-table-code" placeholder="Kode 12-digit / URL..." 
                        class="flex-grow px-3 py-2 border border-slate-800 rounded-xl bg-slate-950 text-slate-100 placeholder-slate-650 text-xs focus:outline-none focus:ring-1 focus:ring-primary-500">
                    <button onclick="handleAdminManualCode()" 
                        class="px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-500 text-xs font-semibold text-white shadow-md active:scale-95">
                        Buka
                    </button>
                </div>
                <div id="admin-manual-error" class="text-rose-400 text-[10px] mt-1.5 hidden flex items-center gap-1">
                    <i class="fa-solid fa-circle-exclamation"></i> Format kode meja tidak valid.
                </div>
            </div>
            
            <div class="relative flex py-1 items-center">
                <div class="flex-grow border-t border-slate-800/80"></div>
                <span class="flex-shrink mx-3 text-slate-600 text-[10px] font-bold uppercase tracking-wider">Atau Pindai Kamera</span>
                <div class="flex-grow border-t border-slate-800/80"></div>
            </div>
            
            <div class="flex justify-between items-center bg-slate-950 px-2 py-1.5 rounded-lg text-xs">
                <span class="text-slate-400 text-[10px]"><i class="fa-solid fa-video text-primary-400 mr-1"></i> Kamera</span>
                <select id="admin-camera-select" onchange="switchAdminCamera()" 
                    class="bg-transparent text-slate-200 border-none outline-none focus:ring-0 max-w-[130px] truncate text-[10px] font-semibold cursor-pointer">
                    <option value="" class="bg-slate-950 text-slate-200">Mendeteksi...</option>
                </select>
            </div>
            
            <!-- Scan Window -->
            <div class="relative w-full aspect-square max-w-[240px] mx-auto rounded-xl overflow-hidden bg-slate-950 border border-slate-800">
                <div id="admin-reader" class="w-full h-full"></div>
                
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
            
            <div id="admin-scanner-feedback" class="text-center text-[10px] text-slate-400 mt-2">
                Menghubungkan kamera...
            </div>
        </div>
    </div>

    <!-- Admin html5-qrcode integration scripts -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        let adminHtml5QrCode = null;
        let isAdminScanning = false;
        let adminAudioContext = null;

        function playAdminBeep() {
            try {
                if (!adminAudioContext) {
                    adminAudioContext = new (window.AudioContext || window.webkitAudioContext)();
                }
                const osc = adminAudioContext.createOscillator();
                const gain = adminAudioContext.createGain();
                osc.type = "sine";
                osc.frequency.value = 1000;
                gain.gain.setValueAtTime(0.15, adminAudioContext.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, adminAudioContext.currentTime + 0.15);
                osc.connect(gain);
                gain.connect(adminAudioContext.destination);
                osc.start();
                osc.stop(adminAudioContext.currentTime + 0.15);
            } catch (e) {
                console.error("Admin beep failed:", e);
            }
        }

        function openAdminScanner() {
            document.getElementById('admin-scanner-modal').classList.remove('hidden');
            isAdminScanning = true;
            initAdminScanner();
        }

        function closeAdminScanner() {
            document.getElementById('admin-scanner-modal').classList.add('hidden');
            document.getElementById('admin-manual-error').classList.add('hidden');
            document.getElementById('admin-table-code').value = '';
            
            isAdminScanning = false;
            if (adminHtml5QrCode) {
                adminHtml5QrCode.stop().then(() => {
                    console.log("Admin scanner stopped.");
                }).catch(err => {
                    console.error("Error stopping admin scanner:", err);
                });
            }
        }

        function initAdminScanner() {
            const feedback = document.getElementById('admin-scanner-feedback');
            const cameraSelect = document.getElementById('admin-camera-select');
            
            feedback.innerText = "Membuka kamera...";
            cameraSelect.innerHTML = `<option value="">Mendeteksi...</option>`;

            Html5Qrcode.getCameras().then(devices => {
                if (devices && devices.length) {
                    cameraSelect.innerHTML = '';
                    devices.forEach((device, index) => {
                        const option = document.createElement('option');
                        option.value = device.id;
                        option.text = device.label || `Kamera ${index + 1}`;
                        cameraSelect.appendChild(option);
                    });

                    // Prefer environment/back camera if possible
                    let cameraId = devices[0].id;
                    const backCamera = devices.find(d => {
                        const label = (d.label || '').toLowerCase();
                        return label.includes('back') || 
                               label.includes('belakang') || 
                               label.includes('environment');
                    });
                    if (backCamera) {
                        cameraId = backCamera.id;
                        cameraSelect.value = cameraId;
                    }

                    startAdminScanningWithId(cameraId);
                } else {
                    feedback.innerText = "Kamera tidak ditemukan.";
                }
            }).catch(err => {
                console.error("Admin camera init error:", err);
                feedback.innerText = "Izin akses kamera ditolak.";
            });
        }

        function startAdminScanningWithId(cameraId) {
            const feedback = document.getElementById('admin-scanner-feedback');
            
            if (adminHtml5QrCode) {
                adminHtml5QrCode.stop().then(() => {
                    launchAdminScanner(cameraId);
                }).catch(() => {
                    launchAdminScanner(cameraId);
                });
            } else {
                adminHtml5QrCode = new Html5Qrcode("admin-reader");
                launchAdminScanner(cameraId);
            }
        }

        function launchAdminScanner(cameraId) {
            const feedback = document.getElementById('admin-scanner-feedback');
            
            adminHtml5QrCode.start(
                cameraId,
                {
                    fps: 15,
                    qrbox: function(width, height) {
                        const min = Math.min(width, height);
                        return { width: Math.floor(min * 0.75), height: Math.floor(min * 0.75) };
                    }
                },
                (decodedText, decodedResult) => {
                    playAdminBeep();
                    feedback.innerHTML = `<span class="text-emerald-400 font-bold"><i class="fa-solid fa-circle-check"></i> QR Code Terdeteksi!</span>`;
                    processAdminScannedText(decodedText);
                },
                (errorMessage) => {}
            ).then(() => {
                feedback.innerText = "Arahkan kamera ke QR Code meja.";
            }).catch(err => {
                console.error("Admin start scan failed:", err);
                feedback.innerText = "Gagal mengakses kamera.";
            });
        }

        function switchAdminCamera() {
            const select = document.getElementById('admin-camera-select');
            if (select.value && isAdminScanning) {
                startAdminScanningWithId(select.value);
            }
        }

        function processAdminScannedText(decodedText) {
            let text = decodedText.trim();
            let identifier = extractIdentifier(text);

            if (identifier) {
                if (adminHtml5QrCode) {
                    adminHtml5QrCode.stop().then(() => {
                        window.location.href = `/menu/${identifier}`;
                    }).catch(() => {
                        window.location.href = `/menu/${identifier}`;
                    });
                } else {
                    window.location.href = `/menu/${identifier}`;
                }
            } else {
                document.getElementById('admin-scanner-feedback').innerHTML = `<span class="text-rose-400 font-semibold"><i class="fa-solid fa-circle-xmark"></i> QR Code tidak valid.</span>`;
            }
        }

        function handleAdminManualCode() {
            const input = document.getElementById('admin-table-code');
            const error = document.getElementById('admin-manual-error');
            let text = input.value.trim();
            let identifier = extractIdentifier(text);

            error.classList.add('hidden');
            if (identifier) {
                window.location.href = `/menu/${identifier}`;
            } else {
                error.classList.remove('hidden');
            }
        }

        function extractIdentifier(text) {
            // Regex match
            const urlRegex = /\/menu\/([a-zA-Z0-9]{12})/i;
            const match = text.match(urlRegex);
            if (match && match[1]) {
                return match[1];
            } else if (text.length === 12 && /^[a-zA-Z0-9]+$/.test(text)) {
                return text;
            } else {
                const generalMatch = /([a-zA-Z0-9]{12})$/.exec(text);
                if (generalMatch) {
                    return generalMatch[1];
                }
            }
            return null;
        }
    </script>

    @yield('scripts')
</body>
</html>
