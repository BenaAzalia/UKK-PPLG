@extends('layouts.app')
@section('title','Semua Aspirasi')
@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight leading-none">Manajemen Aspirasi</h2>
            <p class="text-gray-500 mt-2 text-sm md:text-base">Kelola, tinjau, dan perbarui status pengerjaan aspirasi siswa sekolah.</p>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-accent overflow-hidden">
        <div class="overflow-x-auto min-w-full">
            <table class="w-full text-left border-collapse border-spacing-0">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-accent uppercase tracking-[0.2em] text-[10px] font-bold text-gray-400">
                        <th class="px-4 md:px-8 py-5 w-20 hidden lg:table-cell">#</th>
                        <th class="px-4 md:px-8 py-5">Siswa</th>
                        <th class="px-4 md:px-8 py-5">Judul</th>
                        <th class="px-4 md:px-8 py-5 hidden sm:table-cell">Kategori</th>
                        <th class="px-4 md:px-8 py-5 w-full md:w-1/4">Status</th>
                        <th class="px-4 md:px-8 py-5 text-right w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-accent">
                    @forelse($aspirasi as $item)
                        <tr class="group hover:bg-secondary/5 transition-colors duration-200">
                            <td class="px-4 md:px-8 py-6 text-sm font-bold text-gray-300 hidden lg:table-cell">{{ $item->id }}</td>
                            <td class="px-4 md:px-8 py-6 text-sm">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-primary/10 text-primary rounded-full flex items-center justify-center font-bold text-[10px] mr-2 md:mr-3 shrink-0">
                                        {{ strtoupper(substr($item->user->name, 0, 2)) }}
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-bold text-gray-900 leading-tight truncate max-w-[80px] md:max-w-none">{{ $item->user->name }}</span>
                                        <span class="text-gray-400 text-[9px] mt-0.5 tracking-wider uppercase hidden md:block">{{ $item->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 md:px-8 py-6">
                                <div class="flex flex-col">
                                    <a href="{{ route('aspirasi.show', $item) }}" class="text-xs md:text-sm font-bold text-gray-900 group-hover:text-primary transition-colors leading-snug break-words line-clamp-2 md:line-clamp-1 max-w-[120px] md:max-w-xs">
                                        {{ $item->judul }}
                                    </a>
                                    <span class="sm:hidden mt-1 px-2 py-0.5 bg-gray-100 text-gray-600 text-[8px] font-bold uppercase rounded w-fit">
                                        {{ $item->kategori->nama_kategori }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 md:px-8 py-6 hidden sm:table-cell">
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold uppercase rounded-lg whitespace-nowrap">
                                    {{ $item->kategori->nama_kategori }}
                                </span>
                            </td>
                            <td class="px-4 md:px-8 py-6">
                                <form action="{{ route('aspirasi.updateStatus', $item) }}" method="POST" class="flex items-center gap-1 md:gap-2">
                                    @csrf
                                    <div class="relative flex-1">
                                        <select name="status" class="appearance-none w-full pl-2 md:pl-4 pr-6 md:pr-10 py-1.5 md:py-2 border border-accent rounded-xl text-[10px] md:text-xs font-bold text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                            @foreach(['pending','diproses','selesai'] as $status)
                                                <option value="{{ $status }}" {{ $item->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center px-1 md:px-2 pointer-events-none text-gray-400">
                                            <svg class="w-3 md:w-4 h-3 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <button type="submit" class="p-1.5 md:p-2 bg-primary text-white rounded-xl shadow-md shadow-primary/20 hover:bg-secondary transition-all shrink-0">
                                        <svg class="w-3.5 md:w-4 h-3.5 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 md:px-8 py-6 text-right">
                                <form action="{{ route('aspirasi.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus aspirasi ini secara permanen?');" class="inline md:opacity-0 md:group-hover:opacity-100 transition-opacity duration-200">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-8 py-24 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-gray-50 text-gray-200 rounded-full flex items-center justify-center mb-4">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 font-bold">Tidak ada aspirasi masuk</p>
                                    <p class="text-gray-400 text-sm mt-1">Belum ada aspirasi yang dikirimkan oleh siswa saat ini.</p>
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