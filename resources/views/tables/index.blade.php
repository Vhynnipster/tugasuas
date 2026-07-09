@extends('layouts.app')

@section('title', 'Kelola Meja & QR Code')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
        <div>
            <h1 class="font-display font-bold text-3xl text-white tracking-tight">Manajemen Meja & QR</h1>
            <p class="text-slate-400 mt-1">Buat nomor meja dan unduh/cetak QR code untuk ditempel di meja cafe Anda.</p>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-4 rounded-xl text-sm flex items-center space-x-2">
            <i class="fa-regular fa-circle-check text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Side: Add Table Form -->
        <div class="lg:col-span-1">
            <div class="bg-slate-900/60 border border-slate-800 p-6 rounded-2xl backdrop-blur-xl shadow-xl sticky top-24">
                <h3 class="font-display font-semibold text-lg text-white mb-4">Tambah Meja Baru</h3>
                
                <form action="{{ route('tables.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="table_number" class="block text-sm font-medium text-slate-300 mb-1.5">Nomor / Nama Meja</label>
                        <input type="text" name="table_number" id="table_number" required 
                            placeholder="Contoh: Meja 01, VIP-1, Bar-2"
                            class="w-full px-4 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm">
                    </div>
                    
                    <button type="submit" 
                        class="w-full inline-flex justify-center py-2.5 px-4 border border-transparent text-sm font-semibold rounded-xl text-white bg-gradient-to-r from-primary-600 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-950 focus:ring-primary-500 transition-all shadow-md shadow-primary-500/15 active:scale-[0.98]">
                        <i class="fa-solid fa-plus mr-2 self-center"></i> Tambah Meja
                    </button>
                </form>
                
                <div class="mt-6 pt-6 border-t border-slate-800/50 text-xs text-slate-500 space-y-3">
                    <p class="font-medium text-slate-400"><i class="fa-solid fa-circle-info mr-1 text-primary-400"></i> Cara Kerja QR Code:</p>
                    <ol class="list-decimal pl-4 space-y-1 text-slate-400">
                        <li>Sistem membuat token unik 12 digit untuk setiap meja.</li>
                        <li>QR Code menyimpan tautan khusus menuju menu digital.</li>
                        <li>Pelanggan men-scan QR di meja, menu tampil, dan sistem mendeteksi asal meja secara otomatis.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Right Side: Tables Grid -->
        <div class="lg:col-span-2">
            @if($tables->isEmpty())
                <div class="bg-slate-900/40 border border-slate-800 rounded-2xl p-16 text-center">
                    <div class="inline-flex bg-slate-800/80 border border-slate-700 p-4 rounded-2xl text-slate-400 mb-4">
                        <i class="fa-solid fa-table-cells text-3xl text-indigo-400"></i>
                    </div>
                    <h3 class="font-display font-semibold text-lg text-white">Belum Ada Meja</h3>
                    <p class="text-slate-400 text-sm mt-2 max-w-xs mx-auto">
                        Buat meja pertama Anda di formulir sebelah kiri untuk menghasilkan QR code.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($tables as $table)
                        <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6 flex flex-col items-center justify-between text-center relative overflow-hidden group">
                            <!-- Decorative Circle -->
                            <div class="absolute -top-12 -left-12 w-24 h-24 bg-indigo-600/5 rounded-full blur-2xl"></div>

                            <div class="w-full flex justify-between items-start mb-4">
                                <span class="bg-slate-950 px-3 py-1 rounded-xl text-xs font-semibold text-slate-400 border border-slate-850">
                                    ID: {{ $table->identifier }}
                                </span>
                                
                                <form action="{{ route('tables.destroy', $table->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus meja ini? Tautan QR lama tidak akan berfungsi.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-500 hover:text-rose-400 p-1 rounded-lg transition-colors" title="Hapus Meja">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Table Number -->
                            <h4 class="font-display font-bold text-2xl text-white mb-4">{{ $table->table_number }}</h4>

                            <!-- QR Code Container (White card for high-contrast scanning) -->
                            <div class="bg-white p-4 rounded-2xl shadow-inner mb-5 inline-block border border-slate-200">
                                <div id="qr-{{ $table->identifier }}" class="w-36 h-36 flex items-center justify-center">
                                    <!-- Fallback or JS renders here -->
                                </div>
                            </div>

                            <div class="w-full space-y-2">
                                <!-- Print / Download buttons -->
                                <div class="grid grid-cols-2 gap-2">
                                    <button onclick="downloadQR('{{ $table->identifier }}', '{{ $table->table_number }}')"
                                        class="flex items-center justify-center py-2 px-3 rounded-xl text-xs font-semibold text-primary-300 bg-primary-950/40 hover:bg-primary-950/80 border border-primary-900/50 transition-colors">
                                        <i class="fa-solid fa-download mr-1.5"></i> Unduh PNG
                                    </button>
                                    <button onclick="printSingleQR('{{ $table->identifier }}', '{{ $table->table_number }}', '{{ Auth::user()->cafe->name }}')"
                                        class="flex items-center justify-center py-2 px-3 rounded-xl text-xs font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 transition-colors">
                                        <i class="fa-solid fa-print mr-1.5"></i> Cetak QR
                                    </button>
                                </div>
                                <a href="{{ route('public.menu', $table->identifier) }}" target="_blank" 
                                    class="text-[11px] text-primary-400 hover:underline block truncate max-w-full px-2"
                                    title="Buka Tautan Menu">
                                    {{ route('public.menu', $table->identifier) }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Load QRCode JS via Cloudflare CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        @foreach($tables as $table)
            new QRCode(document.getElementById("qr-{{ $table->identifier }}"), {
                text: "{{ route('public.menu', $table->identifier) }}",
                width: 144,
                height: 144,
                colorDark : "#0f172a", // Navy color for crisp look
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.H
            });
        @endforeach
    });

    // Download QR Code as PNG
    function downloadQR(identifier, tableNumber) {
        const qrContainer = document.getElementById("qr-" + identifier);
        const img = qrContainer.querySelector("img");
        if (img) {
            const link = document.createElement("a");
            link.download = `QR_${tableNumber.replace(/\s+/g, '_')}.png`;
            link.href = img.src;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        } else {
            // Fallback for canvas if img is not loaded instantly
            const canvas = qrContainer.querySelector("canvas");
            if (canvas) {
                const link = document.createElement("a");
                link.download = `QR_${tableNumber.replace(/\s+/g, '_')}.png`;
                link.href = canvas.toDataURL("image/png");
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        }
    }

    // Print Single QR Code in a beautiful ticket layout
    function printSingleQR(identifier, tableNumber, cafeName) {
        const qrContainer = document.getElementById("qr-" + identifier);
        const img = qrContainer.querySelector("img") || qrContainer.querySelector("canvas");
        const qrSrc = img.src || img.toDataURL("image/png");
        
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
            <head>
                <title>Cetak QR - ${tableNumber}</title>
                <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;800&family=Inter:wght@400;600&display=swap" rel="stylesheet">
                <style>
                    body {
                        font-family: 'Inter', sans-serif;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        height: 100vh;
                        margin: 0;
                        background: #f1f5f9;
                    }
                    .card {
                        background: white;
                        border: 3px solid #7c3aed;
                        border-radius: 24px;
                        padding: 35px;
                        text-align: center;
                        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                        width: 320px;
                    }
                    .cafe-name {
                        font-family: 'Plus Jakarta Sans', sans-serif;
                        font-size: 20px;
                        font-weight: 800;
                        color: #1e293b;
                        margin-bottom: 5px;
                    }
                    .tagline {
                        font-size: 11px;
                        color: #64748b;
                        margin-bottom: 25px;
                    }
                    .qr-image {
                        width: 200px;
                        height: 200px;
                        margin: 0 auto 25px auto;
                    }
                    .table-num {
                        font-family: 'Plus Jakarta Sans', sans-serif;
                        font-size: 28px;
                        font-weight: 800;
                        color: white;
                        background: #7c3aed;
                        padding: 8px 20px;
                        border-radius: 12px;
                        display: inline-block;
                        margin-bottom: 15px;
                        box-shadow: 0 4px 10px rgba(124, 58, 237, 0.3);
                    }
                    .instruction {
                        font-size: 13px;
                        font-weight: 600;
                        color: #334155;
                    }
                    .instruction span {
                        color: #7c3aed;
                    }
                    @media print {
                        body { background: white; }
                        .card { 
                            box-shadow: none;
                            border: 3px solid #7c3aed;
                            page-break-inside: avoid;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="card">
                    <div class="cafe-name">${cafeName}</div>
                    <div class="tagline">PINDAL & PESAN MENU DIGITAL</div>
                    <img class="qr-image" src="${qrSrc}" />
                    <div>
                        <div class="table-num">${tableNumber}</div>
                    </div>
                    <div class="instruction">Scan QR Code untuk <span>Melihat Menu & Memesan</span></div>
                </div>
                <script>
                    window.onload = function() {
                        window.print();
                        setTimeout(function() { window.close(); }, 500);
                    };
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    }
</script>
@endsection
