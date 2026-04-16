@extends('layouts.app')
@section('title','Edit Aspirasi')
@section('content')
<div class="max-w-4xl mx-auto py-8">
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-accent overflow-hidden">
        <!-- Form Header -->
        <div class="p-8 md:p-12 border-b border-accent bg-gray-50/50 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-md">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight leading-none">Perbarui Aspirasi</h2>
                <p class="text-gray-500 mt-3 text-sm md:text-base leading-relaxed">Sesuaikan kembali detail aspirasi Anda agar tetap akurat dan relevan.</p>
            </div>
            <div class="hidden md:block">
                 <div class="w-16 h-16 bg-primary/10 text-primary rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                </div>
            </div>
        </div>

        <form action="{{ route('aspirasi.update', $aspirasi) }}" method="POST" enctype="multipart/form-data" class="p-8 md:p-12 space-y-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Kategori -->
                <div class="space-y-2">
                    <label for="kategori_id" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Kategori Aspirasi</label>
                    <div class="relative group">
                        <select name="kategori_id" id="kategori_id" class="appearance-none w-full px-6 py-4 bg-white border border-accent rounded-3xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-sm font-bold text-gray-700" required>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}" {{ $aspirasi->kategori_id === $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-400 group-hover:text-primary transition-colors">
                             <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Judul -->
                <div class="space-y-2">
                    <label for="judul" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Judul Aspirasi</label>
                    <input name="judul" type="text" id="judul" class="w-full px-6 py-4 bg-white border border-accent rounded-3xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-sm font-bold text-gray-700" placeholder="Ubah judul aspirasi..." value="{{ old('judul', $aspirasi->judul) }}" required>
                </div>
            </div>

            <!-- Isi -->
            <div class="space-y-2">
                <label for="isi" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Deskripsi Lengkap</label>
                <textarea name="isi" id="isi" rows="6" class="w-full px-6 py-4 bg-white border border-accent rounded-3xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-sm font-medium text-gray-700" placeholder="Detailkan kembali isi aspirasi Anda..." required>{{ old('isi', $aspirasi->isi) }}</textarea>
            </div>

            <!-- Lampiran -->
            <div class="space-y-4">
                 <label for="lampiran" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Lampiran Berkas</label>
                 
                 @if($aspirasi->lampiran)
                    <div class="flex items-center p-4 bg-secondary/5 border border-secondary rounded-2xl group transition-all">
                        <div class="w-10 h-10 bg-secondary/10 text-secondary rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-gray-900 truncate">Berkas Terlampir</p>
                            <a href="{{ asset('storage/' . $aspirasi->lampiran) }}" target="_blank" class="text-[10px] font-bold text-primary hover:text-secondary uppercase tracking-wider">Lihat Lampiran</a>
                        </div>
                    </div>
                 @endif

                 <div class="flex justify-center px-6 pt-8 pb-8 border-2 border-accent border-dashed rounded-[2rem] hover:border-primary transition-all group relative">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-10 w-10 text-gray-300 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <div class="flex text-xs text-gray-600">
                            <label for="lampiran" class="relative cursor-pointer font-bold text-primary hover:text-secondary transition-colors">
                                <span>Ganti berkas baru</span>
                                <input id="lampiran" name="lampiran" type="file" class="sr-only">
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="pt-8 flex flex-col md:flex-row items-center justify-end gap-6 border-t border-accent border-dashed">
                <a href="{{ route('aspirasi.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-700 transition-all uppercase tracking-widest">
                    Batalkan Perubahan
                </a>
                <button type="submit" class="w-full md:w-auto px-10 py-4 bg-primary text-white font-bold rounded-2xl shadow-xl shadow-primary/30 hover:bg-secondary hover:-translate-y-1 transition-all duration-300">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection