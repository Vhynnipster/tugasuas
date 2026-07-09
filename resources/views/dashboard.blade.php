@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Header Summary -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
        <div>
            <h1 class="font-display font-bold text-3xl text-white tracking-tight">Dashboard Cafe</h1>
            <p class="text-slate-400 mt-1">Kelola informasi cafe, pantau jumlah menu, dan meja aktif Anda.</p>
        </div>
        
        <!-- Live Menu Preview Button -->
        @if($cafe->tables()->count() > 0)
        <div>
            <a href="{{ route('public.menu', $cafe->tables()->first()->identifier) }}" target="_blank" 
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-slate-800 border border-slate-700 hover:bg-slate-700 transition-all">
                <i class="fa-solid fa-arrow-up-right-from-square mr-2 text-primary-400"></i> Lihat Menu Publik
            </a>
        </div>
        @endif
    </div>

    <!-- View Mode Switcher -->
    <div class="mb-8 bg-slate-900/60 border border-slate-800/80 p-2.5 rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex p-1 bg-slate-950/60 rounded-xl border border-slate-800/50 w-full sm:w-auto">
            <button id="tab-owner" onclick="switchViewMode('owner')" 
                class="flex-1 sm:flex-initial px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center justify-center bg-primary-600 text-white shadow-lg shadow-primary-500/10">
                <i class="fa-solid fa-user-tie mr-2 text-xs"></i> Tampilan Owner
            </button>
            <button id="tab-customer" onclick="switchViewMode('customer')" 
                class="flex-1 sm:flex-initial px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center justify-center text-slate-400 hover:text-slate-200">
                <i class="fa-solid fa-users mr-2 text-xs"></i> Tampilan Customer
            </button>
        </div>
        <div class="flex items-center text-[11px] text-slate-400 bg-slate-950/40 px-4 py-2 rounded-xl border border-slate-850/60 w-full sm:w-auto">
            <span id="mode-status-text" class="flex items-center">
                <span class="h-2 w-2 rounded-full bg-primary-500 mr-2 animate-pulse"></span>
                <span>Mode Owner: Kelola cafe, menu, meja, dan pengaturan profil.</span>
            </span>
        </div>
    </div>

    <!-- Owner View Section -->
    <div id="owner-view-content" class="space-y-6">
        <!-- Alert Success -->
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-4 rounded-xl text-sm flex items-center space-x-2">
                <i class="fa-regular fa-circle-check text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Alert Validation Errors -->
        @if($errors->any())
            <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 p-4 rounded-xl text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                        <span>{{ $error }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Side: Stats and Preview -->
            <div class="lg:col-span-1 space-y-8">
                <!-- Stat Cards -->
                <div class="grid grid-cols-2 gap-4">
                    <!-- Stat Menus -->
                    <div class="bg-slate-900/60 border border-slate-800 p-5 rounded-2xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-16 h-16 bg-primary-500/10 rounded-full blur-xl"></div>
                        <div class="text-primary-400 text-lg mb-2"><i class="fa-solid fa-utensils"></i></div>
                        <div class="text-2xl font-bold text-white font-display">{{ $menusCount }}</div>
                        <div class="text-xs text-slate-400 mt-1">Total Menu</div>
                        <a href="{{ route('menu.index') }}" class="text-[11px] text-primary-400 hover:underline block mt-3">
                            Kelola Menu <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    
                    <!-- Stat Tables -->
                    <div class="bg-slate-900/60 border border-slate-800 p-5 rounded-2xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-16 h-16 bg-indigo-500/10 rounded-full blur-xl"></div>
                        <div class="text-indigo-400 text-lg mb-2"><i class="fa-solid fa-table"></i></div>
                        <div class="text-2xl font-bold text-white font-display">{{ $tablesCount }}</div>
                        <div class="text-xs text-slate-400 mt-1">Total Meja</div>
                        <a href="{{ route('tables.index') }}" class="text-[11px] text-indigo-400 hover:underline block mt-3">
                            Kelola Meja & QR <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Cafe Profile Card Preview -->
                <div class="bg-slate-900/60 border border-slate-800 p-6 rounded-2xl text-center relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-24 h-24 bg-primary-600/10 rounded-full blur-2xl"></div>
                    
                    <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4">Preview Profil Cafe</h3>
                    
                    <div class="flex justify-center mb-4">
                        @if($cafe->logo)
                            <img src="{{ asset($cafe->logo) }}" alt="Logo {{ $cafe->name }}" 
                                class="h-24 w-24 rounded-2xl object-cover border border-slate-700 bg-slate-950 p-1 shadow-md">
                        @else
                            <div class="h-24 w-24 rounded-2xl bg-gradient-to-tr from-primary-600 to-indigo-500 flex items-center justify-center text-white text-3xl font-bold border border-slate-700 shadow-md">
                                {{ strtoupper(substr($cafe->name, 0, 2)) }}
                            </div>
                        @endif
                    </div>
                    
                    <h2 class="text-xl font-bold text-white font-display">{{ $cafe->name }}</h2>
                    
                    <p class="text-sm text-slate-400 mt-2 px-4 line-clamp-3">
                        {{ $cafe->description ?: 'Belum ada deskripsi.' }}
                    </p>
                    
                    <div class="mt-6 pt-4 border-t border-slate-800/50 text-left text-xs text-slate-400 space-y-2">
                        <div class="flex items-start space-x-2">
                            <i class="fa-solid fa-location-dot mt-0.5 text-primary-400"></i>
                            <span>{{ $cafe->address ?: 'Alamat belum diatur.' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Orders & Edit Cafe Form -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Pesanan Masuk (Order Queue) -->
                <div class="bg-slate-900/60 border border-slate-800 p-6 rounded-2xl backdrop-blur-xl shadow-xl relative overflow-hidden" id="orders-card-section">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-primary-600/5 rounded-full blur-2xl"></div>
                    <div class="border-b border-slate-800 pb-4 mb-4 flex justify-between items-center">
                        <div>
                            <h2 class="font-display font-semibold text-lg text-white flex items-center gap-2">
                                <i class="fa-solid fa-receipt text-primary-400"></i> Pesanan Masuk
                            </h2>
                            <p class="text-[11px] text-slate-400 mt-1">Pantau pesanan aktif dari meja pelanggan Anda secara real-time.</p>
                        </div>
                        <!-- Live Indicator badge -->
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shadow-sm">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Live Monitoring
                        </span>
                    </div>

                    @if($orders->isEmpty())
                        <div class="text-center py-12" id="empty-orders-view">
                            <i class="fa-solid fa-bell-slash text-slate-700 text-3xl mb-2"></i>
                            <h4 class="text-xs font-bold text-slate-400">Belum ada pesanan masuk</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5">Pesanan dari pelanggan akan muncul di sini secara otomatis.</p>
                        </div>
                    @else
                        <div class="space-y-3 max-h-[380px] overflow-y-auto pr-1" id="orders-list-container">
                            @foreach($orders as $order)
                                <div class="p-4 rounded-xl border {{ $order->status === 'pending' ? 'bg-primary-950/20 border-primary-500/30' : 'bg-slate-950/40 border-slate-800' }} flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 transition-all duration-300" id="order-row-{{ $order->id }}">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-sm font-bold text-white">{{ $order->table->table_number }}</span>
                                            <span class="text-[10px] text-slate-400 font-medium"><i class="fa-regular fa-clock mr-1 text-[9px]"></i>{{ $order->created_at->diffForHumans() }}</span>
                                            @if($order->status === 'pending')
                                                <span class="text-[9px] font-black uppercase tracking-widest px-2 py-0.5 rounded bg-amber-500/20 text-amber-400 border border-amber-500/30 animate-pulse">
                                                    Baru
                                                </span>
                                            @else
                                                <span class="text-[9px] font-black uppercase tracking-widest px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                                                    Selesai
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-400">Total: <strong class="text-amber-500 font-display text-xs">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></p>
                                    </div>

                                    <div class="flex items-center gap-2 w-full sm:w-auto">
                                        <!-- Detail Button -->
                                        <button onclick="openOrderDetailModal({{ $order->id }}, '{{ $order->table->table_number }}', 'Rp {{ number_format($order->total_price, 0, ',', '.') }}', '{{ $order->created_at->diffForHumans() }}', '{{ $order->status }}', {{ json_encode($order->items->map(function($item) { return ['name' => $item->menu->name, 'qty' => $item->quantity, 'price' => 'Rp ' . number_format($item->price, 0, ',', '.'), 'subtotal' => 'Rp ' . number_format($item->price * $item->quantity, 0, ',', '.')]; })) }})" 
                                            class="flex-1 sm:flex-none px-3 py-1.5 rounded-lg border border-slate-800 bg-slate-900 hover:bg-slate-800 text-[11px] font-semibold text-slate-300 transition-all flex items-center justify-center gap-1 shadow-sm active:scale-95">
                                            <i class="fa-solid fa-list-ul"></i> Detail
                                        </button>

                                        @if($order->status === 'pending')
                                            <!-- Complete Form -->
                                            <form action="{{ route('dashboard.orders.complete', $order->id) }}" method="POST" class="inline flex-grow sm:flex-grow-0">
                                                @csrf
                                                <button type="submit" 
                                                    class="w-full px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-[11px] font-bold text-white transition-all shadow-md shadow-emerald-500/10 flex items-center justify-center gap-1 active:scale-95">
                                                    <i class="fa-solid fa-check"></i> Selesai
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Pengaturan Profil Cafe -->
                <div class="bg-slate-900/60 border border-slate-800 p-8 rounded-2xl backdrop-blur-xl shadow-xl">
                    <div class="border-b border-slate-800 pb-5 mb-6">
                        <h2 class="font-display font-semibold text-xl text-white">Pengaturan Profil Cafe</h2>
                        <p class="text-xs text-slate-400 mt-1">Sesuaikan informasi dasar cafe Anda yang akan tampil di menu digital pelanggan.</p>
                    </div>
                    
                    <form action="{{ route('dashboard.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Cafe Name -->
                            <div class="md:col-span-2">
                                <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">Nama Cafe</label>
                                <input type="text" name="name" id="name" required value="{{ old('name', $cafe->name) }}"
                                    class="w-full px-4 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm">
                            </div>

                            <!-- Logo Upload -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Logo Cafe</label>
                                <div class="flex items-center space-x-6 bg-slate-950/20 border border-slate-800/80 p-4 rounded-xl">
                                    <div class="shrink-0">
                                        <img id="logo-preview" 
                                            src="{{ $cafe->logo ? asset($cafe->logo) : 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=150&auto=format&fit=crop&q=60' }}" 
                                            alt="Preview Logo" 
                                            class="h-16 w-16 object-cover rounded-xl border border-slate-700">
                                    </div>
                                    <label class="block">
                                        <span class="sr-only">Pilih File Logo</span>
                                        <input type="file" name="logo" id="logo-input" accept="image/*"
                                            class="block w-full text-xs text-slate-400
                                            file:mr-4 file:py-2 file:px-4
                                            file:rounded-lg file:border-0
                                            file:text-xs file:font-semibold
                                            file:bg-primary-600/20 file:text-primary-300
                                            hover:file:bg-primary-600/30 file:cursor-pointer transition-all">
                                        <span class="text-[10px] text-slate-500 block mt-1.5">Format file: JPG, PNG, WEBP (Maksimal 2MB)</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="md:col-span-2">
                                <label for="address" class="block text-sm font-medium text-slate-300 mb-1.5">Alamat Cafe</label>
                                <input type="text" name="address" id="address" value="{{ old('address', $cafe->address) }}"
                                    placeholder="Contoh: Jl. Sudirman No. 123, Jakarta"
                                    class="w-full px-4 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm">
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <label for="description" class="block text-sm font-medium text-slate-300 mb-1.5">Deskripsi Cafe</label>
                                <textarea name="description" id="description" rows="4" 
                                    placeholder="Berikan deskripsi singkat tentang keunikan cafe Anda..."
                                    class="w-full px-4 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm">{{ old('description', $cafe->description) }}</textarea>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-slate-800/50">
                            <button type="submit" 
                                class="inline-flex justify-center py-2.5 px-6 border border-transparent text-sm font-semibold rounded-xl text-white bg-gradient-to-r from-primary-600 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-950 focus:ring-primary-500 transition-all shadow-md shadow-primary-500/10 active:scale-[0.98]">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer View Section -->
    <div id="customer-view-content" class="hidden">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- Left Panel: Smartphone Screen Shell -->
            <div class="lg:col-span-1 flex flex-col items-center">
                <div class="mb-4 text-center">
                    <span class="text-xs font-bold text-primary-400 uppercase tracking-widest bg-primary-500/10 border border-primary-500/20 px-3.5 py-1 rounded-full"><i class="fa-solid fa-mobile-screen-button mr-1.5"></i>Mobile View Emulator</span>
                    <p class="text-[10px] text-slate-500 mt-2">Geser (scroll) & klik langsung pada layar hp di bawah.</p>
                </div>
                
                <!-- simulated phone shell -->
                <div class="relative mx-auto border-slate-800 bg-slate-900 border-[12px] rounded-[3rem] h-[640px] w-[320px] shadow-2xl shadow-primary-950/20 ring-1 ring-slate-700/40">
                    <!-- Notch speaker/camera -->
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 h-4.5 w-28 bg-slate-900 rounded-b-xl z-50 flex items-center justify-center">
                        <div class="w-10 h-0.75 bg-slate-800 rounded-full mb-0.5"></div>
                    </div>
                    
                    <!-- Screen Container -->
                    <div class="rounded-[2rem] overflow-hidden w-full h-full bg-stone-950">
                        @if(isset($firstTable))
                            <iframe id="customer-iframe" src="{{ route('public.menu', $firstTable->identifier) }}" class="w-full h-full border-none"></iframe>
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center">
                                <i class="fa-solid fa-triangle-exclamation text-rose-500 text-3xl mb-2"></i>
                                <p class="text-xs text-slate-400">Tidak ada meja untuk membuat preview.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Panel: Info & Instructions -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Explanations -->
                <div class="bg-slate-900/60 border border-slate-800 p-6 rounded-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-primary-600/10 rounded-full blur-2xl"></div>
                    
                    <h3 class="font-display font-semibold text-lg text-white mb-2 flex items-center gap-2">
                        <i class="fa-solid fa-circle-question text-primary-400"></i> Apa itu Tampilan Customer?
                    </h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Tampilan Customer adalah halaman **Menu Digital** interaktif yang dirancang khusus untuk layar ponsel (mobile-first). Halaman ini dapat diakses oleh pelanggan secara instan tanpa perlu registrasi atau login. 
                    </p>
                    <div class="mt-4 p-3.5 bg-slate-950/40 border border-slate-850 rounded-xl text-xs text-slate-400 flex items-start gap-2.5">
                        <i class="fa-solid fa-lightbulb text-amber-400 mt-0.5 shrink-0"></i>
                        <span>Pelanggan mengakses halaman ini dengan memindai <strong>QR Code</strong> unik yang ditempel pada meja masing-masing. Sistem akan otomatis mendeteksi nomor meja saat pesanan dibuat.</span>
                    </div>
                </div>

                <!-- URL & Share Actions -->
                <div class="bg-slate-900/60 border border-slate-800 p-6 rounded-2xl space-y-4">
                    <h3 class="font-display font-semibold text-base text-white">Akses & Tautan Menu</h3>
                    
                    @if(isset($firstTable))
                    <div class="space-y-3">
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Tautan Menu Pelanggan (Preview: {{ $firstTable->table_number }})</label>
                            <div class="flex gap-2">
                                <input type="text" id="customer-menu-url" readonly value="{{ route('public.menu', $firstTable->identifier) }}" 
                                    class="flex-grow px-3 py-2 border border-slate-800 rounded-xl bg-slate-950 text-slate-300 text-xs focus:outline-none select-all font-mono">
                                <button onclick="copyCustomerUrl()" 
                                    class="px-4 py-2 rounded-xl bg-slate-800 border border-slate-700 text-xs font-semibold text-white hover:bg-slate-700 transition-all flex items-center gap-1.5 active:scale-95">
                                    <i id="copy-icon" class="fa-regular fa-copy"></i> <span id="copy-text">Salin</span>
                                </button>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3 pt-2">
                            <a href="{{ route('public.menu', $firstTable->identifier) }}" target="_blank" 
                                class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-semibold text-white bg-primary-600 hover:bg-primary-500 transition-all shadow-md shadow-primary-500/10 active:scale-95">
                                <i class="fa-solid fa-arrow-up-right-from-square mr-1.5"></i> Buka Menu Fullscreen
                            </a>
                            <a href="{{ route('tables.index') }}" 
                                class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-300 bg-slate-850 hover:bg-slate-800 border border-slate-800 transition-all active:scale-95">
                                <i class="fa-solid fa-qrcode mr-1.5"></i> Kelola & Cetak QR Code Meja
                            </a>
                        </div>
                    </div>
                    @else
                    <p class="text-xs text-slate-400">Silakan tambahkan meja terlebih dahulu untuk menghasilkan tautan menu.</p>
                    @endif
                </div>

                <!-- Workflow steps -->
                <div class="bg-slate-900/60 border border-slate-800 p-6 rounded-2xl">
                    <h3 class="font-display font-semibold text-base text-white mb-4">Cara Kerja Menu Digital QR</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="p-4 bg-slate-950/30 border border-slate-850/60 rounded-xl space-y-2">
                            <div class="w-8 h-8 rounded-lg bg-primary-600/10 border border-primary-500/20 flex items-center justify-center text-primary-400 font-bold text-sm">
                                1
                            </div>
                            <h4 class="text-xs font-bold text-white">Buat Meja & QR</h4>
                            <p class="text-[11px] text-slate-400 leading-relaxed">
                                Tambahkan meja cafe di menu <a href="{{ route('tables.index') }}" class="text-primary-400 hover:underline">Kelola Meja</a>. Sistem akan membuat QR Code unik untuk tiap meja.
                            </p>
                        </div>

                        <div class="p-4 bg-slate-950/30 border border-slate-850/60 rounded-xl space-y-2">
                            <div class="w-8 h-8 rounded-lg bg-indigo-600/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold text-sm">
                                2
                            </div>
                            <h4 class="text-xs font-bold text-white">Cetak & Tempel</h4>
                            <p class="text-[11px] text-slate-400 leading-relaxed">
                                Unduh gambar QR Code meja tersebut dari panel admin, cetak, lalu tempelkan di meja cafe Anda.
                            </p>
                        </div>

                        <div class="p-4 bg-slate-950/30 border border-slate-850/60 rounded-xl space-y-2">
                            <div class="w-8 h-8 rounded-lg bg-emerald-600/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 font-bold text-sm">
                                3
                            </div>
                            <h4 class="text-xs font-bold text-white">Scan & Pesan</h4>
                            <p class="text-[11px] text-slate-400 leading-relaxed">
                                Pelanggan datang, memindai QR Code tersebut, dan langsung memesan/memilih menu dari smartphone.
                            </p>
                        </div>
                    </div>
                </div>
        </div>
    </div>
    
    <!-- Order Detail Modal -->
    <div id="order-detail-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeOrderDetailModal()"></div>
        <div class="relative bg-slate-900 border border-slate-800 p-6 rounded-2xl max-w-sm w-full mx-4 shadow-2xl space-y-4">
            <div class="flex justify-between items-center pb-2 border-b border-slate-800">
                <h3 class="font-display font-semibold text-white flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-primary-400"></i> Rincian Pesanan
                </h3>
                <button onclick="closeOrderDetailModal()" class="text-slate-500 hover:text-slate-200">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            
            <div class="text-xs text-slate-400 space-y-1">
                <div class="flex justify-between">
                    <span>Asal Meja:</span>
                    <span id="detail-order-table" class="font-bold text-white">Meja X</span>
                </div>
                <div class="flex justify-between">
                    <span>Waktu Pesanan:</span>
                    <span id="detail-order-time">5 menit yang lalu</span>
                </div>
                <div class="flex justify-between">
                    <span>Status:</span>
                    <span id="detail-order-status" class="font-semibold text-amber-500">Pending</span>
                </div>
            </div>

            <div class="border-t border-slate-800 my-1"></div>

            <h4 class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Item yang Dipesan</h4>
            <div class="space-y-2 max-h-[180px] overflow-y-auto pr-1" id="detail-order-items-list">
                <!-- JS renders details here -->
            </div>

            <div class="border-t border-slate-800 my-1"></div>

            <div class="flex justify-between items-center font-bold text-xs text-white">
                <span>Total Bayar</span>
                <span id="detail-order-total" class="text-amber-500 font-display text-sm">Rp 0</span>
            </div>

            <div class="pt-2 flex justify-end gap-2" id="detail-order-action-container">
                <button onclick="closeOrderDetailModal()" class="px-4 py-2 border border-slate-800 rounded-xl bg-slate-950 text-xs font-semibold text-slate-400 hover:text-slate-200 active:scale-95 transition-all">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Live Logo Upload Preview
    const logoInput = document.getElementById('logo-input');
    const logoPreview = document.getElementById('logo-preview');

    if (logoInput && logoPreview) {
        logoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    logoPreview.setAttribute('src', e.target.result);
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // View Mode Switcher
    function switchViewMode(mode) {
        const ownerTab = document.getElementById('tab-owner');
        const customerTab = document.getElementById('tab-customer');
        const ownerContent = document.getElementById('owner-view-content');
        const customerContent = document.getElementById('customer-view-content');
        const statusText = document.getElementById('mode-status-text');

        if (mode === 'owner') {
            // Tab styling
            ownerTab.className = "flex-1 sm:flex-initial px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center justify-center bg-primary-600 text-white shadow-lg shadow-primary-500/10";
            customerTab.className = "flex-1 sm:flex-initial px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center justify-center text-slate-400 hover:text-slate-200";
            
            // Content
            ownerContent.classList.remove('hidden');
            customerContent.classList.add('hidden');

            // Status bar
            statusText.innerHTML = `
                <span class="h-2 w-2 rounded-full bg-primary-500 mr-2 animate-pulse"></span>
                <span>Mode Owner: Kelola cafe, menu, meja, dan pengaturan profil.</span>
            `;
        } else {
            // Tab styling
            ownerTab.className = "flex-1 sm:flex-initial px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center justify-center text-slate-400 hover:text-slate-200";
            customerTab.className = "flex-1 sm:flex-initial px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center justify-center bg-primary-600 text-white shadow-lg shadow-primary-500/10";
            
            // Content
            ownerContent.classList.add('hidden');
            customerContent.classList.remove('hidden');

            // Status bar
            statusText.innerHTML = `
                <span class="h-2 w-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                <span>Mode Customer: Tampilan menu digital interaktif pelanggan (Mobile-first).</span>
            `;
            
            // Reload iframe to refresh content just in case
            const iframe = document.getElementById('customer-iframe');
            if (iframe) {
                iframe.src = iframe.src;
            }
        }
    }

    // Copy Customer URL
    function copyCustomerUrl() {
        const urlInput = document.getElementById('customer-menu-url');
        if (urlInput) {
            urlInput.select();
            urlInput.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(urlInput.value).then(() => {
                const icon = document.getElementById('copy-icon');
                const text = document.getElementById('copy-text');
                
                if (icon && text) {
                    icon.className = "fa-solid fa-circle-check text-emerald-400";
                    text.innerText = "Tersalin!";
                    
                    setTimeout(() => {
                        icon.className = "fa-regular fa-copy";
                        text.innerText = "Salin";
                    }, 2000);
                }
            }).catch(err => {
                console.error("Gagal menyalin tautan:", err);
            });
        }
    }

    // Order Detail Modal Logic
    function openOrderDetailModal(orderId, tableNum, totalPrice, time, status, items) {
        const modal = document.getElementById('order-detail-modal');
        const tableSpan = document.getElementById('detail-order-table');
        const timeSpan = document.getElementById('detail-order-time');
        const statusSpan = document.getElementById('detail-order-status');
        const listContainer = document.getElementById('detail-order-items-list');
        const totalSpan = document.getElementById('detail-order-total');
        const actionContainer = document.getElementById('detail-order-action-container');

        tableSpan.innerText = tableNum;
        timeSpan.innerText = time;
        totalSpan.innerText = totalPrice;

        if (status === 'pending') {
            statusSpan.innerText = 'Pending';
            statusSpan.className = 'font-bold text-amber-500';
            
            actionContainer.innerHTML = `
                <button onclick="closeOrderDetailModal()" class="px-4 py-2 border border-slate-800 rounded-xl bg-slate-950 text-xs font-semibold text-slate-400 hover:text-slate-200 active:scale-95 transition-all">
                    Tutup
                </button>
                <form action="/dashboard/orders/${orderId}/complete" method="POST" class="inline">
                    <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-xs font-bold text-white shadow-md active:scale-95 transition-all flex items-center gap-1">
                        <i class="fa-solid fa-check"></i> Selesai
                    </button>
                </form>
            `;
        } else {
            statusSpan.innerText = 'Selesai';
            statusSpan.className = 'font-bold text-emerald-500';
            actionContainer.innerHTML = `
                <button onclick="closeOrderDetailModal()" class="px-4 py-2 border border-slate-800 rounded-xl bg-slate-950 text-xs font-semibold text-slate-400 hover:text-slate-200 active:scale-95 transition-all">
                    Tutup
                </button>
            `;
        }

        // Render items
        listContainer.innerHTML = '';
        items.forEach(item => {
            const row = document.createElement('div');
            row.className = 'flex justify-between items-center text-xs py-1.5 border-b border-slate-850/40 text-slate-300';
            row.innerHTML = `
                <div class="min-w-0 mr-2">
                    <span class="font-bold text-white block truncate">${item.name}</span>
                    <span class="text-[10px] text-slate-500">${item.price} x ${item.qty}</span>
                </div>
                <div class="font-semibold text-slate-200">${item.subtotal}</div>
            `;
            listContainer.appendChild(row);
        });

        modal.classList.remove('hidden');
    }

    function closeOrderDetailModal() {
        document.getElementById('order-detail-modal').classList.add('hidden');
    }

    // Audio & Dynamic Live Polling for New Orders
    let lastPendingCount = {{ $orders->where('status', 'pending')->count() }};
    let audioCtx = null;

    function playNotificationSound() {
        try {
            if (!audioCtx) {
                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            }
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            
            osc.type = "sine";
            osc.frequency.setValueAtTime(587.33, audioCtx.currentTime); // D5
            osc.frequency.setValueAtTime(880, audioCtx.currentTime + 0.1); // A5
            
            gain.gain.setValueAtTime(0.15, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.35);
            
            osc.connect(gain);
            gain.connect(audioCtx.destination);
            
            osc.start();
            osc.stop(audioCtx.currentTime + 0.35);
        } catch (e) {
            console.error("Audio failed:", e);
        }
    }

    function showOrderAlert(count, latestOrder) {
        let alertDiv = document.getElementById('live-order-alert');
        if (!alertDiv) {
            alertDiv = document.createElement('div');
            alertDiv.id = 'live-order-alert';
            alertDiv.className = "fixed bottom-5 right-5 z-50 max-w-xs w-full bg-slate-900 border border-primary-500/50 p-4 rounded-2xl shadow-2xl flex items-start gap-3 cursor-pointer transform translate-y-10 opacity-0 transition-all duration-300";
            alertDiv.onclick = () => window.location.reload();
            document.body.appendChild(alertDiv);
        }
        
        alertDiv.innerHTML = `
            <div class="bg-primary-500/20 text-primary-400 p-2 rounded-xl flex-shrink-0 animate-bounce">
                <i class="fa-solid fa-bell"></i>
            </div>
            <div class="flex-grow min-w-0">
                <h4 class="text-xs font-bold text-white font-display">Ada Pesanan Baru!</h4>
                <p class="text-[11px] text-slate-350 truncate mt-0.5">${latestOrder.table_name} (${latestOrder.total_price})</p>
                <span class="text-[9px] text-primary-400 font-bold block mt-1">Klik untuk Refresh halaman <i class="fa-solid fa-arrows-rotate ml-0.5"></i></span>
            </div>
        `;
        
        setTimeout(() => {
            alertDiv.classList.remove('translate-y-10', 'opacity-0');
            alertDiv.classList.add('translate-y-0');
        }, 50);
    }

    function startOrderChecking() {
        setInterval(() => {
            fetch("{{ route('dashboard.orders.check') }}")
            .then(res => res.json())
            .then(data => {
                const count = data.count;
                if (count > lastPendingCount) {
                    playNotificationSound();
                    if (data.orders.length > 0) {
                        showOrderAlert(count, data.orders[0]);
                    }
                }
                lastPendingCount = count;
            })
            .catch(err => console.error("Error polling orders:", err));
        }, 10000); // Poll every 10 seconds
    }

    document.addEventListener('DOMContentLoaded', () => {
        startOrderChecking();
    });
</script>
@endsection
