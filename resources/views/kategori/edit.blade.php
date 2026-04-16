@extends('layouts.app')
@section('title','Edit Kategori')
@section('content')
<div class="max-w-2xl mx-auto py-8">
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-accent overflow-hidden">
        <!-- Form Header -->
        <div class="p-8 md:p-10 border-b border-accent bg-gray-50/50">
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight leading-none">Edit Kategori</h2>
            <p class="text-gray-500 mt-3 text-sm leading-relaxed">Perbarui nama kategori untuk memastikan pengorganisasian aspirasi tetap rapi dan terstruktur.</p>
        </div>

        <form action="{{ route('kategori.update', $kategori) }}" method="POST" class="p-8 md:p-10 space-y-8">
            @csrf
            @method('PUT')
            
            <div class="space-y-2">
                <label for="nama_kategori" class="block text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] ml-1">Label Kategori</label>
                <input type="text" name="nama_kategori" id="nama_kategori" class="w-full px-6 py-4 bg-white border border-accent rounded-3xl focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-sm font-bold text-gray-700 placeholder:text-gray-300" placeholder="Masukkan nama kategori baru..." value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required>
            </div>

            <!-- Actions -->
            <div class="pt-6 flex flex-col md:flex-row items-center justify-end gap-6 border-t border-accent border-dashed">
                <a href="{{ route('kategori.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-700 transition-all uppercase tracking-widest">
                    Batalkan
                </a>
                <button type="submit" class="w-full md:w-auto px-10 py-4 bg-primary text-white font-bold rounded-2xl shadow-xl shadow-primary/30 hover:bg-secondary hover:-translate-y-1 transition-all duration-300">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection