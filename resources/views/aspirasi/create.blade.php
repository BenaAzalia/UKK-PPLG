@extends('layouts.app')
@section('title','Tambah Aspirasi')
@section('content')
<div class="max-w-4xl mx-auto py-8">
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-accent overflow-hidden">
        <!-- Form Header -->
        <div class="p-8 md:p-12 border-b border-accent bg-gray-50/50 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-md">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 tracking-tight leading-none">Buat Aspirasi</h2>
                <p class="text-gray-500 mt-3 text-sm md:text-base leading-relaxed">Sampaikan aspirasi, keluhan, atau ide kreatif Anda untuk sekolah yang lebih baik.</p>
            </div>
            <div class="hidden md:block">
                 <div class="w-16 h-16 bg-primary/10 text-primary rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
            </div>
        </div>

        <form action="{{ route('aspirasi.store') }}" method="POST" enctype="multipart/form-data" class="p-8 md:p-12 space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Kategori -->
                <div class="space-y-2">
                    <label for="kategori_id" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Kategori Aspirasi</label>
                    <div class="relative group">
                        <select name="kategori_id" id="kategori_id" class="appearance-none w-full px-6 py-4 bg-white border border-accent rounded-3xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-sm font-bold text-gray-700" required>
                            <option value="">Pilih kelompok aspirasi</option>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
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
                    <label for="judul" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Judul Singkat</label>
                    <input name="judul" type="text" id="judul" class="w-full px-6 py-4 bg-white border border-accent rounded-3xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-sm font-bold text-gray-700 placeholder:text-gray-300" placeholder="Inti dari apa yang ingin disampaikan" value="{{ old('judul') }}" required>
                </div>
            </div>

            <!-- Isi -->
            <div class="space-y-2">
                <label for="isi" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Uraian Aspirasi</label>
                <textarea name="isi" id="isi" rows="6" class="w-full px-6 py-4 bg-white border border-accent rounded-3xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-sm font-medium text-gray-700 placeholder:text-gray-300" placeholder="Ceritakan secara detail aspirasi atau keluhan Anda di sini..." required>{{ old('isi') }}</textarea>
            </div>

            <!-- Lampiran -->
            <div class="space-y-2">
                 <label for="lampiran" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Unggah Lampiran (Opsional)</label>
                 <div class="mt-1 flex justify-center px-6 pt-10 pb-10 border-2 border-accent border-dashed rounded-[2.5rem] hover:border-primary hover:bg-primary/5 transition-all group cursor-pointer relative">
                    <div class="space-y-3 text-center">
                        <div class="mx-auto h-16 w-16 text-gray-300 group-hover:text-primary transition-colors group-hover:scale-110 duration-300">
                             <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                        </div>
                        <div class="text-sm text-gray-600">
                            <label for="lampiran" class="relative cursor-pointer font-bold text-primary hover:text-secondary focus-within:outline-none transition-colors">
                                <span>Pilih berkas</span>
                                <input id="lampiran" name="lampiran" type="file" class="sr-only">
                            </label>
                            <span class="text-gray-400"> atau tarik kemari</span>
                        </div>
                        <p class="text-xs text-gray-400">Gambar atau PDF maksimal 10MB</p>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="pt-8 flex flex-col md:flex-row items-center justify-end gap-6 border-t border-accent border-dashed">
                <a href="{{ route('aspirasi.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-700 transition-all uppercase tracking-widest">
                    Batalkan
                </a>
                <button type="submit" class="w-full md:w-auto px-10 py-4 bg-primary text-white font-bold rounded-2xl shadow-xl shadow-primary/30 hover:bg-secondary hover:-translate-y-1 transition-all duration-300 active:scale-95">
                    Kirim Aspirasi Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection