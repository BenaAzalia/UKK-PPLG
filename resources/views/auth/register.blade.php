@extends('layouts.app')

@section('title', 'Register')
@section('content')
@section('content')
<div class="min-h-[80vh] flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <!-- Header Section -->
        <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight leading-none">Gabung Bersama Kami</h2>
            <p class="mt-4 text-gray-500 text-sm md:text-base leading-relaxed">
                Buat akun baru untuk mulai menyampaikan aspirasi Anda untuk sekolah.
            </p>
        </div>

        <div class="bg-white py-10 px-8 md:px-12 shadow-2xl shadow-gray-200/50 rounded-[3rem] border border-accent relative overflow-hidden">
            <form class="space-y-6 relative z-10" action="{{ route('register') }}" method="POST">
                @csrf
                
                <!-- Nama Lengkap -->
                <div class="space-y-2">
                    <label for="name" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Nama Lengkap</label>
                    <input id="name" name="name" type="text" autocomplete="name" required 
                           class="w-full px-6 py-4 bg-white border border-accent rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-sm font-bold text-gray-700 placeholder:text-gray-300" 
                           placeholder="Masukkan nama lengkap Anda" value="{{ old('name') }}">
                    @error('name')
                        <p class="mt-2 text-xs font-bold text-red-500 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Alamat Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required 
                           class="w-full px-6 py-4 bg-white border border-accent rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-sm font-bold text-gray-700 placeholder:text-gray-300" 
                           placeholder="nama@gmail.com" value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-2 text-xs font-bold text-red-500 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="password" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Kata Sandi</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required 
                               class="w-full px-6 py-4 bg-white border border-accent rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-sm font-bold text-gray-700 placeholder:text-gray-300" 
                               placeholder="••••••••">
                    </div>
                    <div class="space-y-2">
                        <label for="password_confirmation" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Konfirmasi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required 
                               class="w-full px-6 py-4 bg-white border border-accent rounded-2xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-sm font-bold text-gray-700 placeholder:text-gray-300" 
                               placeholder="••••••••">
                    </div>
                </div>
                @error('password')
                    <p class="mt-1 text-xs font-bold text-red-500 ml-1">{{ $message }}</p>
                @enderror

                <div class="pt-4">
                    <button type="submit" class="w-full flex justify-center py-4 px-6 bg-primary text-white font-bold rounded-2xl shadow-xl shadow-primary/30 hover:bg-secondary hover:-translate-y-1 transition-all duration-300 active:scale-95 text-sm uppercase tracking-widest">
                        Daftar Akun Baru
                    </button>
                </div>
            </form>

            <div class="mt-10 pt-8 border-t border-accent border-dashed text-center">
                <p class="text-sm text-gray-500">
                    Sudah memiliki akun? 
                    <a href="{{ route('login') }}" class="font-bold text-primary hover:text-secondary transition-colors underline decoration-2 underline-offset-4 decoration-primary/30 hover:decoration-secondary/30">
                        Masuk Ke Akun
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
@endsection