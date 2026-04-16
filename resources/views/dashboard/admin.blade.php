@extends('layouts.app')
@section('title','Dashboard Admin')
@section('content')
<div class="space-y-8">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight">Admin Dashboard</h2>
            <p class="text-gray-500 mt-1">Pantau rincian aspirasi dan kelola data sistem secara terpusat.</p>
        </div>
        <div class="flex items-center space-x-3">
             <a href="{{ route('aspirasi.index') }}" class="inline-flex items-center px-5 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/25 hover:bg-secondary hover:-translate-y-0.5 transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Kelola Aspirasi
            </a>
            <a href="{{ route('kategori.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white text-gray-700 font-bold border border-accent rounded-xl hover:bg-gray-50 transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                </svg>
                Kelola Kategori
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Aspirasi Card -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-accent hover:shadow-md transition-all duration-300 group overflow-hidden relative">
            <div class="relative z-10">
                <div class="w-12 h-12 bg-primary/10 rounded-2xl flex items-center justify-center text-primary group-hover:scale-110 transition-transform duration-300 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Aspirasi Masuk</h3>
                <p class="text-4xl font-extrabold text-gray-900 mt-2">{{ $aspirasi }}</p>
                <div class="mt-4 flex items-center text-sm font-medium text-green-600">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z" clip-rule="evenodd"/>
                    </svg>
                    Aktif
                </div>
            </div>
            <!-- Background Decoration -->
            <div class="absolute right-0 bottom-0 opacity-[0.03] text-gray-900 pointer-events-none transform translate-x-4 translate-y-4">
                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
        </div>

        <!-- Placeholder Metrics (Aesthetic only) -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-accent opacity-50 relative overflow-hidden group">
            <div class="w-12 h-12 bg-secondary/10 rounded-2xl flex items-center justify-center text-secondary mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Pengguna</h3>
            <p class="text-xl font-bold text-gray-400 mt-2 italic">Data belum tersedia</p>
        </div>

        <div class="bg-white p-8 rounded-3xl shadow-sm border border-accent opacity-50 relative overflow-hidden group">
            <div class="w-12 h-12 bg-accent/20 rounded-2xl flex items-center justify-center text-accent mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Tingkat Penyelesaian</h3>
            <p class="text-xl font-bold text-gray-400 mt-2 italic">Data belum tersedia</p>
        </div>
    </div>
</div>
@endsection