@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="min-h-[85vh] flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-slate-900/60 border border-slate-800 p-8 rounded-2xl backdrop-blur-xl shadow-2xl relative overflow-hidden">
        
        <!-- Decorative Glow -->
        <div class="absolute -top-12 -left-12 w-32 h-32 bg-primary-600/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-12 -right-12 w-32 h-32 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="text-center relative">
            <div class="inline-flex bg-gradient-to-tr from-primary-600 to-indigo-500 p-3 rounded-2xl text-white shadow-xl shadow-primary-500/10 mb-4">
                <i class="fa-solid fa-user-plus text-2xl"></i>
            </div>
            <h2 class="font-display font-bold text-3xl text-white tracking-tight">Daftarkan Cafe Anda</h2>
            <p class="mt-2 text-sm text-slate-400">
                Mulailah membuat menu digital interaktif dengan QR code sekarang
            </p>
        </div>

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

        <form class="mt-6 space-y-4" action="{{ route('register.post') }}" method="POST">
            @csrf
            
            <div>
                <label for="name" class="block text-sm font-medium text-slate-300 mb-1">Nama Lengkap Pemilik</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                        class="appearance-none block w-full pl-10 pr-3 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm" 
                        placeholder="Budi Santoso">
                </div>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Alamat Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}"
                        class="appearance-none block w-full pl-10 pr-3 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm" 
                        placeholder="budi@gmail.com">
                </div>
            </div>

            <div>
                <label for="cafe_name" class="block text-sm font-medium text-slate-300 mb-1">Nama Cafe Anda</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                        <i class="fa-solid fa-mug-hot"></i>
                    </span>
                    <input id="cafe_name" name="cafe_name" type="text" required value="{{ old('cafe_name') }}"
                        class="appearance-none block w-full pl-10 pr-3 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm" 
                        placeholder="Kopi Senja Utama">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-1">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                            <i class="fa-solid fa-key"></i>
                        </span>
                        <input id="password" name="password" type="password" required 
                            class="appearance-none block w-full pl-10 pr-3 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm" 
                            placeholder="••••••••">
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-1">Konfirmasi Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                            <i class="fa-solid fa-circle-check"></i>
                        </span>
                        <input id="password_confirmation" name="password_confirmation" type="password" required 
                            class="appearance-none block w-full pl-10 pr-3 py-2.5 border border-slate-800 rounded-xl bg-slate-950/50 text-slate-100 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all sm:text-sm" 
                            placeholder="••••••••">
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-semibold rounded-xl text-white bg-gradient-to-r from-primary-600 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-950 focus:ring-primary-500 transition-all shadow-lg shadow-primary-500/20 active:scale-[0.98]">
                    Daftar Sekarang
                </button>
            </div>
        </form>
        
        <div class="text-center pt-4 border-t border-slate-800/50">
            <p class="text-sm text-slate-400">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="font-medium text-primary-400 hover:text-primary-300 transition-colors">
                    Masuk
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
