@extends('layouts.app')
@section('title','Dashboard Siswa')
@section('content')
<div class="space-y-8">
    <!-- Welcome Header -->
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-accent relative overflow-hidden">
        <div class="relative z-10">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
            <p class="mt-2 text-gray-600 max-w-2xl">
                Suaramu sangat berharga untuk kemajuan sekolah kita. Sampaikan aspirasi, saran, atau keluhanmu dengan mudah dan pantau perkembangannya di sini.
            </p>
            <div class="mt-6 flex flex-wrap gap-4">
                <a href="{{ route('aspirasi.create') }}" class="inline-flex items-center px-6 py-3 bg-primary text-white font-bold rounded-2xl shadow-lg shadow-primary/25 hover:bg-secondary hover:-translate-y-0.5 transition-all duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Kirim Aspirasi Baru
                </a>
                <a href="{{ route('aspirasi.index') }}" class="inline-flex items-center px-6 py-3 bg-white text-gray-700 font-bold border border-accent rounded-2xl hover:bg-gray-50 transition-all duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Lihat Aspirasi Anda
                </a>
            </div>
        </div>
        <!-- Decorative Circle -->
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-primary/10 rounded-full blur-3xl"></div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-accent hover:shadow-md transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-primary/10 rounded-2xl flex items-center justify-center text-primary group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-widest">Total Aspirasi Anda</h3>
            <div class="mt-2 flex items-baseline">
                <p class="text-4xl font-extrabold text-gray-900">{{ $aspirasi }}</p>
                <span class="ml-2 text-sm text-gray-500">laporan terdaftar</span>
            </div>
        </div>

        <!-- Placeholder Cards for aesthetic completeness -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-accent opacity-60">
             <div class="w-12 h-12 bg-secondary/10 rounded-2xl flex items-center justify-center text-secondary mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-widest">Status Terakhir</h3>
            <p class="mt-2 text-lg font-bold text-gray-400 italic">Fitur segera hadir</p>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-accent opacity-60">
             <div class="w-12 h-12 bg-accent/20 rounded-2xl flex items-center justify-center text-accent mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-widest">Respon Terbaru</h3>
            <p class="mt-2 text-lg font-bold text-gray-400 italic">Fitur segera hadir</p>
        </div>
    </div>
</div>
@endsection