@extends('layouts.app')

@section('title', 'Kelola Menu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="font-display font-bold text-3xl text-white tracking-tight">Katalog Menu</h1>
            <p class="text-slate-400 mt-1">Tambahkan, ubah, dan kelola menu yang ditawarkan oleh cafe Anda.</p>
        </div>
        
        <div>
            <a href="{{ route('menu.create') }}" 
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-primary-600 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 transition-all shadow-lg shadow-primary-500/20 active:scale-[0.98]">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Menu Baru
            </a>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-4 rounded-xl text-sm flex items-center space-x-2">
            <i class="fa-regular fa-circle-check text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($menus->isEmpty())
        <!-- Empty State -->
        <div class="bg-slate-900/40 border border-slate-800 rounded-2xl p-16 text-center max-w-xl mx-auto relative overflow-hidden">
            <div class="absolute -top-24 -left-24 w-48 h-48 bg-primary-600/5 rounded-full blur-3xl"></div>
            <div class="inline-flex bg-slate-800/80 border border-slate-700 p-4 rounded-2xl text-slate-400 mb-4">
                <i class="fa-solid fa-utensils text-3xl text-primary-400"></i>
            </div>
            <h3 class="font-display font-semibold text-lg text-white">Belum Ada Menu</h3>
            <p class="text-slate-400 text-sm mt-2 max-w-sm mx-auto">
                Katalog menu Anda kosong. Mulai tambahkan menu makanan atau minuman pertama Anda agar pelanggan bisa memesan.
            </p>
            <div class="mt-6">
                <a href="{{ route('menu.create') }}" 
                    class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-primary-600 hover:bg-primary-500 transition-all">
                    <i class="fa-solid fa-plus mr-2"></i> Tambah Menu Pertama
                </a>
            </div>
        </div>
    @else
        <!-- Filter Tabs -->
        @php
            $categories = $menus->pluck('category')->unique()->sort();
        @endphp
        <div class="mb-8 overflow-x-auto pb-2 flex space-x-2 scrollbar-thin">
            <button onclick="filterCategory('all')" 
                class="category-btn px-4 py-2 rounded-xl text-sm font-medium transition-all bg-primary-600 text-white shadow-md shadow-primary-500/10 border border-primary-500/10" 
                data-category="all">
                Semua Menu
            </button>
            @foreach($categories as $category)
                <button onclick="filterCategory('{{ Str::slug($category) }}')" 
                    class="category-btn px-4 py-2 rounded-xl text-sm font-medium transition-all bg-slate-900/60 text-slate-400 border border-slate-800 hover:text-slate-200 hover:bg-slate-800" 
                    data-category="{{ Str::slug($category) }}">
                    {{ $category }}
                </button>
            @endforeach
        </div>

        <!-- Menu Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="menu-grid">
            @foreach($menus as $menu)
                <div class="menu-card bg-slate-900/60 border border-slate-800 rounded-2xl overflow-hidden hover:border-slate-700/80 transition-all flex flex-col group" 
                    data-slug-category="{{ Str::slug($menu->category) }}">
                    
                    <!-- Menu Image -->
                    <div class="h-44 relative bg-slate-950 flex items-center justify-center overflow-hidden">
                        @if($menu->image)
                            <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full bg-gradient-to-tr from-slate-950 to-slate-900 flex flex-col items-center justify-center text-slate-600">
                                <i class="fa-solid fa-mug-hot text-4xl text-slate-700"></i>
                                <span class="text-[10px] uppercase font-bold tracking-widest text-slate-600 mt-2">Gambar Menu</span>
                            </div>
                        @endif
                        
                        <!-- Category Badge -->
                        <span class="absolute top-3 left-3 bg-slate-950/80 backdrop-blur-md text-[10px] font-bold text-primary-400 px-2.5 py-1 rounded-lg border border-slate-800">
                            {{ $menu->category }}
                        </span>

                        <!-- Availability Badge -->
                        <div class="absolute top-3 right-3">
                            <form action="{{ route('menu.toggle', $menu->id) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                    class="text-[10px] font-bold px-2.5 py-1 rounded-lg border transition-all duration-200 flex items-center shadow-lg {{ $menu->is_available ? 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30 hover:bg-emerald-500/30' : 'bg-rose-500/20 text-rose-400 border-rose-500/30 hover:bg-rose-500/30' }}"
                                    title="Klik untuk mengubah ketersediaan">
                                    <span class="h-1.5 w-1.5 rounded-full mr-1.5 {{ $menu->is_available ? 'bg-emerald-400 animate-pulse' : 'bg-rose-400' }}"></span>
                                    {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-5 flex-grow flex flex-col justify-between">
                        <div>
                            <h3 class="font-display font-semibold text-lg text-white group-hover:text-primary-400 transition-colors line-clamp-1">
                                {{ $menu->name }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2 min-h-[2rem]">
                                {{ $menu->description ?: 'Tidak ada deskripsi.' }}
                            </p>
                        </div>

                        <div class="mt-4 pt-4 border-t border-slate-800/50 flex items-center justify-between">
                            <span class="font-display font-bold text-white text-base">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </span>
                            
                            <!-- Action buttons -->
                            <div class="flex items-center space-x-1.5">
                                <a href="{{ route('menu.edit', $menu->id) }}" 
                                    class="p-1.5 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition-all"
                                    title="Edit Menu">
                                    <i class="fa-solid fa-pen text-sm"></i>
                                </a>
                                
                                <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" 
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        class="p-1.5 text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition-all"
                                        title="Hapus Menu">
                                        <i class="fa-solid fa-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function filterCategory(categorySlug) {
        const cards = document.querySelectorAll('.menu-card');
        const buttons = document.querySelectorAll('.category-btn');

        // Toggle active button style
        buttons.forEach(btn => {
            if (btn.getAttribute('data-category') === categorySlug) {
                btn.className = "category-btn px-4 py-2 rounded-xl text-sm font-medium transition-all bg-primary-600 text-white shadow-md shadow-primary-500/10 border border-primary-500/10";
            } else {
                btn.className = "category-btn px-4 py-2 rounded-xl text-sm font-medium transition-all bg-slate-900/60 text-slate-400 border border-slate-800 hover:text-slate-200 hover:bg-slate-800";
            }
        });

        // Filter cards
        cards.forEach(card => {
            if (categorySlug === 'all' || card.getAttribute('data-slug-category') === categorySlug) {
                card.style.display = 'flex';
                // Trigger reflow for transition effect
                card.classList.remove('opacity-0', 'scale-95');
                card.classList.add('opacity-100', 'scale-100');
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>
@endsection
