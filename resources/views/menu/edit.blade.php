@extends('layouts.app')

@section('title', 'Edit Menu')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Back Link -->
    <div class="mb-6">
        <a href="{{ route('menu.index') }}" class="inline-flex items-center text-xs text-slate-400 hover:text-slate-200 transition-colors">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Katalog
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-slate-900/60 border border-slate-800 p-8 rounded-2xl backdrop-blur-xl shadow-xl relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute -top-12 -right-12 w-32 h-32 bg-primary-600/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="border-b border-slate-800 pb-5 mb-6">
            <h2 class="font-display font-semibold text-2xl text-white">Ubah Item Menu</h2>
            <p class="text-xs text-slate-400 mt-1">Ubah data menu "{{ $menu->name }}" di bawah ini.</p>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-rose-500/10 border border-rose-500/20 text-rose-400 p-4 rounded-xl text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                        <span>{{ $error }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">Nama Menu</label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $menu->name) }}"
                        class="w-full px-4 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm">
                </div>

                <!-- Category -->
                @php
                    $defaultCategories = ['Coffee', 'Non-Coffee', 'Tea', 'Heavy Meal', 'Snack', 'Dessert'];
                    $isCustomCategory = !in_array($menu->category, $defaultCategories);
                @endphp
                <div>
                    <label for="category" class="block text-sm font-medium text-slate-300 mb-1.5">Kategori</label>
                    <div class="relative">
                        <select name="category_select" id="category_select" onchange="checkCustomCategory(this)"
                            class="w-full px-4 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm">
                            @foreach($defaultCategories as $cat)
                                <option value="{{ $cat }}" {{ $menu->category == $cat ? 'selected' : '' }}>
                                    {{ $cat == 'Coffee' ? 'Kopi (Coffee)' : ($cat == 'Snack' ? 'Makanan Ringan (Snack)' : ($cat == 'Heavy Meal' ? 'Makanan Berat' : ($cat == 'Dessert' ? 'Pencuci Mulut (Dessert)' : $cat))) }}
                                </option>
                            @endforeach
                            <option value="custom" {{ $isCustomCategory ? 'selected' : '' }}>-- Kategori Kustom --</option>
                        </select>
                        
                        <input type="text" name="category" id="category" required value="{{ $menu->category }}"
                            class="{{ $isCustomCategory ? '' : 'hidden' }} mt-2 w-full px-4 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm"
                            placeholder="Ketik kategori kustom...">
                    </div>
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-medium text-slate-300 mb-1.5">Harga (Rp)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 text-sm font-semibold">
                            Rp
                        </span>
                        <input type="number" name="price" id="price" required min="0" value="{{ old('price', intval($menu->price)) }}"
                            class="w-full pl-10 pr-4 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm">
                    </div>
                </div>

                <!-- Image Upload -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Foto Menu</label>
                    <div class="flex items-center space-x-6 bg-slate-950/20 border border-slate-800/80 p-4 rounded-xl">
                        <div class="shrink-0 bg-slate-950 h-16 w-16 rounded-xl border border-slate-700 flex items-center justify-center text-slate-600 overflow-hidden">
                            <img id="image-preview" src="{{ $menu->image ? asset($menu->image) : '' }}" 
                                alt="Preview" class="{{ $menu->image ? '' : 'hidden' }} h-full w-full object-cover">
                            <i id="image-placeholder" class="fa-solid fa-image text-xl {{ $menu->image ? 'hidden' : '' }}"></i>
                        </div>
                        <label class="block">
                            <span class="sr-only">Pilih Foto</span>
                            <input type="file" name="image" id="image-input" accept="image/*"
                                class="block w-full text-xs text-slate-400
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-lg file:border-0
                                file:text-xs file:font-semibold
                                file:bg-primary-600/20 file:text-primary-300
                                hover:file:bg-primary-600/30 file:cursor-pointer transition-all">
                            <span class="text-[10px] text-slate-500 block mt-1.5">Biarkan kosong jika tidak ingin mengubah foto.</span>
                        </label>
                    </div>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-slate-300 mb-1.5">Deskripsi Singkat</label>
                    <textarea name="description" id="description" rows="3" 
                        class="w-full px-4 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm">{{ old('description', $menu->description) }}</textarea>
                </div>

                <!-- Availability -->
                <div class="md:col-span-2">
                    <div class="flex items-center">
                        <input id="is_available" name="is_available" type="checkbox" value="1" {{ $menu->is_available ? 'checked' : '' }}
                            class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-slate-800 bg-slate-950 rounded">
                        <label for="is_available" class="ml-2 block text-sm text-slate-300 select-none font-medium">
                            Menu tersedia untuk dipesan
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-slate-800/50">
                <a href="{{ route('menu.index') }}" 
                    class="inline-flex justify-center py-2.5 px-5 border border-slate-800 rounded-xl text-sm font-semibold text-slate-400 hover:bg-slate-800/50 hover:text-slate-200 transition-all">
                    Batal
                </a>
                <button type="submit" 
                    class="inline-flex justify-center py-2.5 px-6 border border-transparent text-sm font-semibold rounded-xl text-white bg-gradient-to-r from-primary-600 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-950 focus:ring-primary-500 transition-all shadow-md shadow-primary-500/10 active:scale-[0.98]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Handle category logic
    function checkCustomCategory(selectElement) {
        const inputElement = document.getElementById('category');
        if (selectElement.value === 'custom') {
            inputElement.classList.remove('hidden');
            inputElement.value = '';
            inputElement.focus();
        } else {
            inputElement.classList.add('hidden');
            inputElement.value = selectElement.value;
        }
    }

    // Live Image Preview
    const imageInput = document.getElementById('image-input');
    const imagePreview = document.getElementById('image-preview');
    const imagePlaceholder = document.getElementById('image-placeholder');

    if (imageInput && imagePreview && imagePlaceholder) {
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.setAttribute('src', e.target.result);
                    imagePreview.classList.remove('hidden');
                    imagePlaceholder.classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        });
    }
</script>
@endsection
