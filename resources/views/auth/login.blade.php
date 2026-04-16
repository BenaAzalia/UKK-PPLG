@extends('layouts.app')

@section('title', 'Login')
@section('content')
<div class="min-h-[80vh] flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <!-- Logo/Title Section -->
        <div class="text-center mb-8 md:mb-12">
            <h2 class="text-3xl md:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight">Selamat Datang <br class="md:hidden"> Kembali</h2>
            <p class="mt-4 text-gray-500 text-sm md:text-lg leading-relaxed max-w-sm mx-auto">
                Silakan masuk untuk melanjutkan pengiriman atau pemantauan aspirasi sekolah Anda.
            </p>
        </div>

        <div class="bg-white py-10 px-6 md:py-12 md:px-12 shadow-2xl shadow-gray-200/50 rounded-[2.5rem] md:rounded-[3.5rem] border border-accent relative overflow-hidden">
            <!-- Form Container -->
            <form class="space-y-6 md:space-y-8 relative z-10" action="{{ route('login') }}" method="POST">
                @csrf
                
                <div class="space-y-2">
                    <label for="email" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Alamat Email</label>
                    <div class="relative group">
                        <input id="email" name="email" type="email" autocomplete="email" required 
                               class="w-full px-6 py-4 bg-white border border-accent rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-sm font-bold text-gray-700 placeholder:text-gray-300" 
                               placeholder="nama@gmail.com" value="{{ old('email') }}">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-gray-300 group-focus-within:text-primary transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/>
                            </svg>
                        </div>
                    </div>
                    @error('email')
                        <p class="mt-2 text-xs font-bold text-red-500 animate-pulse ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="password" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Kata Sandi</label>
                    <div class="relative group">
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                               class="w-full px-6 py-4 bg-white border border-accent rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-sm font-bold text-gray-700 placeholder:text-gray-300" 
                               placeholder="••••••••">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-gray-300 group-focus-within:text-primary transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                    </div>
                    @error('password')
                        <p class="mt-2 text-xs font-bold text-red-500 animate-pulse ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center py-4 md:py-5 px-6 bg-primary text-white font-bold rounded-2xl shadow-xl shadow-primary/30 hover:bg-secondary hover:-translate-y-1 transition-all duration-300 active:scale-95 text-xs md:text-sm uppercase tracking-[0.2em]">
                        Masuk Sekarang
                    </button>
                </div>
            </form>

            <!-- Card Decoration -->
            <div class="absolute -right-12 -top-12 w-32 h-32 bg-primary/5 rounded-full blur-2xl"></div>
            <div class="absolute -left-12 -bottom-12 w-32 h-32 bg-secondary/5 rounded-full blur-2xl"></div>

            <div class="mt-10 pt-10 border-t border-accent border-dashed text-center">
                <p class="text-sm text-gray-500">
                    Baru di platform ini? 
                    <a href="{{ route('register') }}" class="font-bold text-primary hover:text-secondary transition-colors underline decoration-2 underline-offset-4 decoration-primary/30 hover:decoration-secondary/30">
                        Daftar Akun Baru
                    </a>
                </p>
            </div>
        </div>
        
        <div class="mt-10 text-center">
            <a href="/" class="inline-flex items-center text-xs font-bold text-gray-400 hover:text-primary transition-all uppercase tracking-[0.2em] group">
                <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection