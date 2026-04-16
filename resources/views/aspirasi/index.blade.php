@extends('layouts.app')
@section('title','Aspirasi Saya')
@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight leading-none">Aspirasi Saya</h2>
            <p class="text-gray-500 mt-2 text-sm md:text-base">Kelola dan pantau semua aspirasi yang telah Anda sampaikan.</p>
        </div>
        <a href="{{ route('aspirasi.create') }}" class="inline-flex items-center px-6 py-3 bg-primary text-white font-bold rounded-2xl shadow-lg shadow-primary/25 hover:bg-secondary hover:-translate-y-0.5 transition-all duration-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Aspirasi
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-accent overflow-hidden">
        <div class="overflow-x-auto min-w-full">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-accent uppercase tracking-[0.2em] text-[10px] font-bold text-gray-400">
                        <th class="px-4 md:px-8 py-5 w-20 hidden md:table-cell">#</th>
                        <th class="px-6 md:px-8 py-5">Detail Aspirasi</th>
                        <th class="px-6 md:px-8 py-5 hidden sm:table-cell">Kategori</th>
                        <th class="px-6 md:px-8 py-5">Status</th>
                        <th class="px-6 md:px-8 py-5 text-right w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-accent">
                    @forelse($aspirasi as $item)
                        <tr class="group hover:bg-secondary/5 transition-colors duration-200">
                            <td class="px-4 md:px-8 py-6 text-sm font-bold text-gray-400 hidden md:table-cell">{{ $item->id }}</td>
                            <td class="px-6 md:px-8 py-6 text-sm">
                                <div class="flex flex-col">
                                    <a href="{{ route('aspirasi.show', $item) }}" class="font-bold text-gray-900 group-hover:text-primary transition-colors leading-snug break-words max-w-[150px] md:max-w-none">
                                        {{ $item->judul }}
                                    </a>
                                    <span class="text-gray-500 text-[10px] md:text-xs mt-1">Dibuat pada {{ $item->created_at->format('d M Y') }}</span>
                                    <span class="sm:hidden mt-1 px-2 py-0.5 bg-gray-100 text-gray-600 text-[9px] font-bold uppercase rounded w-fit">
                                        {{ $item->kategori->nama_kategori }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 md:px-8 py-6 hidden sm:table-cell">
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold uppercase rounded-lg whitespace-nowrap">
                                    {{ $item->kategori->nama_kategori }}
                                </span>
                            </td>
                            <td class="px-6 md:px-8 py-6">
                                <div class="flex items-center">
                                    @php
                                        $statusStyles = [
                                            'pending' => 'bg-amber-100 text-amber-700',
                                            'selesai' => 'bg-green-100 text-green-700',
                                            'proses' => 'bg-blue-100 text-blue-700'
                                        ];
                                        $style = $statusStyles[$item->status] ?? 'bg-gray-100 text-gray-700';
                                    @endphp
                                    <span class="flex items-center px-2.5 py-1 {{ $style }} rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current mr-1.5"></span>
                                        {{ $item->status }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 md:px-8 py-6 text-right">
                                <div class="flex items-center justify-end space-x-1 md:space-x-2 md:opacity-0 md:group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('aspirasi.edit', $item) }}" class="p-2 text-gray-400 hover:text-primary hover:bg-primary/10 rounded-xl transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('aspirasi.show', $item) }}" class="p-2 text-gray-400 hover:text-secondary hover:bg-secondary/10 rounded-xl transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-24 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-gray-50 text-gray-200 rounded-full flex items-center justify-center mb-4">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 font-bold">Belum ada aspirasi terdaftar</p>
                                    <p class="text-gray-400 text-sm mt-1 max-w-xs mx-auto">Anda belum mengirimkan aspirasi apapun. Klik tombol kirim aspirasi untuk memulai.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($aspirasi->hasPages())
            <div class="px-8 py-5 border-t border-accent bg-gray-50/30">
                {{ $aspirasi->links() }}
            </div>
        @endif
    </div>
</div>
@endsection