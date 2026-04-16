@extends('layouts.app')
@section('title','Detail Aspirasi')
@section('content')
<div class="max-w-5xl mx-auto py-8">
    <!-- Breadcrumbs / Back Navigation -->
    <nav class="mb-8 flex items-center justify-between">
        <a href="{{ route('aspirasi.index') }}" class="inline-flex items-center text-[10px] font-bold text-gray-400 hover:text-primary transition-all uppercase tracking-[0.2em] group">
            <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar
        </a>
        <div class="text-[10px] font-bold text-gray-300 uppercase tracking-widest">
            Aspirasi #{{ $aspirasi->id }}
        </div>
    </nav>

    <div class="bg-white rounded-[3rem] shadow-xl shadow-gray-200/50 border border-accent overflow-hidden">
        <!-- Header Section -->
        <div class="p-8 md:p-12 border-b border-accent bg-gray-50/50">
            <div class="flex flex-col md:flex-row md:items-start justify-between gap-8">
                <div class="max-w-3xl">
                    <div class="flex flex-wrap items-center gap-3 mb-6">
                        <span class="px-3 py-1 bg-white border border-accent text-gray-500 text-[10px] font-extrabold uppercase rounded-lg tracking-widest">
                            {{ $aspirasi->kategori->nama_kategori }}
                        </span>
                        @php
                            $statusStyles = [
                                'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                'selesai' => 'bg-green-100 text-green-700 border-green-200',
                                'proses' => 'bg-blue-100 text-blue-700 border-blue-200'
                            ];
                            $style = $statusStyles[$aspirasi->status] ?? 'bg-gray-100 text-gray-700 border-accent';
                        @endphp
                        <span class="px-3 py-1 {{ $style }} text-[10px] font-extrabold uppercase rounded-lg tracking-widest border">
                            {{ $aspirasi->status }}
                        </span>
                    </div>
                    <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 tracking-tight leading-[1.1] mb-2">
                        {{ $aspirasi->judul }}
                    </h1>
                </div>
                
                @if(auth()->id() === $aspirasi->user_id)
                    <div class="flex shrink-0">
                        <a href="{{ route('aspirasi.edit', $aspirasi) }}" class="inline-flex items-center px-6 py-4 bg-primary text-white font-bold rounded-2xl shadow-lg shadow-primary/25 hover:bg-secondary hover:-translate-y-1 transition-all duration-300">
                             <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit Aspirasi
                        </a>
                    </div>
                @endif
            </div>

            <!-- Metadata Grid -->
            <div class="mt-12 flex flex-wrap items-center gap-10 border-t border-accent border-dashed pt-8">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-2xl flex items-center justify-center font-bold text-sm mr-4">
                        {{ strtoupper(substr($aspirasi->user->name, 0, 2)) }}
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Disampaikan Oleh</span>
                        <span class="text-sm font-bold text-gray-900">{{ $aspirasi->user->name }}</span>
                    </div>
                </div>

                <div class="flex items-center border-l border-accent border-dashed pl-10 hidden md:flex">
                    <div class="w-12 h-12 bg-secondary/10 text-secondary rounded-2xl flex items-center justify-center mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Waktu Pengiriman</span>
                        <span class="text-sm font-bold text-gray-900">{{ $aspirasi->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>

                <div class="flex items-center border-l border-accent border-dashed pl-10 hidden lg:flex">
                     <div class="w-12 h-12 bg-accent/30 text-gray-400 rounded-2xl flex items-center justify-center mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Terakhir Diperbarui</span>
                        <span class="text-sm font-bold text-gray-900">{{ $aspirasi->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Body Section -->
        <div class="p-8 md:p-12 space-y-12">
            <!-- Content -->
            <section>
                 <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em] mb-6 ml-1">Detail Isi Aspirasi</h3>
                 <div class="bg-gray-50/50 rounded-[2.5rem] border border-accent p-8 md:p-10">
                    <p class="text-gray-700 text-lg leading-relaxed whitespace-pre-wrap font-medium">
                        {{ $aspirasi->isi }}
                    </p>
                 </div>
            </section>

            <!-- Attachment -->
            @if($aspirasi->lampiran)
            <section>
                 <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em] mb-6 ml-1">Berkas Pendukung</h3>
                 <div class="bg-white border-2 border-accent border-dashed rounded-[2rem] p-6 md:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6 hover:border-primary/50 transition-colors group">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-primary/5 text-primary rounded-2xl flex items-center justify-center mr-6 group-hover:scale-110 transition-transform duration-300">
                             <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-gray-900">Dokumen Terlampir</h4>
                            <p class="text-sm text-gray-500 mt-1">Berkas referensi atau bukti pendukung aspirasi.</p>
                        </div>
                    </div>
                    <a href="{{ asset('storage/' . $aspirasi->lampiran) }}" target="_blank" class="inline-flex items-center px-8 py-4 bg-primary/10 text-primary font-bold rounded-2xl hover:bg-primary hover:text-white transition-all duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Tampilkan Berkas
                    </a>
                 </div>
            </section>
            @endif
        </div>
    </div>
</div>
@endsection