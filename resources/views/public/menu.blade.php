<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - {{ $cafe->name }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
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
                        coffee: {
                            50: '#fdf8f6',
                            100: '#f2e8e5',
                            200: '#e2d0c9',
                            300: '#caa396',
                            450: '#d97706', /* Amber-600 */
                            500: '#b45309', /* Amber-700 */
                            800: '#432616', /* Dark coffee */
                            900: '#271208',
                        },
                        amber: {
                            500: '#f59e0b',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0c0a09; /* Warm dark stone background */
        }
        .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        /* Custom hide scrollbar */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="text-stone-200 antialiased min-h-screen">

    <div class="max-w-md mx-auto min-h-screen bg-stone-950 flex flex-col border-x border-stone-900 shadow-2xl relative">
        
        <!-- Header Banner & Cafe Profile -->
        <header class="relative bg-gradient-to-b from-coffee-900/60 to-stone-950 p-6 pt-8 pb-4 border-b border-stone-900">
            <!-- Table Info Banner -->
            <div class="absolute top-4 right-6 bg-amber-500/10 border border-amber-500/20 px-3 py-1 rounded-full flex items-center space-x-1.5 shadow-sm">
                <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse"></span>
                <span class="text-[10px] font-bold text-amber-400 font-display uppercase tracking-wider">{{ $table->table_number }}</span>
            </div>

            <div class="flex items-center space-x-4 mt-2">
                <!-- Cafe Logo -->
                @if($cafe->logo)
                    <img src="{{ asset($cafe->logo) }}" alt="Logo {{ $cafe->name }}" 
                        class="h-16 w-16 rounded-2xl object-cover border border-stone-800 bg-stone-900 p-0.5">
                @else
                    <div class="h-16 w-16 rounded-2xl bg-gradient-to-tr from-amber-600 to-amber-700 flex items-center justify-center text-white text-xl font-bold border border-amber-800 shadow-inner">
                        {{ strtoupper(substr($cafe->name, 0, 2)) }}
                    </div>
                @endif
                
                <div>
                    <h1 class="font-display font-extrabold text-2xl text-white tracking-tight leading-tight">{{ $cafe->name }}</h1>
                    <p class="text-[11px] text-stone-400 mt-1 line-clamp-1">
                        <i class="fa-solid fa-location-dot text-amber-500 mr-1"></i> {{ $cafe->address ?: 'Alamat belum diatur' }}
                    </p>
                </div>
            </div>
            
            <p class="text-xs text-stone-400 mt-4 leading-relaxed bg-stone-900/30 p-3 rounded-xl border border-stone-900">
                {{ $cafe->description }}
            </p>
        </header>

        <!-- Search & Filter Area (Sticky) -->
        <div class="sticky top-0 bg-stone-950/95 backdrop-blur-md z-40 p-4 border-b border-stone-900/60 space-y-3">
            <!-- Search Input -->
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-500 text-sm">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" id="search-input" onkeyup="filterSearch()"
                    placeholder="Cari makanan atau minuman..." 
                    class="w-full pl-10 pr-4 py-2.5 border border-stone-850 rounded-xl bg-stone-900/50 text-stone-100 placeholder-stone-600 text-sm focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-transparent transition-all">
            </div>

            <!-- Categories Horizontal Bar -->
            @php
                $categories = $menus->pluck('category')->unique()->sort();
            @endphp
            @if($menus->isNotEmpty())
            <div class="flex space-x-2 overflow-x-auto no-scrollbar py-1">
                <button onclick="filterCategory('all')" 
                    class="category-tab shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-amber-600 text-white shadow-md shadow-amber-950/20"
                    data-category="all">
                    Semua
                </button>
                @foreach($categories as $category)
                    <button onclick="filterCategory('{{ Str::slug($category) }}')" 
                        class="category-tab shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-stone-900 text-stone-400 hover:text-white"
                        data-category="{{ Str::slug($category) }}">
                        {{ $category }}
                    </button>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Menu Section -->
        <div class="flex-grow p-4 space-y-6 pb-20">
            @if($menus->isEmpty())
                <div class="text-center py-16">
                    <i class="fa-solid fa-mug-saucer text-4xl text-stone-800 mb-3"></i>
                    <h3 class="font-display font-medium text-stone-400">Belum ada menu tersedia</h3>
                    <p class="text-xs text-stone-600 mt-1">Silakan tanyakan kasir atau pelayan.</p>
                </div>
            @else
                <div class="space-y-4" id="menu-container">
                    @foreach($menus as $menu)
                        <!-- Menu Item Row -->
                        <div class="menu-item-row bg-stone-900/40 border border-stone-900 hover:border-stone-850 rounded-2xl p-3 flex space-x-4 cursor-pointer transition-all active:scale-[0.98]"
                            data-category="{{ Str::slug($menu->category) }}"
                            data-name="{{ strtolower($menu->name) }}"
                            onclick="openMenuDetail('{{ $menu->name }}', '{{ $menu->category }}', 'Rp {{ number_format($menu->price, 0, ',', '.') }}', '{{ $menu->description ?: 'Pilihan menu favorit yang lezat dan menyegarkan, diracik dengan bahan berkualitas terbaik.' }}', '{{ $menu->image ? asset($menu->image) : '' }}', {{ $menu->is_available ? 'true' : 'false' }})">
                            
                            <!-- Food image -->
                            <div class="w-20 h-20 rounded-xl bg-stone-950 overflow-hidden shrink-0 flex items-center justify-center border border-stone-900 relative">
                                @if($menu->image)
                                    <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fa-solid fa-utensils text-stone-800 text-xl"></i>
                                @endif
                                
                                @if(!$menu->is_available)
                                    <!-- Sold Out Overlay -->
                                    <div class="absolute inset-0 bg-black/60 flex items-center justify-center">
                                        <span class="text-[9px] font-extrabold uppercase bg-red-600 text-white px-1.5 py-0.5 rounded tracking-wider">Habis</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Food Description -->
                            <div class="flex-grow flex flex-col justify-between min-w-0">
                                <div>
                                    <h3 class="font-display font-semibold text-sm text-stone-100 truncate {{ !$menu->is_available ? 'text-stone-500' : '' }}">
                                        {{ $menu->name }}
                                    </h3>
                                    <p class="text-[11px] text-stone-400 line-clamp-2 mt-0.5 pr-2">
                                        {{ $menu->description ?: 'Kelezatan berkualitas khas cafe kami.' }}
                                    </p>
                                </div>
                                <div class="flex justify-between items-center mt-1">
                                    <span class="font-display font-bold text-xs text-amber-500">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </span>
                                    @if($menu->is_available)
                                        <!-- Quantity Selector Widget -->
                                        <div class="flex items-center space-x-1.5" onclick="event.stopPropagation()">
                                            <button onclick="decrementItem({{ $menu->id }}, '{{ $menu->name }}', {{ $menu->price }}, '{{ $menu->image ? asset($menu->image) : '' }}')" 
                                                id="btn-dec-{{ $menu->id }}"
                                                class="hidden w-6 h-6 rounded-lg bg-stone-900 border border-stone-800 text-[10px] font-extrabold text-amber-500 hover:bg-stone-850 active:scale-95 transition-all flex items-center justify-center">
                                                <i class="fa-solid fa-minus"></i>
                                            </button>
                                            <span id="qty-{{ $menu->id }}" class="hidden text-xs font-bold text-stone-200 px-1 min-w-[12px] text-center">0</span>
                                            <button onclick="incrementItem({{ $menu->id }}, '{{ $menu->name }}', {{ $menu->price }}, '{{ $menu->image ? asset($menu->image) : '' }}')"
                                                class="w-14 h-7 rounded-lg bg-amber-600 hover:bg-amber-500 text-[10px] font-bold text-white shadow-md active:scale-95 transition-all flex items-center justify-center font-display"
                                                id="btn-add-{{ $menu->id }}">
                                                Tambah
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Floating Bottom Panel (Dynamic: Table Info / Cart Bar) -->
        <div id="floating-bar" class="fixed bottom-4 left-0 right-0 px-4 w-full max-w-md mx-auto z-40 transition-all duration-300">
            <div class="bg-gradient-to-r from-amber-600 to-amber-700 p-3 rounded-2xl flex justify-between items-center text-white shadow-2xl shadow-amber-950/40">
                <!-- Left Info (Meja / Cart Stats) -->
                <div class="flex items-center space-x-2.5">
                    <div class="bg-white/15 p-2 rounded-xl" id="bar-icon-container">
                        <i class="fa-solid fa-bell text-sm animate-bounce" id="bar-icon"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[9px] uppercase font-bold tracking-widest text-amber-100 opacity-90" id="bar-title">Posisi Anda</span>
                        <span class="text-xs font-bold font-display leading-tight" id="bar-subtitle">{{ $table->table_number }}</span>
                    </div>
                </div>

                <!-- Right Button -->
                <div id="bar-action-container">
                    <button onclick="alert('Silakan panggil pelayan atau menuju ke kasir dan sebutkan {{ $table->table_number }} untuk meminta bantuan.')" 
                        class="bg-white text-amber-900 text-xs font-extrabold px-3.5 py-2 rounded-xl shadow-md active:scale-95 transition-transform">
                        Panggil Pelayan
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- Slide-up Menu Details Modal -->
    <div id="detail-modal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-end justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="w-full max-w-md bg-stone-950 border-t border-stone-900 rounded-t-[28px] overflow-hidden p-6 transform translate-y-full transition-transform duration-300 flex flex-col max-h-[85vh]">
            <!-- Pull Indicator -->
            <div class="w-12 h-1.5 bg-stone-800 rounded-full mx-auto mb-4 cursor-pointer" onclick="closeMenuDetail()"></div>
            
            <div class="overflow-y-auto no-scrollbar flex-grow space-y-4">
                <!-- Modal Image -->
                <div class="w-full h-56 rounded-2xl bg-stone-900 border border-stone-850 overflow-hidden flex items-center justify-center relative">
                    <img id="modal-img" src="" alt="Menu Image" class="w-full h-full object-cover">
                    <div id="modal-img-placeholder" class="hidden text-stone-700 text-5xl">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    
                    <span id="modal-badge-soldout" class="hidden absolute top-4 right-4 bg-red-600 text-white text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-md tracking-wider">
                        Sedang Habis
                    </span>
                </div>

                <!-- Modal Content -->
                <div>
                    <span id="modal-category" class="bg-amber-600/10 text-amber-400 border border-amber-900/30 text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-lg tracking-wider">
                        Category
                    </span>
                    <h2 id="modal-name" class="font-display font-extrabold text-xl text-white mt-3 tracking-tight">
                        Nama Menu
                    </h2>
                    <div id="modal-price" class="font-display font-extrabold text-lg text-amber-500 mt-1">
                        Rp 0
                    </div>
                </div>

                <div class="border-t border-stone-900 pt-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-stone-500">Tentang Menu Ini</h4>
                    <p id="modal-desc" class="text-xs text-stone-400 leading-relaxed mt-1.5">
                        Deskripsi lengkap.
                    </p>
                </div>
            </div>

            <!-- Modal Close Action -->
            <div class="mt-6 pt-4 border-t border-stone-900 flex space-x-3">
                <button onclick="closeMenuDetail()" 
                    class="w-full py-3 bg-stone-900 hover:bg-stone-850 rounded-xl text-xs font-bold text-stone-300 border border-stone-850 active:scale-95 transition-all">
                    Tutup Menu
                </button>
            </div>
        </div>
    </div>

    <!-- Checkout Modal (Order Confirmation) -->
    <div id="checkout-modal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-end justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="w-full max-w-md bg-stone-950 border-t border-stone-900 rounded-t-[28px] overflow-hidden p-6 transform translate-y-full transition-transform duration-300 flex flex-col max-h-[85vh]">
            <!-- Pull Indicator -->
            <div class="w-12 h-1.5 bg-stone-850 rounded-full mx-auto mb-4 cursor-pointer" onclick="closeCheckoutModal()"></div>
            
            <div class="pb-3 border-b border-stone-900 flex justify-between items-center">
                <h3 class="font-display font-extrabold text-lg text-white">Konfirmasi Pesanan</h3>
                <span class="bg-amber-600/10 text-amber-400 text-[10px] font-bold px-2.5 py-1 rounded-lg border border-amber-900/30">
                    {{ $table->table_number }}
                </span>
            </div>

            <!-- List of Cart Items -->
            <div class="overflow-y-auto no-scrollbar flex-grow py-4 space-y-3" id="checkout-items-list">
                <!-- JS renders cart items here -->
            </div>

            <!-- Total Price -->
            <div class="border-t border-stone-900 pt-4 pb-2 space-y-2">
                <div class="flex justify-between items-center text-xs text-stone-500">
                    <span>Subtotal</span>
                    <span id="checkout-subtotal">Rp 0</span>
                </div>
                <div class="flex justify-between items-center text-sm font-bold text-white">
                    <span>Total Harga</span>
                    <span id="checkout-total" class="text-amber-500 font-display text-base">Rp 0</span>
                </div>
            </div>

            <!-- Modal Action Buttons -->
            <div class="mt-4 pt-3 border-t border-stone-900 flex gap-3">
                <button onclick="closeCheckoutModal()" 
                    class="w-1/3 py-3 bg-stone-900 hover:bg-stone-850 rounded-xl text-xs font-bold text-stone-400 border border-stone-850 active:scale-95 transition-all">
                    Kembali
                </button>
                <button onclick="submitOrder()" 
                    id="btn-submit-order"
                    class="w-2/3 py-3 bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-500 hover:to-amber-600 rounded-xl text-xs font-black text-white shadow-lg shadow-amber-950/40 flex items-center justify-center gap-1.5 active:scale-95 transition-all">
                    <i class="fa-solid fa-circle-check"></i> Fiks Pesan
                </button>
            </div>
        </div>
    </div>

    <!-- JavaScript logic -->
    <script>
        let activeCategory = 'all';
        let cart = {};

        // Filter by Category
        function filterCategory(categorySlug) {
            activeCategory = categorySlug;
            const items = document.querySelectorAll('.menu-item-row');
            const tabs = document.querySelectorAll('.category-tab');

            // Set active tab style
            tabs.forEach(tab => {
                if (tab.getAttribute('data-category') === categorySlug) {
                    tab.className = "category-tab shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-amber-600 text-white shadow-md shadow-amber-950/20";
                } else {
                    tab.className = "category-tab shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-stone-900 text-stone-400 hover:text-white";
                }
            });

            applyFilters();
        }

        // Filter by Search Query
        function filterSearch() {
            applyFilters();
        }

        // Apply combine search & category filters
        function applyFilters() {
            const query = document.getElementById('search-input').value.toLowerCase().trim();
            const items = document.querySelectorAll('.menu-item-row');

            items.forEach(item => {
                const category = item.getAttribute('data-category');
                const name = item.getAttribute('data-name');

                const matchesCategory = (activeCategory === 'all' || category === activeCategory);
                const matchesSearch = (name.includes(query));

                if (matchesCategory && matchesSearch) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // Open Menu Details Modal
        function openMenuDetail(name, category, price, desc, imgSrc, isAvailable) {
            const modal = document.getElementById('detail-modal');
            const modalBox = modal.querySelector('div');
            
            document.getElementById('modal-name').innerText = name;
            document.getElementById('modal-category').innerText = category;
            document.getElementById('modal-price').innerText = price;
            document.getElementById('modal-desc').innerText = desc;

            const modalImg = document.getElementById('modal-img');
            const placeholder = document.getElementById('modal-img-placeholder');

            if (imgSrc) {
                modalImg.src = imgSrc;
                modalImg.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                modalImg.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }

            const soldOutBadge = document.getElementById('modal-badge-soldout');
            if (!isAvailable) {
                soldOutBadge.classList.remove('hidden');
            } else {
                soldOutBadge.classList.add('hidden');
            }

            // Show animation
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modalBox.classList.remove('translate-y-full');
            }, 50);
        }

        // Close Menu Details Modal
        function closeMenuDetail() {
            const modal = document.getElementById('detail-modal');
            const modalBox = modal.querySelector('div');

            modal.classList.add('opacity-0');
            modalBox.classList.add('translate-y-full');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Cart Actions & UI Handlers
        function incrementItem(menuId, name, price, image) {
            if (!cart[menuId]) {
                cart[menuId] = {
                    id: menuId,
                    name: name,
                    price: price,
                    image: image,
                    qty: 0
                };
            }
            cart[menuId].qty++;
            updateItemUI(menuId);
        }

        function decrementItem(menuId, name, price, image) {
            if (cart[menuId]) {
                cart[menuId].qty--;
                if (cart[menuId].qty <= 0) {
                    delete cart[menuId];
                }
                updateItemUI(menuId);
            }
        }

        function updateItemUI(menuId) {
            const qty = cart[menuId] ? cart[menuId].qty : 0;
            const btnAdd = document.getElementById('btn-add-' + menuId);
            const btnDec = document.getElementById('btn-dec-' + menuId);
            const qtySpan = document.getElementById('qty-' + menuId);

            if (!btnAdd) return;

            if (qty > 0) {
                btnDec.classList.remove('hidden');
                qtySpan.classList.remove('hidden');
                qtySpan.innerText = qty;

                btnAdd.innerText = '';
                btnAdd.innerHTML = '<i class="fa-solid fa-plus"></i>';
                btnAdd.className = "w-6 h-6 rounded-lg bg-amber-600 hover:bg-amber-500 text-[10px] font-bold text-white shadow-md active:scale-95 transition-all flex items-center justify-center";
            } else {
                btnDec.classList.add('hidden');
                qtySpan.classList.add('hidden');
                qtySpan.innerText = '0';

                btnAdd.innerText = 'Tambah';
                btnAdd.className = "w-14 h-7 rounded-lg bg-amber-600 hover:bg-amber-500 text-[10px] font-bold text-white shadow-md active:scale-95 transition-all flex items-center justify-center font-display";
            }

            updateCartBar();
        }

        function updateCartBar() {
            let totalItems = 0;
            let totalPrice = 0;
            
            for (let key in cart) {
                totalItems += cart[key].qty;
                totalPrice += cart[key].price * cart[key].qty;
            }

            const floatingBar = document.getElementById('floating-bar');
            const barIcon = document.getElementById('bar-icon');
            const barIconContainer = document.getElementById('bar-icon-container');
            const barTitle = document.getElementById('bar-title');
            const barSubtitle = document.getElementById('bar-subtitle');
            const barActionContainer = document.getElementById('bar-action-container');

            if (totalItems > 0) {
                // Cart style
                barIconContainer.className = "bg-white/20 p-2 rounded-xl text-white";
                barIcon.className = "fa-solid fa-basket-shopping text-sm animate-pulse";
                
                barTitle.innerText = totalItems + " Item Terpilih";
                barSubtitle.innerText = formatRupiah(totalPrice);
                
                barActionContainer.innerHTML = `
                    <button onclick="openCheckoutModal()" 
                        class="bg-white text-amber-900 text-xs font-black px-4 py-2.5 rounded-xl shadow-lg active:scale-95 transition-transform flex items-center gap-1">
                        Lihat Pesanan <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </button>
                `;
            } else {
                // Table style
                barIconContainer.className = "bg-white/10 p-2 rounded-xl";
                barIcon.className = "fa-solid fa-bell text-sm animate-bounce";
                
                barTitle.innerText = "Posisi Anda";
                barSubtitle.innerText = "{{ $table->table_number }}";
                
                barActionContainer.innerHTML = `
                    <button onclick="alert('Silakan panggil pelayan atau menuju ke kasir dan sebutkan {{ $table->table_number }} untuk meminta bantuan.')" 
                        class="bg-white text-amber-900 text-xs font-extrabold px-3.5 py-2 rounded-xl shadow-md active:scale-95 transition-transform">
                        Panggil Pelayan
                    </button>
                `;
            }
        }

        function formatRupiah(number) {
            return 'Rp ' + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // Checkout Modal Actions
        function openCheckoutModal() {
            const modal = document.getElementById('checkout-modal');
            const modalBox = modal.querySelector('div');
            const listContainer = document.getElementById('checkout-items-list');
            
            listContainer.innerHTML = '';
            
            let subtotal = 0;
            
            for (let key in cart) {
                const item = cart[key];
                const itemSubtotal = item.price * item.qty;
                subtotal += itemSubtotal;
                
                const itemRow = document.createElement('div');
                itemRow.className = "flex items-center justify-between bg-stone-900/30 p-2.5 rounded-xl border border-stone-900";
                itemRow.innerHTML = `
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-10 h-10 rounded-lg overflow-hidden bg-stone-950 border border-stone-900 flex-shrink-0 flex items-center justify-center">
                            ${item.image ? `<img src="${item.image}" class="w-full h-full object-cover">` : `<i class="fa-solid fa-utensils text-stone-850 text-xs"></i>`}
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-xs font-bold text-white truncate">${item.name}</h4>
                            <span class="text-[10px] text-stone-500">${formatRupiah(item.price)} x ${item.qty}</span>
                        </div>
                    </div>
                    <div class="text-xs font-bold text-amber-500">
                        ${formatRupiah(itemSubtotal)}
                    </div>
                `;
                listContainer.appendChild(itemRow);
            }
            
            document.getElementById('checkout-subtotal').innerText = formatRupiah(subtotal);
            document.getElementById('checkout-total').innerText = formatRupiah(subtotal);
            
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modalBox.classList.remove('translate-y-full');
            }, 50);
        }

        function closeCheckoutModal() {
            const modal = document.getElementById('checkout-modal');
            const modalBox = modal.querySelector('div');
            
            modal.classList.add('opacity-0');
            modalBox.classList.add('translate-y-full');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Submit Order to Backend
        function submitOrder() {
            const btn = document.getElementById('btn-submit-order');
            const itemsArray = [];
            
            for (let key in cart) {
                itemsArray.push({
                    menu_id: cart[key].id,
                    quantity: cart[key].qty
                });
            }
            
            if (itemsArray.length === 0) return;
            
            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-spinner animate-spin"></i> Mengirim...`;
            
            fetch("{{ route('public.menu.order', $table->identifier) }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ items: itemsArray })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    
                    // Reset all quantities
                    cart = {};
                    document.querySelectorAll('[id^="qty-"]').forEach(el => {
                        el.innerText = '0';
                        el.classList.add('hidden');
                    });
                    document.querySelectorAll('[id^="btn-dec-"]').forEach(el => el.classList.add('hidden'));
                    document.querySelectorAll('[id^="btn-add-"]').forEach(el => {
                        el.innerText = 'Tambah';
                        el.className = "w-14 h-7 rounded-lg bg-amber-600 hover:bg-amber-500 text-[10px] font-bold text-white shadow-md active:scale-95 transition-all flex items-center justify-center font-display";
                    });
                    
                    updateCartBar();
                    closeCheckoutModal();
                } else {
                    alert("Gagal: " + data.message);
                    btn.disabled = false;
                    btn.innerHTML = `<i class="fa-solid fa-circle-check"></i> Fiks Pesan`;
                }
            })
            .catch(error => {
                console.error("Error submitting order:", error);
                alert("Gagal mengirim pesanan. Silakan coba lagi.");
                btn.disabled = false;
                btn.innerHTML = `<i class="fa-solid fa-circle-check"></i> Fiks Pesan`;
            });
        }
    </script>
</body>
</html>
